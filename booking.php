<?php
include 'db.php';
if (!isset($_SESSION['user'])) {
    echo "Please <a href='login.php'>login</a> to book hotels.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Book a Hotel</title>
</head>
<body>
    <h2>Book a Hotel</h2>

    <?php
    $sql = "SELECT h.id, h.name, h.email, 
                   GROUP_CONCAT(CONCAT(rt.room_type, ' ($', rt.price, ')') SEPARATOR ', ') AS room_types 
            FROM hotels h 
            LEFT JOIN room_types rt ON h.id = rt.hotel_id 
            WHERE h.is_approved = 1 
            GROUP BY h.id";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<form method='post' action='book_hotel.php'>";
        echo "Select Hotel: <select name='hotel_id'>";
        while ($row = $result->fetch_assoc()) {
            $hotelInfo = $row['name'] . " - Rooms: " . $row['room_types'];
            echo "<option value='" . $row['id'] . "'>" . $hotelInfo . "</option>";
        }
        echo "</select><br>";
        echo "Check-in Date: <input type='date' name='check_in_date' required><br>";
        echo "Check-out Date: <input type='date' name='check_out_date' required><br>";
        echo "Rooms Booked: <input type='number' name='rooms_booked' required><br>";
        echo "<input type='submit' value='Book'>";
        echo "</form>";
    } else {
        echo "No approved hotels available.";
    }
    ?>
</body>
</html>
