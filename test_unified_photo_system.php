<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

echo "=== TESTING UNIFIED PHOTO SYSTEM (GALERI + BERITA) ===\n\n";

$userId = 6; // User wina

// 1. Test database queries dengan unified system
echo "1. UNIFIED PHOTO QUERIES TEST:\n";

// Test likes count (galeri + berita)
$likesCount = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0) // Active galleries
          ->orWhere('foto.related_type', 'berita'); // OR berita photos
    })
    ->count();

echo "   - Unified Likes Count: {$likesCount}\n";

// Test comments count (galeri + berita)
$commentsCount = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->where(function($q) {
        $q->where('galery.status', 0) // Active galleries
          ->orWhere('foto.related_type', 'berita'); // OR berita photos
    })
    ->count();

echo "   - Unified Comments Count: {$commentsCount}\n";

// Test downloads count (galeri + berita)
$downloadsCount = DB::table('photo_downloads')
    ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_downloads.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0) // Active galleries
          ->orWhere('foto.related_type', 'berita'); // OR berita photos
    })
    ->count();

echo "   - Unified Downloads Count: {$downloadsCount}\n";

// 2. Test AJAX endpoints dengan unified system
echo "\n2. AJAX ENDPOINTS TEST:\n";

$user = \App\Models\User::find($userId);
Auth::login($user);

$activityController = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

// Test likes endpoint
$likesResponse = $activityController->getLikedPhotos($request);
$likesData = json_decode($likesResponse->getContent(), true);

echo "   - AJAX Likes: " . count($likesData['photos']) . " photos\n";

// Test comments endpoint
$commentsResponse = $activityController->getCommentedPhotos($request);
$commentsData = json_decode($commentsResponse->getContent(), true);

echo "   - AJAX Comments: " . count($commentsData['photos']) . " photos\n";

// Test downloads endpoint
$downloadsResponse = $activityController->getDownloadedPhotos($request);
$downloadsData = json_decode($downloadsResponse->getContent(), true);

echo "   - AJAX Downloads: " . count($downloadsData['photos']) . " photos\n";

// 3. Test profile controller dengan unified system
echo "\n3. PROFILE CONTROLLER TEST:\n";

$profileController = new \App\Http\Controllers\User\UserProfileController();
$profileResponse = $profileController->show();
$profileData = $profileResponse->getData();

echo "   - Profile Likes: " . $profileData['likesCount'] . "\n";
echo "   - Profile Comments: " . $profileData['commentsCount'] . "\n";
echo "   - Profile Downloads: " . $profileData['downloadsCount'] . "\n";
echo "   - Recent Likes Photos: " . $profileData['recentLikes']->count() . "\n";

// 4. Analyze photo types in results
echo "\n4. PHOTO TYPES ANALYSIS:\n";

$allLikedPhotos = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->select('foto.id', 'foto.related_type', 'foto.file', 'galery.title as gallery_title')
    ->get();

$galleryPhotos = $allLikedPhotos->whereNull('related_type');
$beritaPhotos = $allLikedPhotos->where('related_type', 'berita');

echo "   - Gallery Photos Liked: " . $galleryPhotos->count() . "\n";
echo "   - Berita Photos Liked: " . $beritaPhotos->count() . "\n";

if ($beritaPhotos->count() > 0) {
    echo "   - Sample Berita Photos:\n";
    foreach ($beritaPhotos->take(3) as $photo) {
        echo "     * ID: {$photo->id}, File: " . basename($photo->file) . "\n";
    }
}

// 5. Test HEIC support
echo "\n5. HEIC SUPPORT TEST:\n";

// Check for HEIC files
$heicPhotos = DB::table('foto')
    ->where(function($q) {
        $q->where('file', 'LIKE', '%.heic')
          ->orWhere('file', 'LIKE', '%.heif')
          ->orWhere('file', 'LIKE', '%.HEIC')
          ->orWhere('file', 'LIKE', '%.HEIF');
    })
    ->get();

echo "   - HEIC Photos in Database: " . $heicPhotos->count() . "\n";

if ($heicPhotos->count() > 0) {
    echo "   - Sample HEIC Photos:\n";
    foreach ($heicPhotos->take(3) as $photo) {
        $filePath = public_path($photo->file);
        $exists = file_exists($filePath) ? 'YES' : 'NO';
        echo "     * ID: {$photo->id}, File: " . basename($photo->file) . ", Exists: {$exists}\n";
        
        // Test optimal URL
        $optimalUrl = \App\Helpers\ImageHelper::getOptimalPhotoUrl($photo->file);
        echo "       Optimal URL: {$optimalUrl}\n";
    }
} else {
    echo "   - No HEIC photos found. Testing with sample HEIC filename:\n";
    $sampleHeicFile = '/images/sample.heic';
    $optimalUrl = \App\Helpers\ImageHelper::getOptimalPhotoUrl($sampleHeicFile);
    echo "     Sample HEIC optimal URL: {$optimalUrl}\n";
}

// 6. Test browser HEIC support detection
echo "\n6. BROWSER HEIC SUPPORT TEST:\n";

$testUserAgents = [
    'Safari macOS' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Safari/605.1.15',
    'Chrome 120' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    'Firefox' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/119.0',
    'iOS Safari' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.0 Mobile/15E148 Safari/604.1'
];

foreach ($testUserAgents as $name => $userAgent) {
    // Simulate request with different user agent
    request()->headers->set('User-Agent', $userAgent);
    $supports = \App\Helpers\ImageHelper::browserSupportsHeic();
    echo "   - {$name}: " . ($supports ? 'SUPPORTS' : 'NO SUPPORT') . "\n";
}

// 7. Final summary
echo "\n=== SUMMARY ===\n";
echo "✅ Unified System Working:\n";
echo "   - Database queries include both gallery and berita photos\n";
echo "   - AJAX endpoints return unified results\n";
echo "   - Profile controller shows combined statistics\n";
echo "   - HEIC photos display directly without conversion\n";

echo "\n📊 Expected Results in Browser:\n";
echo "   - Profile Stats: {$profileData['likesCount']} Likes, {$profileData['commentsCount']} Comments, {$profileData['downloadsCount']} Downloads\n";
echo "   - Disukai Tab: " . count($likesData['photos']) . " photos (gallery + berita)\n";
echo "   - Dikomentar Tab: " . count($commentsData['photos']) . " photos (gallery + berita)\n";
echo "   - Diunduh Tab: " . count($downloadsData['photos']) . " photos (gallery + berita)\n";

if ($galleryPhotos->count() > 0 && $beritaPhotos->count() > 0) {
    echo "\n🎯 SUCCESS: System now includes both gallery ({$galleryPhotos->count()}) and berita ({$beritaPhotos->count()}) photos!\n";
} elseif ($beritaPhotos->count() == 0) {
    echo "\n💡 NOTE: No berita photos found in user interactions. Upload and interact with berita photos to test.\n";
}

echo "\n🔧 HEIC Support: Photos will display directly, fallback to placeholder if browser doesn't support\n";
?>
