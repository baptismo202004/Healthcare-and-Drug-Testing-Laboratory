<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;


class LoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('login'); // make sure resources/views/login.blade.php exists
    }

    // Handle login request
   public function login(Request $request)
{
    $credentials = $request->validate([
        'email'    => 'required|email',
        'password' => 'required|string|min:8',
    ]);
Log::channel('single')->info('🔥 Reached login function', $credentials);

    // Debug: log login attempt
    Log::debug('Login attempt', [
        'email' => $credentials['email']
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();

        // Debug: log successful login
        Log::debug('Login successful', [
            'id'    => $user->id,
            'email' => $user->email,
            'role'  => $user->role,
        ]);

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'patient') {
            return redirect()->route('dashboard');
        } else {
            Log::warning('Invalid user role detected', [
                'id'    => $user->id,
                'email' => $user->email,
                'role'  => $user->role,
            ]);

            Auth::logout();
            return redirect()->route('login')->with('error', 'Invalid user role.');
        }
    }
Log::info('🔥 Test log entry — if you see this, logging works.');

    // Debug: log failed login
    Log::warning('Login failed', [
        'email' => $credentials['email']
    ]);

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
}



    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Admin dashboard method
    public function adminDashboard()
    {
        return view('admin.dashboard'); // create resources/views/admin/dashboard.blade.php
    }

    // Patient dashboard method
    public function patientDashboard()
    {
        return view('dashboard'); // create resources/views/patient/dashboard.blade.php
    }
}
