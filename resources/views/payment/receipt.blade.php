@extends('layouts.app')

@section('title', 'Bukti Pembayaran')

@section('content')
    <div class="card">
        <div style="text-align:center; margin-bottom:24px;">
            <div style="font-size:48px; color:#16a34a; margin-bottom:8px;">✓</div>
            <h2>Pembayaran Berhasil!</h2>
            <p style="color:#666;">Terima kasih telah menggunakan layanan kami.</p>
        </div>

        <!-- Receipt Details -->
        <div style="background:#f8fafc; padding:24px; border-radius:8px; margin-bottom:24px;">
            <h3>Bukti Pembayaran</h3>
            
            <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #d1d5db;">
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Nomor Pesanan:</span>
                    <strong>{{ $order->order_number }}</strong>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Status:</span>
                    <strong style="color:#16a34a;">{{ strtoupper($order->status) }}</strong>
                </div>
                @if($order->payment && $order->payment->transaction_id)
                    <div style="display:flex; justify-content:space-between;">
                        <span>ID Transaksi:</span>
                        <strong>{{ $order->payment->transaction_id }}</strong>
                    </div>
                @endif
            </div>

            <div style="margin-bottom:16px; padding-bottom:16px; border-bottom:1px solid #d1d5db;">
                <h4 style="margin-top:0;">Detail Pesanan</h4>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Total Halaman:</span>
                    <span>{{ $order->total_pages }} halaman</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Ukuran Kertas:</span>
                    <span>{{ strtoupper($order->paper_size) }}</span>
                </div>
                <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
                    <span>Mode Warna:</span>
                    <span>{{ $order->color_mode === 'color' ? 'Warna' : 'Hitam & Putih' }}</span>
                </div>
                @if($order->payment)
                    <div style="display:flex; justify-content:space-between;">
                        <span>Metode Pembayaran:</span>
                        <span>{{ ucfirst(str_replace('_', ' ', $order->payment->payment_method ?? 'N/A')) }}</span>
                    </div>
                @endif
            </div>

            <div style="background:white; padding:16px; border-radius:6px; border:2px dashed #d1d5db;">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <span style="color:#666;">Total Pembayaran:</span>
                        <h3 style="margin:4px 0;">Rp. {{ number_format($order->total_price, 0, ',', '.') }}</h3>
                    </div>
                    <div style="font-size:12px; color:#999;">
                        @if($order->payment && $order->payment->paid_at)
                            Dibayar pada: {{ $order->payment->paid_at->format('d M Y, H:i') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Files to Print -->
        <div style="background:#fff3cd; border-left:4px solid #ffc107; padding:12px; border-radius:4px; margin-bottom:24px;">
            <p style="margin:0; color:#856404;">
                <strong>ℹ️ File untuk Dicetak:</strong> Klik tombol "Cetak File" di bawah untuk mencetak dokumen Anda.
            </p>
        </div>

        <!-- Action Buttons -->
        <div style="display:flex; gap:12px; justify-content:center; margin-bottom:24px;">
            <button onclick="printFiles()" style="padding:10px 24px; border-radius:8px; background:#2563eb; color:#fff; border:none; cursor:pointer; font-weight:bold;">
                🖨️ Cetak File
            </button>
            <a href="{{ route('home') }}" style="padding:10px 24px; border-radius:8px; background:#f3f4f6; border:1px solid #d1d5db; text-decoration:none;">
                Kembali ke Beranda
            </a>
        </div>

        <!-- Info Message -->
        <div style="background:#dbeafe; border-left:4px solid #2563eb; padding:12px; border-radius:4px;">
            <p style="margin:0; color:#1e40af;">
                <strong>✓ Sukses:</strong> Pembayaran Anda telah diterima. Silakan cetak dokumen di atas. Pesanan Anda akan diproses segera.
            </p>
        </div>
    </div>

    <!-- Hidden print content: embed PDFs and provide links for non-PDFs -->
    <div id="printContent" style="display:none; padding:20px;">
        <h1 style="text-align:center;">DOKUMEN CETAK</h1>
        <h3 style="text-align:center;">Pesanan #{{ $order->order_number }}</h3>
        <p style="text-align:center; margin-bottom:18px;">
            Tanggal: {{ $order->created_at->format('d M Y H:i') }} — Total Halaman: {{ $order->total_pages }} — Ukuran: {{ strtoupper($order->paper_size) }} — {{ $order->color_mode === 'color' ? 'Warna' : 'BW' }}
        </p>

        <h3>File yang Dicetak:</h3>

        @foreach($files as $file)
            @php
                $publicUrl = asset('storage/' . ($file['stored_path'] ?? ''));
                $ext = strtolower(pathinfo($file['stored_path'] ?? '', PATHINFO_EXTENSION));
            @endphp

            <div style="margin-bottom:22px; page-break-after:always;">
                <div style="margin-bottom:8px;">
                    <strong>{{ $file['original_name'] }}</strong>
                    <span style="color:#6b7280;"> — {{ $file['pages'] ?? 1 }} hal.</span>
                </div>

                @if($ext === 'pdf')
                    <div style="width:100%; height:1100px; border:1px solid #e5e7eb;">
                        <iframe src="{{ $publicUrl }}" width="100%" height="100%" style="border:0;" allowfullscreen></iframe>
                    </div>
                @else
                    <div style="padding:12px; background:#fff; border:1px dashed #d1d5db; border-radius:6px;">
                        <p style="margin:0 0 8px 0;">File ini bukan PDF. Silakan unduh dan cetak pada aplikasi yang sesuai.</p>
                        <a href="{{ $publicUrl }}" target="_blank" style="color:#2563eb; text-decoration:underline;">Buka / Unduh {{ $file['original_name'] }}</a>
                    </div>
                @endif
            </div>
        @endforeach

        <hr style="margin: 10px 0;">
        <p style="text-align:center; font-size:12px; color:#666; margin-top:6px;">
            Terima kasih telah menggunakan PrintNow — Pesanan Anda akan diproses dan siap diambil.
        </p>
    </div>

    <script>
        function printFiles() {
            const printWindow = window.open('', '', 'width=800,height=600');
            const printContent = document.getElementById('printContent').innerHTML;
            printWindow.document.write('<html><head><title>Cetak Dokumen</title></head><body>');
            printWindow.document.write(printContent);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
        }
    </script>
@endsection
