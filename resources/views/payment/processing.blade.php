<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memproses Pembayaran</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 20px auto;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        h2 {
            color: #333;
            margin-top: 0;
        }
        .info {
            background: #f8fafc;
            padding: 12px;
            border-radius: 6px;
            margin: 16px 0;
            font-size: 14px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Memproses Pembayaran</h2>
        <div class="spinner"></div>
        <p>Mohon tunggu, kami sedang memproses pembayaran Anda...</p>
        
        <div class="info">
            <strong>Nomor Pesanan:</strong> {{ $order->order_number }}<br>
            <strong>Total:</strong> Rp. {{ number_format($order->total_price, 0, ',', '.') }}
        </div>

        <p style="font-size: 12px; color: #999;">Jangan tutup halaman ini sampai proses selesai.</p>
    </div>

    <script>
        const paymentId = {{ $payment->id }};
        
        // Polling untuk mengecek status pembayaran
        function checkPaymentStatus() {
            fetch(`{{ route('payment.status') }}?payment_id=${paymentId}`)
                .then(res => res.json())
                .then(json => {
                    if (json.status === 'success') {
                        window.location.href = '{{ route('payment.receipt') }}';
                    } else if (json.status === 'failed') {
                        document.querySelector('h2').textContent = 'Pembayaran Gagal';
                        document.querySelector('p').textContent = 'Pembayaran Anda gagal diproses. Silakan coba lagi.';
                        document.querySelector('.spinner').style.display = 'none';
                    }
                })
                .catch(e => console.error(e));
        }

        // Check status setiap 2 detik
        setInterval(checkPaymentStatus, 2000);

        // First check after 1 second
        setTimeout(checkPaymentStatus, 1000);

        // Simulasi pembayaran sukses setelah 5 detik (untuk demo)
        setTimeout(() => {
            if (document.querySelector('h2').textContent === 'Memproses Pembayaran') {
                // Trigger success callback
                fetch(`{{ route('payment.callback') }}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({
                        payment_id: paymentId,
                        transaction_id: 'TXN-' + Date.now(),
                        status: 'success',
                        payment_method: 'simulated'
                    })
                });
            }
        }, 5000);
    </script>
</body>
</html>
