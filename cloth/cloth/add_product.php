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

// Handle add product form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_product'])) {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    
    // Handle image upload
    $image_name = $_FILES['product_image']['name'];
    $image_temp_name = $_FILES['product_image']['tmp_name'];
    $image_error = $_FILES['product_image']['error'];

    if ($image_error == 0) {
        $image_extension = pathinfo($image_name, PATHINFO_EXTENSION);
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        // Check if the image extension is allowed
        if (in_array(strtolower($image_extension), $allowed_extensions)) {
            $image_new_name = uniqid('', true) . '.' . $image_extension;
            $image_upload_path = 'uploads/' . $image_new_name;

            // Move the uploaded image to the 'uploads' folder
            if (move_uploaded_file($image_temp_name, $image_upload_path)) {
                // Get current date for created_at field
                $created_at = date('Y-m-d H:i:s');
                
                // Insert product details into the database (with image URL and stock)
                $sql = "INSERT INTO products (name, description, price, stock, product_image, created_at) 
                        VALUES ('$product_name', '$product_description', '$price', '$stock', '$image_upload_path', '$created_at')";
                
                if (mysqli_query($conn, $sql)) {
                    echo "Product added successfully!";
                } else {
                    echo "Error: " . mysqli_error($conn);
                }
            } else {
                echo "Error uploading the image!";
            }
        } else {
            echo "Only JPG, JPEG, PNG, and GIF images are allowed!";
        }
    } else {
        echo "Error with the image upload!";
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
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>
<body>

    <h2>Add New Product</h2>
    <form method="POST" enctype="multipart/form-data">
        <div>
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" required>
        </div>
        <div>
            <label for="product_description">Product Description:</label>
            <textarea id="product_description" name="product_description" required></textarea>
        </div>
        <div>
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" required>
        </div>
        <div>
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" required>
        </div>
        <div>
            <label for="product_image">Product Image:</label>
            <input type="file" id="product_image" name="product_image" accept="image/*" required>
        </div>
        <div>
            <button type="submit" name="add_product">Add Product</button>
        </div>
    </form>

</body>
</html>
