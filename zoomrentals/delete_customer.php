<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // sanitize
    $conn->query("DELETE FROM customer WHERE CustomerID = $id");
}

header("Location: customers.php");
exit;
?>