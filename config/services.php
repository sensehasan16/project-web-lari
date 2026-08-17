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

    'midtrans' => [
        // Server Key — gunakan untuk request ke Midtrans API & verifikasi webhook.
        // JANGAN expose ke frontend. Ganti dengan kunci produksi saat go-live.
        'server_key' => env('MIDTRANS_SERVER_KEY'),

        // Client Key — aman untuk digunakan di frontend (JS Snap).
        'client_key' => env('MIDTRANS_CLIENT_KEY'),

        // Mode produksi: false = sandbox (uji coba), true = produksi sungguhan.
        // Ubah ke true dan ganti kedua kunci di atas sebelum go-live.
        'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

        // URL script JS Snap — otomatis memilih sandbox atau produksi
        'snap_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js',

        // Endpoint API Snap untuk membuat transaksi (POST)
        'api_url' => env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
    ],

];
