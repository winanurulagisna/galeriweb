<?php
require_once __DIR__ . '/public/db.php';

// Helper tanggal
function weekRange($from = null) {
  $dt = $from ? strtotime($from) : time();
  $w = (int)date('N', $dt);
  $monday = strtotime('-'.($w-1).' days', strtotime(date('Y-m-d', $dt)));
  $sunday = strtotime('+6 days', $monday);
  return [date('Y-m-d 00:00:00', $monday), date('Y-m-d 23:59:59', $sunday)];
}

list($startAt, $endAt) = weekRange(null);

echo "=== Debug Query Laporan ===\n\n";
echo "Periode: {$startAt} s/d {$endAt}\n\n";

// Test query likes
$sql = "SELECT COUNT(*) AS c FROM photo_likes WHERE created_at BETWEEN ? AND ?";
$st = $mysqli->prepare($sql);
$st->bind_param('ss', $startAt, $endAt);
$st->execute();
$rs = $st->get_result();
$row = $rs->fetch_assoc();
echo "Likes: " . ($row['c'] ?? 0) . "\n";
$st->close();

// Test query uploads
$sql = "SELECT COUNT(*) AS c FROM photos WHERE created_at BETWEEN ? AND ?";
$st = $mysqli->prepare($sql);
$st->bind_param('ss', $startAt, $endAt);
$st->execute();
$rs = $st->get_result();
$row = $rs->fetch_assoc();
echo "Uploads: " . ($row['c'] ?? 0) . "\n";
$st->close();

// Test query downloads
$sql = "SELECT COUNT(*) AS c FROM photo_downloads WHERE created_at BETWEEN ? AND ?";
$st = $mysqli->prepare($sql);
$st->bind_param('ss', $startAt, $endAt);
$st->execute();
$rs = $st->get_result();
$row = $rs->fetch_assoc();
echo "Downloads: " . ($row['c'] ?? 0) . "\n";
$st->close();

// Cek apakah fungsi tableExists ada
echo "\n";
if (function_exists('tableExists')) {
    echo "✓ Fungsi tableExists() ada\n";
    echo "  - photo_likes: " . (tableExists($mysqli, 'photo_likes') ? 'ADA' : 'TIDAK ADA') . "\n";
    echo "  - photos: " . (tableExists($mysqli, 'photos') ? 'ADA' : 'TIDAK ADA') . "\n";
    echo "  - photo_downloads: " . (tableExists($mysqli, 'photo_downloads') ? 'ADA' : 'TIDAK ADA') . "\n";
} else {
    echo "✗ Fungsi tableExists() TIDAK ADA\n";
}
