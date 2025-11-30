<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Why Choose ZoomRentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: url('images/bgcar.png') no-repeat center center/cover;
            position: relative;
        }

        .overlay {
            background-color: rgba(0, 0, 0, 0.6);
            height: 100%;
            width: 100%;
            padding: 0 60px;
            display: flex;
            flex-direction: column;
        }

        /* Top bar */
        .topbar {
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #fff;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .logo img {
            width: 80px;
            height: 30px;
        }

        .login-button {
            padding: 10px 20px;
            background-color: #e100ff;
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

        .home-button {
            padding: 10px 20px;
            background-color: #ffffff;
            color: #e100ff;
            border: 2px solid #e100ff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            margin-left: 10px;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .home-button:hover {
            background-color: #e100ff;
            color: #fff;
        }

        .top-buttons {
        display: flex;
        align-items: center;
        gap: 10px; /* controls space between buttons */
    }


        /* Title */
        .main-title {
            color: white;
            text-align: center;
            font-size: 3rem;
            font-weight: 700;
            margin: 30px 0 60px;
        }

        /* Card container */
        .cards {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .card {
            background-color: rgba(15, 16, 16, 0.9);
            width: 200px;
            height: 400px; /* taller rectangle */
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s ease;
        }


        .card:hover {
            transform: translateY(-10px);
            background-color: rgba(255, 255, 255, 0.7);
        }

        .card-title {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.2rem;
            font-weight: 600;
            color: white;
            z-index: 2;
            transition: all 0.3s ease;
            opacity: 1;
        }

        /* Hide title on hover */
        .card:hover .card-title {
            opacity: 0;
        }



        .card-description {
            opacity: 0;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: auto;
            width: 90%;
            height: fit-content;
            background-color: rgba(0, 0, 0, 0.5); /* semi-transparent black */
            color: #fff; /* white text */
            font-size: 0.95rem;
            text-align: center;
            transition: opacity 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            border-radius: 10px;
            z-index: 1;
        }



        .card:hover .card-description {
            opacity: 1;
        }

        .card-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            border-radius: 16px;
            transition: opacity 0.3s ease;
            z-index: 0;
        }

        .card:hover .card-img {
            opacity: 0.7; /* Make the image more visible (0.7 is more than 0.3) */
        }


    </style>
</head>
<body>
    <div class="overlay">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="logo">
                <img src="images/purplecar.png" alt="Logo">
                ZoomRentals
            </div>
            <div class="top-buttons">
                <a href="login.php" class="login-button">Login</a>
                <a href="zoomrentals.php" class="home-button">Back to Homepage</a>
            </div>
        </div>

        <!-- Title -->
        <h1 class="main-title">Why Choose ZoomRentals</h1>

        <!-- Rectangles container (WRAPPING starts here) -->
        <div class="cards">
            <div class="card">
                <div class="card-title">Why choose our car?</div>
                <img src="images/car1.png" alt="Why our car" class="card-img">
                <div class="card-description">
                    Our fleet includes the latest models, all well-maintained, fuel-efficient, and reliable for long-distance or city rides.
                </div>
            </div>

            <div class="card">
                <div class="card-title">Why choose our service?</div>
                <img src="images/car2.png" alt="Why our service" class="card-img">
                <div class="card-description">
                    24/7 support, easy booking process, and flexible pickup/drop-off options to suit your schedule and needs.
                </div>
            </div>

            <div class="card">
                <div class="card-title">Is it worth it?</div>
                <img src="images/car3.png" alt="Is it worth it" class="card-img">
                <div class="card-description">
                    With competitive pricing, quality assurance, and top-tier customer care, every ringgit spent is value returned.
                </div>
            </div>
        </div>
        <!-- Rectangles container (WRAPPING ends here) -->

    </div>
</body>

</html>
