<?php
echo "=== TESTING URL ENCODING FIX ===\n\n";

// Test problematic filenames
$problematicFiles = [
    '/images/69033d03bb1a2_IMG_9124 (1).JPG',
    '/images/6905bfb60b375_Cuplikan layar 2025-11-01 150308.png'
];

echo "1. Testing URL encoding for problematic files:\n";
foreach ($problematicFiles as $file) {
    echo "Original: {$file}\n";
    
    // Method 1: Encode only filename (new method)
    $lastSlashIndex = strrpos($file, '/');
    if ($lastSlashIndex !== false) {
        $path = substr($file, 0, $lastSlashIndex + 1);
        $filename = substr($file, $lastSlashIndex + 1);
        $encodedUrl = $path . urlencode($filename);
    } else {
        $encodedUrl = urlencode($file);
    }
    
    echo "Encoded: {$encodedUrl}\n";
    
    // Test accessibility
    $fullUrl = "http://127.0.0.1:8000" . $encodedUrl;
    echo "Full URL: {$fullUrl}\n";
    
    $headers = @get_headers($fullUrl);
    $accessible = $headers && strpos($headers[0], '200') !== false;
    echo "Accessible: " . ($accessible ? 'YES' : 'NO') . "\n";
    
    if (!$accessible && $headers) {
        echo "Response: " . $headers[0] . "\n";
    }
    echo "\n";
}

// 2. Test JavaScript encoding simulation
echo "2. JavaScript encoding simulation:\n";
foreach ($problematicFiles as $file) {
    echo "File: {$file}\n";
    
    // Simulate JavaScript encodeURIComponent for filename only
    $lastSlashIndex = strrpos($file, '/');
    if ($lastSlashIndex !== false) {
        $path = substr($file, 0, $lastSlashIndex + 1);
        $filename = substr($file, $lastSlashIndex + 1);
        
        // JavaScript encodeURIComponent equivalent in PHP
        $jsEncoded = $path . rawurlencode($filename);
        echo "JS Encoded: {$jsEncoded}\n";
        
        // Test this version
        $fullUrl = "http://127.0.0.1:8000" . $jsEncoded;
        $headers = @get_headers($fullUrl);
        $accessible = $headers && strpos($headers[0], '200') !== false;
        echo "JS Accessible: " . ($accessible ? 'YES' : 'NO') . "\n";
    }
    echo "\n";
}

// 3. Test all encoding methods
echo "3. Comparing different encoding methods:\n";
$testFile = '/images/6905bfb60b375_Cuplikan layar 2025-11-01 150308.png';
$filename = basename($testFile);

echo "Original filename: {$filename}\n";
echo "urlencode(): " . urlencode($filename) . "\n";
echo "rawurlencode(): " . rawurlencode($filename) . "\n";
echo "str_replace spaces: " . str_replace(' ', '%20', $filename) . "\n";

// Test each method
$methods = [
    'urlencode' => urlencode($filename),
    'rawurlencode' => rawurlencode($filename),
    'space_replace' => str_replace(' ', '%20', $filename)
];

foreach ($methods as $method => $encoded) {
    $fullUrl = "http://127.0.0.1:8000/images/" . $encoded;
    $headers = @get_headers($fullUrl);
    $accessible = $headers && strpos($headers[0], '200') !== false;
    echo "{$method}: " . ($accessible ? 'WORKS' : 'FAILS') . "\n";
}

echo "\n=== RECOMMENDATION ===\n";
echo "Use the encoding method that works best for your server configuration.\n";
echo "Most likely rawurlencode() or simple space replacement will work.\n";
echo "Update the JavaScript code accordingly.\n";
?>
