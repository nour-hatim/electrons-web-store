<?php
session_start();
require 'db_connection.php';

$message = ''; 

function sanitize_input($data, $type) {
    switch ($type) {
        case 'string':
            return filter_var(trim($data), FILTER_SANITIZE_STRING);
        case 'email':
            return filter_var(trim($data), FILTER_SANITIZE_EMAIL);
        case 'password':
            return trim($data);
        default:
            return trim($data);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize_input($_POST['name'], 'string');
    $email = sanitize_input($_POST['email'], 'email');
    $password = sanitize_input($_POST['password'], 'password');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        $email = $conn->real_escape_string($email);

        $sql = "SELECT id FROM users WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $message = "Email already taken.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashed_password')";

            if ($conn->query($sql)) {
                header("Location: home.php");
                exit();
            } else {
                $message = "Signup failed. Please try again.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<link rel="icon" type="image/png" href="img/ttu.jpg">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Signup</title>
        <link rel="icon" type="image/png" href="img/ttu.jpg">
        <link rel="stylesheet" href="login.css">
        <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    </head>
    <body>
        <header>
            <div class="header">
                <h2>Create Your Account</h2>
            </div>
            <nav>
                <div class="navbar" id="navbar">
                    <ul class="nav-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
            </nav>
        </header>

        <main>
            <section class="login-section">
                <div class="login-container">
                    <h2>Signup</h2>
                    <form action="" method="post">
                        <div class="input-group">
                            <label for="name">Name:</label>
                            <input type="text" id="name" name="name" required placeholder="Enter your Name">
                        </div>
                        <div class="input-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your Email">
                        </div>
                        <div class="input-group">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" required placeholder="Enter your Password">
                        </div>
                        <p><?php echo htmlspecialchars($message); ?></p>
                        <button type="submit" class="login-btn">Signup</button>
                    </form>
                </div>
            </section>
        </main>
    </body>
</html>
