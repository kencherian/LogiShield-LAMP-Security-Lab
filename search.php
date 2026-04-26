<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>LogiShield | Shipment Search</title>
</head>
<body>
    <h2>Logistics Tracking Portal</h2>
    <form method="GET">
        <input type="text" name="query" placeholder="Enter Shipment ID...">
        <button type="submit">Search</button>
    </form>

    <hr>

    <?php
    if (isset($_GET['query'])) {
        $search = $_GET['query'];
        // VULNERABILITY: Directly echoing user input without sanitization
        echo "<div>Displaying results for: " . htmlspecialchars($search) . "</div>";
        // Mock search logic
        echo "<p>No shipments found for ID: <strong>" . $search . "</strong></p>";
    }
    ?>
</body>
</html>