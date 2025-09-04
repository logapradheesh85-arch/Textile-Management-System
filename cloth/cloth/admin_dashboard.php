<?php
// Include the database connection file
include('db.php');

// Start session to track login status
session_start();

// Check if the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php"); // Redirect to login if not an admin
    exit();
}

// Close the connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/ad.css"> <!-- Link to your CSS file -->
</head>
<body>

    <h2>Welcome, Admin - Dashboard</h2>
    <p><a href="logout.php">Logout</a></p> <!-- Logout link -->

    <nav>
        <ul>
            <li><a href="add_product.php">Add Product</a></li>
            <li><a href="edit_product.php">Edit Product</a></li>
            <li><a href="delete_product.php">Delete Product</a></li>
            <li><a href="order_history.php">Order History (Last 30 Days)</a></li>
            <li><a href="update_order_status.php">Update Order Status</a></li> <!-- New link -->
        </ul>
    </nav>
    <p>Select an action from the menu above to manage products or view orders.</p>

</body>
</html>
