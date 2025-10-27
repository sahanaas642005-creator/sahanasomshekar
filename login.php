<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Login Page</title>
</head>
<body>
    <h2>Login</h2>

    <!-- User Login -->
    <h3>User Login</h3>
    <form method="post" action="login_user.php">
        Username: <input type="text" name="username" required><br>
        Password: <input type="password" name="password" required><br>
        <button type="submit">Login as User</button>
    </form>

    <!-- Hotel Login -->
    <h3>Hotel Login</h3>
    <form method="post" action="login_hotel.php">
        Hotel Email: <input type="email" name="email" required><br>
        Password: <input type="password" name="password" required><br>
        <button type="submit">Login as Hotel</button>
    </form>

    <!-- Admin Login -->
    <h3>Admin Login</h3>
    <form method="post" action="admin_login.php">
        Admin Username: <input type="text" name="admin_username" required><br>
        Password: <input type="password" name="admin_password" required><br>
        <button type="submit">Login as Admin</button>
    </form>

    <hr>

    <p>
        Don't have an account? <br>
        <a href="register_user.php">Register as User</a> |
        <a href="register_hotel.php">Register your Hotel</a>
    </p>
</body>
</html>
