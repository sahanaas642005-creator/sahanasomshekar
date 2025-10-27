<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>
<body>
    <h2>Welcome to your dashboard</h2>
    <?php
    if (isset($_SESSION['user'])) {
        echo "Logged in as User: " . $_SESSION['user'];
    } elseif (isset($_SESSION['hotel'])) {
        echo "Logged in as Hotel: " . $_SESSION['hotel'];
    } else {
        echo "You are not logged in. <a href='login.php'>Login</a>";
        exit;
    }
    ?>
    <br><br>
    <a href="logout.php">Logout</a>
</body>
</html>