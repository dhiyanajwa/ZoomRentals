<?php
include 'db.php';

$msg = "";

if (isset($_POST['submit'])) {
    $VehicleType = $conn->real_escape_string($_POST['VehicleType']);
    $VehicleBrand = $conn->real_escape_string($_POST['VehicleBrand']);
    $VehicleModel = $conn->real_escape_string($_POST['VehicleModel']);
    $PlateNum = $conn->real_escape_string($_POST['PlateNum']);
    $Availability = $conn->real_escape_string($_POST['Availability']);
    $RentPrice = (float)$_POST['RentPrice'];
    $LifetimeRentalCount = (int)$_POST['LifetimeRentalCount'];
    $MonthlyRentalFrequency = (int)$_POST['MonthlyRentalFrequency'];
    $Seaters = $conn->real_escape_string($_POST['Seaters']);

    $sql = "INSERT INTO Vehicle (VehicleType, VehicleBrand, VehicleModel, PlateNum, Availability, RentPrice, LifetimeRentalCount, MonthlyRentalFrequency, Seaters)
            VALUES ('$VehicleType', '$VehicleBrand', '$VehicleModel', '$PlateNum', '$Availability', $RentPrice, $LifetimeRentalCount, $MonthlyRentalFrequency, '$Seaters')";

    if ($conn->query($sql) === TRUE) {
        header("Location: vehicle.php?added=1");
        exit();
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Vehicle</title>
</head>
<body>
<div style="max-width:500px;margin:auto;padding:20px;border:1px solid #ccc;background:#f9f9f9;">
    <h2 style="text-align:center;">Add New Vehicle</h2>

    <?php if ($msg): ?>
        <p style="color:red;text-align:center;"><?= $msg ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Vehicle Type:</label>
        <select name="VehicleType" required>
            <option value="Car">Car</option>
            <option value="Van">Van</option>
        </select><br>

        <label>Vehicle Brand:</label>
        <select name="VehicleBrand" required>
            <option value="Perodua">Perodua</option>
            <option value="Proton">Proton</option>
            <option value="Nissan">Nissan</option>
	    <option value="Toyota">Toyota</option>
        </select><br>

        <input type="text" name="VehicleModel" placeholder="Model" required><br>
        <input type="text" name="PlateNum" placeholder="Plate Number" required><br>

        <label>Availability:</label>
        <select name="Availability" required>
            <option value="Available">Available</option>
            <option value="Rented">Rented</option>
            <option value="Maintenance">Maintenance</option>
        </select><br>

        <input type="number" step="0.01" name="RentPrice" placeholder="Rent Price (RM)" required><br>
        <input type="number" name="LifetimeRentalCount" placeholder="Lifetime Rental Count" required><br>
        <input type="number" name="MonthlyRentalFrequency" placeholder="Monthly Rental Frequency" required><br>

        <label>Seaters:</label>
        <select name="Seaters" required>
            <option value="">-- Select --</option>
            <option value="5 seater">5 seater</option>
            <option value="7 seater">7 seater</option>
            <option value="11 seater">11 seater</option>
            <option value="14 seater">14 seater</option>
        </select><br><br>

        <button type="submit" name="submit">Add Vehicle</button>
    </form>
</div>
<p style="text-align:center;"><a href="vehicle.php">Back to Vehicle List</a></p>

</body>
</html>
