<?php
include 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id_produs = mysqli_real_escape_string($conexiune, $_GET['id']);

$rezultat_produs = mysqli_query($conexiune, "SELECT * FROM produse WHERE id = '$id_produs'");
if (mysqli_num_rows($rezultat_produs) == 0) {
    die("Produsul solicitat nu mai exista in catalogul magazinului.");
}
$produs = mysqli_fetch_assoc($rezultat_produs);

$mesaj_succes = "";
$mesaj_eroare = "";

if (isset($_POST['adauga_recenzie'])) {
    if (!isset($_SESSION['user_name'])) {
        $mesaj_eroare = "Trebuie sa fiti conectat pentru a lasa o recenzie.";
    } else {
        $user_name = mysqli_real_escape_string($conexiune, $_SESSION['user_name']);
        $nota = mysqli_real_escape_string($conexiune, $_POST['nota']);
        $comentariu = mysqli_real_escape_string($conexiune, $_POST['comentariu']);

        $sql_review = "INSERT INTO recenzii (produs_id, user_name, nota, comentariu) 
                       VALUES ('$id_produs', '$user_name', '$nota', '$comentariu')";

        if (mysqli_query($conexiune, $sql_review)) {
            $mesaj_succes = "Recenzia dumneavoastra a fost adaugata cu succes!";
        } else {
            $mesaj_eroare = "A aparut o eroare la salvarea recenziei.";
        }
    }
}

