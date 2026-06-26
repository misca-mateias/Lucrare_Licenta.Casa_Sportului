<?php
include 'config.php';

if (isset($_GET['elimina_id'])) {
    $id_eliminare = intval($_GET['elimina_id']);

    if (isset($_SESSION['wishlist'])) {
        if (($cheie = array_search($id_eliminare, $_SESSION['wishlist'])) !== false) {
            unset($_SESSION['wishlist'][$cheie]);
            $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
        }
    }
    header("Location: dorinte.php");
    exit;
}

$produse_favorite = array();

if (isset($_SESSION['wishlist']) && !empty($_SESSION['wishlist'])) {
    $sir_iduri = implode(',', array_map('intval', $_SESSION['wishlist']));

    $sql_favorite = "SELECT * FROM produse WHERE id IN ($sir_iduri) ORDER BY id DESC";
    $rezultat_favorite = mysqli_query($conexiune, $sql_favorite);

    while ($rand = mysqli_fetch_assoc($rezultat_favorite)) {
        $produse_favorite[] = $rand;
    }
}

$nr_produse_cos = isset($_SESSION['cos']) ? array_sum($_SESSION['cos']) : 0;
$nr_produse_wishlist = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista mea de dorințe - Casa Sportului</title>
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

        .grila-favorite {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .card-favorit {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 20px;
            border-radius: 4px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: box-shadow 0.2s;
        }

        .card-favorit:hover {
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.06);
        }


        .zona-imagine {
            position: relative;
            width: 100%;
            height: 160px;
            background-color: #f8f9fa;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            overflow: hidden;
        }

        .zona-imagine img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        /* MODIFICAT: Stil nou, rotund, cu iconiță de gunoi pentru ștergere rapidă */
        .btn-sterge-favorit-bula {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ffffff;
            color: #6c757d;
            border: 1px solid #dee2e6;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            z-index: 10;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-sterge-favorit-bula:hover {
            background-color: #ffe3e3;
            color: #dc3545;
            border-color: #ffc9c9;
            transform: scale(1.05);
        }

        .badge-reducere-colt {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: #dc3545;
            color: #ffffff;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 8px;
            border-radius: 3px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.15);
            z-index: 10;
        }

        .nume-produs {
            font-size: 15px;
            font-weight: bold;
            color: #0f1c2d;
            margin-bottom: 10px;
            min-height: 44px;
            line-height: 1.4;
        }


        .zona-pret {
            margin-bottom: 15px;
            min-height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .pret-curent {
            font-size: 19px;
            color: #007cbd;
            font-weight: bold;
        }

        .pret-vechi {
            font-size: 14px;
            color: #dc3545;
            text-decoration: line-through;
            margin-left: 5px;
        }

        .btn-actiune {
            background-color: #0f1c2d;
            color: #ffffff;
            text-decoration: none;
            padding: 12px 0;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            border-radius: 3px;
            display: block;
            transition: background-color 0.2s;
        }

        .btn-actiune:hover {
            background-color: #007cbd;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Casa Sportului</a>

    <div class="optiuni-utilizator">
        <a href="cos.php">
            <i class="fas fa-shopping-cart iconita-nav"></i>
            <?php if ($nr_produse_cos > 0) { ?>
                <span class="contor-nav"><?php echo $nr_produse_cos; ?></span>
            <?php } ?>
        </a>

        <a href="dorinte.php" style="color: #007cbd;">
            <i class="fas fa-heart iconita-nav"></i>
            <?php if ($nr_produse_wishlist > 0) { ?>
                <span class="contor-nav"><?php echo $nr_produse_wishlist; ?></span>
            <?php } ?>
        </a>
    </div>
</div>

<div class="sub-navbar">
    <a href="index.php">← Continuă cumpărăturile</a>
</div>

<div class="container">
    <h1>Lista mea de produse favorite</h1>

    <div class="grila-favorite">
        <?php if (!empty($produse_favorite)) { ?>
            <?php foreach ($produse_favorite as $produs) { ?>
                <div class="card-favorit">

                    <div>
                        <div class="zona-imagine">

                            <?php
                            if (!empty($produs['pret_vechi']) && $produs['pret_vechi'] > 0 && $produs['pret_vechi'] > $produs['pret']) {
                                $procent = round((1 - ($produs['pret'] / $produs['pret_vechi'])) * 100);
                                echo '<div class="badge-reducere-colt">-' . $procent . '%</div>';
                            }
                            ?>


                            <a href="dorinte.php?elimina_id=<?php echo $produs['id']; ?>" class="btn-sterge-favorit-bula" title="Elimină de la favorite">
                                <i class="fas fa-trash-alt" style="font-size: 13px;"></i>
                            </a>


                            <?php
                            $cale_poza = "imagini/" . $produs['imagine'];
                            if (!empty($produs['imagine']) && $produs['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                                ?>
                                <img src="<?php echo $cale_poza; ?>" alt="<?php echo htmlspecialchars($produs['nume']); ?>">
                            <?php } else { ?>
                                <span style="font-size: 11px; font-weight: bold; color: #6c757d; text-transform: uppercase;">FOTO LIPSĂ</span>
                            <?php } ?>
                        </div>

                        <div class="nume-produs"><?php echo htmlspecialchars($produs['nume']); ?></div>
                    </div>

                    <div>
                        <div class="zona-pret">
                            <span class="pret-curent"><?php echo number_format($produs['pret'], 2); ?> RON</span>
                            <?php if (!empty($produs['pret_vechi']) && $produs['pret_vechi'] > 0) { ?>
                                <span class="pret-vechi"><?php echo number_format($produs['pret_vechi'], 2); ?> RON</span>
                            <?php } ?>
                        </div>
                        <a href="detalii_produs.php?id=<?php echo $produs['id']; ?>" class="btn-actiune">Vezi produs complet</a>
                    </div>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div style="grid-column: 1 / -1; background-color: #ffffff; border: 1px solid #dee2e6; padding: 40px; text-align: center; border-radius: 4px; color: #6c757d;">
                Nu ai adăugat niciun produs în lista de dorințe până acum.
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>