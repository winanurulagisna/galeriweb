<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECKING WINA USER PROFILE DATA ===\n\n";

$userId = 6; // User wina

// 1. User info
$user = DB::table('users')->where('id', $userId)->first();
echo "1. User Info:\n";
echo "   - ID: {$user->id}\n";
echo "   - Name: {$user->name}\n";
echo "   - Email: {$user->email}\n";

// 2. Likes count (seperti di UserProfileController)
$likesCount = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->whereIn('galery.status', ['active', 'published'])
    ->count();
echo "\n2. Likes count (with active gallery filter): {$likesCount}\n";

// 3. Comments count
$commentsCount = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->whereIn('galery.status', ['active', 'published'])
    ->count();
echo "3. Comments count (approved + active gallery): {$commentsCount}\n";

// 4. Downloads count
$downloadsCount = DB::table('photo_downloads')
    ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_downloads.user_id', $userId)
    ->whereIn('galery.status', ['active', 'published'])
    ->count();
echo "4. Downloads count (with active gallery filter): {$downloadsCount}\n";

// 5. Recent liked photos untuk profil
$recentLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->whereIn('galery.status', ['active', 'published'])
    ->select('foto.id', 'foto.file', 'foto.judul', 'galery.title as gallery_title', 'photo_likes.created_at')
    ->orderBy('photo_likes.created_at', 'desc')
    ->limit(12)
    ->get();

echo "\n5. Recent liked photos (for profile display):\n";
foreach ($recentLikes as $photo) {
    $fileExists = file_exists(public_path($photo->file)) ? 'YES' : 'NO';
    echo "   - ID: {$photo->id}, Title: " . substr($photo->judul, 0, 50) . "..., Gallery: {$photo->gallery_title}, File exists: {$fileExists}\n";
}

// 6. Cek apakah ada likes untuk foto dengan galeri tidak aktif
$inactiveLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->whereNotIn('galery.status', ['active', 'published'])
    ->count();
echo "\n6. Likes for photos with inactive galleries: {$inactiveLikes}\n";

// 7. Total likes tanpa filter galeri
$totalLikesNoFilter = DB::table('photo_likes')
    ->where('user_id', $userId)
    ->count();
echo "7. Total likes (no gallery filter): {$totalLikesNoFilter}\n";

// 8. Cek foto yang tidak memiliki file fisik
$photosWithoutFiles = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->where('photo_likes.user_id', $userId)
    ->select('foto.id', 'foto.file', 'foto.judul')
    ->get()
    ->filter(function($photo) {
        return !file_exists(public_path($photo->file));
    });

echo "\n8. Liked photos without physical files: " . $photosWithoutFiles->count() . "\n";
foreach ($photosWithoutFiles as $photo) {
    echo "   - ID: {$photo->id}, File: {$photo->file}, Title: " . substr($photo->judul, 0, 30) . "...\n";
}

echo "\n=== DIAGNOSIS ===\n";
echo "Expected profile stats: Likes: {$likesCount}, Comments: {$commentsCount}, Downloads: {$downloadsCount}\n";
echo "Expected photos in profile: " . $recentLikes->count() . " photos\n";

if ($likesCount != $totalLikesNoFilter) {
    echo "\n⚠️  ISSUE FOUND: Ada {$inactiveLikes} likes untuk foto dengan galeri tidak aktif\n";
    echo "   Ini menyebabkan ketidaksesuaian antara total likes dan yang ditampilkan di profil\n";
}

if ($photosWithoutFiles->count() > 0) {
    echo "\n⚠️  ISSUE FOUND: Ada " . $photosWithoutFiles->count() . " foto yang dilike tapi file fisiknya tidak ada\n";
}

echo "\n=== SOLUTION ===\n";
echo "1. Aktifkan galeri yang seharusnya aktif\n";
echo "2. Atau bersihkan likes untuk galeri yang memang harus tidak aktif\n";
echo "3. Hapus foto yang file fisiknya tidak ada\n";
?>
