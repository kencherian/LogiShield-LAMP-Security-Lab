<?php
// config.php - HARDENED

// 1. Prevent direct access to this file
if (basename($_SERVER['PHP_SELF']) == 'config.php') {
    die("Direct access not allowed.");
}

// 2. Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', ''); // In production, this would be a long, complex string
define('DB_NAME', 'logishield_db');

// 3. Establish Connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    // SECURITY TIP: Never show the actual error to the user in production
    error_log("Connection failed: " . mysqli_connect_error());
    die("A system error occurred. Please try again later.");
}
?>