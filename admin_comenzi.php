<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$mesaj_succes = "";
$mesaj_eroare = "";

if (isset($_POST['actualizeaza_status'])) {
    $comanda_id = intval($_POST['comanda_id']);
    $status_nou = mysqli_real_escape_string($conexiune, $_POST['status_nou']);

    if (mysqli_query($conexiune, "UPDATE comenzi SET status = '$status_nou' WHERE id = '$comanda_id'")) {
        $mesaj_succes = "Statusul comenzii #" . $comanda_id . " a fost modificat în '" . $status_nou . "'!";
    } else {
        $mesaj_eroare = "Nu s-a putut actualiza statusul comenzii.";
    }
}

$rezultat_comenzi = mysqli_query($conexiune, "SELECT * FROM comenzi ORDER BY id DESC");
$nr_produse_cos = isset($_SESSION['cos']) ? array_sum($_SESSION['cos']) : 0;
$nr_produse_wishlist = isset($_SESSION['wishlist']) ? count($_SESSION['wishlist']) : 0;
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestiune Comenzi - Casa Sportului</title>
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

        .navbar-admin {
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

        .navbar-admin .optiuni {
            display: flex;
            align-items: center;
        }

        .navbar-admin .optiuni a {
            color: #007cbd;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            margin-left: 25px;
        }

        .navbar-admin .optiuni a:hover {
            color: #005a8b;
        }

        .navbar-admin .optiuni .iconita-admin-nav {
            font-size: 20px;
        }

        .container-admin {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .zona-mesaje {
            margin-bottom: 25px;
        }

        .alerta {
            padding: 12px 15px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
        }

        .alerta-eroare {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alerta-succes {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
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

        .card-tabel {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 40px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th, td {
            padding: 15px 20px;
            font-size: 14px;
        }

        th {
            background-color: #ffffff;
            color: #0f1c2d;
            font-weight: bold;
            border-bottom: 2px solid #dee2e6;
            text-transform: uppercase;
            font-size: 12px;
        }

        td {
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .badge-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-procesata {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .status-livrata {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .status-anulata {
            background-color: #e2e3e5;
            color: #383d41;
            border: 1px solid #d6d8db;
        }

        .select-status {
            padding: 8px 12px;
            font-size: 13px;
            border-radius: 3px;
            border: 1px solid #ced4da;
            background-color: #fff;
            color: #495057;
            outline: none;
            transition: border-color 0.2s;
        }

        .select-status:focus {
            border-color: #007cbd;
        }

        .btn-ok-status {
            background-color: #007cbd;
            color: white;
            border: none;
            padding: 9px 15px;
            font-size: 12px;
            font-weight: bold;
            border-radius: 3px;
            cursor: pointer;
            margin-left: 5px;
            text-transform: uppercase;
            transition: background-color 0.2s;
        }

        .btn-ok-status:hover {
            background-color: #005a8b;
        }
    </style>
</head>
<body>

<div class="navbar-admin">
    <a href="index.php" class="logo">Casa Sportului</a>
    <div class="optiuni">
        <a href="admin.php" title="Înapoi la Panoul de Administrare">Acasă Admin</a>
        <a href="index.php" title="Previzualizare Magazin (Format Client)">
            <i class="fas fa-eye iconita-admin-nav"></i>
        </a>
        <a href="logout.php" title="Deconectare din panou" style="color: #dc3545;">
            <i class="fas fa-sign-out-alt iconita-admin-nav"></i>
        </a>
    </div>
</div>

<div class="container-admin">

    <div class="zona-mesaje">
        <?php if (!empty($mesaj_succes)) { ?>
            <div class="alerta alerta-succes"><?php echo $mesaj_succes; ?></div>
        <?php } ?>
        <?php if (!empty($mesaj_eroare)) { ?>
            <div class="alerta alerta-eroare"><?php echo $mesaj_eroare; ?></div>
        <?php } ?>
    </div>

    <h2>Gestiune Comenzi Clienți</h2>
    <div class="card-tabel">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Client / Contact</th>
                <th>Data Plasării</th>
                <th>Total</th>
                <th>Metodă Plată</th>
                <th>Status Curent</th>
                <th>Acțiune Administrator</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($rezultat_comenzi && mysqli_num_rows($rezultat_comenzi) > 0) { ?>
                <?php while ($comanda = mysqli_fetch_assoc($rezultat_comenzi)) {
                    $clasa_status = 'status-procesata';
                    if (strtolower($comanda['status']) == 'livrata') $clasa_status = 'status-livrata';
                    if (strtolower($comanda['status']) == 'anulata') $clasa_status = 'status-anulata';
                    ?>
                    <tr>
                        <td><strong>#<?php echo $comanda['id']; ?></strong></td>
                        <td>
                            <strong><?php echo htmlspecialchars($comanda['nume_client']); ?></strong>
                            <div style="font-size: 12px; color: #6c757d; margin-top: 3px;"><i class="far fa-envelope"></i> <?php echo htmlspecialchars($comanda['contact_client']); ?></div>
                        </td>
                        <td><?php echo date('d.m.Y H:i', strtotime($comanda['data_comenzii'])); ?></td>
                        <td style="color: #007cbd; font-weight: bold; font-size: 15px;"><?php echo number_format($comanda['total'], 2); ?> RON</td>
                        <td><?php echo htmlspecialchars($comanda['metoda_plata']); ?></td>
                        <td>
                            <span class="badge-status <?php echo $clasa_status; ?>">
                                <?php echo htmlspecialchars($comanda['status']); ?>
                            </span>
                        </td>
                        <td>
                            <form action="admin_comenzi.php" method="POST" style="margin:0; display:flex; align-items:center;">
                                <input type="hidden" name="comanda_id" value="<?php echo $comanda['id']; ?>">
                                <select name="status_nou" class="select-status">
                                    <option value="Procesata" <?php if($comanda['status'] == 'Procesata') echo 'selected'; ?>>Procesată</option>
                                    <option value="Livrata" <?php if($comanda['status'] == 'Livrata') echo 'selected'; ?>>Livrată</option>
                                    <option value="Anulata" <?php if($comanda['status'] == 'Anulata') echo 'selected'; ?>>Anulată</option>
                                </select>
                                <button type="submit" name="actualizeaza_status" class="btn-ok-status">Ok</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #6c757d; padding: 40px;">Nu există nicio comandă plasată în baza de date.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>