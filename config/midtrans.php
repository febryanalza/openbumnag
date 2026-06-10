<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    | Configuration untuk Midtrans Payment Gateway
    */

    // Server Key dari Midtrans Dashboard
    'server_key' => env('MIDTRANS_SERVER_KEY', ''),

    // Client Key dari Midtrans Dashboard
    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),

    // Environment: 'sandbox' atau 'production'
    'environment' => env('MIDTRANS_ENVIRONMENT', 'sandbox'),

    // Merchant ID
    'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),

    // Enable Sanitizer (untuk production)
    'enable_sanitizer' => env('MIDTRANS_SANITIZER', false),

    // Payment methods yang diaktifkan
    'payment_methods' => [
        'credit_card' => true,
        'gopay' => true,
        'bank_transfer' => true,
        'bca' => true,
        'bni' => true,
        'bri' => true,
        'permata' => true,
        'mandiri' => true,
    ],

    // Konfigurasi Bank Transfer
    'bank_transfer' => [
        'bank' => 'bca', // bca, bni, bri, permata, mandiri
    ],

    // Konfigurasi E-wallet
    'ewallet' => [
        'gopay_redirect_url' => env('MIDTRANS_GOPAY_REDIRECT_URL', null),
    ],

    // Konfigurasi redirect setelah pembayaran
    'urls' => [
        'finish' => env('MIDTRANS_FINISH_URL', '/order/finish'),
        'unfinish' => env('MIDTRANS_UNFINISH_URL', '/order/unfinish'),
        'error' => env('MIDTRANS_ERROR_URL', '/order/error'),
    ],

    // Timeout untuk request (dalam detik)
    'timeout' => 30,
];
