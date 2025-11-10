<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== FIXING GALLERY STATUS (INTEGER SYSTEM) ===\n\n";

echo "Status mapping:\n";
echo "0 = active/published (should be visible in public)\n";
echo "1 = inactive/draft (should be hidden from public)\n\n";

// 1. Cek semua galeri dan statusnya
$galleries = DB::table('galery')
    ->select('id', 'title', 'status', 'category')
    ->orderBy('id')
    ->get();

echo "1. Current gallery status:\n";
foreach ($galleries as $gallery) {
    $photosCount = DB::table('foto')->where('galery_id', $gallery->id)->count();
    $statusText = $gallery->status == 0 ? 'ACTIVE' : 'INACTIVE';
    echo "   - ID: {$gallery->id}, Title: {$gallery->title}, Status: {$gallery->status} ({$statusText}), Photos: {$photosCount}\n";
}

// 2. Update UserProfileController dan UserActivityController untuk menggunakan status integer
echo "\n2. Checking current filter logic...\n";

// Test current logic
$userId = 6;
$likesCountOld = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->whereIn('galery.status', ['active', 'published']) // OLD LOGIC (WRONG)
    ->count();

$likesCountNew = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where('galery.status', 0) // NEW LOGIC (CORRECT)
    ->count();

echo "   - Likes with old logic (string status): {$likesCountOld}\n";
echo "   - Likes with new logic (integer status): {$likesCountNew}\n";

// 3. Test comments
$commentsCountOld = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->whereIn('galery.status', ['active', 'published']) // OLD LOGIC
    ->count();

$commentsCountNew = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->where('galery.status', 0) // NEW LOGIC
    ->count();

echo "   - Comments with old logic: {$commentsCountOld}\n";
echo "   - Comments with new logic: {$commentsCountNew}\n";

// 4. Test downloads
$downloadsCountOld = DB::table('photo_downloads')
    ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_downloads.user_id', $userId)
    ->whereIn('galery.status', ['active', 'published']) // OLD LOGIC
    ->count();

$downloadsCountNew = DB::table('photo_downloads')
    ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_downloads.user_id', $userId)
    ->where('galery.status', 0) // NEW LOGIC
    ->count();

echo "   - Downloads with old logic: {$downloadsCountOld}\n";
echo "   - Downloads with new logic: {$downloadsCountNew}\n";

echo "\n=== DIAGNOSIS ===\n";
echo "The issue is that the system uses integer status (0 = active) but the code filters for string status ('active', 'published').\n";
echo "This causes a mismatch where:\n";
echo "- Total interactions exist in database\n";
echo "- But filtered queries return 0 because status doesn't match\n";
echo "- Frontend shows empty because no data passes the filter\n\n";

echo "SOLUTION: Update all queries to use integer status (0) instead of string status.\n";
echo "Expected results after fix:\n";
echo "- Likes: {$likesCountNew}\n";
echo "- Comments: {$commentsCountNew}\n";
echo "- Downloads: {$downloadsCountNew}\n";
?>
