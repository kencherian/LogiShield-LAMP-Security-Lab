<?php
// view_report.php - THE FINAL HARDENED VERSION

if (isset($_GET['file'])) {
    $file = $_GET['file'];

    // 1. Define the ONLY allowed files (The Whitelist)
    $allowed_files = ['report1.php', 'report2.php', 'inventory.php'];

    // 2. Check if the requested file is in our safe list
    if (in_array($file, $allowed_files)) {
        // VALID: Include the file and then STOP the script
        include($file);
        exit(); 
    } else {
        // INVALID: Show error and STOP the script immediately
        echo "<h3 style='color:red;'>SECURITY ERROR: Access Denied.</h3>";
        echo "Unauthorized file request detected.";
        
        // This 'exit' ensures the script never reaches any other code
        exit(); 
    }
} else {
    echo "<h3>LogiShield Reporting Portal</h3>";
    echo "Please select a report to view.";
}

// CRITICAL: Ensure there is NO code below this line.
?>