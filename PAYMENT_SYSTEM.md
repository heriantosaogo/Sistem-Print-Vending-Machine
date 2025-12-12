# Payment System - Dokumentasi Lengkap

## Alur Sistem Pembayaran

```
Upload File
    ↓
Preview (Pilih ukuran & warna)
    ↓
Payment Checkout (Isi data customer)
    ↓
Payment Processing (Tunggu konfirmasi)
    ↓
Payment Receipt (Bukti pembayaran)
```

## Fitur Sistem

✅ **Order Management**

-   Generate nomor pesanan otomatis (ORD-YYYYMMDD-XXXXXX)
-   Track status order (pending, paid, failed, expired)
-   Simpan metadata file, ukuran kertas, mode warna

✅ **Payment Processing**

-   Hitung harga otomatis berdasarkan jumlah halaman
-   Pricing: Rp. 500/halaman (BW), Rp. 1000/halaman (Warna)
-   Multiple payment methods: Bank Transfer, E-Wallet, Kartu Kredit

✅ **Security**

-   Validasi customer info (nama, telepon, email)
-   Track transaction ID dari payment gateway
-   Store full payment response untuk audit

✅ **User Experience**

-   Real-time polling pada halaman processing
-   Automatic redirect ke receipt saat payment sukses
-   Print-friendly receipt halaman

## Database Schema

### Table: orders

```sql
id          | BIGINT PRIMARY KEY
order_number| VARCHAR(255) UNIQUE
total_pages | INT
total_price | INT (Rupiah)
paper_size  | ENUM (a4, f4)
color_mode  | ENUM (color, bw)
files       | JSON
status      | ENUM (pending, paid, failed, expired)
customer_name | VARCHAR(255)
customer_phone| VARCHAR(255)
customer_email| VARCHAR(255)
created_at  | TIMESTAMP
updated_at  | TIMESTAMP
```

### Table: payments

```sql
id              | BIGINT PRIMARY KEY
order_id        | BIGINT FOREIGN KEY
transaction_id  | VARCHAR(255) UNIQUE
payment_method  | VARCHAR(255)
amount          | INT (Rupiah)
status          | ENUM (pending, success, failed, cancelled)
gateway_response| JSON
paid_at         | TIMESTAMP
created_at      | TIMESTAMP
updated_at      | TIMESTAMP
```

## Setup & Jalankan

### 1. Run Migrations

```powershell
php artisan migrate
```

### 2. Jalankan Server

```powershell
php artisan serve
```

### 3. Test Alur

-   Buka `http://127.0.0.1:8000/`
-   Upload file
-   Lihat preview
-   Klik "Lanjutkan ke Pembayaran" → Checkout
-   Isi data customer
-   Pilih payment method
-   Sistem akan simulate payment sukses dalam 5 detik
-   Lihat receipt

## File-File Baru

| File                                                              | Deskripsi                            |
| ----------------------------------------------------------------- | ------------------------------------ |
| `app/Models/Order.php`                                            | Model Order dengan relasi ke Payment |
| `app/Models/Payment.php`                                          | Model Payment dengan helper methods  |
| `app/Http/Controllers/PaymentController.php`                      | Logic checkout, process, callback    |
| `resources/views/payment/checkout.blade.php`                      | Form checkout dengan order summary   |
| `resources/views/payment/processing.blade.php`                    | Halaman loading dengan polling       |
| `resources/views/payment/receipt.blade.php`                       | Bukti pembayaran & receipt           |
| `database/migrations/2025_11_30_120000_create_orders_table.php`   | Migration table orders               |
| `database/migrations/2025_11_30_120001_create_payments_table.php` | Migration table payments             |

## Routes

```php
GET  /payment              → PaymentController@checkout
POST /payment/process      → PaymentController@process
POST /payment/callback     → PaymentController@callback (webhook)
GET  /payment/receipt      → PaymentController@receipt
GET  /payment/status       → PaymentController@status (JSON API)
```

