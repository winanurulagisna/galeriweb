<?php
/**
 * Script untuk debug komentar yang tidak muncul di admin
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use App\Models\PhotoComment;

echo "=== Debug Komentar ===\n\n";

// 1. Cek struktur tabel
echo "1. Struktur Tabel photo_comments:\n";
$columns = DB::select('SHOW COLUMNS FROM photo_comments');
foreach ($columns as $col) {
    echo "   - {$col->Field} ({$col->Type})\n";
}

// 2. Cek semua komentar
echo "\n2. Semua Komentar di Database:\n";
$allComments = DB::table('photo_comments')->get();
echo "   Total: " . $allComments->count() . " komentar\n\n";

foreach ($allComments as $comment) {
    echo "   Comment ID: {$comment->id}\n";
    echo "     photo_id: {$comment->photo_id}\n";
    echo "     user_id: {$comment->user_id}\n";
    echo "     body: " . substr($comment->body, 0, 50) . "...\n";
    echo "     status: {$comment->status}\n";
    echo "     created_at: {$comment->created_at}\n\n";
}

// 3. Cek komentar pending
echo "3. Komentar Pending:\n";
$pendingComments = DB::table('photo_comments')
    ->where('status', 'pending')
    ->get();
echo "   Total: " . $pendingComments->count() . " komentar pending\n\n";

// 4. Test query yang digunakan admin
echo "4. Test Query Admin:\n";
$adminQuery = DB::table('photo_comments as pc')
    ->leftJoin('users as u', 'pc.user_id', '=', 'u.id')
    ->select('pc.id', 'pc.photo_id', 'pc.user_id', 'pc.body', 'pc.status', 'pc.created_at', 'u.name as user_name', 'u.email as user_email')
    ->orderBy('pc.created_at', 'DESC')
    ->get();

echo "   Total hasil query: " . $adminQuery->count() . "\n";
foreach ($adminQuery as $row) {
    echo "   - ID {$row->id}: {$row->user_name} - Status: {$row->status}\n";
}

echo "\n=== Selesai ===\n";
