<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CREATING SAMPLE BERITA PHOTO INTERACTIONS ===\n\n";

$userId = 6; // User wina

// 1. Find berita photos
echo "1. FINDING BERITA PHOTOS:\n";
$beritaPhotos = DB::table('foto')
    ->where('related_type', 'berita')
    ->select('id', 'file', 'judul', 'related_id')
    ->limit(3)
    ->get();

echo "Found " . $beritaPhotos->count() . " berita photos:\n";
foreach ($beritaPhotos as $photo) {
    echo "   - ID: {$photo->id}, Related Post: {$photo->related_id}, File: " . basename($photo->file) . "\n";
}

if ($beritaPhotos->count() == 0) {
    echo "No berita photos found. Please upload some berita photos first.\n";
    exit;
}

// 2. Create sample likes for berita photos
echo "\n2. CREATING SAMPLE LIKES FOR BERITA PHOTOS:\n";
foreach ($beritaPhotos as $photo) {
    // Check if like already exists
    $existingLike = DB::table('photo_likes')
        ->where('photo_id', $photo->id)
        ->where('user_id', $userId)
        ->first();
    
    if (!$existingLike) {
        DB::table('photo_likes')->insert([
            'photo_id' => $photo->id,
            'user_id' => $userId,
            'session_id' => 'sample_session_' . $photo->id,
            'ip' => '127.0.0.1',
            'user_agent' => 'Sample User Agent',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "   ✅ Created like for photo ID: {$photo->id}\n";
    } else {
        echo "   ⏭️  Like already exists for photo ID: {$photo->id}\n";
    }
}

// 3. Create sample comments for berita photos
echo "\n3. CREATING SAMPLE COMMENTS FOR BERITA PHOTOS:\n";
foreach ($beritaPhotos->take(2) as $photo) {
    // Check if comment already exists
    $existingComment = DB::table('photo_comments')
        ->where('photo_id', $photo->id)
        ->where('user_id', $userId)
        ->first();
    
    if (!$existingComment) {
        DB::table('photo_comments')->insert([
            'photo_id' => $photo->id,
            'user_id' => $userId,
            'body' => 'Sample comment for berita photo ' . $photo->id,
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "   ✅ Created comment for photo ID: {$photo->id}\n";
    } else {
        echo "   ⏭️  Comment already exists for photo ID: {$photo->id}\n";
    }
}

// 4. Create sample downloads for berita photos
echo "\n4. CREATING SAMPLE DOWNLOADS FOR BERITA PHOTOS:\n";
foreach ($beritaPhotos->take(2) as $photo) {
    // Check if download already exists
    $existingDownload = DB::table('photo_downloads')
        ->where('photo_id', $photo->id)
        ->where('user_id', $userId)
        ->first();
    
    if (!$existingDownload) {
        DB::table('photo_downloads')->insert([
            'photo_id' => $photo->id,
            'user_id' => $userId,
            'session_id' => 'sample_session_' . $photo->id,
            'ip' => '127.0.0.1',
            'user_agent' => 'Sample User Agent',
            'downloaded_at' => now(),
            'created_at' => now(),
            'updated_at' => now()
        ]);
        echo "   ✅ Created download for photo ID: {$photo->id}\n";
    } else {
        echo "   ⏭️  Download already exists for photo ID: {$photo->id}\n";
    }
}

// 5. Test unified counts after creating sample data
echo "\n5. TESTING UNIFIED COUNTS AFTER SAMPLE DATA:\n";

$totalLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->leftJoin('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where(function($q) {
        $q->where('galery.status', 0)
          ->orWhere('foto.related_type', 'berita');
    })
    ->count();

$galleryLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_likes.user_id', $userId)
    ->where('galery.status', 0)
    ->whereNull('foto.related_type')
    ->count();

$beritaLikes = DB::table('photo_likes')
    ->join('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->where('photo_likes.user_id', $userId)
    ->where('foto.related_type', 'berita')
    ->count();

echo "   - Total Likes (Gallery + Berita): {$totalLikes}\n";
echo "   - Gallery Likes: {$galleryLikes}\n";
echo "   - Berita Likes: {$beritaLikes}\n";

// 6. Create sample HEIC photo for testing
echo "\n6. CREATING SAMPLE HEIC PHOTO:\n";

// Check if we have any HEIC photos
$existingHeic = DB::table('foto')
    ->where('file', 'LIKE', '%.heic')
    ->orWhere('file', 'LIKE', '%.HEIC')
    ->first();

if (!$existingHeic) {
    // Create a sample HEIC photo entry (without actual file)
    $sampleHeicId = DB::table('foto')->insertGetId([
        'galery_id' => 1, // Use first gallery
        'file' => '/images/sample_heic_photo.heic',
        'judul' => 'Sample HEIC Photo for Testing',
        'related_type' => null,
        'related_id' => null,
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "   ✅ Created sample HEIC photo with ID: {$sampleHeicId}\n";
    
    // Create interaction with HEIC photo
    DB::table('photo_likes')->insert([
        'photo_id' => $sampleHeicId,
        'user_id' => $userId,
        'session_id' => 'heic_sample_session',
        'ip' => '127.0.0.1',
        'user_agent' => 'HEIC Test Agent',
        'created_at' => now(),
        'updated_at' => now()
    ]);
    
    echo "   ✅ Created like for HEIC photo\n";
} else {
    echo "   ⏭️  HEIC photo already exists: " . basename($existingHeic->file) . "\n";
}

echo "\n=== SAMPLE DATA CREATION COMPLETE ===\n";
echo "Now test the profile page to see unified gallery + berita photos!\n";
echo "Expected results:\n";
echo "- More photos in 'Disukai' tab (including berita photos)\n";
echo "- Berita photos should appear alongside gallery photos\n";
echo "- HEIC photos should display directly without conversion\n";
?>
