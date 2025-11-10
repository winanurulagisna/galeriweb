<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Photo;

// Check photos 13, 17, 18
$photoIds = [13, 17, 18];

foreach ($photoIds as $id) {
    $photo = Photo::find($id);
    if ($photo) {
        echo "Photo ID: {$id}\n";
        echo "file_path: {$photo->file_path}\n";
        echo "optimal_url: {$photo->optimal_url}\n";
        echo "file (accessor): {$photo->file}\n";
        echo "Gallery: " . ($photo->gallery ? $photo->gallery->title : 'No gallery') . "\n";
        echo "---\n";
    }
}
