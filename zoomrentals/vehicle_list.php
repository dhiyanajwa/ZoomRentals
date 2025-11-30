<?php
include 'db.php';

$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

if ($filter === 'lifetime') {
    $sql = "SELECT * FROM Vehicle ORDER BY LifetimeRentalCount DESC LIMIT 5";
} elseif ($filter === 'Monthly') {
    $sql = "SELECT * FROM Vehicle ORDER BY MonthlyRentalFrequency DESC LIMIT 5";
} else {
    $sql = "SELECT * FROM Vehicle ORDER BY VehicleID DESC";
}

$result = $conn->query($sql);

echo "<table>
<tr>
    <th>ID</th>
    <th>Type</th>
    <th>Brand</th>
    <th>Model</th>
    <th>Plate</th>
    <th>Status</th>
    <th>Price/Day</th>
    <th>Lifetime Rent</th>
    <th>Monthly Frequency</th>
    <th>Actions</th>
</tr>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['VehicleID']}</td>
        <td>{$row['VehicleType']}</td>
        <td>{$row['VehicleBrand']}</td>
        <td>{$row['VehicleModel']}</td>
        <td>{$row['PlateNum']}</td>
        <td>{$row['Availability']}</td>
        <td>RM " . number_format($row['RentPrice'], 2) . "</td>
        <td>{$row['LifetimeRentalCount']}</td>
        <td>{$row['MonthlyRentalFrequency']}</td>
        <td>
            <a href='edit_vehicle.php?id={$row['VehicleID']}'>Edit</a> |
            <a href='delete_vehicle.php?id={$row['VehicleID']}' onclick=\"return confirm('Are you sure you want to delete this vehicle?');\">Delete</a>
        </td>
    </tr>";
}

echo "</table>";
