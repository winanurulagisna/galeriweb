<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECKING PHOTO FILES FOR USER WINA ===\n\n";

$userId = 6; // User wina

// Get liked photos (same as AJAX endpoint)
$likedPhotos = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where('galery.status', 0) // Use integer status
    ->select('foto.id', 'foto.file', 'foto.judul', 'galery.title as gallery_title', 'photo_likes.created_at')
    ->orderBy('photo_likes.created_at', 'desc')
    ->limit(12)
    ->get();

echo "1. Liked photos (should match AJAX response):\n";
foreach ($likedPhotos as $index => $photo) {
    $filePath = public_path($photo->file);
    $fileExists = file_exists($filePath) ? 'YES' : 'NO';
    $fileSize = $fileExists === 'YES' ? filesize($filePath) : 0;
    $title = substr($photo->judul, 0, 30);
    
    echo "   [{$index}] ID: {$photo->id}, Title: {$title}...\n";
    echo "       File: {$photo->file}\n";
    echo "       Exists: {$fileExists}, Size: {$fileSize} bytes\n";
    echo "       Gallery: {$photo->gallery_title}\n";
    
    // Check if image is valid
    if ($fileExists === 'YES') {
        $imageInfo = @getimagesize($filePath);
        if ($imageInfo) {
            echo "       Image: {$imageInfo[0]}x{$imageInfo[1]}, Type: {$imageInfo['mime']}\n";
        } else {
            echo "       Image: INVALID or CORRUPTED\n";
        }
    }
    echo "\n";
}

echo "2. Summary:\n";
$totalPhotos = $likedPhotos->count();
$existingFiles = $likedPhotos->filter(function($photo) {
    return file_exists(public_path($photo->file));
})->count();
$validImages = $likedPhotos->filter(function($photo) {
    $filePath = public_path($photo->file);
    return file_exists($filePath) && @getimagesize($filePath);
})->count();

echo "   - Total photos: {$totalPhotos}\n";
echo "   - Files exist: {$existingFiles}\n";
echo "   - Valid images: {$validImages}\n";

if ($totalPhotos !== $existingFiles) {
    echo "\n⚠️  ISSUE: " . ($totalPhotos - $existingFiles) . " photos have missing files!\n";
}

if ($existingFiles !== $validImages) {
    echo "\n⚠️  ISSUE: " . ($existingFiles - $validImages) . " files are corrupted or not valid images!\n";
}

// Check specific problematic photos
echo "\n3. Checking for common issues:\n";

$problematicPhotos = $likedPhotos->filter(function($photo) {
    $filePath = public_path($photo->file);
    if (!file_exists($filePath)) return true;
    if (!@getimagesize($filePath)) return true;
    if (filesize($filePath) < 100) return true; // Very small files
    return false;
});

if ($problematicPhotos->count() > 0) {
    echo "   Problematic photos found:\n";
    foreach ($problematicPhotos as $photo) {
        $filePath = public_path($photo->file);
        $issue = !file_exists($filePath) ? 'FILE_NOT_FOUND' : 
                (!@getimagesize($filePath) ? 'INVALID_IMAGE' : 'TOO_SMALL');
        echo "     - ID: {$photo->id}, Issue: {$issue}, File: {$photo->file}\n";
    }
} else {
    echo "   No problematic photos found.\n";
}

echo "\n4. Testing image URLs:\n";
foreach ($likedPhotos->take(3) as $photo) {
    $url = "http://127.0.0.1:8000" . $photo->file;
    echo "   - Testing: {$url}\n";
    
    $headers = @get_headers($url);
    if ($headers && strpos($headers[0], '200') !== false) {
        echo "     Status: OK\n";
    } else {
        echo "     Status: FAILED\n";
    }
}

echo "\n=== CONCLUSION ===\n";
if ($totalPhotos === $existingFiles && $existingFiles === $validImages) {
    echo "✅ All photo files are present and valid.\n";
    echo "   The issue is likely in frontend JavaScript rendering.\n";
    echo "   Check browser console for JavaScript errors.\n";
} else {
    echo "❌ Found issues with photo files.\n";
    echo "   Fix missing/corrupted files first.\n";
}
?>
