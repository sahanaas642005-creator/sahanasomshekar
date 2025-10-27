<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Add Room Type</title>
</head>
<body>
    <h2>Add Room Types</h2>
    <?php
    if (!isset($_SESSION['hotel'])) {
        echo "Unauthorized. <a href='login.php'>Login as hotel</a>";
        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $type = $_POST['room_type'];
        $price = $_POST['price'];
        $hotel_id = $_SESSION['hotel_id'];

        $stmt = $conn->prepare("INSERT INTO room_types (hotel_id, room_type, price) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $hotel_id, $type, $price);
        $stmt->execute();
        echo "Room type added successfully.";
    }
    ?>

    <form method="post">
        Room Type: <input type="text" name="room_type" required><br>
        Price: <input type="number" name="price" step="0.01" required><br>
        <button type="submit">Add Room</button>
    </form>
</body>
</html>