<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // THE VULNERABILITY: No sanitization, no prepared statements.
    $query = "SELECT * FROM users WHERE username = '$user' AND password = '$pass'";
    
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo "<h2 style='color:green;'>Access Granted. Welcome, " . $row['username'] . " (Role: " . $row['role'] . ")</h2>";
    } else {
        echo "<h2 style='color:red;'>Login Failed. Incorrect credentials.</h2>";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>LogiShield Corporate Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>