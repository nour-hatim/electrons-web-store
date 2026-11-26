<?php
// Copy this file to db_connection.php and fill in your own database login.
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ELECTRONS";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
