<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\PreviewController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\PaymentController;

// Homepage
Route::get('/', [HomeController::class, 'home'])->name('home');

// Upload
Route::get('/upload', [UploadController::class, 'upload'])->name('upload');
Route::post('/upload', [UploadController::class, 'store'])->name('upload.process');

// QR session (host shows QR; mobile scans and uploads using token)
Route::get('/qr', [QrController::class, 'show'])->name('qr.show');
Route::get('/qr/scan', [QrController::class, 'mobileForm'])->name('qr.scan');
Route::post('/qr/upload', [QrController::class, 'mobileStore'])->name('qr.upload');
Route::get('/qr/status', [QrController::class, 'status'])->name('qr.status');
// Preview
Route::get('/preview', [PreviewController::class, 'show'])->name('preview');
Route::post('/preview/process', [PreviewController::class, 'process'])->name('preview.process');

// Payment
Route::get('/payment/checkout', [PaymentController::class, 'checkout'])->name('payment.checkout');
Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
Route::post('/payment/callback', [PaymentController::class, 'callback'])->name('payment.callback');
Route::get('/payment/receipt', [PaymentController::class, 'receipt'])->name('payment.receipt');
	Route::post('/payment/demo-confirm', [PaymentController::class, 'demoConfirm'])->name('payment.demo_confirm');
    
	// Printing wait/polling endpoints
	Route::get('/printing/wait', [\App\Http\Controllers\PrintingController::class, 'wait'])->name('printing.wait');
	Route::get('/printing/status', [\App\Http\Controllers\PrintingController::class, 'status'])->name('printing.status');
Route::get('/payment/status', [PaymentController::class, 'status'])->name('payment.status');
