<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Patient;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showForm()
    {
        return redirect()->route('index', ['openRegister' => 1])
            ->with('openRegister', true);
    }

    /**
     * Handle registration submission for patients.
     */
    public function submitForm(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:patients,email',
            'password'              => 'required|string|min:8|confirmed',
            'phone'                 => 'required|string|max:20',
            'birthdate'             => 'required|date',
            'age'                   => 'required|integer|min:0',
            'gender'                => 'required|string|max:50',
            'street'                => 'required|string|max:255',
            'region'                => 'required|string|max:255',
            'city'                  => 'required|string|max:255',
            'zip_code'              => 'required|string|max:20',
        ]);

        $pendingData = [
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'phone'     => $request->phone,
            'birthdate' => $request->birthdate,
            'age'       => $request->age,
            'gender'    => $request->gender,
            'street'    => $request->street,
            'region'    => $request->region,
            'city'      => $request->city,
            'zip_code'  => $request->zip_code,
        ];

        $otp = random_int(100000, 999999);

        Session::put('register.pending', [
            'data'       => $pendingData,
            'email'      => $request->email,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(10)->toDateTimeString(),
        ]);

        try {
            Mail::send('emails.registration_otp', ['otp' => $otp, 'name' => $request->name], function ($message) use ($request) {
                $message->to($request->email, $request->name)->subject('Your Verification Code');
            });
        } catch (\Throwable $e) {
        }

        return response()->json(['success' => true, 'redirect_url' => route('register.verify.form')]);
    }

    public function showVerifyForm()
    {
        $pending = Session::get('register.pending');
        if (!$pending) {
            return redirect()->route('register.form')->with('error', 'Please register first.');
        }
        return view('register_verify_otp', ['email' => $pending['email'] ?? null]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);

        $pending = Session::get('register.pending');
        if (!$pending) {
            return redirect()->route('register.form')->with('error', 'No pending registration found.');
        }

        if (Carbon::now()->greaterThan(Carbon::parse($pending['expires_at']))) {
            return redirect()->route('register.verify.form')->with('error', 'OTP expired. Please request a new code.');
        }

        if ((string)$request->otp !== (string)$pending['otp']) {
            return redirect()->route('register.verify.form')->with('error', 'Invalid code. Please try again.');
        }

        if (Patient::where('email', $pending['data']['email'])->exists()) {
            Session::forget('register.pending');
            return redirect()->route('index', ['openLogin' => 1])
                ->with('openLogin', true)
                ->with('status', 'Email already verified. Please sign in.');
        }

        Patient::create($pending['data']);

        Session::forget('register.pending');

        return redirect()->route('index', ['openLogin' => 1])
            ->with('openLogin', true)
            ->with('status', 'Registration successful! Please log in.');
    }

    public function resendOtp(Request $request)
    {
        $pending = Session::get('register.pending');
        if (!$pending) {
            return redirect()->route('register.form')->with('error', 'Please register first.');
        }

        $otp = random_int(100000, 999999);
        $pending['otp'] = $otp;
        $pending['expires_at'] = now()->addMinutes(10)->toDateTimeString();
        Session::put('register.pending', $pending);

        try {
            Mail::send('emails.registration_otp', ['otp' => $otp, 'name' => $pending['data']['name']], function ($message) use ($pending) {
                $message->to($pending['email'], $pending['data']['name'])->subject('Your Verification Code');
            });
        } catch (\Throwable $e) {
        }

        return redirect()->route('register.verify.form')->with('status', 'A new verification code has been sent.');
    }
}
