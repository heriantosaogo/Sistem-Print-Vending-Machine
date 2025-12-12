<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DebugMidtrans extends Command
{
    protected $signature = 'debug:midtrans';
    protected $description = 'Debug Midtrans API connection with detailed info';

    public function handle()
    {
        $this->info('=== Debugging Midtrans Connection ===');

        $serverKey = config('midtrans.server_key');
        $clientKey = config('midtrans.client_key');
        $environment = config('midtrans.environment');

        $this->line("\n[1] Configuration Check:");
        $this->line("  Server Key: " . (strlen($serverKey) ? 'SET (' . strlen($serverKey) . ' chars)' : 'NOT SET'));
        $this->line("  Client Key: " . (strlen($clientKey) ? 'SET (' . strlen($clientKey) . ' chars)' : 'NOT SET'));
        $this->line("  Environment: {$environment}");

        if (!$serverKey || !$clientKey) {
            $this->error('❌ Keys not configured!');
            return 1;
        }

        // Check format
        $this->line("\n[2] Key Format Validation:");
        $this->line("  Server Key format: " . ($this->isValidKeyFormat($serverKey) ? '✓ Valid' : '✗ Invalid'));
        $this->line("  Client Key format: " . ($this->isValidKeyFormat($clientKey) ? '✓ Valid' : '✗ Invalid'));

        // Try direct HTTP call
        $this->line("\n[3] Testing Direct HTTP Call:");
        try {
            $params = [
                'transaction_details' => [
                    'order_id' => 'TEST-' . time(),
                    'gross_amount' => 100000,
                ],
                'customer_details' => [
                    'email' => 'test@example.com',
                    'phone' => '081234567890',
                ],
                'item_details' => [
                    [
                        'id' => 'ITEM-1',
                        'price' => 100000,
                        'quantity' => 1,
                        'name' => 'Test Item',
                    ],
                ],
            ];

            $baseUrl = $environment === 'production' 
                ? 'https://app.midtrans.com/snap/v1/transactions'
                : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $this->line("  Endpoint: {$baseUrl}");
            $this->line("  Auth: Basic [ServerKey]");

            $response = Http::withBasicAuth($serverKey, '')
                ->timeout(10)
                ->post($baseUrl, $params);

            $this->line("  Status Code: " . $response->status());
            $this->line("  Response Headers: " . json_encode($response->headers(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            if ($response->successful()) {
                $data = $response->json();
                $this->info('✓ Token generated successfully!');
                $this->line("  Token: " . substr($data['token'] ?? 'N/A', 0, 50) . '...');
                return 0;
            } else {
                $this->error('✗ Request failed!');
                $this->line("  Error: " . $response->body());
                
                // Parse error
                $errorData = $response->json();
                if (isset($errorData['error_messages'])) {
                    foreach ($errorData['error_messages'] as $msg) {
                        $this->line("  → {$msg}");
                    }
                }
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('✗ Exception: ' . $e->getMessage());
            return 1;
        }
    }

    private function isValidKeyFormat($key)
    {
        return strpos($key, 'Mid-') === 0 && strlen($key) > 20;
    }
}
