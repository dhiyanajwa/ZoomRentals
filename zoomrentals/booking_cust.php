<?php
include 'db.php';
session_start();
$vehicleResult = $conn->query("SELECT VehicleID, Brand, Model FROM Vehicle WHERE Availability = 'Available'");



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CustomerID = intval($_POST['CustomerID']);
    $VehicleID = intval($_POST['VehicleID']);
    $PickupLocation = $conn->real_escape_string($_POST['PickupLocation']);
    $PickupDate = $conn->real_escape_string($_POST['PickupDate']);
    $ReturnLocation = $conn->real_escape_string($_POST['ReturnLocation']);
    $ReturnDate = $conn->real_escape_string($_POST['ReturnDate']);
    $PromoCode = !empty($_POST['PromoCode']) ? $conn->real_escape_string($_POST['PromoCode']) : null;

    // Insert booking into table
    $sql = "INSERT INTO Booking (CustomerID, VehicleID, PickupLocation, PickupDate, ReturnLocation, ReturnDate, PromoCode)
            VALUES ($CustomerID, $VehicleID, '$PickupLocation', '$PickupDate', '$ReturnLocation', '$ReturnDate', " .
        ($PromoCode ? "'$PromoCode'" : "NULL") . ")";

    if ($conn->query($sql) === TRUE) {
        // Store booking ID in session for payment page
        $_SESSION['BookingID'] = $conn->insert_id;

        header("Location: payment_cust.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
