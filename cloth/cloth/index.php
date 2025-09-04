<?php
// Include the database connection file
include('db.php');

// Start session to track login status
session_start();

// Check if the user is logged in
$is_logged_in = isset($_SESSION['user_id']);

// Query to fetch products for the home page
$sql = "SELECT id, name, description, price, product_image, stock FROM products";
$result = mysqli_query($conn, $sql);

// Close the connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Textile Management System</title>
    <link rel="stylesheet" href="css/in.css"> <!-- Link to your CSS file -->
</head>
<body>

    <header>
        <h1>Welcome to the Online Textile Shop</h1>
        <nav>
            <ul>
                <li><a href="cart.php">Cart</a></li>
                <?php if ($is_logged_in): ?>
                    <li><a href="my_orders.php">My Orders</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <section>
        <h2>Available Products</h2>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="product-list">
                <?php while ($product = mysqli_fetch_assoc($result)): ?>
                    <div class="product">
                        <img src="<?php echo $product['product_image']; ?>" alt="<?php echo $product['name']; ?>" width="200">
                        <h3><?php echo $product['name']; ?></h3>
                        <p><?php echo $product['description']; ?></p>
                        <p>Price: $<?php echo $product['price']; ?></p>
                        <p>Stock: <?php echo $product['stock']; ?></p>

                        <!-- Check stock and conditionally disable the button -->
                        <form action="add_to_cart.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            
                            <?php if ($product['stock'] == 0): ?>
                                <button type="button" disabled>Out of Stock</button>
                            <?php else: ?>
                                <?php if ($is_logged_in): ?>
                                    <button type="submit">Add to Cart</button>
                                <?php else: ?>
                                    <button type="button" onclick="window.location.href='login.php'">Login to Add to Cart</button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </form>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No products available at the moment.</p>
        <?php endif; ?>
    </section>

</body>
</html>
