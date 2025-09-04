<?php
// Include the database connection file
include('db.php');

// Start session to track login status
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Query to fetch the user's orders and associated products
$sql = "SELECT o.id AS order_id, o.total_amount, o.created_at, o.order_status, 
               oi.product_id, p.name AS product_name, p.product_image
        FROM orders o
        INNER JOIN order_items oi ON o.id = oi.order_id
        INNER JOIN products p ON oi.product_id = p.id
        WHERE o.user_id = '$user_id' 
        ORDER BY o.created_at DESC";

$result = mysqli_query($conn, $sql);

// Close the connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Online Gaming Accessories Shop</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>
<body>

    <header>
        <h1>My Orders</h1>
        <nav>
            <ul>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="index.php">Home</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section>
        <h2>Your Order History</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Total Amount</th>
                        <th>Order Date</th>
                        <th>Status</th>
                        <th>Product Name</th>
                        <th>Product Image</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><a href="order_confirmation.php?order_id=<?php echo $order['order_id']; ?>"><?php echo $order['order_id']; ?></a></td>
                            <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                            <td><?php echo $order['created_at']; ?></td>
                            <td><?php echo $order['order_status']; ?></td>
                            <td><?php echo $order['product_name']; ?></td>
                            <td><img src="<?php echo $order['product_image']; ?>" alt="<?php echo $order['product_name']; ?>" width="100"></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You haven't placed any orders yet.</p>
        <?php endif; ?>
    </section>

</body>
</html>
