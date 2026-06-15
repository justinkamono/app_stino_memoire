<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | Moteur IA Python (Optimine 243 — Kamoa Copper)
    |--------------------------------------------------------------------------
    */
    'python_ia' => [
        'url' => env('PYTHON_IA_SERVICE_URL', 'http://127.0.0.1:5000'),
        'timeout' => (int) env('PYTHON_IA_TIMEOUT', 30),
        'model_accuracy' => env('PYTHON_IA_MODEL_ACCURACY', '91.17%'),
    ],

];
