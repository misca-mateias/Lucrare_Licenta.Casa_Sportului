<?php
include 'config.php';

$mesaj_eroare = "";

if (isset($_POST['actiune_login'])) {
    $identificator = mysqli_real_escape_string($conexiune, $_POST['identificator']);
    $parola = mysqli_real_escape_string($conexiune, $_POST['parola']);

    $camp_baza_date = "email";
    if (is_numeric($identificator)) {
        $camp_baza_date = "telefon";
    }

    $rezultat = mysqli_query($conexiune, "SELECT * FROM utilizatori WHERE $camp_baza_date = '$identificator' AND parola = '$parola'");

    if (mysqli_num_rows($rezultat) == 1) {
        $utilizator = mysqli_fetch_assoc($rezultat);

        $_SESSION['user_id'] = $utilizator['id'];
        $_SESSION['user_name'] = $utilizator['nume'];
        $_SESSION['user_rol'] = $utilizator['rol'];

        header("Location: index.php");
        exit;
    } else {
        $mesaj_eroare = "Datele introduse sunt incorecte sau contul nu există.";
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conectare - Casa Sportului</title>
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

        .alerta-eroare {
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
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

        .linie-separatoare {
            text-align: center;
            margin: 25px 0;
            position: relative;
        }

        .linie-separatoare::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            width: 100%;
            height: 1px;
            background-color: #dee2e6;
            z-index: 1;
        }

        .linie-separatoare span {
            background-color: #ffffff;
            padding: 0 15px;
            color: #6c757d;
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
            position: relative;
            z-index: 2;
        }

        .btn-social {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 12px;
            color: #212529;
            transition: background-color 0.2s;
        }

        .btn-social i {
            font-size: 16px;
            margin-right: 12px;
        }

        .btn-google:hover {
            background-color: #f8f9fa;
            border-color: #adb5bd;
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
        <h2>Conectează-te</h2>

        <?php if (!empty($mesaj_eroare)) { ?>
            <div class="alerta-eroare"><?php echo $mesaj_eroare; ?></div>
        <?php } ?>

        <form action="login.php" method="POST">
            <div class="grup-intrare">
                <label>Email sau Număr de telefon</label>
                <input type="text" name="identificator" required class="camp-text" placeholder="sportiv@email.com sau 0722000000">
            </div>

            <div class="grup-intrare">
                <label>Parolă</label>
                <input type="password" name="parola" required class="camp-text" placeholder="Introdu parola ta">
            </div>

            <input type="hidden" name="actiune_login" value="1">
            <button type="submit" class="btn-trimite">Conectare</button>
        </form>

        <div class="linie-separatoare"><span>Sau conectează-te cu</span></div>

        <a href="https://accounts.google.com/o/oauth2/v2/auth?client_id=147503760659-bib9rj47a926tdld9o2325vcocklf8oq.apps.googleusercontent.com&redirect_uri=http://localhost/casa_sportului/login_google.php&response_type=code&scope=profile%20email" class="btn-social btn-google">
            <i class="fab fa-google"></i> Google
        </a>

        <div class="zona-comutare">
            Nu ai cont? <a href="register.php">Înregistrează-te acum</a>
        </div>
    </div>
</div>

</body>
</html>