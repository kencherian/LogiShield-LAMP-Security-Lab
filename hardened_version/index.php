<?php
include 'db.php'; 

// Initialize a variable to store the login status message
$status_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Capture the input from the form
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    // 2. YOUR SECURE SNIPPET: Prepared Statement
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $user); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $row = $result->fetch_assoc()) {
        // 3. Password Check (Direct comparison for now, as we used plain text in the DB)
        if ($pass === $row['password']) { 
            $status_message = "<h2 style='color:green;'>Access Granted. Welcome, " . htmlspecialchars($row['username']) . "</h2>";
        } else {
            $status_message = "<h2 style='color:red;'>Invalid Credentials.</h2>";
        }
    } else {
        $status_message = "<h2 style='color:red;'>Invalid Credentials.</h2>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>LogiShield | Secure Login</title>
</head>
<body>
    <h2>LogiShield Corporate Login</h2>
    
    <?php echo $status_message; ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>