<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PhotoDownload;
use App\Models\Photo;

// Get user 2's downloads
$downloads = PhotoDownload::where('user_id', 2)
    ->orderBy('created_at', 'desc')
    ->get();

echo "Total downloads for user 2: " . $downloads->count() . "\n\n";

foreach ($downloads as $download) {
    echo "Download ID: {$download->id}\n";
    echo "Photo ID: {$download->photo_id}\n";
    echo "Created: {$download->created_at}\n";
    
    // Try to find photo
    $photo = Photo::find($download->photo_id);
    if ($photo) {
        echo "Photo found: {$photo->file_path}\n";
        echo "Gallery: " . ($photo->gallery ? $photo->gallery->title : 'No gallery') . "\n";
    } else {
        echo "Photo NOT FOUND in photos table!\n";
        
        // Check if exists in foto table
        try {
            $fotoExists = DB::table('foto')->where('id', $download->photo_id)->exists();
            if ($fotoExists) {
                $foto = DB::table('foto')->where('id', $download->photo_id)->first();
                echo "BUT found in 'foto' table: {$foto->file}\n";
            }
        } catch (\Exception $e) {
            echo "foto table doesn't exist\n";
        }
    }
    echo "---\n";
}
