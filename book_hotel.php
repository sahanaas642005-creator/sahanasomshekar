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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['user'])) {
    $hotel_id = $_POST['hotel_id'];
    $customer_name = $_POST['customer_name'];
    $check_in = $_POST['check_in_date'];
    $check_out = $_POST['check_out_date'];
    $rooms = $_POST['rooms_booked'];

    $stmt = $conn->prepare("INSERT INTO bookings (hotel_id, customer_name, check_in_date, check_out_date, rooms_booked)
                            VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $hotel_id, $customer_name, $check_in, $check_out, $rooms);

    if ($stmt->execute()) {
        echo "Booking successful! <a href='booking.php'>Book another</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "Unauthorized or invalid request.";
}
?>
</div>
</body>
</html>
