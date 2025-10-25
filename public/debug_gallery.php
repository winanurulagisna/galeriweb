<?php
require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Gallery;

echo "<h1>Gallery Debug</h1>";

// Test 1: All galleries
echo "<h2>Test 1: All Galleries (no filter)</h2>";
$all = Gallery::with(['photos'])->get();
echo "Total: " . $all->count() . "<br>";
foreach ($all as $g) {
    echo "ID: {$g->id}, Title: {$g->title}, Category: {$g->category}, Status: {$g->status}<br>";
}

// Test 2: With status filter (old way)
echo "<h2>Test 2: With OLD status filter (string)</h2>";
$old = Gallery::with(['photos'])
    ->whereIn('status', ['active','published'])
    ->get();
echo "Total: " . $old->count() . "<br>";

// Test 3: With status filter (new way)
echo "<h2>Test 3: With NEW status filter (integer 0)</h2>";
$new = Gallery::with(['photos'])
    ->where(function($q) {
        $q->whereIn('status', ['active','published'])
          ->orWhere('status', 0);
    })
    ->get();
echo "Total: " . $new->count() . "<br>";

// Test 4: With category filter
echo "<h2>Test 4: With category filter (ekstrakurikuler)</h2>";
$ekskul = Gallery::with(['photos'])
    ->where(function($q) {
        $q->whereIn('status', ['active','published'])
          ->orWhere('status', 0);
    })
    ->where('category', 'ekstrakurikuler')
    ->get();
echo "Total: " . $ekskul->count() . "<br>";
foreach ($ekskul as $g) {
    echo "- {$g->title} (photos: " . $g->photos->count() . ")<br>";
}

// Test 5: Exact query from controller
echo "<h2>Test 5: Exact query from PublicController</h2>";
$albums = Gallery::with(['photos'])
    ->where(function($q) {
        $q->whereIn('status', ['active','published'])
          ->orWhere('status', 0);
    })
    ->whereIn('category', ['ekstrakurikuler', 'berita', 'acara sekolah'])
    ->whereNotIn('title', ['Acara Sekolah', 'Album Acara Sekolah', 'Clasmeet', 'Classmeet'])
    ->orderBy('title')
    ->get();
echo "Total albums: " . $albums->count() . "<br>";
foreach ($albums as $g) {
    echo "- {$g->title} ({$g->category})<br>";
}

// Test 6: Count by category
echo "<h2>Test 6: Count by category</h2>";
$counts = [
    'all' => 0,
    'acara-sekolah' => 0,
    'ekstrakurikuler' => 0,
    'berita' => 0,
    'prestasi' => 0,
];

foreach ($albums as $album) {
    $counts['all']++;
    $normalized = str_replace(' ', '-', $album->category);
    if (isset($counts[$normalized])) {
        $counts[$normalized]++;
    }
}

foreach ($counts as $cat => $count) {
    echo "{$cat}: {$count}<br>";
}
