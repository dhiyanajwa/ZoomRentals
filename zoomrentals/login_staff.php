<?php
include 'db.php';
session_start();

$error = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $StaffID = intval($_POST["StaffID"]);
    $Password = $_POST["Password"];

    $sql = "SELECT * FROM staff WHERE StaffID = $StaffID";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();
        if ($Password === "ilovezoomrentals") {
            $_SESSION['StaffID'] = $StaffID;
            header("Location: HomePage.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "Staff ID not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Staff Login - ZoomRentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
        }

        body {
            position: relative;
            /* so the ::before overlay is positioned correctly */
            min-height: 100vh;
            /* keeps overlay full-height */
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            /* prevents stray scrollbars */
        }

        body::before {
            content: "";
            position: absolute;
            inset: 0;
            background: url('images/bgcar.png') center / cover no-repeat,
                rgba(0, 0, 0, 0.55);
            /* adjust darkness here if needed */
            background-blend-mode: darken;
            z-index: -1;
        }





        .glass-box {
            background: rgba(255, 255, 255, 0.2);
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
            font-size: 20px;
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

        .error {
            color: red;
        }
    </style>
</head>

<body>

    <div class="glass-box">
        <h2>Staff Login</h2>

        <?php if (!empty($error)): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <label for="StaffID">Staff ID</label>
            <input type="number" name="StaffID" required>

            <label for="Password">Password</label>
            <div class="password-wrapper">
                <input type="password" name="Password" id="Password" required>
                <span class="toggle-password" onclick="togglePassword()">🙉</span>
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