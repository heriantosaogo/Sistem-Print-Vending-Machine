@extends('layouts.app')

@section('title', 'Menunggu Pencetakan')

@section('content')
    <div class="card">
        <h2 style="margin-bottom: 18px;">Menunggu Antrian Cetak</h2>

        <div style="background:#f8fafc; padding:16px; border-radius:8px; margin-bottom:24px;">
            <h3>Pesanan Anda Sedang Diproses</h3>
            <p><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
            <p><strong>Total Halaman:</strong> {{ $order->total_pages }} halaman</p>
            <p><strong>Jumlah Copy:</strong> {{ $order->copy_count ?? 1 }}</p>
            <p><strong>Jumlah Tagihan:</strong> Rp. {{ number_format($order->total_price,0,',','.') }}</p>
        </div>

        <div id="statusBox" style="text-align:center; padding:24px; background:#fff; border-radius:8px;">
            <div id="statusText" style="font-size:20px; font-weight:600; margin-bottom:8px;">Menunggu konfirmasi...</div>
            <div id="progress" style="width:100%; background:#e5e7eb; height:12px; border-radius:8px; overflow:hidden;">
                <div id="progressBar" style="width:0%; height:12px; background:#16a34a;"></div>
            </div>
            <div style="margin-top:12px; color:#6b7280;" id="statusNote">Halaman akan dikirim ke printer segera setelah pembayaran diverifikasi.</div>
        </div>

        <div style="margin-top:18px; display:flex; justify-content:center; gap:12px;">
            <a href="{{ route('home') }}" style="padding:10px 18px; border-radius:8px; background:#fff; border:1px solid #d1d5db; text-decoration:none; color:#475569;">Kembali ke Beranda</a>
            <a id="receiptLink" href="{{ route('payment.receipt') }}" style="display:none; padding:10px 18px; border-radius:8px; background:#2563eb; color:#fff; text-decoration:none;">Lihat Bukti / Download</a>
        </div>
    </div>

    <script>
        const statusUrl = `{{ route('printing.status') }}`;

        function updateProgress(p) {
            document.getElementById('progressBar').style.width = p + '%';
        }

        function pollStatus() {
            fetch(statusUrl)
                .then(r => r.json())
                .then(json => {
                    if (!json.ok) return;
                    const s = json.status;
                    if (s === 'queued') {
                        document.getElementById('statusText').textContent = 'Antrian diterima — menunggu giliran.';
                        updateProgress(json.progress || 0);
                    } else if (s === 'printing') {
                        document.getElementById('statusText').textContent = 'Sedang mencetak...';
                        updateProgress(json.progress || 20);
                    } else if (s === 'completed') {
                        document.getElementById('statusText').textContent = 'Selesai dicetak.';
                        updateProgress(100);
                        document.getElementById('statusNote').textContent = 'File sudah dicetak. Anda dapat mengambil hasil cetak.';
                        document.getElementById('receiptLink').style.display = 'inline-block';
                        return; // stop polling
                    } else {
                        document.getElementById('statusText').textContent = s;
                    }

                    setTimeout(pollStatus, 2000);
                })
                .catch(err => {
                    console.error(err);
                    setTimeout(pollStatus, 4000);
                });
        }

        // start polling
        pollStatus();
    </script>
@endsection
