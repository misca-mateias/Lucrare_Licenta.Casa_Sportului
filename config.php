<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$server = "localhost";
$utilizator_db = "root";
$parola_db = "";
$baza_date = "casa_sportului";

$conexiune = mysqli_connect($server, $utilizator_db, $parola_db, $baza_date);

if (!$conexiune) {
    die("Eroare la conectarea magazinului: " . mysqli_connect_error());
}
mysqli_set_charset($conexiune, "utf8mb4");
?>