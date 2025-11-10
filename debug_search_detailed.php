<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\Post;
use App\Models\Gallery;

echo "=== Debug Pencarian - Cek Data Duplikat ===\n\n";

$query = 'paskibra';

echo "Query: \"{$query}\"\n\n";

// 1. Cek Posts
echo "1. BERITA:\n";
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

echo "   Total: " . $posts->count() . " berita\n";
foreach ($posts as $post) {
    echo "   - ID: {$post->id} | {$post->judul} | {$post->created_at}\n";
}

// 2. Cek Ekstrakurikuler
echo "\n2. EKSTRAKURIKULER:\n";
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

echo "   Total: " . $ekstrakurikuler->count() . " ekstrakurikuler\n";
foreach ($ekstrakurikuler as $ekskul) {
    echo "   - ID: {$ekskul->id} | {$ekskul->title} | Category: {$ekskul->category} | {$ekskul->created_at}\n";
}

// 3. Cek Galleries
echo "\n3. GALERI:\n";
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

echo "   Total: " . $galleries->count() . " galeri\n";
foreach ($galleries as $gallery) {
    echo "   - ID: {$gallery->id} | {$gallery->title} | Category: {$gallery->category} | {$gallery->created_at}\n";
}

// 4. Simulasi hasil gabungan
echo "\n4. HASIL GABUNGAN (seperti di controller):\n";
$results = collect();

foreach ($posts as $post) {
    $results->push([
        'type' => 'berita',
        'id' => $post->id,
        'title' => $post->judul,
        'date' => $post->created_at,
    ]);
}

foreach ($ekstrakurikuler as $ekskul) {
    $results->push([
        'type' => 'ekstrakurikuler',
        'id' => $ekskul->id,
        'title' => $ekskul->title,
        'date' => $ekskul->created_at,
    ]);
}

foreach ($galleries as $gallery) {
    $results->push([
        'type' => 'galeri',
        'id' => $gallery->id,
        'title' => $gallery->title,
        'date' => $gallery->created_at,
    ]);
}

$results = $results->sortByDesc('date');

echo "   Total hasil gabungan: " . $results->count() . "\n";
foreach ($results as $result) {
    echo "   - [{$result['type']}] ID: {$result['id']} | {$result['title']} | {$result['date']}\n";
}

// 5. Cek duplikasi
echo "\n5. CEK DUPLIKASI:\n";
$ids = $results->pluck('id')->toArray();
$duplicates = array_diff_assoc($ids, array_unique($ids));

if (count($duplicates) > 0) {
    echo "   ⚠ DITEMUKAN DUPLIKASI!\n";
    foreach ($duplicates as $key => $id) {
        echo "   - Duplikat ID: {$id}\n";
    }
} else {
    echo "   ✓ Tidak ada duplikasi ID\n";
}

// 6. Cek apakah ada gallery yang muncul 2x (sebagai ekskul dan galeri)
echo "\n6. CEK GALLERY YANG MUNCUL DI 2 KATEGORI:\n";
$ekskulIds = $ekstrakurikuler->pluck('id')->toArray();
$galleryIds = $galleries->pluck('id')->toArray();
$overlap = array_intersect($ekskulIds, $galleryIds);

if (count($overlap) > 0) {
    echo "   ⚠ DITEMUKAN GALLERY YANG MUNCUL DI EKSKUL DAN GALERI!\n";
    foreach ($overlap as $id) {
        $g = Gallery::find($id);
        echo "   - ID: {$id} | {$g->title} | Category: {$g->category}\n";
    }
} else {
    echo "   ✓ Tidak ada overlap antara ekstrakurikuler dan galeri\n";
}

// 7. Cek semua gallery dengan title 'paskibra'
echo "\n7. SEMUA GALLERY DENGAN TITLE 'PASKIBRA':\n";
$allPaskibra = Gallery::where('title', 'like', '%paskibra%')->get();
echo "   Total: " . $allPaskibra->count() . "\n";
foreach ($allPaskibra as $g) {
    echo "   - ID: {$g->id} | {$g->title} | Category: {$g->category} | Status: {$g->status}\n";
}

echo "\n=== Selesai ===\n";
