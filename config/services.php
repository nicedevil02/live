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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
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

    'ippanel' => [
        'base_url'        => env('IPPANEL_BASE_URL', 'https://edge.ippanel.com/v1'),
        'api_key'         => env('IPPANEL_API_KEY', 'YTFmMTQxYjQtMDVmMi00NmY1LWE1MTctMDRiNGUzNGFhYTgxNTZlMWJkYWUzZTAxNGRlODFlZDVhMTc3MWI0MzY2YjE='),
        'from_number'     => env('IPPANEL_FROM_NUMBER', '+983000505'),
        'pattern_otp'     => env('IPPANEL_PATTERN_OTP', 'e0kyajy5cg5c727'),
        'pattern_payment' => env('IPPANEL_PATTERN_PAYMENT_SUCCESS', 'g2gxg07pys4p4ea'),
        'pattern_welcome' => env('IPPANEL_PATTERN_WELCOME', 'zux003vlnr4bdms'),
        'pattern_expiry'  => env('IPPANEL_PATTERN_EXPIRY_REMINDER', 'ah4q9dc7ik8lrl1'),
    ],

    's_api' => [
        'token'             => env('S_API_TOKEN', 'YHXBYFzp8RGLVUgspjKKtwrm/h4WkEKr2zRHnmv2t3auZQKdvKmz4hdD6H8WwQoYYg6ONc9bEO6pMf5rnLoo4y1d5G3uFr1FmOUs+kzq0Os='),
        'endpoint'          => env('S_API_ENDPOINT', 'https://s.api.ir/api/sw1/SmsOTP'),
        'call_endpoint'     => env('S_API_CALL_ENDPOINT', 'https://s.api.ir/api/sw1/CallOTP'),
        'call_alt_endpoint' => env('S_API_CALL_ALT_ENDPOINT', 'https://s.api.ir/api/sw1/CallOTPalt'),
        'template'          => (int) env('S_API_TEMPLATE', 1),
        'admin_phone'       => env('ADMIN_PHONE', '09001114025'),
    ],

    'zarinpal' => [
        'merchant_id' => env('ZARINPAL_MERCHANT_ID', 'sandbox'),
        'sandbox'     => env('ZARINPAL_SANDBOX', true),
        'zaringate'   => env('ZARINPAL_ZARINGATE', false),
    ],

    'zibal' => [
        'merchant_id' => env('ZIBAL_MERCHANT_ID', 'zibal'),
    ],

    'cron' => [
        'token' => env('CRON_TOKEN'),
    ],

    'bale' => [
        'enabled'   => filter_var(env('BALE_BOT_ENABLED', true), FILTER_VALIDATE_BOOL),
        'bot_token' => env('BALE_BOT_TOKEN'),
        'chat_id'   => env('BALE_CHAT_ID'),
    ],

    'telegram' => [
        'enabled'   => filter_var(env('TELEGRAM_BOT_ENABLED', true), FILTER_VALIDATE_BOOL),
        'bot_token' => env('TELEGRAM_BOT_TOKEN'),
        'chat_id'   => env('TELEGRAM_CHAT_ID'),
        'api_base'  => env('TELEGRAM_API_BASE', 'https://api.telegram.org'),
    ],
];
