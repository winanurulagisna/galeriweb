<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

echo "=== DEBUGGING PROFILE LIKES TAB ===\n\n";

$userId = 6; // User wina

// Login user
$user = \App\Models\User::find($userId);
Auth::login($user);
echo "Logged in as: {$user->name} (ID: {$user->id})\n\n";

// 1. Test direct database query
echo "1. DIRECT DATABASE QUERY:\n";
$directLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->select('foto.id', 'foto.file', 'foto.judul', 'foto.related_type', 'galery.title as gallery_title', 'photo_likes.created_at')
    ->orderBy('photo_likes.created_at', 'desc')
    ->get();

echo "Direct query result: " . $directLikes->count() . " photos\n";
foreach ($directLikes as $photo) {
    $type = $photo->related_type ?: 'gallery';
    $gallery = $photo->gallery_title ?: 'N/A';
    echo "   - ID: {$photo->id}, Type: {$type}, Gallery: {$gallery}\n";
    echo "     File: " . basename($photo->file) . "\n";
    echo "     Title: " . substr($photo->judul, 0, 50) . "...\n";
    echo "     Liked: {$photo->created_at}\n\n";
}

// 2. Test UserActivityController AJAX endpoint
echo "2. AJAX ENDPOINT TEST:\n";
$controller = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

$response = $controller->getLikedPhotos($request);
$responseData = json_decode($response->getContent(), true);

echo "AJAX Response:\n";
echo "   - Success: " . ($responseData['success'] ? 'YES' : 'NO') . "\n";
echo "   - Photos Count: " . count($responseData['photos']) . "\n";
echo "   - Has More: " . ($responseData['hasMore'] ? 'YES' : 'NO') . "\n";

echo "\nAJAX Photos Details:\n";
foreach ($responseData['photos'] as $index => $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo) {
        $type = $photo['related_type'] ?? 'gallery';
        $gallery = isset($photo['gallery']['title']) ? $photo['gallery']['title'] : 'N/A';
        echo "   [{$index}] ID: {$photo['id']}, Type: {$type}, Gallery: {$gallery}\n";
        echo "       File: " . basename($photo['file']) . "\n";
        echo "       Optimal URL: " . ($photo['optimal_url'] ?? 'N/A') . "\n";
        echo "       Is HEIC: " . ($photo['is_heic'] ? 'YES' : 'NO') . "\n";
    }
}

// 3. Test UserProfileController
echo "\n3. PROFILE CONTROLLER TEST:\n";
$profileController = new \App\Http\Controllers\User\UserProfileController();
$profileResponse = $profileController->show();
$profileData = $profileResponse->getData();

echo "Profile Controller:\n";
echo "   - Likes Count: " . $profileData['likesCount'] . "\n";
echo "   - Recent Likes: " . $profileData['recentLikes']->count() . "\n";

echo "\nRecent Likes Details:\n";
foreach ($profileData['recentLikes'] as $index => $like) {
    $photo = $like->photo;
    if ($photo) {
        $type = $photo->related_type ?: 'gallery';
        $gallery = $photo->gallery ? $photo->gallery->title : 'N/A';
        echo "   [{$index}] ID: {$photo->id}, Type: {$type}, Gallery: {$gallery}\n";
        echo "       File: " . basename($photo->file) . "\n";
    }
}

// 4. Check specific berita photos
echo "\n4. BERITA PHOTOS CHECK:\n";
$beritaLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->where('photo_likes.user_id', $userId)
    ->where('foto.related_type', 'berita')
    ->select('foto.id', 'foto.file', 'foto.judul', 'foto.related_id', 'photo_likes.created_at')
    ->orderBy('photo_likes.created_at', 'desc')
    ->get();

