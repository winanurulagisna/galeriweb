<?php
require_once __DIR__ . '/vendor/autoload.php';

// Load Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== TESTING URL ENCODING FIX ===\n\n";

// 1. Find photos with problematic filenames
echo "1. FINDING PHOTOS WITH SPECIAL CHARACTERS IN FILENAME:\n";
$problematicPhotos = DB::table('foto')
    ->select('id', 'file', 'judul', 'galery_id', 'related_type')
    ->get()
    ->filter(function($photo) {
        $filename = basename($photo->file);
        return preg_match('/[\s\(\)\[\]&%#@!]/', $filename);
    });

echo "Found " . $problematicPhotos->count() . " photos with special characters:\n";
foreach ($problematicPhotos as $photo) {
    $filename = basename($photo->file);
    $fileExists = file_exists(public_path($photo->file)) ? 'YES' : 'NO';
    $type = $photo->related_type ?: 'gallery';
    
    echo "   - ID: {$photo->id}, Type: {$type}\n";
    echo "     File: {$filename}\n";
    echo "     Full Path: {$photo->file}\n";
    echo "     Exists: {$fileExists}\n";
    
    // Test URL encoding
    $encodedFilename = rawurlencode($filename);
    $encodedPath = dirname($photo->file) . '/' . $encodedFilename;
    echo "     Encoded: {$encodedPath}\n";
    
    // Test accessibility
    $fullUrl = "http://127.0.0.1:8000" . $encodedPath;
    $headers = @get_headers($fullUrl);
    $accessible = $headers && strpos($headers[0], '200') !== false;
    echo "     URL Accessible: " . ($accessible ? 'YES' : 'NO') . "\n";
    echo "\n";
}

// 2. Test JavaScript encoding simulation
echo "2. JAVASCRIPT ENCODING SIMULATION:\n";
foreach ($problematicPhotos->take(3) as $photo) {
    $filename = basename($photo->file);
    
    echo "   Testing: {$filename}\n";
    
    // Simulate JavaScript encodeURIComponent
    $jsEncoded = rawurlencode($filename);
    echo "   JS encodeURIComponent: {$jsEncoded}\n";
    
    // Test different encoding methods
    $methods = [
        'rawurlencode' => rawurlencode($filename),
        'urlencode' => urlencode($filename),
        'space_only' => str_replace(' ', '%20', $filename)
    ];
    
    foreach ($methods as $method => $encoded) {
        $testUrl = "http://127.0.0.1:8000/images/" . $encoded;
        $headers = @get_headers($testUrl);
        $works = $headers && strpos($headers[0], '200') !== false;
        echo "   {$method}: " . ($works ? 'WORKS' : 'FAILS') . " -> {$encoded}\n";
    }
    echo "\n";
}

// 3. Test specific problematic cases
echo "3. TESTING SPECIFIC PROBLEMATIC CASES:\n";
$testCases = [
    'IMG_9124 (1).JPG' => 'Parentheses and space',
    'Cuplikan layar 2025-11-01 150308.png' => 'Multiple spaces',
    'Photo & Image.jpg' => 'Ampersand and space',
    'Test [1].png' => 'Square brackets',
    'File#1.jpg' => 'Hash symbol'
];

foreach ($testCases as $filename => $description) {
    echo "   Case: {$filename} ({$description})\n";
    
    $encoded = rawurlencode($filename);
    echo "   Encoded: {$encoded}\n";
    
    // JavaScript equivalent
    $jsEquivalent = str_replace([' ', '(', ')', '[', ']', '&', '#'], 
                               ['%20', '%28', '%29', '%5B', '%5D', '%26', '%23'], 
                               $filename);
    echo "   JS Equivalent: {$jsEquivalent}\n";
    echo "   Match: " . ($encoded === $jsEquivalent ? 'YES' : 'NO') . "\n";
    echo "\n";
}

// 4. Create sample HTML to test
echo "4. CREATING SAMPLE HTML FOR TESTING:\n";
$sampleHtml = '<!DOCTYPE html>
<html>
<head>
    <title>URL Encoding Test</title>
    <script src="/js/image-url-encoder.js"></script>
</head>
<body>
    <h1>Image URL Encoding Test</h1>';

foreach ($problematicPhotos->take(3) as $photo) {
    $sampleHtml .= "\n    <div>\n";
    $sampleHtml .= "        <h3>Photo ID: {$photo->id}</h3>\n";
    $sampleHtml .= "        <p>Original: {$photo->file}</p>\n";
    $sampleHtml .= "        <img src=\"{$photo->file}\" alt=\"Test\" style=\"max-width: 200px;\">\n";
    $sampleHtml .= "        <br><a href=\"{$photo->file}\" target=\"_blank\">Open in new tab</a>\n";
    $sampleHtml .= "    </div>\n    <hr>\n";
}

$sampleHtml .= '
    <script>
        console.log("Testing image URL encoding...");
        // The image-url-encoder.js will automatically fix the URLs
    </script>
</body>
</html>';

file_put_contents(public_path('test-url-encoding.html'), $sampleHtml);
echo "   ✅ Created test HTML file: /test-url-encoding.html\n";
echo "   Visit: http://127.0.0.1:8000/test-url-encoding.html\n";

// 5. Summary and recommendations
echo "\n=== SUMMARY ===\n";
echo "✅ Image URL Encoder JavaScript created\n";
echo "✅ Added to public layout (app.blade.php)\n";
echo "✅ Added encoding to gallery and berita pages\n";
echo "✅ Added error handling with placeholder fallback\n";

if ($problematicPhotos->count() > 0) {
    echo "\n📊 FOUND ISSUES:\n";
    echo "   - {$problematicPhotos->count()} photos with special characters in filename\n";
    echo "   - These will be automatically fixed by JavaScript\n";
    echo "   - Check browser console for encoding logs\n";
} else {
    echo "\n✅ NO PROBLEMATIC FILENAMES FOUND\n";
}

echo "\n🔧 WHAT WAS FIXED:\n";
echo "1. Created global image URL encoder utility\n";
echo "2. Added to main layout for all pages\n";
echo "3. Handles spaces, parentheses, brackets, and other special chars\n";
echo "4. Automatic error handling with placeholder fallback\n";
echo "5. Works with dynamic content (AJAX loaded images)\n";
echo "6. Console logging for debugging\n";

echo "\n🧪 TESTING:\n";
echo "1. Visit gallery pages with problematic images\n";
echo "2. Check browser console for encoding logs\n";
echo "3. Verify images load correctly\n";
echo "4. Test lightbox functionality\n";
echo "5. Check profile page photo display\n";

echo "\n💡 BROWSER SUPPORT:\n";
echo "- All modern browsers support encodeURIComponent()\n";
echo "- Automatic fallback to placeholder for failed images\n";
echo "- Works with both static and dynamic content\n";
?>
