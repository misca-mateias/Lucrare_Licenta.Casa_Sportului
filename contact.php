<?php
include 'config.php';

$nr_produse_cos = isset($_SESSION['cos']) ? array_sum($_SESSION['cos']) : 0;
$nr_produse_wishlist = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact & Localizare - Casa Sportului</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            color: #212529;
        }


        .navbar {
            background-color: #ffffff;
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
        }

        .logo {
            font-size: 26px;
            font-weight: 900;
            color: #007cbd;
            text-transform: uppercase;
            text-decoration: none;
        }

        .optiuni-utilizator {
            display: flex;
            align-items: center;
        }

        .optiuni-utilizator a {
            color: #212529;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            margin-left: 25px;
            position: relative;
        }


        .sub-navbar {
            background-color: #0f1c2d;
            padding: 12px 40px;
            display: flex;
        }

        .sub-navbar a {
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-right: 30px;
        }


        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        h1 {
            font-size: 24px;
            color: #0f1c2d;
            text-transform: uppercase;
            margin-bottom: 40px;
            border-left: 5px solid #007cbd;
            padding-left: 15px;
            font-weight: 700;
        }


        .panou-contact {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 30px;
            border-radius: 4px;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            align-items: start;
        }

        .bloc-text {
            font-size: 14px;
            line-height: 1.8;
        }

        .bloc-text h3 {
            font-size: 16px;
            color: #0f1c2d;
            text-transform: uppercase;
            margin-top: 0;
            margin-bottom: 20px;
            padding-bottom: 5px;
            border-bottom: 2px solid #f1f3f5;
        }

        .bloc-text p {
            color: #495057;
            margin: 0 0 20px 0;
        }

        .bloc-text i {
            color: #007cbd;
            width: 20px;
            margin-right: 10px;
        }

        .cadru-harta {
            width: 100%;
            height: 400px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            overflow: hidden;
        }

        .cadru-harta iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Casa Sportului</a>
    <div class="optiuni-utilizator">
        <?php if (isset($_SESSION['user_name'])) { ?>
            <a href="logout.php" style="color: #dc3545;">Ieșire</a>
        <?php } else { ?>
            <a href="login.php">Autentificare</a>
        <?php } ?>
        <a href="dorinte.php"><i class="far fa-heart iconita-nav"></i></a>
        <a href="cos.php"><i class="fas fa-shopping-cart iconita-nav"></i></a>
    </div>
</div>

<div class="sub-navbar">
    <a href="index.php">← Înapoi la prima pagină</a>
    <a href="servicii.php">Vezi Serviciile Clienți</a>
</div>

<div class="container">
    <h1>Localizare Magazin Fizic</h1>

    <div class="panou-contact">

        <div class="bloc-text">
            <h3>Sediul Casa Sportului</h3>
            <p><i class="fas fa-map-marker-alt"></i> Bulevardul Muncii, Nr. 87,<br>Cluj-Napoca, România</p>

            <h3>Program Funcționare</h3>
            <p><i class="fas fa-clock"></i> Luni - Sâmbătă: 09:00 - 21:00<br><i class="fas fa-clock"></i> Duminică: 10:00 - 18:00</p>

            <h3>Contact Direct</h3>
            <p><i class="fas fa-phone"></i> 0757 199 161<br><i class="fas fa-envelope"></i> contact@casasportului.ro</p>
        </div>

        <div class="cadru-harta">
            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2730.80332822436!2d23.639148376858064!3d46.7915354433158!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47490ea3f8cfa40b%3A0xe7f9202517551061!2sBulevardul%20Muncii%2087A%2C%20Cluj-Napoca!5e0!3m2!1sro!2sro!4v1716900000000!5m2!1sro!2sro" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

    </div>
</div>

</body>
</html>