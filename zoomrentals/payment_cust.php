<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CustomerID = intval($_POST['CustomerID']);
    $VehicleID = intval($_POST['VehicleID']);
    $PickupLocation = $conn->real_escape_string($_POST['PickupLocation']);
    $PickupDate = $conn->real_escape_string($_POST['PickupDate']);
    $ReturnLocation = $conn->real_escape_string($_POST['ReturnLocation']);
    $ReturnDate = $conn->real_escape_string($_POST['ReturnDate']);
    $PromoCode = $conn->real_escape_string($_POST['PromoCode']);
    $AmountPaid = isset($_POST['AmountPaid']) ? floatval($_POST['AmountPaid']) : 0.0;
    $PaymentMethod = $_POST['PaymentMethod'];
    $BookingDate = date("Y-m-d");

    // Apply 5% discount if promo code is a valid integer
    if (!empty($PromoCode) && preg_match('/^\d+/', $PromoCode)) {
        $AmountPaid *= 0.95;
    }

    // Insert into Booking table
    $bookingSql = "INSERT INTO Booking (CustomerID, VehicleID, PickupLocation, PickupDate, ReturnLocation, ReturnDate, PromoCode, BookingDate)
                   VALUES ($CustomerID, $VehicleID, '$PickupLocation', '$PickupDate', '$ReturnLocation', '$ReturnDate', " . 
                   ($PromoCode ? "'$PromoCode'" : "NULL") . ", '$BookingDate')";

    if ($conn->query($bookingSql) === TRUE) {
        $BookingID = $conn->insert_id;

        // Insert into Payment table
        $insertPayment = "INSERT INTO Payment (BookingID, CustomerID, AmountPaid, PaymentDate, PaymentMethod)
                          VALUES ($BookingID, $CustomerID, $AmountPaid, '$BookingDate', '$PaymentMethod')";

        if ($conn->query($insertPayment)) {
            $PaymentID = $conn->insert_id;

            // Payment method-specific table insertions
            if ($PaymentMethod === "CreditCard") {
                $CardholderName = $conn->real_escape_string($_POST['CardholderName']);
                $CardNumber = $conn->real_escape_string($_POST['CardNumber']);
                $CardExpiry = $conn->real_escape_string($_POST['CardExpiry']);

                $cardSql = "INSERT INTO CreditCard (PaymentID, CardholderName, CardNumber, CardExpiry)
                            VALUES ($PaymentID, '$CardholderName', '$CardNumber', '$CardExpiry')";
                $conn->query($cardSql);

            } elseif ($PaymentMethod === "Cash") {
                $CashReceivedBy = intval($_POST['CashReceivedBy']);

                $cashSql = "INSERT INTO Cash (PaymentID, CashReceivedBy)
                            VALUES ($PaymentID, $CashReceivedBy)";
                $conn->query($cashSql);
            }

            // Update vehicle availability
            $conn->query("UPDATE Vehicle SET Availability = 'Unavailable' WHERE VehicleID = $VehicleID");

            // Redirect on success
            echo "<script>alert('Booking and payment successful!'); window.location.href='customer_dashboard.php';</script>";
            exit;

        } else {
            echo "Error inserting payment: " . $conn->error;
        }

    } else {
        echo "Error inserting booking: " . $conn->error;
    }

} else {
    echo "Invalid request.";
}
?>
