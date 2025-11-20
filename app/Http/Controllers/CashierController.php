<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Patient;
use App\Services\TextBeeSMSService;

class CashierController extends Controller
{
    public function showSettleForm(Request $request)
    {
        $baseRef = $request->query('base_reference');
        $date = $request->query('appointment_date'); // Y-m-d

        $summary = null;
        $bookings = collect();

        if ($baseRef && $date) {
            // Fetch all booking rows for this base reference and date
            $bookings = DB::table('bookings as b')
                ->join('services as s', 'b.service_id', '=', 's.id')
                ->leftJoin('patients as p', 'b.patient_id', '=', 'p.id')
                ->whereDate('b.booking_date', $date)
                ->where('b.base_reference', $baseRef)
                ->select(
                    'b.id', 'b.reference_number', 'b.queue_number', 'b.payment_status', 'b.status',
                    'b.booking_date', 'b.payment_method', 'b.base_reference', 'b.patient_id',
                    'b.cashier_amount',
                    's.name as service_name', 's.price', 'p.name as patient_name'
                )
                ->get();

            if ($bookings->isNotEmpty()) {
                $total = $bookings->sum('price');
                $downpayment = $total / 2.0; // rule: 50% online
                // After settlement, subtract the group cashier payment (stored identically per row)
                $cashierPaid = (float) ($bookings->max('cashier_amount') ?? 0);
                $remaining = max($total - $downpayment - $cashierPaid, 0); // zero after full cashier payment
                $queueNumber = optional($bookings->firstWhere('queue_number', '!=', null))->queue_number;

                $summary = [
                    'patient_name' => $bookings->first()->patient_name ?? 'Patient',
                    'date' => $date,
                    'base_reference' => $baseRef,
                    'total' => $total,
                    'downpayment' => $downpayment,
                    'remaining' => $remaining,
                    'queue_number' => $queueNumber,
                ];
            }
        }

        // Compute list of groups that are Paid but not yet queued for the selected list date (or today if none)
        $listDate = $request->query('list_date');
        $targetDate = $listDate ?: ($date ?: date('Y-m-d'));
        $paidNotQueuedRows = DB::table('bookings as b')
            ->leftJoin('patients as p', 'b.patient_id', '=', 'p.id')
            ->leftJoin('services as s', 'b.service_id', '=', 's.id')
            ->whereDate('b.booking_date', $targetDate)
            ->where('b.payment_status', 'Paid')
            ->whereNull('b.queue_number')
            ->where(function ($q) {
                $q->whereNull('b.status')->orWhere('b.status', '!=', 'Cancelled');
            })
            ->select('b.base_reference', 'b.booking_date', 'p.name as patient_name', 's.name as service_name', 's.price')
            ->orderBy('b.base_reference')
            ->get();

        $paidNotQueued = $paidNotQueuedRows->groupBy('base_reference')->map(function ($items) {
            $first = $items->first();
            return (object) [
                'base_reference' => $first->base_reference,
                'patient_name'   => $first->patient_name ?? 'Patient',
                'booking_date'   => $first->booking_date,
                'services'       => $items->pluck('service_name')->filter()->unique()->values()->all(),
                'total'          => $items->sum(function ($r) { return is_numeric($r->price) ? (float) $r->price : 0; }),
            ];
        })->values();

        $patients = Patient::with('services')->orderBy('name')->get();

        return view('admin.cashier_settle', [
            'bookings' => $bookings,
            'summary' => $summary,
            'query' => [
                'base_reference' => $baseRef,
                'appointment_date' => $date,
            ],
            'patients' => $patients,
            'paidNotQueued' => $paidNotQueued,
            'listDate' => $targetDate,
        ]);
    }

