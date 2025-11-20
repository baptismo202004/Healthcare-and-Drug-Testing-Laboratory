<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Jobs\SendRescheduleEmail;
use App\Models\Patient;

class AppointmentController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $appointments = DB::table('bookings')
            ->join('services', 'bookings.service_id', '=', 'services.id')
            ->where('bookings.patient_id', $userId)
            ->select(
                'bookings.id',
                'services.name as service_name',
                'services.price',
                'bookings.status',
                'bookings.booked_at',
                'bookings.booking_date', // <-- include the appointment date
                'bookings.queue_number',
                'bookings.settled_at',
                'bookings.base_reference'
            )
            ->orderByDesc('bookings.booked_at')
            ->get();

        $pendingMap = [];
        try {
            $pendingReqs = DB::table('reschedule_requests')
                ->where('patient_id', $userId)
                ->where('status', 'Pending')
                ->get();
            foreach ($pendingReqs as $r) {
                try {
                    $key = ($r->base_reference ?? '') . '|' . Carbon::parse($r->from_date)->format('Y-m-d');
                    $pendingMap[$key] = true;
                } catch (\Throwable $e) {
                }
            }
        } catch (\Throwable $e) {
            $pendingMap = [];
        }

        return view('appointments', [
            'appointments' => $appointments,
            'pendingReschedules' => $pendingMap,
        ]);
    }

    public function cancel($id)
    {
        $userId = Auth::id();
        $booking = DB::table('bookings')
            ->where('id', $id)
            ->where('patient_id', $userId)
            ->first();

        if (!$booking) {
            return back()->with('error', 'Appointment not found.');
        }

        if (!empty($booking->queue_number) || !empty($booking->settled_at)) {
            return back()->with('error', 'Cannot cancel after cashier settlement or queue assignment.');
        }

        $date = $booking->booking_date ? date('Y-m-d', strtotime($booking->booking_date)) : null;

        $hasPaid = DB::table('bookings')
            ->where('base_reference', $booking->base_reference)
            ->when($date, fn($q) => $q->whereDate('booking_date', $date))
            ->where('patient_id', $userId)
            ->where('payment_status', 'Paid')
            ->exists();

        $updateData = [
            'status' => 'Cancelled',
            'updated_at' => now(),
        ];
        if ($hasPaid) {
            $updateData['refund_status'] = 'RefundPending';
        }

        DB::table('bookings')
            ->where('base_reference', $booking->base_reference)
            ->when($date, fn($q) => $q->whereDate('booking_date', $date))
            ->where('patient_id', $userId)
            ->update($updateData);

        return back()->with('success', 'Appointment cancelled.');
    }

    public function reschedule(Request $request, $id)
    {
        $data = $request->validate([
            'new_date' => 'required|date|after_or_equal:today',
        ]);

        $userId = Auth::id();

        $booking = DB::table('bookings')
            ->where('id', $id)
            ->where('patient_id', $userId)
            ->first();

        if (!$booking) {
            return back()->with('error', 'Appointment not found.');
        }

        if (!empty($booking->queue_number) || !empty($booking->settled_at)) {
            return back()->with('error', 'Cannot reschedule after cashier settlement or queue assignment.');
        }

        try {
            $currentDistinctPatients = DB::table('bookings')
                ->whereDate('booking_date', $data['new_date'])
                ->distinct('patient_id')
                ->count('patient_id');

            $alreadyBookedThisPatient = DB::table('bookings')
                ->whereDate('booking_date', $data['new_date'])
                ->where('patient_id', $userId)
                ->exists();

            $projectedDistinctPatients = $currentDistinctPatients + ($alreadyBookedThisPatient ? 0 : 1);
            if ($projectedDistinctPatients > 30) {
                return back()->with('error', 'Selected date is fully booked. Please choose another date.');
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Capacity check failed.');
        }

        $oldDate = Carbon::parse($booking->booking_date)->toDateString();

        $exists = DB::table('reschedule_requests')
            ->where('patient_id', $userId)
            ->where('base_reference', $booking->base_reference)
            ->whereDate('from_date', $oldDate)
            ->where('status', 'Pending')
            ->exists();
        if ($exists) {
            return back()->with('error', 'You already have a pending reschedule request for this booking.');
        }

        DB::table('reschedule_requests')->insert([
            'patient_id'    => $userId,
            'base_reference'=> $booking->base_reference,
            'from_date'     => $oldDate,
            'new_date'      => $data['new_date'],
            'status'        => 'Pending',
            'reason'        => $request->input('reason'),
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return back()->with('success', 'Reschedule request submitted. Waiting for admin approval.');
    }

    public function listRescheduleRequests()
    {
        $requests = DB::table('reschedule_requests as r')
            ->leftJoin('patients as p', 'r.patient_id', '=', 'p.id')
            ->select('r.*', 'p.name as patient_name', 'p.email as patient_email', 'p.phone as patient_phone')
            ->orderByDesc('r.created_at')
            ->get();

        // Provide the same patients dataset used in the admin dashboard for sidebar modals
        $patients = Patient::with('services')->get();

        return view('admin.reschedules', [
            'requests' => $requests,
            'patients' => $patients,
        ]);
    }

    public function approveReschedule(Request $request, $id)
    {
        $adminId = Auth::id();
        $req = DB::table('reschedule_requests')->where('id', $id)->first();
        if (!$req) {
            return back()->with('error', 'Request not found.');
        }
        if (strtolower((string)$req->status) !== 'pending') {
            return back()->with('error', 'Only pending requests can be approved.');
        }

        $rows = DB::table('bookings as b')
            ->join('services as s', 'b.service_id', '=', 's.id')
            ->where('b.base_reference', $req->base_reference)
            ->whereDate('b.booking_date', Carbon::parse($req->from_date)->toDateString())
            ->select('b.id', 'b.queue_number', 'b.settled_at', 'b.booking_date', 's.price', 'b.patient_id')
            ->get();
        if ($rows->isEmpty()) {
            return back()->with('error', 'No matching bookings found for this request.');
        }
        if ($rows->contains(fn($r) => !empty($r->queue_number) || !empty($r->settled_at))) {
            return back()->with('error', 'Cannot approve: booking already queued or settled.');
        }

        try {
            $patientId = (int)($rows->first()->patient_id ?? 0);
            $currentDistinctPatients = DB::table('bookings')
                ->whereDate('booking_date', $req->new_date)
                ->distinct('patient_id')
                ->count('patient_id');
            $alreadyBookedThisPatient = DB::table('bookings')
                ->whereDate('booking_date', $req->new_date)
                ->where('patient_id', $patientId)
                ->exists();
            $projectedDistinctPatients = $currentDistinctPatients + ($alreadyBookedThisPatient ? 0 : 1);
            if ($projectedDistinctPatients > 30) {
                return back()->with('error', 'Selected date is fully booked.');
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Capacity check failed.');
        }

        $first = $rows->first();
        $originalTime = Carbon::parse($first->booking_date)->format('H:i:s');
        if ($originalTime === '00:00:00') {
            $originalTime = '08:00:00';
        }
        $newDateTime = Carbon::parse($req->new_date . ' ' . $originalTime);

        DB::transaction(function () use ($req, $adminId, $newDateTime) {
            DB::table('bookings')
                ->where('base_reference', $req->base_reference)
                ->whereDate('booking_date', Carbon::parse($req->from_date)->toDateString())
                ->update([
                    'booking_date' => $newDateTime,
                    'updated_at' => now(),
                ]);

            DB::table('reschedule_requests')
                ->where('id', $req->id)
                ->update([
                    'status' => 'Approved',
                    'processed_by' => $adminId,
                    'processed_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        try {
            $patient = DB::table('patients')->where('id', $req->patient_id)->select('name','email')->first();
            if ($patient && !empty($patient->email)) {
                $when = Carbon::parse($newDateTime)->format('F d, Y h:i A');
                SendRescheduleEmail::dispatch($patient->name ?? 'Patient', $patient->email, $when, $req->base_reference)
                    ->afterResponse();
            }
        } catch (\Throwable $e) {
        }

        return back()->with('success', 'Reschedule approved and updated.');
    }

    public function rejectReschedule(Request $request, $id)
    {
        $adminId = Auth::id();
        $req = DB::table('reschedule_requests')->where('id', $id)->first();
        if (!$req) {
            return back()->with('error', 'Request not found.');
        }
        if (strtolower((string)$req->status) !== 'pending') {
            return back()->with('error', 'Only pending requests can be rejected.');
        }

        DB::table('reschedule_requests')
            ->where('id', $id)
            ->update([
                'status' => 'Rejected',
                'processed_by' => $adminId,
                'processed_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Reschedule request rejected.');
    }
}