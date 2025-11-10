<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Post;
use App\Models\Gallery;

echo "=== Test Semua Query Pencarian ===\n\n";

$testQueries = ['sekolah', 'basket', 'paskibra', 'upacara'];

foreach ($testQueries as $query) {
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Query: \"{$query}\"\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
    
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
    
    // Combine results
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
    
    echo "HASIL PENCARIAN:\n";
    echo "Total: " . $results->count() . " hasil\n\n";
    
    if ($results->count() > 0) {
        foreach ($results as $index => $result) {
            echo ($index + 1) . ". [{$result['type']}] {$result['title']}\n";
            echo "   ID: {$result['id']} | Date: {$result['date']}\n\n";
        }
        
        // Check for duplicates
        $ids = $results->pluck('id')->toArray();
        $uniqueIds = array_unique($ids);
        
        if (count($ids) != count($uniqueIds)) {
            echo "⚠ WARNING: DUPLIKASI DITEMUKAN!\n";
            $duplicates = array_diff_key($ids, $uniqueIds);
            foreach ($duplicates as $key => $id) {
                echo "   - Duplikat ID: {$id}\n";
            }
        } else {
            echo "✓ Tidak ada duplikasi\n";
        }
    } else {
        echo "Tidak ada hasil ditemukan.\n";
    }
    
    echo "\n";
}

echo "=== Selesai ===\n";
