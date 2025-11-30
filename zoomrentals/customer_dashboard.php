<!DOCTYPE html>
<?php
include 'db.php';
$vehicleResult = $conn->query("SELECT VehicleID, VehicleBrand, VehicleModel, RentPrice FROM Vehicle WHERE Availability = 'Available'");
$staffResult = $conn->query("SELECT StaffID, StaffName FROM staff");
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rent a Car - ZoomRentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
        }

        .header {
            background-color: white;
            padding: 20px 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid #ddd;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            position: absolute;
            left: 60px;
        }

        .logo img {
            width: 80px;
            height: 30px;
        }

        .logo span {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .title {
            font-size: 2rem;
            font-weight: 600;
            color: #333;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 40px;
            gap: 30px;
        }

        .car-card {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 280px;
            padding: 20px;
            text-align: center;
            transition: transform 0.2s;
        }

        .car-card:hover {
            transform: translateY(-5px);
        }

        .car-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .car-card h2 {
            font-size: 1.2rem;
            margin: 10px 0 5px;
        }

        .car-details {
            font-size: 0.95rem;
            color: #666;
            margin-bottom: 10px;
        }

        .car-price {
            font-weight: 600;
            color: #ff6600;
            font-size: 1.1rem;
        }


        .form-box {
            max-width: 800px;
            margin: 40px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .form-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-top: 5px;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="logo">
        <img src="images/purplecar.png" alt="Logo">
        <span>ZoomRentals</span>
    </div>
    <div class="title">Rent a Car</div>
</div>
 

    <div class="container">
        <div class="car-card" data-brand="Perodua" data-seaters="5" data-type="Car" data-price="90">
            <img src="images/peroduaaxia.png" alt="Perodua Axia">
            <h2>Perodua Axia</h2>
            <div class="car-details">5-seater</div>
            <div class="car-price">RM90/day</div>
        </div>

        <div class="car-card" data-brand="Perodua" data-seaters="5" data-type="Car" data-price="70">
            <img src="images/peroduaviva.png" alt="Perodua Viva">
            <h2>Perodua Viva</h2>
            <div class="car-details">5-seater</div>
            <div class="car-price">RM70/day</div>
        </div>

        <div class="car-card" data-brand="Perodua" data-seaters="7" data-type="Car" data-price="90">
            <img src="images/peroduamyvi.png" alt="Perodua Myvi">
            <h2>Perodua Myvi</h2>
            <div class="car-details">7-seater</div>
            <div class="car-price">RM90/day</div>
        </div>

        <div class="car-card" data-brand="Proton" data-seaters="5" data-type="Car" data-price="120">
            <img src="images/protoniriz.png" alt="Proton Iriz">
            <h2>Proton Iriz</h2>
            <div class="car-details">5-seater</div>
            <div class="car-price">RM120/day</div>
        </div>

        <div class="car-card" data-brand="Toyota" data-seaters="5" data-type="Car" data-price="450">
            <img src="images/toyotacamryhybrid.png" alt="Toyota Camry Hybrid">
            <h2>Toyota Camry Hybrid</h2>
            <div class="car-details">5-seater</div>
            <div class="car-price">RM450/day</div>
        </div>

        <div class="car-card" data-brand="Toyota" data-seaters="7" data-type="Car" data-price="420">
            <img src="images/vellfire.png" alt="Toyota Vellfire">
            <h2>Toyota Vellfire</h2>
            <div class="car-details">7-seater</div>
            <div class="car-price">RM420/day</div>
        </div>

        <div class="car-card" data-brand="Toyota" data-seaters="7" data-type="Car" data-price="160">
            <img src="images/avanza.png" alt="Toyota Avanza">
            <h2>Toyota Avanza</h2>
            <div class="car-details">7-seater</div>
            <div class="car-price">RM160/day</div>
        </div>

        <div class="car-card" data-brand="Toyota" data-seaters="11" data-type="Car" data-price="260">
            <img src="images/hiace.png" alt="Toyota Hiace">
            <h2>Toyota Hiace</h2>
            <div class="car-details">11-seater</div>
            <div class="car-price">RM260/day</div>
        </div>

        <div class="car-card" data-brand="Nissan" data-seaters="14" data-type="Van" data-price="3200">
            <img src="images/urvannv350.png" alt="Nissan Urvan NV350">
            <h2>Nissan Urvan NV350</h2>
            <div class="car-details">14-seater</div>
            <div class="car-price">RM320/day</div>
        </div>
    </div>

<div class="form-box">
    <h2 style="text-align: center;">Book a Vehicle</h2>
    <form method="POST" action="payment_cust.php">
        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            <div style="flex: 1 1 45%;">
                <label>Customer ID</label>
                <input type="number" name="CustomerID" class="form-input" required>
            </div>
            <div style="flex: 1 1 45%;">
                <label for="VehicleID">Vehicle</label>
                <select name="VehicleID" id="VehicleID" required class="form-input">
                    <option value="">-- Select a Vehicle --</option>
                    <?php while ($vehicle = $vehicleResult->fetch_assoc()): ?>
                        <option value="<?= $vehicle['VehicleID'] ?>">
                            <?= $vehicle['VehicleID'] ?> - <?= htmlspecialchars($vehicle['VehicleBrand']) ?> <?= htmlspecialchars($vehicle['VehicleModel']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div style="flex: 1 1 45%;">
                <label>Pickup Location</label>
                <input type="text" name="PickupLocation" class="form-input" required>
            </div>
            <div style="flex: 1 1 45%;">
                <label>Pickup Date</label>
                <input type="datetime-local" name="PickupDate" class="form-input" required>
            </div>
            <div style="flex: 1 1 45%;">
                <label>Return Location</label>
                <input type="text" name="ReturnLocation" class="form-input" required>
            </div>
            <div style="flex: 1 1 45%;">
                <label>Return Date</label>
                <input type="datetime-local" name="ReturnDate" class="form-input" required>
            </div>
            <div style="flex: 1 1 100%;">
                <label>Promo Code (optional)</label>
                <input type="text" name="PromoCode" class="form-input">
            </div>

            <!-- Payment Method Section -->
            <div style="flex: 1 1 100%;">
                <label>Payment Method</label>
                <select name="PaymentMethod" id="PaymentMethod" class="form-input" required onchange="togglePaymentFields()">
                    <option value="">-- Select Payment Method --</option>
                    <option value="CreditCard">Credit Card</option>
                    <option value="Cash">Cash</option>
                </select>
            </div>

            <!-- Credit Card Fields -->
            <div id="creditCardFields" style="display: none; flex: 1 1 100%;">
                <label>Cardholder Name</label>
                <input type="text" name="CardholderName" class="form-input">
                <label>Card Number</label>
                <input type="text" name="CardNumber" class="form-input" maxlength="19">
                <label>Card Expiry (MM/YY)</label>
                <input type="text" name="CardExpiry" class="form-input" placeholder="MM/YY">
            </div>

            <!-- Cash Fields -->
            <div id="cashFields" style="display: none; flex: 1 1 100%;">
                <label>Cash Received By (Staff)</label>
                <select name="CashReceivedBy" class="form-input">
                    <option value="">-- Select Staff --</option>
                    <?php while ($staff = $staffResult->fetch_assoc()): ?>
                        <option value="<?= $staff['StaffID'] ?>">
                            <?= $staff['StaffID'] ?> - <?= htmlspecialchars($staff['StaffName']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- Manual Total Price Field -->
            <div style="flex: 1 1 100%;">
                <label>Total Price (RM)</label>
                <input type="number" step="0.01" name="AmountPaid" id="AmountPaid" class="form-input" required>
            </div>

            <div style="text-align: center; flex: 1 1 100%; margin-top: 20px;">
                <button type="submit" style="padding: 12px 30px; font-size: 16px; background-color: #e100ff; color: white; border: none; border-radius: 8px; cursor: pointer;">Proceed to Payment</button>
            </div>
        </div>
    </form>
</div>

<script>
function togglePaymentFields() {
    const method = document.getElementById("PaymentMethod").value;
    document.getElementById("creditCardFields").style.display = method === "CreditCard" ? "block" : "none";
    document.getElementById("cashFields").style.display = method === "Cash" ? "block" : "none";
}
</script>

</body>
</html>
  