<?php
// Show all PHP errors
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Start session
session_start();

// Include your database config
include '../config.php'; // Make sure the path points correctly to your config.php

$error = ''; // Initialize error message

// Check if form is submitted
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check the admins table
    $query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        die("Query failed: " . mysqli_error($conn)); // Debug if query fails
    }

    if (mysqli_num_rows($result) > 0) {
        // Login successful, set session
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php"); // Redirect to dashboard
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #6C63FF, #3F3D56);
        }
        .login-container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
        }
        input[type=text], input[type=password] {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            transition: 0.3s;
        }
        input[type=text]:focus, input[type=password]:focus {
            border-color: #6C63FF;
            outline: none;
        }
        input[type=submit] {
            width: 100%;
            padding: 12px;
            background: #6C63FF;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }
        input[type=submit]:hover {
            background: #5753c9;
        }
        .error-msg {
            color: red;
            text-align: center;
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <form method="post" action="">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="login" value="Login">
        </form>
        <?php if($error) { echo "<div class='error-msg'>$error</div>"; } ?>
    </div>
</body>
</html>


