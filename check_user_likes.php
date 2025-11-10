<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECKING USER LIKES DATA ===\n\n";

// 1. Cek semua user yang ada
$users = DB::table('users')->select('id', 'name', 'email')->get();
echo "1. Users in database:\n";
foreach ($users as $user) {
    echo "   - ID: {$user->id}, Name: {$user->name}, Email: {$user->email}\n";
}

// 2. Cek likes per user
echo "\n2. Likes per user:\n";
$likesPerUser = DB::table('photo_likes')
    ->select('user_id', DB::raw('COUNT(*) as likes_count'))
    ->whereNotNull('user_id')
    ->groupBy('user_id')
    ->get();

foreach ($likesPerUser as $userLike) {
    $user = DB::table('users')->where('id', $userLike->user_id)->first();
    $userName = $user ? $user->name : 'Unknown';
    echo "   - User ID: {$userLike->user_id} ({$userName}): {$userLike->likes_count} likes\n";
}

// 3. Cek likes tanpa user_id (guest likes)
$guestLikes = DB::table('photo_likes')
    ->whereNull('user_id')
    ->count();
echo "\n3. Guest likes (no user_id): {$guestLikes}\n";

// 4. Cek user dengan email yang mengandung 'wina'
$winaUsers = DB::table('users')
    ->where('email', 'like', '%wina%')
    ->orWhere('name', 'like', '%wina%')
    ->get();

echo "\n4. Users with 'wina' in name/email:\n";
foreach ($winaUsers as $user) {
    $likesCount = DB::table('photo_likes')
        ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
        ->join('galery', 'foto.galery_id', '=', 'galery.id')
        ->where('photo_likes.user_id', $user->id)
        ->whereIn('galery.status', ['active', 'published'])
        ->count();
    
    $commentsCount = DB::table('photo_comments')
        ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
        ->join('galery', 'foto.galery_id', '=', 'galery.id')
        ->where('photo_comments.user_id', $user->id)
        ->where('photo_comments.status', 'approved')
        ->whereIn('galery.status', ['active', 'published'])
        ->count();
    
    $downloadsCount = DB::table('photo_downloads')
        ->join('foto', 'photo_downloads.photo_id', '=', 'foto.id')
        ->join('galery', 'foto.galery_id', '=', 'galery.id')
        ->where('photo_downloads.user_id', $user->id)
        ->whereIn('galery.status', ['active', 'published'])
        ->count();
    
    echo "   - ID: {$user->id}, Name: {$user->name}, Email: {$user->email}\n";
    echo "     Likes: {$likesCount}, Comments: {$commentsCount}, Downloads: {$downloadsCount}\n";
}

// 5. Cek foto yang dilike oleh user wina (jika ada)
if (!empty($winaUsers)) {
    $winaUser = $winaUsers->first();
    echo "\n5. Photos liked by {$winaUser->name} (ID: {$winaUser->id}):\n";
    
    $likedPhotos = DB::table('photo_likes')
        ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
        ->join('galery', 'foto.galery_id', '=', 'galery.id')
        ->where('photo_likes.user_id', $winaUser->id)
        ->select('foto.id', 'foto.file', 'foto.judul', 'galery.title as gallery_title', 'galery.status')
        ->get();
    
    foreach ($likedPhotos as $photo) {
        $fileExists = file_exists(public_path($photo->file)) ? 'YES' : 'NO';
        echo "   - Photo ID: {$photo->id}, Title: {$photo->judul}, Gallery: {$photo->gallery_title}, Status: {$photo->status}, File exists: {$fileExists}\n";
    }
    
    if ($likedPhotos->isEmpty()) {
        echo "   No photos liked by this user.\n";
    }
}

// 6. Cek recent likes untuk debugging
echo "\n6. Recent 10 likes in database:\n";
$recentLikes = DB::table('photo_likes')
    ->leftJoin('users', 'photo_likes.user_id', '=', 'users.id')
    ->leftJoin('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->select('photo_likes.*', 'users.name as user_name', 'foto.judul as photo_title')
    ->orderBy('photo_likes.created_at', 'desc')
    ->limit(10)
    ->get();

foreach ($recentLikes as $like) {
    $userName = $like->user_name ?? 'Guest';
    $photoTitle = $like->photo_title ?? 'Unknown';
    echo "   - Like ID: {$like->id}, User: {$userName} (ID: {$like->user_id}), Photo: {$photoTitle}, Created: {$like->created_at}\n";
}

echo "\n=== ANALYSIS ===\n";
echo "Jika user di screenshot memiliki 10 likes tapi tidak muncul di query,\n";
echo "kemungkinan penyebabnya:\n";
echo "1. User yang login berbeda dengan yang dicek\n";
echo "2. Ada masalah dengan session authentication\n";
echo "3. Data likes tersimpan dengan user_id yang salah\n";
echo "4. Ada cache yang belum ter-refresh\n";
?>
