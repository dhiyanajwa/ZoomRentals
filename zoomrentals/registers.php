<?php
include 'db.php';
if (isset($_POST['submit'])) {
    $CustomerID = (int)$_POST['CustomerID'];
    $FullName = $conn->real_escape_string($_POST['FullName']);
    $License = $conn->real_escape_string($_POST['DriversLicenseNum']);
    $Nationality = $conn->real_escape_string($_POST['Nationality']);
    $Gender = $conn->real_escape_string($_POST['Gender']);
    $ContactNum = (int)$_POST['ContactNum'];
    $DOB = $_POST['DateOfBirth'];
    $Membership = $conn->real_escape_string($_POST['Membership']);

    $sql = "INSERT INTO customer (CustomerID, FullName, DriversLicenseNum, Nationality, Gender, ContactNum, DateOfBirth, Membership)
            VALUES ($CustomerID, '$FullName', '$License', '$Nationality', '$Gender', $ContactNum, '$DOB', '$Membership')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Customer registered successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register Customer</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; }

        body {
            background: url('images/bglogin.jpg') no-repeat center center/cover;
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
    <h2>Register New Customer</h2>

    <form method="post" action="">
        <!-- Left Column -->
        <div class="form-column">
            <label for="CustomerID">Customer ID</label>
            <input type="number" name="CustomerID" required>

            <label for="FullName">Full Name</label>
            <input type="text" name="FullName" required>

            <label for="DriversLicenseNum">License Number</label>
            <input type="text" name="DriversLicenseNum" required>

            <label for="Nationality">Nationality</label>
            <input type="text" name="Nationality" required>
        </div>

        <!-- Right Column -->
        <div class="form-column">
            <label for="Gender">Gender</label>
            <input type="text" name="Gender" required>

            <label for="ContactNum">Contact Number</label>
            <input type="number" name="ContactNum" required>

            <label for="DateOfBirth">Date of Birth</label>
            <input type="date" name="DateOfBirth" required>

            <label for="Membership">Membership</label>
            <select name="Membership" required>
                <option value="">-- Select --</option>
                <option value="PREMIUM">PREMIUM</option>
                <option value="FREE">FREE</option>
            </select>
        </div>

        <!-- Submit Button -->
        <div style="width: 100%; display: flex; justify-content: center;">
            <button type="submit" name="submit">Submit</button>
        </div>
    </form>

    <!-- Navigation Links -->
    <div class="link-group">
        <a href="customers.php">View All Customers</a> |
        <a href="HomePage.php">Back to Homepage</a>
    </div>
</div>

</body>
</html>

