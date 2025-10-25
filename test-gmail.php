<?php
/**
 * Test Gmail SMTP
 * Usage: php test-gmail.php
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "🧪 Testing Gmail SMTP...\n\n";

$testEmail = 'gisnawina8@gmail.com';
$otp = '123456';

echo "Sending OTP to: {$testEmail}\n";
echo "OTP Code: {$otp}\n\n";

try {
    Mail::raw("Kode OTP Anda: {$otp}\n\nKode ini valid selama 10 menit.", function($message) use ($testEmail) {
        $message->to($testEmail)
                ->subject('Kode OTP Verifikasi - SMKN 4 Kota Bogor');
    });
    
    echo "✅ Email sent successfully!\n";
    echo "📱 Check your phone/email inbox!\n\n";
    
    $driver = config('mail.default');
    echo "Mail Driver: {$driver}\n";
    
    if ($driver === 'smtp') {
        echo "SMTP Host: " . config('mail.mailers.smtp.host') . "\n";
        echo "SMTP Port: " . config('mail.mailers.smtp.port') . "\n";
        echo "SMTP User: " . config('mail.mailers.smtp.username') . "\n";
    }
    
    echo "\n✨ Gmail SMTP is working!\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
    echo "Troubleshooting:\n";
    echo "1. Check .env MAIL_PASSWORD (App Password from Google)\n";
    echo "2. Make sure 2-Step Verification is enabled\n";
    echo "3. Remove all spaces from App Password\n";
    echo "4. Run: php artisan config:clear\n";
    exit(1);
}
