<?php
include 'config.php';

$id_produs = 0;
$cantitate = 0;
$vine_din_get = false;

if (isset($_POST['id_produs']) && isset($_POST['cantitate'])) {
    $id_produs = intval($_POST['id_produs']);
    $cantitate = intval($_POST['cantitate']);
}
elseif (isset($_GET['id'])) {
    $id_produs = intval($_GET['id']);
    $cantitate = 1;
    $vine_din_get = true;
}

if ($id_produs > 0 && $cantitate > 0) {
    if (!isset($_SESSION['cos'])) {
        $_SESSION['cos'] = array();
    }

    if (isset($_SESSION['cos'][$id_produs])) {
        $_SESSION['cos'][$id_produs] += $cantitate;
    } else {
        $_SESSION['cos'][$id_produs] = $cantitate;
    }
}

if ($vine_din_get) {

    header("Location: index.php");
} else {

    header("Location: cos.php");
}
exit;
?>