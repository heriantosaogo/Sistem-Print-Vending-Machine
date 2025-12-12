# 🎯 SETUP GUIDE - PrintNow Application

Panduan lengkap untuk setup dan menjalankan aplikasi PrintNow dengan fitur Upload QR + Payment.

## 📋 Daftar Fitur

✅ **QR Code Upload System**

-   Host menampilkan QR code
-   Mobile device scan QR untuk upload file
-   Single-use token dengan expiry 10 menit
-   Polling untuk tracking upload

✅ **File Upload & Preview**

-   Upload multiple files (PDF, DOC, DOCX)
-   Hitung jumlah halaman otomatis
-   Preview sebelum proses
-   Pilih ukuran kertas (A4/F4) & mode warna (Color/BW)

✅ **Payment System**

-   Generate pesanan otomatis
-   Multiple payment methods (Bank Transfer, E-Wallet, Credit Card)
-   Pricing dynamic (Rp. 500 BW, Rp. 1000 Color per halaman)
-   Receipt & print-friendly bukti pembayaran
-   Integration-ready untuk Midtrans

## 🚀 Quick Start (5 Menit)

### 1. Setup Database

```powershell
cd e:\printnow
php artisan migrate
```

### 2. Jalankan Server

```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

### 3. Akses Aplikasi

```
http://127.0.0.1:8000
```

### 4. Test Alur Lengkap

1. **Upload** → `http://127.0.0.1:8000/upload`
    - Pilih file PDF/DOC/DOCX
2. **Preview** → Lihat halaman & pilih setting
3. **Checkout** → Isi data customer
4. **Payment** → Sistem auto-process (demo: 5 detik)
5. **Receipt** → Bukti pembayaran

## 📁 Struktur File Baru

```
app/
├── Http/Controllers/
│   ├── QrController.php          # QR upload logic
│   ├── PaymentController.php     # Payment processing
│   └── PreviewController.php     (modified)
├── Models/
│   ├── QrSession.php             # QR session model
│   ├── Order.php                 # Order model
│   └── Payment.php               # Payment model
config/
├── midtrans.php                  # Payment gateway config
database/migrations/
├── 2025_11_30_103144_create_qr_sessions_table.php
├── 2025_11_30_120000_create_orders_table.php
├── 2025_11_30_120001_create_payments_table.php
resources/views/
├── qr.blade.php                  # QR display
├── mobile_upload.blade.php       # Mobile upload form
├── mobile_upload_success.blade.php
├── payment/
│   ├── checkout.blade.php        # Checkout form
│   ├── processing.blade.php      # Payment loading
│   └── receipt.blade.php         # Receipt page
routes/
├── web.php                       (modified)
documentation/
├── QR_UPLOAD_GUIDE.md            # QR system docs
└── PAYMENT_SYSTEM.md             # Payment docs
```

## 🌐 Routes & Endpoints

### User Routes

```
GET  /                       → Homepage
GET  /upload                 → Upload file form
POST /upload                 → Process upload
GET  /preview                → Preview uploaded files
POST /preview/process        → Confirm preview settings
GET  /payment                → Checkout page
POST /payment/process        → Process checkout
GET  /payment/receipt        → Receipt page
```

### QR Routes

```
GET  /qr                     → Display QR for host
GET  /qr/scan?token=XXX      → Mobile upload form
POST /qr/upload              → Receive mobile upload
GET  /qr/status?token=XXX    → Polling endpoint (JSON)
```

### Payment Routes

```
GET  /payment                → Checkout form
POST /payment/process        → Submit checkout
POST /payment/callback       → Webhook from payment gateway
GET  /payment/receipt        → Receipt/bukti pembayaran
GET  /payment/status         → Polling payment status
```

## 💾 Database Tables

### qr_sessions

-   `id` - Primary key
-   `token` - Unique token untuk QR
-   `machine_id` - Machine identifier (nullable)
-   `is_used` - Flag untuk single-use
-   `expires_at` - Expiry timestamp
-   `metadata` - JSON data (files info)

### orders

-   `id` - Primary key
-   `order_number` - Unique order number (ORD-YYYYMMDD-XXXXXX)
-   `total_pages` - Total halaman
-   `total_price` - Total harga (Rupiah)
-   `paper_size` - a4 atau f4
-   `color_mode` - color atau bw
-   `files` - JSON array of files
-   `status` - pending/paid/failed/expired
-   `customer_name`, `customer_phone`, `customer_email`

### payments

-   `id` - Primary key
-   `order_id` - Foreign key ke orders
-   `transaction_id` - ID dari payment gateway
-   `payment_method` - bank_transfer/e_wallet/credit_card
-   `amount` - Total harga
-   `status` - pending/success/failed/cancelled
-   `gateway_response` - JSON response dari gateway
-   `paid_at` - Timestamp pembayaran

## 🔒 Security Features

✅ Single-use QR tokens (is_used flag)
✅ Token expiration (10 menit default)
✅ Customer data validation
✅ File MIME type validation
✅ Transaction audit trail (gateway_response)
✅ Session-based order tracking

