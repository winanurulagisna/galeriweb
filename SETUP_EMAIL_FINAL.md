# 📧 Setup Email Gmail - FINAL STEP

## ✅ Yang Sudah Dilakukan:
- ✅ Sistem OTP sudah dibuat
- ✅ Halaman verifikasi sudah siap
- ✅ Tampilan OTP di halaman sudah dihapus
- ✅ Email notification sudah dikonfigurasi

## ⚠️ Yang Harus Anda Lakukan:

### **STEP 1: Dapatkan App Password dari Google**

1. **Buka:** https://myaccount.google.com/apppasswords
2. **Login dengan:** gisnawina8@gmail.com
3. **Jika muncul "This setting is not available":**
   - Aktifkan 2-Step Verification dulu: https://myaccount.google.com/signinoptions/two-step-verification
   - Setelah aktif, buka lagi link App Password
4. **Pilih:**
   - App: **Mail**
   - Device: **Other (Custom name)**
   - Nama: **Laravel SMKN4**
5. **Klik Generate**
6. **COPY password** (16 karakter, contoh: `abcd efgh ijkl mnop`)
7. **HAPUS SEMUA SPASI** → `abcdefghijklmnop`

---

### **STEP 2: Edit File `.env`**

1. **Buka file:** `c:\xampp\htdocs\updateweb-main\.env`
   - Klik file `.env` (BUKAN `.env.backup` atau `.env.example`)

2. **Cari baris MAIL_** dan ubah menjadi:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=gisnawina8@gmail.com
MAIL_PASSWORD=paste-app-password-disini
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=gisnawina8@gmail.com
MAIL_FROM_NAME="SMKN 4 Kota Bogor"
```

3. **Ganti `paste-app-password-disini`** dengan App Password Anda (tanpa spasi!)

4. **Save file** (Ctrl + S)

---

### **STEP 3: Clear Config Cache**

Buka Command Prompt/Terminal, jalankan:

```bash
php artisan config:clear
```

---

### **STEP 4: Test Email**

1. **Logout** dari akun sekarang
2. **Register user baru:** http://127.0.0.1:8000/register
3. **Isi form** dan submit
4. **Cek Gmail** di HP/Laptop
5. **Buka email** dari "SMKN 4 Kota Bogor"
6. **Copy kode OTP** dari email
7. **Paste di halaman** verifikasi
8. **Klik "Verifikasi Sekarang"**
9. **Done!** ✅

---

## 📧 Format Email yang Akan Diterima:

```
From: SMKN 4 Kota Bogor <gisnawina8@gmail.com>
Subject: Kode OTP Verifikasi Email - SMKN 4 Kota Bogor

Halo [Nama]!

Terima kasih telah mendaftar di website SMKN 4 Kota Bogor.

Gunakan kode OTP berikut untuk memverifikasi email Anda:

Kode OTP: 123456

Kode ini akan kedaluwarsa dalam 10 menit.

Masukkan kode OTP di halaman verifikasi untuk melanjutkan.

Setelah verifikasi, Anda dapat:
✓ Menulis komentar pada foto
✓ Mengunduh foto galeri
✓ Berbagi foto ke media sosial

Jika Anda tidak mendaftar, abaikan email ini.

Salam,
Tim SMKN 4 Kota Bogor
```

---

## 🔍 Troubleshooting

### Email tidak masuk?
- Cek folder **Spam/Junk**
- Tunggu **1-2 menit**
- Pastikan **App Password benar** (tanpa spasi)
- Jalankan: `php artisan config:clear`

### Error "Invalid credentials"?
- App Password salah
- Generate ulang App Password
- Pastikan tidak ada spasi
- Copy-paste langsung dari Google

### Email masuk tapi tidak ada OTP?
- Cek isi email
- Kode OTP ada di body email
- Format: **Kode OTP: 123456**

---

## 📋 Checklist

- [ ] Aktifkan 2-Step Verification di Google
- [ ] Buat App Password
- [ ] Copy App Password (hapus spasi)
- [ ] Edit file `.env` (BUKAN `.env.backup`)
- [ ] Update MAIL_PASSWORD dengan App Password
- [ ] Save file `.env`
- [ ] Jalankan `php artisan config:clear`
- [ ] Test register user baru
- [ ] Cek Gmail inbox
- [ ] Masukkan OTP dari email
- [ ] Verifikasi berhasil ✅

---

## 🎉 Setelah Setup Berhasil

✅ Email OTP akan terkirim ke Gmail user
✅ User cek email di HP/Laptop
✅ User masukkan kode OTP
✅ Email terverifikasi
✅ User bisa comment & download foto

---

**PENTING:** 
- Kode OTP **TIDAK LAGI** ditampilkan di halaman
- Kode OTP **HANYA** dikirim ke email
- User **HARUS** cek email untuk mendapatkan kode

---

**Good luck!** 🚀
