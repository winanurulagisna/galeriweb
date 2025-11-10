<?php
/**
 * Script untuk memperbaiki foreign key constraint issue di photo_downloads
 * 
 * Masalah: SQLSTATE[23000] - photo_id di photo_downloads tidak ada di tabel photos
 * Solusi: Hapus record orphan dan verifikasi integritas data
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Photo;
use App\Models\PhotoDownload;

echo "=== Memperbaiki Foreign Key Constraint di photo_downloads ===\n\n";

// 1. Cek apakah ada record orphan di photo_downloads
echo "1. Mencari record orphan di photo_downloads...\n";
$orphanDownloads = DB::table('photo_downloads')
    ->leftJoin('photos', 'photo_downloads.photo_id', '=', 'photos.id')
    ->whereNull('photos.id')
    ->select('photo_downloads.*')
    ->get();

if ($orphanDownloads->count() > 0) {
    echo "   Ditemukan {$orphanDownloads->count()} record orphan:\n";
    foreach ($orphanDownloads as $download) {
        echo "   - ID: {$download->id}, photo_id: {$download->photo_id}, user_id: {$download->user_id}\n";
    }
    
    echo "\n   Menghapus record orphan...\n";
    $deleted = DB::table('photo_downloads')
        ->leftJoin('photos', 'photo_downloads.photo_id', '=', 'photos.id')
        ->whereNull('photos.id')
        ->delete();
    echo "   ✓ Berhasil menghapus {$deleted} record orphan\n\n";
} else {
    echo "   ✓ Tidak ada record orphan\n\n";
}

// 2. Verifikasi integritas data
echo "2. Memverifikasi integritas data...\n";
$totalDownloads = DB::table('photo_downloads')->count();
$validDownloads = DB::table('photo_downloads')
    ->join('photos', 'photo_downloads.photo_id', '=', 'photos.id')
    ->count();

echo "   Total downloads: {$totalDownloads}\n";
echo "   Valid downloads: {$validDownloads}\n";

if ($totalDownloads === $validDownloads) {
    echo "   ✓ Semua record valid!\n\n";
} else {
    echo "   ✗ Masih ada " . ($totalDownloads - $validDownloads) . " record tidak valid\n\n";
}

// 3. Cek apakah photo_id = 2 ada di tabel photos
echo "3. Memeriksa photo_id yang bermasalah...\n";
$photoId2 = Photo::find(2);
if ($photoId2) {
    echo "   ✓ Photo ID 2 ditemukan: {$photoId2->file_path}\n";
} else {
    echo "   ✗ Photo ID 2 TIDAK ditemukan di tabel photos\n";
    echo "   Ini adalah penyebab error foreign key constraint!\n";
    
    // Cek apakah ada foto lain yang bisa digunakan
    $firstPhoto = Photo::first();
    if ($firstPhoto) {
        echo "   Foto pertama yang tersedia: ID {$firstPhoto->id} - {$firstPhoto->file_path}\n";
    }
}
echo "\n";

// 4. Statistik
echo "4. Statistik:\n";
$totalPhotos = Photo::count();
$totalDownloadsCount = PhotoDownload::count();
$uniquePhotosDownloaded = PhotoDownload::distinct('photo_id')->count('photo_id');

echo "   Total foto di database: {$totalPhotos}\n";
echo "   Total download records: {$totalDownloadsCount}\n";
echo "   Foto yang pernah didownload: {$uniquePhotosDownloaded}\n\n";

// 5. Rekomendasi
echo "5. Rekomendasi:\n";
echo "   ✓ Bug di PublicController::downloadBerita() sudah diperbaiki\n";
echo "   ✓ Sekarang menggunakan \$image->id (dari tabel photos) bukan \$post->id\n";
echo "   ✓ Ditambahkan try-catch untuk error handling\n";
echo "   ✓ Download berita hanya dicatat jika foto benar-benar ada\n\n";

echo "=== Selesai ===\n";
