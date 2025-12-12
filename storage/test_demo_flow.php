<?php
/**
 * Test script untuk simulasi demo payment flow end-to-end
 * 
 * Flow:
 * 1. Setup session dengan order_id
 * 2. Create demo payment
 * 3. Confirm demo payment (redirect ke printing.wait)
 * 4. Poll printing status hingga completed
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order, App\Models\Payment;

echo "\n=== Demo Payment Flow Test ===\n\n";

// 1. Create test order
echo "[1] Creating test order...\n";
$order = Order::create([
    'order_number' => 'TEST-' . time(),
    'total_pages' => 5,
    'total_price' => 2500,
    'paper_size' => 'a4',
    'color_mode' => 'bw',
    'copy_count' => 1,
    'status' => 'pending',
]);
echo "✓ Order created: ID={$order->id}, Number={$order->order_number}\n";

// 2. Create demo payment
echo "\n[2] Creating demo payment...\n";
$payment = Payment::create([
    'order_id' => $order->id,
    'payment_method' => 'e_wallet',
    'amount' => 2500,
    'status' => 'pending',
]);
echo "✓ Payment created: ID={$payment->id}, Amount={$payment->amount}\n";

// 3. Mark payment as success (simulate demoConfirm)
echo "\n[3] Marking payment as success (demo)...\n";
$payment->markSuccess('DEMO-' . $payment->id . '-' . time(), $payment->payment_method, [
    'demo' => true,
    'note' => 'Test demo payment',
]);
echo "✓ Payment marked success\n";
echo "  - Payment status: {$payment->status}\n";
echo "  - Order status: {$payment->order->status}\n";
echo "  - Transaction ID: {$payment->transaction_id}\n";
echo "  - Paid at: {$payment->paid_at}\n";

// 4. Test printing status progression
echo "\n[4] Testing printing status progression...\n";
session(['order_id' => $order->id]);

// Simulate PrintingController::status calls
for ($i = 0; $i < 15; $i++) {
    $sessionKey = 'printing_' . $order->id;
    $state = session($sessionKey, null);
    
    $now = time();
    $duration = 3;
    
    if (!$state) {
        $state = [
            'started_at' => $now,
            'duration' => $duration,
        ];
        session([$sessionKey => $state]);
        $status = 'queued';
        $progress = 0;
    } else {
        $elapsed = $now - ($state['started_at'] ?? $now);
        if ($elapsed < $state['duration']) {
            $status = 'printing';
            $progress = (int)(($elapsed / $state['duration']) * 100);
        } else {
            session()->forget($sessionKey);
            $status = 'completed';
            $progress = 100;
        }
    }
    
    echo "  Poll #" . ($i+1) . ": status={$status}, progress={$progress}%\n";
    
    if ($status === 'completed') {
        echo "✓ Printing completed!\n";
        break;
    }
    
    sleep(1); // 1 second delay between polls
}

echo "\n[5] Final verification...\n";
$order->refresh();
$payment->refresh();
echo "✓ Order status: {$order->status}\n";
echo "✓ Payment status: {$payment->status}\n";

echo "\n=== Demo Flow Test Complete ===\n\n";
exit(0);
