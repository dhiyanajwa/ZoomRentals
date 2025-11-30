<?php
include 'db.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CustomerID = intval($_POST["CustomerID"]);
    $FullName = $conn->real_escape_string($_POST["FullName"]);
    $License = $conn->real_escape_string($_POST["DriversLicenseNum"]);
    $Nationality = $conn->real_escape_string($_POST["Nationality"]);
    $Gender = $conn->real_escape_string($_POST["Gender"]);
    $ContactNum = intval($_POST["ContactNum"]);
    $DOB = $conn->real_escape_string($_POST["DateOfBirth"]);
    $Password = password_hash($_POST["Password"], PASSWORD_DEFAULT);

    $check = "SELECT * FROM customer WHERE CustomerID = $CustomerID";
    $result = $conn->query($check);

    if ($result->num_rows > 0) {
        $error = "Customer ID already exists.";
    } else {
        $sql = "INSERT INTO customer (CustomerID, FullName, DriversLicenseNum, Nationality, Gender, ContactNum, DateOfBirth, Membership, Password)
                VALUES ($CustomerID, '$FullName', '$License', '$Nationality', '$Gender', $ContactNum, '$DOB', 'Standard', '$Password')";

        if ($conn->query($sql) === TRUE) {
            header("Location: login_customer.php?signup=success");
            exit();
        } else {
            $error = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Signup - ZoomRentals</title>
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
            min-height: 400px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .glass-box h2 {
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

        .message {
            margin-bottom: 10px;
            font-weight: 600;
            text-align: center;
        }

        .message.success {
            color: green;
        }

        .message.error {
            color: red;
        }

        .password-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-wrapper input {
            width: 100%;
            padding-right: 40px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            cursor: pointer;
            font-size: 1.2rem;
            user-select: none;
        }
    </style>
</head>
<body>

<div class="glass-box">
    <h2>Sign Up for Customer</h2>

    <?php if (!empty($success)): ?>
        <div class="message success"><?= $success ?></div>
    <?php elseif (!empty($error)): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

        <form method="POST" action="">
        <!-- Left column -->
        <div class="form-column">
            <label for="CustomerID">Customer ID</label>
            <input type="number" name="CustomerID" required>

            <label for="FullName">Full Name</label>
            <input type="text" name="FullName" required>

            <label for="DriversLicenseNum">Driver’s License Number</label>
            <input type="text" name="DriversLicenseNum" required>

            <label for="Nationality">Nationality</label>
            <input type="text" name="Nationality" required>
        </div>

        <!-- Right column -->
        <div class="form-column">
            <label for="Gender">Gender</label>
            <select name="Gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label for="ContactNum">Contact Number</label>
            <input type="number" name="ContactNum" required>

            <label for="DateOfBirth">Date of Birth</label>
            <input type="date" name="DateOfBirth" required>

            <label for="Password">Password</label>
            <div class="password-wrapper">
                <input type="password" name="Password" id="password" required>
                <span class="toggle-password" onclick="togglePassword()">🙉</span>
            </div>
        </div>

        <!-- Button below both columns -->
        <div style="width: 100%; display: flex; justify-content: center;">
            <button type="submit">Sign Up</button>
        </div>
    </form>




<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        const icon = document.querySelector(".toggle-password");
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            icon.textContent = "🙈";
        } else {
            passwordInput.type = "password";
            icon.textContent = "🙉";
        }
    }
</script>

</body>
</html>
