<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== FIXING GALLERY STATUS ===\n\n";

// 1. Cek semua galeri dan statusnya
$galleries = DB::table('galery')
    ->select('id', 'title', 'status', 'category')
    ->orderBy('id')
    ->get();

echo "1. Current gallery status:\n";
foreach ($galleries as $gallery) {
    $photosCount = DB::table('foto')->where('galery_id', $gallery->id)->count();
    echo "   - ID: {$gallery->id}, Title: {$gallery->title}, Status: {$gallery->status}, Category: {$gallery->category}, Photos: {$photosCount}\n";
}

// 2. Cek galeri yang punya foto tapi statusnya bukan active/published
$inactiveGalleriesWithPhotos = DB::table('galery')
    ->join('foto', 'galery.id', '=', 'foto.galery_id')
    ->whereNotIn('galery.status', ['active', 'published'])
    ->select('galery.id', 'galery.title', 'galery.status', DB::raw('COUNT(foto.id) as photos_count'))
    ->groupBy('galery.id', 'galery.title', 'galery.status')
    ->get();

echo "\n2. Inactive galleries with photos:\n";
foreach ($inactiveGalleriesWithPhotos as $gallery) {
    echo "   - ID: {$gallery->id}, Title: {$gallery->title}, Status: {$gallery->status}, Photos: {$gallery->photos_count}\n";
}

// 3. Cek galeri yang punya interaksi user (likes, comments, downloads)
$galleriesWithInteractions = DB::table('galery')
    ->leftJoin('foto', 'galery.id', '=', 'foto.galery_id')
    ->leftJoin('photo_likes', 'foto.id', '=', 'photo_likes.photo_id')
    ->leftJoin('photo_comments', 'foto.id', '=', 'photo_comments.photo_id')
    ->leftJoin('photo_downloads', 'foto.id', '=', 'photo_downloads.photo_id')
    ->whereNotIn('galery.status', ['active', 'published'])
    ->whereNotNull('photo_likes.id')
    ->orWhereNotNull('photo_comments.id')
    ->orWhereNotNull('photo_downloads.id')
    ->select('galery.id', 'galery.title', 'galery.status', 
             DB::raw('COUNT(DISTINCT photo_likes.id) as likes_count'),
             DB::raw('COUNT(DISTINCT photo_comments.id) as comments_count'),
             DB::raw('COUNT(DISTINCT photo_downloads.id) as downloads_count'))
    ->groupBy('galery.id', 'galery.title', 'galery.status')
    ->get();

echo "\n3. Inactive galleries with user interactions:\n";
foreach ($galleriesWithInteractions as $gallery) {
    echo "   - ID: {$gallery->id}, Title: {$gallery->title}, Status: {$gallery->status}\n";
    echo "     Likes: {$gallery->likes_count}, Comments: {$gallery->comments_count}, Downloads: {$gallery->downloads_count}\n";
}

// 4. Perbaikan otomatis - aktifkan galeri yang punya foto dan interaksi
echo "\n4. Suggested fixes:\n";

$galleriesToActivate = DB::table('galery')
    ->join('foto', 'galery.id', '=', 'foto.galery_id')
    ->leftJoin('photo_likes', 'foto.id', '=', 'photo_likes.photo_id')
    ->leftJoin('photo_comments', 'foto.id', '=', 'photo_comments.photo_id')
    ->leftJoin('photo_downloads', 'foto.id', '=', 'photo_downloads.photo_id')
    ->whereNotIn('galery.status', ['active', 'published'])
    ->where(function($query) {
        $query->whereNotNull('photo_likes.id')
              ->orWhereNotNull('photo_comments.id')
              ->orWhereNotNull('photo_downloads.id');
    })
    ->select('galery.id', 'galery.title', 'galery.status')
    ->distinct()
    ->get();

foreach ($galleriesToActivate as $gallery) {
    echo "   - Gallery '{$gallery->title}' (ID: {$gallery->id}) should be activated\n";
}

// 5. Eksekusi perbaikan
if (!empty($galleriesToActivate)) {
    echo "\n5. Applying fixes...\n";
    
    $galleryIds = $galleriesToActivate->pluck('id')->toArray();
    
    $updated = DB::table('galery')
        ->whereIn('id', $galleryIds)
        ->update(['status' => 'active']);
    
    echo "   ✅ Updated {$updated} galleries to 'active' status\n";
    
    // Verifikasi setelah update
    echo "\n6. Verification after update:\n";
    $updatedGalleries = DB::table('galery')
        ->whereIn('id', $galleryIds)
        ->select('id', 'title', 'status')
        ->get();
    
    foreach ($updatedGalleries as $gallery) {
        echo "   - ID: {$gallery->id}, Title: {$gallery->title}, New Status: {$gallery->status}\n";
    }
} else {
    echo "\n5. No galleries need to be activated.\n";
}

echo "\n=== SUMMARY ===\n";
echo "Gallery status has been fixed to ensure proper sync between admin and public.\n";
echo "All galleries with photos and user interactions are now active.\n";
?>
