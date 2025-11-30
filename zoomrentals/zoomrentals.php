<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ZoomRentals</title>
    <!-- Canva Sans Alternative Font (Poppins) -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f4f4;
            height: 100vh;
            display: flex;
        }

        .top-left-logo {
            position: absolute;
            top: 25px;
            left: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .top-left-logo img {
            width: 80px;
            height: 30px;
        }

        .top-left-logo span {
            font-size: 1.4rem;
            font-weight: 600;
            color: #333;
        }

        .top-right-buttons {
            position: absolute;
            top: 30px;
            right: 40px;
            display: flex;
            gap: 15px;
        }

        .button {
            padding: 12px 24px;
            font-size: 1rem;
            background-color: rgb(225, 0, 255);
            color: white;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: background-color 0.3s ease;
        }

        .button:hover {
            background-color: #003fcc;
        }

        .left-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-left: 60px;
            padding-bottom: 10px;
        }

        .left-section h1 {
            font-size: 5rem;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .description {
            font-size: 1.2rem;
            color: #333;
            max-width: 600px;
        }

        .right-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-right: 5px;
            padding-bottom: 60px;
        }

        .right-section img {
            width: 80%;
            height: auto;
        }

        .book-button {
    margin-top: 50px;
    display: inline-block;
    width: 300px; /* Set specific width */
    text-align: center;
    padding: 14px 0;
    background-color:rgb(225, 0, 255);
    color: white;
    font-size: 1rem;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    transition: background-color 0.3s ease;
}


    .book-button:hover {
        background-color: #cc5200;
    }

    </style>
</head>
<body>
    <!-- Top-left logo with text -->
    <div class="top-left-logo">
        <img src="images/purplecar.png" alt="ZoomRentals Logo">
        <span>ZoomRentals</span>
    </div>

    <!-- Top-right buttons -->
    <div class="top-right-buttons">
        <a href="login.php" class="button">Sign Up or Login</a>
        <a href="pricing.php" class="button">Pricing</a>
        <a href="why.php" class="button">Why ZoomRentals</a>
    </div>

    <!-- Left section: title and description -->
    <div class="left-section">
    <h1>
        Rent the best car<br>
        around the world
    </h1>
    <p class="description">
        We are ZoomRentals that will provide top-notch service for your desired car to rent.
    </p>

    
    <a href="login.php" class="book-button">Interested? Book with us now!</a>
</div>


    <!-- Right section: large image -->
    <div class="right-section">
        <img src="images/purplecar.png" alt="Purple Car">
    </div>
</body>
</html>
