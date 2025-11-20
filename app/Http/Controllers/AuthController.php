<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Patient;
use App\Models\LabResult; // make sure this model exists
use App\Models\LabTest;
use App\Models\Service; // services for staff lab test selection
use App\Models\Booking;

class AuthController extends Controller
{
    // ----------------
    // LOGIN / LOGOUT
    // ----------------
    public function showLoginForm(Request $request)
    {
        return redirect()->route('index', ['openLogin' => 1])
            ->with('openLogin', true);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // Determine the guard and redirect route based on user type
        $user = User::where('email', $request->email)->first();
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::guard('web')->login($user);
            $request->session()->regenerate();

            $redirect_url = $user->role === 'admin' 
                ? route('admin.dashboard') 
                : route('staff.dashboard');

            if ($request->ajax()) {
                return response()->json(['redirect_url' => $redirect_url]);
            }
            return redirect($redirect_url);
        }

        $patient = Patient::where('email', $request->email)->first();
        if ($patient && Hash::check($request->password, $patient->password)) {
            Auth::guard('patient')->login($patient);
            $request->session()->regenerate();

            if ($request->ajax()) {
                return response()->json(['redirect_url' => route('dashboard')]);
            }
            return redirect()->route('dashboard');
        }

        // If login fails
        if ($request->ajax()) {
            return response()->json(['message' => 'The provided credentials do not match our records.'], 401);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        if (Auth::guard('patient')->check()) {
            Auth::guard('patient')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }

    // ----------------
    // DASHBOARDS
    // ----------------
    public function adminDashboard()
{
    $admin = Auth::guard('web')->user();
    $patients = Patient::all();
    $lab_results = LabResult::latest()->get(); // fetch all lab results

    return view('admin.dashboard', compact('admin', 'patients', 'lab_results'));
}
public function patientDashboard()
{
    $patient = Auth::guard('patient')->user();

    // Fetch the patient’s lab results
    $results = LabResult::where('patient_name', $patient->name)
        ->orderBy('created_at', 'desc')
        ->get();

    // Latest queue assignment for this patient (most recently settled)
    $latestQueue = Booking::query()
        ->where('patient_id', $patient->id)
        ->whereNotNull('queue_number')
        ->orderByDesc('settled_at')
        ->orderByDesc('updated_at')
        ->select(['queue_number', 'booking_date', 'settled_at'])
        ->first();

    $downloadedIds = [];
    try {
        $downloadedIds = DB::table('lab_result_downloads')
            ->where('patient_id', $patient->id)
            ->pluck('lab_result_id')
            ->toArray();
    } catch (\Throwable $e) {
        $downloadedIds = [];
    }

    return view('dashboard', compact('patient', 'results', 'latestQueue', 'downloadedIds'));
}


    public function staffDashboard()
    {
        $user = auth()->user();
        $profileDetails = [
            'Name'  => $user->name,
            'Email' => $user->email,
            'Role'  => $user->role ?? 'Staff',
        ];
        // Load services grouped by category for Lab Test selection (use name only)
        $services = Service::query()
            ->select(['name', 'category'])
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        $patients = Patient::with(['bookings.service', 'services'])->get();

        return view('staff.dashboard', compact('profileDetails', 'services', 'patients'));
    }

    public function editStaff($id)
    {
        $staff = User::findOrFail($id);
        return view('admin.edit_staff', compact('staff'));
    }

    public function updateStaff(Request $request, $id)
    {
        $staff = User::findOrFail($id);
        $staff->update($request->only(['name', 'email', 'role']));
        return redirect()->route('admin.staff.list')->with('success', 'Staff updated successfully!');
    }

    public function destroyStaff($id)
    {
        $staff = User::findOrFail($id);
        $staff->delete();
        return redirect()->route('admin.staff.list')->with('success', 'Staff deleted successfully!');
    }

    // ----------------
    // PASSWORD RESET
    // ----------------
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Determine which provider this email belongs to
        $user = User::where('email', $request->email)->first();
        $patient = $user ? null : Patient::where('email', $request->email)->first();

        if (!$user && !$patient) {
            return back()->withErrors(['email' => __(
                Password::INVALID_USER
            )]);
        }

        $brokerName = $user ? 'users' : 'patients';
        $subject = $user ?: $patient;

        // Create a single token (this deletes any previous token for this user)
        $token = Password::broker($brokerName)->createToken($subject);

        // Build reset URL (same one used by the email and by in-app redirect)
        $resetUrl = url(route('password.reset', ['token' => $token], false))
            . '?email=' . urlencode($request->email);

        // Send a minimal custom email so we control the exact link and avoid generating another token
        try {
            Mail::send('auth.reset_password_email', ['url' => $resetUrl, 'name' => $subject->name], function ($message) use ($request) {
                $message->to($request->email)
                    ->subject('Reset Your Password');
            });
        } catch (\Throwable $e) {
            return back()->withErrors(['email' => 'Failed to send reset email. Please try again.']);
        }

        return back()->with([
            'status' => __('passwords.sent'),
            'resetToken' => $token, // used for in-app redirect
        ]);
    }

    public function showResetPasswordForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::broker('users')->reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            $status = Password::broker('patients')->reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($patient, $password) {
                    $patient->forceFill([
                        'password' => Hash::make($password),
                    ])->save();
                }
            );
        }

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('index')->with(['status' => __($status), 'openLogin' => true])
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function labResultsIndex()
    {
        $results = LabResult::with('patient')->latest()->get();
        return view('admin.lab_results', compact('results'));
    }

    public function storeLabResult(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:patients,id',
            'test_name' => 'required|string|max:255',
            'test_date' => 'required|date',
            'file'      => 'required|mimes:pdf|max:5120', 
        ]);

        $path = $request->file('file')->store('lab_results', 'public');

        LabResult::create([
            'user_id'   => $request->user_id,
            'test_name' => $request->test_name,
            'test_date' => $request->test_date,
            'file_path' => $path,
        ]);

        return back()->with('success', 'Lab result uploaded successfully.');
    }

    public function downloadLabResult($id)
    {
        $result = LabResult::findOrFail($id);

        if (!Storage::disk('public')->exists($result->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('public')->download($result->file_path);
    }
}
