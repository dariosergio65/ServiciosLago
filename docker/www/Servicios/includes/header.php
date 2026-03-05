<?php
// ============================================
// 1. PRIMERO: TODO EL PHP (HEADERS Y LÓGICA)
// ============================================

// Forzar charset UTF-8 (DEBE IR ANTES DE CUALQUIER HTML)
header('Content-Type: text/html; charset=UTF-8');

// Detectar entorno
$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost:8085', '127.0.0.1:8085']);

if ($isLocal) {
    $base_url = 'http://localhost:8085';
} else {
    $base_url = 'https://lagoelectromecanica.com';
}

// Lógica de usuario
if (isset($_SESSION['ingresado'])) {
    $usuario = $_SESSION['ingresado'];
}

if (isset($usuario)) {
    $rutadb = $_SERVER['DOCUMENT_ROOT'] . '/Servicios/db.php';
    include($rutadb);
    $query = "SELECT Nombre FROM usuarios WHERE User = '$usuario'";
    $result_tasks = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_array($result_tasks)) {
        $nombre = $row['Nombre'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SERVICIOS LAGO</title>
    <!-- BOOTSTRAP 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <!-- FONT AWESOME 5 -->
    <script src="https://kit.fontawesome.com/7c61217b20.js" crossorigin="anonymous"></script>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a href="<?= $base_url ?>/Servicios/menu.php" class="navbar-brand" style="color:yellow;">MENU PRINCIPAL</a>
        <h5 style="color:YELLOW;">SERVICIOS LAGO</h5>

        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdown1" data-toggle="dropdown">
                <?php if (isset($nombre)) echo ' ' . $nombre; ?>
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="<?= $base_url ?>/Servicios/Modif/cambiaclave.php">Cambiar clave</a>
                <a class="dropdown-item" href="<?= $base_url ?>/Servicios/cierre.php" style="color:red;">Cerrar Sesión</a>
            </div>
        </div>
    </div>
</nav>

<style type="text/css">
    .container {
        text-align: center;
    }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgb(237,245,245);
    }
    .table-hover tbody tr:hover {
        background-color: rgba(142,200,80, 0.7);
        color: rgb(0,0,0);
    }
    .thead-cel {
        background-color: rgb(0, 150, 200);
        color: black;
    }
    .thead-dario {
        background-color: rgb(125, 150, 75);
        color: black;
    }
</style>