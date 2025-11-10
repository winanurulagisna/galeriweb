<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

use App\Models\User;
use App\Models\PhotoDownload;
use Illuminate\Http\Request;

// Simulate authenticated user
$user = User::find(2);
Auth::login($user);

// Create a mock request
$request = Request::create('/user/activity/downloads', 'GET', ['page' => 1]);
$request->headers->set('X-Requested-With', 'XMLHttpRequest');

// Call the controller method
$controller = new App\Http\Controllers\User\UserActivityController();
$response = $controller->getDownloadedPhotos($request);

// Get the JSON response
$data = json_decode($response->getContent(), true);

echo "Response:\n";
echo "Success: " . ($data['success'] ? 'true' : 'false') . "\n";
echo "Photo count: " . count($data['photos']) . "\n";
echo "Has more: " . ($data['hasMore'] ? 'true' : 'false') . "\n\n";

echo "Photos:\n";
foreach ($data['photos'] as $index => $item) {
    $photo = $item['photo'] ?? $item;
    echo "\n" . ($index + 1) . ". Photo ID: " . ($photo['id'] ?? 'N/A') . "\n";
    echo "   optimal_url: " . ($photo['optimal_url'] ?? 'NOT SET') . "\n";
    echo "   file: " . ($photo['file'] ?? 'NOT SET') . "\n";
    echo "   file_path: " . ($photo['file_path'] ?? 'NOT SET') . "\n";
    echo "   judul: " . ($photo['judul'] ?? 'NOT SET') . "\n";
    echo "   gallery: " . ($photo['gallery']['title'] ?? 'NO GALLERY') . "\n";
}
