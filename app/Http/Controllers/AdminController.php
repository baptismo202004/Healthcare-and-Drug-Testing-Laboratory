<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\Service;
use App\Models\LabResult;
use App\Models\Transaction;
use App\Models\PatientService;
use App\Models\AdditionalHardcopy;
use App\Models\User;
use App\Models\Booking; // 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon; // 
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use App\Jobs\SendStaffOtpEmail;

class AdminController extends Controller
{
    // ----------------------------
    // Dashboard
    // ----------------------------
    public function showPatients(Request $request)
    {
        // Patients with their services for sidebar tables and modals
        $patients = Patient::with('services')->get();

        // Lab results list for dashboard table
        $lab_results = LabResult::orderByDesc('created_at')->get();

        // Today's bookings summary/list (by created_at)
        $todayBookings = Booking::whereDate('created_at', Carbon::today())->count();
        $todayBookingsList = Booking::with(['patient', 'service'])
            ->whereDate('created_at', Carbon::today())
            ->orderByDesc('created_at')
            ->get();

        $filterDate = $request->input('filter_date') ? Carbon::parse($request->input('filter_date')) : Carbon::today();
        $queuesFilterApplied = $request->has('queues_filter');

        // Today's assigned queues (by settled_at date + with queue number)
        $todaysQueuesRaw = Booking::with(['patient', 'service'])
            ->whereBetween('settled_at', [$filterDate->copy()->startOfDay(), $filterDate->copy()->endOfDay()])
            ->whereNotNull('queue_number')
            ->orderBy('queue_number')
            ->get();

        // Group by base_reference to avoid duplicates across services in the same booking
        $todaysQueues = $todaysQueuesRaw
            ->groupBy('base_reference')
            ->map(function ($items) {
                $first = $items->first();
                return (object) [
                    'queue_number'   => $first->queue_number,
                    'base_reference' => $first->base_reference,
                    'patient'        => $first->patient,
                    'services'       => $items->map(function ($x) { return optional($x->service)->name; })->filter()->unique()->values()->all(),
                    'appointment_date'=> $first->booking_date,
                    'settled_at'     => $first->settled_at,
                ];
            })
            ->sortBy('queue_number')
            ->values();

        return view('admin.dashboard', compact('patients', 'lab_results', 'todayBookings', 'todayBookingsList', 'todaysQueues', 'filterDate', 'queuesFilterApplied'));
    }

    // ----------------------------
    // Patient Management
    // ----------------------------
    public function newPatientForm()
    {
        $services = Service::all();
        $patients = Patient::with('services')->latest()->get(); 

        return view('admin.new_patient', compact('services', 'patients'));
    }

