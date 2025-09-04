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

// Fetch all orders
$sql = "SELECT o.id, o.total_amount, o.created_at, o.order_status, u.username
        FROM orders o
        INNER JOIN users u ON o.user_id = u.id
        ORDER BY o.created_at DESC";
$result = mysqli_query($conn, $sql);

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];

    // Update order status in the database
    $update_sql = "UPDATE orders SET order_status = '$new_status' WHERE id = '$order_id'";
    if (mysqli_query($conn, $update_sql)) {
        $message = "Order status updated successfully!";
    } else {
        $message = "Error updating order status: " . mysqli_error($conn);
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
    <title>Update Order Status</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>
<body>

    <h2>Update Order Status</h2>

    <?php if (isset($message)): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <h3>Orders</h3>

    <form method="POST">
        <label for="order_id">Select Order:</label>
        <select name="order_id" id="order_id">
            <?php while ($order = mysqli_fetch_assoc($result)): ?>
                <option value="<?php echo $order['id']; ?>">
                    Order ID: <?php echo $order['id']; ?> | User: <?php echo $order['username']; ?> | Status: <?php echo $order['order_status']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label for="status">Select New Status:</label>
        <select name="status" id="status">
            <option value="Pending">Pending</option>
            <option value="Shipped">Shipped</option>
            <option value="Delivered">Delivered</option>
        </select>

        <button type="submit">Update Status</button>
    </form>

    <p><a href="admin_dashboard.php">Back to Dashboard</a></p>

</body>
</html>
