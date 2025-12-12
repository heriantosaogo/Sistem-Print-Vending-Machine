# 📋 Quick Reference Card - PrintNow API

## 🔗 All Routes

### User Routes

| Method | Path               | Controller                 | Name            |
| ------ | ------------------ | -------------------------- | --------------- |
| GET    | `/`                | HomeController@home        | home            |
| GET    | `/upload`          | UploadController@upload    | upload          |
| POST   | `/upload`          | UploadController@store     | upload.process  |
| GET    | `/preview`         | PreviewController@show     | preview         |
| POST   | `/preview/process` | PreviewController@process  | preview.process |
| GET    | `/payment`         | PaymentController@checkout | payment         |
| POST   | `/payment/process` | PaymentController@process  | payment.process |
| GET    | `/payment/receipt` | PaymentController@receipt  | payment.receipt |

### QR Routes

| Method | Path         | Controller               | Name      |
| ------ | ------------ | ------------------------ | --------- |
| GET    | `/qr`        | QrController@show        | qr.show   |
| GET    | `/qr/scan`   | QrController@mobileForm  | qr.scan   |
| POST   | `/qr/upload` | QrController@mobileStore | qr.upload |
| GET    | `/qr/status` | QrController@status      | qr.status |

### Payment Routes

| Method | Path                | Controller                 | Name             |
| ------ | ------------------- | -------------------------- | ---------------- |
| GET    | `/payment/status`   | PaymentController@status   | payment.status   |
| POST   | `/payment/callback` | PaymentController@callback | payment.callback |

---

## 📊 Database Models

### Order Model

```php
Order::create([
    'order_number' => 'ORD-YYYYMMDD-XXXXXX',
    'total_pages' => 10,
    'total_price' => 5000,
    'paper_size' => 'a4',
    'color_mode' => 'bw',
    'files' => [...],
    'status' => 'pending',
    'customer_name' => 'John Doe',
    'customer_phone' => '081234567890',
    'customer_email' => 'john@example.com',
]);
```

### Payment Model

```php
Payment::create([
    'order_id' => 1,
    'transaction_id' => 'TXN-123456',
    'payment_method' => 'bank_transfer',
    'amount' => 5000,
    'status' => 'success',
    'gateway_response' => [...],
    'paid_at' => now(),
]);
```

### QrSession Model

```php
QrSession::create([
    'token' => Str::random(48),
    'machine_id' => 'MACHINE-001',
    'is_used' => false,
    'expires_at' => now()->addMinutes(10),
    'metadata' => ['files' => [...]],
]);
```

---

## 💰 Pricing

| Mode               | Price Per Page |
| ------------------ | -------------- |
| Black & White (BW) | Rp. 500        |
| Color              | Rp. 1.000      |

**Formula:** `Total = Total Pages × Price Per Page`

---

## 📡 API Responses

### GET /qr/status

```json
{
  "ok": true,
  "token": "abc123xyz...",
  "is_used": false,
  "expires_at": "2025-11-30T12:10:00Z",
  "metadata": { "files": [...] }
}
```

### GET /payment/status

```json
{
    "ok": true,
    "payment_id": 1,
    "status": "success",
    "order_status": "paid",
    "transaction_id": "TXN-123456",
    "paid_at": "2025-11-30T12:05:00Z"
}
```

### POST /payment/callback

Request Body:

```json
{
  "payment_id": 1,
  "transaction_id": "TXN-123456",
  "status": "success",
  "payment_method": "bank_transfer",
  "gateway_response": { ... }
}
```

Response:

```json
{ "ok": true }
```

---

## 🔄 Session Data

After upload:

```php
session([
    'uploaded_files' => [
        [
            'stored_name' => 'abcd1234.pdf',
            'stored_path' => 'temp_uploads/abcd1234.pdf',
            'original_name' => 'document.pdf',
            'pages' => 10,
        ],
        ...
    ],
    'paper_size' => 'a4',
    'color_mode' => 'bw',
]);
```

During checkout:

```php
session([
    'order_id' => 1,
    'payment_id' => 1,
]);
```

