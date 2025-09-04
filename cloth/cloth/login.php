<?php
// Include the database connection file
include('db.php');

// Start session to track user login status
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capture form data
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check user credentials
    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        // Fetch user data
        $user = mysqli_fetch_assoc($result);

        // Set session variables for user login
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type']; // To distinguish between user and admin

        // Redirect to appropriate page based on user type
        if ($user['user_type'] == 'admin') {
            header("Location: admin_dashboard.php"); // Admin dashboard
        } else {
            header("Location: index.php"); // User home page
        }
        exit();
    } else {
        echo "Invalid email or password!";
    }
}

// Close the connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="css/log.css"> <!-- Link to your CSS file -->
</head>
<body>

    <h2>Login</h2>

    <form method="POST" action="login.php">
        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
        </div>
        <div>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <button type="submit">Login</button>
        </div>
    </form>

    <p>Don't have an account? <a href="register.php">Register here</a></p>

</body>
</html>
