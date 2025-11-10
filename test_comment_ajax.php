<?php
/**
 * Test endpoint AJAX komentar
 */

// Simulate admin session
session_start();
$_SESSION['petugas_id'] = 1; // Simulate logged in admin

require_once __DIR__ . '/public/db.php';

// Simulate AJAX request
$_GET['ajax'] = '1';
$_SERVER['REQUEST_METHOD'] = 'GET';

// Capture output
ob_start();
include __DIR__ . '/public/admin/pages/komentar_foto.php';
$output = ob_get_clean();

echo "=== Test AJAX Endpoint ===\n\n";
echo "Output:\n";
echo $output;
echo "\n\n";

// Try to decode JSON
$json = json_decode($output, true);
if ($json === null) {
    echo "ERROR: Output bukan JSON valid!\n";
    echo "JSON Error: " . json_last_error_msg() . "\n";
} else {
    echo "JSON Valid!\n";
    echo "Total items: " . count($json['data'] ?? []) . "\n";
    if (isset($json['data']) && count($json['data']) > 0) {
        echo "\nItems:\n";
        foreach ($json['data'] as $item) {
            echo "  - ID {$item['id']}: {$item['name']} - {$item['status']}\n";
        }
    }
}
