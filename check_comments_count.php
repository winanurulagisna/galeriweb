<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

echo "=== CHECKING COMMENTS COUNT FOR USER WINA ===\n\n";

$userId = 6; // User wina

// 1. Comments dari database
$dbCommentsCount = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->whereIn('galery.status', ['active', 'published'])
    ->count();

echo "1. Comments from database (approved + active gallery): {$dbCommentsCount}\n";

// 2. Comments dari JSON file
$jsonCommentsCount = 0;
$path = storage_path('app/komentar_temp.json');
if (File::exists($path)) {
    $raw = File::get($path);
    $comments = json_decode($raw, true) ?: [];
    
    $userComments = collect($comments)->filter(function($comment) use ($userId) {
        if (!isset($comment['user_id']) || 
            $comment['user_id'] != $userId || 
            ($comment['status'] ?? '') !== 'Disetujui') {
            return false;
        }
        
        // Pastikan foto masih ada dan galeri masih aktif
        $photoExists = DB::table('foto')
            ->join('galery', 'foto.galery_id', '=', 'galery.id')
            ->where('foto.id', $comment['photo_id'])
            ->whereIn('galery.status', ['active', 'published'])
            ->exists();
        
        return $photoExists;
    });
    
    $jsonCommentsCount = $userComments->count();
    
    echo "2. Comments from JSON file (approved + active gallery): {$jsonCommentsCount}\n";
    
    if ($jsonCommentsCount > 0) {
        echo "   JSON Comments details:\n";
        foreach ($userComments as $comment) {
            $photoId = $comment['photo_id'] ?? 'Unknown';
            $body = substr($comment['body'] ?? '', 0, 50);
            echo "     - Photo ID: {$photoId}, Comment: {$body}...\n";
        }
    }
} else {
    echo "2. JSON file not found\n";
}

// 3. Total comments
$totalComments = $dbCommentsCount + $jsonCommentsCount;
echo "\n3. Total comments: {$totalComments}\n";

// 4. Cek comments tanpa filter galeri
$allDbComments = DB::table('photo_comments')
    ->where('user_id', $userId)
    ->where('status', 'approved')
    ->count();

echo "4. All approved comments (no gallery filter): {$allDbComments}\n";

// 5. Cek comments untuk galeri tidak aktif
$inactiveGalleryComments = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->whereNotIn('galery.status', ['active', 'published'])
    ->count();

echo "5. Comments for inactive galleries: {$inactiveGalleryComments}\n";

// 6. Detail comments dari database
$dbComments = DB::table('photo_comments')
    ->join('foto', 'photo_comments.photo_id', '=', 'foto.id')
    ->join('galery', 'foto.galery_id', '=', 'galery.id')
    ->where('photo_comments.user_id', $userId)
    ->where('photo_comments.status', 'approved')
    ->select('photo_comments.id', 'photo_comments.photo_id', 'foto.judul', 'galery.title', 'galery.status', 'photo_comments.body')
    ->get();

echo "\n6. Database comments details:\n";
foreach ($dbComments as $comment) {
    $body = substr($comment->body, 0, 30);
    $isActive = in_array($comment->status, ['active', 'published']) ? 'YES' : 'NO';
    echo "   - ID: {$comment->id}, Photo: {$comment->judul}, Gallery: {$comment->title}, Active: {$isActive}, Comment: {$body}...\n";
}

echo "\n=== DIAGNOSIS ===\n";
echo "Expected comments count in profile: {$totalComments}\n";
echo "If profile shows different number, check:\n";
echo "1. UserProfileController logic\n";
echo "2. Frontend AJAX response\n";
echo "3. Cache issues\n";

if ($inactiveGalleryComments > 0) {
    echo "\n⚠️  Found {$inactiveGalleryComments} comments for inactive galleries\n";
}
?>
