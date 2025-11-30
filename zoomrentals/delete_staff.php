<?php
include 'db.php';

if (isset($_GET['id'])) {
    $StaffID = (int)$_GET['id'];

    $sql = "DELETE FROM staff WHERE StaffID = $StaffID";

    if ($conn->query($sql) === TRUE) {
        header("Location: staff.php?deleted=1");
        exit();
    } else {
        echo "Error deleting staff: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>
