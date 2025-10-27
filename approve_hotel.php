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
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['admin'])) {
    $hotel_id = $_POST['hotel_id'];
    $stmt = $conn->prepare("UPDATE hotels SET is_approved = 1 WHERE id = ?");
    $stmt->bind_param("i", $hotel_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: admin_dashboard.php");
exit;
?>
</div>
</body>
</html>
