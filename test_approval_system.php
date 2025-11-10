<?php
/**
 * Test script untuk memverifikasi sistem approval pesan
 */

// Include database connection
require_once __DIR__ . '/public/admin/_auth.php';

echo "<h2>Test Sistem Approval Pesan</h2>\n";

try {
    // 1. Check if approval_status column exists
    $result = $mysqli->query("SHOW COLUMNS FROM messages_new LIKE 'approval_status'");
    if ($result->num_rows > 0) {
        echo "<p style='color: green;'>✓ Kolom 'approval_status' ada di database</p>\n";
    } else {
        echo "<p style='color: red;'>✗ Kolom 'approval_status' tidak ada di database</p>\n";
        echo "<p><strong>Jalankan migration terlebih dahulu!</strong></p>\n";
        exit;
    }
    $result->close();
    
    // 2. Show current message status distribution
    echo "<h3>Status Pesan Saat Ini:</h3>\n";
    $statusQuery = $mysqli->query("SELECT approval_status, COUNT(*) as count FROM messages_new GROUP BY approval_status");
    if ($statusQuery) {
        echo "<ul>\n";
        while ($row = $statusQuery->fetch_assoc()) {
            $status = $row['approval_status'];
            $count = $row['count'];
            $color = ($status === 'approved') ? 'green' : (($status === 'rejected') ? 'red' : 'orange');
            echo "<li style='color: $color;'><strong>$status:</strong> $count pesan</li>\n";
        }
        echo "</ul>\n";
        $statusQuery->close();
    }
    
    // 3. Show all messages with their current status
    echo "<h3>Daftar Semua Pesan:</h3>\n";
    $messagesQuery = $mysqli->query("SELECT id, name, LEFT(message, 50) as message_preview, approval_status FROM messages_new ORDER BY id DESC LIMIT 10");
    if ($messagesQuery) {
        echo "<table border='1' style='border-collapse: collapse; width: 100%;'>\n";
        echo "<tr><th>ID</th><th>Nama</th><th>Pesan (Preview)</th><th>Status</th></tr>\n";
        while ($row = $messagesQuery->fetch_assoc()) {
            $color = ($row['approval_status'] === 'approved') ? '#d1fae5' : (($row['approval_status'] === 'rejected') ? '#fee2e2' : '#fef3c7');
            echo "<tr style='background-color: $color;'>";
            echo "<td>{$row['id']}</td>";
            echo "<td>{$row['name']}</td>";
            echo "<td>{$row['message_preview']}...</td>";
            echo "<td><strong>{$row['approval_status']}</strong></td>";
            echo "</tr>\n";
        }
        echo "</table>\n";
        $messagesQuery->close();
    }
    
    // 4. Test what will be shown on public page
    echo "<h3>Pesan yang Akan Ditampilkan di Halaman Publik:</h3>\n";
    $publicQuery = $mysqli->query("SELECT id, name, message FROM messages_new WHERE approval_status = 'approved' ORDER BY created_at DESC LIMIT 6");
    if ($publicQuery) {
        $approvedCount = $publicQuery->num_rows;
        echo "<p><strong>Jumlah pesan approved yang akan tampil: $approvedCount</strong></p>\n";
        
        if ($approvedCount > 0) {
            echo "<ol>\n";
            while ($row = $publicQuery->fetch_assoc()) {
                echo "<li><strong>{$row['name']}:</strong> " . substr($row['message'], 0, 100) . "...</li>\n";
            }
            echo "</ol>\n";
        } else {
            echo "<p style='color: orange;'>Tidak ada pesan approved. Silakan approve beberapa pesan di admin panel.</p>\n";
        }
        $publicQuery->close();
    }
    
    echo "<hr>\n";
    echo "<h3>Langkah Selanjutnya:</h3>\n";
    echo "<ol>\n";
    echo "<li><a href='/admin/?page=pesan' target='_blank'>Buka Admin Panel - Pesan</a></li>\n";
    echo "<li>Klik tombol 'Setuju' pada beberapa pesan</li>\n";
    echo "<li><a href='/' target='_blank'>Cek Halaman Home</a> - hanya pesan approved yang muncul</li>\n";
    echo "</ol>\n";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>\n";
}
?>

<style>
table { border-collapse: collapse; width: 100%; margin: 10px 0; }
th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
th { background-color: #f2f2f2; font-weight: bold; }
</style>
