<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Booking History</title>
</head>
<body>
    <h2>Your Booking History</h2>
    <?php
    if (!isset($_SESSION['user'])) {
        echo "Please <a href='login.php'>login</a> to view your booking history.";
        exit;
    }

    $username = $_SESSION['user'];
    $stmt = $conn->prepare("SELECT b.id, h.name AS hotel_name, b.customer_name, b.check_in_date, b.check_out_date, b.rooms_booked
                            FROM bookings b
                            JOIN hotels h ON b.hotel_id = h.id
                            WHERE b.customer_name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<table border='1'><tr><th>Hotel</th><th>Check-in</th><th>Check-out</th><th>Rooms</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['hotel_name']}</td>
                    <td>{$row['check_in_date']}</td>
                    <td>{$row['check_out_date']}</td>
                    <td>{$row['rooms_booked']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "No bookings found.";
    }
    ?>
</body>
</html>