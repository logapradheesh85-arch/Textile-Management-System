<?php
// Include database connection
include('db.php');

// Start session to check admin login
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get the date 30 days ago
$date_30_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));

// SQL Query to get order history for last 30 days
$sql = "SELECT orders.id, users.username, SUM(order_items.quantity) AS total_quantity, orders.created_at 
        FROM orders 
        JOIN users ON orders.user_id = users.id 
        JOIN order_items ON orders.id = order_items.order_id 
        WHERE orders.created_at >= '$date_30_days_ago' 
        GROUP BY orders.id, users.username, orders.created_at 
        ORDER BY orders.created_at DESC";

$result = mysqli_query($conn, $sql);

// Check for query errors
if (!$result) {
    die("Query Failed: " . mysqli_error($conn)); // Debugging SQL issues
}

$total_orders = mysqli_num_rows($result); // Count total orders

// Close the connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link rel="stylesheet" href="css/admin.css"> <!-- Your CSS file -->
</head>
<body>

    <h2>Admin - Order History (Last 30 Days)</h2>
    <p><a href="admin_dashboard.php">Back to Dashboard</a> | <a href="logout.php">Logout</a></p>

    <!-- Display total orders in last 30 days -->
    <div class="order-report">
        <h3>Total Orders in Last 30 Days: <?php echo $total_orders; ?></h3>
    </div>

    <!-- Display order details -->
    <h3>Recent Orders</h3>
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Username</th>
                <th>Quantity</th>
                <th>Placed Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($total_orders > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['username']}</td>
                            <td>{$row['total_quantity']}</td>
                            <td>{$row['created_at']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No orders placed in the last 30 days.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>
