<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\User\UserProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

echo "=== TESTING PROFILE CONTROLLER DIRECTLY ===\n\n";

// Simulate user login (user wina, ID: 6)
$user = \App\Models\User::find(6);
Auth::login($user);

echo "1. Logged in as: {$user->name} (ID: {$user->id})\n\n";

// Test UserProfileController
$controller = new UserProfileController();

echo "2. Testing UserProfileController show method:\n";
try {
    $request = new Request();
    $response = $controller->show();
    
    // Extract data from view
    $viewData = $response->getData();
    
    echo "   - Likes Count: " . $viewData['likesCount'] . "\n";
    echo "   - Comments Count: " . $viewData['commentsCount'] . "\n";
    echo "   - Downloads Count: " . $viewData['downloadsCount'] . "\n";
    echo "   - Recent Likes: " . $viewData['recentLikes']->count() . " photos\n";
    echo "   - Recent Downloads: " . $viewData['recentDownloads']->count() . " photos\n";
    
    echo "\n3. Recent Likes Details:\n";
    foreach ($viewData['recentLikes'] as $index => $like) {
        $photo = $like->photo;
        if ($photo) {
            $title = substr($photo->judul, 0, 30);
            $gallery = $photo->gallery ? $photo->gallery->title : 'No Gallery';
            echo "   [{$index}] {$title}... (Gallery: {$gallery})\n";
        }
    }
    
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
    echo "   Trace: " . $e->getTraceAsString() . "\n";
}

echo "\n=== DIRECT DATABASE CHECK ===\n";

// Direct database check with current user
$userId = $user->id;

$directLikesCount = \DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where('galery.status', 0)
    ->count();

$directPhotos = \DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where('galery.status', 0)
    ->select('foto.id', 'foto.file', 'foto.judul', 'galery.title as gallery_title')
    ->orderBy('photo_likes.created_at', 'desc')
    ->get();

echo "4. Direct Database Results:\n";
echo "   - Direct Likes Count: {$directLikesCount}\n";
echo "   - Direct Photos Count: " . $directPhotos->count() . "\n";

echo "\n5. Direct Photos List:\n";
foreach ($directPhotos as $index => $photo) {
    $title = substr($photo->judul, 0, 30);
    $fileExists = file_exists(public_path($photo->file)) ? 'YES' : 'NO';
    echo "   [{$index}] {$title}... (File exists: {$fileExists})\n";
}

echo "\n=== CONCLUSION ===\n";
echo "If UserProfileController returns different results than direct database query,\n";
echo "there might be an issue with the Eloquent relationships or query logic.\n";
echo "If they match, the issue is likely in the frontend JavaScript or AJAX calls.\n";
?>
