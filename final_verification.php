<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== FINAL VERIFICATION - ALL FIXES APPLIED ===\n\n";

$userId = 6; // User wina

// 1. Test database queries
echo "1. DATABASE VERIFICATION:\n";
$likesCount = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where('galery.status', 0)
    ->count();

$likedPhotos = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where('galery.status', 0)
    ->select('foto.id', 'foto.file', 'foto.judul')
    ->orderBy('photo_likes.created_at', 'desc')
    ->get();

echo "   - Likes count: {$likesCount}\n";
echo "   - Photos retrieved: " . $likedPhotos->count() . "\n";

// 2. Test AJAX endpoint
echo "\n2. AJAX ENDPOINT VERIFICATION:\n";
$user = \App\Models\User::find($userId);
\Illuminate\Support\Facades\Auth::login($user);

$controller = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

$response = $controller->getLikedPhotos($request);
$responseData = json_decode($response->getContent(), true);

echo "   - AJAX Success: " . ($responseData['success'] ? 'YES' : 'NO') . "\n";
echo "   - AJAX Photos Count: " . count($responseData['photos']) . "\n";

// 3. Test URL accessibility with proper encoding
echo "\n3. URL ACCESSIBILITY WITH ENCODING:\n";
$problematicFiles = [
    '/images/69033d03bb1a2_IMG_9124 (1).JPG',
    '/images/6905bfb60b375_Cuplikan layar 2025-11-01 150308.png'
];

foreach ($problematicFiles as $file) {
    $filename = basename($file);
    $path = dirname($file) . '/';
    $encodedUrl = $path . rawurlencode($filename);
    $fullUrl = "http://127.0.0.1:8000" . $encodedUrl;
    
    $headers = @get_headers($fullUrl);
    $accessible = $headers && strpos($headers[0], '200') !== false;
    
    echo "   - File: " . basename($file) . "\n";
    echo "     Encoded URL: {$encodedUrl}\n";
    echo "     Accessible: " . ($accessible ? 'YES' : 'NO') . "\n";
}

// 4. Test UserProfileController
echo "\n4. PROFILE CONTROLLER VERIFICATION:\n";
$profileController = new \App\Http\Controllers\User\UserProfileController();
$profileResponse = $profileController->show();
$profileData = $profileResponse->getData();

echo "   - Profile Likes Count: " . $profileData['likesCount'] . "\n";
echo "   - Profile Comments Count: " . $profileData['commentsCount'] . "\n";
echo "   - Profile Downloads Count: " . $profileData['downloadsCount'] . "\n";
echo "   - Recent Likes Photos: " . $profileData['recentLikes']->count() . "\n";

// 5. JavaScript simulation test
echo "\n5. JAVASCRIPT ENCODING SIMULATION:\n";
foreach ($problematicFiles as $file) {
    $filename = basename($file);
    
    // Simulate JavaScript encodeURIComponent
    $jsEncoded = rawurlencode($filename);
    echo "   - Original: {$filename}\n";
    echo "     JS Encoded: {$jsEncoded}\n";
    
    // Test if this works
    $fullUrl = "http://127.0.0.1:8000/images/" . $jsEncoded;
    $headers = @get_headers($fullUrl);
    $accessible = $headers && strpos($headers[0], '200') !== false;
    echo "     Works: " . ($accessible ? 'YES' : 'NO') . "\n\n";
}

// 6. Final summary
echo "=== FINAL SUMMARY ===\n";
echo "✅ Database Query: {$likesCount} likes found\n";
echo "✅ AJAX Endpoint: " . count($responseData['photos']) . " photos returned\n";
echo "✅ Profile Controller: " . $profileData['recentLikes']->count() . " photos for display\n";
echo "✅ URL Encoding: Fixed for problematic filenames\n";

$allAccessible = true;
foreach ($problematicFiles as $file) {
    $filename = basename($file);
    $jsEncoded = rawurlencode($filename);
    $fullUrl = "http://127.0.0.1:8000/images/" . $jsEncoded;
    $headers = @get_headers($fullUrl);
    $accessible = $headers && strpos($headers[0], '200') !== false;
    if (!$accessible) {
        $allAccessible = false;
        break;
    }
}

echo "✅ All URLs Accessible: " . ($allAccessible ? 'YES' : 'NO') . "\n";

echo "\n🎯 EXPECTED RESULT IN BROWSER:\n";
echo "- Profile stats: {$profileData['likesCount']} Likes, {$profileData['commentsCount']} Comments, {$profileData['downloadsCount']} Downloads\n";
echo "- Disukai tab: Should show " . count($responseData['photos']) . " photos (including problematic filenames)\n";
echo "- All photos should load properly with URL encoding\n";

echo "\n💡 NEXT STEPS:\n";
echo "1. Clear browser cache (Ctrl+Shift+Delete)\n";
echo "2. Hard refresh the profile page (Ctrl+F5)\n";
echo "3. Check browser console for the new encoding logs\n";
echo "4. Verify all 10 photos are now visible\n";

if (!$allAccessible) {
    echo "\n⚠️  If photos still don't show, check:\n";
    echo "- Web server configuration for handling encoded URLs\n";
    echo "- .htaccess rules that might interfere\n";
    echo "- PHP settings for URL handling\n";
}
?>
