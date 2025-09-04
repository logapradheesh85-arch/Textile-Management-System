<?php
// Include the database connection file
include('db.php');

// Start session to track cart and login status
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Check if product_id is provided
if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Fetch product details from the database
    $sql = "SELECT id, name, price, stock FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);

        // Check if the product exists and if there's enough stock
        if ($product['stock'] > 0) {
            // Add the product to the cart session
            if (!isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] = [
                    'quantity' => 1
                ];
            } else {
                // If product already in cart, increment the quantity
                $_SESSION['cart'][$product_id]['quantity']++;
            }
            // Decrease stock by 1 (optional, you can decide to adjust this part)
            // mysqli_query($conn, "UPDATE products SET stock = stock - 1 WHERE id = '$product_id'");
            echo "Product added to cart!";
        } else {
            echo "Sorry, the product is out of stock.";
        }
    } else {
        echo "Product not found.";
    }
}

// Close the database connection
mysqli_close($conn);

// Redirect back to the previous page (index or product page)
header("Location: index.php");
exit();
