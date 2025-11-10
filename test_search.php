<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Models\Gallery;

echo "=== Test Fitur Pencarian ===\n\n";

// 1. Cek data yang tersedia
echo "1. Data yang Tersedia untuk Pencarian:\n";

$postsCount = Post::where('status', 'published')
    ->whereHas('category', function($q) {
        $q->where('judul', 'like', '%berita%')
          ->orWhere('judul', 'like', '%news%')
          ->orWhere('judul', 'like', '%terkini%');
    })
    ->count();
echo "   Berita: {$postsCount} posts\n";

$ekskulCount = Gallery::where('status', 0)
    ->where('category', 'ekstrakurikuler')
    ->count();
echo "   Ekstrakurikuler: {$ekskulCount} items\n";

$galleriesCount = Gallery::where('status', 0)
    ->where('category', '!=', 'ekstrakurikuler')
    ->count();
echo "   Galeri: {$galleriesCount} albums\n";

// 2. Test search query
echo "\n2. Test Pencarian dengan Kata Kunci:\n";

$testQueries = ['paskibra', 'basket', 'upacara', 'sekolah'];

foreach ($testQueries as $query) {
    echo "\n   Query: \"{$query}\"\n";
    
    // Search posts
    $posts = Post::with(['category', 'photos'])
        ->where('status', 'published')
        ->whereHas('category', function($q) {
            $q->where('judul', 'like', '%berita%')
              ->orWhere('judul', 'like', '%news%')
              ->orWhere('judul', 'like', '%terkini%');
        })
        ->where(function($q) use ($query) {
            $q->where('judul', 'like', "%{$query}%")
              ->orWhere('isi', 'like', "%{$query}%");
        })
        ->count();
    
    // Search ekstrakurikuler
    $ekskul = Gallery::where('status', 0)
        ->where('category', 'ekstrakurikuler')
        ->where(function($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('caption', 'like', "%{$query}%");
        })
        ->count();
    
    // Search galleries
    $galleries = Gallery::where('status', 0)
        ->where('category', '!=', 'ekstrakurikuler')
        ->where(function($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('caption', 'like', "%{$query}%")
              ->orWhereHas('photos', function($photoQuery) use ($query) {
                  $photoQuery->where('caption', 'like', "%{$query}%");
              });
        })
        ->count();
    
    $total = $posts + $ekskul + $galleries;
    
    echo "   - Berita: {$posts}\n";
    echo "   - Ekstrakurikuler: {$ekskul}\n";
    echo "   - Galeri: {$galleries}\n";
    echo "   - Total: {$total} hasil\n";
}

// 3. Sample hasil pencarian
echo "\n3. Sample Hasil Pencarian 'paskibra':\n";
$query = 'paskibra';

$posts = Post::with(['category', 'photos'])
    ->where('status', 'published')
    ->whereHas('category', function($q) {
        $q->where('judul', 'like', '%berita%')
          ->orWhere('judul', 'like', '%news%')
          ->orWhere('judul', 'like', '%terkini%');
    })
    ->where(function($q) use ($query) {
        $q->where('judul', 'like', "%{$query}%")
          ->orWhere('isi', 'like', "%{$query}%");
    })
    ->limit(3)
    ->get();

foreach ($posts as $post) {
    echo "   - [BERITA] {$post->judul}\n";
}

$galleries = Gallery::with(['photos'])
    ->where('status', 0)
    ->where(function($q) use ($query) {
        $q->where('title', 'like', "%{$query}%")
          ->orWhere('caption', 'like', "%{$query}%");
    })
    ->limit(3)
    ->get();

foreach ($galleries as $gallery) {
    echo "   - [GALERI] {$gallery->title}\n";
}

echo "\n=== Selesai ===\n";
