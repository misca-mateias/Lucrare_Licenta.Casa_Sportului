<?php
include 'config.php';

$mesaj_eroare = "";
$mesaj_succes = "";

if (isset($_POST['actiune_inregistrare'])) {
    $nume = mysqli_real_escape_string($conexiune, $_POST['nume']);
    $identificator = mysqli_real_escape_string($conexiune, $_POST['identificator']);
    $parola = mysqli_real_escape_string($conexiune, $_POST['parola']);

    $camp_baza_date = "email";
    if (is_numeric($identificator)) {
        $camp_baza_date = "telefon";
    }

    $verificare = mysqli_query($conexiune, "SELECT id FROM utilizatori WHERE $camp_baza_date = '$identificator'");

    if (mysqli_num_rows($verificare) > 0) {
        $mesaj_eroare = "Acest email sau numar de telefon este deja asociat unui cont existent.";
    } else {
        $sql_insert = "INSERT INTO utilizatori (nume, $camp_baza_date, parola, rol, puncte_fidelitate) 
                       VALUES ('$nume', '$identificator', '$parola', 'user', 0)";

        if (mysqli_query($conexiune, $sql_insert)) {
            $mesaj_succes = "Contul dumneavoastră a fost creat cu succes! Acum vă puteți conecta.";
        } else {
            $mesaj_eroare = "A apărut o eroare tehnică la salvarea datelor în baza de date.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Înregistrare Cont - Casa Sportului</title>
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

        .navbar-minimala {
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

        .link-vizitator {
            color: #007cbd;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
        }

        .link-vizitator:hover {
            color: #005a8b;
        }

        .container-central {
            max-width: 450px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .caseta-formular {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            padding: 40px 35px;
            border-radius: 4px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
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

        .grup-intrare {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 6px;
            text-transform: uppercase;
            color: #495057;
        }

        .camp-text {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            outline: none;
            transition: border-color 0.2s;
        }

        .camp-text:focus {
            border-color: #007cbd;
        }

        .btn-trimite {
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
            transition: background-color 0.2s;
        }

        .btn-trimite:hover {
            background-color: #005a8b;
        }

        .zona-comutare {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #6c757d;
        }

        .zona-comutare a {
            color: #007cbd;
            text-decoration: none;
            font-weight: bold;
        }

        .zona-comutare a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="navbar-minimala">
    <a href="index.php" class="logo">Casa Sportului</a>
    <a href="index.php" class="link-vizitator">Vizitator fără cont →</a>
</div>

<div class="container-central">
    <div class="caseta-formular">
        <h2>Sunt client nou</h2>

        <?php if (!empty($mesaj_eroare)) { ?>
            <div class="alerta alerta-eroare"><?php echo $mesaj_eroare; ?></div>
        <?php } ?>

        <?php if (!empty($mesaj_succes)) { ?>
            <div class="alerta alerta-succes"><?php echo $mesaj_succes; ?></div>
        <?php } ?>

        <form action="register.php" method="POST">
            <div class="grup-intrare">
                <label>Nume și Prenume</label>
                <input type="text" name="nume" required class="camp-text" placeholder="ex: Andrei Popescu">
            </div>

            <div class="grup-intrare">
                <label>Email sau Număr de telefon</label>
                <input type="text" name="identificator" required class="camp-text" placeholder="Introdu mail-ul sau numărul de mobil">
            </div>

            <div class="grup-intrare">
                <label>Alege o parolă</label>
                <input type="password" name="parola" required class="camp-text" placeholder="Minim 6 caractere">
            </div>

            <input type="hidden" name="actiune_inregistrare" value="1">
            <button type="submit" class="btn-trimite">Creează Cont</button>
        </form>

        <div class="zona-comutare">
            Ai deja cont creat? <a href="login.php">Conectează-te aici</a>
        </div>
    </div>
</div>

</body>
</html>