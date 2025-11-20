<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'philsms' => [
        'base_url'   => env('PHILSMS_BASE_URL', 'https://app.philsms.com/api/v3/sms/send'),
        'api_key'    => env('PHILSMS_API_KEY'),
        'sender_id'  => env('PHILSMS_SENDER_ID', 'HealthCareApp'),
        'verify_ssl' => env('PHILSMS_VERIFY_SSL', true),
        'ca_bundle'  => env('PHILSMS_CA_BUNDLE'),
    ],

    'textbee' => [
        // Base URL should be the API root (no trailing slash). Example: https://api.textbee.dev/api/v1
        'base_url'   => env('TEXTBEE_BASE_URL', 'https://api.textbee.dev/api/v1'),
        'api_key'    => env('TEXTBEE_API_KEY'),
        'device_id'  => env('TEXTBEE_DEVICE_ID'),
        'sim_slot'   => env('TEXTBEE_SIM_SLOT', 1),
        'verify_ssl' => env('TEXTBEE_VERIFY_SSL', true),
        'ca_bundle'  => env('TEXTBEE_CA_BUNDLE'),
        // Auth style used by your TextBee deployment: bearer, x-api-key, or both
        'auth_style' => env('TEXTBEE_AUTH_STYLE', 'both'),
    ],

    'tesseract' => [
        'executable' => env('TESSERACT_EXECUTABLE_PATH'),
    ],

];
