<?php
/**
 * Script untuk assign foto berita lama ke berita yang sesuai
 * Karena tidak ada cara otomatis untuk tahu foto mana milik berita mana,
 * kita akan assign berdasarkan urutan created_at
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Models\Photo;

echo "=== Assign Foto Berita Lama ===\n\n";

// Ambil foto berita yang belum punya related_id
$orphanPhotos = Photo::where('related_type', 'berita')
    ->whereNull('related_id')
    ->orderBy('created_at', 'asc')
    ->get();

if ($orphanPhotos->count() === 0) {
    echo "✓ Tidak ada foto berita yang perlu di-assign\n";
    exit(0);
}

echo "Ditemukan {$orphanPhotos->count()} foto berita tanpa related_id\n\n";

// Ambil berita yang ada, urutkan berdasarkan created_at
$posts = Post::orderBy('created_at', 'asc')->get();

if ($posts->count() === 0) {
    echo "✗ Tidak ada berita di database!\n";
    exit(1);
}

echo "Ditemukan {$posts->count()} berita\n\n";

// Strategy: Assign foto ke berita berdasarkan urutan
// Jika ada 2 foto dan 2 berita, foto pertama ke berita pertama, dst
echo "Strategi: Assign foto ke berita berdasarkan urutan created_at\n\n";

$postIndex = 0;
$photosPerPost = ceil($orphanPhotos->count() / $posts->count());

foreach ($orphanPhotos as $index => $photo) {
    // Tentukan berita mana yang akan menerima foto ini
    $postIndex = floor($index / $photosPerPost);
    if ($postIndex >= $posts->count()) {
        $postIndex = $posts->count() - 1;
    }
    
    $post = $posts[$postIndex];
    
    echo "Assign Photo ID {$photo->id} -> Berita ID {$post->id}\n";
    echo "  Foto: {$photo->file_path}\n";
    echo "  Berita: " . substr($post->judul, 0, 50) . "...\n";
    
    // Update related_id
    $photo->related_id = $post->id;
    $photo->save();
    
    echo "  ✓ Berhasil\n\n";
}

echo "=== Verifikasi Hasil ===\n\n";

// Verifikasi
foreach ($posts as $post) {
    $photoCount = $post->photos()->count();
    echo "Berita ID {$post->id}: {$photoCount} foto\n";
    if ($photoCount > 0) {
        foreach ($post->photos as $photo) {
            echo "  - {$photo->file_path}\n";
        }
    }
}

echo "\n✓ Selesai! Semua foto berita lama sudah di-assign\n";
