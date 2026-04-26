<?php
// view_report.php

// A simple simulated reporting tool
if (isset($_GET['file'])) {
    $file = $_GET['file'];
    
    echo "<h3>Viewing Report: " . htmlspecialchars($file) . "</h3>";
    echo "<hr>";

    // VULNERABILITY: Including a file based on user input without validation
    include($file); 
} else {
    echo "Please specify a report file. Example: ?file=report1.php";
}
?>