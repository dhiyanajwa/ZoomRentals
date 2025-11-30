<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Signup or Login - ZoomRentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('images/bgcar.png') no-repeat center center/cover;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.6);
            min-height: 100%;
            width: 100%;
            padding: 20px 60px; /* reduced top padding */
            display: flex;
            flex-direction: column;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 60px; /* reduced height */
            margin-bottom: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .logo img {
            width: 80px;
            height: 30px;
        }

        .home-button {
            padding: 10px 20px;
            background-color: #ffffff;
            color: #e100ff;
            border: 2px solid #e100ff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .home-button:hover {
            background-color: #e100ff;
            color: #fff;
        }

        .title {
            color: white;
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-top: 30px;
        }

        .section {
            margin-top: 50px;
            text-align: center;
        }

        .section p {
            color: white;
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-purple {
            background-color: #e100ff;
            color: white;
        }

        .btn-purple:hover {
            background-color: #003fcc;
        }

        .btn-outline {
            background-color: white;
            color: #e100ff;
            border: 2px solid #e100ff;
        }

        .btn-outline:hover {
            background-color: #e100ff;
            color: white;
        }

        .btn-active {
            background-color: #003fcc !important;
            color: white !important;
            border: none !important;
        }
    </style>
</head>
<body>
    <div class="overlay">
        <!-- Topbar -->
        <div class="topbar">
            <div class="logo">
                <img src="images/purplecar.png" alt="Logo">
                ZoomRentals
            </div>
            <a href="zoomrentals.php" class="home-button">Back to Homepage</a>
        </div>

        <!-- Title -->
        <h1 class="title">Signup or Login</h1>

        <!-- Choose Role -->
        <div class="section">
            <p>Are you a staff or a customer?</p>
            <div class="buttons">
                <a href="login_staff.php" class="btn btn-purple">Staff</a>
                <a href="#customer-section" class="btn btn-outline" id="customerBtn">Customer</a>
            </div>
        </div>

        <!-- Customer Options -->
        <div id="customer-section" class="section">
            <p>Do you already have an account?</p>
            <div class="buttons">
                <a href="login_customer.php" class="btn btn-purple">Yes, I have</a>
                <a href="signup_customer.php" class="btn btn-outline">No, sign me up</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('customerBtn').addEventListener('click', function () {
            this.classList.remove('btn-outline');
            this.classList.add('btn-active');
        });
    </script>
</body>
</html>
