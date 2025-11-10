<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== ANALYZING PHOTO RELATIONS STRUCTURE ===\n\n";

// 1. Cek struktur tabel foto
echo "1. FOTO TABLE STRUCTURE:\n";
$fotoColumns = DB::select("SHOW COLUMNS FROM foto");
foreach ($fotoColumns as $column) {
    echo "   - {$column->Field}: {$column->Type} " . ($column->Null == 'YES' ? '(nullable)' : '(not null)') . "\n";
}

// 2. Cek foto berdasarkan related_type
echo "\n2. PHOTOS BY RELATED_TYPE:\n";
$photosByType = DB::table('foto')
    ->select('related_type', DB::raw('COUNT(*) as count'))
    ->groupBy('related_type')
    ->get();

foreach ($photosByType as $type) {
    $relatedType = $type->related_type ?: 'NULL (gallery photos)';
    echo "   - {$relatedType}: {$type->count} photos\n";
}

// 3. Cek foto berita (related_type = 'berita')
echo "\n3. BERITA PHOTOS ANALYSIS:\n";
$beritaPhotos = DB::table('foto')
    ->where('related_type', 'berita')
    ->select('id', 'file', 'judul', 'related_id', 'galery_id')
    ->limit(5)
    ->get();

echo "Sample berita photos:\n";
foreach ($beritaPhotos as $photo) {
    echo "   - ID: {$photo->id}, Related ID: {$photo->related_id}, Gallery ID: {$photo->galery_id}\n";
    echo "     File: {$photo->file}\n";
    echo "     Title: " . substr($photo->judul, 0, 50) . "...\n";
}

// 4. Cek posts yang punya foto
echo "\n4. POSTS WITH PHOTOS:\n";
$postsWithPhotos = DB::table('posts_new')
    ->join('foto', function($join) {
        $join->on('posts_new.id', '=', 'foto.related_id')
             ->where('foto.related_type', '=', 'berita');
    })
    ->select('posts_new.id', 'posts_new.judul', 'posts_new.kategori_id', DB::raw('COUNT(foto.id) as photo_count'))
    ->groupBy('posts_new.id', 'posts_new.judul', 'posts_new.kategori_id')
    ->limit(5)
    ->get();

echo "Sample posts with photos:\n";
foreach ($postsWithPhotos as $post) {
    echo "   - Post ID: {$post->id}, Category: {$post->kategori_id}, Photos: {$post->photo_count}\n";
    echo "     Title: " . substr($post->judul, 0, 50) . "...\n";
}

// 5. Cek likes untuk foto berita
echo "\n5. LIKES FOR BERITA PHOTOS:\n";
$beritaLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->where('foto.related_type', 'berita')
    ->select('foto.related_id as post_id', DB::raw('COUNT(*) as likes_count'))
    ->groupBy('foto.related_id')
    ->limit(5)
    ->get();

echo "Likes for berita photos:\n";
foreach ($beritaLikes as $like) {
    echo "   - Post ID: {$like->post_id}, Likes: {$like->likes_count}\n";
}

// 6. Cek apakah ada likes langsung ke posts (menggunakan PostLike)
echo "\n6. DIRECT POST LIKES (PostLike model):\n";
$directPostLikes = DB::table('photo_likes')
    ->leftJoin('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->whereNull('foto.id') // Tidak ada foto dengan ID ini, berarti ini post like
    ->select('photo_likes.photo_id as post_id', DB::raw('COUNT(*) as likes_count'))
    ->groupBy('photo_likes.photo_id')
    ->limit(5)
    ->get();

echo "Direct post likes:\n";
foreach ($directPostLikes as $like) {
    echo "   - Post ID: {$like->post_id}, Likes: {$like->likes_count}\n";
}

// 7. Cek HEIC photos
echo "\n7. HEIC PHOTOS ANALYSIS:\n";
$heicPhotos = DB::table('foto')
    ->where('file', 'LIKE', '%.heic')
    ->orWhere('file', 'LIKE', '%.heif')
    ->orWhere('file', 'LIKE', '%.HEIC')
    ->orWhere('file', 'LIKE', '%.HEIF')
    ->select('id', 'file', 'related_type', 'related_id', 'galery_id')
    ->get();

echo "HEIC photos found: " . $heicPhotos->count() . "\n";
foreach ($heicPhotos as $photo) {
    $type = $photo->related_type ?: 'gallery';
    echo "   - ID: {$photo->id}, Type: {$type}, File: " . basename($photo->file) . "\n";
}

// 8. Cek user interactions dengan foto berita
echo "\n8. USER INTERACTIONS WITH BERITA PHOTOS:\n";
$userId = 6; // User wina

$beritaInteractions = DB::table('foto')
    ->where('related_type', 'berita')
    ->leftJoin('photo_likes', function($join) use ($userId) {
        $join->on('foto.id', '=', 'photo_likes.photo_id')
             ->where('photo_likes.user_id', '=', $userId);
    })
    ->leftJoin('photo_comments', function($join) use ($userId) {
        $join->on('foto.id', '=', 'photo_comments.photo_id')
             ->where('photo_comments.user_id', '=', $userId);
    })
    ->leftJoin('photo_downloads', function($join) use ($userId) {
        $join->on('foto.id', '=', 'photo_downloads.photo_id')
             ->where('photo_downloads.user_id', '=', $userId);
    })
    ->select('foto.id', 'foto.related_id as post_id', 
             DB::raw('COUNT(DISTINCT photo_likes.id) as likes'),
             DB::raw('COUNT(DISTINCT photo_comments.id) as comments'),
             DB::raw('COUNT(DISTINCT photo_downloads.id) as downloads'))
    ->groupBy('foto.id', 'foto.related_id')
    ->having(DB::raw('COUNT(DISTINCT photo_likes.id) + COUNT(DISTINCT photo_comments.id) + COUNT(DISTINCT photo_downloads.id)'), '>', 0)
    ->get();

echo "User interactions with berita photos:\n";
foreach ($beritaInteractions as $interaction) {
    echo "   - Photo ID: {$interaction->id}, Post ID: {$interaction->post_id}\n";
    echo "     Likes: {$interaction->likes}, Comments: {$interaction->comments}, Downloads: {$interaction->downloads}\n";
}

echo "\n=== RECOMMENDATIONS ===\n";
echo "1. Unify photo handling: Both gallery and berita photos should use same like/comment/download system\n";
echo "2. HEIC support: Ensure all HEIC photos display without conversion\n";
echo "3. Profile integration: Include berita photo interactions in user profile\n";
echo "4. Consistent relations: Use foto table as single source for all photo interactions\n";
?>
