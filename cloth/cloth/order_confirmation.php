<?php
// Include the database connection file
include('db.php');

// Start session to track login status
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the order ID from the URL parameter
$order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;

if (!$order_id) {
    echo "No order ID provided.";
    exit();
}

// Fetch order details from the database using the order_id
$sql = "SELECT o.id AS order_id, o.total_amount, o.created_at, o.order_status, u.username, u.shipping_address 
        FROM orders o 
        INNER JOIN users u ON o.user_id = u.id 
        WHERE o.id = '$order_id' AND o.user_id = '{$_SESSION['user_id']}'";

$result = mysqli_query($conn, $sql);

// Check if query was successful
if (!$result) {
    die("Error in query: " . mysqli_error($conn));
}

// Check if the order exists
if (mysqli_num_rows($result) == 0) {
    echo "Order not found or you don't have permission to view it.";
    exit();
}

// Fetch order data
$order = mysqli_fetch_assoc($result);

// Fetch order items
$sql_items = "SELECT oi.product_id, p.name, oi.quantity 
              FROM order_items oi
              INNER JOIN products p ON oi.product_id = p.id
              WHERE oi.order_id = '$order_id'";

$result_items = mysqli_query($conn, $sql_items);

// Check if query was successful
if (!$result_items) {
    die("Error fetching order items: " . mysqli_error($conn));
}

// Fetch items
$order_items = [];
while ($item = mysqli_fetch_assoc($result_items)) {
    $order_items[] = $item;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Order Confirmation</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="my_orders.php">My Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section>
        <h2>Order Details</h2>
        <p><strong>Order ID:</strong> <?php echo $order['order_id']; ?></p>
        <p><strong>Order Date:</strong> <?php echo $order['created_at']; ?></p>
        <p><strong>Shipping Address:</strong> <?php echo $order['shipping_address']; ?></p>
        <p><strong>Order Status:</strong> <?php echo $order['order_status']; ?></p>
        <p><strong>Total Amount:</strong> $<?php echo $order['total_amount']; ?></p>
        </section>

</body>
</html>

<?php
// Close the connection
mysqli_close($conn);
?>
