<?php
include 'db.php';

$inspectionID = $_GET['id'] ?? null;
if (!$inspectionID) {
    die("Invalid inspection ID.");
}

// Fetch inspection details
$result = $conn->query("
    SELECT * FROM Inspection WHERE InspectionID = $inspectionID
");
if ($result->num_rows !== 1) {
    die("Inspection not found.");
}
$inspection = $result->fetch_assoc();

// Fetch dropdown data
$customers = $conn->query("SELECT CustomerID, FullName FROM customer");
$staffList = $conn->query("SELECT StaffID, StaffName FROM staff");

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

    $update = $conn->query("
        UPDATE Inspection
        SET CustomerID = $customerID,
            InspectionDate = '$inspectionDate',
            InspectionType = '$inspectionType',
            FuelLevel = $fuelLevel,
            Mileage = $mileage,
            TotalPickup = $totalPickup,
            TotalReturn = $totalReturn,
            MissedInspection = $missedInspection,
            StaffID = $staffID
        WHERE InspectionID = $inspectionID
    ");

    if ($update) {
        header("Location: inspection.php?updated=1");
        exit();
    } else {
        echo "Error updating inspection: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Inspection</title>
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
    <h2>Edit Inspection #<?= $inspectionID ?></h2>

    <?php if (isset($msg)): ?>
        <div class="message <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>">
            <?= htmlspecialchars($msg) ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <div class="form-column">
            <label>Customer:</label>
            <select name="CustomerID" required>
                <?php while ($c = $customers->fetch_assoc()): ?>
                    <option value="<?= $c['CustomerID'] ?>" <?= $c['CustomerID'] == $inspection['CustomerID'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['FullName']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <label>Inspection Date:</label>
            <input type="date" name="InspectionDate" value="<?= $inspection['InspectionDate'] ?>" required>

            <label>Inspection Type:</label>
            <select name="InspectionType" required>
                <option value="pre-delivery" <?= $inspection['InspectionType'] === 'pre-delivery' ? 'selected' : '' ?>>Pre-Delivery</option>
                <option value="final inspection" <?= $inspection['InspectionType'] === 'final inspection' ? 'selected' : '' ?>>Final Inspection</option>
                <option value="maintenance check" <?= $inspection['InspectionType'] === 'maintenance check' ? 'selected' : '' ?>>Maintenance Check</option>
            </select>

            <label>Fuel Level:</label>
            <input type="number" name="FuelLevel" value="<?= $inspection['FuelLevel'] ?>" required>

            <label>Mileage:</label>
            <input type="number" name="Mileage" value="<?= $inspection['Mileage'] ?>" required>
        </div>

        <div class="form-column">
            <label>Total Pickup:</label>
            <input type="number" name="TotalPickup" value="<?= $inspection['TotalPickup'] ?>" required>

            <label>Total Return:</label>
            <input type="number" name="TotalReturn" value="<?= $inspection['TotalReturn'] ?>" required>

            <label>Missed Inspection:</label>
            <input type="number" name="MissedInspection" value="<?= $inspection['MissedInspection'] ?>" required>

            <label>Staff:</label>
            <select name="StaffID" required>
                <?php while ($s = $staffList->fetch_assoc()): ?>
                    <option value="<?= $s['StaffID'] ?>" <?= $s['StaffID'] == $inspection['StaffID'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['StaffName']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-footer">
            <button type="submit" name="submit">Update Inspection</button>
        </div>
    </form>

    <div class="link-group">
        <a href="inspection.php">Back to Inspection List</a>
    </div>
</div>

</body>
</html>
