<?php
/**
 * Script untuk menambahkan kolom related_id ke tabel photos
 * Ini diperlukan agar setiap berita bisa punya foto sendiri
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== Menambahkan kolom related_id ke tabel photos ===\n\n";

// Cek apakah kolom sudah ada
$columns = DB::select('SHOW COLUMNS FROM photos');
$hasRelatedId = false;
foreach ($columns as $col) {
    if ($col->Field === 'related_id') {
        $hasRelatedId = true;
        break;
    }
}

if ($hasRelatedId) {
    echo "✓ Kolom related_id sudah ada\n";
} else {
    echo "Menambahkan kolom related_id...\n";
    DB::statement('ALTER TABLE photos ADD COLUMN related_id BIGINT UNSIGNED NULL AFTER related_type');
    DB::statement('ALTER TABLE photos ADD INDEX idx_related (related_type, related_id)');
    echo "✓ Kolom related_id berhasil ditambahkan\n";
}

echo "\n=== Selesai ===\n";
