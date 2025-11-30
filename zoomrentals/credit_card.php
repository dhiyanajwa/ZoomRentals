<?php
include 'db.php';
$result = $conn->query("SELECT p.PaymentID, p.BookingID, p.AmountPaid, p.PaymentStatus, p.PaymentDate, c.CardHolderName, c.CardNumber, c.CardExpiry
                        FROM Payment p
                        JOIN CreditCard c ON p.PaymentID = c.PaymentID");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Credit Card Payments</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #eaeaea;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 30px;
            background-color: #f4f4f4;
            border-radius: 16px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        th, td {
            padding: 12px 16px;
            text-align: center;
            border-bottom: 1px solid #eee;
        }

        th {
            background-color: #6c2dc7;
            color: white;
        }

        tr:last-child td {
            border-bottom: none;
        }

        a {
            text-decoration: none;
            color: #6c2dc7;
            font-weight: 600;
        }

        a:hover {
            text-decoration: underline;
        }

        .nav-links {
            margin-top: 20px;
            text-align: center;
        }

        .nav-links a {
            margin: 0 10px;
            color: #333;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Credit Card Payment List</h2>

    <table>
        <tr>
            <th>Payment ID</th>
            <th>Booking ID</th>
            <th>Amount Paid</th>
            <th>Status</th>
            <th>Date</th>
            <th>Card Holder</th>
            <th>Card Number</th>
            <th>Expiry</th>
            <th>Action</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['PaymentID'] ?></td>
            <td><?= $row['BookingID'] ?></td>
            <td>RM<?= number_format($row['AmountPaid'], 2) ?></td>
            <td><?= $row['PaymentStatus'] ?></td>
            <td><?= $row['PaymentDate'] ?></td>
            <td><?= $row['CardHolderName'] ?></td>
            <td><?= $row['CardNumber'] ?></td>
            <td><?= $row['CardExpiry'] ?></td>
            <td>
                <a href="edit_payment.php?id=<?= $row['PaymentID'] ?>">Edit</a> |
                <a href="delete_payment.php?id=<?= $row['PaymentID'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="nav-links">
        <a href="payment.php">Back to Payments</a> |
        <a href="HomePage.php">Back to Homepage</a>
    </div>
</div>

</body>
</html>

