# 📧 Email Verification Setup Guide

## Cara Kerja Email Verification

### Flow Lengkap:
1. User register → Email belum terverifikasi
2. Laravel kirim email dengan **signed URL** (link verifikasi)
3. User klik link di email
4. Laravel verifikasi signature → Update `email_verified_at`
5. User bisa komentar & download foto

---

## 🔧 Konfigurasi Email

### Option 1: Gmail SMTP (RECOMMENDED untuk Development)

1. **Edit file `.env`:**
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="SMKN 4 Kota Bogor"
```

2. **Cara Mendapatkan App Password Gmail:**
   - Buka: https://myaccount.google.com/security
   - Aktifkan **2-Step Verification**
   - Buka: https://myaccount.google.com/apppasswords
   - Pilih "Mail" dan "Other (Custom name)"
   - Masukkan nama: "Laravel SMKN4"
   - Copy password yang muncul (16 karakter)
   - Paste ke `MAIL_PASSWORD` di `.env`

---

### Option 2: Mailtrap (untuk Testing)

1. **Daftar di Mailtrap:**
   - Buka: https://mailtrap.io
   - Daftar gratis
   - Buat inbox baru

2. **Edit file `.env`:**
```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@smkn4bogor.sch.id
MAIL_FROM_NAME="SMKN 4 Kota Bogor"
```

**Keuntungan Mailtrap:**
- Email tidak benar-benar terkirim
- Bisa test tanpa spam user
- Lihat preview email di dashboard

---

### Option 3: Log Driver (Development Only)

Untuk development tanpa setup SMTP:

```env
MAIL_MAILER=log
MAIL_FROM_ADDRESS=noreply@smkn4bogor.sch.id
MAIL_FROM_NAME="SMKN 4 Kota Bogor"
```

Email akan disimpan di: `storage/logs/laravel.log`

---

## 🎨 Customize Email Template

### 1. Publish Email Templates

```bash
php artisan vendor:publish --tag=laravel-mail
```

### 2. Edit Template Verifikasi

File: `resources/views/vendor/mail/html/message.blade.php`

Tambahkan branding SMKN 4:
- Logo sekolah
- Warna tema (#023859, #26658C, #54ACBF)
- Footer dengan alamat sekolah

---

## 🧪 Testing Email Verification

### 1. Clear Cache
```bash
php artisan config:clear
php artisan cache:clear
```

### 2. Test Register
1. Buka: `http://localhost:8000/register`
2. Isi form registrasi
3. Cek email (Gmail/Mailtrap/Log)

### 3. Verify Email
- Klik link di email
- Atau copy link dan paste di browser
- Seharusnya redirect ke home dengan pesan "Email verified"

---

## 🔐 Security Features

### Signed URL
- URL verification menggunakan HMAC signature
- Tidak bisa diubah/dipalsukan
- Auto expire (default 60 menit)

### One-Time Use
- Setelah verified, link tidak bisa dipakai lagi
- Database check: `email_verified_at IS NOT NULL`

### Rate Limiting
- Resend email: max 6x per menit
- Prevent spam

---

## 🚨 Troubleshooting

### Email tidak terkirim?

**1. Check .env configuration**
```bash
php artisan config:clear
```

**2. Check SMTP credentials**
- Username & password benar?
- Port & encryption sesuai?

**3. Check firewall**
- Port 587/465 tidak diblok?

**4. Check logs**
```bash
tail -f storage/logs/laravel.log
```

### Link verification expired?

**Ubah expiry time:**

File: `config/auth.php`
```php
'verification' => [
    'expire' => 120, // 120 menit (2 jam)
],
```

### Email masuk spam?

**Solusi:**
1. Gunakan domain email yang sama dengan website
2. Setup SPF & DKIM records
3. Gunakan email service profesional (SendGrid, Mailgun)

---

## 📊 Production Setup

### Recommended Email Services:

1. **SendGrid** (Free 100 emails/day)
   - https://sendgrid.com
   - Reliable & fast
   - Good deliverability

2. **Mailgun** (Free 5000 emails/month)
   - https://mailgun.com
   - Easy setup
   - Good for transactional emails

3. **Amazon SES** (Cheap, $0.10/1000 emails)
   - https://aws.amazon.com/ses
   - Very cheap
   - Need AWS account

### SendGrid Setup Example:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.sendgrid.net
MAIL_PORT=587
MAIL_USERNAME=apikey
MAIL_PASSWORD=your-sendgrid-api-key
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@smkn4bogor.sch.id
MAIL_FROM_NAME="SMKN 4 Kota Bogor"
```

---

## 📝 Email Template Preview

Email yang dikirim akan berisi:

```
Subject: Verifikasi Email Anda - SMKN 4 Kota Bogor

Halo [Nama User],

Terima kasih telah mendaftar di website SMKN 4 Kota Bogor!

Silakan klik tombol di bawah untuk memverifikasi alamat email Anda:

[Verifikasi Email Saya] ← Button

Link ini akan kedaluwarsa dalam 60 menit.

Jika Anda tidak mendaftar, abaikan email ini.

---
SMKN 4 Kota Bogor
Jl. Raya Tajur, Kp. Buntar RT.02/RW.08, Muarasari, Kec. Bogor Sel., Kota Bogor
```

---

## ✅ Checklist Setup

- [ ] Update `.env` dengan SMTP credentials
- [ ] Test kirim email dengan `php artisan tinker`
  ```php
  Mail::raw('Test email', function($msg) {
      $msg->to('test@example.com')->subject('Test');
  });
  ```
- [ ] Clear config cache: `php artisan config:clear`
- [ ] Test register user baru
- [ ] Cek email masuk
- [ ] Test klik link verifikasi
- [ ] Verify user bisa komentar & download

---

## 🎯 Next Steps

Setelah email verification berjalan:

1. **Customize email template** dengan branding sekolah
2. **Setup production email service** (SendGrid/Mailgun)
3. **Monitor email deliverability**
4. **Add email notifications** untuk:
   - Password reset
   - New comment on photo
   - Download notification
   - Welcome email

---

## 📞 Support

Jika ada masalah:
1. Check `storage/logs/laravel.log`
2. Test dengan Mailtrap dulu
3. Verify SMTP credentials
4. Check firewall/antivirus

**Happy Coding! 🚀**
