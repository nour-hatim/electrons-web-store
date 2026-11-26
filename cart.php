<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_POST['action']) && $_POST['action'] == 'remove') {
    $productName = $_POST['productName'];
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['productName'] === $productName) {
            unset($_SESSION['cart'][$key]);
            echo 'Product removed from cart!';
            break;
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

$cartItems = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$totalPrice = 0;
$totalItems = count($cartItems);

foreach ($cartItems as $item) {
    $totalPrice += $item['price'];
}

function displayCartItem($productName, $price, $image, $description) {
    return "
    <div class='card'>
        <div class='image-container'>
            <img src='$image' alt='Product Image'>
        </div>
        <div class='card-content'>
            <h3>$productName</h3>
            <p>Price: \$$price</p>
            <p>Description: $description</p>
            <form method='post'>
                <input type='hidden' name='productName' value='$productName'>
                <input type='hidden' name='action' value='remove'>
                <button class='cart-btn' type='submit'>Remove from Cart</button>
            </form>
        </div>
    </div>
    ";
}
?>
<!DOCTYPE html>
<html lang="en">
<link rel="icon" type="image/png" href="img/ttu.jpg">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="cards.css">
    <title>Shopping Cart</title>
    <style>
        .header-content {
            text-align: center;
            margin-bottom: 20px;
        }
        .cart-info {
            display: flex;
            justify-content: center;
            gap: 20px; 
            margin-top: 10px;
        }
        .cart-info p {
            margin: 0;
            font-weight: bold;
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <header class="header-content">
        <h1>Shopping Cart</h1>
        <div class="cart-info">
            <p>Total Items: <?php echo $totalItems; ?></p>
            <p>Total Price: $<?php echo $totalPrice; ?></p>
        </div>
        <a href="home.php">Back to Products</a>
    </header>
    <main id="cart">
        <?php
        if (empty($cartItems)) {
            echo "<p>Your cart is empty.</p>";
        } else {
            foreach ($cartItems as $item) {
                echo displayCartItem($item['productName'], $item['price'], $item['image'], $item['description']);
            }
        }
        ?>
    </main>
</body>
</html>
