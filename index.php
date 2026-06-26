<?php
include 'config.php';

$nr_produse_cos = 0;
$nr_produse_wishlist = 0;

if (isset($_SESSION['cos'])) {
    $nr_produse_cos = array_sum($_SESSION['cos']);
}

if (isset($_SESSION['wishlist'])) {
    $nr_produse_wishlist = count($_SESSION['wishlist']);
}

$categorii_disponibile = ["Imbracaminte", "Incaltaminte", "Echipament", "Accesorii"];
$sporturi_disponibile  = ["Fotbal", "Fitness", "Ciclism" , "Box", "Atletism"];

$cautare = "";
$conditie_sql = "WHERE 1=1";

if (isset($_GET['cautare']) && !empty($_GET['cautare'])) {
    $cautare = mysqli_real_escape_string($conexiune, $_GET['cautare']);
    $conditie_sql .= " AND nume LIKE '%$cautare%'";
}

$doar_reduceri = isset($_GET['doar_reduceri']) && $_GET['doar_reduceri'] == '1';

$sql_reduceri = "SELECT * FROM produse $conditie_sql AND pret_vechi IS NOT NULL ORDER BY id DESC";
$interogare_reduceri = mysqli_query($conexiune, $sql_reduceri);

$sql_top_vanzari = "SELECT * FROM produse $conditie_sql ORDER BY vanzari DESC LIMIT 4";
$interogare_top_vanzari = mysqli_query($conexiune, $sql_top_vanzari);

