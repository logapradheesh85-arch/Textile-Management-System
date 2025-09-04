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

// Get the product ID from the URL
if (isset($_GET['product_id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['product_id']);
    
    // Fetch the product details from the database
    $sql = "SELECT * FROM products WHERE id = '$product_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else {
        echo "Product not found!";
        exit();
    }
} else {
    echo "Product ID not specified!";
    exit();
}

// Handle form submission to update product details
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_product'])) {
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $product_description = mysqli_real_escape_string($conn, $_POST['product_description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    
    // Handle image upload if a new image is provided
    if ($_FILES['product_image']['name']) {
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
                    // Update the product details with the new image
                    $sql = "UPDATE products SET 
                            name = '$product_name', 
                            description = '$product_description', 
                            price = '$price', 
                            stock = '$stock', 
                            product_image = '$image_upload_path' 
                            WHERE id = '$product_id'";
                } else {
                    echo "Error uploading the image!";
                }
            } else {
                echo "Only JPG, JPEG, PNG, and GIF images are allowed!";
            }
        }
    } else {
        // If no new image is uploaded, update without changing the image
        $sql = "UPDATE products SET 
                name = '$product_name', 
                description = '$product_description', 
                price = '$price', 
                stock = '$stock' 
                WHERE id = '$product_id'";
    }

    if (mysqli_query($conn, $sql)) {
        echo "Product updated successfully!";
        header("Location: admin_dashboard.php"); // Redirect to dashboard after successful update
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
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
    <title>Edit Product</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>
<body>

    <h2>Edit Product</h2>

    <form method="POST" enctype="multipart/form-data">
        <div>
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" value="<?php echo $product['name']; ?>" required>
        </div>
        <div>
            <label for="product_description">Product Description:</label>
            <textarea id="product_description" name="product_description" required><?php echo $product['description']; ?></textarea>
        </div>
        <div>
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" value="<?php echo $product['price']; ?>" required>
        </div>
        <div>
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="<?php echo $product['stock']; ?>" required>
        </div>
        <div>
            <label for="product_image">Product Image (Leave empty if not changing):</label>
            <input type="file" id="product_image" name="product_image" accept="image/*">
        </div>
        <div>
            <button type="submit" name="update_product">Update Product</button>
        </div>
    </form>

    <p><a href="admin_dashboard.php">Back to Dashboard</a></p>

</body>
</html>