## Pricing Logic

```php
// Hitung harga per page
if ($colorMode === 'color') {
    $price_per_page = 1000;  // Rp. 1000 per halaman
} else {
    $price_per_page = 500;   // Rp. 500 per halaman
}

// Total = jumlah halaman × harga per halaman
$total = $total_pages × $price_per_page;
```

### Contoh Harga

-   10 halaman BW: 10 × Rp. 500 = Rp. 5.000
-   10 halaman Color: 10 × Rp. 1.000 = Rp. 10.000
-   5 halaman BW + 3 halaman Color = (5 × 500) + (3 × 1000) = Rp. 5.500

## API Endpoints

### GET /payment/status

Polling untuk mengecek status pembayaran

**Query Parameters:**

-   `payment_id` (required) - ID payment

**Response:**

```json
{
    "ok": true,
    "payment_id": 1,
    "status": "success|failed|pending",
    "order_status": "paid|failed|pending",
    "transaction_id": "TXN-1234567890",
    "paid_at": "2025-11-30T12:00:00Z"
}
```

### POST /payment/callback

Webhook dari payment gateway

**Body (JSON):**

```json
{
  "payment_id": 1,
  "transaction_id": "TXN-1234567890",
  "status": "success",
  "payment_method": "bank_transfer",
  "gateway_response": { ... }
}
```

## Controller Methods

### checkout()

-   Ambil data dari session (uploaded_files, paper_size, color_mode)
-   Hitung total halaman dari files
-   Buat Order baru jika belum ada
-   Return view checkout dengan order details

### process()

-   Validasi customer info
-   Update customer data di Order
-   Buat Payment record
-   Return view processing dengan polling

### callback()

-   Terima webhook dari payment gateway
-   Update Payment status
-   Update Order status
-   Return JSON response

### receipt()

-   Ambil Order dari session
-   Return view receipt dengan bukti pembayaran

### status()

-   Query Payment by ID
-   Return JSON dengan payment status
-   Used untuk polling di halaman processing

## Session Management

```php
// Setelah upload
session(['uploaded_files' => [...]])

// Setelah preview
session(['paper_size' => 'a4|f4'])
session(['color_mode' => 'color|bw'])

// Saat checkout
session(['order_id' => order.id])
session(['payment_id' => payment.id])
```

## Testing Checklist

-   [ ] Run migrations: `php artisan migrate`
-   [ ] Upload file (PDF/DOC/DOCX)
-   [ ] Lihat preview dan pilih setting
-   [ ] Klik "Lanjutkan ke Pembayaran"
-   [ ] Isi form checkout (nama, telepon, email)
-   [ ] Pilih payment method
-   [ ] Klik "Lanjutkan ke Pembayaran"
-   [ ] Tunggu halaman processing (auto-redirect ke receipt dalam 5 detik)
-   [ ] Verifikasi receipt tampil dengan benar
-   [ ] Print receipt
-   [ ] Cek database: tabel orders & payments berisi data baru

## Opsi Pengembangan Lanjutan

### 1. Integrasi Midtrans (Real Payment Gateway)

```bash
composer require midtrans/midtrans-php
```

Update `PaymentController@process()`:

```php
$snap = \Midtrans\Snap::createTransaction($params);
return view('payment.midtrans', ['snapToken' => $snap->token]);
```

### 2. Email Notification

```php
// Saat payment sukses
Mail::send('emails.payment-success', ['order' => $order], function($msg) {
    $msg->to($order->customer_email);
});
```

### 3. Admin Dashboard

-   View all orders
-   Filter by status
-   Export payment reports

### 4. Automated Processing

-   Queue job untuk print dokumen
-   Send confirmation email
-   Generate shipping label

### 5. Refund Management

-   Handle failed payments
-   Manual refund interface
-   Refund history tracking

---

**Version:** 1.0  
**Last Updated:** 30 Nov 2025  
**Status:** Ready for Integration with Payment Gateway