$sql_toate = "SELECT * FROM produse $conditie_sql ORDER BY id DESC";
$interogare_toate = mysqli_query($conexiune, $sql_toate);
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casa Sportului - Magazin Online Echipamente</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f6f8fb;
            color: #333333;
            line-height: 1.5;
        }

        .navbar {
            background-color: #ffffff;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eef2f6;
            box-shadow: 0 2px 10px rgba(0,0,0,0.01);
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: #007cbd;
            text-transform: uppercase;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .formular-cautare {
            flex-grow: 1;
            max-width: 480px;
            margin: 0 30px;
            display: flex;
        }

        .camp-cautare {
            width: 100%;
            padding: 10px 16px;
            font-size: 14px;
            border: 1px solid #dce1e7;
            border-right: none;
            border-radius: 6px 0 0 6px;
            outline: none;
            transition: border-color 0.2s;
            color: #495057;
        }

        .camp-cautare:focus {
            border-color: #007cbd;
        }

        .btn-cautare {
            background-color: #007cbd;
            color: #ffffff;
            border: 1px solid #007cbd;
            padding: 0 20px;
            border-radius: 0 6px 6px 0;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .btn-cautare:hover {
            background-color: #005a8b;
        }

        .optiuni-utilizator {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .text-salut {
            font-size: 14px;
            font-weight: 600;
            color: #495057;
        }

        .optiuni-utilizator a {
            color: #626d7d;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            position: relative;
            transition: color 0.2s;
            display: flex;
            align-items: center;
        }

        .optiuni-utilizator a:hover {
            color: #007cbd;
        }

        .iconita-nav {
            font-size: 18px;
        }

        .contor-nav {
            position: absolute;
            top: -8px;
            right: -10px;
            background-color: #dc3545;
            color: #ffffff;
            font-size: 10px;
            padding: 2px 5px;
            border-radius: 10px;
            font-weight: bold;
            line-height: 1;
        }

        .sub-navbar {
            background-color: #0f1c2d;
            padding: 0 40px;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 28px;
            height: 45px;
        }

        .sub-navbar a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            transition: color 0.2s;
        }

        .sub-navbar a:hover {
            color: #ffffff;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .zona-meniu-categorii {
            position: relative;
            display: inline-block;
            height: 100%;
        }

        .btn-declansator-categorii {
            display: inline-flex;
            align-items: center;
            background-color: #007cbd;
            color: #ffffff;
            border: none;
            padding: 0 18px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            gap: 8px;
            height: 100%;
            transition: background-color 0.2s;
        }

        .btn-declansator-categorii:hover {
            background-color: #005a8b;
        }

        .continut-dropdown-categorii {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background-color: #ffffff;
            min-width: 220px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            border: 1px solid #e2e8f0;
            border-radius: 0 0 6px 6px;
            z-index: 999;
            overflow: hidden;
        }

        .continut-dropdown-categorii.afisat {
            display: block;
        }

        .continut-dropdown-categorii a {
            color: #475569;
            padding: 12px 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.15s, color 0.15s;
        }

        .continut-dropdown-categorii a:hover {
            background-color: #f8fafc;
            color: #007cbd;
        }

        .continut-dropdown-categorii a i {
            color: #94a3b8;
            font-size: 14px;
            width: 16px;
            text-align: center;
        }

        .banner-hero-pro {
            background-color: #0f1c2d !important;
            border-left: 5px solid #dc3545;
            padding: 45px 40px;
            border-radius: 8px;
            margin-bottom: 35px;
            box-shadow: 0 4px 20px rgba(15,28,45,0.03);
        }

        .continut-hero {
            max-width: 550px;
        }

        .badge-hero {
            background-color: #dc3545;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 8px;
            border-radius: 4px;
            display: inline-block;
            margin-bottom: 12px;
            letter-spacing: 0.5px;
        }

        .continut-hero h1 {
            font-size: 28px;
            font-weight: 800;
            color: #ffffff !important;
            text-transform: uppercase;
            margin: 0 0 12px 0;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .continut-hero p {
            font-size: 15px;
            line-height: 1.5;
            margin: 0 0 22px 0;
            color: #94a3b8 !important;
        }

        .btn-hero {
            display: inline-block;
            background-color: #dc3545;
            color: #ffffff !important;
            text-decoration: none;
            padding: 11px 24px;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            border-radius: 6px;
            transition: background-color 0.15s;
        }

        .btn-hero:hover {
            background-color: #bd2130;
        }

        .titlu-sectiune {
            font-size: 18px;
            color: #0f1c2d;
            text-transform: uppercase;
            margin: 45px 0 20px 0;
            border-left: 4px solid #007cbd;
            padding-left: 12px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .carusel-container-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .carusel-produse-orizontal {
            display: flex;
            gap: 20px;
            overflow-x: auto;
            scroll-behavior: smooth;
            white-space: nowrap;
            width: 100%;
            padding: 8px 4px;
        }

        .carusel-produse-orizontal::-webkit-scrollbar {
            display: none;
        }

        .carusel-produse-orizontal {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .card-produs, .card-produs-carusel-fix {
            background-color: #ffffff;
            border: 1px solid #eef2f6;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            transition: box-shadow 0.2s, transform 0.2s;
            box-shadow: 0 2px 4px rgba(0,0,0,0.01);
            text-align: left;
        }

        .card-produs-carusel-fix {
            flex: 0 0 265px;
        }

        .card-produs:hover, .card-produs-carusel-fix:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.04);
            border-color: #e2e8f0;
        }

        .btn-nav-carusel {
            position: absolute;
            background-color: #ffffff;
            color: #475569;
            border: 1px solid #e2e8f0;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            transition: background 0.15s, color 0.15s, transform 0.1s;
        }

        .btn-nav-carusel:hover {
            background-color: #f8fafc;
            color: #007cbd;
        }

        .btn-nav-carusel:active {
            transform: scale(0.95);
        }

        .btn-nav-carusel.stanga {
            left: -14px;
        }

        .btn-nav-carusel.dreapta {
            right: -14px;
        }

        @media (max-width: 768px) {
            .btn-nav-carusel {
                display: none;
            }
        }

        .grila-produse {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
            width: 100%;
        }

        .card-produs .zona-foto-reala,
        .card-produs-carusel-fix .zona-foto-reala {
            position: relative;
            width: 100%;
            height: 170px;
            background-color: #f8fafc;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            overflow: hidden;
        }

        .card-produs .zona-foto-reala img,
        .card-produs-carusel-fix .zona-foto-reala img {
            max-width: 85%;
            max-height: 85%;
            object-fit: contain;
        }

        .categorie-produs {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: 0.3px;
        }

        .nume-produs {
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            margin: 0 0 12px 0;
            min-height: 40px;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            white-space: normal;
        }

        .zona-pret {
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
        }

        .pret-curent {
            font-size: 16px;
            color: #007cbd;
            font-weight: 700;
        }

        .pret-vechi {
            font-size: 13px;
            color: #94a3b8;
            text-decoration: line-through;
        }

        .badge-reducere-colt {
            position: absolute;
            top: 8px;
            left: 8px;
            background-color: #dc3545;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 6px;
            border-radius: 4px;
            z-index: 2;
        }

        .btn-favorit-colt {
            position: absolute;
            top: 8px;
            right: 8px;
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2;
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }

        .favorit-activ {
            color: #dc3545 !important;
            border-color: #fecaca !important;
            background-color: #fff5f5 !important;
        }

        .favorit-inactiv {
            color: #94a3b8;
        }

        .btn-favorit-colt:hover {
            background-color: #f8fafc;
            color: #dc3545;
        }

        .butoane-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }

        .btn-vezi-modern {
            background-color: #f1f5f9;
            color: #475569;
            text-decoration: none;
            padding: 9px 0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            border-radius: 4px;
            text-align: center;
            transition: background 0.15s;
        }

        .btn-vezi-modern:hover {
            background-color: #e2e8f0;
        }

        .btn-adauga-rapid {
            background-color: #10b981;
            color: #ffffff;
            text-decoration: none;
            padding: 9px 0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 11px;
            border-radius: 4px;
            text-align: center;
            transition: background 0.15s;
        }

        .btn-adauga-rapid:hover {
            background-color: #059669;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Casa Sportului</a>

    <form action="index.php" method="GET" class="formular-cautare">
        <input type="text" name="cautare" value="<?php echo htmlspecialchars($cautare); ?>" placeholder="Caută articole, sporturi sau echipamente..." class="camp-cautare" required>
        <button type="submit" class="btn-cautare">Caută</button>
    </form>

    <div class="optiuni-utilizator">
        <?php if (isset($_SESSION['user_name'])) { ?>
            <span class="text-salut">Salut, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>

            <?php if (isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'admin') { ?>
                <a href="admin.php" title="Panou Administrare">
                    <i class="fas fa-user-shield iconita-nav" style="color: #007cbd;"></i>
                </a>
            <?php } ?>

            <a href="logout.php" title="Deconectare cont" style="color: #dc3545;">
                <i class="fas fa-sign-out-alt iconita-nav"></i>
            </a>
        <?php } else { ?>
            <a href="login.php" title="Conectează-te în cont">Autentificare</a>
        <?php } ?>

        <a href="contact.php" title="Localizare Magazin și Contact">
            <i class="fas fa-map-marker-alt iconita-nav" style="color: #495057;"></i>
        </a>

        <a href="dorinte.php" title="Lista de dorințe">
            <i class="far fa-heart iconita-nav"></i>
            <?php if ($nr_produse_wishlist > 0) { ?>
                <span class="contor-nav"><?php echo $nr_produse_wishlist; ?></span>
            <?php } ?>
        </a>

        <a href="cos.php" title="Coș de cumpărături">
            <i class="fas fa-shopping-cart iconita-nav"></i>
            <?php if ($nr_produse_cos > 0) { ?>
                <span class="contor-nav"><?php echo $nr_produse_cos; ?></span>
            <?php } ?>
        </a>
        <a href="profil.php" title="Profilul meu">
            <i class="fas fa-user iconita-nav"></i></a>
    </div>
</div>

<div class="sub-navbar">
    <div class="zona-meniu-categorii">
        <button class="btn-declansator-categorii" onclick="comutaDropdownCategorii()">
            <i class="fas fa-bars"></i> Categorii <i class="fas fa-chevron-down"></i>
        </button>
        <div class="continut-dropdown-categorii" id="dropdownCategoriiElement">
            <?php foreach ($categorii_disponibile as $categorie) {
                $nume_afisare = $categorie;
                if ($categorie == "Imbracaminte") $nume_afisare = "Îmbrăcăminte";
                if ($categorie == "Incaltaminte") $nume_afisare = "Încălțăminte";
                if ($categorie == "Echipament") $nume_afisare = "Echipamente";
                if ($categorie == "Accesorii") $nume_afisare = "Accesorii";
                ?>
                <a href="categorie.php?nume=<?php echo urlencode($categorie); ?>">
                    <?php if($categorie == "Imbracaminte") echo '<i class="fas fa-tshirt"></i>'; ?>
                    <?php if($categorie == "Incaltaminte") echo '<i class="fas fa-shoe-prints"></i>'; ?>
                    <?php if($categorie == "Echipament") echo '<i class="fas fa-dumbbell"></i>'; ?>
                    <?php if($categorie == "Accesorii") echo '<i class="fas fa-tags"></i>'; ?>
                    <?php echo $nume_afisare; ?>
                </a>
            <?php } ?>
        </div>
    </div>

    <a href="index.php">Toate Sporturile</a>
    <?php foreach ($sporturi_disponibile as $sport) { ?>
        <a href="sport.php?nume=<?php echo urlencode($sport); ?>"><?php echo htmlspecialchars($sport); ?></a>
    <?php } ?>
    <a href="servicii.php" style="margin-left: auto;">Servicii Magazin</a>
</div>

<div class="container">

    <div class="banner-hero-pro">
        <div class="continut-hero">
            <span class="badge-hero"><i class="fas fa-fire"></i> Mega Oferte de Sezon</span>
            <h1>Reducerile Campionilor sunt Aici!</h1>
            <p>Echipamente sportive de top la prețuri imbatabile. Profită de reducerile active și echipează-te pentru performanță!</p>
            <a href="index.php?doar_reduceri=1" class="btn-hero">Vezi doar Reducerile</a>
        </div>
    </div>

    <?php if (!empty($cautare)) { ?>
        <h2 style="margin-bottom: 30px;">Rezultatele căutării pentru: "<?php echo htmlspecialchars($cautare); ?>" (<a href="index.php" style="font-size: 14px; color: #007cbd; text-decoration: none;">Anulează filtrarea</a>)</h2>
    <?php } ?>

    <?php if ($doar_reduceri) { ?>
        <h2 style="margin-bottom: 30px; display: flex; align-items: center; gap: 10px;">
            <span style="color: #dc3545;"><i class="fas fa-percentage"></i> Se afișează exclusiv produsele la reducere</span>
            <a href="index.php" style="font-size: 14px; color: #007cbd; text-decoration: none; font-weight: 600;">(Afișează catalogul complet)</a>
        </h2>
    <?php } ?>

    <div class="titlu-sectiune">Reduceri curente</div>

    <div class="carusel-container-wrapper">
        <?php if (mysqli_num_rows($interogare_reduceri) > 0) { ?>
            <button class="btn-nav-carusel stanga" onclick="navigheazaCarusel(-1)"><i class="fas fa-chevron-left"></i></button>

            <div class="carusel-produse-orizontal" id="caruselElementeReduceri">
                <?php while($produs = mysqli_fetch_assoc($interogare_reduceri)) { ?>
                    <div class="card-produs-carusel-fix">
                        <div>
                            <div class="zona-foto-reala">
                                <?php
                                if ($produs['pret_vechi'] > 0 && $produs['pret_vechi'] > $produs['pret']) {
                                    $procent = round((1 - ($produs['pret'] / $produs['pret_vechi'])) * 100);
                                    echo '<div class="badge-reducere-colt">-' . $procent . '%</div>';
                                }
                                ?>

                                <?php
                                $este_la_favorite = false;
                                if (isset($_SESSION['wishlist']) && in_array($produs['id'], $_SESSION['wishlist'])) {
                                    $este_la_favorite = true;
                                }
                                ?>

                                <a href="adauga_favorit.php?id=<?php echo $produs['id']; ?>"
                                   class="btn-favorit-colt <?php echo $este_la_favorite ? 'favorit-activ' : 'favorit-inactiv'; ?>"
                                   title="<?php echo $este_la_favorite ? 'Elimină din favorite' : 'Adaugă la favorite'; ?>">
                                    <i class="<?php echo $este_la_favorite ? 'fas fa-heart' : 'far fa-heart'; ?>"></i>
                                </a>

                                <?php
                                $cale_poza = "imagini/" . $produs['imagine'];
                                if (!empty($produs['imagine']) && $produs['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                                    ?>
                                    <img src="<?php echo $cale_poza; ?>" alt="<?php echo htmlspecialchars($produs['nume']); ?>">
                                <?php } else { ?>
                                    <span style="font-size: 11px; font-weight: bold; color: #6c757d; text-transform: uppercase;">FOTO .JPG</span>
                                <?php } ?>
                            </div>
                            <div class="categorie-produs"><?php echo htmlspecialchars($produs['categorie']); ?> | <?php echo htmlspecialchars($produs['sport']); ?></div>
                            <div class="nume-produs"><?php echo htmlspecialchars($produs['nume']); ?></div>
                        </div>
                        <div>
                            <div class="zona-pret">
                                <span class="pret-curent"><?php echo number_format($produs['pret'], 2); ?> RON</span>
                                <span class="pret-vechi"><?php echo number_format($produs['pret_vechi'], 2); ?> RON</span>
                            </div>
                            <div class="butoane-card">
                                <a href="detalii_produs.php?id=<?php echo $produs['id']; ?>" class="btn-vezi-modern">Detalii</a>
                                <a href="adauga_cos.php?id=<?php echo $produs['id']; ?>" class="btn-adauga-rapid">Adaugă în coș</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <button class="btn-nav-carusel dreapta" onclick="navigheazaCarusel(1)"><i class="fas fa-chevron-right"></i></button>
        <?php } else { ?>
            <p style="padding-left: 15px; color: #6c757d;">Nu există produse la reducere în acest moment.</p>
        <?php } ?>
    </div>

    <?php if (!$doar_reduceri) { ?>
        <div class="titlu-sectiune">Cele mai vândute articole</div>
        <div class="grila-produse">
            <?php if (mysqli_num_rows($interogare_top_vanzari) > 0) { ?>
                <?php while($produs = mysqli_fetch_assoc($interogare_top_vanzari)) { ?>
                    <div class="card-produs">
                        <div>
                            <div class="zona-foto-reala">
                                <?php
                                if ($produs['pret_vechi'] != NULL && $produs['pret_vechi'] > 0 && $produs['pret_vechi'] > $produs['pret']) {
                                    $procent = round((1 - ($produs['pret'] / $produs['pret_vechi'])) * 100);
                                    echo '<div class="badge-reducere-colt">-' . $procent . '%</div>';
                                }
                                ?>

                                <?php
                                $este_la_favorite = false;
                                if (isset($_SESSION['wishlist']) && in_array($produs['id'], $_SESSION['wishlist'])) {
                                    $este_la_favorite = true;
                                }
                                ?>

                                <a href="adauga_favorit.php?id=<?php echo $produs['id']; ?>"
                                   class="btn-favorit-colt <?php echo $este_la_favorite ? 'favorit-activ' : 'favorit-inactiv'; ?>"
                                   title="<?php echo $este_la_favorite ? 'Elimină din favorite' : 'Adaugă la favorite'; ?>">
                                    <i class="<?php echo $este_la_favorite ? 'fas fa-heart' : 'far fa-heart'; ?>"></i>
                                </a>

                                <?php
                                $cale_poza = "imagini/" . $produs['imagine'];
                                if (!empty($produs['imagine']) && $produs['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                                    ?>
                                    <img src="<?php echo $cale_poza; ?>" alt="<?php echo htmlspecialchars($produs['nume']); ?>">
                                <?php } else { ?>
                                    <span style="font-size: 11px; font-weight: bold; color: #6c757d; text-transform: uppercase;">FOTO .JPG</span>
                                <?php } ?>
                            </div>
                            <div class="categorie-produs"><?php echo htmlspecialchars($produs['categorie']); ?> | <?php echo htmlspecialchars($produs['sport']); ?></div>
                            <div class="nume-produs"><?php echo htmlspecialchars($produs['nume']); ?></div>
                        </div>
                        <div>
                            <div class="zona-pret">
                                <span class="pret-curent"><?php echo number_format($produs['pret'], 2); ?> RON</span>
                                <?php if ($produs['pret_vechi'] != NULL) { ?>
                                    <span class="pret-vechi"><?php echo number_format($produs['pret_vechi'], 2); ?> RON</span>
                                <?php } ?>
                            </div>
                            <div class="butoane-card">
                                <a href="detalii_produs.php?id=<?php echo $produs['id']; ?>" class="btn-vezi-modern">Detalii</a>
                                <a href="adauga_cos.php?id=<?php echo $produs['id']; ?>" class="btn-adauga-rapid">Adaugă în coș</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p style="padding-left: 15px; color: #6c757d;">Momentan nu există date statistice pentru vânzări.</p>
            <?php } ?>
        </div>

        <div id="toate-produsele" class="titlu-sectiune">Toate produsele active</div>
        <div class="grila-produse">
            <?php if (mysqli_num_rows($interogare_toate) > 0) { ?>
                <?php while($produs = mysqli_fetch_assoc($interogare_toate)) { ?>
                    <div class="card-produs">
                        <div>
                            <div class="zona-foto-reala">
                                <?php
                                if ($produs['pret_vechi'] != NULL && $produs['pret_vechi'] > 0 && $produs['pret_vechi'] > $produs['pret']) {
                                    $procent = round((1 - ($produs['pret'] / $produs['pret_vechi'])) * 100);
                                    echo '<div class="badge-reducere-colt">-' . $procent . '%</div>';
                                }
                                ?>

                                <?php
                                $este_la_favorite = false;
                                if (isset($_SESSION['wishlist']) && in_array($produs['id'], $_SESSION['wishlist'])) {
                                    $este_la_favorite = true;
                                }
                                ?>

                                <a href="adauga_favorit.php?id=<?php echo $produs['id']; ?>"
                                   class="btn-favorit-colt <?php echo $este_la_favorite ? 'favorit-activ' : 'favorit-inactiv'; ?>"
                                   title="<?php echo $este_la_favorite ? 'Elimină din favorite' : 'Adaugă la favorite'; ?>">
                                    <i class="<?php echo $este_la_favorite ? 'fas fa-heart' : 'far fa-heart'; ?>"></i>
                                </a>

                                <?php
                                $cale_poza = "imagini/" . $produs['imagine'];
                                if (!empty($produs['imagine']) && $produs['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                                    ?>
                                    <img src="<?php echo $cale_poza; ?>" alt="<?php echo htmlspecialchars($produs['nume']); ?>">
                                <?php } else { ?>
                                    <span style="font-size: 11px; font-weight: bold; color: #6c757d; text-transform: uppercase;">FOTO .JPG</span>
                                <?php } ?>
                            </div>
                            <div class="categorie-produs"><?php echo htmlspecialchars($produs['categorie']); ?> | <?php echo htmlspecialchars($produs['sport']); ?></div>
                            <div class="nume-produs"><?php echo htmlspecialchars($produs['nume']); ?></div>
                        </div>
                        <div>
                            <div class="zona-pret">
                                <span class="pret-curent"><?php echo number_format($produs['pret'], 2); ?> RON</span>
                                <?php if ($produs['pret_vechi'] != NULL) { ?>
                                    <span class="pret-vechi"><?php echo number_format($produs['pret_vechi'], 2); ?> RON</span>
                                <?php } ?>
                            </div>
                            <div class="butoane-card">
                                <a href="detalii_produs.php?id=<?php echo $produs['id']; ?>" class="btn-vezi-modern">Detalii</a>
                                <a href="adauga_cos.php?id=<?php echo $produs['id']; ?>" class="btn-adauga-rapid">Adaugă în coș</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p style="padding-left: 15px; color: #6c757d;">Niciun dynamic product disponibil în catalog.</p>
            <?php } ?>
        </div>
    <?php } ?>

</div>

<script>
    function comutaDropdownCategorii() {
        const dropdown = document.getElementById('dropdownCategoriiElement');
        if (dropdown) {
            dropdown.classList.toggle('afisat');
        }
    }

    window.onclick = function(event) {
        if (!event.target.matches('.btn-declansator-categorii') && !event.target.matches('.btn-declansator-categorii *')) {
            const dropdowns = document.getElementsByClassName("continut-dropdown-categorii");
            for (let i = 0; i < dropdowns.length; i++) {
                let openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('afisat')) {
                    openDropdown.classList.remove('afisat');
                }
            }
        }
    }

    function navigheazaCarusel(directie) {
        const carusel = document.getElementById('caruselElementeReduceri');
        if (!carusel) return;

        const pasScroll = 293;
        const curentScroll = carusel.scrollLeft;
        const maximScroll = carusel.scrollWidth - carusel.clientWidth;

        if (directie === 1 && curentScroll >= maximScroll - 5) {
            carusel.scrollTo({ left: 0, behavior: 'smooth' });
        } else if (directie === -1 && curentScroll <= 5) {
            carusel.scrollTo({ left: maximScroll, behavior: 'smooth' });
        } else {
            carusel.scrollBy({ left: directie * pasScroll, behavior: 'smooth' });
        }
    }
</script>

</body>
</html>