<?php
include 'db.php';
$msg = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $CustomerID = (int)$_POST['CustomerID'];
    $VehicleID = (int)$_POST['VehicleID'];
    $PickupLocation = $conn->real_escape_string($_POST['PickupLocation']);
    $PickupDate = $_POST['PickupDate'];
    $ReturnLocation = $conn->real_escape_string($_POST['ReturnLocation']);
    $ReturnDate = $_POST['ReturnDate'];
    $BookingStatus = $conn->real_escape_string($_POST['BookingStatus']);

    // Promo code validation
    $PromoCode = trim($_POST['PromoCode']);
    if ($PromoCode !== "" && !preg_match('/^\d{6}$/', $PromoCode)) {
        $msg = "Error: Promo code must be exactly 6 digits.";
    } else {
        $PromoCode = $conn->real_escape_string($PromoCode);

        // Insert booking
        $sql = "INSERT INTO Booking (CustomerID, VehicleID, PickupLocation, PickupDate, ReturnLocation, ReturnDate, BookingStatus, PromoCode)
                VALUES ($CustomerID, $VehicleID, '$PickupLocation', '$PickupDate', '$ReturnLocation', '$ReturnDate', '$BookingStatus', " . ($PromoCode ? "'$PromoCode'" : "NULL") . ")";

        if ($conn->query($sql) === TRUE) {
            // If promo code is used, increment counter
            if ($PromoCode) {
                $conn->query("UPDATE Customer SET TotalPromoCodes = TotalPromoCodes + 1 WHERE CustomerID = $CustomerID");
            }

            $msg = "Booking registered successfully!";
        } else {
            $msg = "Error: " . $conn->error;
        }
    }
}

// Fetch data for dropdowns
$customers = $conn->query("SELECT CustomerID FROM Customer");
$vehicles = $conn->query("SELECT VehicleID FROM Vehicle");

// Fetch bookings with JOIN
$bookings = $conn->query("
    SELECT 
        b.BookingID, b.PickupLocation, b.PickupDate, b.ReturnLocation, b.ReturnDate, b.BookingStatus, b.PromoCode,
        c.CustomerID,
        v.VehicleID
    FROM Booking b
    JOIN Customer c ON b.CustomerID = c.CustomerID
    JOIN Vehicle v ON b.VehicleID = v.VehicleID
    ORDER BY b.BookingID DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { font-family: 'Poppins', sans-serif; height: 100%; }

        body {
            background: url('images/bglogin.jpg') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
        }

        .glass-box {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 40px;
            width: 900px;
            margin-bottom: 40px;
        }

        h2, h3 {
            text-align: center;
            font-size: 1.8rem;
            color: black;
            margin-bottom: 20px;
        }

        form {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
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
            margin-bottom: 15px;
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

        .message {
            text-align: center;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .message.success { color: green; }
        .message.error { color: red; }

        .table-container {
            background-color: #f4f4f4;
            border-radius: 16px;
            padding: 30px;
            width: 1100px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 12px 16px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #6c2dc7;
            color: white;
        }

        a {
            text-decoration: none;
            color: #6c2dc7;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .nav-links {
            margin-top: 20px;
            text-align: center;
        }

        .nav-links a {
            margin: 0 10px;
            color: #333;
            font-weight: 600;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="glass-box">
    <h2>Register New Booking</h2>

    <?php if ($msg): ?>
        <p class="message <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>"><?= $msg ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="form-column">
            <label>Customer ID:</label>
            <select name="CustomerID" required>
                <option value="">-- Select Customer ID --</option>
                <?php while ($c = $customers->fetch_assoc()): ?>
                    <option value="<?= $c['CustomerID'] ?>"><?= $c['CustomerID'] ?></option>
                <?php endwhile; ?>
            </select>

            <label>Vehicle ID:</label>
            <select name="VehicleID" required>
                <option value="">-- Select Vehicle ID --</option>
                <?php while ($v = $vehicles->fetch_assoc()): ?>
                    <option value="<?= $v['VehicleID'] ?>"><?= $v['VehicleID'] ?></option>
                <?php endwhile; ?>
            </select>

            <label>Pickup Location:</label>
            <input type="text" name="PickupLocation" placeholder="Pickup Location" required>

            <label>Pickup Date:</label>
            <input type="datetime-local" name="PickupDate" required>
        </div>

        <div class="form-column">
            <label>Return Location:</label>
            <input type="text" name="ReturnLocation" placeholder="Return Location" required>

            <label>Return Date:</label>
            <input type="datetime-local" name="ReturnDate" required>

            <label>Status:</label>
            <select name="BookingStatus" required>
                <option value="Booked">Booked</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
            </select>

            <label>Promo Code (6-digit only):</label>
            <input type="text" name="PromoCode" pattern="\d{6}" placeholder="e.g. 123456">
        </div>

        <div style="width: 100%; display: flex; justify-content: center;">
            <button type="submit" name="submit">Submit Booking</button>
        </div>
    </form>
</div>

<div class="table-container">
    <h3>Existing Bookings</h3>

    <table>
        <tr>
            <th>Booking ID</th>
            <th>Customer ID</th>
            <th>Vehicle ID</th>
            <th>Pickup</th>
            <th>Pickup Date</th>
            <th>Return</th>
            <th>Return Date</th>
            <th>Status</th>
            <th>Promo Code</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $bookings->fetch_assoc()): ?>
        <tr>
            <td><?= $row['BookingID'] ?></td>
            <td><?= $row['CustomerID'] ?></td>
            <td><?= $row['VehicleID'] ?></td>
            <td><?= $row['PickupLocation'] ?></td>
            <td><?= date('Y-m-d H:i', strtotime($row['PickupDate'])) ?></td>
            <td><?= $row['ReturnLocation'] ?></td>
            <td><?= date('Y-m-d H:i', strtotime($row['ReturnDate'])) ?></td>
            <td><?= $row['BookingStatus'] ?></td>
            <td><?= $row['PromoCode'] ?: '-' ?></td>
            <td>
                <a href="edit_booking.php?id=<?= $row['BookingID'] ?>">Edit</a> | 
                <a href="delete_booking.php?id=<?= $row['BookingID'] ?>" onclick="return confirm('Are you sure you want to delete this booking?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="nav-links">
    <a href="HomePage.php">Back to Homepage</a>
</div>

</body>
</html>
