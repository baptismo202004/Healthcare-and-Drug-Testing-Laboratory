<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Services\TextBeeSMSService;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function index()
    {
        $userId = Auth::id(); 

        $patient = DB::table('patients')
            ->where('id', $userId)
            ->first();

        if (!$patient) {
            return redirect('dashboard')->with('error', 'Profile not found.');
        }

        return view('profile', compact('patient'));
    }

    public function requestPhoneChange(Request $request)
    {
        $request->validate(['new_phone' => 'required|string|min:7|max:20']);
        $patientId = Auth::guard('patient')->id();
        if (!$patientId) { return back()->with('error', 'Not authorized.'); }
        $otp = random_int(100000, 999999);
        $payload = [
            'otp' => (string)$otp,
            'new_phone' => $request->new_phone,
            'expires_at' => Carbon::now()->addMinutes(10)->toIso8601String(),
        ];
        // Normalize phone (e.g., 09xxxxxxxxx -> 63xxxxxxxxxx)
        $raw = preg_replace('/\D+/', '', $request->new_phone);
        if (substr($raw, 0, 1) === '0' && strlen($raw) >= 10) {
            $normalized = '63' . substr($raw, 1);
        } else {
            $normalized = $raw;
        }
        session(['profile_change_phone' => $payload, 'pending_new_phone' => $normalized]);
        try {
            $sms = app(TextBeeSMSService::class);
            $resp = $sms->sendSMS($normalized, 'Your verification code is: ' . $otp);
            $ok = is_array($resp) ? (bool)($resp['success'] ?? false) : (bool)$resp;
            if (!$ok) {
                $hint = 'Please check your SMS configuration in .env (TEXTBEE_BASE_URL, TEXTBEE_API_KEY, TEXTBEE_DEVICE_ID).';
                return back()->with('error', 'Failed to send OTP via SMS. ' . $hint);
            }
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to send OTP. Please try again later.');
        }
        return back()->with('phone_change_requested', true)->with('success', 'OTP sent to your new phone number.');
    }

    public function verifyPhoneChange(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $patientId = Auth::guard('patient')->id();
        if (!$patientId) { return back()->with('error', 'Not authorized.'); }
        $data = session('profile_change_phone');
        if (!$data) { return back()->with('error', 'No pending phone change.'); }
        $expires = isset($data['expires_at']) ? Carbon::parse($data['expires_at']) : Carbon::now()->subMinute();
        if (Carbon::now()->gt($expires)) { session()->forget(['profile_change_phone','pending_new_phone']); return back()->with('error', 'OTP expired.'); }
        if ((string)$request->otp !== (string)($data['otp'] ?? '')) { return back()->with('error', 'Invalid OTP.'); }
        DB::table('patients')->where('id', $patientId)->update(['phone' => $data['new_phone']]);
        session()->forget(['profile_change_phone','pending_new_phone']);
        return back()->with('success', 'Phone number updated successfully.');
    }

    public function requestEmailChange(Request $request)
    {
        $request->validate(['new_email' => 'required|email|unique:patients,email']);
        $patientId = Auth::guard('patient')->id();
        if (!$patientId) { return back()->with('error', 'Not authorized.'); }
        $otp = random_int(100000, 999999);
        $payload = [
            'otp' => (string)$otp,
            'new_email' => $request->new_email,
            'expires_at' => Carbon::now()->addMinutes(10)->toIso8601String(),
        ];
        session(['profile_change_email' => $payload, 'pending_new_email' => $request->new_email]);
        try {
            $name = Auth::guard('patient')->user()->name ?? 'Patient';
            Mail::send('emails.registration_otp', ['name' => $name, 'otp' => $otp], function ($message) use ($request) {
                $message->to($request->new_email)->subject('Email Verification Code');
            });
        } catch (\Throwable $e) {
            return back()->with('error', 'Failed to send OTP email. Please try again.');
        }
        return back()->with('email_change_requested', true)->with('success', 'OTP sent to your new email.');
    }

    public function verifyEmailChange(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $patientId = Auth::guard('patient')->id();
        if (!$patientId) { return back()->with('error', 'Not authorized.'); }
        $data = session('profile_change_email');
        if (!$data) { return back()->with('error', 'No pending email change.'); }
        $expires = isset($data['expires_at']) ? Carbon::parse($data['expires_at']) : Carbon::now()->subMinute();
        if (Carbon::now()->gt($expires)) { session()->forget(['profile_change_email','pending_new_email']); return back()->with('error', 'OTP expired.'); }
        if ((string)$request->otp !== (string)($data['otp'] ?? '')) { return back()->with('error', 'Invalid OTP.'); }
        DB::table('patients')->where('id', $patientId)->update(['email' => $data['new_email']]);
        session()->forget(['profile_change_email','pending_new_email']);
        return back()->with('success', 'Email updated successfully.');
    }
}