## 🧪 Testing

### Test QR Upload

```bash
# Terminal 1: Run server
php artisan serve

# Terminal 2: Open browser
http://127.0.0.1:8000/qr

# Scan QR dengan mobile atau gunakan online decoder
# Upload file dari mobile browser
```

### Test Payment Flow

```bash
# Upload → Preview → Checkout → Processing → Receipt
# Payment otomatis sukses dalam 5 detik (demo mode)
```

### Test Database

```powershell
# Lihat records
php artisan tinker

# Check QrSession
QrSession::all()
QrSession::find(1)

# Check Order
Order::all()
Order::with('payment')->get()

# Check Payment
Payment::all()
Payment::find(1)
```

## 📝 Environment Variables

Tambahkan ke `.env`:

```dotenv
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=sqlite

# Payment Gateway (optional untuk production)
MIDTRANS_ENABLED=false
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_MERCHANT_ID=your_merchant_id
MIDTRANS_ENVIRONMENT=sandbox
```

## 🔧 Integrasi Payment Gateway

### Setup Midtrans (Production)

1. **Buat akun di Midtrans**

    - https://dashboard.midtrans.com
    - Dapatkan Server Key dan Client Key

2. **Update .env**

```dotenv
MIDTRANS_ENABLED=true
MIDTRANS_SERVER_KEY=SB-Mid-xxxxxxxxxxxxxx
MIDTRANS_CLIENT_KEY=SB-Clie-xxxxxxxxxxxxxx
MIDTRANS_MERCHANT_ID=G12345
MIDTRANS_ENVIRONMENT=sandbox  # production untuk live
```

3. **Install Midtrans SDK**

```bash
composer require midtrans/midtrans-php
```

4. **Update PaymentController** (gunakan Snap API)

```php
$snap = \Midtrans\Snap::createTransaction($transactionData);
return view('payment.midtrans', ['snapToken' => $snap->token]);
```

### Alternative Payment Gateways

-   **Stripe** → `composer require stripe/stripe-php`
-   **PayPal** → `composer require paypal/checkout-sdk`
-   **GCash/GoPay** → Gunakan reseller API

## 📊 Admin Features (Planned)

-   [ ] Dashboard untuk lihat semua orders
-   [ ] Filter & export reports
-   [ ] Refund management
-   [ ] Customer support interface
-   [ ] Revenue analytics

## 📧 Email Notifications

Configurasi di `config/mail.php`:

```php
// Saat payment sukses
Mail::send('emails.payment-success', ['order' => $order], ...)

// Saat dokumen selesai
Mail::send('emails.order-completed', ['order' => $order], ...)
```

## 🐛 Troubleshooting

### Mobile tidak bisa scan QR

-   Gunakan `php artisan serve --host=0.0.0.0`
-   Cek firewall membolehkan port 8000
-   Pastikan ponsel & PC di jaringan sama

### File tidak tersimpan

-   Jalankan `php artisan storage:link`
-   Cek permission folder `storage/app/public`

### Payment tidak dikonfirmasi

-   Buka DevTools (F12) → Console
-   Cek XHR request ke `/payment/status`
-   Verifikasi database `payments` table terisi

### QR token expired

-   Generate QR baru (refresh halaman)
-   Token berlaku 10 menit

## 📚 Documentation

Lihat file lengkap:

-   `QR_UPLOAD_GUIDE.md` - Dokumentasi QR system
-   `PAYMENT_SYSTEM.md` - Dokumentasi payment

## 🚀 Deployment

### Production Checklist

-   [ ] Set `APP_ENV=production`
-   [ ] Set `APP_DEBUG=false`
-   [ ] Generate `APP_KEY` baru
-   [ ] Setup proper `.env` dengan credentials
-   [ ] Run `php artisan config:cache`
-   [ ] Setup SSL certificate (HTTPS)
-   [ ] Setup payment gateway real credentials
-   [ ] Test email notifications
-   [ ] Setup monitoring & logging
-   [ ] Backup database regularly

### Deploy ke VPS

```bash
# 1. Clone repository
git clone <repo> /var/www/printnow

# 2. Install dependencies
cd /var/www/printnow
composer install --no-dev

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Database
php artisan migrate --force

# 5. Storage & cache
php artisan storage:link
php artisan config:cache

# 6. Setup supervisor untuk queue
# 7. Setup nginx/apache
# 8. SSL certificate (certbot)
```

## 💡 Tips & Best Practices

1. **Session Cleanup**

    - Clear session setelah payment sukses
    - Prevent duplicate orders

2. **Error Handling**

    - Log semua payment gateway errors
    - Notify admin saat payment gagal

3. **Performance**

    - Cache pricing rules
    - Optimize file upload size
    - Use queue untuk long-running tasks

4. **User Experience**
    - Show progress bar
    - Email confirmation
    - SMS notification (optional)

---

**Version:** 1.0
**Last Updated:** 30 Nov 2025
**Support:** DIY Setup Guide
