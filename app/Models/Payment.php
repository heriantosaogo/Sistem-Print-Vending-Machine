<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'transaction_id',
        'payment_method',
        'amount',
        'status',
        'gateway_response',
        'paid_at',
    ];

    protected $casts = [
        'gateway_response' => 'array',
        'paid_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function markSuccess($transactionId, $paymentMethod, $response = null)
    {
        $this->update([
            'transaction_id' => $transactionId,
            'payment_method' => $paymentMethod,
            'status' => 'success',
            'gateway_response' => $response,
            'paid_at' => now(),
        ]);

        $this->order->update(['status' => 'paid']);
    }

    public function markFailed($response = null)
    {
        $this->update([
            'status' => 'failed',
            'gateway_response' => $response,
        ]);

        $this->order->update(['status' => 'failed']);
    }
}
