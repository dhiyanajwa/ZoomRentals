<?php
include 'db.php';

if (isset($_GET['id'])) {
    $inspectionID = (int)$_GET['id'];

    $sql = "DELETE FROM inspection WHERE InspectionID = $inspectionID";

    if ($conn->query($sql) === TRUE) {
        header("Location: inspection.php?deleted=1");
        exit();
    } else {
        echo "Error deleting inspection: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
