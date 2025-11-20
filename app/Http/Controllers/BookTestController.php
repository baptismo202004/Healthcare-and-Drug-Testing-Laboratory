<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PatientService;
use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Redirect;
use App\Services\OcrService;
use Carbon\Carbon;

class BookTestController extends Controller
{
    // Show the book test form
    public function showForm()
    {
        $services = Service::all(); 
        return view('book_test', compact('services'));
    }

    // AJAX: check if a date is fully booked (30 unique patients per day)
    public function checkCapacity(Request $request)
    {
        $date = $request->query('date');
        if (!$date) {
            return response()->json(['ok' => false, 'message' => 'No date provided.'], 400);
        }
        try {
            $currentDistinctPatients = DB::table('bookings')
                ->whereDate('booking_date', $date)
                ->distinct('patient_id')
                ->count('patient_id');

            $full = $currentDistinctPatients >= 30;
            return response()->json([
                'ok' => true,
                'full' => $full,
                'count' => $currentDistinctPatients,
                'limit' => 30,
                'message' => $full ? 'This date is fully booked (maximum of 30 patients per day). Please choose another date.' : 'Slots available.',
            ]);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'message' => 'Capacity check failed.'], 500);
        }
    }

    // Handle form submission
    public function submitForm(Request $request, OcrService $ocrService)
    {
        $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'payment_method' => 'required|string|in:gcash,paymaya,cash',
            'reference_number' => 'nullable|string|required_if:payment_method,gcash,paymaya',
            // Require image proof for online payments
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048|required_if:payment_method,gcash,paymaya',
        ]);

        // Map the authenticated user to a patient record
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('book_test')->with('error', 'You must be logged in to book a test.');
        }

        // Try to find a patient record by the same email as the logged-in user
        $patient = DB::table('patients')->where('email', $user->email)->first();
        if (!$patient) {
            return redirect()->route('book_test')->with('error', 'No patient profile found for your account. Please create/complete your patient profile.');
        }

        $patientId = $patient->id;

        // Additional server-side checks based on selected method
        $paymentMethod = strtolower($request->input('payment_method'));
        $reference = (string) $request->input('reference_number', '');

        if (in_array($paymentMethod, ['gcash', 'paymaya'])) {
            // Reference must be digits only, no provider prefix
            // Check for duplicate reference number on the same day
            $existingBooking = DB::table('bookings')
                ->where('base_reference', $reference)
                ->whereDate('booking_date', $request->input('appointment_date'))
                ->exists();

            if ($existingBooking) {
                return Redirect::back()->withErrors([
                    'reference_number' => 'This reference number has already been used for a booking on this date. Please use a different reference number.',
                ])->withInput();
            }

            if (!preg_match('/^\d{8,20}$/', $reference)) {
                return Redirect::back()->withErrors([
                    'reference_number' => 'Reference must be digits only (e.g., 8031237651862).',
                ])->withInput();
            }


        DB::beginTransaction();
        try {
            $now = now();
            $appointmentDate = $request->input('appointment_date');

            // Enforce daily capacity: max 30 unique patients per day
            $currentDistinctPatients = DB::table('bookings')
                ->whereDate('booking_date', $appointmentDate)
                ->distinct('patient_id')
                ->count('patient_id');

            $alreadyBookedThisPatient = DB::table('bookings')
                ->whereDate('booking_date', $appointmentDate)
                ->where('patient_id', $patientId)
                ->exists();

            $projectedDistinctPatients = $currentDistinctPatients + ($alreadyBookedThisPatient ? 0 : 1);
            // Production: cap set to 30 patients per day
            if ($projectedDistinctPatients > 30) {
                return Redirect::back()->withErrors([
                    'appointment_date' => 'This date is fully booked (maximum of 30 patients per day). Please choose another date.',
                ])->withInput();
            }
            $paymentMethod = strtolower($request->input('payment_method')); // Normalize payment method

            // Preserve the patient-entered reference as base_reference.
            // For cash (no ref), generate a random base reference.
            $baseReference = $request->input('reference_number') ?: strtoupper(Str::random(10));

            // Handle optional payment proof upload
            $paymentProofPath = null;
            if (in_array($paymentMethod, ['gcash', 'paymaya']) && $request->hasFile('payment_proof')) {
                $file = $request->file('payment_proof');
                $filename = time() . '_' . $file->getClientOriginalName();
                $stored = $file->storeAs('uploads', $filename, 'public');
                $paymentProofPath = 'storage/' . $stored;
            }

            foreach ($request->input('service_id') as $serviceId) {
                $service = Service::findOrFail($serviceId); 

                // Insert into bookings table
                DB::table('bookings')->insert([
                    'patient_id'       => $patientId,   // ✅ corrected
                    'service_id'       => $service->id,
                    'booking_date'     => $appointmentDate,
                    'status'           => 'Pending',
                    'payment_method'   => $paymentMethod,
                    'payment_status'   => 'Pending',
                    // Keep unique by deriving a per-row reference number from base + service id
                    'reference_number' => $baseReference . '-' . $service->id,
                    'base_reference'   => $baseReference,
                    'payment_proof'    => $paymentProofPath,
                    'booked_at'        => $now,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ]);

                // Insert into patient_services table
                PatientService::create([
                    'patient_id'   => $patientId,     // ✅ corrected
                    'service_id'   => $service->id,
                    'service_name' => $service->name,
                    'price'        => $service->price,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }

            DB::commit();

            return redirect()->route('book_test')
                ->with('success', 'Lab test(s) booked successfully with payment method: ' . ucfirst($paymentMethod))
                ->with('ref_number', $baseReference);

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('book_test')->with('error', 'Booking failed: ' . $e->getMessage());
        }
    }
    }
}