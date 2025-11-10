# 📧 Setup Email Gmail untuk Laravel
## Web Galeri Sekolah SMKN 4 Bogor

---

## ❌ Error yang Sering Muncul

```
Failed to authenticate on SMTP server with username "gisnawina8@gmail.com"
Expected response code "235" but got code "535"
Username and Password not accepted
```

**Penyebab:** Gmail tidak menerima password biasa untuk SMTP sejak Mei 2022.

---

## ✅ Solusi: Gunakan App Password

### **Step 1: Enable 2-Step Verification**

1. Buka: https://myaccount.google.com/security
2. Scroll ke bawah, cari **"2-Step Verification"** atau **"Verifikasi 2 Langkah"**
3. Klik **"Turn On"** / **"Aktifkan"**
4. Ikuti instruksi:
   - Masukkan nomor HP
   - Verifikasi dengan kode SMS
   - Selesai

> **Note:** Tanpa 2-Step Verification, Anda tidak bisa membuat App Password!

---

### **Step 2: Generate App Password**

1. Setelah 2-Step Verification aktif, kembali ke: https://myaccount.google.com/security
2. Scroll ke bawah, cari **"App passwords"** atau **"Sandi aplikasi"**
   - Jika tidak muncul, pastikan 2-Step Verification sudah aktif
3. Klik **"App passwords"**
4. Pilih:
   - **Select app**: Mail
   - **Select device**: Other (Custom name)
   - Ketik nama: **"Laravel Web Galeri SMKN 4"**
5. Klik **"Generate"**
6. **COPY** password 16 digit yang muncul

**Contoh App Password:**
```
abcd efgh ijkl mnop
```

> **PENTING:** Password ini hanya muncul 1 kali! Simpan di tempat aman.

---

### **Step 3: Update File `.env`**

Buka file `.env` di root project Laravel Anda, lalu update bagian email:

```env
# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=gisnawina8@gmail.com
MAIL_PASSWORD=abcdefghijklmnop  # ← App Password 16 digit (TANPA SPASI!)
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=gisnawina8@gmail.com
MAIL_FROM_NAME="${APP_NAME}"
```

**Checklist:**
- ✅ `MAIL_HOST` = `smtp.gmail.com`
- ✅ `MAIL_PORT` = `587`
- ✅ `MAIL_ENCRYPTION` = `tls` (bukan `ssl`)
- ✅ `MAIL_PASSWORD` = App Password 16 digit **TANPA SPASI**
- ❌ **JANGAN** pakai password Gmail biasa!

---

### **Step 4: Clear Cache Laravel**

Setelah update `.env`, jalankan command ini:

```bash
php artisan config:clear
php artisan cache:clear
```

---

### **Step 5: Test Email**

Buat file test untuk cek apakah email sudah berfungsi:

**File:** `routes/web.php`
```php
Route::get('/test-email', function () {
    try {
        Mail::raw('Test email dari Laravel Web Galeri SMKN 4', function ($message) {
            $message->to('gisnawina8@gmail.com')
                    ->subject('Test Email');
        });
        
        return 'Email berhasil dikirim! Cek inbox Anda.';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
```

Akses: `http://127.0.0.1:8000/test-email`

---

## 🔐 Keamanan

### **1. Jangan Commit `.env` ke Git**

Pastikan `.env` ada di `.gitignore`:

```gitignore
.env
.env.backup
.env.production
```

### **2. Gunakan Environment Variables di Production**

Untuk production server, gunakan environment variables server, bukan file `.env`.

### **3. Rotate App Password Secara Berkala**

Jika App Password bocor:
1. Buka https://myaccount.google.com/apppasswords
2. Hapus App Password lama
3. Generate yang baru
4. Update `.env`

---

## 🐛 Troubleshooting

### **Error: "App passwords" tidak muncul**

**Solusi:**
- Pastikan 2-Step Verification sudah aktif
- Tunggu 5-10 menit setelah aktivasi
- Refresh halaman Google Account

---

### **Error: "Less secure app access"**

**Solusi:**
- Google sudah tidak support "Less secure apps" sejak Mei 2022
- **HARUS** pakai App Password, tidak ada cara lain

---

### **Error: Port 587 timeout**

**Solusi:**
- Cek firewall/antivirus yang mungkin block port 587
- Coba ganti port ke `465` dengan encryption `ssl`:
  ```env
  MAIL_PORT=465
  MAIL_ENCRYPTION=ssl
  ```

---

### **Error: "Connection could not be established"**

**Solusi:**
1. Cek koneksi internet
2. Pastikan XAMPP/server sudah running
3. Coba disable antivirus sementara
4. Pastikan tidak ada typo di `.env`

---

## 📋 Konfigurasi Lengkap `.env`

```env
# Application
APP_NAME="Web Galeri SMKN 4 Bogor"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=galerisekolahsmk4
DB_USERNAME=root
DB_PASSWORD=

# Email (Gmail SMTP)
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=gisnawina8@gmail.com
MAIL_PASSWORD=abcdefghijklmnop  # ← App Password 16 digit
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=gisnawina8@gmail.com
MAIL_FROM_NAME="${APP_NAME}"

# Session
SESSION_DRIVER=file
SESSION_LIFETIME=120

# Cache
CACHE_DRIVER=file
QUEUE_CONNECTION=sync
```

---

## 📧 Fitur Email di Aplikasi

Email digunakan untuk:

1. ✅ **Email Verification** (saat register)
2. ✅ **Password Reset** (lupa password)
3. ✅ **OTP Code** (verifikasi 2 faktor)
4. ✅ **Notifikasi Admin** (komentar baru, dll)

---

## 🎯 Alternative: Mailtrap (Development)

Untuk development/testing, bisa pakai Mailtrap (tidak kirim email sungguhan):

1. Daftar di: https://mailtrap.io (gratis)
2. Copy credentials dari Mailtrap
3. Update `.env`:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@smkn4bogor.sch.id
MAIL_FROM_NAME="${APP_NAME}"
```

**Keuntungan Mailtrap:**
- ✅ Tidak kirim email sungguhan (aman untuk testing)
- ✅ Bisa lihat email di dashboard Mailtrap
- ✅ Tidak perlu setup Gmail App Password

---

## 📞 Support

Jika masih error setelah mengikuti panduan ini:

1. Cek log Laravel: `storage/logs/laravel.log`
2. Cek error message lengkap
3. Pastikan semua step sudah diikuti dengan benar
4. Coba restart server: `php artisan serve`

---

**Dibuat untuk:** Web Galeri Sekolah SMKN 4 Bogor  
**Tanggal:** 10 November 2025  
**Framework:** Laravel 12  
**Email Provider:** Gmail SMTP
