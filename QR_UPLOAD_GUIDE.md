# QR Code Upload System - Panduan Lengkap

## Alur Kerja Sistem

```
Host (PC/Laptop)                    Mobile Device
     |                                   |
     |---> GET /qr                       |
     |     Generate QR Session           |
     |     Display QR Code               |
     |                                   |
     |                           <--- Scan QR
     |                           GET /qr/scan?token=XXX
     |                                   |
     |                           Display Upload Form
     |                                   |
     |                           <--- POST /qr/upload
     |                           Upload Files
     |                                   |
     |                           Show Success
     |                                   |
     |     GET /qr/status (polling)
     |     Check if files received
     |     Display file list
```

## Setup & Jalankan

### 1. Persiapan Database

```powershell
cd e:\printnow
php artisan migrate
```

### 2. Jalankan Laravel Dev Server

```powershell
cd e:\printnow
php artisan serve --host=0.0.0.0 --port=8000
```

**Catatan:** Gunakan `--host=0.0.0.0` agar ponsel bisa akses dari jaringan yang sama. Dapatkan IP mesin dev dengan:

```powershell
ipconfig
```

### 3. Akses QR di Host Browser

Buka di browser PC/Laptop:

```
http://127.0.0.1:8000/qr
```

Atau gunakan IP mesin jika dari jaringan lain:

```
http://<IP-MESIN>:8000/qr
```

### 4. Scan QR dari Mobile

-   Gunakan camera atau QR scanner app di ponsel
-   QR akan mengarahkan ke: `http://<IP>:8000/qr/scan?token=XXX`
-   Halaman upload akan muncul

### 5. Upload File dari Mobile

-   Pilih file PDF, DOC, atau DOCX
-   Klik "Kirim"
-   File akan dikirim ke mesin host dan disimpan di `storage/app/public/temp_uploads`
-   Halaman sukses akan ditampilkan

### 6. Monitor di Host

-   Host page akan secara otomatis polling `/qr/status`
-   Ketika file diterima, host akan menampilkan status "File diterima" dan daftar file

## File-File Baru

| File                                                                 | Deskripsi                               |
| -------------------------------------------------------------------- | --------------------------------------- |
| `app/Http/Controllers/QrController.php`                              | Controller untuk QR logic               |
| `resources/views/qr.blade.php`                                       | Tampilan QR untuk host (dengan polling) |
| `resources/views/mobile_upload.blade.php`                            | Form upload untuk mobile                |
| `resources/views/mobile_upload_success.blade.php`                    | Halaman sukses mobile                   |
| `database/migrations/2025_11_30_103144_create_qr_sessions_table.php` | Migrasi DB untuk QR sessions            |

## Database Schema (qr_sessions)

```sql
CREATE TABLE qr_sessions (
  id BIGINT PRIMARY KEY,
  token VARCHAR(64) UNIQUE,
  machine_id VARCHAR(255) NULLABLE,
  is_used BOOLEAN DEFAULT false,
  expires_at TIMESTAMP NULLABLE,
  metadata JSON NULLABLE,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

## Fitur Keamanan

✅ **Single-Use Token:** Setiap session QR hanya bisa dipakai sekali (`is_used` flag)  
✅ **Expiration:** Token berlaku 10 menit (configurable di `QrSession::generate()`)  
✅ **Validation:** Server memeriksa token di setiap request (`mobileForm`, `mobileStore`, `status`)  
✅ **File Validation:** Server validasi MIME type file sebelum menerima upload

## Testing Checklist

-   [ ] Jalankan `php artisan migrate`
-   [ ] Jalankan `php artisan serve`
-   [ ] Buka `http://127.0.0.1:8000/qr` di browser PC
-   [ ] Scan QR dengan ponsel (atau pakai online QR decoder untuk testing)
-   [ ] Upload file dari mobile
-   [ ] Verifikasi file tersimpan di `storage/app/public/temp_uploads`
-   [ ] Verifikasi host page menampilkan status "File diterima"
-   [ ] Cek database `qr_sessions` untuk record baru

## Troubleshooting

### "QR session tidak valid atau kadaluarsa"

-   Token sudah expired (lebih dari 10 menit)
-   Token sudah dipakai sebelumnya (is_used = true)
-   **Solusi:** Buat QR baru (refresh halaman `/qr`)

### Ponsel tidak bisa akses server

-   Pastikan host firewall tidak memblokir port 8000
-   Pastikan ponsel terhubung ke jaringan yang sama dengan PC
-   Gunakan `php artisan serve --host=0.0.0.0 --port=8000` dan IP lokal mesin

### File tidak tersimpan

-   Pastikan folder `storage/app/public/temp_uploads` bisa ditulis
-   Jalankan `php artisan storage:link` jika belum (untuk symlink)
-   Cek permission folder di Windows

### Polling tidak bekerja

-   Buka DevTools browser (F12) → Console untuk lihat error JS
-   Pastikan route `/qr/status` accessible
-   Cek response JSON di Network tab

## Opsi Pengembangan Lanjutan

1. **WebSocket/Real-time Notifications**

    - Ganti polling dengan Laravel Websockets atau Pusher
    - Host dapat menerima notifikasi push langsung

2. **Multi-File Preview**

    - Tampilkan thumbnail/preview file sebelum upload
    - Progress bar per file

3. **Session History**

    - Simpan record upload di tabel terpisah
    - Audit trail siapa yang upload kapan

4. **Mobile App**
    - Buat dedicated mobile app (Flutter/React Native)
    - Direct API integration tanpa web form

---

**Dibuat:** 30 Nov 2025  
**Version:** 1.0
