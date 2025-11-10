<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Photo;
use Illuminate\Support\Facades\DB;

echo "=== Cek Photo ID 12 ===\n\n";

$photo = Photo::find(12);
if ($photo) {
    echo "Photo ditemukan:\n";
    echo "  ID: {$photo->id}\n";
    echo "  file_path: {$photo->file_path}\n";
    echo "  caption: {$photo->caption}\n";
    echo "  related_type: {$photo->related_type}\n";
    echo "  related_id: {$photo->related_id}\n";
} else {
    echo "Photo ID 12 TIDAK ditemukan\n";
}

// Cek komentar
$comment = DB::table('photo_comments')->where('photo_id', 12)->first();
if ($comment) {
    echo "\nKomentar untuk photo_id 12:\n";
    echo "  body: {$comment->body}\n";
    echo "  status: {$comment->status}\n";
}
