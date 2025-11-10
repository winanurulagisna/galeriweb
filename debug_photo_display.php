<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DEBUGGING PHOTO DISPLAY ISSUE ===\n\n";

$userId = 6; // User wina

// 1. Cek semua foto yang dilike user dengan detail lengkap
echo "1. DETAILED ANALYSIS OF LIKED PHOTOS:\n";
$likedPhotos = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->select(
        'foto.id as photo_id',
        'foto.file',
        'foto.judul',
        'foto.galery_id',
        'galery.title as gallery_title',
        'galery.status as gallery_status',
        'photo_likes.created_at as liked_at'
    )
    ->orderBy('photo_likes.created_at', 'desc')
    ->get();

echo "Total liked photos in database: " . $likedPhotos->count() . "\n\n";

foreach ($likedPhotos as $index => $photo) {
    echo "Photo " . ($index + 1) . ":\n";
    echo "  - ID: {$photo->photo_id}\n";
    echo "  - File: {$photo->file}\n";
    echo "  - Title: " . substr($photo->judul, 0, 50) . "...\n";
    echo "  - Gallery: {$photo->gallery_title} (ID: {$photo->galery_id})\n";
    echo "  - Gallery Status: {$photo->gallery_status} " . ($photo->gallery_status == 0 ? '(ACTIVE)' : '(INACTIVE)') . "\n";
    echo "  - Liked At: {$photo->liked_at}\n";
    
    // Check file existence
    $filePath = public_path($photo->file);
    $fileExists = file_exists($filePath);
    echo "  - File Exists: " . ($fileExists ? 'YES' : 'NO') . "\n";
    
    if ($fileExists) {
        $fileSize = filesize($filePath);
        echo "  - File Size: {$fileSize} bytes\n";
        
        // Check if it's a valid image
        $imageInfo = @getimagesize($filePath);
        if ($imageInfo) {
            echo "  - Image Valid: YES ({$imageInfo[0]}x{$imageInfo[1]}, {$imageInfo['mime']})\n";
        } else {
            echo "  - Image Valid: NO (corrupted or not an image)\n";
        }
        
        // Check URL accessibility
        $url = "http://127.0.0.1:8000" . $photo->file;
        $headers = @get_headers($url);
        $urlAccessible = $headers && strpos($headers[0], '200') !== false;
        echo "  - URL Accessible: " . ($urlAccessible ? 'YES' : 'NO') . " ({$url})\n";
        
        // Check for special characters in filename
        $filename = basename($photo->file);
        $hasSpecialChars = preg_match('/[^a-zA-Z0-9._-]/', $filename);
        echo "  - Has Special Chars: " . ($hasSpecialChars ? 'YES' : 'NO') . "\n";
        if ($hasSpecialChars) {
            echo "  - Encoded URL: " . urlencode($filename) . "\n";
        }
    }
    echo "\n";
}

// 2. Cek apakah ada duplikasi atau file yang tertumpuk
echo "2. CHECKING FOR DUPLICATES AND OVERLAPS:\n";
$duplicateFiles = DB::table('foto')
    ->select('file', DB::raw('COUNT(*) as count'))
    ->groupBy('file')
    ->having('count', '>', 1)
    ->get();

if ($duplicateFiles->count() > 0) {
    echo "Found duplicate files:\n";
    foreach ($duplicateFiles as $dup) {
        echo "  - {$dup->file} appears {$dup->count} times\n";
    }
} else {
    echo "No duplicate files found.\n";
}

// 3. Cek foto yang ada di admin tapi tidak muncul di public
echo "\n3. CHECKING ADMIN VS PUBLIC VISIBILITY:\n";
$allPhotosInGallery = DB::table('foto')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('galery.status', 0) // Active galleries
    ->select('foto.id', 'foto.file', 'foto.judul', 'galery.title as gallery_title')
    ->orderBy('foto.created_at', 'desc')
    ->get();

echo "Total photos in active galleries: " . $allPhotosInGallery->count() . "\n";

