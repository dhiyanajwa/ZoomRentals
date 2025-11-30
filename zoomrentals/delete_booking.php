<?php
include 'db.php';

$bookingID = $_GET['id'] ?? null;

if (!$bookingID) {
    die("Invalid booking ID.");
}

$conn->query("DELETE FROM Booking WHERE BookingID = $bookingID");

header("Location: booking.php");
exit();
?>
