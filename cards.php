<?php
require 'db_connection.php';

$productName = isset($_GET['productName']) ? $conn->real_escape_string($_GET['productName']) : 'Unknown';

$sql = "SELECT productName, price, image, description FROM products WHERE productName='$productName'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $price = $row['price'];
    $image = $row['image'];
    $description = $row['description'];
} else {
    $productName = 'Product not found';
    $price = 'N/A';
    $image = 'default-image.jpg';
    $description = 'No description available.';
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<link rel="icon" type="image/png" href="img/ttu.jpg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cards.css">
    <title>Product Details</title>
    <script>
        function addToCart(productName, price, image) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'add_to_cart.php', true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if (xhr.status === 200) {
                    alert('Product added to cart!');
                } else {
                    alert('Error adding product to cart.');
                }
            };
            xhr.send('productName=' + encodeURIComponent(productName) + '&price=' + encodeURIComponent(price) + '&image=' + encodeURIComponent(image) + '&action=add');
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('.cart-btn').addEventListener('click', function() {
                var productName = this.getAttribute('data-product-name');
                var price = this.getAttribute('data-product-price');
                var image = this.getAttribute('data-product-image');
                addToCart(productName, price, image);
            });
        });
    </script>
</head>
<body>
    <div class="card">
        <div class="image-container">
            <img src="<?php echo htmlspecialchars($image); ?>" alt="Product Image">
        </div>
        <div class="card-content">
            <h3><?php echo htmlspecialchars($productName); ?></h3>
            <p>Price: $<?php echo htmlspecialchars($price); ?></p>
            <p><?php echo htmlspecialchars($description); ?></p>
            <button class="cart-btn" data-product-name="<?php echo htmlspecialchars($productName); ?>" data-product-price="<?php echo htmlspecialchars($price); ?>" data-product-image="<?php echo htmlspecialchars($image); ?>">Add to Cart</button>
        </div>
    </div>
</body>
</html>
