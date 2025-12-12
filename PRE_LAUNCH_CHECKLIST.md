# ✅ PRE-LAUNCH CHECKLIST - PrintNow Payment System

## ⚡ READY TO RUN!

Gunakan checklist ini sebelum jalankan aplikasi untuk pertama kali.

---

## 🔧 Pre-Launch Setup (Do This First!)

### Step 1: Install Dependencies

```powershell
cd e:\printnow

# Install Laravel dependencies
composer install

# Install Midtrans SDK (optional, untuk production)
composer require midtrans/midtrans-php
```

**Status:** [ ] Completed

### Step 2: Setup Environment

```powershell
# Copy .env
copy .env.example .env

# Generate app key (jika belum ada)
php artisan key:generate
```

**Status:** [ ] Completed

### Step 3: Database Setup

```powershell
# Run all migrations (termasuk payment & QR)
php artisan migrate

# Verifikasi tables terbuat
php artisan tinker
> Schema::getTables()
```

**Expected Output:** Harus ada `orders`, `payments`, `qr_sessions`

**Status:** [ ] Completed

### Step 4: Storage Link

```powershell
# Link public storage untuk uploads
php artisan storage:link
```

**Status:** [ ] Completed

---

## ✅ Quick Verification

### Check Database Tables

```powershell
php artisan tinker

# Run these commands
Schema::hasTable('orders')          # should return true
Schema::hasTable('payments')        # should return true
Schema::hasTable('qr_sessions')    # should return true

# Check columns
Schema::getColumnListing('orders')
Schema::getColumnListing('payments')
Schema::getColumnListing('qr_sessions')
```

**Expected:**

-   ✅ orders table dengan 13 columns
-   ✅ payments table dengan 10 columns
-   ✅ qr_sessions table dengan 8 columns

**Status:** [ ] Verified

### Check Routes

```powershell
# List all routes
php artisan route:list

# Should see these payment routes:
# GET  /payment
# POST /payment/process
# GET  /payment/receipt
# GET  /payment/status
# POST /payment/callback
# etc...
```

**Status:** [ ] Verified

### Check Models

```powershell
php artisan tinker

# Check models load correctly
Order::count()           # should return 0 (no data yet)
Payment::count()         # should return 0 (no data yet)
QrSession::count()       # should return 0 (no data yet)
```

**Status:** [ ] Verified

---

## 🚀 Launch Application

### Step 1: Start Server

```powershell
cd e:\printnow

php artisan serve --host=0.0.0.0 --port=8000
```

**Expected Output:**

```
Laravel development server started: http://127.0.0.1:8000
```

**Status:** [ ] Server running

### Step 2: Open Application

Buka di browser salah satu:

-   `http://127.0.0.1:8000` (local only)
-   `http://<YOUR_IP>:8000` (network access)

**Expected:** Homepage muncul dengan button "Upload"

**Status:** [ ] Application loaded

---

## 🧪 Test Full Payment Flow

### Test Scenario 1: Normal Upload → Payment

**Step 1: Upload Files**

-   [ ] Buka `http://127.0.0.1:8000/upload`
-   [ ] Drag & drop 2-3 file PDF/DOCX
-   [ ] Klik "Lanjutkan ke Preview"

**Step 2: Preview & Settings**

-   [ ] Verifikasi halaman & page count tampil
-   [ ] Pilih ukuran kertas: **A4**
-   [ ] Pilih mode warna: **Warna** (Color)
-   [ ] Klik "Lanjutkan ke Pembayaran"

**Step 3: Checkout**

-   [ ] Form tampil dengan order summary
-   [ ] Lihat total harga dihitung benar
    -   Contoh: 10 pages × Rp. 1.000 = **Rp. 10.000**
-   [ ] Isi nama: **John Doe**
-   [ ] Isi telepon: **081234567890**
-   [ ] Isi email: **john@example.com**
-   [ ] Pilih metode pembayaran: **Bank Transfer**
-   [ ] Klik "Lanjutkan ke Pembayaran"

**Step 4: Payment Processing**

-   [ ] Halaman loading tampil dengan spinner
-   [ ] Text: "Mohon tunggu, kami sedang memproses pembayaran Anda..."
-   [ ] **Tunggu 5 detik** (auto-success dalam demo mode)
-   [ ] Halaman otomatis redirect ke receipt

**Step 5: Receipt**

-   [ ] Bukti pembayaran tampil
-   [ ] Lihat order number: **ORD-20251130-XXXXXX**
-   [ ] Lihat total: **Rp. 10.000**
-   [ ] Lihat customer info
-   [ ] Klik "Cetak" → halaman print-friendly muncul
-   [ ] Klik "Kembali ke Beranda" → kembali ke homepage

**Result:** ✅ Payment flow berfungsi normal

**Status:** [ ] PASS

---

### Test Scenario 2: QR Code Mobile Upload

**Part A: Host Side**

-   [ ] Buka `http://127.0.0.1:8000/qr`
-   [ ] Lihat QR code ditampilkan
-   [ ] Lihat token di bawah QR
-   [ ] Lihat teks "Waiting for scan..." atau "Scanning..." (sebelum scan)

**Part B: Mobile Side (Simulasi)**

