<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Struktur Tabel Messages ===\n\n";

// Cek tabel messages_new
$columns = DB::select('SHOW COLUMNS FROM messages_new');
echo "Kolom di messages_new:\n";
foreach ($columns as $col) {
    echo "  - {$col->Field} ({$col->Type})\n";
}

// Sample data
echo "\n=== Sample Data ===\n";
$messages = DB::table('messages_new')->limit(3)->get();
foreach ($messages as $msg) {
    echo "\nMessage ID: {$msg->id}\n";
    echo "  name: {$msg->name}\n";
    echo "  email: {$msg->email}\n";
    if (isset($msg->rating)) {
        echo "  rating: {$msg->rating}\n";
    } else {
        echo "  rating: KOLOM TIDAK ADA\n";
    }
}
