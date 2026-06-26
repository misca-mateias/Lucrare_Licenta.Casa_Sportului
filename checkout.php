<?php
include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['cos']) || empty($_SESSION['cos'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$mesaj_succes = false;
$eroare_stoc = "";

$subtotal_afisare = 0;
$sir_iduri_afisare = implode(',', array_keys($_SESSION['cos']));
$rezultat_afisare = mysqli_query($conexiune, "SELECT * FROM produse WHERE id IN ($sir_iduri_afisare)");
while ($prod_afis = mysqli_fetch_assoc($rezultat_afisare)) {
    $subtotal_afisare += $prod_afis['pret'] * $_SESSION['cos'][$prod_afis['id']];
}
$reducere_afisare = isset($_SESSION['puncte_folosite']) ? intval($_SESSION['puncte_folosite']) / 10 : 0;
$total_afisare = $subtotal_afisare - $reducere_afisare;
if ($total_afisare < 0) $total_afisare = 0;


if (isset($_POST['plaseaza_comanda'])) {
    $metoda_plata_selectata = mysqli_real_escape_string($conexiune, $_POST['metoda_plata']);

    $subtotal = 0;
    $sir_iduri = implode(',', array_keys($_SESSION['cos']));
    $rezultat_db = mysqli_query($conexiune, "SELECT * FROM produse WHERE id IN ($sir_iduri)");

    $produse_comanda = array();
    while ($produs = mysqli_fetch_assoc($rezultat_db)) {
        $id_p = $produs['id'];
        $cantitate_ceruta = $_SESSION['cos'][$id_p];

        if ($produs['stoc'] < $cantitate_ceruta) {
            $eroare_stoc = "Din păcate, produsul '" . $produs['nume'] . "' nu mai are destul stoc disponibil (Maxim: " . $produs['stoc'] . " bucăți). Modifică cantitatea în coș.";
            break;
        }

        $cost_linie = $produs['pret'] * $cantitate_ceruta;
        $subtotal += $cost_linie;

        $produs['cantitate_comanda'] = $cantitate_ceruta;
        $produse_comanda[] = $produs;
    }

    if (empty($eroare_stoc)) {

        $reducere = 0;
        if (isset($_SESSION['puncte_folosite'])) {
            $reducere = intval($_SESSION['puncte_folosite']) / 10;
        }

        $total_final = $subtotal - $reducere;
        if ($total_final < 0) $total_final = 0;

        $puncte_noi_generate = floor($total_final);

        $interogare_user = mysqli_query($conexiune, "SELECT nume, email FROM utilizatori WHERE id = '$user_id'");
        $date_utilizator = mysqli_fetch_assoc($interogare_user);
        $adresa_client = $date_utilizator['email'] ?? '';
        $nume_real_client = $date_utilizator['nume'] ?? 'Client';

        if ($metoda_plata_selectata === 'Card') {

            $_SESSION['date_comanda_temporara'] = [
                'nume_client' => $nume_real_client,
                'contact_client' => $adresa_client,
                'total' => $total_final,
                'puncte_noi' => $puncte_noi_generate,
                'produse' => $produse_comanda
            ];
            header("Location: procesare_plata.php");
            exit;
        } else {

            $sql_comanda = "INSERT INTO comenzi (user_id, nume_client, contact_client, total, metoda_plata, status, data_comenzii) 
                            VALUES ('$user_id', '$nume_real_client', '$adresa_client', '$total_final', 'Ramburs', 'Procesata', NOW())";
            mysqli_query($conexiune, $sql_comanda);
            $id_comanda_noua = mysqli_insert_id($conexiune);

            foreach ($produse_comanda as $articol) {
                $id_articol = $articol['id'];
                $cant = $articol['cantitate_comanda'];
                $pret_fix = $articol['pret'];

                $sql_detaliu = "INSERT INTO detalii_comenzi (comanda_id, produs_id, cantitate, pret_unitar) 
                                VALUES ('$id_comanda_noua', '$id_articol', '$cant', '$pret_fix')";
                mysqli_query($conexiune, $sql_detaliu);

                $sql_scade_stoc = "UPDATE produse SET stoc = stoc - $cant, vanzari = vanzari + $cant WHERE id = '$id_articol'";
                mysqli_query($conexiune, $sql_scade_stoc);
            }

            if (isset($_SESSION['puncte_folosite'])) {
                $puncte_de_scazut = intval($_SESSION['puncte_folosite']);
                mysqli_query($conexiune, "UPDATE utilizatori SET puncte_fidelitate = puncte_fidelitate - $puncte_de_scazut WHERE id = '$user_id'");
            }

            mysqli_query($conexiune, "UPDATE utilizatori SET puncte_fidelitate = puncte_fidelitate + $puncte_noi_generate WHERE id = '$user_id'");

            if (!empty($adresa_client)) {
                $mail = new PHPMailer(true);
                try {
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'mateias076@gmail.com';
                    $mail->Password   = 'mopitprqimvlvjrq';
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port       = 587;
                    $mail->CharSet    = 'UTF-8';
                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true
                        )
                    );

                    $mail->setFrom('comenzi@casasportului.ro', 'Casa Sportului');
                    $mail->addAddress($adresa_client, $nume_real_client);

                    $mail->isHTML(true);
                    $mail->Subject = "Confirmare Comandă #" . $id_comanda_noua . " - Casa Sportului";

                    $mail->Body    = "
                        <div style='font-family: Arial, sans-serif; color: #212529; max-width: 600px; margin: 0 auto; border: 1px solid #dee2e6; padding: 30px; border-radius: 4px;'>
                            <h2 style='color: #007cbd; border-bottom: 2px solid #007cbd; padding-bottom: 10px; text-transform: uppercase;'>Vă mulțumim pentru comandă!</h2>
                            <p>Salut, <strong>" . htmlspecialchars($nume_real_client) . "</strong>,</p>
                            <p>Comanda ta a fost înregistrată cu succes în sistemul magazinului online <strong>Casa Sportului</strong>.</p>
                            <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                                <tr style='background-color: #f8f9fa;'>
                                    <td style='padding: 10px; border: 1px solid #dee2e6;'><strong>Număr Comandă:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #dee2e6;'>#" . $id_comanda_noua . "</td>
                                </tr>
                                <tr>
                                    <td style='padding: 10px; border: 1px solid #dee2e6;'><strong>Total de Plată:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #dee2e6; color: #007cbd; font-weight: bold;'>" . number_format($total_final, 2) . " RON</td>
                                </tr>
                                <tr style='background-color: #f8f9fa;'>
                                    <td style='padding: 10px; border: 1px solid #dee2e6;'><strong>Puncte de fidelitate:</strong></td>
                                    <td style='padding: 10px; border: 1px solid #dee2e6; color: #28a745; font-weight: bold;'>+" . $puncte_noi_generate . " puncte</td>
                                </tr>
                            </table>
                            <p style='font-size: 13px; color: #6c757d; font-style: italic; margin-top: 30px;'>Acesta este un e-mail automat de confirmare a tranzacției. Vă dorim o zi plină de energie și sport!</p>
                        </div>
                    ";

                    $mail->send();
                } catch (Exception $e) {
                }
            }

            unset($_SESSION['cos']);
            unset($_SESSION['puncte_folosite']);

            $mesaj_succes = true;
        }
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
    <title>Finalizare Comandă - Casa Sportului</title>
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

        .optiuni-utilizator a {
            color: #007cbd;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
            margin-left: 25px;
            position: relative;
        }

        .optiuni-utilizator a:hover {
            color: #005a8b;
        }

        .iconita-nav {
            font-size: 20px;
        }

        .container {
            max-width: 600px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .panou-checkout {
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.02);
        }

        .iconita-succes {
            font-size: 60px;
            color: #28a745;
            margin-bottom: 20px;
        }

        .iconita-asteptare {
            font-size: 60px;
            color: #007cbd;
            margin-bottom: 20px;
        }

        h1 {
            font-size: 20px;
            color: #0f1c2d;
            text-transform: uppercase;
            margin-top: 0;
            margin-bottom: 25px;
            font-weight: 700;
        }

        p {
            font-size: 14px;
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .btn-actiune {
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
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s;
        }

        .btn-actiune:hover {
            background-color: #005a8b;
        }

        .alerta-eroare {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            padding: 12px 15px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: left;
        }

        .select-plata {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 3px;
            outline: none;
            margin-bottom: 20px;
            background-color: #fff;
            color: #495057;
            transition: border-color 0.2s;
        }

        .select-plata:focus {
            border-color: #007cbd;
        }

        .text-pret {
            font-size: 18px;
            font-weight: bold;
            color: #007cbd;
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            border: 1px dashed #007cbd;
        }
    </style>
</head>
<body>

<div class="navbar">
    <a href="index.php" class="logo">Casa Sportului</a>
    <div class="optiuni-utilizator">
        <a href="index.php" title="Acasă"><i class="fas fa-home iconita-nav"></i></a>
    </div>
</div>

<div class="container">
    <div class="panou-checkout">

        <?php if ($mesaj_succes === true) { ?>
            <i class="fas fa-check-circle iconita-succes"></i>
            <h1>Comandă înregistrată!</h1>
            <p>
                Vă mulțumim pentru achiziție! Comanda dumneavoastră a fost înregistrată în sistem cu succes. <br>
                Un e-mail oficial cu factura și detaliile tranzacției a fost expediat direct în căsuța dumneavoastră poștală!
            </p>
            <a href="index.php" class="btn-actiune">Înapoi la magazin</a>

        <?php } else { ?>
            <i class="fas fa-shopping-bag iconita-asteptare"></i>
            <h1>Ești la un pas distanță!</h1>
            <p>
                Alege metoda de plată de mai jos și confirmă comanda.
            </p>

            <div class="text-pret">
                Total de plată: <?php echo number_format($total_afisare, 2); ?> RON
            </div>

            <?php if (!empty($eroare_stoc)) { ?>
                <div class="alerta-eroare">
                    <i class="fas fa-exclamation-triangle"></i> <?php echo $eroare_stoc; ?>
                </div>
                <a href="cos.php" class="btn-actiune" style="background-color: #212529;">← Înapoi la coș</a>
            <?php } else { ?>
                <form action="checkout.php" method="POST">
                    <label style="display: block; text-align: left; font-size: 12px; font-weight: bold; text-transform: uppercase; margin-bottom: 8px; color: #495057;">Selectează metoda de plată:</label>
                    <select name="metoda_plata" class="select-plata">
                        <option value="Ramburs">Ramburs (Plată în numerar la livrare)</option>
                        <option value="Card">Card Bancar (Plată securizată online)</option>
                    </select>

                    <button type="submit" name="plaseaza_comanda" class="btn-actiune">Confirm și Plasez Comanda</button>
                </form>
            <?php } ?>

        <?php } ?>

    </div>
</div>

</body>
</html>