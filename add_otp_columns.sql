-- Tambah kolom OTP ke tabel users
-- Jalankan di phpMyAdmin tab SQL

ALTER TABLE `users` 
ADD COLUMN `otp_code` VARCHAR(6) NULL AFTER `email_verified_at`,
ADD COLUMN `otp_expires_at` TIMESTAMP NULL AFTER `otp_code`;
