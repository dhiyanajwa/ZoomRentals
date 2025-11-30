<?php
include 'db.php';
$msg = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $customerID = (int)$_POST['CustomerID'];
    $inspectionDate = $_POST['InspectionDate'];
    $inspectionType = $conn->real_escape_string($_POST['InspectionType']);
    $fuelLevel = (int)$_POST['FuelLevel'];
    $mileage = (int)$_POST['Mileage'];
    $totalPickup = (int)$_POST['TotalPickup'];
    $totalReturn = (int)$_POST['TotalReturn'];
    $missedInspection = (int)$_POST['MissedInspection'];
    $staffID = (int)$_POST['StaffID'];

    $sql = "INSERT INTO Inspection (
                CustomerID, InspectionDate, InspectionType, FuelLevel, Mileage,
                TotalPickup, TotalReturn, MissedInspection, StaffID
            ) VALUES (
                $customerID, '$inspectionDate', '$inspectionType', $fuelLevel, $mileage,
                $totalPickup, $totalReturn, $missedInspection, $staffID
            )";

    if ($conn->query($sql) === TRUE) {
        $msg = "Inspection registered successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}

// Fetch dropdown data
$customers = $conn->query("SELECT CustomerID, FullName FROM Customer");
$staffList = $conn->query("SELECT StaffID, StaffName FROM Staff");

// Fetch inspection records
$inspections = $conn->query("
    SELECT i.*, c.FullName, s.StaffName
    FROM Inspection i
    JOIN Customer c ON i.CustomerID = c.CustomerID
    JOIN Staff s ON i.StaffID = s.StaffID
    ORDER BY i.InspectionID DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Inspection Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; }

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
            margin-bottom: 15px;
        }

        button {
            margin-top: 20px;
            padding: 12px;
            width: 200px;
            background-color: #e100ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            align-self: center;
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
    <h2>Register New Inspection</h2>

    <?php if ($msg): ?>
        <p class="message <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>"><?= $msg ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="form-column">
            <label>Customer:</label>
            <select name="CustomerID" required>
                <option value="">-- Select Customer --</option>
                <?php while ($c = $customers->fetch_assoc()): ?>
                    <option value="<?= $c['CustomerID'] ?>"><?= $c['FullName'] ?></option>
                <?php endwhile; ?>
            </select>

            <label>Inspection Date:</label>
            <input type="date" name="InspectionDate" required>

            <label>Inspection Type:</label>
            <select name="InspectionType" required>
                <option value="">-- Select Type --</option>
                <option value="pre-delivery">Pre-Delivery</option>
                <option value="final inspection">Final Inspection</option>
                <option value="maintenance check">Maintenance Check</option>
            </select>

            <label>Fuel Level:</label>
            <input type="number" name="FuelLevel" min="0" required>

            <label>Mileage:</label>
            <input type="number" name="Mileage" min="0" required>
        </div>

        <div class="form-column">
            <label>Total Pickup:</label>
            <input type="number" name="TotalPickup" min="0" required>

            <label>Total Return:</label>
            <input type="number" name="TotalReturn" min="0" required>

            <label>Missed Inspection:</label>
            <input type="number" name="MissedInspection" min="0" required>

            <label>Staff:</label>
            <select name="StaffID" required>
                <option value="">-- Select Staff --</option>
                <?php while ($s = $staffList->fetch_assoc()): ?>
                    <option value="<?= $s['StaffID'] ?>"><?= $s['StaffName'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div style="width: 100%; display: flex; justify-content: center;">
            <button type="submit" name="submit">Submit Inspection</button>
        </div>
    </form>
</div>

<div class="table-container">
    <h2 style="text-align: center;">Inspection Records</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Type</th>
            <th>Fuel</th>
            <th>Mileage</th>
            <th>Pickup</th>
            <th>Return</th>
            <th>Missed</th>
            <th>Staff</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $inspections->fetch_assoc()): ?>
        <tr>
            <td><?= $row['InspectionID'] ?></td>
            <td><?= htmlspecialchars($row['FullName']) ?></td>
            <td><?= $row['InspectionDate'] ?></td>
            <td><?= ucwords($row['InspectionType']) ?></td>
            <td><?= $row['FuelLevel'] ?></td>
            <td><?= $row['Mileage'] ?></td>
            <td><?= $row['TotalPickup'] ?></td>
            <td><?= $row['TotalReturn'] ?></td>
            <td><?= $row['MissedInspection'] ?></td>
            <td><?= htmlspecialchars($row['StaffName']) ?></td>
            <td>
                <a href="edit_inspection.php?id=<?= $row['InspectionID'] ?>">Edit</a> | 
                <a href="delete_inspection.php?id=<?= $row['InspectionID'] ?>" onclick="return confirm('Are you sure you want to delete this inspection?')">Delete</a>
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


