<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== DEBUGGING BERITA LIKES ISSUE ===\n\n";

$userId = 6; // User wina

// 1. Cek likes di tabel photo_likes
echo "1. CHECKING PHOTO_LIKES TABLE:\n";
$allLikes = DB::table('photo_likes')
    ->where('user_id', $userId)
    ->select('id', 'photo_id', 'user_id', 'created_at')
    ->orderBy('created_at', 'desc')
    ->get();

echo "Total likes by user: " . $allLikes->count() . "\n";
foreach ($allLikes as $like) {
    echo "   - Like ID: {$like->id}, Photo/Post ID: {$like->photo_id}, Created: {$like->created_at}\n";
}

// 2. Cek mana yang foto dan mana yang post
echo "\n2. SEPARATING PHOTO LIKES vs POST LIKES:\n";
$photoLikes = [];
$postLikes = [];

foreach ($allLikes as $like) {
    // Cek apakah photo_id ada di tabel foto
    $isPhoto = DB::table('foto')->where('id', $like->photo_id)->exists();
    
    if ($isPhoto) {
        $photoLikes[] = $like;
    } else {
        // Cek apakah photo_id ada di tabel posts_new
        $isPost = DB::table('posts_new')->where('id', $like->photo_id)->exists();
        if ($isPost) {
            $postLikes[] = $like;
        }
    }
}

echo "Photo likes: " . count($photoLikes) . "\n";
foreach ($photoLikes as $like) {
    $photo = DB::table('foto')->where('id', $like->photo_id)->first();
    echo "   - Photo ID: {$like->photo_id}, File: " . ($photo->file ?? 'N/A') . "\n";
}

echo "\nPost likes: " . count($postLikes) . "\n";
foreach ($postLikes as $like) {
    $post = DB::table('posts_new')->where('id', $like->photo_id)->first();
    echo "   - Post ID: {$like->photo_id}, Title: " . substr($post->judul ?? 'N/A', 0, 50) . "...\n";
}

// 3. Cek query profile saat ini
echo "\n3. TESTING CURRENT PROFILE QUERY:\n";
$currentProfileQuery = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->count();

echo "Current profile query result: {$currentProfileQuery} likes\n";

// 4. Cek foto berita yang ada
echo "\n4. CHECKING BERITA PHOTOS:\n";
$beritaPhotos = DB::table('foto')
    ->where('related_type', 'berita')
    ->select('id', 'file', 'judul', 'related_id')
    ->get();

echo "Total berita photos: " . $beritaPhotos->count() . "\n";
foreach ($beritaPhotos as $photo) {
    $likesCount = DB::table('photo_likes')
        ->where('photo_id', $photo->id)
        ->where('user_id', $userId)
        ->count();
    echo "   - Photo ID: {$photo->id}, Related Post: {$photo->related_id}, Likes: {$likesCount}\n";
}

// 5. Cek posts yang punya foto
echo "\n5. CHECKING POSTS WITH PHOTOS:\n";
$postsWithPhotos = DB::table('posts_new')
    ->join('foto', function($join) {
        $join->on('posts_new.id', '=', 'foto.related_id')
             ->where('foto.related_type', '=', 'berita');
    })
    ->select('posts_new.id', 'posts_new.judul', 'foto.id as photo_id', 'foto.file')
    ->get();

echo "Posts with photos: " . $postsWithPhotos->count() . "\n";
foreach ($postsWithPhotos as $post) {
    $photoLikesCount = DB::table('photo_likes')
        ->where('photo_id', $post->photo_id)
        ->where('user_id', $userId)
        ->count();
    
    $postLikesCount = DB::table('photo_likes')
        ->where('photo_id', $post->id)
        ->where('user_id', $userId)
        ->count();
    
    echo "   - Post ID: {$post->id}, Photo ID: {$post->photo_id}\n";
    echo "     Title: " . substr($post->judul, 0, 50) . "...\n";
    echo "     Photo Likes: {$photoLikesCount}, Post Likes: {$postLikesCount}\n";
}

// 6. Diagnosis masalah
echo "\n=== DIAGNOSIS ===\n";
if (count($postLikes) > 0) {
    echo "❌ MASALAH DITEMUKAN:\n";
    echo "   - Ada " . count($postLikes) . " likes untuk POST (bukan foto)\n";
    echo "   - PostLikeController menyimpan post_id di kolom photo_id\n";
    echo "   - Profile query hanya mencari photo_id yang ada di tabel foto\n";
    echo "   - Akibatnya likes berita tidak muncul di profile\n";
    
    echo "\n💡 SOLUSI:\n";
    echo "1. Ubah PostLikeController untuk like foto berita (bukan post)\n";
    echo "2. Atau update profile query untuk include post likes\n";
    echo "3. Atau migrate post likes ke photo likes\n";
} else {
    echo "✅ Tidak ada masalah dengan post likes\n";
}

// 7. Test solusi
echo "\n7. TESTING SOLUTION - LIKE BERITA PHOTOS INSTEAD OF POSTS:\n";
foreach ($postsWithPhotos->take(2) as $post) {
    echo "   Testing post: {$post->judul}\n";
    echo "   - Post ID: {$post->id}, Photo ID: {$post->photo_id}\n";
    
    // Cek apakah sudah ada like untuk foto ini
    $existingPhotoLike = DB::table('photo_likes')
        ->where('photo_id', $post->photo_id)
        ->where('user_id', $userId)
        ->exists();
    
    echo "   - Photo already liked: " . ($existingPhotoLike ? 'YES' : 'NO') . "\n";
    
    if (!$existingPhotoLike) {
        echo "   - Creating sample photo like...\n";
        DB::table('photo_likes')->insert([
            'photo_id' => $post->photo_id, // Like foto, bukan post
            'user_id' => $userId,
            'session_id' => 'berita_photo_like_test',
            'ip' => '127.0.0.1',
            'user_agent' => 'Berita Photo Like Test',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "   ✅ Photo like created\n";
    }
}

// 8. Test profile query setelah perbaikan
echo "\n8. TESTING PROFILE QUERY AFTER FIX:\n";
$newProfileQuery = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->count();

echo "New profile query result: {$newProfileQuery} likes\n";
echo "Improvement: +" . ($newProfileQuery - $currentProfileQuery) . " likes\n";

echo "\n=== RECOMMENDATIONS ===\n";
echo "1. Update PostLikeController to like berita photos instead of posts\n";
echo "2. Update berita display to show photo like buttons\n";
echo "3. Migrate existing post likes to photo likes if needed\n";
echo "4. Test profile display after changes\n";
?>
