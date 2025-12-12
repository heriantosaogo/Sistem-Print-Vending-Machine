<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Load env using $_ENV
$serverKey   = $_ENV['MIDTRANS_SERVER_KEY'] ?? null;
$clientKey   = $_ENV['MIDTRANS_CLIENT_KEY'] ?? null;
$environment = $_ENV['MIDTRANS_ENVIRONMENT'] ?? 'sandbox';

if (!$serverKey) {
    echo "❌ MIDTRANS_SERVER_KEY tidak ditemukan. Periksa .env\n";
    exit(1);
}

\Midtrans\Config::$serverKey    = $serverKey;
\Midtrans\Config::$clientKey    = $clientKey;
\Midtrans\Config::$isProduction = ($environment === 'production');
\Midtrans\Config::$isSanitized  = true;
\Midtrans\Config::$is3ds        = true;

$orderId = 'QRTEST-' . time();
$amount  = 1000;

$params = [
    "payment_type"           => "qris",
    "transaction_details"    => [
        "order_id"     => $orderId,
        "gross_amount" => $amount,
    ],
];

try {
    $result = \Midtrans\CoreApi::charge($params);

    echo "=== QRIS Response ===\n";
    echo json_encode($result, JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";

    echo "--- RAW DUMP ---\n";
    var_dump($e);
}