-   [ ] Gunakan online QR decoder: https://zxing.org/w/decode.jspx
-   [ ] Upload QR image atau scan dengan camera
-   [ ] QR akan decode ke URL: `http://<IP>:8000/qr/scan?token=XXX`
-   [ ] Copy URL tersebut ke mobile browser

**Part C: Mobile Upload**

-   [ ] Di mobile, buka URL `/qr/scan?token=XXX`
-   [ ] Halaman upload form tampil
-   [ ] Pilih file untuk upload
-   [ ] Klik "Kirim"
-   [ ] Halaman "Terima Kasih" tampil

**Part D: Host Detection**

-   [ ] Kembali ke halaman QR di host
-   [ ] Dalam 2-3 detik, status berubah
-   [ ] Muncul: "File diterima. Files: [file names]"

**Result:** ✅ QR upload flow berfungsi normal

**Status:** [ ] PASS

---

## 📊 Verify Database Data

Setelah test payment, verifikasi database terisi:

```powershell
php artisan tinker

# Check orders created
Order::all()
# Should return: Collection with 1 Order

# Check payment created
Payment::all()
# Should return: Collection with 1 Payment

# Check detail
$order = Order::first()
$order->customer_name           # "John Doe"
$order->total_price             # 10000
$order->status                  # "paid"

# Check relationship
$order->payment
# Should return Payment model with status "success"
```

**Status:** [ ] Database verified

---

## 🔍 Common Issues & Quick Fixes

### Issue 1: "Table not found" error

**Solution:**

```powershell
php artisan migrate --fresh    # Run migrations again
php artisan cache:clear       # Clear cache
```

### Issue 2: "Storage path not found"

**Solution:**

```powershell
php artisan storage:link
# Atau manual: mklink /J public\storage storage\app\public
```

### Issue 3: "CSRF token mismatch"

**Solution:**

```powershell
php artisan cache:clear
# Refresh browser (Ctrl + F5 untuk hard refresh)
```

### Issue 4: "Payment stuck on processing"

**Solution:**

-   Buka DevTools (F12) → Console
-   Cek error messages
-   Pastikan `/payment/status` endpoint accessible

### Issue 5: "QR tidak bisa scan dari mobile"

**Solution:**

-   Gunakan `php artisan serve --host=0.0.0.0`
-   Gunakan IP address mesin dev, bukan localhost
-   Pastikan firewall membolehkan port 8000

---

## ✅ Final Checklist

Before calling it DONE:

```
SETUP
- [ ] Composer install
- [ ] .env file created
- [ ] APP_KEY generated
- [ ] Migrations run
- [ ] Storage link created

VERIFICATION
- [ ] All 3 tables exist in database
- [ ] Routes show in php artisan route:list
- [ ] Models load without errors
- [ ] Server starts without errors

TESTING
- [ ] Upload flow works end-to-end
- [ ] Preview page shows correct data
- [ ] Checkout form submits successfully
- [ ] Payment processing page appears
- [ ] Payment auto-completes after 5 sec
- [ ] Receipt displays correctly
- [ ] QR code generates valid URL
- [ ] Mobile can upload via QR
- [ ] Host detects mobile upload

DATABASE
- [ ] Orders table has data
- [ ] Payments table has data
- [ ] Relationships work (order.payment)
- [ ] Status fields updated correctly

DOCUMENTATION
- [ ] Read SETUP_GUIDE.md
- [ ] Read QUICK_REFERENCE.md
- [ ] Understand flow in ARCHITECTURE_DIAGRAMS.md
- [ ] Know payment details from PAYMENT_SYSTEM.md
```

---

## 🎉 You're Ready!

If all checkboxes above are checked ✅, your PrintNow Payment System is ready!

### What You Have:

✅ QR Code Upload System  
✅ Full Payment Processing  
✅ Order Management  
✅ Real-time Polling  
✅ Receipt Generation  
✅ Complete Documentation

### What's Next:

1. **Test dengan real users** (QA testing)
2. **Integrate payment gateway** (Midtrans/Stripe)
3. **Setup email notifications**
4. **Deploy ke production**

---

## 📞 Need Help?

### Documentation

-   `SETUP_GUIDE.md` - Complete guide
-   `QUICK_REFERENCE.md` - Quick API reference
-   `ARCHITECTURE_DIAGRAMS.md` - System diagrams
-   `PAYMENT_SYSTEM.md` - Payment details

### Test with Tinker

```bash
php artisan tinker
```

### Check Logs

```bash
tail -f storage/logs/laravel.log
```

### Test Endpoints

```bash
curl http://127.0.0.1:8000/api/payment/status?payment_id=1
```

---

## 📝 Notes

**Important:** Sebelum production:

-   [ ] Setup real Midtrans credentials
-   [ ] Enable HTTPS/SSL
-   [ ] Setup email service
-   [ ] Configure backups
-   [ ] Setup monitoring

---

## 🎯 Success Criteria

Application dianggap READY ketika:

1. ✅ Semua checklist di atas selesai
2. ✅ Tidak ada error di console
3. ✅ Database terisi dengan test data
4. ✅ Semua flows berfungsi normal
5. ✅ Documentation tersedia

---

**Version:** 1.0  
**Last Updated:** 30 Nov 2025  
**Status:** Ready for Testing ✅

**🎉 SELAMAT! Aplikasi PrintNow Payment System sudah siap digunakan!**
