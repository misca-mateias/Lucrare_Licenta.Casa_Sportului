<?php
include 'config.php';

if (!isset($_GET['nume']) || empty($_GET['nume'])) {
    header("Location: index.php");
    exit;
}

$categorie_selectata = mysqli_real_escape_string($conexiune, $_GET['nume']);

$sql_filtrare = "SELECT * FROM produse WHERE categorie = '$categorie_selectata' ORDER BY id DESC";
$interogare_categorie = mysqli_query($conexiune, $sql_filtrare);

$nr_produse_cos = isset($_SESSION['cos']) ? array_sum($_SESSION['cos']) : 0;
$nr_produse_wishlist = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categoria <?php echo htmlspecialchars($categorie_selectata); ?> - Casa Sportului</title>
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
            margin-bottom: 30px;
            border-left: 5px solid #007cbd;
            padding-left: 15px;
            font-weight: 700;
        }


        .grila-produse {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 25px;
        }

        .card-produs {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 20px;
            text-align: center;
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: box-shadow 0.2s;
        }

        .card-produs:hover {
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.06);
        }

        .zona-foto-simulata {
            width: 100%;
            height: 160px;
            background-color: #f8f9fa;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: bold;
            color: #6c757d;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .zona-foto-simulata img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .nume-produs {
            font-size: 15px;
            font-weight: bold;
            color: #0f1c2d;
            margin: 5px 0 15px 0;
            min-height: 44px;
            line-height: 1.4;
        }

        .pret-curent {
            font-size: 19px;
            color: #007cbd;
            font-weight: bold;
            margin-bottom: 15px;
            display: block;
        }

        .butoane-card {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 10px;
        }

        .btn-vezi {
            background-color: #007cbd;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 0;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
            border-radius: 3px;
            text-align: center;
        }

        .btn-favorit {
            background-color: #f1f3f5;
            color: #6c757d;
            border: 1px solid #ced4da;
            padding: 12px 15px;
            border-radius: 3px;
            cursor: pointer;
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

        <a href="dorinte.php">
            <i class="far fa-heart iconita-nav"></i>
            <?php if ($nr_produse_wishlist > 0) { ?>
                <span class="contor-nav"><?php echo $nr_produse_wishlist; ?></span>
            <?php } ?>
        </a>

        <a href="cos.php">
            <i class="fas fa-shopping-cart iconita-nav"></i>
            <?php if ($nr_produse_cos > 0) { ?>
                <span class="contor-nav"><?php echo $nr_produse_cos; ?></span>
            <?php } ?>
        </a>
    </div>
</div>

<div class="sub-navbar">
    <a href="index.php">← Înapoi la prima pagină</a>
</div>

<div class="container">
    <h1>Articole din categoria: <?php echo htmlspecialchars($categorie_selectata); ?></h1>

    <div class="grila-produse">
        <?php if (mysqli_num_rows($interogare_categorie) > 0) { ?>
            <?php while($produs = mysqli_fetch_assoc($interogare_categorie)) { ?>
                <div class="card-produs">
                    <div>
                        <div class="zona-foto-simulata">
                            <?php
                            $cale_poza = "imagini/" . $produs['imagine'];
                            if (!empty($produs['imagine']) && $produs['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                                ?>
                                <img src="<?php echo $cale_poza; ?>" alt="<?php echo htmlspecialchars($produs['nume']); ?>">
                            <?php } else { ?>
                                <span>FOTO .JPG</span>
                            <?php } ?>
                        </div>
                        <div class="nume-produs"><?php echo htmlspecialchars($produs['nume']); ?></div>
                    </div>
                    <div>
                        <span class="pret-curent"><?php echo number_format($produs['pret'], 2); ?> RON</span>
                        <div class="butoane-card">
                            <a href="detalii_produs.php?id=<?php echo $produs['id']; ?>" class="btn-vezi">Vezi Detalii</a>
                            <a href="adauga_favorit.php?id=<?php echo $produs['id']; ?>" class="btn-favorit"><i class="far fa-heart"></i></a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <p style="color: #6c757d;">Nu s-a găsit niciun produs adăugat în această categorie momentan.</p>
        <?php } ?>
    </div>
</div>

</body>
</html>