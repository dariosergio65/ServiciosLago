<?php

session_start();

$rutaf = $_SERVER['DOCUMENT_ROOT'] . '/Servicios/includes/funciones.php';

include ($rutaf);

$cuenta=0;

if(isset($_POST['usuario'])){

    $miuser=htmlentities(addslashes($_POST['usuario']));

    $miclave=htmlentities(addslashes($_POST['clave']));

}else{

    die("Algo raro pasó :(");

}



//$menuadmin= 'https://proyectofull-cac.000webhostapp.com/Servicios/menuadmin.php';

//$menu= 'https://proyectofull-cac.000webhostapp.com/Servicios/menu.php';

//$login= 'https://proyectofull-cac.000webhostapp.com/Servicios/login.php';

$menuadmin= 'https://lagoelectromecanica.com/Servicios/menuadmin.php';

$menu= 'https://lagoelectromecanica.com/Servicios/menu.php';

$login= 'https://lagoelectromecanica.com/Servicios/login.php';


try{

    $base= new PDO("mysql:host=localhost; dbname=lagoelec_service", "lagoelec_dario", "Tq63dsAm6No8");
    //$base= new PDO("mysql:host=localhost; dbname=dbbbr8by9ewwt0", "uiedga6qbully");



    $base->setAttribute (PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $base->exec("SET CHARACTER SET utf8");

    $sql="SELECT * FROM usuarios WHERE User= :miuser";

    $resultado=$base->prepare($sql);

// stop2

    $resultado->bindValue(":miuser", $miuser); 



    $resultado->execute();



    while($registro = $resultado->fetch(PDO::FETCH_ASSOC)){

        if(password_verify($miclave, $registro['Clave'])){

            $categoria=$registro['id_categoria'];

            $cuenta++;

        }

    }



    $filas=$cuenta;



    if($filas != 0){ 

        $_SESSION['ingresado']=$miuser;

        useracceso($_SESSION['ingresado'],'ingreso');

        //header("location: autenticado.php");

        if($categoria==1){ // admin 

            //header("location: menuadmin.php");

            echo '<meta http-equiv="refresh" content="0;url=' . $menuadmin . '" />';

            die();

        }else{ // categorias personal e invitado

            //header("location: menu.php");

            echo '<meta http-equiv="refresh" content="0;url=' . $menu . '" />';

            die();

        }

    }

    else{

        $_SESSION['mensaje'] = "Debe ingresar un usuario y contraseña válidos.";

        $_SESSION['tipo_mensaje'] = "danger";

        //header("location: login.php");

        echo '<meta http-equiv="refresh" content="0;url=' . $login . '" />';

        die();

    }

}

catch(Exception $e){

    die("Error Servicios: " . $e->getMessage());

}



$resultado->closeCursor();



?>



<?php

//nclude ("footer.php")

?>