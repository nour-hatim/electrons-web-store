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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $email = sanitize_input($_POST['login_email'], 'email');
    $password = sanitize_input($_POST['login_password'], 'password');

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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signup'])) {
    $name = sanitize_input($_POST['signup_name'], 'string');
    $email = sanitize_input($_POST['signup_email'], 'email');
    $password = sanitize_input($_POST['signup_password'], 'password');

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
    <title>Sign Up / Sign In</title>
    <link rel="stylesheet" href="ssd.css">
</head>
<body>
    <div class="form-container">
        <div class="form-toggle">
            <button id="signInToggle">Sign In</button>
            <button id="signUpToggle">Sign Up</button>
        </div>

        <form id="signInForm" class="active" action="index.php" method="post">
            <h2>Sign In</h2>
            <input type="email" name="login_email" id="login_email" placeholder="Email" required>
            <input type="password" name="login_password" id="login_password" placeholder="Password" required>
            <button type="submit" name="login">Sign In</button>
            <p>Don't have an account? <a href="#" id="signUpLink">Sign Up</a></p>
        </form>

        <form id="signUpForm" action="index.php" method="post">
            <h2>Sign Up</h2>
            <input type="text" name="signup_name" placeholder="Username" required>
            <input type="email" name="signup_email" placeholder="Email" required>
            <input type="password" name="signup_password" placeholder="Password" required>
            <input type="password" name="signup_confirm_password" placeholder="Confirm Password" required>
            <button type="submit" name="signup">Sign Up</button>
            <p>Already have an account? <a href="#" id="signInLink">Sign In</a></p>
        </form>
    </div>
    
    <script src="ssj.js"></script>
</body>
</html>
