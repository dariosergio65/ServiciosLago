<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "Paso 1: OK<br>";

include 'db.php';
echo "Paso 2: db.php incluido<br>";

include 'includes/funciones.php';
echo "Paso 3: funciones.php incluido<br>";

$query = "SELECT * FROM accesos LIMIT 1";
$result = mysqli_query($conn, $query);
echo "Paso 4: Consulta ejecutada<br>";

if (!$result) {
    die("Error en consulta: " . mysqli_error($conn));
}

echo "Todo OK";
?>