    public function storeNewPatient(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:patients,email',
            'phone' => 'required|string',
            'birthdate' => 'required|date',
            'age' => 'nullable|integer',
            'gender' => 'required|string',
            'services' => 'required|array',
            'amount_given' => 'required|numeric|min:0',
        ]);

        // Create patient using actual schema columns
        $patient = Patient::create([
            'name' => $request->name,
            'email' => $request->email,
            // auto-generate a temporary password; Patient model mutator will hash it
            'password' => Str::random(12),
            'phone' => $request->phone,
            'birthdate' => $request->birthdate,
            'age' => $request->filled('birthdate') ? Carbon::parse($request->birthdate)->age : $request->age,
            'gender' => $request->gender,
            // Optional address fields if you later add to the form
            'street' => $request->input('street'),
            'city' => $request->input('city'),
            'region' => $request->input('region'),
            'zip_code' => $request->input('zip_code'),
        ]);

        $total = Service::whereIn('id', $request->services)->sum('price');
        $change = max($request->amount_given - $total, 0);

        $transaction = Transaction::create([
            'patient_id' => $patient->id,
            'amount' => $total,
            'status' => $request->amount_given >= $total ? 'paid' : 'partial',
        ]);

        $serviceDetails = Service::whereIn('id', $request->services)->get()->keyBy('id');
        $hasTransactionColumn = Schema::hasColumn('patient_services', 'transaction_id');
        $hasServiceNameColumn = Schema::hasColumn('patient_services', 'service_name');
        $hasPriceColumn = Schema::hasColumn('patient_services', 'price');

        foreach ($request->services as $serviceId) {
            $service = $serviceDetails->get($serviceId);

            $data = [
                'patient_id' => $patient->id,
                'service_id' => $serviceId,
            ];

            if ($hasServiceNameColumn && $service) {
                $data['service_name'] = $service->name;
            }

            if ($hasPriceColumn && $service) {
                $data['price'] = $service->price;
            }

            if ($hasTransactionColumn) {
                $data['transaction_id'] = $transaction->id;
            }

            PatientService::create($data);
        }

        return back()->with('success', 'New patient registered successfully!');
    }

    public function oldPatientSearch()
    {
        $patients = Patient::with('services')->get();
        $services = Service::all();

        return view('admin.old_patient', compact('patients', 'services'));
    }

    public function selectOldPatient(Request $request)
    {
        $search = $request->input('search');

        $selectedPatient = Patient::with('services')
            ->where('name', 'like', "%$search%")
            ->orWhere('email', 'like', "%$search%")
            ->orWhere('id', $search)
            ->first();

        if (!$selectedPatient) {
            return redirect()->back()->with('error', 'Patient not found.');
        }

        return view('admin.old_patient', [
            'selectedPatient' => $selectedPatient,
            'patients' => Patient::with('services')->get(),
            'services' => Service::all(),
        ]);
    }

    public function storeOldPatientService(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'services' => 'required|array',
            'amount_given' => 'required|numeric|min:0',
        ]);

        $total = Service::whereIn('id', $request->services)->sum('price');
        $change = max($request->amount_given - $total, 0);

        $transaction = Transaction::create([
            'patient_id' => $request->patient_id,
            'amount' => $total,
            'status' => $request->amount_given >= $total ? 'paid' : 'partial',
        ]);

        // Build service details and check optional columns on patient_services
        $serviceDetails = Service::whereIn('id', $request->services)->get()->keyBy('id');
        $hasTransactionColumn = Schema::hasColumn('patient_services', 'transaction_id');
        $hasServiceNameColumn = Schema::hasColumn('patient_services', 'service_name');
        $hasPriceColumn = Schema::hasColumn('patient_services', 'price');

        foreach ($request->services as $serviceId) {
            $service = $serviceDetails->get($serviceId);

            $data = [
                'patient_id' => $request->patient_id,
                'service_id' => $serviceId,
            ];

            if ($hasServiceNameColumn && $service) {
                $data['service_name'] = $service->name;
            }

            if ($hasPriceColumn && $service) {
                $data['price'] = $service->price;
            }

            if ($hasTransactionColumn) {
                $data['transaction_id'] = $transaction->id;
            }

            PatientService::create($data);
        }

        return redirect()->route('admin.old_patient')->with('success', 'Service added for old patient successfully!');
    }

    public function setReleaseDate(Request $request)
    {
        $request->validate([
            'release_date' => 'required|date',
            'patient_id' => 'required|exists:patients,id',
        ]);

        $patient = Patient::findOrFail($request->patient_id);
        $patient->release_date = $request->release_date;
        $patient->save();

        $this->sendSmsNotification($patient->contact, $request->release_date);

        return back()->with('success', 'Release date set and SMS notification sent!');
    }


    public function requestAdditionalHardcopy(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'payment_amount' => 'required|numeric|in:30',
        ]);

        // Try to link to the latest merged lab result by matching patient name
        $patient = Patient::findOrFail($request->patient_id);
        $labResult = \App\Models\LabResult::where('patient_name', $patient->name)
            ->orderByDesc('created_at')
            ->first();

        if (!$labResult) {
            return back()->withErrors([
                'hardcopy' => 'No lab result found for the selected patient. Please upload a lab result first.'
            ])->withInput();
        }

        AdditionalHardcopy::create([
            'patient_id' => $request->patient_id,
            'lab_result_id' => $labResult->id,
            'amount_paid' => $request->payment_amount,
            'status' => 'Pending',
        ]);

        return back()->with('success', 'Additional hardcopy request submitted and payment recorded!');
    }

    // ----------------------------
    // Staff Management
    // ----------------------------
    public function newStaffForm()
    {
        $positions = ['Staff'];
        $patients = \App\Models\Patient::with('services')->latest()->get();
        return view('admin.new_staff', compact('positions', 'patients'));
    }

    public function createStaff(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'position' => 'required|string',
        ]);

        $token = Str::random(64);
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'role' => 'staff',
            'position' => $validated['position'],
            'invited_by' => optional(Auth::user())->id,
            'created_at' => now(),
            'otp_hash' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ];

        // Store pending staff registration for 10 minutes (OTP validity)
        Cache::put('staff_reg_' . $token, $payload, now()->addMinutes(10));

        // Build a verification URL for the OTP entry page
        $verifyUrl = route('admin.staff.verify.form', ['token' => $token]);

        // Queue OTP email to avoid blocking the request
        SendStaffOtpEmail::dispatch($validated['name'], $validated['email'], $otp, $verifyUrl);

        return redirect()->route('admin.new_staff')
            ->with('otp_sent_success', 'OTP has been sent to ' . $validated['email'] . '. Please enter it below.')
            ->with('show_otp_modal', true)
            ->with('otp_token', $token)
            ->with('otp_email', $validated['email']);
    }

    public function staffList()
    {
        $staffs = User::where('role', 'staff')->get();
        $patients = \App\Models\Patient::with('services')->get();
        return view('admin.staff_list', compact('staffs', 'patients'));
    }

    public function confirmStaffRegistration(Request $request, $token)
    {
        $cacheKey = 'staff_reg_' . $token;
        $payload = Cache::pull($cacheKey);

        if (!$payload) {
            return view('admin.staff_confirmed', ['status' => 'invalid']);
        }

        if (User::where('email', $payload['email'])->exists()) {
            return view('admin.staff_confirmed', ['status' => 'already']);
        }

        $user = User::create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'password' => $payload['password_hash'],
            'role' => 'staff',
        ]);

        if (Schema::hasColumn('users', 'email_verified_at')) {
            $user->email_verified_at = now();
            $user->save();
        }

        return view('admin.staff_confirmed', ['status' => 'success']);
    }

    /**
     * Show the OTP verification form for staff registration
     */
    public function showStaffOtpForm(Request $request, $token)
    {
        $cacheKey = 'staff_reg_' . $token;
        $payload = Cache::get($cacheKey);

        if (!$payload) {
            return view('admin.staff_confirmed', ['status' => 'invalid']);
        }

        return view('admin.staff_verify_otp', [
            'token' => $token,
            'email' => $payload['email'] ?? null,
            'name'  => $payload['name'] ?? null,
        ]);
    }

    /**
     * Verify the OTP and finalize staff account creation
     */
    public function verifyStaffOtp(Request $request, $token)
    {
        $request->validate([
            'otp' => 'required|digits:6',
        ]);

        $cacheKey = 'staff_reg_' . $token;
        $payload = Cache::get($cacheKey);

        if (!$payload) {
            return view('admin.staff_confirmed', ['status' => 'invalid']);
        }

        // Check expiration
        $expiresAt = isset($payload['otp_expires_at']) ? Carbon::parse($payload['otp_expires_at']) : null;
        if (!$expiresAt || now()->greaterThan($expiresAt)) {
            Cache::forget($cacheKey);
            return redirect()->route('admin.new_staff')
            ->with('show_otp_modal', true)
            ->with('otp_token', $token)
            ->with('otp_email', $payload['email'])
            ->withErrors(['otp' => 'OTP has expired. Please ask the admin to re-register.']);
        }

        // Validate OTP
        if (!isset($payload['otp_hash']) || !Hash::check($request->input('otp'), $payload['otp_hash'])) {
            return redirect()->route('admin.new_staff')
            ->with('show_otp_modal', true)
            ->with('otp_token', $token)
            ->with('otp_email', $payload['email'])
            ->withErrors(['otp' => 'Invalid OTP. Please try again.']);
        }

        if (User::where('email', $payload['email'])->exists()) {
            Cache::forget($cacheKey);
            return view('admin.staff_confirmed', ['status' => 'already']);
        }

        $user = User::create([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'password' => $payload['password_hash'],
            'role' => 'staff',
        ]);

        if (Schema::hasColumn('users', 'email_verified_at')) {
            $user->email_verified_at = now();
            $user->save();
        }

        Cache::forget($cacheKey);

        return redirect()->route('admin.staff_list')->with('success', 'Staff account for ' . $user->email . ' has been activated.');
    }

    public function editStaff($id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);
        $positions = ['MedTech', 'Nurse', 'Receptionist', 'Doctor'];
        return view('admin.edit_staff', compact('staff', 'positions'));
    }

    public function updateStaff(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|unique:users,email,' . $id,
            'phone'     => 'nullable|string|max:20',
            'role'      => 'required|in:admin,staff',
            'birthdate' => 'nullable|date',
            'gender'    => 'nullable|in:Male,Female',
            'street'    => 'nullable|string|max:255',
            'city'      => 'nullable|string|max:255',
            'region'    => 'nullable|string|max:255',
            'zip_code'  => 'nullable|string|max:20',
        ]);

        if (!empty($validated['birthdate'])) {
            $validated['age'] = Carbon::parse($validated['birthdate'])->age;
        }

        $staff->update($validated);

        return redirect()->route('admin.staff.edit', $id)
            ->with('success', 'Staff details updated successfully.');
    }

    public function deleteStaff($id)
    {
        $staff = User::where('role', 'staff')->findOrFail($id);
        $staff->delete();
        return back()->with('success', 'Staff deleted successfully!');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/index')->with('success', 'You have been logged out.');
    }

    // ----------------------------
    // Payments Review (Admin)
    // ----------------------------
    public function payments(Request $request)
    {
        // List bookings awaiting payment confirmation
        $pendingPayments = Booking::query()
            ->with(['patient', 'service'])
            ->where('payment_status', 'Pending')
            ->orderByDesc('created_at')
            ->get();

        $pendingPaymentsGrouped = $pendingPayments
            ->groupBy('base_reference')
            ->map(function ($items) {
                $first = $items->first();
                $proofItem = $items->first(function ($x) { return !empty($x->payment_proof); });
                return (object) [
                    'base_reference' => $first->base_reference,
                    'patient' => $first->patient,
                    'services' => $items->map(function ($x) { return optional($x->service)->name; })->filter()->unique()->values()->all(),
                    'booking_date' => $first->booking_date,
                    'payment_method' => $first->payment_method,
                    'reference_number' => $first->reference_number,
                    'payment_proof' => optional($proofItem)->payment_proof,
                    'payment_status' => $first->payment_status,
                ];
            })
            ->values();

        // Also load patients for modal dropdowns in the sidebar
        $patients = Patient::all();

        // Pending additional hardcopy requests
        $pendingHardcopies = AdditionalHardcopy::with(['patient','labResult'])
            ->where('status', 'Pending')
            ->orderByDesc('created_at')
            ->get();

        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');
        $date = $request->input('date');
        $dateField = $request->input('date_field');
        if (!in_array($dateField, ['booking_date'])) {
            $dateField = 'booking_date';
        }

        if ($date) {
            $dateFrom = $date;
            $dateTo = $date;
        }

        if (!$dateFrom && !$dateTo && $request->input('tab') === 'history') {
            $today = Carbon::today()->toDateString();
            $dateFrom = $today;
            $dateTo = $today;
        }

        $paymentHistoryQuery = Booking::query()
            ->with(['patient', 'service'])
            ->where('payment_status', 'Paid');

        if ($dateFrom) {
            $paymentHistoryQuery->whereDate($dateField, '>=', $dateFrom);
        }
        if ($dateTo) {
            $paymentHistoryQuery->whereDate($dateField, '<=', $dateTo);
        }

        $paymentHistory = $paymentHistoryQuery
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        // Pending Refunds (group-level)
        $pendingRefunds = Booking::with(['patient','service'])
            ->where(function ($q) {
                $q->where('refund_status', 'RefundPending')
                  ->orWhere(function ($qq) {
                      $qq->where('status', 'Cancelled')
                         ->where('payment_status', 'Paid')
                         ->whereNull('refund_status');
                  });
            })
            ->orderByDesc('updated_at')
            ->get();

        $pendingRefundsGrouped = $pendingRefunds
            ->groupBy(function ($b) {
                $date = optional($b->booking_date)->format('Y-m-d');
                return ($b->base_reference ?: 'N/A') . '|' . $date;
            })
            ->map(function ($items) {
                $first = $items->first();
                $total = $items->sum(function ($x) { return optional($x->service)->price ?? 0; });
                return (object) [
                    'base_reference' => $first->base_reference,
                    'patient'        => $first->patient,
                    'services'       => $items->map(function ($x) { return optional($x->service)->name; })->filter()->unique()->values()->all(),
                    'booking_date'   => $first->booking_date,
                    'total_price'    => $total,
                    'refund_amount'  => $total * 0.5,
                    'refund_status'  => 'RefundPending',
                ];
            })
            ->values();

        return view('admin.payments', compact('pendingPayments', 'pendingPaymentsGrouped', 'patients', 'paymentHistory', 'pendingHardcopies', 'pendingRefundsGrouped'));
    }

    // ----------------------------
    // Finance Report (Admin)
    // ----------------------------
    public function financeReport(Request $request)
    {
        $status = strtolower($request->query('status', 'all'));
        $time   = strtolower($request->query('time', ''));

        $fromDate = null; $toDate = null;
        if (in_array($time, ['today','weekly','monthly','yearly'], true)) {
            switch ($time) {
                case 'today':
                    $from = Carbon::today();
                    $to   = Carbon::today()->endOfDay();
                    break;
                case 'weekly':
                    $from = Carbon::now()->startOfWeek();
                    $to   = Carbon::now()->endOfWeek();
                    break;
                case 'monthly':
                    $from = Carbon::now()->startOfMonth();
                    $to   = Carbon::now()->endOfMonth();
                    break;
                case 'yearly':
                    $from = Carbon::now()->startOfYear();
                    $to   = Carbon::now()->endOfYear();
                    break;
            }
            $fromDate = $from->toDateString();
            $toDate   = $to->toDateString();
        }

        $exact = $request->query('date');
        if (!empty($exact)) {
            try {
                $d = Carbon::parse($exact);
                $fromDate = $d->toDateString();
                $toDate   = $d->toDateString();
            } catch (\Exception $e) {}
        }

        $online = collect();
        $cash   = collect();

        $online = DB::table('bookings as b')
            ->join('patients as p', 'b.patient_id', '=', 'p.id')
            ->join('services as s', 'b.service_id', '=', 's.id')
            ->where(function($qq){
                $qq->whereRaw("LOWER(TRIM(b.payment_method)) <> 'cash'")
                   ->orWhereNull('b.payment_method')
                   ->orWhereRaw("TRIM(b.payment_method) = ''");
            })
            ->whereIn(DB::raw('LOWER(TRIM(b.payment_status))'), ['paid', 'pending'])
            ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
                $q->whereBetween(DB::raw('DATE(b.booking_date)'), [$fromDate, $toDate]);
            })
            ->select(
                'b.base_reference',
                'b.booking_date',
                'b.payment_method',
                'b.payment_status',
                'p.name as patient_name',
                DB::raw('SUM(s.price) as total_price')
            )
            ->groupBy('b.base_reference', 'b.booking_date', 'b.payment_method', 'b.payment_status', 'p.name')
            ->get()
            ->map(function ($r) {
                $dateStr = $r->booking_date ? date('Y-m-d', strtotime($r->booking_date)) : null;
                return (object) [
                    'type'            => 'Online',
                    'base_reference'  => $r->base_reference,
                    'patient_name'    => $r->patient_name,
                    'payment_method'  => strtoupper($r->payment_method ?? 'GCASH'),
                    'payment_status'  => $r->payment_status ?? 'Paid',
                    'booking_date'    => $dateStr,
                    'amount'          => round(((float) ($r->total_price ?? 0)) / 2, 2),
                ];
            });

        $cash = DB::table('bookings as b')
            ->leftJoin('patients as p', 'b.patient_id', '=', 'p.id')
            ->leftJoin('services as s', 'b.service_id', '=', 's.id')
            ->whereRaw('LOWER(TRIM(b.payment_status)) = ?', ['paid'])
            ->whereRaw('LOWER(TRIM(b.payment_method)) = ?', ['cash'])
            ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
                $q->whereBetween(DB::raw('DATE(b.booking_date)'), [$fromDate, $toDate]);
            })
            ->select(
                'b.base_reference',
                'b.booking_date',
                'b.payment_status',
                'p.name as patient_name',
                DB::raw('SUM(COALESCE(s.price,0)) as total_price')
            )
            ->groupBy('b.base_reference', 'b.booking_date', 'b.payment_status', 'p.name')
            ->get()
            ->map(function ($r) {
                $dateStr = $r->booking_date ? date('Y-m-d', strtotime($r->booking_date)) : null;
                return (object) [
                    'type'            => 'Cash',
                    'base_reference'  => $r->base_reference,
                    'patient_name'    => $r->patient_name,
                    'payment_method'  => 'CASH',
                    'payment_status'  => $r->payment_status ?? 'Paid',
                    'booking_date'    => $dateStr,
                    'amount'          => round(((float) ($r->total_price ?? 0)), 2),
                ];
            });

        // Walk-in cash payments recorded in transactions table (no bookings rows)
        $walkin = DB::table('transactions as t')
            ->leftJoin('patients as p', 't.patient_id', '=', 'p.id')
            ->when($fromDate && $toDate, function ($q) use ($fromDate, $toDate) {
                $q->whereBetween(DB::raw('DATE(t.created_at)'), [$fromDate, $toDate]);
            })
            ->select('t.id', 't.created_at', 't.amount', 't.status', 'p.name as patient_name')
            ->get()
            ->map(function ($r) {
                $dateStr = $r->created_at ? date('Y-m-d', strtotime($r->created_at)) : null;
                return (object) [
                    'type'            => 'Cash',
                    'base_reference'  => 'WALKIN-' . str_pad((string)$r->id, 6, '0', STR_PAD_LEFT),
                    'patient_name'    => $r->patient_name,
                    'payment_method'  => 'CASH',
                    'payment_status'  => ucfirst(strtolower((string)$r->status)),
                    'booking_date'    => $dateStr,
                    'amount'          => round(((float) ($r->amount ?? 0)), 2),
                ];
            });

        $items = match ($status) {
            'online' => $online,
            'cash'   => $cash->concat($walkin),
            default  => $online->concat($cash)->concat($walkin),
        };

        $items = $items->sortByDesc(function ($x) { return $x->booking_date . '|' . $x->base_reference; })->values();

        $summary = [
            'range'         => [$fromDate, $toDate],
            'online_total'  => round($online->sum('amount'), 2),
            'cash_total'    => round($cash->sum('amount') + $walkin->sum('amount'), 2),
            'grand_total'   => round($items->sum('amount'), 2),
            'online_count'  => $online->count(),
            'cash_count'    => $cash->count() + $walkin->count(),
            'total_count'   => $items->count(),
        ];

        if ($request->boolean('download')) {
            $label = $time ?: '';
            $dateParam = $request->query('date');
            if (!empty($dateParam)) {
                $safeDate = preg_replace('/[^0-9\-]/', '', $dateParam);
                $label = 'date_' . $safeDate;
            }
            if ($label === '') { $label = 'all'; }
            $filename = 'finance_report_' . $label . '_' . $status . '_' . date('Ymd_His') . '.csv';
            $lines = [];
            $lines[] = 'Type,Base Reference,Patient,Payment Method,Payment Status,Booking Date,Amount';
            foreach ($items as $r) {
                $lines[] = implode(',', [
                    $r->type,
                    $r->base_reference,
                    '"' . str_replace('"', '""', $r->patient_name) . '"',
                    $r->payment_method,
                    ($r->payment_status ?? ''),
                    $r->booking_date,
                    number_format($r->amount, 2, '.', ''),
                ]);
            }
            $csv = implode("\n", $lines);
            return response($csv, 200, [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename=' . $filename,
            ]);
        }

        return response()->json([
            'summary' => $summary,
            'items'   => $items,
        ]);
    }

    /**
     * Approve an additional hardcopy request
     */
    public function approveAdditionalHardcopy($id)
    {
        $hardcopy = AdditionalHardcopy::findOrFail($id);
        $hardcopy->status = 'Completed';
        $hardcopy->save();

        return back()->with('success', 'Additional hardcopy request approved.');
    }

    /**
     * Reject an additional hardcopy request
     */
    public function rejectAdditionalHardcopy($id)
    {
        $hardcopy = AdditionalHardcopy::findOrFail($id);
        $hardcopy->status = 'Rejected';
        $hardcopy->save();

        return back()->with('success', 'Additional hardcopy request rejected.');
    }
}
