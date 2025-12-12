<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Payment;

$p = Payment::latest()->first();
if (! $p) {
    echo "NO_PAYMENT\n";
    exit(0);
}

echo "--- Payment id: {$p->id} order_id:{$p->order_id} status:{$p->status}\n";
echo "payment_method: {$p->payment_method} amount: {$p->amount} created_at: {$p->created_at}\n";
echo "gateway_response:\n";
echo json_encode($p->gateway_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n";

exit(0);