    public function settleAndQueue(Request $request)
    {
        $data = $request->validate([
            'base_reference' => 'required|string',
            'appointment_date' => 'required|date',
            'cashier_amount' => 'nullable|numeric|min:0',
        ]);

        $baseRef = $data['base_reference'];
        $date = $data['appointment_date'];
        $cashierAmount = $data['cashier_amount'] ?? null;
        $staffId = Auth::id();

        // Verify records exist and not already queued
        $rows = DB::table('bookings as b')
            ->join('services as s', 'b.service_id', '=', 's.id')
            ->whereDate('b.booking_date', $date)
            ->where('b.base_reference', $baseRef)
            ->select('b.id', 'b.queue_number', 's.price')
            ->get();

        if ($rows->isEmpty()) {
            return back()->with('error', 'No bookings found for the provided base reference and date.');
        }

        if ($rows->contains(function ($r) { return !is_null($r->queue_number); })) {
            $already = $rows->firstWhere('queue_number', '!=', null)->queue_number;
            return back()->with('error', 'Already queued with number: ' . $already);
        }

        // Optional: compute recommended remaining amount
        $total = $rows->sum('price');
        $recommendedRemaining = $total / 2.0; // 50%

        $smsSent = false;
        DB::transaction(function () use ($date, $baseRef, $staffId, $cashierAmount, $recommendedRemaining, &$smsSent) {
            // Lock the counter for this date
            $counter = DB::table('daily_queue_counters')->where('queue_date', $date)->lockForUpdate()->first();
            if (!$counter) {
                DB::table('daily_queue_counters')->insert([
                    'queue_date' => $date,
                    'last_number' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $counter = (object)['queue_date' => $date, 'last_number' => 0];
            }
            $next = $counter->last_number + 1;
            DB::table('daily_queue_counters')->where('queue_date', $date)->update([
                'last_number' => $next,
                'updated_at' => now(),
            ]);

            // Assign queue number and mark settlement across all bookings in this set
            DB::table('bookings')
                ->whereDate('booking_date', $date)
                ->where('base_reference', $baseRef)
                ->update([
                    'queue_number' => $next,
                    'settled_at'   => now(),
                    'settled_by'   => $staffId,
                    'cashier_amount' => $cashierAmount ?? $recommendedRemaining,
                    'updated_at'   => now(),
                ]);

            // Ensure SMS is sent only after the transaction commits successfully
            DB::afterCommit(function () use ($date, $baseRef, &$smsSent) {
                $smsSent = $this->sendQueueSms($date, $baseRef);
            });
        });

        return redirect()->route('admin.cashier.settle_form', [
            'base_reference' => $baseRef,
            'appointment_date' => $date,
        ])->with('success', $smsSent ? 'Payment settled, queue assigned, and SMS sent.' : 'Payment settled and queue assigned, but SMS could not be sent.');
    }

    private function sendQueueSms(string $date, string $baseRef): bool
{
    $target = DB::table('bookings as b')
        ->join('patients as p', 'b.patient_id', '=', 'p.id')
        ->whereDate('b.booking_date', $date)
        ->where('b.base_reference', $baseRef)
        ->select('p.phone', 'p.name as patient_name', 'b.queue_number')
        ->first();

    if (!$target || empty($target->phone) || empty($target->queue_number)) {
        Log::warning('SMS not sent: Target patient, phone, or queue number missing.', ['base_ref' => $baseRef]);
        return false;
    }

    $formattedDate = $date ? date('F d, Y', strtotime($date)) : '';
    $patientName = $target->patient_name ?: 'Patient';
    $message = "Hi {$patientName}, your queue number for {$formattedDate} is #{$target->queue_number}. Please proceed to the cashier and wait to be called. - HealthCare";

    // --- Attempt 1: TextBee ---
    try {
        $sms = app(TextBeeSMSService::class);
        $resp = $sms->sendSMS($target->phone, $message);
        if (is_array($resp) && ($resp['success'] ?? false)) {
            Log::info('SMS sent successfully via TextBee.', ['to' => $target->phone]);
            return true;
        }
        Log::warning('TextBee SMS failed. Response: ' . json_encode($resp), ['to' => $target->phone]);
    } catch (\Throwable $e) {
        Log::error('TextBee SMS service threw an exception: ' . $e->getMessage());
    }

    // --- Attempt 2: PhilSMS ---
    $phUrl = config('services.philsms.base_url');
    $phKey = config('services.philsms.api_key');
    $sender = config('services.philsms.sender_id', 'HealthCareApp');

    if (empty($phUrl) || empty($phKey)) {
        Log::error('PhilSMS service is not configured. Missing base_url or api_key.');
        return false;
    }

    try {
        $response = Http::withOptions(['verify' => true]) // Simplified for now
            ->withHeaders([
                'Accept' => 'application/json',
                'Authorization' => 'Bearer ' . $phKey,
            ])->post($phUrl, [
                'sender_id' => $sender,
                'to' => $target->phone,
                'message' => $message,
            ]);

        if ($response->successful()) {
            Log::info('SMS sent successfully via PhilSMS.', ['to' => $target->phone]);
            return true;
        }

        Log::error('PhilSMS API request failed.', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);
        return false;
    } catch (\Throwable $e) {
        Log::error('PhilSMS service threw an exception: ' . $e->getMessage());
        return false;
    }
}
}
