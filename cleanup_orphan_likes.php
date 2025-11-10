<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== CLEANING UP ORPHAN POST LIKES ===\n\n";

// Delete orphan post likes
$deleted = DB::table('photo_likes')
    ->leftJoin('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->whereNull('foto.id')
    ->delete();

echo "Deleted {$deleted} orphan post likes\n";

// Verify cleanup
$remaining = DB::table('photo_likes')
    ->leftJoin('foto', 'photo_likes.photo_id', '=', 'foto.id')
    ->whereNull('foto.id')
    ->count();

echo "Remaining orphan likes: {$remaining}\n";

if ($remaining == 0) {
    echo "✅ Cleanup successful!\n";
} else {
    echo "⚠️  Some orphan likes still remain\n";
}
?>
