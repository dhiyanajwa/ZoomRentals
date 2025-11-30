<?php
include 'db.php';

if (isset($_POST['submit'])) {
    $PaymentID = (int)$_POST['PaymentID'];
    $BookingID = (int)$_POST['BookingID'];
    $AmountPaid = (float)$_POST['AmountPaid'];
    $PaymentStatus = $_POST['PaymentStatus'];
    $PaymentDate = $_POST['PaymentDate'];
    $PaymentMethod = $_POST['PaymentMethod'];

    $conn->query("INSERT INTO Payment (PaymentID, BookingID, AmountPaid, PaymentStatus, PaymentDate, PaymentMethod)
                  VALUES ($PaymentID, $BookingID, $AmountPaid, '$PaymentStatus', '$PaymentDate', '$PaymentMethod')");

    if ($PaymentMethod == 'Credit Card') {
        $CardHolderName = $_POST['CardHolderName'];
        $CardNumber = $_POST['CardNumber'];
        $CardExpiry = $_POST['CardExpiry'];

        $conn->query("INSERT INTO CreditCard (PaymentID, CardHolderName, CardNumber, CardExpiry)
                      VALUES ($PaymentID, '$CardHolderName', '$CardNumber', '$CardExpiry')");
    } elseif ($PaymentMethod == 'Cash') {
        $CashReceivedBy = $_POST['CashReceivedBy'];
        $ReceiptSerial = $_POST['ReceiptSerial'];

        $conn->query("INSERT INTO Cash (PaymentID, CashReceivedBy, ReceiptSerial)
                      VALUES ($PaymentID, '$CashReceivedBy', '$ReceiptSerial')");
    }

    $msg = "Payment recorded successfully.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Record Payment</title>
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

        input::placeholder {
            color: #666;
            opacity: 1;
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
    <h2>Record New Payment</h2>

    <?php if (isset($msg)): ?>
        <p style="text-align: center; font-weight:600; color: <?= strpos($msg, 'Error') !== false ? 'red' : 'green' ?>;">
            <?= $msg ?>
        </p>
    <?php endif; ?>

    <form method="post">
        <!-- Left Column -->
        <div class="form-column">
            <label for="PaymentID">Payment ID</label>
            <input type="number" name="PaymentID" placeholder="Payment ID" required>

            <label for="BookingID">Booking ID</label>
            <input type="number" name="BookingID" placeholder="Booking ID" required>

            <label for="AmountPaid">Amount Paid</label>
            <input type="number" step="0.01" name="AmountPaid" placeholder="Amount Paid" required>

            <label for="PaymentStatus">Status</label>
            <select name="PaymentStatus" required>
                <option value="COMPLETED">COMPLETED</option>
                <option value="PENDING">PENDING</option>
                <option value="FAILED">FAILED</option>
                <option value="REFUNDED">REFUNDED</option>
            </select>
        </div>

        <!-- Right Column -->
        <div class="form-column">
            <label for="PaymentDate">Payment Date</label>
            <input type="date" name="PaymentDate" value="<?= date('Y-m-d') ?>" required>

            <label for="PaymentMethod">Payment Method</label>
            <select name="PaymentMethod" id="PaymentMethod" onchange="toggleFields()" required>
                <option value="">-- Select --</option>
                <option value="Credit Card">Credit Card</option>
                <option value="Cash">Cash</option>
            </select>

            <div id="creditFields" style="display:none;">
                <label for="CardHolderName">Card Holder Name</label>
                <input type="text" name="CardHolderName" placeholder="Card Holder Name">

                <label for="CardNumber">Card Number</label>
                <input type="text" name="CardNumber" placeholder="Card Number">

                <label for="CardExpiry">Card Expiry</label>
                <input type="month" name="CardExpiry" placeholder="MM/YYYY">
            </div>

            <div id="cashFields" style="display:none;">
                <label for="CashReceivedBy">Received By</label>
                <input type="text" name="CashReceivedBy" placeholder="Received By">

                <label for="ReceiptSerial">Receipt Serial</label>
                <input type="text" name="ReceiptSerial" placeholder="Receipt Serial Number">
            </div>
        </div>

        <div style="width: 100%; display: flex; justify-content: center;">
            <button type="submit" name="submit">Submit</button>
        </div>
    </form>

    <div class="link-group">
        <a href="credit_card.php">View Credit Card Payments</a> |
        <a href="cash.php">View Cash Payments</a> |
        <a href="HomePage.php">Back to Homepage</a>
    </div>
</div>

<script>
    function toggleFields() {
        const method = document.getElementById("PaymentMethod").value;
        document.getElementById("creditFields").style.display = (method === 'Credit Card') ? 'block' : 'none';
        document.getElementById("cashFields").style.display = (method === 'Cash') ? 'block' : 'none';
    }
</script>

</body>
</html>

