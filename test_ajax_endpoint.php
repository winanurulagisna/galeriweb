<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Controllers\User\UserActivityController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

echo "=== TESTING AJAX ENDPOINTS ===\n\n";

// Simulate user login (user wina, ID: 6)
$user = \App\Models\User::find(6);
Auth::login($user);

echo "1. Logged in as: {$user->name} (ID: {$user->id})\n\n";

// Test getLikedPhotos
$controller = new UserActivityController();

// Create mock request
$request = new Request();
$request->merge(['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

echo "2. Testing getLikedPhotos endpoint:\n";
try {
    $response = $controller->getLikedPhotos($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Success: " . ($data['success'] ? 'YES' : 'NO') . "\n";
    echo "   - Photos count: " . count($data['photos']) . "\n";
    echo "   - Has more: " . ($data['hasMore'] ? 'YES' : 'NO') . "\n";
    
    echo "   - Photo details:\n";
    foreach ($data['photos'] as $index => $like) {
        $photo = $like['photo'] ?? null;
        if ($photo) {
            $title = substr($photo['judul'] ?? 'No title', 0, 30);
            $file = $photo['file'] ?? 'No file';
            $optimalUrl = $photo['optimal_url'] ?? 'No optimal_url';
            echo "     [{$index}] Title: {$title}..., File: {$file}, Optimal: {$optimalUrl}\n";
        }
    }
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
}

echo "\n3. Testing getCommentedPhotos endpoint:\n";
try {
    $response = $controller->getCommentedPhotos($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Success: " . ($data['success'] ? 'YES' : 'NO') . "\n";
    echo "   - Photos count: " . count($data['photos']) . "\n";
    echo "   - Has more: " . ($data['hasMore'] ? 'YES' : 'NO') . "\n";
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
}

echo "\n4. Testing getDownloadedPhotos endpoint:\n";
try {
    $response = $controller->getDownloadedPhotos($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Success: " . ($data['success'] ? 'YES' : 'NO') . "\n";
    echo "   - Photos count: " . count($data['photos']) . "\n";
    echo "   - Has more: " . ($data['hasMore'] ? 'YES' : 'NO') . "\n";
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
}

// Test pagination
echo "\n5. Testing pagination (page 2):\n";
$request->merge(['page' => 2]);
try {
    $response = $controller->getLikedPhotos($request);
    $data = json_decode($response->getContent(), true);
    
    echo "   - Success: " . ($data['success'] ? 'YES' : 'NO') . "\n";
    echo "   - Photos count: " . count($data['photos']) . "\n";
    echo "   - Has more: " . ($data['hasMore'] ? 'YES' : 'NO') . "\n";
} catch (Exception $e) {
    echo "   ERROR: " . $e->getMessage() . "\n";
}

echo "\n=== ANALYSIS ===\n";
echo "Jika endpoint mengembalikan 10 foto tapi frontend hanya menampilkan 8,\n";
echo "kemungkinan masalahnya ada di:\n";
echo "1. JavaScript error saat render\n";
echo "2. CSS yang menyembunyikan beberapa foto\n";
echo "3. Pagination yang tidak tepat\n";
echo "4. Error saat load optimal_url\n";
?>
