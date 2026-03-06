<?php
error_log("=== INICIO test_accesos.php ===");

try {
    error_log("Paso 1: Incluyendo db.php");
    include $_SERVER['DOCUMENT_ROOT'] . '/Servicios/db.php';
    error_log("Paso 2: db.php incluido OK");

    error_log("Paso 3: Consultando...");
    $query = "SELECT 1";
    $result = mysqli_query($conn, $query);
    error_log("Paso 4: Consulta ejecutada");

    error_log("Paso 5: Fin OK");
} catch (Throwable $e) {
    error_log("EXCEPCIÓN: " . $e->getMessage());
}

error_log("=== FIN test_accesos.php ===");
echo "OK<br>";
var_dump(error_get_last());
?>