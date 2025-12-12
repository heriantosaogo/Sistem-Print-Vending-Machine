<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class PrintingController extends Controller
{
    // Show waiting page for printing
    public function wait(Request $request)
    {
        $orderId = session('order_id');
        if (!$orderId) {
            return redirect()->route('home');
        }

        $order = Order::find($orderId);
        if (!$order) {
            return redirect()->route('home');
        }

        return view('printing.wait', [
            'order' => $order,
        ]);
    }

    // Polling endpoint to check print status
    public function status(Request $request)
    {
        $orderId = session('order_id');
        if (!$orderId) {
            return response()->json(['ok' => false, 'message' => 'Order not found'], 404);
        }

        $order = Order::find($orderId);
        if (!$order) {
            return response()->json(['ok' => false, 'message' => 'Order not found'], 404);
        }

        // If order not paid yet, return current status
        if ($order->status !== 'paid') {
            return response()->json(['ok' => true, 'status' => $order->status]);
        }

        $sessionKey = 'printing_' . $order->id;
        $state = session($sessionKey, null);

        $now = time();
        $duration = 3; // seconds to simulate printing

        if (!$state) {
            // start printing
            $state = [
                'started_at' => $now,
                'duration' => $duration,
            ];
            session([$sessionKey => $state]);
            return response()->json(['ok' => true, 'status' => 'queued', 'progress' => 0]);
        }

        $elapsed = $now - ($state['started_at'] ?? $now);
        if ($elapsed < $state['duration']) {
            $progress = (int)(($elapsed / $state['duration']) * 100);
            return response()->json(['ok' => true, 'status' => 'printing', 'progress' => $progress]);
        }

        // finished printing
        session()->forget($sessionKey);
        // Optionally mark order as printed in session (not altering order.status enum)
        session(['printed_' . $order->id => true]);

        return response()->json(['ok' => true, 'status' => 'completed', 'progress' => 100]);
    }
}
