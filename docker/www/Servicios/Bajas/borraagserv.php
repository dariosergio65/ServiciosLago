<?php
session_start();
if (!isset($_SESSION['ingresado'])){
	header("location: ../index.php");
	die();
}
$rutaf = $_SERVER['DOCUMENT_ROOT'] . '/Servicios/includes/funciones.php';
include ($rutaf);
$rutaindex = '/Servicios/index.php';
$usuario=$_SESSION['ingresado']; 

$pantalla = 'borraagserv0';//ojo al cambiar el nombre del archivo php

$r=comprobar($usuario,$pantalla);
if($r=='disabled'){
    header ("location: " . $rutaindex);
    die();
}

include ("../db.php");
include ("../includes/header.php");
$vuelta = '/Servicios/abmb/agente-servicio.php';
$regreso1 = '/Servicios/Buscar/detalleservicios.php?id=';
?>

<?php if (isset($_SESSION['message'])) { ?>

    <div class="alert alert-<?= $_SESSION['message_type'] ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['message'] ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

<?php } unset($_SESSION['message']); ?>

<?php

if (isset($_GET['agservid'])) {
    $id=$_GET['agservid'];
    $query="DELETE FROM agenteservicio where id = $id";
    $result=mysqli_query($conn,$query);

    if(!$result){
        die("No se pudo borrar el registro");
    }

    $_SESSION['message'] = 'Registro borrado';
    $_SESSION['message_type'] = 'danger';

    if (isset($_GET['flag1'])) {
        $idvuelta=$_GET['flag1'];
        $vuelve = $regreso1 . $idvuelta;
        // echo $vuelve . ' xxxx ' . $vuelta; die();
        //header($vuelve);
        echo '<meta http-equiv="refresh" content="0;url=' . $vuelve . '" />';
    }else{
        //header("location: /Servicios/abmb/agente-servicio.php");
        echo '<meta http-equiv="refresh" content="0;url=' . $vuelta . '" />';
    }
    //die();
}
?>

<?php 
$rutafooter = $_SERVER['DOCUMENT_ROOT'] . '/Servicios/includes/footer.php';
include ($rutafooter); 
?>
