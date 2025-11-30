<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("INSERT INTO customer (FullName, DriversLicenseNum, Nationality, Gender, ContactNum, DateOfBirth, Membership) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $_POST['name'], $_POST['license'], $_POST['nationality'], $_POST['gender'], $_POST['contact'], $_POST['birthdate'], $_POST['membership']);
    $stmt->execute();
    header("Location: customer.php");
    exit;
}
?>

<form method="post">
    <h2>Add Customer</h2>
    Name: <input type="text" name="name"><br>
    License: <input type="text" name="license"><br>
    Nationality: <input type="text" name="nationality"><br>
    Gender: <input type="text" name="gender"><br>
    Contact: <input type="text" name="contact"><br>
    Birthdate: <input type="date" name="birthdate"><br>
    Membership: <input type="text" name="membership"><br>
    <button type="submit">Add</button>
</form>
