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
    
    $email = sanitize_input($_POST['email'], 'email');
    $password = sanitize_input($_POST['password'], 'password');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format.";
    } else {
        $email = $conn->real_escape_string($email);

        $sql = "SELECT id, password, is_admin FROM users WHERE email = '$email'";
        $result = $conn->query($sql);

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            $hashed_password = $user['password'];

            if (password_verify($password, $hashed_password)) {
                $_SESSION['loggedin'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $email;
                $_SESSION['is_admin'] = $user['is_admin'];

                if ($user['is_admin'] == 1) {
                    header("Location: admin_dashboard.php");
                } else {
                    header("Location: home.php");
                }
                exit();
            } else {
                $message = "Invalid password.";
            }
        } else {
            $message = "No account found with that email.";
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
        <title>Login</title>
        <link rel="icon" type="image/png" href="img/ttu.jpg">
        <link rel="stylesheet" href="login.css">
        <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    </head>
    <body>
        <header>
            <div class="header">
                <h2>Login to Your Account</h2>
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
                    <h2>Login</h2>
                    <form action="login.php" method="post">
                        <div class="input-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required placeholder="Enter your Email">
                        </div>
                        <div class="input-group">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" required placeholder="Enter your Password">
                        </div>
                        <p><?php echo htmlspecialchars($message); ?></p>
                        <button type="submit" class="login-btn">Login</button>
                    </form>
                </div>
            </section>
        </main>
    </body>
</html>
