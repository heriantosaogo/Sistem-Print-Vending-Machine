<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi untuk Midtrans Payment Gateway
    | Dapatkan credentials dari https://dashboard.midtrans.com
    |
    */

    'enabled' => env('MIDTRANS_ENABLED', false),

    'server_key' => env('MIDTRANS_SERVER_KEY', ''),

    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),

    'merchant_id' => env('MIDTRANS_MERCHANT_ID', ''),

    /*
    | Environment: 'sandbox' atau 'production'
    */
    'environment' => env('MIDTRANS_ENVIRONMENT', 'sandbox'),

    /*
    | Enable 3D Secure
    */
    'enable_3d_secure' => env('MIDTRANS_3D_SECURE', true),

    /*
    | Callback/Webhook URL
    | Midtrans akan POST ke URL ini untuk notifikasi payment
    */
    'notification_url' => env('APP_URL') . '/payment/callback',
];
