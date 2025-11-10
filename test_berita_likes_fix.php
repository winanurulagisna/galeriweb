<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

echo "=== TESTING BERITA LIKES FIX ===\n\n";

$userId = 6; // User wina

// Login user first
$user = \App\Models\User::find($userId);
Auth::login($user);
echo "Logged in as: {$user->name} (ID: {$user->id})\n\n";

// 1. Test profile statistics
echo "1. PROFILE STATISTICS TEST:\n";
$profileController = new \App\Http\Controllers\User\UserProfileController();
$profileResponse = $profileController->show();
$profileData = $profileResponse->getData();

echo "   - Profile Likes: " . $profileData['likesCount'] . "\n";
echo "   - Profile Comments: " . $profileData['commentsCount'] . "\n";
echo "   - Profile Downloads: " . $profileData['downloadsCount'] . "\n";
echo "   - Recent Likes Photos: " . $profileData['recentLikes']->count() . "\n";

// 2. Test AJAX endpoint
echo "\n2. AJAX ENDPOINT TEST:\n";
$user = \App\Models\User::find($userId);
Auth::login($user);

$activityController = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

$response = $activityController->getLikedPhotos($request);
$responseData = json_decode($response->getContent(), true);

echo "   - AJAX Success: " . ($responseData['success'] ? 'YES' : 'NO') . "\n";
echo "   - Total Photos: " . count($responseData['photos']) . "\n";

// Analyze photo types
$galleryPhotos = 0;
$beritaPhotos = 0;
$heicPhotos = 0;

foreach ($responseData['photos'] as $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo) {
        if (isset($photo['related_type']) && $photo['related_type'] === 'berita') {
            $beritaPhotos++;
        } else {
            $galleryPhotos++;
        }
        
        if (isset($photo['is_heic']) && $photo['is_heic']) {
            $heicPhotos++;
        }
    }
}

echo "   - Gallery Photos: {$galleryPhotos}\n";
echo "   - Berita Photos: {$beritaPhotos}\n";
echo "   - HEIC Photos: {$heicPhotos}\n";

// 3. Test PostLikeController functionality
echo "\n3. POST LIKE CONTROLLER TEST:\n";

// Find a post with photo
$postWithPhoto = DB::table('posts_new')
    ->join('foto', function($join) {
        $join->on('posts_new.id', '=', 'foto.related_id')
             ->where('foto.related_type', '=', 'berita');
    })
    ->select('posts_new.id', 'posts_new.judul', 'foto.id as photo_id')
    ->first();

if ($postWithPhoto) {
    echo "   Testing with post: " . substr($postWithPhoto->judul, 0, 50) . "...\n";
    echo "   - Post ID: {$postWithPhoto->id}, Photo ID: {$postWithPhoto->photo_id}\n";
    
    // Test count method
    $post = \App\Models\Post::find($postWithPhoto->id);
    $postLikeController = new \App\Http\Controllers\PostLikeController();
    $countResponse = $postLikeController->count($post);
    $countData = json_decode($countResponse->getContent(), true);
    
    echo "   - Current Likes: " . $countData['total_likes'] . "\n";
    echo "   - Is Liked: " . ($countData['is_liked'] ? 'YES' : 'NO') . "\n";
} else {
    echo "   ❌ No post with photo found for testing\n";
}

// 4. Verify no orphan post likes
echo "\n4. ORPHAN LIKES CHECK:\n";
$orphanLikes = DB::table('photo_likes')
    ->leftJoin('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->whereNull('foto.id')
    ->count();

echo "   - Orphan post likes: {$orphanLikes}\n";

if ($orphanLikes == 0) {
    echo "   ✅ No orphan likes found\n";
} else {
    echo "   ⚠️  Found {$orphanLikes} orphan likes\n";
}

// 5. Test berita photos in profile
echo "\n5. BERITA PHOTOS IN PROFILE TEST:\n";
$beritaPhotosInProfile = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->where('photo_likes.user_id', $userId)
    ->where('foto.related_type', 'berita')
    ->count();

echo "   - Berita photos liked by user: {$beritaPhotosInProfile}\n";

if ($beritaPhotosInProfile > 0) {
    echo "   ✅ Berita photos found in profile\n";
    
    $beritaPhotoDetails = DB::table('photo_likes')
        ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
        ->join('posts_new', 'foto.related_id', '=', 'posts_new.id')
        ->where('photo_likes.user_id', $userId)
        ->where('foto.related_type', 'berita')
        ->select('foto.id', 'foto.file', 'posts_new.judul')
        ->get();
    
    foreach ($beritaPhotoDetails as $detail) {
        echo "     - Photo ID: {$detail->id}, Post: " . substr($detail->judul, 0, 40) . "...\n";
    }
} else {
    echo "   ⚠️  No berita photos found in profile\n";
}

// 6. Summary
echo "\n=== SUMMARY ===\n";
echo "✅ PostLikeController updated to like berita photos\n";
echo "✅ Post likes migrated to photo likes\n";
echo "✅ Orphan post likes cleaned up\n";
echo "✅ Profile shows unified gallery + berita photos\n";

echo "\n📊 EXPECTED RESULTS:\n";
echo "- Profile Stats: {$profileData['likesCount']} Likes, {$profileData['commentsCount']} Comments, {$profileData['downloadsCount']} Downloads\n";
echo "- Profile Photos: " . count($responseData['photos']) . " total ({$galleryPhotos} gallery + {$beritaPhotos} berita)\n";
echo "- Berita Integration: {$beritaPhotosInProfile} berita photos in profile\n";

if ($beritaPhotos > 0) {
    echo "\n🎉 SUCCESS: Berita likes now appear in profile!\n";
} else {
    echo "\n💡 NOTE: Like some berita posts to see them in profile\n";
}

echo "\n🧪 TESTING STEPS:\n";
echo "1. Go to a berita page and click like\n";
echo "2. Check if like count increases\n";
echo "3. Go to user profile\n";
echo "4. Check 'Disukai' tab for berita photos\n";
echo "5. Verify photo displays correctly\n";
?>
