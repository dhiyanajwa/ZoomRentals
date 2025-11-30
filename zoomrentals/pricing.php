<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Explore All Vehicles - ZoomRentals</title>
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
            justify-content: space-between;
            border-bottom: 1px solid #ddd;
            position: relative;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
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
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            font-size: 2rem;
            font-weight: 600;
            color: #333;
        }

        .login-button {
            padding: 10px 20px;
            background-color: rgb(225, 0, 255);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .login-button:hover {
            background-color: #003fcc;
        }

        .top-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .home-button {
            padding: 10px 20px;
            background-color: #ffffff;
            color: #e100ff;
            border: 2px solid #e100ff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .home-button:hover {
            background-color: #e100ff;
            color: #fff;
        }

        .filter-bar {
            text-align: center;
            margin: 30px 0;
            font-size: 16px;
            font-weight: 500;
            color: #333;
            font-family: 'Poppins', sans-serif;
        }

        .filter-bar label {
            margin: 0 15px;
        }

        .filter-bar select,
        .filter-bar input[type="number"] {
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            margin-top: 8px;
            margin-bottom: 10px;
        }

        .filter-bar button {
            padding: 10px 20px;
            margin-top: 10px;
            margin-left: 8px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: 0.3s ease;
        }

        .filter-bar button:first-of-type {
            background-color: #e100ff;
            color: white;
        }

        .filter-bar button:first-of-type:hover {
            background-color: #a000cc;
        }

        .filter-bar button:last-of-type {
            background-color: #ddd;
            color: #333;
        }

        .filter-bar button:last-of-type:hover {
            background-color: #bbb;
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
    </style>
</head>

<body>

    <div class="header">
        <!-- Logo left -->
        <div class="logo">
            <img src="images/purplecar.png" alt="Logo">
            <span>ZoomRentals</span>
        </div>

        <!-- Title center -->
        <div class="title">Explore All Vehicles</div>

        <!-- Login button right -->
        <div class="top-buttons">
            <a href="login.php" class="login-button">Login</a>
            <a href="zoomrentals.php" class="home-button">Back to Homepage</a>
        </div>

    </div>

    <div class="filter-bar">
        <label>Seaters:
            <select id="seatersFilter">
                <option value="">All</option>
                <option value="5">5</option>
                <option value="7">7</option>
                <option value="11">11</option>
                <option value="14">14</option>
            </select>
        </label>

        <label>Type:
            <select id="typeFilter">
                <option value="">All</option>
                <option value="Car">Car</option>
                <option value="Van">Van</option>
            </select>
        </label>

        <label>Brand:
            <select id="brandFilter">
                <option value="">All</option>
                <option value="Perodua">Perodua</option>
                <option value="Proton">Proton</option>
                <option value="Toyota">Toyota</option>
                <option value="Nissan">Nissan</option>
            </select>
        </label>

        <label>Min Price: <input type="number" id="minPrice" step="0.01"></label>
        <label>Max Price: <input type="number" id="maxPrice" step="0.01"></label>

        <button onclick="applyFilters()">Apply Filter</button>
        <button onclick="resetFilters()">Reset</button>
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

    <script>
        function applyFilters() {
            const seaters = document.getElementById('seatersFilter').value;
            const type = document.getElementById('typeFilter').value;
            const brand = document.getElementById('brandFilter').value;
            const minPrice = parseFloat(document.getElementById('minPrice').value) || 0;
            const maxPrice = parseFloat(document.getElementById('maxPrice').value) || Infinity;

            const cards = document.querySelectorAll('.car-card');

            cards.forEach(card => {
                const cardSeaters = card.getAttribute('data-seaters');
                const cardType = card.getAttribute('data-type');
                const cardBrand = card.getAttribute('data-brand');
                const cardPrice = parseFloat(card.getAttribute('data-price'));

                const matchesSeaters = !seaters || cardSeaters === seaters;
                const matchesType = !type || cardType === type;
                const matchesBrand = !brand || cardBrand === brand;
                const matchesPrice = cardPrice >= minPrice && cardPrice <= maxPrice;

                if (matchesSeaters && matchesType && matchesBrand && matchesPrice) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function resetFilters() {
            document.getElementById('seatersFilter').value = '';
            document.getElementById('typeFilter').value = '';
            document.getElementById('brandFilter').value = '';
            document.getElementById('minPrice').value = '';
            document.getElementById('maxPrice').value = '';
            applyFilters(); // Show all cards again
        }
    </script>


</body>

</html>