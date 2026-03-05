<?php
session_start();

$rutaf = $_SERVER['DOCUMENT_ROOT'] . '/Servicios/includes/funciones.php';
include($rutaf);

// ============================================
// DETECCIÓN DE ENTORNO (LOCAL vs PRODUCCIÓN)
// ============================================
$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost:8085', '127.0.0.1:8085']);

if ($isLocal) {
    // ---------- MODO LOCAL (DOCKER) ----------
    $host = 'db';
    $user = 'lagoelec_dario';
    $pass = 'Tq63dsAm6No8';
    $db   = 'lagoelec_service';
    $base_url = 'http://localhost:8085';
} else {
    // ---------- MODO PRODUCCIÓN (lagoelectromecanica.com) ----------
    $host = 'localhost';
    $user = 'lagoelec_dario';        // tu usuario real
    $pass = 'Tq63dsAm6No8';    // ? cambiá por la del servidor
    $db   = 'lagoelec_service';       // o el nombre real de la BD
    $base_url = 'https://lagoelectromecanica.com';
}

// ============================================
// URLs SEGÚN ENTORNO
// ============================================
$menuadmin = $base_url . '/Servicios/menuadmin.php';
$menu      = $base_url . '/Servicios/menu.php';
$login     = $base_url . '/Servicios/login.php';

// ============================================
// VALIDACIÓN DE DATOS DEL FORMULARIO
// ============================================
$cuenta = 0;

if (isset($_POST['usuario'], $_POST['clave'])) {
    $miuser  = htmlentities(addslashes($_POST['usuario']));
    $miclave = $_POST['clave'];  // No aplicar htmlentities a la clave
} else {
    die("Algo raro pasó :(");
}

// ============================================
// CONEXIÓN A LA BASE DE DATOS
// ============================================
try {
    $base = new PDO("mysql:host=$host;dbname=$db;charset=latin1", $user, $pass);
    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Buscar usuario
    $sql = "SELECT * FROM usuarios WHERE User = :miuser";
    $resultado = $base->prepare($sql);
    $resultado->bindValue(":miuser", $miuser);
    $resultado->execute();

    while ($registro = $resultado->fetch(PDO::FETCH_ASSOC)) {
        if (password_verify($miclave, $registro['Clave'])) {
            $categoria = $registro['id_categoria'];
            $cuenta++;
        }
    }

    if ($cuenta != 0) {
        $_SESSION['ingresado'] = $miuser;
        useracceso($_SESSION['ingresado'], 'ingreso');

        if ($categoria == 1) {
            //echo '<meta http-equiv="refresh" content="0;url=' . $menuadmin . '" />';
            header("Location: " . $menuadmin);
        } else {
            //echo '<meta http-equiv="refresh" content="0;url=' . $menu . '" />';
            header("Location: " . $menu);
        }
        die();
    } else {
        $_SESSION['mensaje'] = "Debe ingresar un usuario y contraseña válidos.";
        $_SESSION['tipo_mensaje'] = "danger";
        //echo '<meta http-equiv="refresh" content="0;url=' . $login . '" />';
        header("Location: " . $login);
        die();
    }
} catch (Exception $e) {
    die("Error Servicios: " . $e->getMessage());
}

$resultado->closeCursor();
?>