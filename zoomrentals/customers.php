<?php
include 'db.php';

// Updated query to count promo codes used per customer
$result = $conn->query("
    SELECT 
        c.*, 
        COUNT(b.PromoCode) AS PromoCount
    FROM Customer c
    LEFT JOIN Booking b 
        ON c.CustomerID = b.CustomerID AND b.PromoCode IS NOT NULL
    GROUP BY c.CustomerID
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer List</title>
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
    <h2>Customer List</h2>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>License</th>
            <th>Nationality</th>
            <th>Gender</th>
            <th>Contact</th>
            <th>Birthdate</th>
            <th>Membership</th>
            <th>Promo Codes Used</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['CustomerID'] ?></td>
            <td><?= $row['FullName'] ?></td>
            <td><?= $row['DriversLicenseNum'] ?></td>
            <td><?= $row['Nationality'] ?></td>
            <td><?= $row['Gender'] ?></td>
            <td><?= $row['ContactNum'] ?></td>
            <td><?= $row['DateOfBirth'] ?></td>
            <td><?= $row['Membership'] ?></td>
            <td><?= $row['PromoCount'] ?></td>
            <td>
                <a href="edit_customer.php?id=<?= $row['CustomerID'] ?>">Edit</a> |
                <a href="delete_customer.php?id=<?= $row['CustomerID'] ?>" onclick="return confirm('Are you sure?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="nav-links">
        <a href="registers.php">Back to Register Customer</a> |
        <a href="HomePage.php">Back to Homepage</a>
    </div>
</div>

</body>
</html>

