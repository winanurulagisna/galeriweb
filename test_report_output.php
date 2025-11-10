<?php
/**
 * Test output laporan mingguan
 */

// Simulate admin session
session_start();
$_SESSION['petugas_id'] = 1;

require_once __DIR__ . '/public/db.php';
require_once __DIR__ . '/public/admin/_auth.php';

// Simulate request untuk minggu ini
$_GET['page'] = 'reports';

// Capture output
ob_start();
include __DIR__ . '/public/admin/pages/reports.php';
$output = ob_get_clean();

echo "=== Test Laporan Mingguan ===\n\n";

// Extract data dari output
if (preg_match('/Like Foto<\/div><div class="stat-value">(\d+)<\/div>/', $output, $matches)) {
    echo "✓ Like Foto: {$matches[1]}\n";
} else {
    echo "✗ Like Foto: TIDAK DITEMUKAN\n";
}

if (preg_match('/Upload Foto Baru<\/div><div class="stat-value">(\d+)<\/div>/', $output, $matches)) {
    echo "✓ Upload Foto Baru: {$matches[1]}\n";
} else {
    echo "✗ Upload Foto Baru: TIDAK DITEMUKAN\n";
}

if (preg_match('/Unduh Foto<\/div><div class="stat-value">(\d+)<\/div>/', $output, $matches)) {
    echo "✓ Unduh Foto: {$matches[1]}\n";
} else {
    echo "✗ Unduh Foto: TIDAK DITEMUKAN\n";
}

// Cek apakah ada error
if (strpos($output, 'Error') !== false || strpos($output, 'Warning') !== false) {
    echo "\n⚠ Ada error/warning dalam output\n";
}

// Cek periode
if (preg_match('/Periode: <strong>([\d-]+)<\/strong> s\/d <strong>([\d-]+)<\/strong>/', $output, $matches)) {
    echo "\n✓ Periode: {$matches[1]} s/d {$matches[2]}\n";
}

echo "\n=== Selesai ===\n";
