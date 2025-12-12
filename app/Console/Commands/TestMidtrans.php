<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestMidtrans extends Command
{
    protected $signature = 'test:midtrans';
    protected $description = 'Test Midtrans API credentials';

    public function handle()
    {
        $this->info('=== Testing Midtrans Credentials ===');

        // Check .env
        $serverKey = config('midtrans.server_key');
        $clientKey = config('midtrans.client_key');
        $environment = config('midtrans.environment');
        $enabled = config('midtrans.enabled');

        $this->line("Enabled: " . ($enabled ? 'Yes' : 'No'));
        $this->line("Environment: {$environment}");
        $this->line("Server Key: " . (strlen($serverKey) ? substr($serverKey, 0, 20) . '...' : 'NOT SET'));
        $this->line("Client Key: " . (strlen($clientKey) ? substr($clientKey, 0, 20) . '...' : 'NOT SET'));

        if (!$enabled || !$serverKey || !$clientKey) {
            $this->error('Midtrans credentials not properly configured!');
            return 1;
        }

        // Try to initialize
        try {
            \Midtrans\Config::$serverKey = $serverKey;
            \Midtrans\Config::$clientKey = $clientKey;
            \Midtrans\Config::$isProduction = $environment === 'production';
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = config('midtrans.enable_3d_secure', true);

            $this->info('Midtrans Config initialized successfully');

            // Try to generate a test token
            $params = [
                'transaction_details' => [
                    'order_id' => 'TEST-' . time(),
                    'gross_amount' => 10000,
                ],
                'customer_details' => [
                    'email' => 'test@example.com',
                    'phone' => '081234567890',
                ],
                'item_details' => [
                    [
                        'id' => 'TEST-ITEM',
                        'price' => 10000,
                        'quantity' => 1,
                        'name' => 'Test Item',
                    ],
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);
            $this->info('✓ Snap Token generated successfully!');
            $this->line("Token: " . substr($snapToken, 0, 50) . '...');
            return 0;
        } catch (\Exception $e) {
            $this->error('✗ Error testing Midtrans:');
            $this->error($e->getMessage());
            return 1;
        }
    }
}
