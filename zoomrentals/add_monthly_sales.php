<?php
include 'db.php';

$msg = "";

// Fetch Staff IDs for the dropdown
$staffs = $conn->query("SELECT StaffID FROM Staff");

// Handle form submission
if (isset($_POST['submit'])) {
    $SalesID = (int)$_POST['SalesID'];
    $Month = $conn->real_escape_string($_POST['Month']);
    $Year = (int)$_POST['Year'];
    $TotalAmount = (float)$_POST['TotalAmount'];
    $CreatedBy = (int)$_POST['CreatedBy'];  // StaffID

    $sql = "INSERT INTO SalesRecord (SalesID, Month, Year, TotalAmount, CreatedBy)
            VALUES ($SalesID, '$Month', $Year, $TotalAmount, $CreatedBy)";

    if ($conn->query($sql) === TRUE) {
        $msg = "Sales record added successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Sales Record</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            padding: 40px;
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
            width: 600px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }


        .container {
            background: white;
            padding: 30px;
            border-radius: 16px;
            max-width: 700px;
            margin: auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        form {
            width: 100%;
        }


        label {
            font-weight: 600;
            display: block;
            margin-top: 15px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            background-color: purple;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background-color: #5e00a3;
        }
        .message {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: <?= strpos($msg, 'Error') !== false ? 'red' : 'green' ?>;
        }
        .link {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
        .link a {
            color: #333;
            text-decoration: none;
            font-weight: 600;
        }
        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Add Monthly Sales Record</h2>

    <?php if ($msg): ?>
        <div class="message"><?= $msg ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Sales ID</label>
        <input type="number" name="SalesID" required>

        <label>Month</label>
        <select name="Month" required>
            <option value="">-- Select Month --</option>
            <?php 
            $months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
            foreach($months as $m):
            ?>
                <option value="<?= $m ?>"><?= $m ?></option>
            <?php endforeach; ?>
        </select>

        <label>Year</label>
        <input type="number" name="Year" value="<?= date('Y') ?>" required>

        <label>Total Amount (RM)</label>
        <input type="number" step="0.01" name="TotalAmount" required>

        <label>Created By (Staff ID)</label>
        <select name="CreatedBy" required>
            <option value="">-- Select Staff ID --</option>
            <?php while($s = $staffs->fetch_assoc()): ?>
                <option value="<?= $s['StaffID'] ?>"><?= $s['StaffID'] ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit" name="submit">Add Sales Record</button>
    </form>

    <div class="link">
        <a href="sales_list.php">Back to Sales List</a>
    </div>
</div>

</body>
</html>
