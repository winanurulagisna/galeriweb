<?php
/**
 * Quick Email Test Script
 * 
 * Usage: php test-email.php
 * 
 * This script tests if email configuration is working correctly.
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\Mail;

echo "🧪 Testing Email Configuration...\n\n";

// Test email
$testEmail = 'test@example.com';

echo "Sending test email to: {$testEmail}\n";

try {
    Mail::raw('This is a test email from SMKN 4 Kota Bogor website.', function($message) use ($testEmail) {
        $message->to($testEmail)
                ->subject('Test Email - SMKN 4 Kota Bogor');
    });
    
    echo "✅ Email sent successfully!\n\n";
    
    // Check mail driver
    $driver = config('mail.default');
    echo "Mail Driver: {$driver}\n";
    
    if ($driver === 'log') {
        echo "📝 Email saved to: storage/logs/laravel.log\n";
        echo "Run: tail -f storage/logs/laravel.log\n";
    } elseif ($driver === 'smtp') {
        echo "📧 Email sent via SMTP\n";
        echo "Host: " . config('mail.mailers.smtp.host') . "\n";
        echo "Port: " . config('mail.mailers.smtp.port') . "\n";
    }
    
    echo "\n✨ Email configuration is working!\n";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n\n";
    echo "Troubleshooting:\n";
    echo "1. Check .env file for MAIL_* settings\n";
    echo "2. Run: php artisan config:clear\n";
    echo "3. Check storage/logs/laravel.log for details\n";
    exit(1);
}
