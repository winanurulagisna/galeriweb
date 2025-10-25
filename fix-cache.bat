@echo off
echo ========================================
echo FIX CACHE ERROR - Auto Script
echo ========================================
echo.

echo Step 1: Backup .env...
copy .env .env.backup
echo Backup created: .env.backup
echo.

echo Step 2: Update .env file...
powershell -Command "(Get-Content .env) -replace 'CACHE_STORE=database', 'CACHE_STORE=file' | Set-Content .env"
powershell -Command "(Get-Content .env) -replace 'SESSION_DRIVER=database', 'SESSION_DRIVER=file' | Set-Content .env"
echo .env updated!
echo.

echo Step 3: Clear config cache...
php artisan config:clear
echo Config cleared!
echo.

echo Step 4: Clear application cache...
php artisan cache:clear 2>nul
echo Cache cleared!
echo.

echo ========================================
echo DONE! Now restart your server:
echo php artisan serve
echo ========================================
pause
