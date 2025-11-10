<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Test Update Caption Foto ===\n\n";

// 1. Cek struktur tabel photos
echo "1. Struktur Tabel Photos:\n";
$columns = DB::select('SHOW COLUMNS FROM photos');
$hasCaption = false;
$hasJudul = false;
foreach ($columns as $col) {
    if ($col->Field === 'caption') {
        echo "   ✓ Kolom 'caption' ada ({$col->Type})\n";
        $hasCaption = true;
    }
    if ($col->Field === 'judul') {
        echo "   ✓ Kolom 'judul' ada ({$col->Type})\n";
        $hasJudul = true;
    }
}

if (!$hasCaption) {
    echo "   ✗ Kolom 'caption' TIDAK ADA\n";
}
if (!$hasJudul) {
    echo "   ℹ Kolom 'judul' tidak ada (ini normal, kolom yang benar adalah 'caption')\n";
}

// 2. Ambil sample foto
echo "\n2. Sample Foto dari Gallery:\n";
$photo = DB::table('photos')
    ->whereNotNull('gallery_id')
    ->first();

if ($photo) {
    echo "   Photo ID: {$photo->id}\n";
    echo "   Gallery ID: {$photo->gallery_id}\n";
    echo "   File: {$photo->file_path}\n";
    echo "   Caption saat ini: " . ($photo->caption ?? 'NULL') . "\n";
    
    // 3. Test update caption
    echo "\n3. Test Update Caption:\n";
    $newCaption = "Test Caption - " . date('Y-m-d H:i:s');
    
    try {
        DB::table('photos')
            ->where('id', $photo->id)
            ->update([
                'caption' => $newCaption,
                'updated_at' => now()
            ]);
        
        echo "   ✓ Update berhasil!\n";
        
        // Verify
        $updated = DB::table('photos')->where('id', $photo->id)->first();
        echo "   Caption baru: {$updated->caption}\n";
        
        if ($updated->caption === $newCaption) {
            echo "   ✓ Verifikasi: Caption berhasil diupdate!\n";
        } else {
            echo "   ✗ Verifikasi: Caption tidak sesuai!\n";
        }
        
        // Rollback
        DB::table('photos')
            ->where('id', $photo->id)
            ->update([
                'caption' => $photo->caption,
                'updated_at' => $photo->updated_at
            ]);
        echo "   ✓ Rollback: Caption dikembalikan ke nilai awal\n";
        
    } catch (\Exception $e) {
        echo "   ✗ Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "   ✗ Tidak ada foto di database\n";
}

echo "\n=== Selesai ===\n";
