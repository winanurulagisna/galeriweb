<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Struktur Tabel Photos ===\n\n";

$columns = DB::select('SHOW COLUMNS FROM photos');
echo "Kolom yang ada:\n";
foreach ($columns as $col) {
    echo "  - {$col->Field} ({$col->Type})\n";
}

echo "\n=== Sample Data Foto Berita ===\n";
$beritaPhotos = DB::table('photos')
    ->where('related_type', 'berita')
    ->limit(5)
    ->get();

foreach ($beritaPhotos as $photo) {
    echo "\nPhoto ID: {$photo->id}\n";
    echo "  gallery_id: {$photo->gallery_id}\n";
    echo "  file_path: {$photo->file_path}\n";
    echo "  related_type: " . ($photo->related_type ?? 'NULL') . "\n";
    if (isset($photo->related_id)) {
        echo "  related_id: {$photo->related_id}\n";
    } else {
        echo "  related_id: KOLOM TIDAK ADA\n";
    }
}
