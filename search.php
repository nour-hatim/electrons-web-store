<?php
require 'db_connection.php';

$searchTerm = isset($_GET['query']) ? $_GET['query'] : '';

$searchTerm = $conn->real_escape_string($searchTerm);

$sql = "SELECT productName, category, price, image FROM products WHERE productName LIKE '%$searchTerm%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="card '.$row["category"].'">';
        echo '<a href="cards.php?productName='.urlencode($row["productName"]).'&price='.urlencode($row["price"]).'&image='.urlencode($row["image"]).'" class="card-link">';
        echo '<div class="image-container"><img src="'.$row["image"].'" alt="'.$row["productName"].'"></div>';
        echo '<div><i class="bx bx-heart" id="heart-icon"></i></div>';
        echo '<div class="container">';
        echo '<div><h5 class="product-name">'.strtoupper($row["productName"]).'</h5>';
        echo '<h6>$ '.$row["price"].'</h6></div>';
        echo '<button class="cart-btn" data-product-name="'.$row["productName"].'" data-product-price="'.$row["price"].'" data-product-image="'.$row["image"].'">Add to Cart</button>';
        echo '</div></a></div>';
    }
} else {
    echo "No results found";
}

$conn->close();
?>
