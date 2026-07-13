<?php
session_start();
require '../includes/common.php';

if (!isset($_SESSION['email']) || $_SESSION['email'] !== 'mbiakopclinton@gmail.com') {
    header('location: ../index.php');
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $price = (int) $_POST['price'];
    $description = mysqli_real_escape_string($con, trim($_POST['description']));
    $category = mysqli_real_escape_string($con, trim($_POST['category']));

    $targetDir = '../images/';
    $fileName = basename($_FILES['image']['name']);
    $targetFile = $targetDir . $fileName;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($imageFileType, $allowedTypes)) {
        $message = 'Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.';
        $uploadOk = 0;
    }

    if ($uploadOk && move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
        $imagePath = 'images/' . $fileName;
        $query = "INSERT INTO products (name, price, description, category, image) VALUES ('$name', '$price', '$description', '$category', '$imagePath')";
        if (mysqli_query($con, $query)) {
            $message = 'Product added successfully.';
        } else {
            $message = 'Unable to save product. Please try again.';
        }
    } else if ($uploadOk) {
        $message = 'Image upload failed.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5">
    <h2 class="mb-4">Administrator Dashboard</h2>
    <?php if ($message) { echo '<div class="alert alert-info">' . htmlspecialchars($message) . '</div>'; } ?>
    <div class="card p-4">
        <h4>Add New Product</h4>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Price (CFA)</label>
                <input type="number" name="price" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" class="form-control" placeholder="e.g. Building Materials" required>
            </div>
            <div class="form-group">
                <label>Product Image</label>
                <input type="file" name="image" class="form-control-file" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Product</button>
            <a href="../products.php" class="btn btn-secondary ml-2">View Products</a>
        </form>
    </div>
</div>
</body>
</html>
