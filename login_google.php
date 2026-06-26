<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config.php';

$client_id     = '147503760659-bib9rj47a926tdld9o2325vcocklf8oq.apps.googleusercontent.com';
$client_secret = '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';
$redirect_uri  = 'http://localhost/casa_sportului/login_google.php';

if (isset($_GET['code'])) {
    $code = $_GET['code'];

    $url = 'https://oauth2.googleapis.com/token';
    $post_fields = [
        'code'          => $code,
        'client_id'     => $client_id,
        'client_secret' => $client_secret,
        'redirect_uri'  => $redirect_uri,
        'grant_type'    => 'authorization_code'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_fields));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);
    $access_token = $data['access_token'];
    $profile_url = 'https://www.googleapis.com/oauth2/v2/userinfo?access_token=' . $access_token;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $profile_url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $profile_response = curl_exec($ch);
    curl_close($ch);

    $user_info = json_decode($profile_response, true);

    if (isset($user_info['email'])) {
        $email = mysqli_real_escape_string($conexiune, $user_info['email']);
        $nume  = mysqli_real_escape_string($conexiune, $user_info['name']);

        $verificare = mysqli_query($conexiune, "SELECT * FROM utilizatori WHERE email = '$email'");

        if (mysqli_num_rows($verificare) > 0) {
            $date_cont = mysqli_fetch_assoc($verificare);
            $_SESSION['user_id']   = $date_cont['id'];
            $_SESSION['id']        = $date_cont['id'];
            $_SESSION['user_name'] = $date_cont['nume'];
            $_SESSION['nume']      = $date_cont['nume'];
            $rol_final = (!empty($date_cont['rol'])) ? $date_cont['rol'] : 'user';
            $_SESSION['user_rol']  = $rol_final;
            $_SESSION['rol']       = $rol_final;
        } else {
            $parola_generata = password_hash(rand(100000, 999999), PASSWORD_BCRYPT);
            $insert = mysqli_query($conexiune, "INSERT INTO utilizatori (nume, email, parola, rol, puncte_fidelitate) VALUES ('$nume', '$email', '$parola_generata', 'user', 0)");

            if ($insert) {
                $nou_id = mysqli_insert_id($conexiune);
                $_SESSION['user_id']   = $nou_id;
                $_SESSION['id']        = $nou_id;
                $_SESSION['user_name'] = $nume;
                $_SESSION['nume']      = $nume;
                $_SESSION['user_rol']  = 'user';
                $_SESSION['rol']       = 'user';
            }
        }

        header("Location: index.php");
        exit;
    }
}

header("Location: login.php");
exit;
?>