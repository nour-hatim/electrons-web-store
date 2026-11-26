<?php
session_start();
require 'db_connection.php';

if (!isset($_SESSION['loggedin']) || $_SESSION['is_admin'] != 1) {
    header("Location: login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        $productName = $_POST['productName'];

        if ($action === 'add') {
            $price = $_POST['price'];
            $image = $_POST['image'];
            $description = $_POST['description'];
            $category = $_POST['category'];

            $stmt = $conn->prepare("INSERT INTO products (productName, price, image, description, category) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $productName, $price, $image, $description, $category);
            if ($stmt->execute()) {
                $message = 'Product added successfully!';
            } else {
                $message = 'Failed to add product.';
            }
        } elseif ($action === 'update') {
            $price = $_POST['price'];
            $image = $_POST['image'];
            $description = $_POST['description'];
            $category = $_POST['category'];

            $stmt = $conn->prepare("UPDATE products SET price = ?, image = ?, description = ?, category = ? WHERE productName = ?");
            $stmt->bind_param("sssss", $price, $image, $description, $category, $productName);
            if ($stmt->execute()) {
                $message = 'Product updated successfully!';
            } else {
                $message = 'Failed to update product.';
            }
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM products WHERE productName = ?");
            $stmt->bind_param("s", $productName);
            if ($stmt->execute()) {
                $message = 'Product deleted successfully!';
            } else {
                $message = 'Failed to delete product.';
            }
        }
    }
}

$sql = "SELECT productName, price, image, description, category FROM products";
$result = $conn->query($sql);

$products = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <header>
        <h1>Admin Dashboard</h1>
    </header>
    <main>
        <section class="form-section">
            <h2>Add New Product</h2>
            <form method="post">
                <input type="hidden" name="action" value="add">
                <div class="form-group">
                    <label for="productName">Product Name:</label>
                    <input type="text" id="productName" name="productName" required>
                </div>
                <div class="form-group">
                    <label for="price">Price:</label>
                    <input type="text" id="price" name="price" required>
                </div>
                <div class="form-group">
                    <label for="image">Image URL:</label>
                    <input type="text" id="image" name="image" required>
                </div>
                <div class="form-group">
                    <label for="description">Description:</label>
                    <textarea id="description" name="description" required></textarea>
                </div>
                <div class="form-group">
                    <label for="category">Category:</label>
                    <input type="text" id="category" name="category" required>
                </div>
                <button type="submit">Add Product</button>
            </form>
        </section>
        <section class="products-section">
            <h2>Existing Products</h2>
            <?php if ($message): ?>
            <p class="message"><?php echo htmlspecialchars($message); ?></p>
            <?php endif; ?>
            <?php foreach ($products as $product): ?>
            <div class="card">
                <div class="image-container">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['productName']); ?>">
                </div>
                <div class="card-content">
                    <h3><?php echo htmlspecialchars($product['productName']); ?></h3>
                    <p>Price: $<?php echo htmlspecialchars($product['price']); ?></p>
                    <p>Description: <?php echo htmlspecialchars($product['description']); ?></p>
                    <p>Category: <?php echo htmlspecialchars($product['category']); ?></p>
                    <form method="post" class="update-form">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="productName" value="<?php echo htmlspecialchars($product['productName']); ?>">
                        <div class="form-group">
                            <label for="price_<?php echo htmlspecialchars($product['productName']); ?>">Price:</label>
                            <input type="text" id="price_<?php echo htmlspecialchars($product['productName']); ?>" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="image_<?php echo htmlspecialchars($product['productName']); ?>">Image URL:</label>
                            <input type="text" id="image_<?php echo htmlspecialchars($product['productName']); ?>" name="image" value="<?php echo htmlspecialchars($product['image']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description_<?php echo htmlspecialchars($product['productName']); ?>">Description:</label>
                            <textarea id="description_<?php echo htmlspecialchars($product['productName']); ?>" name="description" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="category_<?php echo htmlspecialchars($product['productName']); ?>">Category:</label>
                            <input type="text" id="category_<?php echo htmlspecialchars($product['productName']); ?>" name="category" value="<?php echo htmlspecialchars($product['category']); ?>" required>
                        </div>
                        <button type="submit">Update</button>
                    </form>
                    <form method="post" class="delete-form" style="display:inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="productName" value="<?php echo htmlspecialchars($product['productName']); ?>">
                        <button type="submit">Delete</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </section>
    </main>
</body>
</html>
