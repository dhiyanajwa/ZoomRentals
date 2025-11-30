<?php
include 'db.php';
$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("UPDATE customer SET FullName=?, DriversLicenseNum=?, Nationality=?, Gender=?, ContactNum=?, DateOfBirth=?, Membership=? WHERE CustomerID=?");
    $stmt->bind_param("sssssssi", $_POST['name'], $_POST['license'], $_POST['nationality'], $_POST['gender'], $_POST['contact'], $_POST['birthdate'], $_POST['membership'], $id);
    $stmt->execute();
    header("Location: customers.php");
    exit;
} else {
    $result = $conn->query("SELECT * FROM customer WHERE CustomerID = $id");
    $row = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; }

        body {
            background: url('images/edit.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glass-box {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 40px;
            width: 900px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        h2 {
            text-align: center;
            font-size: 1.8rem;
            color: black;
            margin-bottom: 30px;
        }

        form {
            width: 100%;
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }

        .form-column {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: 600;
            margin-top: 12px;
            color: #333;
        }

        input, select {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        button {
            margin-top: 30px;
            padding: 12px;
            width: 200px;
            background-color: #e100ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #003fcc;
        }

        .link-group {
            margin-top: 20px;
            text-align: center;
        }

        .link-group a {
            text-decoration: none;
            margin: 0 10px;
            color: #333;
            font-weight: 600;
        }

        .link-group a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="glass-box">
    <h2>Edit Customer</h2>
    <form method="post">
        <div class="form-column">
    <label>Full Name</label>
    <input type="text" name="name" value="<?= $row['FullName'] ?>" required>

    <label>License</label>
    <input type="text" name="license" value="<?= $row['DriversLicenseNum'] ?>" required>

    <label>Nationality</label>
    <input type="text" name="nationality" value="<?= $row['Nationality'] ?>" required>

    <label>Gender</label>
    <select name="gender" required>
        <option value="Male" <?= $row['Gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
        <option value="Female" <?= $row['Gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
        <option value="Other" <?= $row['Gender'] == 'Other' ? 'selected' : '' ?>>Other</option>
    </select>
</div>


        <div class="form-column">
    <label>Contact</label>
    <input type="text" name="contact" value="<?= $row['ContactNum'] ?>" required>

    <label>Date of Birth</label>
    <input type="date" name="birthdate" value="<?= $row['DateOfBirth'] ?>" required>

    <label>Membership</label>
    <select name="membership" required>
        <option value="Free" <?= $row['Membership'] == 'Free' ? 'selected' : '' ?>>Free</option>
        <option value="Premium" <?= $row['Membership'] == 'Premium' ? 'selected' : '' ?>>Premium</option>
    </select>
</div>


        <div style="width: 100%; display: flex; justify-content: center;">
            <button type="submit">Update</button>
        </div>
    </form>

    <div class="link-group">
        <a href="customers.php">Back to Customer List</a> |
        <a href="HomePage.php">Back to Homepage</a>
    </div>
</div>

</body>
</html>
