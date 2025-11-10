<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== MIGRATING POST LIKES TO PHOTO LIKES ===\n\n";

// 1. Find post likes (likes where photo_id is actually a post_id)
echo "1. FINDING POST LIKES TO MIGRATE:\n";
$postLikes = DB::table('photo_likes')
    ->leftJoin('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->whereNull('foto.id') // photo_id tidak ada di tabel foto
    ->select('photo_likes.*')
    ->get();

echo "Found " . $postLikes->count() . " post likes to migrate:\n";

$migratedCount = 0;
$skippedCount = 0;

foreach ($postLikes as $postLike) {
    echo "\n   Processing like ID: {$postLike->id}, Post ID: {$postLike->photo_id}\n";
    
    // Cek apakah post_id ada di tabel posts_new
    $post = DB::table('posts_new')->where('id', $postLike->photo_id)->first();
    
    if (!$post) {
        echo "     ❌ Post ID {$postLike->photo_id} not found in posts_new table\n";
        $skippedCount++;
        continue;
    }
    
    echo "     Post: " . substr($post->judul, 0, 50) . "...\n";
    
    // Cari foto berita untuk post ini
    $beritaPhoto = DB::table('foto')
        ->where('related_type', 'berita')
        ->where('related_id', $postLike->photo_id)
        ->first();
    
    if (!$beritaPhoto) {
        echo "     ❌ No berita photo found for post ID {$postLike->photo_id}\n";
        $skippedCount++;
        continue;
    }
    
    echo "     Found berita photo ID: {$beritaPhoto->id}\n";
    
    // Cek apakah sudah ada like untuk foto ini dari user yang sama
    $existingPhotoLike = DB::table('photo_likes')
        ->where('photo_id', $beritaPhoto->id)
        ->where('user_id', $postLike->user_id)
        ->first();
    
    if ($existingPhotoLike) {
        echo "     ⏭️  Photo like already exists, deleting post like\n";
        DB::table('photo_likes')->where('id', $postLike->id)->delete();
        $migratedCount++;
        continue;
    }
    
    // Update post like menjadi photo like
    DB::table('photo_likes')
        ->where('id', $postLike->id)
        ->update([
            'photo_id' => $beritaPhoto->id,
            'updated_at' => now()
        ]);
    
    echo "     ✅ Migrated post like to photo like (Photo ID: {$beritaPhoto->id})\n";
    $migratedCount++;
}

// 2. Verify migration
echo "\n2. VERIFYING MIGRATION:\n";
$remainingPostLikes = DB::table('photo_likes')
    ->leftJoin('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->whereNull('foto.id')
    ->count();

echo "Remaining post likes: {$remainingPostLikes}\n";

// 3. Test profile query after migration
echo "\n3. TESTING PROFILE QUERY AFTER MIGRATION:\n";
$userId = 6; // User wina

$profileLikesCount = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->count();

echo "Profile likes count after migration: {$profileLikesCount}\n";

// 4. Test AJAX endpoint
echo "\n4. TESTING AJAX ENDPOINT AFTER MIGRATION:\n";
$user = \App\Models\User::find($userId);
\Illuminate\Support\Facades\Auth::login($user);

$controller = new \App\Http\Controllers\User\UserActivityController();
$request = new \Illuminate\Http\Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

$response = $controller->getLikedPhotos($request);
$responseData = json_decode($response->getContent(), true);

echo "AJAX endpoint result: " . count($responseData['photos']) . " photos\n";

$beritaPhotosInResponse = 0;
foreach ($responseData['photos'] as $item) {
    $photo = $item['photo'] ?? $item;
    if ($photo && isset($photo['related_type']) && $photo['related_type'] === 'berita') {
        $beritaPhotosInResponse++;
    }
}

echo "Berita photos in response: {$beritaPhotosInResponse}\n";

// 5. Summary
echo "\n=== MIGRATION SUMMARY ===\n";
echo "✅ Processed: " . $postLikes->count() . " post likes\n";
echo "✅ Migrated: {$migratedCount}\n";
echo "⏭️  Skipped: {$skippedCount}\n";
echo "❌ Remaining post likes: {$remainingPostLikes}\n";

if ($remainingPostLikes == 0) {
    echo "\n🎉 MIGRATION SUCCESSFUL!\n";
    echo "All post likes have been migrated to photo likes.\n";
    echo "Berita likes should now appear in user profiles.\n";
} else {
    echo "\n⚠️  MIGRATION INCOMPLETE\n";
    echo "Some post likes could not be migrated.\n";
    echo "Check the logs above for details.\n";
}

echo "\n💡 NEXT STEPS:\n";
echo "1. Test like functionality on berita pages\n";
echo "2. Check user profile for berita photos\n";
echo "3. Verify like counts are correct\n";
echo "4. Test unlike functionality\n";
?>
