@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 24px;">Checkout Pesanan</h2>

        <!-- Order Summary -->
        <div style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:24px;">
            <h3>Ringkasan Pesanan</h3>
            <p><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
            <p><strong>Total Halaman:</strong> {{ $order->total_pages }} halaman</p>
            <p><strong>Jumlah Copy:</strong> {{ $copyCount ?? 1 }} copy</p>
            <p><strong>Ukuran Kertas:</strong> {{ strtoupper($order->paper_size) }}</p>
            <p><strong>Mode Warna:</strong> {{ $order->color_mode === 'color' ? 'Warna' : 'Hitam & Putih' }}</p>
            <hr style="margin: 12px 0; border:none; border-top:1px solid #d1d5db;">
            @php
                $displayTotal = isset($totalPrice) ? $totalPrice : ($order->total_price ?? 0);
            @endphp
            <p style="font-size:18px;"><strong>Total:</strong> Rp. {{ number_format($displayTotal, 0, ',', '.') }}</p>
        </div>

        <!-- Files List -->
        <div style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:24px;">
            <h3>File yang Diunggah</h3>
            <ul style="list-style:none; padding:0;">
                @foreach($files as $file)
                    <li style="padding:8px 0; border-bottom:1px solid #e5e7eb;">
                        <strong>{{ $file['original_name'] }}</strong>
                        <span style="color:#6b7280;">{{ $file['pages'] ?? 1 }} hal.</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Payment Form -->
        <form action="{{ route('payment.process') }}" method="POST" style="max-width:500px;">
            @csrf

            <div style="margin-bottom:24px;">
                <label><strong>Pilih Metode Pembayaran</strong></label>
                <div style="margin-top:12px;">
                    <label style="display:block; margin-bottom:12px; padding:12px; border:2px solid #e5e7eb; border-radius:8px; cursor:pointer;">
                        <input type="radio" name="payment_method" value="bank_transfer" required> 
                        <strong>Bank Transfer</strong>
                        <p style="margin:4px 0 0 24px; color:#6b7280; font-size:12px;">Transfer ke rekening bank kami</p>
                    </label>
                    <label style="display:block; margin-bottom:12px; padding:12px; border:2px solid #e5e7eb; border-radius:8px; cursor:pointer;">
                        <input type="radio" name="payment_method" value="e_wallet" required> 
                        <strong>E-Wallet</strong>
                        <p style="margin:4px 0 0 24px; color:#6b7280; font-size:12px;">GCash, GoPay, OVO, dll</p>
                    </label>
                    {{-- <label style="display:block; padding:12px; border:2px solid #e5e7eb; border-radius:8px; cursor:pointer;">
                        <input type="radio" name="payment_method" value="credit_card" required> 
                        <strong>Kartu Kredit</strong>
                        <p style="margin:4px 0 0 24px; color:#6b7280; font-size:12px;">Visa, Mastercard, Amex</p>
                    </label> --}}
                </div>
                @error('payment_method') <span style="color:red; font-size:12px;">{{ $message }}</span> @enderror
            </div>

            <div style="display:flex; gap:12px; justify-content:flex-end;">
                <a href="{{ route('preview') }}" style="padding:10px 20px; border-radius:8px; background:#fff; border:1px solid #d1d5db; text-decoration:none;">
                    Kembali
                </a>
                <button type="submit" style="padding:10px 24px; border-radius:8px; background:#2563eb; color:#fff; border:none; cursor:pointer; font-weight:bold;">
                    Lanjutkan ke Pembayaran
                </button>
            </div>
        </form>
    </div>
@endsection
