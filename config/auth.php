<?php

return [

    'defaults' => [
        'guard' => 'web', // default guard (admins/staff)
        'passwords' => 'users',
    ],

    // -----------------
    // Guards
    // -----------------
    'guards' => [
        'web' => [ // Admins & staff
            'driver' => 'session',
            'provider' => 'users',
        ],

        'patient' => [ // Patients
            'driver' => 'session',
            'provider' => 'patients',
        ],
    ],

    // -----------------
    // Providers
    // -----------------
    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => App\Models\User::class, // Admin & Staff model
        ],

        'patients' => [
            'driver' => 'eloquent',
            'model' => App\Models\Patient::class, // Patient model
        ],
    ],

    // -----------------
    // Password Reset
    // -----------------
    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => 'password_reset_tokens', // shared table
            'expire' => 60, // minutes
            'throttle' => 60,
        ],

        'patients' => [
            'provider' => 'patients',
            'table' => 'password_reset_tokens', // same table
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800, // 3 hours
];
