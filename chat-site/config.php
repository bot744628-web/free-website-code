<?php
// ─── DATABASE CONFIG ───────────────────────────────────────────
// Replace these with your InfinityFree MySQL details
define('DB_HOST', 'sql200.infinityfree.com'); // from InfinityFree panel
define('DB_USER', 'YOUR_DB_USERNAME');        // e.g. if123456_dbuser
define('DB_PASS', 'YOUR_DB_PASSWORD');
define('DB_NAME', 'YOUR_DB_NAME');            // e.g. if123456_chatdb

// Admin credentials (YOU - the owner)
define('ADMIN_EMAIL',    'admin@yourdomain.com');
define('ADMIN_PASSWORD', 'YourAdminPassword123'); // change this!
define('ADMIN_NAME',     'Admin');

// Session settings
session_start();

// Connect
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die(json_encode(['error' => 'DB connection failed: ' . $conn->connect_error]));
}
$conn->set_charset('utf8mb4');
?>
