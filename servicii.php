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
    <title>Serviciile Noastre - Casa Sportului</title>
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

        .iconita-nav {
            font-size: 20px;
        }

        .contor-nav {
            position: absolute;
            top: -10px;
            right: -12px;
            background-color: #007cbd;
            color: #ffffff;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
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

        .grila-servicii {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .box-serviciu {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 30px;
            border-radius: 4px;
            transition: box-shadow 0.2s;
        }

        .box-serviciu:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .box-serviciu .titlu-serviciu {
            font-size: 16px;
            font-weight: bold;
            color: #0f1c2d;
            text-transform: uppercase;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .box-serviciu .titlu-serviciu i {
            color: #007cbd;
            font-size: 18px;
        }

        .box-serviciu p {
            font-size: 14px;
            color: #495057;
            line-height: 1.6;
            margin: 0;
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
    <a href="index.php">← Înapoi la magazin</a>
    <a href="contact.php" style="margin-left: auto; color: #34a5e3;">Unde ne găsiți? (Contact & Hartă) →</a>
</div>

<div class="container">
    <h1>Serviciile Clienți - Casa Sportului</h1>

    <div class="grila-servicii">
        <div class="box-serviciu">
            <div class="titlu-serviciu"><i class="fas fa-id-card"></i> Cardul de Fidelitate</div>
            <p>Fiecare leu cheltuit aduce puncte. Strânge puncte la fiecare comandă finalizată și transformă-le în reduceri reale direct în coșul tău de cumpărături la următoarele vizite.</p>
        </div>

        <div class="box-serviciu">
            <div class="titlu-serviciu"><i class="fas fa-truck"></i> Livrare și Ridicare</div>
            <p>Livrare rapidă prin curier oriunde în țară cu plata securizată cu cardul sau numerar la livrare (ramburs). Opțional, puteți ridica produsele gratuit din magazinul nostru.</p>
        </div>

        <div class="box-serviciu">
            <div class="titlu-serviciu"><i class="fas fa-tools"></i> Service Echipamente</div>
            <p>Oferim mentenanță completă pentru biciclete, gantere sau alte accesorii achiziționate. Tehnicienii noștri din magazin se asigură că echipamentul tău este mereu în siguranță.</p>
        </div>
    </div>
</div>

</body>
</html>