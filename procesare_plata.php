<?php
include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/Exception.php';
require 'phpmailer/PHPMailer.php';
require 'phpmailer/SMTP.php';

if (!isset($_SESSION['date_comanda_temporara']) || !isset($_SESSION['user_id'])) {
    header("Location: cos.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$date_comanda = $_SESSION['date_comanda_temporara'];
$total_final = $date_comanda['total'];
$mesaj_eroare = "";

if (isset($_POST['trimite_plata'])) {
    $numar_card = str_replace(' ', '', $_POST['numar_card']);
    $titular = mysqli_real_escape_string($conexiune, $_POST['titular']);
    $cvv = $_POST['cvv'];

    if (strlen($numar_card) !== 16) {
        $mesaj_eroare = "Numărul cardului este invalid! Trebuie să aibă exact 16 cifre.";
    } elseif (strlen($cvv) !== 3) {
        $mesaj_eroare = "Codul de securitate CVV este invalid! (3 cifre pe spatele cardului).";
    } else {

        $nume_real_client = $date_comanda['nume_client'];
        $adresa_client = $date_comanda['contact_client'];
        $puncte_noi_generate = $date_comanda['puncte_noi'];
        $produse_comanda = $date_comanda['produse'];

        $sql_comanda = "INSERT INTO comenzi (user_id, nume_client, contact_client, total, metoda_plata, status, data_comenzii) 
                        VALUES ('$user_id', '$nume_real_client', '$adresa_client', '$total_final', 'Card Bancar', 'Platita', NOW())";
        mysqli_query($conexiune, $sql_comanda);
        $id_comanda_noua = mysqli_insert_id($conexiune);

        foreach ($produse_comanda as $articol) {
            $id_articol = $articol['id'];
            $cant = $articol['cantitate_comanda'];
            $pret_fix = $articol['pret'];

            $sql_detaliu = "INSERT INTO detalii_comenzi (comanda_id, produs_id, cantitate, pret_unitar) 
                            VALUES ('$id_comanda_noua', '$id_articol', '$cant', '$pret_fix')";
            mysqli_query($conexiune, $sql_detaliu);

            $sql_scade_stoc = "UPDATE produse SET stoc = stoc - $cant WHERE id = '$id_articol'";
            mysqli_query($conexiune, $sql_scade_stoc);

            // ACTUALIZARE COLOANĂ VÂNZĂRI PENTRU TOP GRAFIC CHART.JS
            $sql_creste_vanzari = "UPDATE produse SET vanzari = vanzari + $cant WHERE id = '$id_articol'";
            mysqli_query($conexiune, $sql_creste_vanzari);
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
                $mail->Subject = "Confirmare Plată Online Comandă #" . $id_comanda_noua . " - Casa Sportului";

                $mail->Body    = "
                    <div style='font-family: Arial, sans-serif; color: #212529; max-width: 600px; margin: 0 auto; border: 1px solid #dee2e6; padding: 30px; border-radius: 4px;'>
                        <h2 style='color: #28a745; border-bottom: 2px solid #28a745; padding-bottom: 10px; text-transform: uppercase;'>Plată confirmată cu succes!</h2>
                        <p>Salut, <strong>" . htmlspecialchars($nume_real_client) . "</strong>,</p>
                        <p>Tranzacția online a fost aprobată. Comanda ta a fost înregistrată cu succes în sistemul magazinului online <strong>Casa Sportului</strong>.</p>
                        <table style='width: 100%; border-collapse: collapse; margin: 20px 0;'>
                            <tr style='background-color: #f8f9fa;'>
                                <td style='padding: 10px; border: 1px solid #dee2e6;'><strong>Număr Comandă:</strong></td>
                                <td style='padding: 10px; border: 1px solid #dee2e6;'>#" . $id_comanda_noua . "</td>
                            </tr>
                            <tr>
                                <td style='padding: 10px; border: 1px solid #dee2e6;'><strong>Metodă Plată:</strong></td>
                                <td style='padding: 10px; border: 1px solid #dee2e6; color: #28a745; font-weight: bold;'>Card Bancar Online (Tranzacție Securizată)</td>
                            </tr>
                            <tr style='background-color: #f8f9fa;'>
                                <td style='padding: 10px; border: 1px solid #dee2e6;'><strong>Total Decontat:</strong></td>
                                <td style='padding: 10px; border: 1px solid #dee2e6; color: #007cbd; font-weight: bold;'>" . number_format($total_final, 2) . " RON</td>
                            </tr>
                            <tr>
                                <td style='padding: 10px; border: 1px solid #dee2e6;'><strong>Puncte acumulate:</strong></td>
                                <td style='padding: 10px; border: 1px solid #dee2e6; color: #28a745; font-weight: bold;'>+" . $puncte_noi_generate . " puncte</td>
                            </tr>
                        </table>
                        <p style='font-size: 13px; color: #6c757d; font-style: italic; margin-top: 30px;'>Tranzacția securizată a fost finalizată. Vă mulțumim și vă dorim o zi plină de energie!</p>
                    </div>
                ";

                $mail->send();
            } catch (Exception $e) {
            }
        }

        unset($_SESSION['cos']);
        unset($_SESSION['puncte_folosite']);
        unset($_SESSION['date_comanda_temporara']);

        header("Location: profil.php?plata_succes=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Procesare Plată Securizată - Casa Sportului</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card-plata {
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            border-top: 4px solid #007cbd;
        }

        .logo-banci {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
            font-size: 28px;
            color: #6c757d;
        }

        .suma {
            font-size: 22px;
            font-weight: bold;
            color: #007cbd;
            margin-bottom: 25px;
            background: #eef7fc;
            padding: 10px;
            border-radius: 4px;
        }

        .grup-camp {
            display: flex;
            flex-direction: column;
            text-align: left;
            margin-bottom: 15px;
        }

        label {
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            color: #495057;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 11px;
            font-size: 14px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            outline: none;
        }

        input:focus {
            border-color: #007cbd;
        }

        .grila-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            width: 100%;
        }

        .btn-plateste {
            background-color: #28a745;
            color: white;
            border: none;
            width: 100%;
            padding: 13px;
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 15px;
            transition: background-color 0.2s;
        }

        .btn-plateste:hover {
            background-color: #218838;
        }

        .alerta {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 15px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #f5c6cb;
        }

        #ecran-incarcare {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #007cbd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>

<div id="ecran-incarcare">
    <div class="spinner"></div>
    <p style="margin-top: 20px; font-weight: bold; color: #0f1c2d; font-size: 16px;">Se verifică datele și se procesează plata securizată...</p>
    <p style="font-size: 12px; color: #6c757d;">Vă rugăm să nu închideți această fereastră.</p>
</div>

<div class="card-plata">
    <h2 style="margin: 0 0 10px 0; font-size: 16px; color: #0f1c2d; text-transform: uppercase; letter-spacing: 0.5px;">Tranzacție Online Securizată</h2>
    <div class="logo-banci">
        <i class="fab fa-cc-visa" style="color: #1a1f71;"></i>
        <i class="fab fa-cc-mastercard" style="color: #eb001b;"></i>
        <i class="fas fa-user-lock" style="color: #28a745;" title="Conexiune criptată SSL 256 biți"></i>
    </div>

    <div class="suma"><?php echo number_format($total_final, 2); ?> RON</div>

    <?php if (!empty($mesaj_eroare)) { ?>
        <div class="alerta"><i class="fas fa-exclamation-circle"></i> <?php echo $mesaj_eroare; ?></div>
    <?php } ?>

    <form action="procesare_plata.php" method="POST" onsubmit="arataProcesare()">
        <div class="grup-camp">
            <label>Nume Titular Card</label>
            <input type="text" name="titular" required placeholder="ex: MATEI MATEI" autocomplete="off" style="text-transform: uppercase;">
        </div>

        <div class="grup-camp">
            <label>Număr Card (16 Cifre)</label>
            <input type="text" name="numar_card" maxlength="16" required placeholder="4111222233334444" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>

        <div class="grila-card">
            <div class="grup-camp">
                <label>Expiră (MM/YY)</label>
                <input type="text" maxlength="5" required placeholder="12/29" autocomplete="off">
            </div>
            <div class="grup-camp">
                <label>Cod CVV / CVC</label>
                <input type="password" name="cvv" maxlength="3" required placeholder="•••" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            </div>
        </div>

        <button type="submit" name="trimite_plata" class="btn-plateste">Autorizează Plată</button>
    </form>
</div>

<script>
    function arataProcesare() {
        document.getElementById('ecran-incarcare').style.display = 'flex';
    }
</script>
</body>
</html>