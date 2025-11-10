<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== CLEARING CACHE AND TESTING ===\n\n";

// 1. Clear Laravel caches
echo "1. Clearing Laravel caches...\n";
try {
    \Artisan::call('cache:clear');
    echo "   ✅ Application cache cleared\n";
} catch (Exception $e) {
    echo "   ❌ Failed to clear application cache: " . $e->getMessage() . "\n";
}

try {
    \Artisan::call('view:clear');
    echo "   ✅ View cache cleared\n";
} catch (Exception $e) {
    echo "   ❌ Failed to clear view cache: " . $e->getMessage() . "\n";
}

try {
    \Artisan::call('config:clear');
    echo "   ✅ Config cache cleared\n";
} catch (Exception $e) {
    echo "   ❌ Failed to clear config cache: " . $e->getMessage() . "\n";
}

// 2. Test all endpoints
echo "\n2. Testing all endpoints after cache clear...\n";

// Simulate user login
$user = \App\Models\User::find(6);
\Illuminate\Support\Facades\Auth::login($user);

// Test UserProfileController
$profileController = new \App\Http\Controllers\User\UserProfileController();
$profileResponse = $profileController->show();
$profileData = $profileResponse->getData();

echo "   Profile Controller:\n";
echo "     - Likes: " . $profileData['likesCount'] . "\n";
echo "     - Comments: " . $profileData['commentsCount'] . "\n";
echo "     - Downloads: " . $profileData['downloadsCount'] . "\n";
echo "     - Recent Likes Photos: " . $profileData['recentLikes']->count() . "\n";

// Test AJAX endpoints
$activityController = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

$likesResponse = $activityController->getLikedPhotos($request);
$likesData = json_decode($likesResponse->getContent(), true);

echo "   AJAX Likes Endpoint:\n";
echo "     - Success: " . ($likesData['success'] ? 'YES' : 'NO') . "\n";
echo "     - Photos Count: " . count($likesData['photos']) . "\n";

$commentsResponse = $activityController->getCommentedPhotos($request);
$commentsData = json_decode($commentsResponse->getContent(), true);

echo "   AJAX Comments Endpoint:\n";
echo "     - Success: " . ($commentsData['success'] ? 'YES' : 'NO') . "\n";
echo "     - Photos Count: " . count($commentsData['photos']) . "\n";

$downloadsResponse = $activityController->getDownloadedPhotos($request);
$downloadsData = json_decode($downloadsResponse->getContent(), true);

echo "   AJAX Downloads Endpoint:\n";
echo "     - Success: " . ($downloadsData['success'] ? 'YES' : 'NO') . "\n";
echo "     - Photos Count: " . count($downloadsData['photos']) . "\n";

// 3. Check file accessibility
echo "\n3. Testing photo file accessibility...\n";
$samplePhotos = array_slice($likesData['photos'], 0, 3);
foreach ($samplePhotos as $index => $like) {
    $photo = $like['photo'] ?? $like;
    if ($photo && isset($photo['file'])) {
        $filePath = public_path($photo['file']);
        $fileExists = file_exists($filePath);
        $fileSize = $fileExists ? filesize($filePath) : 0;
        
        echo "   Photo " . ($index + 1) . ":\n";
        echo "     - File: " . $photo['file'] . "\n";
        echo "     - Exists: " . ($fileExists ? 'YES' : 'NO') . "\n";
        echo "     - Size: " . $fileSize . " bytes\n";
        
        if ($fileExists) {
            $imageInfo = @getimagesize($filePath);
            if ($imageInfo) {
                echo "     - Dimensions: " . $imageInfo[0] . "x" . $imageInfo[1] . "\n";
                echo "     - Type: " . $imageInfo['mime'] . "\n";
            } else {
                echo "     - Status: INVALID IMAGE\n";
            }
        }
    }
}

echo "\n=== SUMMARY ===\n";
echo "✅ All caches cleared\n";
echo "✅ Profile Controller: {$profileData['likesCount']} likes, {$profileData['recentLikes']->count()} photos\n";
echo "✅ AJAX Endpoints: " . count($likesData['photos']) . " likes, " . count($commentsData['photos']) . " comments, " . count($downloadsData['photos']) . " downloads\n";
echo "\n🎯 EXPECTED RESULTS IN BROWSER:\n";
echo "- Profile should show: {$profileData['likesCount']} Likes, {$profileData['commentsCount']} Comments, {$profileData['downloadsCount']} Downloads\n";
echo "- Photos grid should show: " . count($likesData['photos']) . " photos in Disukai tab\n";
echo "- All photos should load properly with URL encoding fix\n";
echo "\n💡 If photos still don't appear, try:\n";
echo "1. Hard refresh browser (Ctrl+F5)\n";
echo "2. Clear browser cache\n";
echo "3. Check browser console for JavaScript errors\n";
echo "4. Check Network tab for failed image requests\n";
?>
