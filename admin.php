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
$produs_editare = null;

$categorii_disponibile = ["Imbracaminte", "Incaltaminte", "Echipament", "Accesorii"];
$sporturi_disponibile  = ["Fotbal", "Fitness", "Ciclism", "Box", "Atletism"];

if (isset($_POST['actiune_import_csv'])) {
    if (isset($_FILES['fisier_csv']['name']) && !empty($_FILES['fisier_csv']['name'])) {
        $extensie = pathinfo($_FILES['fisier_csv']['name'], PATHINFO_EXTENSION);

        if (strtolower($extensie) === 'csv') {
            $cale_temporara = $_FILES['fisier_csv']['tmp_name'];

            if (($maner = fopen($cale_temporara, "r")) !== FALSE) {
                fgetcsv($maner, 1000, ";");

                $produse_importate = 0;
                $erori_import = 0;

                while (($date = fgetcsv($maner, 1000, ";")) !== FALSE) {
                    if (count($date) >= 7) {
                        $nume = mysqli_real_escape_string($conexiune, $date[0]);
                        $descriere = mysqli_real_escape_string($conexiune, $date[1]);
                        $pret = mysqli_real_escape_string($conexiune, $date[2]);
                        $pret_vechi = mysqli_real_escape_string($conexiune, $date[3]);
                        $stoc = mysqli_real_escape_string($conexiune, $date[4]);
                        $categorie = mysqli_real_escape_string($conexiune, $date[5]);
                        $sport = mysqli_real_escape_string($conexiune, $date[6]);
                        $imagine = (isset($date[7]) && !empty($date[7])) ? mysqli_real_escape_string($conexiune, $date[7]) : "lipsa.jpg";

                        $valoare_pret_vechi = (!empty($pret_vechi)) ? "'$pret_vechi'" : "NULL";

                        $sql_import = "INSERT INTO produse (nume, descriere, pret, pret_vechi, stoc, imagine, categorie, sport) 
                                       VALUES ('$nume', '$descriere', '$pret', $valoare_pret_vechi, '$stoc', '$imagine', '$categorie', '$sport')";

                        if (mysqli_query($conexiune, $sql_import)) {
                            $produse_importate++;
                        } else {
                            $erori_import++;
                        }
                    }
                }
                fclose($maner);

                if ($produse_importate > 0) {
                    $mesaj_succes = "Au fost importate cu succes " . $produse_importate . " produse în catalog!";
                    if ($erori_import > 0) {
                        $mesaj_eroare = "Atenție: " . $erori_import . " rânduri au eșuat la import.";
                    }
                } else {
                    $mesaj_eroare = "Nu s-a putut importa niciun produs. Verifică formatul datelor.";
                }
            } else {
                $mesaj_eroare = "Eroare la deschiderea fișierului.";
            }
        } else {
            $mesaj_eroare = "Format neacceptat. Încărcați doar fișiere cu extensia .csv!";
        }
    } else {
        $mesaj_eroare = "Nu ați selectat niciun fișier.";
    }
}

if (isset($_GET['sterge_recenzie_id'])) {
    $id_recenzie = intval($_GET['sterge_recenzie_id']);
    if (mysqli_query($conexiune, "DELETE FROM recenzii WHERE id = '$id_recenzie'")) {
        $mesaj_succes = "Recenzia a fost ștearsă cu succes din baza de date!";
    } else {
        $mesaj_eroare = "Nu s-a putut șterge recenzia.";
    }
}

if (isset($_GET['editeaza_id'])) {
    $id_edit = mysqli_real_escape_string($conexiune, $_GET['editeaza_id']);
    $rezultat_edit = mysqli_query($conexiune, "SELECT * FROM produse WHERE id = '$id_edit'");
    if (mysqli_num_rows($rezultat_edit) > 0) {
        $produs_editare = mysqli_fetch_assoc($rezultat_edit);
    }
}

