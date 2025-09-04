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

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle adding or removing items in the cart
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $product_id = $_POST['product_id'];
        $action = $_POST['action'];

        if ($action == 'remove') {
            // Remove the product from the cart
            unset($_SESSION['cart'][$product_id]);
        } elseif ($action == 'update') {
            // Update the quantity of the product in the cart
            $quantity = $_POST['quantity'];
            if ($quantity > 0) {
                $_SESSION['cart'][$product_id]['quantity'] = $quantity;
            } else {
                unset($_SESSION['cart'][$product_id]);
            }
        }
    }
}

// Fetch cart items from the session
$cart_items = $_SESSION['cart'];

// Fetch product details for cart items
$cart_products = [];
$total_price = 0;

if (count($cart_items) > 0) {
    $product_ids = implode(',', array_keys($cart_items));
    $sql = "SELECT id, name, price, product_image FROM products WHERE id IN ($product_ids)";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        while ($product = mysqli_fetch_assoc($result)) {
            $product_id = $product['id'];
            $cart_products[$product_id] = $product;
            $cart_products[$product_id]['quantity'] = $cart_items[$product_id]['quantity'];
            $cart_products[$product_id]['total_price'] = $product['price'] * $cart_items[$product_id]['quantity'];
            $total_price += $cart_products[$product_id]['total_price'];
        }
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
    <title>Your Cart - Online Gaming Accessories Shop</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>
<body>

    <header>
        <h1>Shopping Cart</h1>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="cart.php">Cart</a></li>
                <li><a href="my_orders.php">My Orders</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <section>
        <h2>Your Cart</h2>

        <?php if (count($cart_items) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_products as $product_id => $product): ?>
                        <tr>
                            <td><img src="<?php echo $product['product_image']; ?>" alt="<?php echo $product['name']; ?>" width="100"></td>
                            <td>$<?php echo $product['price']; ?></td>
                            <td>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    <input type="number" name="quantity" value="<?php echo $product['quantity']; ?>" min="1">
                                    <input type="submit" name="action" value="update">
                                </form>
                            </td>
                            <td>$<?php echo $product['total_price']; ?></td>
                            <td>
                                <form action="cart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                                    <input type="submit" name="action" value="remove" onclick="return confirm('Are you sure you want to remove this product?');">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div>
                <p><strong>Total Price: $<?php echo $total_price; ?></strong></p>
                <form action="checkout.php" method="POST">
                    <input type="submit" value="Proceed to Checkout">
                </form>
            </div>

        <?php else: ?>
            <p>Your cart is empty.</p>
        <?php endif; ?>

    </section>

</body>
</html>
