<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Cek Data untuk Laporan ===\n\n";

// 1. Cek tabel yang ada
echo "1. Tabel yang tersedia:\n";
$tables = DB::select('SHOW TABLES');
$tableNames = [];
foreach ($tables as $table) {
    $tableName = array_values((array)$table)[0];
    $tableNames[] = $tableName;
    if (in_array($tableName, ['photos', 'photo_likes', 'photo_downloads'])) {
        echo "   ✓ {$tableName}\n";
    }
}

// 2. Cek data photo_likes
echo "\n2. Data Photo Likes:\n";
$likesCount = DB::table('photo_likes')->count();
echo "   Total: {$likesCount} likes\n";
$recentLikes = DB::table('photo_likes')
    ->orderBy('created_at', 'desc')
    ->limit(3)
    ->get();
foreach ($recentLikes as $like) {
    echo "   - Photo ID {$like->photo_id} by User {$like->user_id} at {$like->created_at}\n";
}

// 3. Cek data photos (upload)
echo "\n3. Data Photos (Upload):\n";
$photosCount = DB::table('photos')->count();
echo "   Total: {$photosCount} photos\n";
$recentPhotos = DB::table('photos')
    ->orderBy('created_at', 'desc')
    ->limit(3)
    ->get();
foreach ($recentPhotos as $photo) {
    echo "   - Photo ID {$photo->id}: {$photo->file_path} at {$photo->created_at}\n";
}

// 4. Cek data photo_downloads
echo "\n4. Data Photo Downloads:\n";
$downloadsCount = DB::table('photo_downloads')->count();
echo "   Total: {$downloadsCount} downloads\n";
$recentDownloads = DB::table('photo_downloads')
    ->orderBy('created_at', 'desc')
    ->limit(3)
    ->get();
foreach ($recentDownloads as $download) {
    echo "   - Photo ID {$download->photo_id} by User {$download->user_id} at {$download->created_at}\n";
}

// 5. Test query minggu ini
echo "\n5. Test Query Minggu Ini:\n";
$startOfWeek = now()->startOfWeek()->format('Y-m-d H:i:s');
$endOfWeek = now()->endOfWeek()->format('Y-m-d H:i:s');
echo "   Periode: {$startOfWeek} s/d {$endOfWeek}\n";

$likesThisWeek = DB::table('photo_likes')
    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
    ->count();
echo "   Likes minggu ini: {$likesThisWeek}\n";

$uploadsThisWeek = DB::table('photos')
    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
    ->count();
echo "   Uploads minggu ini: {$uploadsThisWeek}\n";

$downloadsThisWeek = DB::table('photo_downloads')
    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
    ->count();
echo "   Downloads minggu ini: {$downloadsThisWeek}\n";

echo "\n=== Selesai ===\n";
