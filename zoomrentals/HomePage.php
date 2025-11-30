<!DOCTYPE html>
<html>
<head>
    <title>Zoom Rental</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
        }

        .header {
            background-color: white;
            padding: 20px 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ddd;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            width: 80px;
            height: 30px;
        }

        .logo span {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .title {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-size: 2rem;
            font-weight: 600;
            color: #333;
        }

        .logout-button {
            background-color: purple;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            font-size: 14px;
        }

        .logout-button:hover {
            background-color: #5e00a3;
        }

        .card-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
        }

        .card-title {
            font-size: 20px;
            margin: 15px 0;
            color: #333;
        }

        .view-btn {
            background: purple;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .view-btn:hover {
            background: #5e00a3;
        }
    </style>
</head>
<body>

<!-- Header Section -->
<div class="header">
    <div class="logo">
        <img src="images/purplecar.png" alt="Logo">
        <span>ZoomRentals</span>
    </div>
    <div class="title">Staff Dashboard</div>
    <form action="logout.php" method="POST">
        <button type="submit" class="logout-button">Logout</button>
    </form>
</div>

<!-- Cards Section -->
<div class="card-container">
    <div class="card">
        <img src="images/customer.jpg" alt="Customer">
        <div class="card-title">Customer</div>
        <a href="registers.php"><button class="view-btn">View</button></a>
    </div>

    <div class="card">
        <img src="images/payment.jpg" alt="Payment">
        <div class="card-title">Payment</div>
        <a href="payment.php"><button class="view-btn">View</button></a>
    </div>

    <div class="card">
        <img src="images/vehicle.jpg" alt="Vehicle">
        <div class="card-title">Vehicles</div>
        <a href="vehicle.php"><button class="view-btn">View</button></a>
    </div>

    <div class="card">
        <img src="images/booking.jpg" alt="Booking">
        <div class="card-title">Bookings</div>
        <a href="booking.php"><button class="view-btn">View</button></a>
    </div>

    <div class="card">
        <img src="images/creditcard.jpg" alt="Credit Card Payments">
        <div class="card-title">Credit Card Payments</div>
        <a href="credit_card.php"><button class="view-btn">View</button></a>
    </div>

    <div class="card">
        <img src="images/cash.jpg" alt="Cash Payments">
        <div class="card-title">Cash Payments</div>
        <a href="cash.php"><button class="view-btn">View</button></a>
    </div>

    <div class="card">
        <img src="images/staff.jpg" alt="Staff">
        <div class="card-title">Staff</div>
        <a href="staff.php"><button class="view-btn">View</button></a>
    </div>

    <div class="card">
        <img src="images/inspection.jpg" alt="Inspection">
        <div class="card-title">Inspection</div>
        <a href="inspection.php"><button class="view-btn">View</button></a>
    </div>
</div>

</body>
</html>
