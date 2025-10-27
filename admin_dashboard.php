<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <h2>Hotel Approval Dashboard</h2>

    <?php
    if (!isset($_SESSION['admin'])) {
        echo "Unauthorized. <a href='admin_login.php'>Login as admin</a>";
        exit;
    }

    $result = $conn->query("SELECT id, name, email, is_approved FROM hotels");

    if ($result->num_rows > 0) {
        echo "<table border='1'><tr><th>Name</th><th>Email</th><th>Status</th><th>Actions</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['name']}</td>
                    <td>{$row['email']}</td>
                    <td>" . ($row['is_approved'] ? "Approved" : "Pending") . "</td>
                    <td>
                        <form method='post' action='approve_hotel.php' style='display:inline'>
                            <input type='hidden' name='hotel_id' value='{$row['id']}'>
                            <button type='submit'>Approve</button>
                        </form>
                    </td>
                </tr>";
        }
        echo "</table>";
    } else {
        echo "No hotels found.";
    }
    ?>
    <br><a href='logout.php'>Logout</a>
</body>
</html>