<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Payment ID not provided.");
}

$PaymentID = (int)$_GET['id'];

$result = $conn->query("SELECT * FROM Payment WHERE PaymentID = $PaymentID");
if ($result->num_rows === 0) {
    die("Payment not found.");
}

$row = $result->fetch_assoc();

if (isset($_POST['submit'])) {
    $BookingID = (int)$_POST['BookingID'];
    $AmountPaid = (float)$_POST['AmountPaid'];
    $PaymentStatus = $_POST['PaymentStatus'];
    $PaymentDate = $_POST['PaymentDate'];

    $sql = "UPDATE Payment SET BookingID = $BookingID, AmountPaid = $AmountPaid, PaymentStatus = '$PaymentStatus', PaymentDate = '$PaymentDate' WHERE PaymentID = $PaymentID";

    if ($conn->query($sql) === TRUE) {
        $msg = "Payment updated successfully!";
        $row = array_merge($row, $_POST);
    } else {
        $msg = "Error updating payment: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Payment</title>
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
            width: 600px;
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
            margin-bottom: 15px;
        }

        button {
            margin-top: 20px;
            padding: 12px;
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
    </style>
</head>
<body>

<div class="glass-box">
    <h2>Edit Payment ID: <?= $PaymentID ?></h2>

    <?php if (isset($msg)): ?>
        <div class="message <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>">
            <?= $msg ?>
        </div>
    <?php endif; ?>

    <form method="post">
        <label for="BookingID">Booking ID</label>
        <input type="number" name="BookingID" value="<?= $row['BookingID'] ?>" required>

        <label for="AmountPaid">Amount Paid</label>
        <input type="number" name="AmountPaid" step="0.01" value="<?= $row['AmountPaid'] ?>" required>

        <label for="PaymentStatus">Status</label>
        <select name="PaymentStatus" required>
            <option value="COMPLETED" <?= $row['PaymentStatus'] == 'COMPLETED' ? 'selected' : '' ?>>COMPLETED</option>
            <option value="PENDING" <?= $row['PaymentStatus'] == 'PENDING' ? 'selected' : '' ?>>PENDING</option>
            <option value="FAILED" <?= $row['PaymentStatus'] == 'FAILED' ? 'selected' : '' ?>>FAILED</option>
            <option value="REFUNDED" <?= $row['PaymentStatus'] == 'REFUNDED' ? 'selected' : '' ?>>REFUNDED</option>
        </select>

        <label for="PaymentDate">Date</label>
        <input type="date" name="PaymentDate" value="<?= $row['PaymentDate'] ?>" required>

        <button type="submit" name="submit">Update</button>
    </form>

    <div class="link-group">
        <a href="payment.php">Back to Payments</a>
    </div>
</div>

</body>
</html>

