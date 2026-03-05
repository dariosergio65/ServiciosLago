<?php



if (!session_status()){ session_start(); }

//session_start();

//session_destroy();

//echo "cargada";



//$db_host="localhost:3306";

//$db_nombre="task";

//$db_usuario="root";

//$db_contra="";



//$conn = mysqli_connect($db_host,$db_usuario,$db_contra,$db_nombre);





$db_host="localhost";

//$db_nombre="id21033861_proyecto";
$db_nombre="lagoelec_service";

//$db_usuario="id21033861_dario";
$db_usuario="lagoelec_dario";

//$db_contra="Tronic123$";
$db_contra="Tq63dsAm6No8";



$conn = mysqli_connect($db_host,$db_usuario,$db_contra,$db_nombre);



// esto es para los acentos y eñes

mysqli_query($conn,"SET NAMES 'utf8'");





?>