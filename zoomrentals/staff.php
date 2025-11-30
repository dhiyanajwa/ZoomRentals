<?php
include 'db.php';
$msg = "";

// Handle form submission
if (isset($_POST['submit'])) {
    $StaffID = (int)$_POST['StaffID'];
    $StaffName = $conn->real_escape_string($_POST['StaffName']);
    $Department = $conn->real_escape_string($_POST['Department']);
    $StaffPosition = $conn->real_escape_string($_POST['StaffPosition']);
    $ClockIn = $_POST['ClockIn'];
    $ClockOut = $_POST['ClockOut'];

    $sql = "INSERT INTO staff (StaffID, StaffName, Department, StaffPosition, ClockIn, ClockOut)
            VALUES ($StaffID, '$StaffName', '$Department', '$StaffPosition', '$ClockIn', '$ClockOut')";

    if ($conn->query($sql) === TRUE) {
        $msg = "Staff registered successfully!";
    } else {
        $msg = "Error: " . $conn->error;
    }
}

// Fetch staff data
$staffList = $conn->query("SELECT * FROM staff ORDER BY StaffID DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Staff Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html { height: 100%; font-family: 'Poppins', sans-serif; }

        body {
            background: url('images/bglogin.jpg') no-repeat center center/cover;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px;
        }

        .glass-box {
            background: rgba(255, 255, 255, 0.25);
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 40px;
            width: 700px;
            margin-bottom: 40px;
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
            width: 200px;
            background-color: #e100ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
            align-self: center;
        }

        button:hover {
            background-color: #003fcc;
        }

        .message {
            text-align: center;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .message.success { color: green; }
        .message.error { color: red; }

        .table-container {
            background-color: #f4f4f4;
            border-radius: 16px;
            padding: 30px;
            width: 1100px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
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
            font-weight: 600;
        }

        .nav-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="glass-box">
    <h2>Register New Staff</h2>

    <?php if (isset($msg)): ?>
        <p class="message <?= strpos($msg, 'Error') !== false ? 'error' : 'success' ?>"><?= htmlspecialchars($msg) ?></p>
    <?php endif; ?>

    <form method="post">
        <label>Staff ID:</label>
        <input type="number" name="StaffID" required>

        <label>Staff Name:</label>
        <input type="text" name="StaffName" required>

        <label>Department:</label>
        <select name="Department" required>
            <option value="">-- Select Department --</option>
            <option value="Inspector">Inspector</option>
            <option value="Sales">Sales</option>
        </select>

        <label>Position:</label>
        <select name="StaffPosition" required>
            <option value="">-- Select Position --</option>
            <option value="Senior Staff">Senior Staff</option>
            <option value="Junior Staff">Junior Staff</option>
        </select>

        <label>Clock In:</label>
        <input type="time" name="ClockIn" required>

        <label>Clock Out:</label>
        <input type="time" name="ClockOut" required>

        <button type="submit" name="submit">Submit Staff</button>
    </form>
</div>

<div class="table-container">
    <h2 style="text-align: center;">Existing Staff Records</h2>

    <table>
        <thead>
            <tr>
                <th>Staff ID</th>
                <th>Name</th>
                <th>Department</th>
                <th>Position</th>
                <th>Clock In</th>
                <th>Clock Out</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = $staffList->fetch_assoc()): ?>
            <tr>
                <td><?= $row['StaffID'] ?></td>
                <td><?= htmlspecialchars($row['StaffName']) ?></td>
                <td><?= $row['Department'] ?></td>
                <td><?= $row['StaffPosition'] ?></td>
                <td><?= $row['ClockIn'] ?></td>
                <td><?= $row['ClockOut'] ?></td>
                <td>
                    <a href="edit_staff.php?id=<?= $row['StaffID'] ?>">Edit</a> |
                    <a href="delete_staff.php?id=<?= $row['StaffID'] ?>" onclick="return confirm('Are you sure you want to delete this staff record?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="nav-links">
    <a href="HomePage.php">Back to Homepage</a>
</div>

</body>
</html>

