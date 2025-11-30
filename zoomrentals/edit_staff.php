<?php
include 'db.php';

$staffID = $_GET['id'] ?? null;

if (!$staffID) {
    die("Invalid staff ID.");
}

// Fetch current staff info
$result = $conn->query("SELECT * FROM staff WHERE StaffID = $staffID");

if ($result->num_rows !== 1) {
    die("Staff record not found.");
}

$staff = $result->fetch_assoc();

if (isset($_POST['submit'])) {
    $StaffName = $conn->real_escape_string($_POST['StaffName']);
    $Department = $conn->real_escape_string($_POST['Department']);
    $StaffPosition = $conn->real_escape_string($_POST['StaffPosition']);
    $ClockIn = $_POST['ClockIn'];
    $ClockOut = $_POST['ClockOut'];

    $update = $conn->query("
        UPDATE Staff
        SET StaffName = '$StaffName',
            Department = '$Department',
            StaffPosition = '$StaffPosition',
            ClockIn = '$ClockIn',
            ClockOut = '$ClockOut'
        WHERE StaffID = $staffID
    ");

    if ($update) {
        header("Location: staff.php");
        exit();
    } else {
        echo "Error updating staff: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Staff</title>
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
    <h2>Edit Staff #<?= $staffID ?></h2>

    <form method="post">
        <label>Staff Name:</label>
        <input type="text" name="StaffName" value="<?= htmlspecialchars($staff['StaffName']) ?>" required>

        <label>Department:</label>
        <select name="Department" required>
            <option value="Inspector" <?= $staff['Department'] === 'Inspector' ? 'selected' : '' ?>>Inspector</option>
            <option value="Sales" <?= $staff['Department'] === 'Sales' ? 'selected' : '' ?>>Sales</option>
        </select>

        <label>Position:</label>
        <select name="StaffPosition" required>
            <option value="Senior Staff" <?= $staff['StaffPosition'] === 'Senior Staff' ? 'selected' : '' ?>>Senior Staff</option>
            <option value="Junior Staff" <?= $staff['StaffPosition'] === 'Junior Staff' ? 'selected' : '' ?>>Junior Staff</option>
        </select>

        <label>Clock In:</label>
        <input type="time" name="ClockIn" value="<?= $staff['ClockIn'] ?>" required>

        <label>Clock Out:</label>
        <input type="time" name="ClockOut" value="<?= $staff['ClockOut'] ?>" required>

        <button type="submit" name="submit">Save Changes</button>
    </form>

    <div class="link-group">
        <a href="staff.php">Back to Staff List</a>
    </div>
</div>

</body>
</html>
