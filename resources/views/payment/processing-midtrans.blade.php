@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 24px;">Pemrosesan Pembayaran</h2>

        <div style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:24px;">
            <h3>Ringkasan Pesanan</h3>
            <p><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
            <p><strong>Jumlah Halaman:</strong> {{ $order->total_pages }}</p>
            <p><strong>Metode Pembayaran:</strong> {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</p>
            <hr style="margin: 12px 0; border:none; border-top:1px solid #d1d5db;">
            <p style="font-size:18px;"><strong>Total:</strong> Rp. {{ number_format($order->total_price, 0, ',', '.') }}</p>
        </div>

        <div id="snap-container" style="margin:24px 0;"></div>

        <div style="background:#fff3cd; padding:12px; border-radius:8px; border-left:4px solid #ffc107;">
            <strong>⚠️ Petunjuk:</strong> Jika halaman pembayaran tidak muncul, klik tombol di bawah.
        </div>

        <div style="margin-top:24px; display:flex; justify-content:flex-end; gap:12px;">
            <a href="{{ route('payment.checkout') }}" 
                style="padding:10px 20px; border-radius:8px; background:#fff; border:1px solid #d1d5db; text-decoration:none; color:#475569;">
                Kembali
            </a>
            <button id="payBtn" onclick="snapEmbed()" 
                style="padding:10px 24px; border-radius:8px; background:#2563eb; color:#fff; border:none; cursor:pointer; font-weight:bold;">
                Buka Pembayaran
            </button>
        </div>
    </div>

    <!-- Midtrans Snap SDK (gunakan data-client-key) -->
    <script src="{{ config('midtrans.environment') === 'production' ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        const snapToken = "{{ $snapToken }}";

        function snapEmbed() {
            if (typeof snap === 'undefined') {
                console.error('Midtrans Snap SDK tidak ditemukan. Periksa koneksi dan client key.');
                return;
            }

            snap.embed(snapToken, {
                embedId: 'snap-container',
                onSuccess: function(result) {
                    console.log('Payment successful:', result);
                    window.location.href = "{{ route('printing.wait') }}";
                },
                onPending: function(result) {
                    console.log('Payment pending:', result);
                    // Redirect to printing wait so user sees progress while webhook finalizes
                    window.location.href = "{{ route('printing.wait') }}";
                },
                onError: function(result) {
                    console.log('Payment error:', result);
                    alert('Pembayaran dibatalkan atau gagal. Silakan coba lagi.');
                    window.location.href = "{{ route('payment.checkout') }}";
                },
                onClose: function() {
                    console.log('Payment window closed');
                }
            });
        }

        // Auto embed on page load
        window.addEventListener('load', function() {
            snapEmbed();
        });
    </script>
@endsection
