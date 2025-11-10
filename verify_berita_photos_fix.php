<?php
/**
 * Script untuk memverifikasi perbaikan relasi foto-berita
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Models\Photo;

echo "=== Verifikasi Perbaikan Relasi Foto-Berita ===\n\n";

// 1. Cek struktur tabel
echo "1. Struktur Tabel Photos:\n";
$columns = DB::select('SHOW COLUMNS FROM photos');
$hasRelatedId = false;
foreach ($columns as $col) {
    if ($col->Field === 'related_id') {
        echo "   ✓ Kolom related_id: {$col->Type}\n";
        $hasRelatedId = true;
        break;
    }
}

if (!$hasRelatedId) {
    echo "   ✗ Kolom related_id TIDAK ADA!\n";
    exit(1);
}

// 2. Cek berita yang ada
echo "\n2. Berita yang Ada:\n";
$posts = Post::with('photos')->limit(5)->get();
foreach ($posts as $post) {
    echo "   Berita ID {$post->id}: {$post->judul}\n";
    echo "     - Jumlah foto: " . $post->photos->count() . "\n";
    if ($post->photos->count() > 0) {
        foreach ($post->photos as $photo) {
            echo "       * Photo ID {$photo->id}: {$photo->file_path}\n";
            echo "         related_type: {$photo->related_type}, related_id: {$photo->related_id}\n";
        }
    }
}

// 3. Cek foto berita yang belum punya related_id
echo "\n3. Foto Berita Tanpa related_id:\n";
$orphanPhotos = Photo::where('related_type', 'berita')
    ->whereNull('related_id')
    ->get();

if ($orphanPhotos->count() > 0) {
    echo "   ⚠ Ditemukan {$orphanPhotos->count()} foto berita tanpa related_id\n";
    echo "   Foto-foto ini perlu di-assign ke berita yang sesuai secara manual\n";
    foreach ($orphanPhotos->take(5) as $photo) {
        echo "     - Photo ID {$photo->id}: {$photo->file_path}\n";
    }
} else {
    echo "   ✓ Semua foto berita sudah punya related_id\n";
}

// 4. Test relasi
echo "\n4. Test Relasi Post->photos():\n";
$firstPost = Post::first();
if ($firstPost) {
    echo "   Testing dengan berita: {$firstPost->judul}\n";
    $photos = $firstPost->photos;
    echo "   Jumlah foto: " . $photos->count() . "\n";
    if ($photos->count() > 0) {
        echo "   ✓ Relasi berfungsi dengan baik!\n";
    } else {
        echo "   ℹ Berita ini belum punya foto\n";
    }
}

// 5. Statistik
echo "\n5. Statistik:\n";
$totalPosts = Post::count();
$totalBeritaPhotos = Photo::where('related_type', 'berita')->count();
$photosWithRelatedId = Photo::where('related_type', 'berita')->whereNotNull('related_id')->count();
$postsWithPhotos = Post::has('photos')->count();

echo "   Total berita: {$totalPosts}\n";
echo "   Total foto berita: {$totalBeritaPhotos}\n";
echo "   Foto dengan related_id: {$photosWithRelatedId}\n";
echo "   Berita yang punya foto: {$postsWithPhotos}\n";

echo "\n=== Rekomendasi ===\n";
if ($orphanPhotos->count() > 0) {
    echo "⚠ Ada {$orphanPhotos->count()} foto berita lama tanpa related_id.\n";
    echo "  Foto-foto ini tidak akan muncul di halaman publik.\n";
    echo "  Solusi: Upload ulang foto di admin untuk setiap berita.\n";
} else {
    echo "✓ Semua foto berita sudah ter-assign dengan benar!\n";
}

echo "\n=== Selesai ===\n";
