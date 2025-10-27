<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Hotel Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<?php
session_start();
session_destroy();
header("Location: login.php");
exit;
?>
</div>
</body>
</html>