if (isset($_POST['actiune_salveaza_editare'])) {
    $id_p = mysqli_real_escape_string($conexiune, $_POST['id_produs']);
    $nume = mysqli_real_escape_string($conexiune, $_POST['nume']);
    $descriere = mysqli_real_escape_string($conexiune, $_POST['descriere']);
    $pret = mysqli_real_escape_string($conexiune, $_POST['pret']);
    $pret_vechi = mysqli_real_escape_string($conexiune, $_POST['pret_vechi']);
    $stoc = mysqli_real_escape_string($conexiune, $_POST['stoc']);
    $categorie = mysqli_real_escape_string($conexiune, $_POST['categorie']);
    $sport = mysqli_real_escape_string($conexiune, $_POST['sport']);

    $valoare_pret_vechi = (!empty($pret_vechi)) ? "'$pret_vechi'" : "NULL";

    if (isset($_FILES['imagine']['name']) && !empty($_FILES['imagine']['name'])) {
        $nume_imagine = time() . "_" . $_FILES['imagine']['name'];
        $cale_destinatie = "imagini/" . $nume_imagine;
        move_uploaded_file($_FILES['imagine']['tmp_name'], $cale_destinatie);

        $rezultat_vechi = mysqli_query($conexiune, "SELECT imagine FROM produse WHERE id = '$id_p'");
        $date_vechi = mysqli_fetch_assoc($rezultat_vechi);
        if ($date_vechi['imagine'] !== 'lipsa.jpg' && file_exists("imagini/" . $date_vechi['imagine'])) {
            unlink("imagini/" . $date_vechi['imagine']);
        }

        $sql_update_complet = "UPDATE幻想 SET nume='$nume', descriere='$descriere', pret='$pret', pret_vechi=$valoare_pret_vechi, stoc='$stoc', imagine='$nume_imagine', categorie='$categorie', sport='$sport' WHERE id='$id_p'";
        $sql_update_complet = "UPDATE produse SET nume='$nume', descriere='$descriere', pret='$pret', pret_vechi=$valoare_pret_vechi, stoc='$stoc', imagine='$nume_imagine', categorie='$categorie', sport='$sport' WHERE id='$id_p'";
    } else {
        $sql_update_complet = "UPDATE produse SET nume='$nume', descriere='$descriere', pret='$pret', pret_vechi=$valoare_pret_vechi, stoc='$stoc', categorie='$categorie', sport='$sport' WHERE id='$id_p'";
    }

    if (mysqli_query($conexiune, $sql_update_complet)) {
        $mesaj_succes = "Produsul #" . $id_p . " a fost modificat cu succes!";
        header("Refresh: 2; url=admin.php");
    } else {
        $mesaj_eroare = "A apărut o eroare la actualizarea produsului.";
    }
}

if (isset($_POST['actualizeaza_status'])) {
    $comanda_id = intval($_POST['comanda_id']);
    $status_nou = mysqli_real_escape_string($conexiune, $_POST['status_nou']);

    if (mysqli_query($conexiune, "UPDATE comenzi SET status = '$status_nou' WHERE id = '$comanda_id'")) {
        $mesaj_succes = "Statusul mcomenzii #" . $comanda_id . " a fost modificat în '" . $status_nou . "'!";
    } else {
        $mesaj_eroare = "Nu s-a putut actualiza statusul comenzii.";
    }
}

if (isset($_POST['actiune_adauga_produs'])) {
    $nume = mysqli_real_escape_string($conexiune, $_POST['nume']);
    $descriere = mysqli_real_escape_string($conexiune, $_POST['descriere']);
    $pret = mysqli_real_escape_string($conexiune, $_POST['pret']);
    $pret_vechi = mysqli_real_escape_string($conexiune, $_POST['pret_vechi']);
    $stoc = mysqli_real_escape_string($conexiune, $_POST['stoc']);
    $categorie = mysqli_real_escape_string($conexiune, $_POST['categorie']);
    $sport = mysqli_real_escape_string($conexiune, $_POST['sport']);

    $nume_imagine = "lipsa.jpg";
    if (isset($_FILES['imagine']['name']) && !empty($_FILES['imagine']['name'])) {
        $nume_imagine = time() . "_" . $_FILES['imagine']['name'];
        $cale_destinatie = "imagini/" . $nume_imagine;
        move_uploaded_file($_FILES['imagine']['tmp_name'], $cale_destinatie);
    }

    $valoare_pret_vechi = (!empty($pret_vechi)) ? "'$pret_vechi'" : "NULL";

    $sql_insert = "INSERT INTO produse (nume, descriere, pret, pret_vechi, stoc, imagine, categorie, sport) 
                   VALUES ('$nume', '$descriere', '$pret', $valoare_pret_vechi, '$stoc', '$nume_imagine', '$categorie', '$sport')";

    if (mysqli_query($conexiune, $sql_insert)) {
        $mesaj_succes = "Produsul a fost adăugat cu succes în catalogul Casa Sportului!";
    } else {
        $mesaj_eroare = "A apărut o eroare la salvarea produsului în baza de date.";
    }
}

