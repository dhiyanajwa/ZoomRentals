<?php
include 'db.php';
if (isset($_POST['submit'])) {

    $VehicleID = (int)$_POST['VehicleID'];
    $VehicleType = $conn->real_escape_string($_POST['VehicleType']);
    $VehicleBrand = $conn->real_escape_string($_POST['VehicleBrand']);
    $VehicleModel = $conn->real_escape_string($_POST['VehicleModel']);
    $PlateNum = $conn->real_escape_string($_POST['PlateNum']);
    $Availability = $conn->real_escape_string($_POST['Availability']);
    $RentPrice = (float)$_POST['RentPrice'];
    $LifetimeRentalCount = (int)$_POST['LifetimeRentalCount'];
    $MonthlyRentalFrequency = (int)$_POST['MonthlyRentalFrequency'];

    $sql = "INSERT INTO Vehicle (VehicleID, VehicleType, VehicleBrand, VehicleModel, PlateNum, Availability, RentPrice, LifetimeRentalCount, MonthlyRentalFrequency)
            VALUES ($VehicleID, '$VehicleType', '$VehicleBrand', '$VehicleModel', '$PlateNum', '$Availability', $RentPrice, $LifetimeRentalCount, $MonthlyRentalFrequency)";

    if ($conn->query($sql) === TRUE) {
        $msg = "Vehicle registered successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Register Vehicle</title>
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

        input,
        select {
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
        }

        button:hover {
            background-color: #003fcc;
        }

        .message {
            text-align: center;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .message.success {
            color: green;
        }

        .message.error {
            color: red;
        }

        .table-container {
            background-color: #f4f4f4;
            border-radius: 16px;
            padding: 30px;
            width: 1100px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        th,
        td {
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

        .filter-form {
            margin-bottom: 20px;
            text-align: center;
        }

        .filter-form select {
            padding: 8px;
            margin-right: 10px;
        }
    </style>
</head>

<body>

    <div class="glass-box">
        <h2>Register New Vehicle</h2>

        <?php if (isset($msg)): ?>
            <p class="message <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>"><?= $msg ?></p>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-column">
                <label>Vehicle ID</label>
                <input type="number" name="VehicleID" placeholder="Vehicle ID" required>

                <label>Vehicle Type</label>
                <select name="VehicleType" required>
                    <option value="">-- Select --</option>
                    <option value="Economy">Economy</option>
                    <option value="Van">Van</option>
                </select>

                <label>Vehicle Brand</label>
                <input type="text" name="VehicleBrand" placeholder="Vehicle Brand (e.g., Toyota)" required>

                <label>Vehicle Model</label>
                <input type="text" name="VehicleModel" placeholder="Vehicle Model (e.g., Camry)" required>

                <label>Plate Number</label>
                <input type="text" name="PlateNum" placeholder="Plate Number" required>
            </div>

            <div class="form-column">
                <label>Availability</label>
                <select name="Availability" required>
                    <option value="">-- Select --</option>
                    <option value="Available">Available</option>
                    <option value="Rented">Rented</option>
                    <option value="Maintenance">Maintenance</option>
                </select>

                <label>Rent Price per Day</label>
                <input type="number" name="RentPrice" step="0.01" placeholder="Rent Price per Day" required>

                <label>Lifetime Rental Count</label>
                <input type="number" name="LifetimeRentalCount" placeholder="Lifetime Rental Count" required>

                <label>Monthly Rental Frequency</label>
                <input type="number" name="MonthlyRentalFrequency" placeholder="Monthly Rental Frequency" required>
            </div>

            <div style="width: 100%; display: flex; justify-content: center;">
                <button type="submit" name="submit">Submit</button>
            </div>
        </form>
    </div>

    <div class="table-container">
        <h2 style="text-align: center;">Registered Vehicles</h2>

        <?php if (isset($_GET['updated'])): ?>
            <p class="message success">Vehicle updated successfully.</p>
        <?php elseif (isset($_GET['deleted'])): ?>
            <p class="message error">Vehicle deleted successfully.</p>
        <?php endif; ?>

        <form method="GET" class="filter-form">
            <label for="filter">Show Top 5:</label>
            <select name="filter" id="filter">
                <option value=""> All </option>
                <option value="lifetime" <?= (isset($_GET['filter']) && $_GET['filter'] == 'lifetime') ? 'selected' : '' ?>>Most Rented (Lifetime)</option>
                <option value="Monthly" <?= (isset($_GET['filter']) && $_GET['filter'] == 'Monthly') ? 'selected' : '' ?>>Most Monthly Rentals</option>
            </select>
            <button type="submit">Apply</button>
        </form>

        <?php include 'vehicle_list.php'; ?>
    </div>

    <div class="nav-links">
        <a href="HomePage.php">Back to Homepage</a>
    </div>

</body>

</html>