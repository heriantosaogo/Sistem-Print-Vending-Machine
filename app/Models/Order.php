<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'total_pages',
        'total_price',
        'paper_size',
        'color_mode',
        'copy_count',
        'files',
        'status',
        'customer_name',
        'customer_phone',
        'customer_email',
    ];

    protected $casts = [
        'files' => 'array',
    ];

    public static function generate()
    {
        return self::create([
            'order_number' => 'ORD-' . date('Ymd') . '-' . Str::random(6),
        ]);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function calculatePrice()
    {
        // Jika total_price sudah disimpan, kembalikan langsung
        if (!empty($this->total_price) && $this->total_price > 0) {
            return $this->total_price;
        }

        // Tabel harga (sama seperti preview.blade.php)
        $priceList = [
            'a4' => ['bw' => 500, 'color' => 1500],
            'f4' => ['bw' => 600, 'color' => 2000],
        ];

        $paperSize = $this->paper_size ?? 'a4';
        $colorMode = $this->color_mode ?? 'bw';
        $pricePerPage = $priceList[$paperSize][$colorMode] ?? 500;
        
        return ($this->total_pages ?? 0) * $pricePerPage;
    }

    public function isPaid()
    {
        return $this->status === 'paid' && $this->payment && $this->payment->status === 'success';
    }
}
