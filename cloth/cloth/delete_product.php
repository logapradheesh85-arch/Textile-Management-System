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

// Fetch all products from the database
$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

// Check if the deletion request was made
if (isset($_GET['product_id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['product_id']);

    // First, fetch the product to check if it exists
    $sql_check = "SELECT * FROM products WHERE id = '$product_id'";
    $check_result = mysqli_query($conn, $sql_check);

    if (mysqli_num_rows($check_result) > 0) {
        // Product exists, proceed to delete
        $product = mysqli_fetch_assoc($check_result);

        // Delete the product image from the server if it exists
        if (!empty($product['product_image']) && file_exists($product['product_image'])) {
            unlink($product['product_image']);
        }

        // Delete the product from the database
        $sql_delete = "DELETE FROM products WHERE id = '$product_id'";

        if (mysqli_query($conn, $sql_delete)) {
            echo "Product deleted successfully!";
            header("Location: admin_dashboard.php"); // Redirect to dashboard after successful deletion
            exit();
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Product not found!";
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
    <title>Delete Product</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>
<body>

    <h2>Delete Product</h2>

    <h3>Existing Products</h3>
    <table>
        <thead>
            <tr>
                <th>Product Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($product = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . $product['name'] . "</td>";
                    echo "<td>" . $product['description'] . "</td>";
                    echo "<td>" . $product['price'] . "</td>";
                    echo "<td>" . $product['stock'] . "</td>";
                    echo "<td><a href='delete_product.php?product_id=" . $product['id'] . "'>Delete</a></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No products available.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <p><a href="admin_dashboard.php">Back to Dashboard</a></p>

</body>
</html>