echo "Berita photos liked by user: " . $beritaLikes->count() . "\n";
foreach ($beritaLikes as $photo) {
    echo "   - Photo ID: {$photo->id}, Related Post: {$photo->related_id}\n";
    echo "     File: " . basename($photo->file) . "\n";
    echo "     Liked: {$photo->created_at}\n";
    
    // Check if file exists
    $fileExists = file_exists(public_path($photo->file)) ? 'YES' : 'NO';
    echo "     File Exists: {$fileExists}\n";
    
    // Check post details
    $post = DB::table('posts_new')->where('id', $photo->related_id)->first();
    if ($post) {
        echo "     Post: " . substr($post->judul, 0, 50) . "...\n";
    }
    echo "\n";
}

// 5. Check if berita photos are in AJAX response
echo "5. BERITA PHOTOS IN AJAX RESPONSE:\n";
$beritaInAjax = 0;
foreach ($responseData['photos'] as $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo && isset($photo['related_type']) && $photo['related_type'] === 'berita') {
        $beritaInAjax++;
        echo "   - Found berita photo ID: {$photo['id']}\n";
    }
}
echo "Berita photos in AJAX: {$beritaInAjax}\n";

// 6. Test frontend JavaScript simulation
echo "\n6. FRONTEND JAVASCRIPT SIMULATION:\n";
echo "Simulating what frontend JavaScript receives:\n";

foreach ($responseData['photos'] as $index => $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo && isset($photo['related_type']) && $photo['related_type'] === 'berita') {
        echo "   Berita Photo [{$index}]:\n";
        echo "     - ID: {$photo['id']}\n";
        echo "     - File: {$photo['file']}\n";
        echo "     - Optimal URL: " . ($photo['optimal_url'] ?? 'MISSING') . "\n";
        echo "     - Gallery Title: " . (isset($photo['gallery']['title']) ? $photo['gallery']['title'] : 'NULL') . "\n";
        echo "     - Photo Title: " . ($photo['judul'] ?? 'NULL') . "\n";
        
        // Simulate URL encoding
        $imageUrl = $photo['optimal_url'] ?? $photo['file'];
        $lastSlashIndex = strrpos($imageUrl, '/');
        if ($lastSlashIndex !== false) {
            $path = substr($imageUrl, 0, $lastSlashIndex + 1);
            $filename = substr($imageUrl, $lastSlashIndex + 1);
            $encodedUrl = $path . rawurlencode($filename);
            echo "     - Encoded URL: {$encodedUrl}\n";
        }
        echo "\n";
    }
}

// 7. Diagnosis
echo "7. DIAGNOSIS:\n";
if ($directLikes->count() != count($responseData['photos'])) {
    echo "❌ MISMATCH: Direct query ({$directLikes->count()}) != AJAX response (" . count($responseData['photos']) . ")\n";
} else {
    echo "✅ Query counts match\n";
}

if ($beritaLikes->count() != $beritaInAjax) {
    echo "❌ BERITA MISMATCH: DB berita ({$beritaLikes->count()}) != AJAX berita ({$beritaInAjax})\n";
} else {
    echo "✅ Berita counts match\n";
}

if ($beritaInAjax == 0 && $beritaLikes->count() > 0) {
    echo "❌ PROBLEM: Berita photos exist in DB but not in AJAX response\n";
    echo "   Check UserActivityController query logic\n";
} elseif ($beritaInAjax > 0) {
    echo "✅ Berita photos found in AJAX response\n";
    echo "   Check frontend JavaScript rendering\n";
}

echo "\n=== RECOMMENDATIONS ===\n";
if ($beritaInAjax > 0) {
    echo "1. Check browser console for JavaScript errors\n";
    echo "2. Verify image URLs are accessible\n";
    echo "3. Check if photos are being rendered but hidden by CSS\n";
    echo "4. Test with browser developer tools\n";
} else {
    echo "1. Fix UserActivityController query to include berita photos\n";
    echo "2. Check database relations and joins\n";
    echo "3. Verify photo_likes table has correct data\n";
}
?>
