<?php
include 'config.php';

$mesaj_fidelitate = "";
$tip_mesaj = "";

if (isset($_POST['actiune_cos'])) {
    $id_p = intval($_POST['id_produs']);

    if ($_POST['actiune_cos'] === 'actualizeaza') {
        $cant_noua = intval($_POST['cantitate_noua']);
        if ($cant_noua > 0) {
            $_SESSION['cos'][$id_p] = $cant_noua;
        } else {
            unset($_SESSION['cos'][$id_p]);
        }
    }

    if ($_POST['actiune_cos'] === 'elimina') {
        unset($_SESSION['cos'][$id_p]);
    }

    header("Location: cos.php");
    exit;
}

$reducere_puncte = 0;
if (isset($_POST['aplica_puncte']) && isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];

    $interogare_u = mysqli_query($conexiune, "SELECT puncte_fidelitate FROM utilizatori WHERE id = '$uid'");
    $date_u = mysqli_fetch_assoc($interogare_u);
    $puncte_disponibile = intval($date_u['puncte_fidelitate']);

    if ($puncte_disponibile > 0) {
        $reducere_puncte = $puncte_disponibile / 10;
        $_SESSION['puncte_folosite'] = $puncte_disponibile;
        $mesaj_fidelitate = "Punctele au fost aplicate! Ai primit o reducere de " . number_format($reducere_puncte, 2) . " RON.";
        $tip_mesaj = "succes";
    } else {
        $mesaj_fidelitate = "Contul tău are 0 puncte de fidelitate în acest moment.";
        $tip_mesaj = "eroare";
    }
}

if (isset($_POST['anuleaza_puncte'])) {
    unset($_SESSION['puncte_folosite']);
    header("Location: cos.php");
    exit;
}

$produse_afisaj = array();
$subtotal = 0;

if (isset($_SESSION['cos']) && !empty($_SESSION['cos'])) {
    $sir_iduri = implode(',', array_keys($_SESSION['cos']));
    $rezultat_db = mysqli_query($conexiune, "SELECT * FROM produse WHERE id IN ($sir_iduri)");

    if ($rezultat_db) {
        while ($produs = mysqli_fetch_assoc($rezultat_db)) {
            $id_curent = $produs['id'];
            $cantitate_cos = $_SESSION['cos'][$id_curent];
            $cost_total_produs = $produs['pret'] * $cantitate_cos;

            $subtotal += $cost_total_produs;

            $produs['cantitate_cos'] = $cantitate_cos;
            $produs['total_linie'] = $cost_total_produs;
            $produse_afisaj[] = $produs;
        }
    }
}

if (isset($_SESSION['puncte_folosite'])) {
    $reducere_puncte = intval($_SESSION['puncte_folosite']) / 10;
}

$total_final = $subtotal - $reducere_puncte;
if ($total_final < 0) {
    $total_final = 0;
}

$puncte_viitoare = floor($total_final);

