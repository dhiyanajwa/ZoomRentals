<?php
include 'db.php';
session_start();

$error = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $CustomerID = intval($_POST["CustomerID"]);
    $Password = $_POST["Password"];

    $sql = "SELECT * FROM customer WHERE CustomerID = $CustomerID";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if (password_verify($Password, $row['Password'])) {
            $_SESSION['CustomerID'] = $CustomerID;
            header("Location: customer_dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Customer ID not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Login - ZoomRentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; }

        body {
            background: url('images/bglogincust.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .glass-box {
            background: rgba(255, 255, 255, 0.2); /* More translucent */
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 16px;
            padding: 40px 50px;
            width: 600px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #fff;
        }

        label {
            display: block;
            margin-top: 20px;
            font-weight: 600;
            color: #fff;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            margin-top: 5px;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 40px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 20px; /* increased for better alignment */
            color: #555;
        }


        button {
            margin-top: 30px;
            padding: 12px;
            width: 100%;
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
            margin-top: 15px;
            font-weight: 600;
            text-align: center;
        }

        .success { color: #0f0; }
        .error { color: red; }
    </style>
</head>
<body>

<div class="glass-box">
    <h2>Customer Login</h2>

    <!-- Success Message After Signup -->
    <?php if (isset($_GET['signup']) && $_GET['signup'] == 'success'): ?>
        <div class="message success">Signup successful! You can now log in.</div>
    <?php endif; ?>

    <!-- Error Message -->
    <?php if (!empty($error)): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <label for="CustomerID">Customer ID</label>
        <input type="number" name="CustomerID" required>

        <label for="Password">Password</label>
        <div class="password-wrapper">
            <input type="password" name="Password" id="Password" required>
        
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>

        <button type="submit">Log In</button>
    </form>
</div>

<script>
function togglePassword() {
    const passwordInput = document.getElementById("Password");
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
