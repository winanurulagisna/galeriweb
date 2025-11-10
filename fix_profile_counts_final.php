<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

echo "=== FIXING PROFILE COUNTS FINAL ===\n\n";

$userId = 6; // User wina

// Login user
$user = \App\Models\User::find($userId);
Auth::login($user);
echo "User: {$user->name} (ID: {$user->id})\n\n";

// 1. EXACT COUNT FROM DATABASE
echo "1. EXACT DATABASE COUNTS:\n";

// Likes count
$likesCount = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->count();

// Comments count (database + JSON)
$dbCommentsCount = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->count();

$jsonCommentsCount = 0;
$path = storage_path('app/komentar_temp.json');
if (file_exists($path)) {
    $raw = file_get_contents($path);
    $comments = json_decode($raw, true) ?: [];
    $jsonCommentsCount = collect($comments)->filter(function($comment) use ($userId) {
        if (!isset($comment['user_id']) || 
            $comment['user_id'] != $userId || 
            ($comment['status'] ?? '') !== 'Disetujui') {
            return false;
        }
        
        $photoExists = DB::table('foto')
            ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
            ->where('foto.id', $comment['photo_id'])
            ->where(function($q) {
                $q->where('galery.status', 0)
                  ->orWhere('foto.related_type', 'berita');
            })
            ->exists();
        
        return $photoExists;
    })->count();
}

$totalCommentsCount = $dbCommentsCount + $jsonCommentsCount;

// Downloads count (unique photos only)
$downloadsCount = DB::table('photo_downloads')
    ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_downloads.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->distinct('foto.id')
    ->count('foto.id');

echo "   - Likes: {$likesCount}\n";
echo "   - Comments: {$totalCommentsCount} (DB: {$dbCommentsCount} + JSON: {$jsonCommentsCount})\n";
echo "   - Downloads: {$downloadsCount}\n";

// 2. TEST PROFILE CONTROLLER
echo "\n2. PROFILE CONTROLLER TEST:\n";
$profileController = new \App\Http\Controllers\User\UserProfileController();
$profileResponse = $profileController->show();
$profileData = $profileResponse->getData();

echo "   - Profile Likes: " . $profileData['likesCount'] . "\n";
echo "   - Profile Comments: " . $profileData['commentsCount'] . "\n";
echo "   - Profile Downloads: " . $profileData['downloadsCount'] . "\n";

// 3. TEST AJAX ENDPOINTS
echo "\n3. AJAX ENDPOINTS TEST:\n";

$activityController = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

// Likes
$likesResponse = $activityController->getLikedPhotos($request);
$likesData = json_decode($likesResponse->getContent(), true);
$likesPhotosCount = count($likesData['photos']);

// Comments
$commentsResponse = $activityController->getCommentedPhotos($request);
$commentsData = json_decode($commentsResponse->getContent(), true);
$commentsPhotosCount = count($commentsData['photos']);

// Downloads
$downloadsResponse = $activityController->getDownloadedPhotos($request);
$downloadsData = json_decode($downloadsResponse->getContent(), true);
$downloadsPhotosCount = count($downloadsData['photos']);

echo "   - AJAX Likes: {$likesPhotosCount}\n";
echo "   - AJAX Comments: {$commentsPhotosCount}\n";
echo "   - AJAX Downloads: {$downloadsPhotosCount}\n";

// 4. COMPARISON
echo "\n4. COMPARISON:\n";
$likesMatch = ($likesCount == $profileData['likesCount'] && $profileData['likesCount'] == $likesPhotosCount);
$commentsMatch = ($totalCommentsCount == $profileData['commentsCount'] && $profileData['commentsCount'] == $commentsPhotosCount);
$downloadsMatch = ($downloadsCount == $profileData['downloadsCount'] && $profileData['downloadsCount'] == $downloadsPhotosCount);

echo "   - Likes Match: " . ($likesMatch ? '✅ YES' : '❌ NO') . " (DB: {$likesCount}, Profile: {$profileData['likesCount']}, AJAX: {$likesPhotosCount})\n";
echo "   - Comments Match: " . ($commentsMatch ? '✅ YES' : '❌ NO') . " (DB: {$totalCommentsCount}, Profile: {$profileData['commentsCount']}, AJAX: {$commentsPhotosCount})\n";
echo "   - Downloads Match: " . ($downloadsMatch ? '✅ YES' : '❌ NO') . " (DB: {$downloadsCount}, Profile: {$profileData['downloadsCount']}, AJAX: {$downloadsPhotosCount})\n";

// 5. DETAILED ANALYSIS IF MISMATCH
if (!$likesMatch) {
    echo "\n5. LIKES MISMATCH ANALYSIS:\n";
    $likedPhotos = DB::table('photo_likes')
        ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
        ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
        ->where('photo_likes.user_id', $userId)
        ->where(function($q) {
            $q->where('galery.status', 0)
              ->orWhere('foto.related_type', 'berita');
        })
        ->select('foto.id', 'foto.file', 'foto.related_type', 'galery.title')
        ->get();
    
    foreach ($likedPhotos as $photo) {
        $type = $photo->related_type ?: 'gallery';
        echo "     - Photo ID: {$photo->id}, Type: {$type}, File: " . basename($photo->file) . "\n";
    }
}

if (!$commentsMatch) {
    echo "\n6. COMMENTS MISMATCH ANALYSIS:\n";
    echo "   DB Comments: {$dbCommentsCount}\n";
    echo "   JSON Comments: {$jsonCommentsCount}\n";
    echo "   Profile Total: {$profileData['commentsCount']}\n";
    echo "   AJAX Photos: {$commentsPhotosCount}\n";
}

if (!$downloadsMatch) {
    echo "\n7. DOWNLOADS MISMATCH ANALYSIS:\n";
    $downloadedPhotos = DB::table('photo_downloads')
        ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
        ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
        ->where('photo_downloads.user_id', $userId)
        ->where(function($q) {
            $q->where('galery.status', 0)
              ->orWhere('foto.related_type', 'berita');
        })
        ->select('foto.id', 'foto.file', 'foto.related_type')
        ->get();
    
    foreach ($downloadedPhotos as $photo) {
        $type = $photo->related_type ?: 'gallery';
        echo "     - Photo ID: {$photo->id}, Type: {$type}, File: " . basename($photo->file) . "\n";
    }
}

echo "\n=== SUMMARY ===\n";
if ($likesMatch && $commentsMatch && $downloadsMatch) {
    echo "🎉 ALL COUNTS MATCH! Profile is working correctly.\n";
} else {
    echo "❌ MISMATCHES FOUND. Need to fix:\n";
    if (!$likesMatch) echo "   - Likes count mismatch\n";
    if (!$commentsMatch) echo "   - Comments count mismatch\n";
    if (!$downloadsMatch) echo "   - Downloads count mismatch\n";
}

echo "\nExpected Profile Display:\n";
echo "- Likes: {$likesCount}\n";
echo "- Comments: {$totalCommentsCount}\n";
echo "- Downloads: {$downloadsCount}\n";
echo "- Tab photos should match these counts exactly!\n";
?>
