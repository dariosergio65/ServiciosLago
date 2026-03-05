<?php
session_start();
if (!isset($_SESSION['ingresado'])){
    header("location: ../index.php");
    die("no ingresado");
}

echo "Línea 7 OK<br>";

include $_SERVER['DOCUMENT_ROOT'] . '/Servicios/includes/funciones.php';
echo "funciones.php incluido OK<br>";

include $_SERVER['DOCUMENT_ROOT'] . '/Servicios/db.php';
echo "db.php incluido OK<br>";

include $_SERVER['DOCUMENT_ROOT'] . '/Servicios/includes/header.php';
echo "header.php incluido OK<br>";

echo "Fin del script";
die();
?>