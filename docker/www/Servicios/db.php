<?php
if (!session_status()) {
    session_start();
}

// ============================================
// DETECCIÓN DE ENTORNO (LOCAL vs PRODUCCIÓN)
// ============================================
$isLocal = in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost:8085', '127.0.0.1:8085']);

if ($isLocal) {
    // ---------- MODO LOCAL (DOCKER) ----------
    $db_host = 'db';                       // nombre del servicio MySQL
    $db_nombre = 'lagoelec_service';
    $db_usuario = 'lagoelec_dario';
    $db_contra = 'Tq63dsAm6No8';
} else {
    // ---------- MODO PRODUCCIÓN (lagoelectromecanica.com) ----------
    $db_host = 'localhost';                 // o el host que uses en el servidor
    $db_nombre = 'lagoelec_service';         // nombre real de la BD
    $db_usuario = 'lagoelec_dario';          // usuario real
    $db_contra = 'Tq63dsAm6No8';       // ? cambiá por la del servidor
}

// ============================================
// CONEXIÓN CON MYSQLI
// ============================================
$conn = mysqli_connect($db_host, $db_usuario, $db_contra, $db_nombre);

if (!$conn) {
    die("Error de conexión: " . mysqli_connect_error());
}

// Para acentos y eñes (coherente con el servidor)
mysqli_query($conn, "SET NAMES 'latin1'");

// Para verificar (opcional, comentar en producción)
// echo "Conectado a $db_nombre como $db_usuario";
?>