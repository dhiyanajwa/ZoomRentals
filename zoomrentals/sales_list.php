<?php
include 'db.php';

// Fetch sales records
$result = $conn->query("SELECT * FROM monthlysalesrecord ORDER BY YearMonth DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Monthly Sales Records</title>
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
            color: #333;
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

        .add-btn {
            display: inline-block;
            background-color: #e100ff;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-bottom: 20px;
            transition: background-color 0.3s;
        }

        .add-btn:hover {
            background-color: #003fcc;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Monthly Sales Records</h2>

    <div style="text-align: right;">
        <a href="add_monthly_sales.php" class="add-btn">Add New Record</a>
    </div>

    <table>
        <tr>
            <th>Record ID</th>
            <th>Year-Month</th>
            <th>Total Sales (RM)</th>
            <th>Created At</th>
            <th>Created By (Staff ID)</th>
            <th>Actions</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['RecordID'] ?></td>
                    <td><?= date('Y-m', strtotime($row['YearMonth'])) ?></td>
                    <td><?= number_format($row['TotalSales'], 2) ?></td>
                    <td><?= $row['CreatedAt'] ?></td>
                    <td><?= $row['CreatedBy'] ?></td>
                    <td>
                        <a href="edit_monthly_sales.php?id=<?= $row['RecordID'] ?>">Edit</a> |
                        <a href="delete_monthly_sales.php?id=<?= $row['RecordID'] ?>" 
                           onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="6">No sales records found.</td></tr>
        <?php endif; ?>
    </table>

    <div class="nav-links">
        <a href="HomePage.php">Back to Homepage</a>
    </div>
</div>

</body>
</html>
