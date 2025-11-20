<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    /**
     * Show payment history of the logged-in user (only successful payments).
     */
    public function index()
    {
        $user = Auth::user();

        $bookings = DB::table('bookings as b')
            ->join('services as s', 'b.service_id', '=', 's.id')
            ->join('patients as p', 'b.patient_id', '=', 'p.id')
            ->where('b.patient_id', $user->id)
            ->where('b.payment_status', 'Paid')
            ->select(
                'p.name as patient_name',
                'b.payment_status',
                'b.payment_method',
                'b.base_reference',
                'b.booking_date',
                DB::raw('GROUP_CONCAT(s.name SEPARATOR ", ") as service_names'),
                DB::raw('SUM(s.price) as total_price')
            )
            ->groupBy('p.name', 'b.payment_status', 'b.payment_method', 'b.base_reference', 'b.booking_date')
            ->orderByDesc('b.booking_date')
            ->get();

        // Compute 50% downpayment for each booking group
        foreach ($bookings as $booking) {
            $booking->downpayment = $booking->total_price / 2;
        }

        return view('payment', compact('bookings'));
    }

    /**
     * Upload payment proof (for patient).
     */
    public function uploadProof(Request $request, $bookingId)
    {
        $request->validate([
            'proof' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $userId = Auth::id();

        $booking = DB::table('bookings')
            ->where('id', $bookingId)
            ->where('patient_id', $userId)
            ->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }

        $file = $request->file('proof');
        $filename = time() . '_' . $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads', $filename, 'public');

        DB::table('bookings')
            ->where('id', $bookingId)
            ->update([
                'payment_proof'  => 'storage/' . $filePath,
                'payment_status' => 'Pending', // Waiting for admin approval
                'updated_at'     => now(),
            ]);

        return redirect()->back()->with('success', 'Payment proof uploaded successfully. Awaiting admin approval.');
    }

    /**
     * Approve payment (for admin).
     */
    public function approvePayment($bookingId)
    {
        $booking = DB::table('bookings')->where('id', $bookingId)->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }

        DB::table('bookings')->where('id', $bookingId)->update([
            'payment_status' => 'Paid',
            'updated_at'     => now(),
        ]);

        // If this booking (or its group) was already cancelled, mark refund pending
        if ($booking && strtolower($booking->status ?? '') === 'cancelled') {
            $dateOnly = $booking->booking_date ? date('Y-m-d', strtotime($booking->booking_date)) : null;
            DB::table('bookings')
                ->where('base_reference', $booking->base_reference)
                ->when($dateOnly, fn($q) => $q->whereDate('booking_date', $dateOnly))
                ->where('status', 'Cancelled')
                ->update([
                    'refund_status' => 'RefundPending',
                    'updated_at'    => now(),
                ]);
        }

        // Fetch patient and service details for the ticket email
        $details = DB::table('bookings as b')
            ->join('patients as p', 'b.patient_id', '=', 'p.id')
            ->join('services as s', 'b.service_id', '=', 's.id')
            ->where('b.id', $bookingId)
            ->select('p.email', 'p.name as patient_name', 'b.booking_date', 'b.base_reference', 'b.reference_number', 's.name as service_name', 's.price')
            ->first();

        if ($details && $details->email) {
            $appointmentDate = $details->booking_date ? date('F d, Y', strtotime($details->booking_date)) : 'N/A';
            $downpayment = is_numeric($details->price) ? ($details->price / 2) : null;
            $data = [
                'patient_name'   => $details->patient_name ?? 'Patient',
                'appointmentDate'=> $appointmentDate,
                'service_name'   => $details->service_name ?? 'Selected Service',
                'reference'      => $details->reference_number ?? $details->base_reference ?? (string)$bookingId,
                'downpayment'    => $downpayment,
            ];

            // Send a simple ticket email
            try {
                Mail::send('emails.booking_ticket', $data, function ($message) use ($details) {
                    $message->to($details->email, $details->patient_name ?? null)
                        ->subject('Your Booking Ticket - HealthCare Diagnostic');
                });
            } catch (\Throwable $e) {
                // Log silently, but do not block admin flow
            }
        }

        return redirect()->back()->with('success', 'Payment approved successfully and ticket emailed to the patient.');
    }

    /**
     * Approve all pending bookings under a base reference (for admin).
     */
    public function approvePaymentGroup($baseReference)
    {
        $bookings = DB::table('bookings')
            ->where('base_reference', $baseReference)
            ->where('payment_status', 'Pending')
            ->get();

        if ($bookings->isEmpty()) {
            return redirect()->back()->with('error', 'No pending bookings found for this group.');
        }

        DB::table('bookings')
            ->where('base_reference', $baseReference)
            ->where('payment_status', 'Pending')
            ->update([
                'payment_status' => 'Paid',
                'updated_at'     => now(),
            ]);

        // If any in the group are already cancelled, mark refund pending for that group
        $hasCancelled = DB::table('bookings')
            ->where('base_reference', $baseReference)
            ->where('status', 'Cancelled')
            ->exists();
        if ($hasCancelled) {
            DB::table('bookings')
                ->where('base_reference', $baseReference)
                ->where('status', 'Cancelled')
                ->update([
                    'refund_status' => 'RefundPending',
                    'updated_at'    => now(),
                ]);
        }

        // Send a single booking ticket email for the group (if patient email is available)
        try {
            $rows = DB::table('bookings as b')
                ->join('patients as p', 'b.patient_id', '=', 'p.id')
                ->join('services as s', 'b.service_id', '=', 's.id')
                ->where('b.base_reference', $baseReference)
                ->select('p.name as patient_name', 'p.email', 'b.booking_date', 'b.reference_number', 's.name as service_name', 's.price')
                ->get();

            if ($rows->isNotEmpty() && !empty($rows->first()->email)) {
                $patientName = $rows->first()->patient_name ?? 'Patient';
                $patientEmail = $rows->first()->email;
                $appointmentDate = $rows->first()->booking_date ? date('F d, Y', strtotime($rows->first()->booking_date)) : 'N/A';
                $serviceList = $rows->pluck('service_name')->unique()->implode(' / ');
                $totalPrice = $rows->sum(function($r){ return is_numeric($r->price) ? (float)$r->price : 0; });
                $downpayment = $totalPrice > 0 ? ($totalPrice / 2) : null;
                $reference = $rows->first()->reference_number ?: $baseReference;

                $data = [
                    'patient_name'    => $patientName,
                    'appointmentDate' => $appointmentDate,
                    'service_name'    => $serviceList ?: 'Selected Services',
                    'reference'       => $reference,
                    'downpayment'     => $downpayment,
                ];

                Mail::send('emails.booking_ticket', $data, function ($message) use ($patientEmail, $patientName) {
                    $message->to($patientEmail, $patientName)
                        ->subject('Your Booking Ticket - HealthCare Diagnostic');
                });
            }
        } catch (\Throwable $e) {
            // Silently ignore email issues to not block the admin action
        }

        return redirect()->back()->with('success', 'All services under this reference were approved and ticket emailed to the patient.');
    }

    /**
     * Reject payment (for admin).
     */
    public function rejectPayment($bookingId)
    {
        $booking = DB::table('bookings')->where('id', $bookingId)->first();

        if (!$booking) {
            return redirect()->back()->with('error', 'Booking not found.');
        }

        DB::table('bookings')->where('id', $bookingId)->update([
            'payment_status' => 'Rejected',
            'status'         => 'Pending',
            'updated_at'     => now(),
        ]);

        return redirect()->back()->with('success', 'Payment rejected.');
    }


    public function rejectPaymentGroup($baseReference)
    {
        $bookings = DB::table('bookings')
            ->where('base_reference', $baseReference)
            ->where('payment_status', 'Pending')
            ->get();

        if ($bookings->isEmpty()) {
            return redirect()->back()->with('error', 'No pending bookings found for this group.');
        }

        DB::table('bookings')
            ->where('base_reference', $baseReference)
            ->where('payment_status', 'Pending')
            ->update([
                'payment_status' => 'Rejected',
                'status'         => 'Pending',
                'updated_at'     => now(),
            ]);

        return redirect()->back()->with('success', 'All services under this reference were rejected.');
    }

    public function markRefundedGroup(Request $request, $baseReference)
    {
        $request->validate([
            'appointment_date' => 'required|date',
            'refund_reference' => 'required|string|max:255',
            'refund_proof' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
        ]);

        $date = $request->input('appointment_date');

      
        $rows = DB::table('bookings as b')
            ->join('patients as p', 'b.patient_id', '=', 'p.id')
            ->join('services as s', 'b.service_id', '=', 's.id')
            ->where('b.base_reference', $baseReference)
            ->whereDate('b.booking_date', $date)
            ->select('b.id', 'b.patient_id', 'p.name as patient_name', 'p.email', 's.name as service_name', 's.price', 'b.refund_status')
            ->get();

        if ($rows->isEmpty()) {
            return back()->with('error', 'Refund group not found for the provided date.');
        }

        $patientEmail = $rows->first()->email ?? null;
        $patientName = $rows->first()->patient_name ?? 'Patient';
        $totalPrice = $rows->sum(function($r){ return is_numeric($r->price) ? (float)$r->price : 0; });
        $refundAmount = $totalPrice * 0.5;

        $refundProofPath = null;
        if ($request->hasFile('refund_proof')) {
            try {
                $file = $request->file('refund_proof');
                $filename = time() . '_' . $file->getClientOriginalName();
                $stored = $file->storeAs('uploads/refunds', $filename, 'public');
                $refundProofPath = 'storage/' . $stored; // public URL path
            } catch (\Throwable $e) {
                // If upload fails, keep null but proceed (admin can retry)
            }
        }

        DB::table('bookings')
            ->where('base_reference', $baseReference)
            ->whereDate('booking_date', $date)
            ->update([
                'refund_status'   => 'Refunded',
                'refund_reference'=> $request->input('refund_reference'),
                'refund_proof'    => $refundProofPath,
                'refunded_at'     => now(),
                'refunded_by'     => Auth::id(),
                'updated_at'      => now(),
            ]);

        // Email notification (if email exists)
        if ($patientEmail) {
            $data = [
                'patient_name'   => $patientName,
                'appointmentDate'=> date('F d, Y', strtotime($date)),
                'base_reference' => $baseReference,
                'refund_amount'  => $refundAmount,
                'refund_reference'=> $request->input('refund_reference'),
                'notes'          => $request->input('refund_notes'),
            ];
            try {
                Mail::send('emails.refund_completed', $data, function ($message) use ($patientEmail, $patientName) {
                    $message->to($patientEmail, $patientName)->subject('Refund Completed - HealthCare Diagnostic');
                });
            } catch (\Throwable $e) {
                // ignore email failures
            }
        }

        return back()->with('success', 'Refund marked as completed and email sent to patient (if email is on file).');
    }

    /**
     * Reject a refund request (admin action).
     */
    public function rejectRefundGroup(Request $request, $baseReference)
    {
        $request->validate([
            'appointment_date' => 'required|date',
            'refund_notes' => 'nullable|string',
        ]);

        $date = $request->input('appointment_date');

        $row = DB::table('bookings as b')
            ->join('patients as p', 'b.patient_id', '=', 'p.id')
            ->where('b.base_reference', $baseReference)
            ->whereDate('b.booking_date', $date)
            ->select('p.name as patient_name', 'p.email')
            ->first();

        if (!$row) {
            return back()->with('error', 'Refund group not found for the provided date.');
        }

        DB::table('bookings')
            ->where('base_reference', $baseReference)
            ->whereDate('booking_date', $date)
            ->update([
                'refund_status'   => 'RefundRejected',
                'refund_notes'    => $request->input('refund_notes'),
                'updated_at'      => now(),
            ]);

        // Email notification to patient about rejection
        if (!empty($row->email)) {
            $data = [
                'patient_name'   => $row->patient_name ?? 'Patient',
                'appointmentDate'=> date('F d, Y', strtotime($date)),
                'base_reference' => $baseReference,
                'notes'          => $request->input('refund_notes'),
            ];
            try {
                Mail::send('emails.refund_rejected', $data, function ($message) use ($row) {
                    $message->to($row->email, $row->patient_name ?? null)->subject('Refund Update - HealthCare Diagnostic');
                });
            } catch (\Throwable $e) {
                // ignore email failures
            }
        }

        return back()->with('success', 'Refund rejected and patient notified via email (if available).');
    }
}
