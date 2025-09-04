<?php
// Include the database connection file
include('db.php');

// Start session to track cart and login status
session_start();

// Check if the user is logged in
$is_logged_in = isset($_SESSION['user_id']);
if (!$is_logged_in) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Fetch cart items from the session
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Initialize total price
$total_price = 0;

// Fetch product details for cart items
if (count($cart_items) > 0) {
    $product_ids = implode(',', array_keys($cart_items));
    $sql = "SELECT id, name, price, product_image FROM products WHERE id IN ($product_ids)";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($product = mysqli_fetch_assoc($result)) {
            $product_id = $product['id'];

            // Add product details and quantity to the cart
            $cart_items[$product_id]['name'] = $product['name'];
            $cart_items[$product_id]['price'] = $product['price'];
            $cart_items[$product_id]['product_image'] = $product['product_image']; // Optional, for displaying product images
            $cart_items[$product_id]['quantity'] = $_SESSION['cart'][$product_id]['quantity']; // Quantity from the session
            $cart_items[$product_id]['total_price'] = $product['price'] * $_SESSION['cart'][$product_id]['quantity']; // Total price per item
            $total_price += $cart_items[$product_id]['total_price']; // Add to total price
        }
    }
} else {
    // Redirect if the cart is empty
    header("Location: cart.php");
    exit();
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Online Gaming Accessories Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>Checkout</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section>
        <h2>Review Your Cart</h2>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total Price</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $product_id => $item): ?>
                    <tr>
                        <td>
                            <img src="<?php echo $item['product_image']; ?>" alt="<?php echo $item['name']; ?>" width="50" height="50"> 
                            <?php echo $item['name']; ?>
                        </td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo number_format($item['total_price'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h3>Total Price: $<?php echo number_format($total_price, 2); ?></h3>

        <h3>Enter Shipping Address</h3>
        <form action="place_order.php" method="POST">
            <label for="address">Shipping Address:</label>
            <textarea id="address" name="address" required></textarea>

            <label for="payment">Payment Method:</label>
            <select id="payment" name="payment_method" required>
                <option value="credit_card">Credit Card</option>
                <option value="paypal">PayPal</option>
                <option value="cashondelivery">Cash on Delivery</option>
            </select>

            <input type="hidden" name="total_price" value="<?php echo $total_price; ?>"> <!-- Hidden total price -->
            <input type="submit" value="Place Order">
        </form>
    </section>

</body>
</html>
