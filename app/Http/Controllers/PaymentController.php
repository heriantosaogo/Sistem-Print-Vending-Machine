<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct()
    {
        // Setup Midtrans config
        if (config('midtrans.server_key') && config('midtrans.client_key')) {
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$clientKey = config('midtrans.client_key');
            \Midtrans\Config::$isProduction = config('midtrans.environment') === 'production';
            \Midtrans\Config::$isSanitized = true;
            \Midtrans\Config::$is3ds = config('midtrans.enable_3d_secure', true);
        }
    }
    // Tampilkan halaman checkout
    public function checkout()
    {
        $files = session('uploaded_files', []);
        $paperSize = session('paper_size', 'a4');
        $colorMode = session('color_mode', 'bw');

        if (empty($files)) {
            return redirect()->route('upload')->with('error', 'Silakan upload file terlebih dahulu.');
        }

        // Hitung total halaman
        $totalPages = 0;
        foreach ($files as $file) {
            $totalPages += $file['pages'] ?? 1;
        }

        // Ambil jumlah copy dari session
        $copyCount = session('copy_count', 1);

        // Tabel harga (sama seperti preview.blade.php)
        $priceList = [
            'a4' => ['bw' => 500, 'color' => 1500],
            'f4' => ['bw' => 600, 'color' => 2000],
        ];
        
        // Hitung total harga (formula: price_per_page * total_pages * copy_count)
        $pricePerPage = $priceList[$paperSize][$colorMode] ?? 500;
        $totalPrice = $totalPages * $pricePerPage * $copyCount;

        // Buat order jika belum ada di session
        if (!session('order_id')) {
            $order = Order::generate();
            session(['order_id' => $order->id]);
        }

        // Ambil order dan pastikan nilai halaman/price selalu sesuai dengan session saat ini
        $order = Order::find(session('order_id'));
        if ($order) {
            $needsUpdate = false;

            if (($order->total_pages ?? 0) !== $totalPages) {
                $order->total_pages = $totalPages;
                $needsUpdate = true;
            }

            if (($order->paper_size ?? '') !== $paperSize) {
                $order->paper_size = $paperSize;
                $needsUpdate = true;
            }

            if (($order->color_mode ?? '') !== $colorMode) {
                $order->color_mode = $colorMode;
                $needsUpdate = true;
            }

            if (($order->copy_count ?? 1) !== $copyCount) {
                $order->copy_count = $copyCount;
                $needsUpdate = true;
            }

            // Selalu gunakan harga yang dihitung dari session sebagai sumber kebenaran
            if (($order->total_price ?? 0) !== $totalPrice) {
                $order->total_price = $totalPrice;
                $needsUpdate = true;
            }

            // Simpan juga daftar files (untuk keamanan/rekonsiliasi)
            $order->files = $files;
            $needsUpdate = true;

            if ($needsUpdate) {
                $order->save();
            }
        }

        return view('payment.checkout', [
            'order' => $order,
            'files' => $files,
            'totalPrice' => $totalPrice,
            'copyCount' => $copyCount,
        ]);
    }

    // Proses pembayaran (payment gateway)
    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $orderId = session('order_id');
        if (!$orderId) {
            return redirect()->route('payment.checkout')->with('error', 'Order tidak ditemukan.');
        }

        $order = Order::findOrFail($orderId);

        // Pastikan jumlah pembayaran diambil dari perhitungan terbaru (session/order)
        $files = session('uploaded_files', []);
        $totalPages = 0;
        foreach ($files as $file) {
            $totalPages += $file['pages'] ?? 1;
        }
        $paperSize = session('paper_size', $order->paper_size ?? 'a4');
        $colorMode = session('color_mode', $order->color_mode ?? 'bw');
        $copyCount = session('copy_count', 1);
        
        // Tabel harga (sama seperti preview.blade.php)
        $priceList = [
            'a4' => ['bw' => 500, 'color' => 1500],
            'f4' => ['bw' => 600, 'color' => 2000],
        ];
        
        $pricePerPage = $priceList[$paperSize][$colorMode] ?? 500;
        $amount = $totalPages * $pricePerPage * $copyCount;

        // Jika order masih ada dan berbeda, perbarui
        if ($order->total_price !== $amount || ($order->total_pages ?? 0) !== $totalPages) {
            $order->total_price = $amount;
            $order->total_pages = $totalPages;
            $order->color_mode = $colorMode;
            $order->copy_count = $copyCount;
            $order->files = $files;
            $order->save();
        }

        // Buat payment record
        $payment = Payment::create([
            'order_id' => $order->id,
            'payment_method' => $request->payment_method,
            'amount' => $amount,
            'status' => 'pending',
        ]);

        session(['payment_id' => $payment->id]);

        try {
            // Cek apakah Midtrans enabled
            if (!config('midtrans.enabled') || !config('midtrans.server_key') || !config('midtrans.client_key')) {
                Log::warning('Midtrans not properly configured, using demo payment');
                return view('payment.processing-demo', [
                    'order' => $order,
                    'payment' => $payment,
                ]);
            }

            // Setup Midtrans transaction
            // Build params for Midtrans Snap
            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_number . '-' . $payment->id,
                    'gross_amount' => (int)$amount,
                ],
                'customer_details' => [
                    'email' => 'customer@printnow.local',
                    'phone' => '081234567890',
                ],
                'item_details' => [
                    [
                        'id' => 'PRINT-' . $order->id,
                        'price' => (int)$pricePerPage,
                        'quantity' => (int)$totalPages * (int)$copyCount,
                        'name' => 'Print Service (' . strtoupper($paperSize) . ' ' . ($colorMode === 'color' ? 'Color' : 'B&W') . ')',
                    ],
                ],
                // Do not force `enabled_payments` here so Snap can show whatever
                // payment channels are actually enabled on the Midtrans merchant account.
                // (If you want to limit channels, enable them in Midtrans Dashboard
                // and set a config flag to enforce the restriction.)
            ];

            // Generate Snap Token
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            return view('payment.processing-midtrans', [
                'order' => $order,
                'payment' => $payment,
                'snapToken' => $snapToken,
                'clientKey' => config('midtrans.client_key'),
            ]);
        } catch (\Exception $e) {
            Log::error('Midtrans Error: ' . $e->getMessage());
            // Fallback ke demo payment jika Midtrans error
            return view('payment.processing-demo', [
                'order' => $order,
                'payment' => $payment,
                'error' => $e->getMessage(),
            ]);
        }
    }

    // Callback dari Midtrans payment gateway (webhook)
    public function callback(Request $request)
    {
        // Log incoming callback
        Log::info('Midtrans Callback', $request->all());

        try {
            // Get transaction status dari Midtrans
            $serverKey = config('midtrans.server_key');
            $transactionId = $request->get('order_id');
            
            // Get transaction status
            $statusCode = $request->get('status_code');
            $transactionStatus = $request->get('transaction_status');
            $signatureKey = $request->get('signature_key');

            // Verify signature (Midtrans signature_key = sha512(order_id + status_code + gross_amount + server_key))
            $grossAmount = $request->get('gross_amount', '');
            $verify = hash('sha512', $transactionId . $statusCode . $grossAmount . $serverKey);
            if ($verify !== $signatureKey) {
                Log::warning('Invalid signature from Midtrans callback');
                return response()->json(['ok' => false, 'message' => 'Invalid signature'], 403);
            }

            // Extract payment ID from order_id (format: ORDER_NUMBER-PAYMENT_ID)
            $parts = explode('-', $transactionId);
            $paymentId = end($parts);
            
            $payment = Payment::find($paymentId);
            if (!$payment) {
                Log::warning('Payment not found: ' . $paymentId);
                return response()->json(['ok' => false, 'message' => 'Payment not found'], 404);
            }

            // Update payment status based on Midtrans status
            if ($transactionStatus === 'capture' || $transactionStatus === 'settlement') {
                $payment->markSuccess(
                    $request->get('transaction_id'),
                    $request->get('payment_type', 'unknown'),
                    $request->all()
                );
            } elseif ($transactionStatus === 'pending') {
                $payment->status = 'pending';
                $payment->save();
            } elseif ($transactionStatus === 'deny' || $transactionStatus === 'cancel' || $transactionStatus === 'expire') {
                $payment->markFailed($request->all());
            }

            return response()->json(['ok' => true, 'message' => 'Callback processed']);
        } catch (\Exception $e) {
            Log::error('Midtrans Callback Error: ' . $e->getMessage());
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // Halaman receipt/bukti pembayaran
    public function receipt()
    {
        $orderId = session('order_id');
        if (!$orderId) {
            return redirect()->route('home');
        }

        $order = Order::findOrFail($orderId);
        $files = session('uploaded_files', []);

        return view('payment.receipt', [
            'order' => $order,
            'files' => $files,
        ]);
    }

    // Demo confirmation endpoint to simulate a successful payment (used in demo mode)
    public function demoConfirm(Request $request)
    {
        $request->validate([
            'payment_id' => 'required|integer',
            'order_id' => 'required|integer',
        ]);

        $payment = Payment::find($request->payment_id);
        $order = Order::find($request->order_id);

        if (!$payment || !$order) {
            return redirect()->route('payment.checkout')->with('error', 'Payment or Order not found');
        }

        // Mark as successful using the model helper
        $payment->markSuccess('DEMO-' . $payment->id . '-' . time(), $payment->payment_method, [
            'demo' => true,
            'note' => 'Simulated demo payment',
        ]);

        // Ensure session contains order id for subsequent pages
        session(['order_id' => $order->id, 'payment_id' => $payment->id]);

        // Redirect user to the printing wait page
        return redirect()->route('printing.wait');
    }

    // Status pembayaran (JSON API)
    public function status(Request $request)
    {
        $paymentId = $request->get('payment_id');
        $payment = Payment::find($paymentId);

        if (!$payment) {
            return response()->json(['ok' => false, 'message' => 'Payment not found'], 404);
        }

        return response()->json([
            'ok' => true,
            'payment_id' => $payment->id,
            'status' => $payment->status,
            'order_status' => $payment->order->status,
            'transaction_id' => $payment->transaction_id,
            'paid_at' => $payment->paid_at,
        ]);
    }

    /**
     * Map payment method dari form ke Midtrans payment type
     */
    private function mapPaymentMethod($method)
    {
        $mapping = [
            'bank_transfer' => 'bank_transfer',
            'e_wallet' => 'gopay',
            'credit_card' => 'credit_card',
        ];

        return $mapping[$method] ?? 'gopay';
    }

    /**
     * Map selected method to enabled_payments array for Snap
     */
    private function mapEnabledPayments($method)
    {
        $map = [
            'bank_transfer' => ['bank_transfer'],
            'e_wallet' => ['gopay'],
            'credit_card' => ['credit_card'],
        ];

        return $map[$method] ?? ['gopay','bank_transfer','credit_card'];
    }
}
