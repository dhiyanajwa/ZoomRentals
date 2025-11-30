<?php
include 'db.php';

if (isset($_GET['id'])) {
    $VehicleID = (int)$_GET['id'];
    $result = $conn->query("SELECT * FROM Vehicle WHERE VehicleID = $VehicleID");
    $vehicle = $result->fetch_assoc();
}

if (isset($_POST['update'])) {
    $VehicleID = (int)$_POST['VehicleID'];
    $VehicleType = $conn->real_escape_string($_POST['VehicleType']);
    $VehicleBrand = $conn->real_escape_string($_POST['VehicleBrand']);
    $VehicleModel = $conn->real_escape_string($_POST['VehicleModel']);
    $PlateNum = $conn->real_escape_string($_POST['PlateNum']);
    $Availability = $conn->real_escape_string($_POST['Availability']);
    $RentPrice = (float)$_POST['RentPrice'];
    $LifetimeRentalCount = (int)$_POST['LifetimeRentalCount'];
    $MonthlyRentalFrequency = (int)$_POST['MonthlyRentalFrequency'];

    $sql = "UPDATE Vehicle SET 
                VehicleType='$VehicleType',
                VehicleBrand='$VehicleBrand',
                VehicleModel='$VehicleModel',
                PlateNum='$PlateNum',
                Availability='$Availability',
                RentPrice=$RentPrice,
                LifetimeRentalCount=$LifetimeRentalCount,
                MonthlyRentalFrequency=$MonthlyRentalFrequency
            WHERE VehicleID=$VehicleID";

    if ($conn->query($sql) === TRUE) {
        header("Location: vehicle.php?updated=1");
        exit();
    } else {
        $msg = "Update failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Edit Vehicle</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
        }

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

        input,
        select {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        button {
            margin-top: 30px;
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
    </style>
</head>

<body>

    <div class="glass-box">
        <h2>Edit Vehicle</h2>

        <?php if (isset($msg)): ?>
            <p class="message"><?= htmlspecialchars($msg) ?></p>
        <?php endif; ?>

        <form method="post" id="editVehicleForm">

            <input type="hidden" name="VehicleID" value="<?= $vehicle['VehicleID'] ?>">

            <div class="form-column">
                <label>Vehicle Type:</label>
                <select name="VehicleType" required>
                    <option value="Economy" <?= $vehicle['VehicleType'] == 'Economy' ? 'selected' : '' ?>>Economy</option>
                    <option value="Van" <?= $vehicle['VehicleType'] == 'Van' ? 'selected' : '' ?>>Van</option>
                </select>

                <label>Vehicle Brand:</label>
                <input type="text" name="VehicleBrand" value="<?= $vehicle['VehicleBrand'] ?>" placeholder="Brand" required>

                <label>Vehicle Model:</label>
                <input type="text" name="VehicleModel" value="<?= $vehicle['VehicleModel'] ?>" placeholder="Model" required>

                <label>Plate Number:</label>
                <input type="text" name="PlateNum" value="<?= $vehicle['PlateNum'] ?>" placeholder="Plate Number" required>
            </div>

            <div class="form-column">
                <label>Availability:</label>
                <select name="Availability" required>
                    <option value="Available" <?= $vehicle['Availability'] == 'Available' ? 'selected' : '' ?>>Available</option>
                    <option value="Rented" <?= $vehicle['Availability'] == 'Rented' ? 'selected' : '' ?>>Rented</option>
                    <option value="Maintenance" <?= $vehicle['Availability'] == 'Maintenance' ? 'selected' : '' ?>>Maintenance</option>
                </select>

                <label>Rent Price (per day):</label>
                <input type="number" step="0.01" name="RentPrice" value="<?= $vehicle['RentPrice'] ?>" placeholder="Rent Price" required>

                <label>Lifetime Rental Count:</label>
                <input type="number" name="LifetimeRentalCount" value="<?= $vehicle['LifetimeRentalCount'] ?>" required>

                <label>Monthly Rental Frequency:</label>
                <input type="number" name="MonthlyRentalFrequency" value="<?= $vehicle['MonthlyRentalFrequency'] ?>" required>
            </div>

        </form>

        <div style="width: 100%; display: flex; justify-content: center; margin-top: 20px;">
            <button type="submit" form="editVehicleForm" name="update">Update Vehicle</button>
        </div>


        <div class="link-group">
            <a href="vehicle.php">Back to Vehicle List</a>
        </div>
    </div>

</body>

</html>