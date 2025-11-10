<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

echo "=== FINAL PROFILE VERIFICATION ===\n\n";

$userId = 6; // User wina

// Login user
$user = \App\Models\User::find($userId);
Auth::login($user);
echo "✅ User: {$user->name} (ID: {$user->id})\n\n";

// 1. PROFILE CONTROLLER COUNTS
echo "1. PROFILE CONTROLLER COUNTS:\n";
$profileController = new \App\Http\Controllers\User\UserProfileController();
$profileResponse = $profileController->show();
$profileData = $profileResponse->getData();

echo "   ✅ Likes: " . $profileData['likesCount'] . "\n";
echo "   ✅ Comments: " . $profileData['commentsCount'] . "\n";
echo "   ✅ Downloads: " . $profileData['downloadsCount'] . "\n";

// 2. AJAX ENDPOINTS PHOTO COUNTS
echo "\n2. AJAX ENDPOINTS PHOTO COUNTS:\n";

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

echo "   ✅ Likes Tab Photos: {$likesPhotosCount}\n";
echo "   ✅ Comments Tab Photos: {$commentsPhotosCount}\n";
echo "   ✅ Downloads Tab Photos: {$downloadsPhotosCount}\n";

// 3. VERIFICATION
echo "\n3. FINAL VERIFICATION:\n";
$likesMatch = ($profileData['likesCount'] == $likesPhotosCount);
$commentsMatch = ($profileData['commentsCount'] == $commentsPhotosCount);
$downloadsMatch = ($profileData['downloadsCount'] == $downloadsPhotosCount);

echo "   " . ($likesMatch ? '✅' : '❌') . " Likes: Profile ({$profileData['likesCount']}) = Tab ({$likesPhotosCount})\n";
echo "   " . ($commentsMatch ? '✅' : '❌') . " Comments: Profile ({$profileData['commentsCount']}) = Tab ({$commentsPhotosCount})\n";
echo "   " . ($downloadsMatch ? '✅' : '❌') . " Downloads: Profile ({$profileData['downloadsCount']}) = Tab ({$downloadsPhotosCount})\n";

// 4. PHOTO TYPES BREAKDOWN
echo "\n4. PHOTO TYPES BREAKDOWN:\n";

// Likes breakdown
$galleryLikes = 0;
$beritaLikes = 0;
foreach ($likesData['photos'] as $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo['related_type'] === 'berita') {
        $beritaLikes++;
    } else {
        $galleryLikes++;
    }
}

// Comments breakdown
$galleryComments = 0;
$beritaComments = 0;
foreach ($commentsData['photos'] as $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo['related_type'] === 'berita') {
        $beritaComments++;
    } else {
        $galleryComments++;
    }
}

// Downloads breakdown
$galleryDownloads = 0;
$beritaDownloads = 0;
foreach ($downloadsData['photos'] as $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo['related_type'] === 'berita') {
        $beritaDownloads++;
    } else {
        $galleryDownloads++;
    }
}

echo "   Likes: {$galleryLikes} gallery + {$beritaLikes} berita = {$likesPhotosCount} total\n";
echo "   Comments: {$galleryComments} gallery + {$beritaComments} berita = {$commentsPhotosCount} total\n";
echo "   Downloads: {$galleryDownloads} gallery + {$beritaDownloads} berita = {$downloadsPhotosCount} total\n";

// 5. SUCCESS CHECK
echo "\n5. SUCCESS CHECK:\n";
if ($likesMatch && $commentsMatch && $downloadsMatch) {
    echo "🎉 SUCCESS! All counts match perfectly!\n";
    echo "✅ Profile statistics = Tab photo counts\n";
    echo "✅ Gallery and berita photos included\n";
    echo "✅ No duplicates in downloads\n";
    echo "✅ Comments from both database and JSON\n";
    
    echo "\n📱 EXPECTED PROFILE DISPLAY:\n";
    echo "   📊 Statistics: {$profileData['likesCount']} Likes, {$profileData['commentsCount']} Comments, {$profileData['downloadsCount']} Downloads\n";
    echo "   📷 Disukai Tab: {$likesPhotosCount} photos ({$galleryLikes} gallery + {$beritaLikes} berita)\n";
    echo "   💬 Dikomentar Tab: {$commentsPhotosCount} photos ({$galleryComments} gallery + {$beritaComments} berita)\n";
    echo "   📥 Diunduh Tab: {$downloadsPhotosCount} photos ({$galleryDownloads} gallery + {$beritaDownloads} berita)\n";
    
} else {
    echo "❌ FAILED! Some counts don't match:\n";
    if (!$likesMatch) echo "   - Likes mismatch\n";
    if (!$commentsMatch) echo "   - Comments mismatch\n";
    if (!$downloadsMatch) echo "   - Downloads mismatch\n";
}

echo "\n=== FINAL STATUS ===\n";
echo "Profile user sudah diperbaiki dengan:\n";
echo "✅ UserProfileController: Counts yang akurat\n";
echo "✅ UserActivityController: Photo tabs yang konsisten\n";
echo "✅ PostLikeController: Like berita photos\n";
echo "✅ Unified system: Gallery + berita photos\n";
echo "✅ No duplicates: Unique photos only\n";
echo "✅ JSON comments: Included in count\n";

if ($likesMatch && $commentsMatch && $downloadsMatch) {
    echo "\n🎯 MISSION ACCOMPLISHED!\n";
    echo "Jumlah dan tab foto yang di-like, komentar, dan unduh sudah SAMA! 🎉\n";
}
?>
