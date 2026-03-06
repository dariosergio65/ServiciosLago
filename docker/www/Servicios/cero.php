<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "1. Inicio<br>";

include 'db.php';
echo "2. db.php incluido<br>";

$query = "SHOW TABLES";
$result = mysqli_query($conn, $query);
echo "3. Consulta ejecutada<br>";

if ($result) {
    echo "4. Tablas encontradas:<br>";
    while ($row = mysqli_fetch_array($result)) {
        echo "- " . $row[0] . "<br>";
    }
} else {
    echo "4. Error en consulta: " . mysqli_error($conn) . "<br>";
}

echo "5. Fin del script";
?>