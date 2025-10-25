@echo off
echo ========================================
echo SETUP GMAIL SMTP - SMKN 4 BOGOR
echo ========================================
echo.

set /p APP_PASSWORD="Masukkan App Password dari Google (16 karakter tanpa spasi): "

echo.
echo Updating .env file...

powershell -Command "(Get-Content .env) -replace 'MAIL_MAILER=.*', 'MAIL_MAILER=smtp' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'MAIL_HOST=.*', 'MAIL_HOST=smtp.gmail.com' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'MAIL_PORT=.*', 'MAIL_PORT=587' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'MAIL_USERNAME=.*', 'MAIL_USERNAME=gisnawina8@gmail.com' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'MAIL_PASSWORD=.*', 'MAIL_PASSWORD=%APP_PASSWORD%' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'MAIL_ENCRYPTION=.*', 'MAIL_ENCRYPTION=tls' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'MAIL_FROM_ADDRESS=.*', 'MAIL_FROM_ADDRESS=gisnawina8@gmail.com' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'MAIL_FROM_NAME=.*', 'MAIL_FROM_NAME=\"SMKN 4 Kota Bogor\"' | Set-Content .env"

echo.
echo Clearing config cache...
php artisan config:clear

echo.
echo ========================================
echo SETUP SELESAI!
echo ========================================
echo.
echo Sekarang test dengan:
echo 1. Logout dari akun sekarang
echo 2. Register user baru
echo 3. Cek Gmail inbox
echo.
echo Email OTP akan terkirim ke: gisnawina8@gmail.com
echo ========================================
pause
