<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Update gallery status from 'draft' to 'published' for gallery ID 3
DB::statement("UPDATE galleries SET status = 'published' WHERE id = 3");

echo "Gallery status updated successfully!\n";

// Verify
$gallery = DB::table('galleries')->where('id', 3)->first();
echo "Gallery ID: {$gallery->id}\n";
echo "Title: {$gallery->title}\n";
echo "Status: {$gallery->status}\n";
