<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use App\Models\PatientResult;
use App\Models\User; // for staff management
use App\Models\Service; // for services list
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StaffController extends Controller
{
    // -------------------------
    // DASHBOARD
    // -------------------------
    public function dashboard()
    {
        $staff = Auth::user();
        $profileDetails = [
            'Name' => $staff->name,
            'Email' => $staff->email,
        ];

        // Load services from the database, using only name and category
        $services = Service::query()
            ->select(['name', 'category'])
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        return view('staff.dashboard', compact('profileDetails', 'services'));
    }

    // -------------------------
    // AJAX - Patient Search
    // -------------------------
    public function searchPatient(Request $request)
    {
        $query = $request->get('query');

        $patients = Patient::where('id', 'like', "%{$query}%")
            ->orWhere('name', 'like', "%{$query}%")
            ->limit(10)
            ->get(['id', 'name']);

        return response()->json($patients);
    }

    // -------------------------
    // AJAX - Fetch booked services for a patient
    // -------------------------
    public function bookedServices(Request $request)
    {
        $patientId = $request->get('patient_id');

        if (!$patientId) {
            return response()->json([]);
        }

        // Fetch services from bookings where not Completed, joined with services table
        $fromBookings = DB::table('bookings as b')
            ->join('services as s', 'b.service_id', '=', 's.id')
            ->where('b.patient_id', $patientId)
            ->where(function ($q) {
                $q->whereNull('b.status')->orWhere('b.status', '!=', 'Completed');
            })
            ->distinct()
            ->get(['s.name', 's.category']);

        $merged = collect($fromBookings);

        if (Schema::hasTable('patient_services')) {
            if (Schema::hasColumn('patient_services', 'service_id')) {
                $fromPsId = DB::table('patient_services as ps')
                    ->join('services as s', 'ps.service_id', '=', 's.id')
                    ->where('ps.patient_id', $patientId)
                    ->when(Schema::hasColumn('patient_services', 'status'), function ($q) {
                        $q->where(function ($qq) {
                            $qq->whereNull('ps.status')->orWhere('ps.status', '!=', 'Completed');
                        });
                    })
                    ->distinct()
                    ->get(['s.name', 's.category']);
                $merged = $merged->merge($fromPsId);
            }

            if (Schema::hasColumn('patient_services', 'service_name')) {
                $fromPsName = DB::table('patient_services as ps')
                    ->join('services as s', 'ps.service_name', '=', 's.name')
                    ->where('ps.patient_id', $patientId)
                    ->when(Schema::hasColumn('patient_services', 'status'), function ($q) {
                        $q->where(function ($qq) {
                            $qq->whereNull('ps.status')->orWhere('ps.status', '!=', 'Completed');
                        });
                    })
                    ->distinct()
                    ->get(['s.name', 's.category']);
                $merged = $merged->merge($fromPsName);
            }
        }

        $services = $merged->unique('name')->sortBy('category')->values();

        return response()->json($services);
    }

    public function submitExam(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'lab_test_id' => 'required|string',
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $existing = PatientResult::where('patient_id', $request->patient_id)
            ->where('lab_test_id', $request->lab_test_id)
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'This patient already has results for this test. Please use Edit.');
        }

        $filePath = null;
        if ($request->hasFile('file')) {
            $originalName = $request->file('file')->getClientOriginalName();
            // Save using the original filename (no random hash)
            $filePath = $request->file('file')->storeAs('patient_results', $originalName, 'public');
        }

        $created = PatientResult::create([
            'patient_id' => $request->patient_id,
            'lab_test_id' => $request->lab_test_id,
            'file_path' => $filePath,
        ]);

        // When a result is submitted, mark the corresponding booking as Completed
        $service = Service::where('name', $request->lab_test_id)->first();
        if ($service) {
            DB::table('bookings')
                ->where('patient_id', $request->patient_id)
                ->where('service_id', $service->id)
                ->update([
                    'status' => 'Completed',
                    'updated_at' => now(),
                ]);
        }

        return redirect()->back()->with('success', 'Patient exam submitted successfully!');
    }

    // -------------------------
    // UPDATE EXAM
    // -------------------------
    public function updateExam(Request $request, $id)
    {
        $request->validate([
            'file' => 'nullable|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $result = PatientResult::findOrFail($id);

        if ($request->hasFile('file')) {
            $originalName = $request->file('file')->getClientOriginalName();
            $result->file_path = $request->file('file')->storeAs('patient_results', $originalName, 'public');
        }

        $result->save();

        // Ensure related bookings are marked Completed when result is updated
        $service = Service::where('name', $result->lab_test_id)->first();
        if ($service) {
            DB::table('bookings')
                ->where('patient_id', $result->patient_id)
                ->where('service_id', $service->id)
                ->update([
                    'status' => 'Completed',
                    'updated_at' => now(),
                ]);
        }

        return redirect()->back()->with('success', 'Patient exam updated successfully!');
    }

    // -------------------------
    // AJAX - Check if exam exists
    // -------------------------
    public function checkExisting(Request $request)
    {
        $existing = PatientResult::where('patient_id', $request->patient_id)
            ->where('lab_test_id', $request->lab_test_id)
            ->first();

        return response()->json([
            'exists' => $existing ? true : false,
            'id' => $existing->id ?? null,
        ]);
    }

    // -------------------------
    // LOGOUT
    // -------------------------
    public function logout()
    {
        Auth::logout();
        return redirect()->route('index')->with('success', 'Logged out successfully.');
    }

    // -------------------------
    // STAFF MANAGEMENT (admin)
    // -------------------------
    // List all staff
    public function index()
    {
        $staffs = User::where('role', 'staff')
            ->orWhere('role', 'admin')
            ->get();

        return view('admin.staff_list', compact('staffs'));
    }

    // Show edit form
    public function edit($id)
    {
        $staff = User::findOrFail($id);
        return view('admin.staff_edit', compact('staff'));
    }

    // Update staff info
    public function update(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $request->validate([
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

        $staff->update($request->only([
            'name',
            'email',
            'phone',
            'role',
            'gender',
            'birthdate',
            'street',
            'city',
            'region',
            'zip_code'
        ]));

        return redirect()->route('admin.staff_list')->with('success', 'Staff updated successfully!');
    }

    // Delete staff
    public function destroy($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();

        return redirect()->route('admin.staff_list')->with('success', 'Staff deleted successfully!');
    }

}
