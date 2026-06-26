<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$interogare_user = mysqli_query($conexiune, "SELECT nume, email, puncte_fidelitate FROM utilizatori WHERE id = '$user_id'");
$date_user = mysqli_fetch_assoc($interogare_user);

$sql_comenzi = "SELECT * FROM comenzi WHERE user_id = '$user_id' ORDER BY id DESC";
$rezultat_comenzi = mysqli_query($conexiune, $sql_comenzi);

$nr_produse_cos = isset($_SESSION['cos']) ? array_sum($_SESSION['cos']) : 0;
$nr_produse_wishlist = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profilul Meu - Casa Sportului</title>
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

        /* REPARAT: Configurat conform register.php pentru branding unitar */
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

        .insigna-numar {
            position: absolute;
            top: -10px;
            right: -12px;
            background-color: #007cbd;
            color: white;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 50%;
            font-weight: bold;
        }

        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
            display: flex;
            gap: 30px;
        }

        .card-profil {
            flex: 1;
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 30px;
            height: fit-content;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }

        .avatar-utilizator {
            font-size: 60px;
            color: #007cbd;
            margin-bottom: 15px;
        }

        .card-profil h2 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #0f1c2d;
        }

        .card-profil .email {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .zona-puncte {
            background: #f8f9fa;
            border: 1px dashed #007cbd;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }

        .zona-puncte span {
            display: block;
            font-size: 28px;
            font-weight: bold;
            color: #28a745;
            margin-top: 5px;
        }

        .sectiune-comenzi {
            flex: 2;
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }

        .sectiune-comenzi h3 {
            margin: 0 0 20px 0;
            font-size: 18px;
            text-transform: uppercase;
            color: #0f1c2d;
            border-bottom: 2px solid #f8f9fa;
            padding-bottom: 10px;
        }

        .tabel-comenzi {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .tabel-comenzi th {
            background-color: #f8f9fa;
            padding: 12px;
            font-size: 12px;
            text-transform: uppercase;
            color: #495057;
            border-bottom: 1px solid #dee2e6;
        }

        .tabel-comenzi td {
            padding: 15px 12px;
            font-size: 14px;
            border-bottom: 1px solid #dee2e6;
        }

        .tabel-comenzi tr:hover {
            background-color: #f8f9fa;
        }

        /* Păstrat exact neschimbat, conform cerinței tale */
        .status-platit {
            background-color: #d4edda;
            color: #155724;
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .mesaj-lipsa {
            text-align: center;
            color: #6c757d;
            font-style: italic;
            padding: 40px 0;
        }

        .btn-deconectare {
            display: inline-block;
            margin-top: 25px;
            color: #dc3545;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .btn-deconectare:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Casa Sportului</a>
    <div class="optiuni-utilizator">
        <a href="index.php"><i class="fas fa-home iconita-nav"></i></a>
        <a href="dorinte.php"><i class="far fa-heart iconita-nav"></i><?php if($nr_produse_wishlist > 0) echo "<span class='insigna-numar'>$nr_produse_wishlist</span>"; ?></a>
        <a href="cos.php"><i class="fas fa-shopping-cart iconita-nav"></i><?php if($nr_produse_cos > 0) echo "<span class='insigna-numar'>$nr_produse_cos</span>"; ?></a>
    </div>
</div>

<div class="container">

    <div class="card-profil">
        <i class="fas fa-user-circle avatar-utilizator"></i>
        <h2><?php echo htmlspecialchars($date_user['nume'] ?? 'Utilizator'); ?></h2>
        <div class="email"><?php echo htmlspecialchars($date_user['email'] ?? ''); ?></div>

        <div class="zona-puncte">
            Card Fidelitate Activ
            <span><?php echo $date_user['puncte_fidelitate'] ?? 0; ?> Pct</span>
        </div>

        <a href="logout.php" class="btn-deconectare"><i class="fas fa-sign-out-alt"></i> Deconectare</a>
    </div>

    <div class="sectiune-comenzi">
        <h3>Istoric Comenzi</h3>

        <?php if ($rezultat_comenzi && mysqli_num_rows($rezultat_comenzi) > 0) { ?>
            <table class="tabel-comenzi">
                <thead>
                <tr>
                    <th>Comandă</th>
                    <th>Data Plasării</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($comanda = mysqli_fetch_assoc($rezultat_comenzi)) { ?>
                    <tr>
                        <td><strong>#<?php echo $comanda['id']; ?></strong></td>
                        <td><?php echo isset($comanda['data_comenzii']) ? date('d.m.Y H:i', strtotime($comanda['data_comenzii'])) : date('d.m.Y'); ?></td>
                        <td style="color: #007cbd; font-weight: bold;"><?php echo number_format($comanda['total'], 2); ?> RON</td>
                        <td><span class="status-platit"><?php echo htmlspecialchars($comanda['status'] ?? 'Procesată'); ?></span></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="mesaj-lipsa">
                <i class="fas fa-box-open" style="font-size: 30px; display:block; margin-bottom: 10px;"></i>
                Nu ai plasat nicio comandă până acum.
            </div>
        <?php } ?>
    </div>

</div>

</body>
</html>