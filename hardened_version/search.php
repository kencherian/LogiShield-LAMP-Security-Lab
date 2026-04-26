<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>LogiShield | Shipment Search</title>
</head>
<body>
    <h2>Logistics Tracking Portal (Hardened)</h2>
    <form method="GET">
        <input type="text" name="query" placeholder="Enter Shipment ID...">
        <button type="submit">Search</button>
    </form>

    <hr>

    <?php
    if (isset($_GET['query'])) {
        // 1. Capture the input
        $search = $_GET['query'];

        // 2. Sanitize the variable once for safe use
        $safe_search = htmlspecialchars($search, ENT_QUOTES, 'UTF-8');

        // 3. Display results using the safe variable
        echo "<div>Displaying results for: " . $safe_search . "</div>";
        
        // Mock search logic - Now properly protected
        echo "<p>No shipments found for ID: <strong>" . $safe_search . "</strong></p>";
    }
    ?>
</body>
</html>