<?php
session_start();

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

if (isset($_POST['action']) && $_POST['action'] == 'add') {
    $productName = $_POST['productName'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $description = isset($_POST['description']) ? $_POST['description'] : '';

    $product = array(
        'productName' => $productName,
        'price' => $price,
        'image' => $image,
        'description' => $description
    );

    $_SESSION['cart'][] = $product;
    header("Location: cart.php"); 
    exit();
}
?>
