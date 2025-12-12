@extends('layouts.app')

@section('title', 'Pembayaran - QR')

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 18px;">Pembayaran QR</h2>

        <div style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:24px;">
            <h3>Scan QR untuk membayar</h3>
            <p><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
            <p><strong>Total:</strong> Rp. {{ number_format($order->total_price,0,',','.') }}</p>
        </div>

        <div style="text-align:center; margin-bottom:16px;">
            @php
                $qrString = null;
                if(isset($midtrans['qris']['qr_string'])) {
                    $qrString = $midtrans['qris']['qr_string'];
                } elseif (isset($midtrans['actions']) && is_array($midtrans['actions'])) {
                    // Some Midtrans responses may include actions array with qr_string
                    foreach($midtrans['actions'] as $a) {
                        if(!empty($a['url'])) {
                            // fallback, not ideal for QR but show link
                        }
                    }
                }
            @endphp

            @if($qrString)
                <p>Silakan scan QR berikut menggunakan aplikasi GoPay/QRIS:</p>
                <img src="https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl={{ urlencode($qrString) }}" alt="QR Code" style="border:1px solid #e5e7eb; padding:8px; background:#fff;" />
                <p style="margin-top:8px; color:#6b7280;">QR string: <code style="background:#f3f4f6; padding:4px 6px; border-radius:4px;">{{ substr($qrString,0,64) }}{{ strlen($qrString) > 64 ? '...' : '' }}</code></p>
            @else
                <p style="color:#92400e;">QR tidak tersedia dari Midtrans response. Lihat detail respon di bawah untuk debugging.</p>
            @endif
        </div>

        <div style="background:#fff; padding:12px; border-radius:8px; border:1px solid #e5e7eb;">
            <h4>Raw Midtrans Response (for debugging)</h4>
            <pre style="white-space:pre-wrap; font-size:12px; max-height:260px; overflow:auto;">{{ json_encode($midtrans, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES) }}</pre>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:18px;">
            <a href="{{ route('payment.checkout') }}" style="padding:10px 18px; border-radius:8px; background:#fff; border:1px solid #d1d5db; text-decoration:none; color:#475569;">Kembali</a>
            <a href="{{ route('printing.wait') }}" style="padding:10px 18px; border-radius:8px; background:#16a34a; color:#fff; text-decoration:none;">Lanjut ke Antrian Cetak</a>
        </div>
    </div>
@endsection
