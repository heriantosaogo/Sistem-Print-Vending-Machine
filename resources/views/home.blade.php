<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Beranda - Vending Printer')

@section('content')
    <div class="card">
        <h1>Cetak Dokumen Tanpa Login</h1>
        <p>Selamat datang! Di sini kamu bisa mengunggah file (PDF / Word), memilih pengaturan kertas dan warna, lalu
            melakukan pembayaran untuk mencetak — semua tanpa perlu login.</p>

        <div style="margin-top:20px;">
            <a class="btn" href="{{ route('upload') }}">Mulai Cetak</a>
        </div>

        <hr style="margin:24px 0; border:none; border-top:1px solid #eef2f7">

        <h3>Cara kerja singkat</h3>
        <ol>
            <li>Tekan <strong>Mulai Cetak</strong></li>
            <li>Unggah file PDF atau Word</li>
            <li>Pilih tipe kertas dan warna</li>
            <li>Bayar dan dokumen akan dikirim ke printer</li>
        </ol>
    </div>
@endsection
