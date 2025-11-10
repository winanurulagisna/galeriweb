<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Post;
use App\Models\Gallery;

echo "=== Test URL Hasil Pencarian ===\n\n";

$query = 'paskibra';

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
    ->orderBy('created_at', 'desc')
    ->limit(10)
    ->get();

// Search ekstrakurikuler
$ekstrakurikuler = Gallery::with(['photos'])
    ->where('status', 0)
    ->where('category', 'ekstrakurikuler')
    ->where(function($q) use ($query) {
        $q->where('title', 'like', "%{$query}%")
          ->orWhere('caption', 'like', "%{$query}%");
    })
    ->orderBy('title')
    ->limit(10)
    ->get();

// Search galleries
$galleries = Gallery::with(['photos'])
    ->where('status', 0)
    ->where('category', '!=', 'ekstrakurikuler')
    ->where(function($q) use ($query) {
        $q->where('title', 'like', "%{$query}%")
          ->orWhere('caption', 'like', "%{$query}%")
          ->orWhereHas('photos', function($photoQuery) use ($query) {
              $photoQuery->where('caption', 'like', "%{$query}%");
          });
    })
    ->orderBy('created_at', 'desc')
    ->limit(10)
    ->get();

echo "HASIL PENCARIAN '{$query}':\n\n";

echo "1. BERITA:\n";
foreach ($posts as $post) {
    $url = route('berita.show', ['post' => $post->id]);
    echo "   - {$post->judul}\n";
    echo "     URL: {$url}\n";
    echo "     ID: {$post->id}\n\n";
}

echo "2. EKSTRAKURIKULER:\n";
foreach ($ekstrakurikuler as $ekskul) {
    $url = route('ekstrakurikuler.show', ['ekstrakurikuler' => $ekskul->id]);
    echo "   - {$ekskul->title}\n";
    echo "     URL: {$url}\n";
    echo "     ID: {$ekskul->id}\n\n";
}

echo "3. GALERI:\n";
foreach ($galleries as $gallery) {
    $url = route('gallery.show', ['gallery' => $gallery->id]);
    echo "   - {$gallery->title}\n";
    echo "     URL: {$url}\n";
    echo "     ID: {$gallery->id}\n\n";
}

echo "=== Selesai ===\n";
