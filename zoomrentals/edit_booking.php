<?php
include 'db.php';

$bookingID = $_GET['id'] ?? null;

if (!$bookingID) {
    die("Invalid booking ID.");
}

// Fetch current booking info
$result = $conn->query("
    SELECT * FROM Booking WHERE BookingID = $bookingID
");

if ($result->num_rows !== 1) {
    die("Booking not found.");
}

$booking = $result->fetch_assoc();

// Fetch dropdown data
$customers = $conn->query("SELECT CustomerID, FullName FROM Customer");
$vehicles = $conn->query("SELECT VehicleID, VehicleBrand, VehicleModel FROM Vehicle");

if (isset($_POST['submit'])) {
    $customerID = (int)$_POST['CustomerID'];
    $vehicleID = (int)$_POST['VehicleID'];
    $pickupLocation = $conn->real_escape_string($_POST['PickupLocation']);
    $pickupDate = $_POST['PickupDate'];
    $returnLocation = $conn->real_escape_string($_POST['ReturnLocation']);
    $returnDate = $_POST['ReturnDate'];
    $bookingStatus = $conn->real_escape_string($_POST['BookingStatus']);

    $update = $conn->query("
        UPDATE Booking
        SET CustomerID = $customerID,
            VehicleID = $vehicleID,
            PickupLocation = '$pickupLocation',
            PickupDate = '$pickupDate',
            ReturnLocation = '$returnLocation',
            ReturnDate = '$returnDate',
            BookingStatus = '$bookingStatus'
        WHERE BookingID = $bookingID
    ");

    if ($update) {
        header("Location: booking.php");
        exit();
    } else {
        echo "Error updating booking: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; }

        body {
            background: url('images/edit.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glass-box {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 40px;
            width: 900px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2 {
            text-align: center;
            font-size: 1.8rem;
            color: black;
            margin-bottom: 30px;
        }

        form {
            width: 100%;
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .form-column {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            margin-top: 12px;
            color: #333;
        }

        input, select {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        .form-footer {
            width: 100%;
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        button {
            padding: 12px;
            width: 200px;
            background-color: #e100ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #003fcc;
        }

        .link-group {
            margin-top: 20px;
            text-align: center;
        }

        .link-group a {
            text-decoration: none;
            margin: 0 10px;
            color: #333;
            font-weight: 600;
        }

        .link-group a:hover {
            text-decoration: underline;
        }

        .message {
            margin-bottom: 10px;
            font-weight: 600;
            text-align: center;
        }

        .message.success {
            color: green;
        }

        .message.error {
            color: red;
        }
    </style>
</head>
<body>

<div class="glass-box">
    <h2>Edit Booking #<?= $bookingID ?></h2>

    <?php if (isset($msg)): ?>
        <div class="message <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-column">
            <label>Return Location:</label>
            <input type="text" name="ReturnLocation" value="<?= htmlspecialchars($booking['ReturnLocation']) ?>" required>

            <label>Return Date:</label>
            <input type="datetime-local" name="ReturnDate" value="<?= date('Y-m-d\TH:i', strtotime($booking['ReturnDate'])) ?>" required>

            <label>Status:</label>
            <select name="BookingStatus" required>
                <option value="Booked" <?= $booking['BookingStatus'] === 'Booked' ? 'selected' : '' ?>>Booked</option>
                <option value="Completed" <?= $booking['BookingStatus'] === 'Completed' ? 'selected' : '' ?>>Completed</option>
                <option value="Cancelled" <?= $booking['BookingStatus'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>
        </div>

        <div class="form-column">
            <label>Customer:</label>
            <select name="CustomerID" required>
                <?php while ($c = $customers->fetch_assoc()): ?>
                    <option value="<?= $c['CustomerID'] ?>" <?= $c['CustomerID'] == $booking['CustomerID'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['FullName']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Vehicle:</label>
            <select name="VehicleID" required>
                <?php while ($v = $vehicles->fetch_assoc()): ?>
                    <option value="<?= $v['VehicleID'] ?>" <?= $v['VehicleID'] == $booking['VehicleID'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($v['VehicleBrand'] . ' ' . $v['VehicleModel']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Pickup Location:</label>
            <input type="text" name="PickupLocation" value="<?= htmlspecialchars($booking['PickupLocation']) ?>" required>

            <label>Pickup Date:</label>
            <input type="datetime-local" name="PickupDate" value="<?= date('Y-m-d\TH:i', strtotime($booking['PickupDate'])) ?>" required>
        </div>

        <div class="form-footer">
            <button type="submit" name="submit">Save Changes</button>
        </div>
    </form>

    <div class="link-group">
        <a href="booking.php">Back to Booking List</a>
    </div>
</div>

</body>
</html>