$likedPhotoIds = $likedPhotos->pluck('photo_id')->toArray();
$photosNotLiked = $allPhotosInGallery->filter(function($photo) use ($likedPhotoIds) {
    return !in_array($photo->id, $likedPhotoIds);
});

echo "Photos in admin but not liked by user: " . $photosNotLiked->count() . "\n";

// 4. Test AJAX response structure
echo "\n4. TESTING AJAX RESPONSE STRUCTURE:\n";
$user = \App\Models\User::find($userId);
\Illuminate\Support\Facades\Auth::login($user);

$controller = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

$response = $controller->getLikedPhotos($request);
$responseData = json_decode($response->getContent(), true);

echo "AJAX Response Analysis:\n";
echo "  - Success: " . ($responseData['success'] ? 'YES' : 'NO') . "\n";
echo "  - Photos Array Count: " . count($responseData['photos']) . "\n";
echo "  - Has More: " . ($responseData['hasMore'] ? 'YES' : 'NO') . "\n";

echo "\nFirst 3 photos in AJAX response:\n";
foreach (array_slice($responseData['photos'], 0, 3) as $index => $item) {
    $photo = $item['photo'] ?? $item;
    echo "  Photo " . ($index + 1) . ":\n";
    echo "    - ID: " . ($photo['id'] ?? 'MISSING') . "\n";
    echo "    - File: " . ($photo['file'] ?? 'MISSING') . "\n";
    echo "    - Optimal URL: " . ($photo['optimal_url'] ?? 'MISSING') . "\n";
    echo "    - Gallery: " . (isset($photo['gallery']['title']) ? $photo['gallery']['title'] : 'MISSING') . "\n";
}

// 5. Check for JavaScript/CSS issues
echo "\n5. POTENTIAL FRONTEND ISSUES:\n";
$problematicPhotos = $likedPhotos->filter(function($photo) {
    $filename = basename($photo->file);
    // Check for characters that might cause issues
    return preg_match('/[\s\(\)\[\]&%#@!]/', $filename);
});

if ($problematicPhotos->count() > 0) {
    echo "Photos with potentially problematic filenames:\n";
    foreach ($problematicPhotos as $photo) {
        $filename = basename($photo->file);
        echo "  - {$filename} (ID: {$photo->photo_id})\n";
    }
} else {
    echo "No problematic filenames found.\n";
}

// 6. Final diagnosis
echo "\n=== DIAGNOSIS ===\n";
$activePhotos = $likedPhotos->where('gallery_status', 0);
$validFiles = $likedPhotos->filter(function($photo) {
    return file_exists(public_path($photo->file));
});
$accessibleUrls = $likedPhotos->filter(function($photo) {
    $url = "http://127.0.0.1:8000" . $photo->file;
    $headers = @get_headers($url);
    return $headers && strpos($headers[0], '200') !== false;
});

echo "Summary:\n";
echo "  - Total liked photos: " . $likedPhotos->count() . "\n";
echo "  - Photos in active galleries: " . $activePhotos->count() . "\n";
echo "  - Photos with existing files: " . $validFiles->count() . "\n";
echo "  - Photos with accessible URLs: " . $accessibleUrls->count() . "\n";
echo "  - AJAX response count: " . count($responseData['photos']) . "\n";

if ($likedPhotos->count() != $accessibleUrls->count()) {
    echo "\n⚠️  ISSUE FOUND: Some photos are not accessible via URL\n";
    echo "This could be causing photos to not display in frontend.\n";
}

if (count($responseData['photos']) != $likedPhotos->count()) {
    echo "\n⚠️  ISSUE FOUND: AJAX response doesn't match database count\n";
    echo "This suggests a problem in the controller logic.\n";
}

echo "\n💡 RECOMMENDATIONS:\n";
echo "1. Check browser Network tab for failed image requests\n";
echo "2. Look for JavaScript errors in browser Console\n";
echo "3. Verify that all 10 photos are being sent in AJAX response\n";
echo "4. Check if CSS is hiding some photos\n";
echo "5. Test with different browsers\n";
?>