---

## 🛠 Useful Artisan Commands

```bash
# Migrations
php artisan migrate                  # Run migrations
php artisan migrate:rollback        # Rollback
php artisan migrate:fresh           # Fresh start
php artisan migrate:refresh         # Refresh

# Tinker (REPL)
php artisan tinker
> Order::all()
> Payment::all()
> QrSession::all()

# Cache & Config
php artisan config:cache           # Cache config
php artisan cache:clear            # Clear cache
php artisan view:cache              # Cache views

# Database
php artisan db:seed                 # Run seeders
php artisan db:show                 # Show tables
```

---

## 📝 Validation Rules

### Checkout Validation

```php
'customer_name' => 'required|string',
'customer_phone' => 'required|string',
'customer_email' => 'required|email',
'payment_method' => 'required|in:bank_transfer,e_wallet,credit_card',
```

### File Upload Validation

```php
'files' => 'required',
'files.*' => 'required|file|mimetypes:application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document',
```

---

## 🔐 Security Constants

-   **QR Token Length:** 48 characters (Str::random(48))
-   **QR Expiry:** 10 minutes (configurable)
-   **Payment Simulation Delay:** 5 seconds
-   **MIME Types Accepted:** PDF, DOC, DOCX

---

## 📂 File Storage

**Upload Directory:** `storage/app/public/temp_uploads/`

**Symlink:**

```bash
php artisan storage:link
# Creates: public/storage → storage/app/public
```

---

## 🧪 Test Scenarios

### Scenario 1: Normal Upload → Payment

1. GET `/upload`
2. POST `/upload` (upload files)
3. GET `/preview`
4. POST `/preview/process`
5. GET `/payment`
6. POST `/payment/process`
7. Wait 5s (auto-payment)
8. GET `/payment/receipt`

### Scenario 2: QR Mobile Upload

1. GET `/qr` (host sees QR)
2. Mobile: GET `/qr/scan?token=XXX`
3. Mobile: POST `/qr/upload` (upload files)
4. Host: Polling GET `/qr/status?token=XXX`
5. Host: Sees "File diterima"

---

## 🐛 Common Issues

| Issue                         | Solution                                       |
| ----------------------------- | ---------------------------------------------- |
| "Files not saved"             | Run `php artisan storage:link`                 |
| "QR session invalid"          | Token expired or already used, generate new QR |
| "Payment stuck on processing" | Check browser DevTools Console for errors      |
| "Mobile can't access host"    | Use `--host=0.0.0.0` and IP address            |
| "Database error"              | Run `php artisan migrate` again                |

---

## 📞 Key Files to Know

| File                                         | Purpose                     |
| -------------------------------------------- | --------------------------- |
| `routes/web.php`                             | All application routes      |
| `app/Http/Controllers/PaymentController.php` | Payment logic               |
| `app/Http/Controllers/QrController.php`      | QR logic                    |
| `app/Models/Order.php`                       | Order model & relationships |
| `app/Models/Payment.php`                     | Payment model & helpers     |
| `.env`                                       | Environment variables       |
| `database/migrations/`                       | Database schema             |
| `resources/views/payment/`                   | Payment views               |

---

## 📊 Status Codes

### Order Status

-   `pending` - Belum dibayar
-   `paid` - Sudah dibayar
-   `failed` - Pembayaran gagal
-   `expired` - Pesanan kadaluarsa

### Payment Status

-   `pending` - Menunggu konfirmasi
-   `success` - Pembayaran sukses
-   `failed` - Pembayaran gagal
-   `cancelled` - Pembayaran dibatalkan

### QR Session Status

-   `is_used = false` - Belum dipakai
-   `is_used = true` - Sudah dipakai (single-use)
-   `expires_at` - Waktu kadaluarsa

---

## 🎯 Next Steps

After MVP:

1. Integrate real payment gateway (Midtrans)
2. Add email notifications
3. Build admin dashboard
4. Create order history
5. Implement refund system

---

**Last Updated:** 30 Nov 2025
**Version:** 1.0 MVP
