@extends('layouts.app')

@section('title', 'Pembayaran (Demo)')

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 24px;">⚠️ Mode Demo Pembayaran</h2>

        <div style="background:#fff3cd; padding:16px; border-radius:8px; margin-bottom:24px; border-left:4px solid #ffc107;">
            <strong>Informasi:</strong> Sistem pembayaran sedang dalam mode demo. Konfirmasi pembayaran ini akan di-process sebagai pembayaran sukses untuk testing.
            @if(isset($error))
                <br><small style="color:#856404;">Reason: {{ $error }}</small>
            @endif
        </div>

        <div style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:24px;">
            <h3>Ringkasan Pesanan</h3>
            <p><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
            <p><strong>Jumlah Halaman:</strong> {{ $order->total_pages }}</p>
            <p><strong>Jumlah Copy:</strong> {{ $order->copy_count ?? 1 }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
            <hr style="margin: 12px 0; border:none; border-top:1px solid #d1d5db;">
            <p style="font-size:18px;"><strong>Total:</strong> Rp. {{ number_format($order->total_price, 0, ',', '.') }}</p>
        </div>

        <div style="background:#e7f5e7; padding:16px; border-radius:8px; margin-bottom:24px;">
            <h3>Cara Membayar (Demo)</h3>
            <p>1. Verifikasi data pesanan di atas</p>
            <p>2. Klik tombol "Konfirmasi Pembayaran" di bawah</p>
            <p>3. Sistem akan memproses pembayaran dan menampilkan receipt</p>
        </div>

        <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
            <a href="{{ route('payment.checkout') }}" 
                style="padding:10px 20px; border-radius:8px; background:#fff; border:1px solid #d1d5db; text-decoration:none; color:#475569;">
                Kembali
            </a>
            <form action="{{ route('payment.demo_confirm') }}" method="POST" style="display:inline;">
                @csrf
                <input type="hidden" name="payment_id" value="{{ $payment->id }}">
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <button type="submit" 
                    style="padding:10px 24px; border-radius:8px; background:#2563eb; color:#fff; border:none; cursor:pointer; font-weight:bold;">
                    ✓ Konfirmasi Pembayaran (Demo)
                </button>
            </form>
        </div>
    </div>

    <script>
        // Auto-submit untuk demo (opsional - uncomment untuk auto-proceed)
        // setTimeout(() => {
        //     document.querySelector('form').submit();
        // }, 2000);
    </script>
@endsection
