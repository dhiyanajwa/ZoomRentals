<?php
include 'db.php';

if (isset($_GET['id'])) {
    $VehicleID = (int)$_GET['id'];

    $sql = "DELETE FROM Vehicle WHERE VehicleID = $VehicleID";

    if ($conn->query($sql) === TRUE) {
        header("Location: vehicle.php?deleted=1");
        exit();
    } else {
        echo "Error deleting vehicle: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
