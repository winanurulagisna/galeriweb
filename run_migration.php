<?php
/**
 * Simple migration runner to add approval_status column to messages_new table
 * Run this file once to add the approval system to your database
 */

// Include database connection
require_once __DIR__ . '/public/admin/_auth.php';

echo "<h2>Migration: Add Approval Status to Messages</h2>\n";

try {
    // Check if column already exists
    $result = $mysqli->query("SHOW COLUMNS FROM messages_new LIKE 'approval_status'");
    
    if ($result->num_rows > 0) {
        echo "<p style='color: orange;'>✓ Column 'approval_status' already exists in messages_new table.</p>\n";
    } else {
        // Add the approval_status column
        $sql = "ALTER TABLE messages_new 
                ADD COLUMN approval_status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending' AFTER status";
        
        if ($mysqli->query($sql)) {
            echo "<p style='color: green;'>✓ Successfully added 'approval_status' column to messages_new table.</p>\n";
            
            // Update existing messages to have 'pending' status
            $updateSql = "UPDATE messages_new SET approval_status = 'pending' WHERE approval_status IS NULL";
            if ($mysqli->query($updateSql)) {
                echo "<p style='color: green;'>✓ Updated existing messages to 'pending' status.</p>\n";
            }
            
            echo "<p style='color: blue;'><strong>Migration completed successfully!</strong></p>\n";
            echo "<p>You can now:</p>\n";
            echo "<ul>\n";
            echo "<li>Go to Admin Panel → Pesan to approve/reject messages</li>\n";
            echo "<li>Only approved messages will appear on the public home page</li>\n";
            echo "<li>Pending messages will show a notification badge in the admin sidebar</li>\n";
            echo "</ul>\n";
            
        } else {
            echo "<p style='color: red;'>✗ Error adding column: " . $mysqli->error . "</p>\n";
        }
    }
    
    $result->close();
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Migration failed: " . $e->getMessage() . "</p>\n";
}

echo "<p><a href='/admin/'>← Back to Admin Panel</a></p>\n";
?>
