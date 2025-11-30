<?php
include 'db.php';

$RecordID = $_GET['id'];

if (isset($RecordID)) {
    $conn->query("DELETE FROM monthlysalesrecord WHERE RecordID = $RecordID");
    header("Location: sales_list.php");
    exit();
} else {
    echo "Record ID not provided.";
}
?>
