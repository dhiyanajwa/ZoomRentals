<?php
include 'db.php';
$id = (int)$_GET['id'];
$method = $conn->query("SELECT PaymentMethod FROM Payment WHERE PaymentID = $id")->fetch_assoc()['PaymentMethod'];

if ($method === 'Credit Card') {
    $conn->query("DELETE FROM CreditCard WHERE PaymentID = $id");
} elseif ($method === 'Cash') {
    $conn->query("DELETE FROM Cash WHERE PaymentID = $id");
}

$conn->query("DELETE FROM Payment WHERE PaymentID = $id");
header("Location: payment.php");
exit;
?>