$nr_produse_cos = isset($_SESSION['cos']) ? array_sum($_SESSION['cos']) : 0;
$nr_produse_wishlist = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coșul meu - Casa Sportului</title>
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
            font-size: 24px;
            font-weight: 900;
            color: #007cbd;
            text-transform: uppercase;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .optiuni-utilizator {
            display: flex;
            align-items: center;
        }

        .text-salut {
            font-size: 14px;
            font-weight: bold;
            color: #495057;
            margin-right: 15px;
        }

        .optiuni-utilizator a {
            color: #212529;
            text-decoration: none;
            font-weight: bold;
            font-size: 13px;
            text-transform: uppercase;
            margin-left: 22px;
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
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: start;
        }

        .zona-cos {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 30px;
        }

        .zona-sumar {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 30px;
            position: sticky;
            top: 20px;
        }

        h1 {
            font-size: 20px;
            color: #0f1c2d;
            text-transform: uppercase;
            margin-top: 0;
            margin-bottom: 25px;
            font-weight: 700;
            border-left: 4px solid #007cbd;
            padding-left: 10px;
        }

        h2 {
            font-size: 20px;
            color: #0f1c2d;
            text-transform: uppercase;
            margin-top: 0;
            margin-bottom: 25px;
            font-weight: 700;
            border-left: 4px solid #007cbd;
            padding-left: 10px;
        }

        .alerta {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
        }

        .alerta-succes {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alerta-eroare {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            margin-bottom: 20px;
        }

        th {
            background-color: #ffffff;
            color: #0f1c2d;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            text-transform: uppercase;
            font-size: 12px;
            padding: 15px 10px;
        }

        td {
            padding: 15px 10px;
            font-size: 14px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .form-cantitate {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .input-cantitate {
            width: 50px;
            padding: 6px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            outline: none;
            text-align: center;
        }

        .btn-actiune-mica {
            background-color: #212529;
            color: #ffffff;
            border: none;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-actiune-mica:hover {
            background-color: #007cbd;
        }

        .btn-sterge {
            background-color: #dc3545;
        }

        .btn-sterge:hover {
            background-color: #bd2130;
        }

        .linie-sumar {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f1f3f5;
        }

        .linie-sumar strong {
            font-size: 18px;
            color: #007cbd;
        }

        .fidelitate-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 20px;
            border-radius: 4px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.5;
        }

        .btn-fidelitate {
            width: 100%;
            background-color: transparent;
            color: #212529;
            border: 1px solid #212529;
            padding: 10px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.2s;
        }

        .btn-fidelitate:hover {
            background-color: #212529;
            color: #ffffff;
        }

        .btn-checkout {
            width: 100%;
            background-color: #007cbd;
            color: #ffffff;
            border: none;
            padding: 14px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            display: block;
            transition: background-color 0.2s;
        }

        .btn-checkout:hover {
            background-color: #005a8b;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Casa Sportului</a>

    <div class="optiuni-utilizator">
        <?php if (isset($_SESSION['user_name'])) { ?>
            <span class="text-salut">Salut, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</span>
            <?php if ($_SESSION['user_rol'] === 'admin') { ?>
                <a href="admin.php" title="Panou Administrare"><i class="fas fa-user-shield iconita-nav" style="color: #007cbd;"></i></a>
            <?php } ?>
            <a href="logout.php" title="Deconectare cont" style="color: #dc3545;"><i class="fas fa-sign-out-alt iconita-nav"></i></a>
        <?php } else { ?>
            <a href="login.php" title="Conectează-te în cont">Autentificare</a>
        <?php } ?>

        <a href="contact.php" title="Localizare Magazin"><i class="fas fa-map-marker-alt iconita-nav" style="color: #495057;"></i></a>
        <a href="dorinte.php" title="Lista de dorințe">
            <i class="far fa-heart iconita-nav"></i>
            <?php if ($nr_produse_wishlist > 0) { ?><span class="contor-nav"><?php echo $nr_produse_wishlist; ?></span><?php } ?>
        </a>
        <a href="cos.php" title="Coș de cumpărături" style="color: #007cbd;">
            <i class="fas fa-shopping-cart iconita-nav"></i>
            <?php if ($nr_produse_cos > 0) { ?><span class="contor-nav"><?php echo $nr_produse_cos; ?></span><?php } ?>
        </a>
    </div>
</div>

<div class="sub-navbar">
    <a href="index.php">← Înapoi la catalogul de produse</a>
</div>

<div class="container">

    <div class="zona-cos">
        <h1>Coșul tău de cumpărături</h1>

        <?php if (!empty($mesaj_fidelitate)) { ?>
            <div class="alerta alerta-<?php echo $tip_mesaj; ?>"><?php echo $mesaj_fidelitate; ?></div>
        <?php } ?>

        <?php if (!empty($produse_afisaj)) { ?>
            <table>
                <thead>
                <tr>
                    <th>Imagine</th>
                    <th>Produs</th>
                    <th>Preț</th>
                    <th>Cantitate</th>
                    <th>Total</th>
                    <th>Elimină</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($produse_afisaj as $articol) { ?>
                    <tr>
                        <td>
                            <?php
                            $cale_poza = "imagini/" . $articol['imagine'];
                            if (!empty($articol['imagine']) && $articol['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                                ?>
                                <img src="<?php echo $cale_poza; ?>" alt="Foto" style="width: 40px; height: 40px; object-fit: cover; border-radius: 3px; border: 1px solid #dee2e6;">
                            <?php } else { ?>
                                <div style="width: 40px; height: 40px; background-color: #f1f3f5; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: bold; color: #6c757d; border-radius: 3px;">.JPG</div>
                            <?php } ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($articol['nume']); ?></strong></td>
                        <td><?php echo number_format($articol['pret'], 2); ?> RON</td>
                        <td>
                            <form action="cos.php" method="POST" class="form-cantitate">
                                <input type="hidden" name="id_produs" value="<?php echo $articol['id']; ?>">
                                <input type="number" name="cantitate_noua" value="<?php echo $articol['cantitate_cos']; ?>" min="1" max="<?php echo $articol['stoc']; ?>" class="input-cantitate">
                                <input type="hidden" name="actiune_cos" value="actualizeaza">
                                <button type="submit" class="btn-actiune-mica">Modifică</button>
                            </form>
                        </td>
                        <td><strong><?php echo number_format($articol['total_linie'], 2); ?> RON</strong></td>
                        <td>
                            <form action="cos.php" method="POST">
                                <input type="hidden" name="id_produs" value="<?php echo $articol['id']; ?>">
                                <input type="hidden" name="actiune_cos" value="elimina">
                                <button type="submit" class="btn-actiune-mica btn-sterge" onclick="return confirm('Eliminați produsul din coș?');">×</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <p style="color: #6c757d; margin: 0; padding: 20px 0;">Coșul tău este gol în acest moment. Adaugă articole sportive din catalog pentru a le putea comanda.</p>
        <?php } ?>
    </div>

    <div class="zona-sumar">
        <h2>Sumar Comandă</h2>

        <div class="linie-sumar">
            <span>Valoare produse:</span>
            <span><?php echo number_format($subtotal, 2); ?> RON</span>
        </div>

        <?php if ($reducere_puncte > 0) { ?>
            <div class="linie-sumar" style="color: #dc3545;">
                <span>Reducere fidelitate:</span>
                <span>- <?php echo number_format($reducere_puncte, 2); ?> RON</span>
            </div>
        <?php } ?>

        <div class="linie-sumar" style="margin-top: 15px; margin-bottom: 25px;">
            <span><strong>Total de plată:</strong></span>
            <span><strong><?php echo number_format($total_final, 2); ?> RON</strong></span>
        </div>

        <div class="fidelitate-box">
            <strong><i class="fas fa-star" style="color: #ffc107;"></i> Clubul Casa Sportului</strong><br><br>

            <?php if (isset($_SESSION['user_id'])) { ?>
                Această comandă îți va aduce un plus de <strong><?php echo $puncte_viitoare; ?> puncte</strong> de fidelitate pe card.<br>

                <?php if (!isset($_SESSION['puncte_folosite'])) { ?>
                    <form action="cos.php" method="POST">
                        <button type="submit" name="aplica_puncte" class="btn-fidelitate">Aplica punctele strânse</button>
                    </form>
                <?php } else { ?>
                    <form action="cos.php" method="POST">
                        <button type="submit" name="anuleaza_puncte" class="btn-fidelitate" style="color: #dc3545; border-color: #dc3545;">Anulează reducerea</button>
                    </form>
                <?php } ?>
            <?php } else { ?>
                Conectează-te în contul tău pentru a acumula cele <strong><?php echo $puncte_viitoare; ?> puncte</strong> de fidelitate și pentru a le transforma în reduceri de preț.<br>
                <a href="login.php" style="color: #007cbd; font-weight: bold; text-decoration: none; display: inline-block; margin-top: 10px;">Autentificare cont →</a>
            <?php } ?>
        </div>

        <?php if (!empty($produse_afisaj)) { ?>
            <a href="checkout.php" class="btn-checkout">Finalizează Comanda</a>
        <?php } ?>
    </div>

</div>

</body>
</html>