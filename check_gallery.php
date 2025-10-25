<?php
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Get all active galleries
$galleries = DB::table('galery')
    ->select('id', 'title', 'category', 'status')
    ->whereIn('status', ['active', 'published'])
    ->get();

echo "Total galleries: " . $galleries->count() . "\n\n";

foreach ($galleries as $gallery) {
    echo "ID: {$gallery->id}\n";
    echo "Title: {$gallery->title}\n";
    echo "Category: " . ($gallery->category ?? 'NULL') . "\n";
    echo "Status: {$gallery->status}\n";
    echo "---\n";
}

// Count by category
$byCat = DB::table('galery')
    ->select('category', DB::raw('count(*) as total'))
    ->whereIn('status', ['active', 'published'])
    ->groupBy('category')
    ->get();

echo "\n\nCount by category:\n";
foreach ($byCat as $cat) {
    echo ($cat->category ?? 'NULL') . ": {$cat->total}\n";
}