if (isset($_GET['sterge_id'])) {
    $id_stergere = mysqli_real_escape_string($conexiune, $_GET['sterge_id']);

    $rezultat_foto = mysqli_query($conexiune, "SELECT imagine FROM produse WHERE id = '$id_stergere'");
    if (mysqli_num_rows($rezultat_foto) > 0) {
        $produs_foto = mysqli_fetch_assoc($rezultat_foto);
        if ($produs_foto['imagine'] !== 'lipsa.jpg') {
            $cale_fisier = "imagini/" . $produs_foto['imagine'];
            if (file_exists($cale_fisier)) {
                unlink($cale_fisier);
            }
        }
    }

    $sql_delete = "DELETE FROM produse WHERE id = '$id_stergere'";
    if (mysqli_query($conexiune, $sql_delete)) {
        $mesaj_succes = "Produsul a fost eliminat definitiv din magazin!";
    } else {
        $mesaj_eroare = "A apărut o eroare la ștergerea produsului.";
    }
}

$produse_existente = mysqli_query($conexiune, "SELECT * FROM produse ORDER BY id DESC");
$rezultat_comenzi = mysqli_query($conexiune, "SELECT * FROM comenzi ORDER BY id DESC");

$rezultat_recenzii = mysqli_query($conexiune, "
    SELECT r.id, r.user_name, r.nota, r.comentariu, r.data_recenzie, p.nume AS nume_produs 
    FROM recenzii r 
    JOIN produse p ON r.produs_id = p.id 
    ORDER BY r.id DESC
");

$sql_top_grafic = "SELECT nume, vanzari FROM produse ORDER BY vanzari DESC LIMIT 3";
$interogare_top_grafic = mysqli_query($conexiune, $sql_top_grafic);

$nume_produse_json = [];
$vanzari_produse_json = [];

while ($rand_grafic = mysqli_fetch_assoc($interogare_top_grafic)) {
    $nume_produse_json[] = $rand_grafic['nume'];
    $vanzari_produse_json[] = intval($rand_grafic['vanzari']);
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panou Administrator - Casa Sportului</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        .card-grafic {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 25px;
            border-radius: 4px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 40px;
        }

        .container-canvas-grafic {
            position: relative;
            margin: auto;
            height: 260px;
            width: 100%;
            max-width: 650px;
        }

        .card-formular {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 40px 35px;
            border-radius: 4px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 40px;
        }

        .card-formular.mod-editare {
            border: 2px solid #ffc107;
            background-color: #fffdf6;
        }

        .card-import-csv {
            background-color: #f0f7fc;
            border: 2px dashed #007cbd;
            padding: 30px 35px;
            border-radius: 4px;
            margin-bottom: 40px;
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

        .grila-formular {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .grup-camp {
            display: flex;
            flex-direction: column;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 6px;
            text-transform: uppercase;
            color: #495057;
        }

        .camp-intrare {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            outline: none;
            transition: border-color 0.2s;
        }

        .camp-intrare:focus {
            border-color: #007cbd;
        }

        .textarea-complet {
            width: 100%;
            margin-bottom: 20px;
        }

        .btn-salveaza {
            background-color: #007cbd;
            color: #ffffff;
            border: none;
            padding: 14px 30px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-salveaza:hover {
            background-color: #005a8b;
        }

        .btn-anuleaza {
            background-color: #6c757d;
            color: #fff;
            text-decoration: none;
            padding: 14px 20px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            display: inline-block;
            margin-left: 10px;
            transition: background-color 0.2s;
        }

        .btn-anuleaza:hover {
            background-color: #5a6268;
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

        .btn-actiune-tabel {
            display: block;
            width: 100px;
            max-width: 100%;
            padding: 8px 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            text-decoration: none;
            margin: 0 auto 6px auto;
            text-align: center;
            transition: opacity 0.2s;
        }

        .btn-actiune-tabel:last-child {
            margin-bottom: 0;
        }

        .btn-actiune-tabel:hover {
            opacity: 0.85;
        }

        .btn-editeaza {
            background-color: #ffc107;
            color: #212529;
        }

        .btn-sterge {
            background-color: #dc3545;
            color: #ffffff;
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

        .stilu-stele {
            color: #ffc107;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="navbar-admin">
    <a href="index.php" class="logo">Casa Sportului</a>
    <div class="optiuni">
        <a href="index.php">
            <i class="fas fa-eye iconita-admin-nav"></i>
        </a>
        <a href="logout.php" style="color: #dc3545;">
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

    <div class="card-grafic">
        <h2><i class="fas fa-chart-bar" style="color: #007cbd;"></i> Performanță Vânzări: Top 3 Produse</h2>
        <div class="container-canvas-grafic">
            <canvas id="graficTopVanzari"></canvas>
        </div>
    </div>

    <?php if ($produs_editare !== null) { ?>
        <div class="card-formular mod-editare">
            <h2><i class="fas fa-edit" style="color: #ffc107;"></i> Editează complet Produsul #<?php echo $produs_editare['id']; ?></h2>
            <form action="admin.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id_produs" value="<?php echo $produs_editare['id']; ?>">

                <div class="grila-formular">
                    <div class="grup-camp">
                        <label>Denumire Articol</label>
                        <input type="text" name="nume" required class="camp-intrare" value="<?php echo htmlspecialchars($produs_editare['nume']); ?>">
                    </div>

                    <div class="grup-camp">
                        <label>Preț curent (RON)</label>
                        <input type="number" step="0.01" name="pret" required class="camp-intrare" value="<?php echo $produs_editare['pret']; ?>">
                    </div>

                    <div class="grup-camp">
                        <label>Preț vechi (Opțional)</label>
                        <input type="number" step="0.01" name="pret_vechi" class="camp-intrare" value="<?php echo $produs_editare['pret_vechi']; ?>">
                    </div>

                    <div class="grup-camp">
                        <label>Stoc Disponibil (Bucăți)</label>
                        <input type="number" name="stoc" required class="camp-intrare" value="<?php echo $produs_editare['stoc']; ?>">
                    </div>
                </div>

                <div class="grila-formular">
                    <div class="grup-camp">
                        <label>Categorie E-commerce</label>
                        <select name="categorie" required class="camp-intrare">
                            <?php foreach ($categorii_disponibile as $cat) {
                                $selected = ($produs_editare['categorie'] == $cat) ? 'selected' : '';
                                echo "<option value='$cat' $selected>$cat</option>";
                            } ?>
                        </select>
                    </div>

                    <div class="grup-camp">
                        <label>Sport Dedicat</label>
                        <select name="sport" required class="camp-intrare">
                            <?php foreach ($sporturi_disponibile as $sp) {
                                $selected = ($produs_editare['sport'] == $sp) ? 'selected' : '';
                                echo "<option value='$sp' $selected>$sp</option>";
                            } ?>
                        </select>
                    </div>

                    <div class="grup-camp">
                        <label>Schimbă Imaginea (Lasă gol dacă o păstrezi pe cea veche)</label>
                        <input type="file" name="imagine" accept=".jpg" class="camp-intrare">
                    </div>
                </div>

                <div class="grup-camp textarea-complet">
                    <label>Descriere Detaliată</label>
                    <textarea name="descriere" required class="camp-intrare" rows="3"><?php echo htmlspecialchars($produs_editare['descriere']); ?></textarea>
                </div>

                <input type="hidden" name="actiune_salveaza_editare" value="1">
                <button type="submit" class="btn-salveaza" style="background-color: #28a745;">Salvează Modificările</button>
                <a href="admin.php" class="btn-anuleaza">Anulează</a>
            </form>
        </div>
    <?php } else { ?>
        <div class="card-import-csv">
            <h2><i class="fas fa-file-csv" style="color: #007cbd;"></i> Încărcare Catalog Produse (Bulk Import CSV)</h2>
            <form action="admin.php" method="POST" enctype="multipart/form-data" style="display: flex; gap: 20px; align-items: flex-end; flex-wrap: wrap;">
                <div class="grup-camp" style="flex: 1; min-width: 280px;">
                    <label>Selectați fișierul de date (.csv)</label>
                    <input type="file" name="fisier_csv" accept=".csv" required class="camp-intrare" style="padding: 7px 12px;">
                </div>
                <input type="hidden" name="actiune_import_csv" value="1">
                <button type="submit" class="btn-salveaza" style="padding: 12px 25px;"><i class="fas fa-file-upload"></i> Execută Importul</button>
            </form>
        </div>

        <div class="card-formular">
            <h2>Adaugă un produs nou direct pe site</h2>
            <form action="admin.php" method="POST" enctype="multipart/form-data">

                <div class="grila-formular">
                    <div class="grup-camp">
                        <label>Denumire Articol</label>
                        <input type="text" name="nume" required class="camp-intrare" placeholder="ex: Bicicletă Rockrider ST100">
                    </div>

                    <div class="grup-camp">
                        <label>Preț curent (RON)</label>
                        <input type="number" step="0.01" name="pret" required class="camp-intrare" placeholder="ex: 1099.00">
                    </div>

                    <div class="grup-camp">
                        <label>Preț vechi (Opțional - Reduceri)</label>
                        <input type="number" step="0.01" name="pret_vechi" class="camp-intrare" placeholder="ex: 1299.00">
                    </div>

                    <div class="grup-camp">
                        <label>Stoc Disponibil (Bucăți)</label>
                        <input type="number" name="stoc" required class="camp-intrare" placeholder="ex: 10">
                    </div>
                </div>

                <div class="grila-formular">
                    <div class="grup-camp">
                        <label>Categorie E-commerce</label>
                        <select name="categorie" required class="camp-intrare">
                            <?php foreach ($categorii_disponibile as $cat) {
                                echo "<option value='$cat'>$cat</option>";
                            } ?>
                        </select>
                    </div>

                    <div class="grup-camp">
                        <label>Sport Dedicat</label>
                        <select name="sport" required class="camp-intrare">
                            <?php foreach ($sporturi_disponibile as $sp) {
                                echo "<option value='$sp'>$sp</option>";
                            } ?>
                        </select>
                    </div>

                    <div class="grup-camp">
                        <label>Imagine Produs (.jpg)</label>
                        <input type="file" name="imagine" accept=".jpg" class="camp-intrare">
                    </div>
                </div>

                <div class="grup-camp textarea-complet">
                    <label>Descriere Detaliată</label>
                    <textarea name="descriere" required class="camp-intrare" rows="3" placeholder="Introdu specificațiile tehnice, materialele și detaliile produsului..."></textarea>
                </div>

                <input type="hidden" name="actiune_adauga_produs" value="1">
                <button type="submit" class="btn-salveaza">Adaugă în catalog</button>
            </form>
        </div>
    <?php } ?>

    <h2>Catalogul curent de articole </h2>
    <div class="card-tabel">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Imagine</th>
                <th>Denumire Produs</th>
                <th>Categorie / Sport</th>
                <th>Preț curent</th>
                <th>Stoc curent</th>
                <th style="text-align: center;">Acțiuni complete</th>
            </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($produse_existente) > 0) { ?>
                <?php while($produs = mysqli_fetch_assoc($produse_existente)) { ?>
                    <tr>
                        <td>#<?php echo $produs['id']; ?></td>
                        <td>
                            <?php
                            $cale_poza = "imagini/" . $produs['imagine'];
                            if (!empty($produs['imagine']) && $produs['imagine'] !== 'lipsa.jpg' && file_exists($cale_poza)) {
                                ?>
                                <img src="<?php echo $cale_poza; ?>" alt="Foto" style="width: 40px; height: 40px; object-fit: cover; border-radius: 3px; border: 1px solid #dee2e6;">
                            <?php } else { ?>
                                <div style="width: 40px; height: 40px; background-color: #f1f3f5; display: flex; align-items: center; justify-content: center; font-size: 10px; font-weight: bold; color: #6c757d; border-radius: 3px;">
                                    FĂRĂ
                                </div>
                            <?php } ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($produs['nume']); ?></strong></td>
                        <td><?php echo htmlspecialchars($produs['categorie']); ?> / <?php echo htmlspecialchars($produs['sport']); ?></td>
                        <td style="font-weight: bold; color: #212529;"><?php echo number_format($produs['pret'], 2); ?> RON</td>
                        <td><?php echo $produs['stoc']; ?> buc</td>
                        <td style="text-align: center;">
                            <a href="admin.php?editeaza_id=<?php echo $produs['id']; ?>" class="btn-actiune-tabel btn-editeaza"><i class="fas fa-edit"></i> Editează</a>
                            <a href="admin.php?sterge_id=<?php echo $produs['id']; ?>" class="btn-actiune-tabel btn-sterge" onclick="return confirm('Sigur doriți să ștergeți definitiv acest produs?');"><i class="fas fa-trash-alt"></i> Șterge</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #6c757d; padding: 40px;">Catalogul este gol. Folosește formularul de mai sus pentru a adăuga primele produse.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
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
                            <form action="admin.php" method="POST" style="margin:0; display:flex; align-items:center;">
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

    <h2>Gestiune Recenzii și Feedback Produse</h2>
    <div class="card-tabel">
        <table>
            <thead>
            <tr>
                <th>ID</th>
                <th>Produs Vizat</th>
                <th>Autor</th>
                <th>Rating</th>
                <th>Comentariu Client</th>
                <th>Data publicării</th>
                <th style="text-align: center;">Eliminare Moderare</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($rezultat_recenzii && mysqli_num_rows($rezultat_recenzii) > 0) { ?>
                <?php while ($recenzie = mysqli_fetch_assoc($rezultat_recenzii)) { ?>
                    <tr>
                        <td>#<?php echo $recenzie['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($recenzie['nume_produs']); ?></strong></td>
                        <td><?php echo htmlspecialchars($recenzie['user_name']); ?></td>
                        <td>
                            <div class="stilu-stele">
                                <?php
                                $stele = intval($recenzie['nota']);
                                for($i = 1; $i <= 5; $i++) {
                                    echo ($i <= $stele) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                }
                                ?>
                            </div>
                        </td>
                        <td><em style="color: #495057;">"<?php echo htmlspecialchars($recenzie['comentariu']); ?>"</em></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($recenzie['data_recenzie'])); ?></td>
                        <td style="text-align: center;">
                            <a href="admin.php?sterge_recenzie_id=<?php echo $recenzie['id']; ?>" class="btn-actiune-tabel btn-sterge" style="margin: 0; padding: 9px 15px;"><i class="fas fa-trash-alt"></i> Șterge</a>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="7" style="text-align: center; color: #6c757d; padding: 40px;">Nu s-a înregistrat nicio recenzie din partea clienților în acest moment.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script>
    const vectorNumeProduse = <?php echo json_encode($nume_produse_json); ?>;
    const vectorDateVanzari  = <?php echo json_encode($vanzari_produse_json); ?>;

    const contextCanvas = document.getElementById('graficTopVanzari').getContext('2d');

    new Chart(contextCanvas, {
                    type: 'bar',
                    data: {
                        labels: vectorNumeProduse,
                        datasets: [{
                            label: 'Bucăți Vândute',
                            data: vectorDateVanzari,
                            backgroundColor: [
                                'rgba(0, 124, 189, 0.75)',
                                'rgba(15, 28, 45, 0.8)',
                                'rgba(40, 167, 69, 0.75)'
                            ],
                            borderColor: [
                                '#007cbd',
                                '#0f1c2d',
                                '#28a745'
                            ],
                            borderWidth: 1,
                            barThickness: 45
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1,
                                    font: {
                                        weight: 'bold'
                                    }
                                }
                            },
                x: {
                    ticks: {
                        font: {
                            size: 11,
                            weight: '600'
                        }
                    }
                }
            }
        }
    });
</script>

</body>
</html>