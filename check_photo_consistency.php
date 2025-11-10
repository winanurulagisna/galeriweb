<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CHECKING PHOTO CONSISTENCY ===\n\n";

// 1. Cek total foto di database
$totalPhotos = DB::table('foto')->count();
echo "1. Total foto di database: {$totalPhotos}\n";

// 2. Cek foto dengan galeri aktif
$photosWithActiveGallery = DB::table('foto')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->whereIn('galery.status', ['active', 'published'])
    ->count();
echo "2. Foto dengan galeri aktif: {$photosWithActiveGallery}\n";

// 3. Cek foto yang ada file fisiknya
$photosWithExistingFiles = 0;
$photos = DB::table('foto')->select('id', 'file')->get();
foreach ($photos as $photo) {
    $filePath = public_path($photo->file);
    if (file_exists($filePath)) {
        $photosWithExistingFiles++;
    }
}
echo "3. Foto dengan file fisik yang ada: {$photosWithExistingFiles}\n";

// 4. Cek total likes
$totalLikes = DB::table('photo_likes')->count();
echo "4. Total likes di database: {$totalLikes}\n";

// 5. Cek likes untuk foto yang masih ada
$likesForExistingPhotos = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->count();
echo "5. Likes untuk foto yang masih ada: {$likesForExistingPhotos}\n";

// 6. Cek likes untuk foto dengan galeri aktif
$likesForActivePhotos = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->whereIn('galery.status', ['active', 'published'])
    ->count();
echo "6. Likes untuk foto dengan galeri aktif: {$likesForActivePhotos}\n";

// 7. Cek user tertentu (user_id = 1, asumsi user wina)
$userLikes = DB::table('photo_likes')
    ->where('user_id', 1)
    ->count();
echo "7. Total likes user ID 1: {$userLikes}\n";

$userLikesActive = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', 1)
    ->whereIn('galery.status', ['active', 'published'])
    ->count();
echo "8. Likes user ID 1 untuk foto dengan galeri aktif: {$userLikesActive}\n";

// 9. Cek foto yang dilike user tapi tidak muncul di profil
$userLikedPhotos = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', 1)
    ->select('foto.id', 'foto.file', 'foto.judul', 'galery.status', 'galery.title')
    ->get();

echo "\n9. Detail foto yang dilike user ID 1:\n";
foreach ($userLikedPhotos as $photo) {
    $fileExists = file_exists(public_path($photo->file)) ? 'YES' : 'NO';
    $galleryStatus = $photo->status ?? 'NULL';
    echo "   - ID: {$photo->id}, File: {$photo->file}, Exists: {$fileExists}, Gallery: {$photo->title}, Status: {$galleryStatus}\n";
}

// 10. Cek galeri yang tidak aktif tapi punya foto yang dilike
$inactiveGalleriesWithLikes = DB::table('galery')
    ->leftJoin('foto', 'galery.id', '=', 'foto.galery_id')
    ->leftJoin('photo_likes', 'foto.id', '=', 'photo_likes.photo_id')
    ->where('galery.status', '!=', 'active')
    ->where('galery.status', '!=', 'published')
    ->whereNotNull('photo_likes.id')
    ->select('galery.id', 'galery.title', 'galery.status', DB::raw('COUNT(photo_likes.id) as likes_count'))
    ->groupBy('galery.id', 'galery.title', 'galery.status')
    ->get();

echo "\n10. Galeri tidak aktif yang punya likes:\n";
foreach ($inactiveGalleriesWithLikes as $gallery) {
    echo "   - Gallery ID: {$gallery->id}, Title: {$gallery->title}, Status: {$gallery->status}, Likes: {$gallery->likes_count}\n";
}

echo "\n=== RECOMMENDATIONS ===\n";

if ($totalLikes != $likesForActivePhotos) {
    echo "⚠️  Ada ketidaksesuaian antara total likes ({$totalLikes}) dan likes untuk foto aktif ({$likesForActivePhotos})\n";
    echo "   Solusi: Aktifkan galeri yang tidak aktif atau bersihkan data orphan\n";
}

if ($totalPhotos != $photosWithExistingFiles) {
    echo "⚠️  Ada foto di database yang file fisiknya tidak ada\n";
    echo "   Solusi: Hapus record foto yang file-nya hilang\n";
}

if ($userLikes != $userLikesActive) {
    echo "⚠️  User memiliki likes untuk foto dengan galeri tidak aktif\n";
    echo "   Solusi: Aktifkan galeri atau update status galeri\n";
}

echo "\n=== SUGGESTED FIXES ===\n";
echo "1. Jalankan: php artisan photo:clean-orphan-data\n";
echo "2. Update status galeri yang seharusnya aktif\n";
echo "3. Hapus foto yang file fisiknya tidak ada\n";
echo "4. Sinkronkan ulang data admin-public\n";
?>
