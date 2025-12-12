# Integrasi Midtrans Payment Gateway

Panduan lengkap untuk mengintegrasikan Midtrans sebagai payment gateway untuk PrintNow.

## Prerequisites

-   Akun Midtrans (gratis) di https://midtrans.com
-   Dashboard Midtrans access untuk mendapatkan credentials

## Setup Steps

### 1. Daftar & Login di Midtrans

1. Buka https://midtrans.com
2. Klik "Sign Up" dan pilih tipe akun "Merchant"
3. Isi form registrasi dan verify email
4. Login ke dashboard

### 2. Dapatkan API Keys

1. Login ke https://dashboard.midtrans.com
2. Pilih Environment: **Sandbox** (untuk development) atau **Production** (untuk live)
3. Buka menu **Settings → Access Keys**
4. Copy:
    - **Server Key** → untuk backend/server
    - **Client Key** → untuk frontend
    - **Merchant ID** → identitas merchant

### 3. Konfigurasi di Laravel

Tambahkan credentials ke file `.env`:

```env
MIDTRANS_ENABLED=true
MIDTRANS_SERVER_KEY=Sandbox-XXXXXXXXXXXXXXXXX
MIDTRANS_CLIENT_KEY=Sandbox-XXXXXXXXXXXXXXXX
MIDTRANS_MERCHANT_ID=Gxxxxxx
MIDTRANS_ENVIRONMENT=sandbox
MIDTRANS_3D_SECURE=true
```

**Penting:**

-   Gunakan `sandbox` untuk testing
-   Ubah ke `production` ketika go-live
-   Jangan share Server Key di frontend/public

### 4. Jalankan Migrasi Database

```bash
php artisan migrate
```

### 5. Setup Webhook/Callback

1. Login ke Midtrans Dashboard
2. Buka **Settings → Notification URL**
3. Atur HTTP POST Notification URL ke:
    ```
    https://yourdomain.com/payment/callback
    ```
4. Test notification untuk memastikan working

## Fitur yang Sudah Diintegrasikan

### Payment Methods Tersedia

-   ✅ Bank Transfer (Transfer Bank)
-   ✅ E-Wallet (GoPay, OVO, Dana, Linkaja)
-   ✅ Kartu Kredit (Visa, Mastercard, Amex)
-   ✅ BNPL (Buy Now Pay Later)

### Alur Pembayaran

1. **User memilih metode pembayaran** di halaman checkout
2. **Snap Token dihasilkan** dari PaymentController
3. **Midtrans Snap embedded** di halaman pembayaran
4. **User menyelesaikan pembayaran** di modal Snap
5. **Midtrans mengirim callback** ke webhook
6. **Order status diupdate** berdasarkan callback
7. **Receipt ditampilkan** jika pembayaran sukses

### Status Payment

-   `pending` — Pembayaran menunggu
-   `success` — Pembayaran berhasil
-   `failed` — Pembayaran gagal
-   `expired` — Pembayaran kadaluarsa

## Testing dengan Sandbox

### Test Card Numbers

**Success:**

-   Visa: `4811111111111114`
-   Mastercard: `5555555555554444`

**Failed:**

-   Visa: `4111111111111142`

### Test Credentials (Sandbox)

Gunakan credentials default untuk testing tanpa perlu daftar dulu:

-   OTP: `123456`
-   Password: `123456`

## Production Deployment

Saat siap go-live:

1. **Update `.env`:**

    ```env
    MIDTRANS_ENVIRONMENT=production
    MIDTRANS_SERVER_KEY=Production-XXXXX
    MIDTRANS_CLIENT_KEY=Production-XXXXX
    ```

2. **Pastikan HTTPS aktif** (Midtrans production memerlukan HTTPS)

3. **Update Webhook URL** di dashboard ke production URL

4. **Test full flow** sebelum production:
    - Upload file
    - Preview & checkout
    - Lakukan pembayaran test
    - Verifikasi order & payment record di database

## Troubleshooting

### "Gagal membuat token pembayaran"

-   Cek `.env` apakah Midtrans credentials sudah benar
-   Pastikan `MIDTRANS_ENABLED=true`
-   Lihat logs di `storage/logs/laravel.log`

### Callback tidak masuk

-   Verifikasi webhook URL di Midtrans Dashboard
-   Pastikan URL accessible dari internet
-   Check firewall/security rules

### Payment status tidak update

-   Cek signature verification di callback handler
-   Verifikasi Server Key yang digunakan untuk signature

## API References

-   Midtrans Documentation: https://docs.midtrans.com
-   Snap API: https://docs.midtrans.com/en/snap/overview
-   Webhook Documentation: https://docs.midtrans.com/en/after-payment/http-notification

## Support

-   Midtrans Support: support@midtrans.com
-   Dashboard Help: https://dashboard.midtrans.com (ada live chat)
