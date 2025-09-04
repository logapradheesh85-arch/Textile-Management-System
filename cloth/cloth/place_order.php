<?php
session_start();
include('db.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get user inputs from the form
    $user_id = $_SESSION['user_id'];
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment_method = $_POST['payment_method'];
    $total_price = $_POST['total_price']; // Total price from the form

    // Start a transaction to ensure all steps are completed successfully
    mysqli_begin_transaction($conn);

    try {
        // Insert order into the orders table (make sure the table exists)
        $sql = "INSERT INTO orders (user_id, shipping_address, payment_method, total_amount) VALUES ('$user_id', '$address', '$payment_method', '$total_price')";
        if (!mysqli_query($conn, $sql)) {
            throw new Exception('Error inserting order into orders table: ' . mysqli_error($conn));
        }

        // Get the newly inserted order ID
        $order_id = mysqli_insert_id($conn);

        // Insert each cart item into the order_items table and reduce stock in the products table
        foreach ($_SESSION['cart'] as $product_id => $item) {
            $quantity = $item['quantity'];
            $price = $item['price'];
            $total_item_price = $quantity * $price; // Calculate total price for this item

            // Insert order details for each cart item
            $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$product_id', '$quantity', '$price')";
            if (!mysqli_query($conn, $sql_item)) {
                throw new Exception('Error inserting order item: ' . mysqli_error($conn));
            }

            // Fetch current stock from products table
            $sql_stock = "SELECT stock FROM products WHERE id = '$product_id'";
            $result_stock = mysqli_query($conn, $sql_stock);
            if ($result_stock && mysqli_num_rows($result_stock) > 0) {
                $product = mysqli_fetch_assoc($result_stock);
                $current_stock = $product['stock'];

                // Ensure there is enough stock to reduce
                if ($current_stock >= $quantity) {
                    // Reduce the stock in the products table
                    $new_stock = $current_stock - $quantity;
                    $sql_update_stock = "UPDATE products SET stock = '$new_stock' WHERE id = '$product_id'";
                    if (!mysqli_query($conn, $sql_update_stock)) {
                        throw new Exception('Error updating stock: ' . mysqli_error($conn));
                    }
                } else {
                    throw new Exception('Not enough stock for product ID ' . $product_id);
                }
            } else {
                throw new Exception('Product not found for ID ' . $product_id);
            }
        }

        // Commit the transaction
        mysqli_commit($conn);

        // Clear the cart after placing the order
        unset($_SESSION['cart']);

        // Redirect to a confirmation page
        header("Location: order_confirmation.php?order_id=$order_id");
        exit();
    } catch (Exception $e) {
        // Rollback the transaction in case of an error
        mysqli_roll_back($conn);
        echo "Error: " . $e->getMessage();
    }

    // Close the database connection
    mysqli_close($conn);
}
?>