$recenzii_existente = mysqli_query($conexiune, "SELECT * FROM recenzii WHERE produs_id = '$id_produs' ORDER BY data_recenzie DESC");
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($produs['nume']); ?> - Casa Sportului</title>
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


        .panou-produs {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            padding: 40px;
            margin-bottom: 40px;
        }

        .zona-imagine {
            width: 100%;
            height: 380px;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .zona-imagine img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .zona-imagine .fara-foto {
            font-size: 16px;
            font-weight: bold;
            color: #6c757d;
            text-transform: uppercase;
        }

        .detalii-comerciale h1 {
            font-size: 24px;
            color: #0f1c2d;
            margin-top: 0;
            margin-bottom: 10px;
        }

        .tag-info {
            display: inline-block;
            background-color: #e9ecef;
            color: #495057;
            font-size: 11px;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 3px;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .pret-mare {
            font-size: 28px;
            color: #007cbd;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .pret-vechi-mare {
            font-size: 16px;
            color: #dc3545;
            text-decoration: line-through;
            margin-bottom: 25px;
            display: block;
        }

        .descriere-text {
            font-size: 15px;
            line-height: 1.6;
            color: #495057;
            margin-bottom: 30px;
        }

        .stoc-info {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .stoc-disponibil { color: #28a745; }
        .stoc-epuizat { color: #dc3545; }

        .formular-cumparare {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .cantitate-select {
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            width: 70px;
            text-align: center;
            outline: none;
        }

        .btn-adauga-cos {
            background-color: #007cbd;
            color: #ffffff;
            border: none;
            padding: 13px 30px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-adauga-cos:hover {
            background-color: #005a8b;
        }

        .sectiune-recenzii {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 40px;
        }

        .titlu-recenzii {
            font-size: 18px;
            color: #0f1c2d;
            text-transform: uppercase;
            margin-top: 0;
            margin-bottom: 30px;
            border-left: 4px solid #007cbd;
            padding-left: 10px;
            font-weight: bold;
        }

        .grila-recenzii-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: start;
        }

        .lista-comentarii {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 15px;
        }

        .box-comentariu {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .box-comentariu:last-child {
            border-bottom: none;
        }

        .antet-comentariu {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            font-weight: bold;
            color: #495057;
            margin-bottom: 8px;
        }

        .stele-afisaj {
            color: #ffc107;
        }

        .text-comentariu {
            font-size: 14px;
            color: #212529;
            line-height: 1.5;
            margin: 0;
        }

        .camp-recenzie {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            outline: none;
            margin-bottom: 15px;
        }

        .select-nota {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            margin-bottom: 15px;
            outline: none;
        }

        .btn-trimite-review {
            background-color: #212529;
            color: #ffffff;
            border: none;
            padding: 12px 25px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
        }

        .btn-trimite-review:hover {
            background-color: #007cbd;
        }

        .alerta {
            padding: 12px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .alerta-succes { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alerta-eroare { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Casa Sportului</a>
    <div class="optiuni-utilizator">
        <a href="index.php">← Catalog produse</a>
    </div>
</div>

<div class="sub-navbar">
    <span style="color: #ffffff; font-size: 13px; font-weight: bold; text-transform: uppercase;">Vizualizare Detaliata Produs</span>
</div>

<div class="container">

    <div class="panou-produs">

        <div class="zona-imagine">
            <?php
            $cale_poza = "imagini/" . $produs['imagine'];
            if (!empty($produs['imagine']) && $produs['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                ?>
                <img src="<?php echo $cale_poza; ?>" alt="<?php echo htmlspecialchars($produs['nume']); ?>">
            <?php } else { ?>
                <div class="fara-foto">Imagine .JPG indisponibila</div>
            <?php } ?>
        </div>

        <div class="detalii-comerciale">
            <h1><?php echo htmlspecialchars($produs['nume']); ?></h1>
            <div class="tag-info"><?php echo $produs['categorie']; ?> / Sport: <?php echo $produs['sport']; ?></div>

            <div class="pret-mare"><?php echo $produs['pret']; ?> RON</div>
            <?php if ($produs['pret_vechi'] != NULL) { ?>
                <span class="pret-vechi-mare">Pret vechi: <?php echo $produs['pret_vechi']; ?> RON</span>
            <?php } ?>

            <div class="descriere-text">
                <strong>Descriere produs:</strong><br>
                <?php echo nl2br(htmlspecialchars($produs['descriere'])); ?>
            </div>

            <div class="stoc-info">
                Disponibilitate:
                <?php if ($produs['stoc'] > 0) { ?>
                    <span class="stoc-disponibil">În Stoc (<?php echo $produs['stoc']; ?> bucăți)</span>
                <?php } else { ?>
                    <span class="stoc-epuizat">Stoc Epuizat</span>
                <?php } ?>
            </div>

            <?php if ($produs['stoc'] > 0) { ?>
                <form action="adauga_cos.php" method="POST" class="formular-cumparare">
                    <input type="hidden" name="id_produs" value="<?php echo $produs['id']; ?>">
                    <label style="font-size: 13px; font-weight: bold;">Cantitate:</label>
                    <input type="number" name="cantitate" value="1" min="1" max="<?php echo $produs['stoc']; ?>" class="cantitate-select">
                    <button type="submit" class="btn-adauga-cos">Adaugă în coș</button>
                </form>
            <?php } ?>
        </div>
    </div>

    <div class="sectiune-recenzii">
        <div class="titlu-recenzii">Recenzii și opinii clienți</div>

        <?php if (!empty($mesaj_succes)) { ?>
            <div class="alerta alerta-succes"><?php echo $mesaj_succes; ?></div>
        <?php } ?>
        <?php if (!empty($mesaj_eroare)) { ?>
            <div class="alerta alerta-eroare"><?php echo $mesaj_eroare; ?></div>
        <?php } ?>

        <div class="grila-recenzii-layout">

            <div class="lista-comentarii">
                <?php if (mysqli_num_rows($recenzii_existente) > 0) { ?>
                    <?php while($review = mysqli_fetch_assoc($recenzii_existente)) { ?>
                        <div class="box-comentariu">
                            <div class="antet-comentariu">
                                <span><?php echo htmlspecialchars($review['user_name']); ?></span>
                                <span class="stele-afisaj">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $review['nota']) {
                                                echo '<i class="fas fa-star"></i>';
                                            } else {
                                                echo '<i class="far fa-star"></i>';
                                            }
                                        }
                                        ?>
                                    </span>
                            </div>
                            <p class="text-comentariu"><?php echo nl2br(htmlspecialchars($review['comentariu'])); ?></p>
                        </div>
                    <?php } ?>
                <?php } else { ?>
                    <p style="color: #6c757d; font-style: italic;">Nu exista recenzii pentru acest produs. Fii primul care lasa o opinie!</p>
                <?php } ?>
            </div>

            <div>
                <?php if (isset($_SESSION['user_name'])) { ?>
                    <h4 style="margin-top: 0; margin-bottom: 20px; color: #0f1c2d; text-transform: uppercase; font-size: 14px;">Adaugă recenzia ta</h4>

                    <form action="detalii_produs.php?id=<?php echo $id_produs; ?>" method="POST">
                        <label style="font-size: 12px; font-weight: bold; display: block; margin-bottom: 5px;">Acordă o notă:</label>
                        <select name="nota" class="select-nota" required>
                            <option value="5">5 Stele (Excelent)</option>
                            <option value="4">4 Stele (Foarte bun)</option>
                            <option value="3">3 Stele (Acceptabil)</option>
                            <option value="2">2 Stele (Slab)</option>
                            <option value="1">1 Stea (Foarte slab)</option>
                        </select>

                        <label style="font-size: 12px; font-weight: bold; display: block; margin-bottom: 5px;">Comentariul tău:</label>
                        <textarea name="comentariu" rows="4" class="camp-recenzie" required placeholder="Scrie parerea ta despre utilizarea acestui produs sportiv..."></textarea>

                        <input type="hidden" name="adauga_recenzie" value="1">
                        <button type="submit" class="btn-trimite-review">Trimite Recenzia</button>
                    </form>
                <?php } else { ?>
                    <div style="background-color: #f8f9fa; border: 1px dashed #ced4da; padding: 20px; text-align: center; border-radius: 4px; font-size: 14px;">
                        Pentru a lăsa o recenzie trebuie să fiți conectat în cont. <br>
                        <a href="login.php" style="color: #007cbd; font-weight: bold; text-decoration: none;">Conectați-vă aici →</a>
                    </div>
                <?php } ?>
            </div>

        </div>
    </div>

</div>

</body>
</html>