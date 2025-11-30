<?php
include 'db.php';

$RecordID = $_GET['id'];
$msg = '';

$result = $conn->query("SELECT * FROM monthlysalesrecord WHERE RecordID = $RecordID");
$data = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $YearMonth = $_POST['YearMonth'];
    $TotalSales = (float)$_POST['TotalSales'];
    $CreatedBy = (int)$_POST['CreatedBy'];

    $sql = "UPDATE monthlysalesrecord 
            SET YearMonth = '$YearMonth', TotalSales = $TotalSales, CreatedBy = $CreatedBy
            WHERE RecordID = $RecordID";

    if ($conn->query($sql) === TRUE) {
        $msg = "Record updated successfully!";
        header("Location: sales_list.php");
        exit();
    } else {
        $msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Monthly Sales</title>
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

        input {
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

        .msg {
            text-align: center;
            margin-bottom: 15px;
            font-weight: bold;
            color: green;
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
    <h2>Edit Monthly Sales Record</h2>

    <?php if (isset($msg) && $msg): ?>
        <p class="msg"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="post">
        <div class="form-column">
            <label for="YearMonth">Year & Month</label>
            <input type="month" name="YearMonth" id="YearMonth" value="<?= $data['YearMonth'] ?>" required>

            <label for="TotalSales">Total Sales (RM)</label>
            <input type="number" step="0.01" name="TotalSales" id="TotalSales" value="<?= $data['TotalSales'] ?>" required>
        </div>

        <div class="form-column">
            <label for="CreatedBy">Created By (Staff ID)</label>
            <input type="number" name="CreatedBy" id="CreatedBy" value="<?= $data['CreatedBy'] ?>" required>
        </div>

        <div style="width: 100%; display: flex; justify-content: center;">
            <button type="submit" name="update">Update</button>
        </div>
    </form>

    <div class="link-group">
        <a href="sales_list.php">Back to Sales List</a> |
        <a href="HomePage.php">Back to Homepage</a>
    </div>
</div>

</body>
</html>
