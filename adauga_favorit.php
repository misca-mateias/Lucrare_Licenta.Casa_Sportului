<?php
include 'config.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id_produs = intval($_GET['id']);

    if (!isset($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = array();
    }

    $cheie_gasita = array_search($id_produs, $_SESSION['wishlist']);

    if ($cheie_gasita !== false) {

        unset($_SESSION['wishlist'][$cheie_gasita]);

        $_SESSION['wishlist'] = array_values($_SESSION['wishlist']);
    } else {

        $_SESSION['wishlist'][] = $id_produs;
    }
}

if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: index.php");
}
exit;
?>