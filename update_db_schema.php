<?php
include 'includes/db_connect.php';

echo "<h2>Database Schema Updater</h2>";

// Check AND Add image_path to menus
$query = "SHOW COLUMNS FROM menus LIKE 'image_path'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    echo "<p>Column <code>image_path</code> not found in <code>menus</code>. Adding it...</p>";
    $alter = "ALTER TABLE menus ADD COLUMN image_path VARCHAR(255) AFTER price";
    if (mysqli_query($conn, $alter)) {
        echo "<p style='color: green;'>Success: Added <code>image_path</code> column.</p>";
    } else {
        echo "<p style='color: red;'>Error: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color: blue;'>Column <code>image_path</code> already exists.</p>";
}

echo "<hr>";
echo "<p>Database update process completed. You can now <a href='menu/view_menu.php'>return to Menu Management</a>.</p>";
?>