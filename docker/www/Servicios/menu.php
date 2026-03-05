<?php
    session_start();
    if (!isset($_SESSION['ingresado'])){
        header("location: index.php");
        die();
    }
$rutaf = $_SERVER['DOCUMENT_ROOT'] . '/Servicios/includes/funciones.php';
include ($rutaf);
$rutaindex = '/Servicios/index.php';
$usuario=$_SESSION['ingresado']; 

$pantalla = 'menu0';//ojo al cambiar nombre del archivo php

$r=comprobar($usuario,$pantalla);
if($r=='disabled'){
    header ("location: " . $rutaindex);
    die();
}
?>
<?php
include ("includes/header.php");

for ($i=1; $i<19; $i++){
    $pantalla= 'menu' . $i;
    $r=(comprobar($usuario,$pantalla)=='enabled') ? 'enabled' : 'disabled';

    $btn[$i]=$r;
}

$rtablero = '/Servicios/Buscar/tablero.php';
$rcargaop = '/Servicios/Altas/altaop.php';
$rprogramados = '/Servicios/Consultas/programados.php';
$rcargaservi = '/Servicios/Altas/altaservicio.php';
$rcargatrans = '/Servicios/abmb/transporte.php';
$rabmven = '/Servicios/abmb/vendedores.php';
$rabmest = '/Servicios/abmb/estados.php';
$rabmpers = '/Servicios/abmb/agentes.php';
$rabmop = '/Servicios/abmb/abmop.php';
$rabmclientes = '/Servicios/abmb/clientes.php';
$ragserv = '/Servicios/abmb/agente-servicio.php';
$rcantservi = '/Servicios/Consultas/cantservicios.php';
$rinternos = '/Servicios/Consultas/internos.php';
$ringe = '/Servicios/Consultas/inge.php';
$rdespachar = '/Servicios/Consultas/despachar.php';
$rceldas1 = '/Servicios/Costos/menuequipos.php';
$radmin = '/Servicios/menuadmin.php';
$rcostoservicio = '/Servicios/Altas/altacostoservi.php';

if (isset($_POST['tablero'])){
    //header ("location: Buscar/tablero.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rtablero . '" />';
}elseif (isset($_POST['cargaop'])){
    //header ("location: Altas/altaop.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rcargaop . '" />';
}elseif (isset($_POST['programados'])){
    //header ("location: Consultas/programados.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rprogramados . '" />';
}elseif (isset($_POST['cargaservi'])){
    //header ("location: Altas/altaservicio.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rcargaservi . '" />';
}elseif (isset($_POST['cargatrans'])){
    //header ("location: abmb/transporte.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rcargatrans . '" />';
}elseif (isset($_POST['abmven'])){
    //header ("location: abmb/vendedores.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rabmven . '" />';
}elseif (isset($_POST['abmest'])){
    //header ("location: abmb/estados.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rabmest . '" />';
}elseif (isset($_POST['abmpers'])){
    //header ("location: abmb/agentes.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rabmpers . '" />';
}elseif (isset($_POST['abmop'])){
    //header ("location: abmb/abmop.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rabmop . '" />';
}elseif (isset($_POST['abmclientes'])){
    //header ("location: abmb/clientes.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rabmclientes . '" />';
}elseif (isset($_POST['ag-serv'])){
    //header ("location: abmb/agente-servicio.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $ragserv . '" />';
}elseif (isset($_POST['cantservi'])){
    //header ("location: Consultas/cantservicios.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rcantservi . '" />';
}elseif (isset($_POST['internos'])){
    //header ("location: Consultas/internos.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rinternos . '" />';
}elseif (isset($_POST['inge'])){
    //header ("location: Consultas/inge.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $ringe . '" />';
}elseif (isset($_POST['despachar'])){
    //header ("location: Consultas/despachar.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rdespachar . '" />';
}elseif (isset($_POST['costoservicio'])){
    //header ("location: Consultas/Altas/altacostoservi.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rcostoservicio. '" />';
}elseif (isset($_POST['celdas1'])){
    //header ("location: Costos/Celda-PG-Entrada.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $rceldas1 . '" />';
}elseif (isset($_POST['admin'])){
    //header ("location: menuadmin.php");
    echo '<meta http-equiv="refresh" content="0;url=' . $radmin . '" />';
}

?>
<div class="container p-4">
    <div class="row">
        <div class="col-md-10 mx-auto">
            <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
                <table class="table table-bordered">
                    <thead class="thead-cel" style="text-align:center"> 
                        <tr>
                            <th>ABM</th>
                            <th>PRINCIPALES</th>
                            <th>CONSULTAS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="cargatrans" <?php echo $btn[1]; ?> >
                                    TRANSPORTE
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="tablero" <?php echo $btn[7]; ?>>
                                    SERVICIOS <i class="fas fa-tools"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                        <button class="btn btn-success" name="programados" <?php echo $btn[13]; ?> >
                                        Servicios Programados
                                        </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="abmven" <?php echo $btn[2]; ?>>
                                    VENDEDORES
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="cargaop" <?php echo $btn[8]; ?>>
                                    CARGAR OP
                                    </button>
                                </div>
                            </td>
                            
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="cantservi" <?php echo $btn[14]; ?>>
                                        Cantidad de servicios
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                <button class="btn btn-success" name="abmest" <?php echo $btn[3]; ?>>
                                    ESTADOS
                                </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="cargaservi" <?php echo $btn[9]; ?>>
                                    CARGAR SERVICIO
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                        <button class="btn btn-success" name="despachar" <?php echo $btn[15]; ?> >
                                        Para Despacho <i class="far fa-clock"></i>
                                        </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                <button class="btn btn-success" name="abmpers" <?php echo $btn[4]; ?>>
                                    PERSONAL
                                </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                        <button class="btn btn-success" name="abmop" <?php echo $btn[10]; ?>>
                                        ABM OP
                                        </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                        <button class="btn btn-success" name="inge" <?php echo $btn[16]; ?> >
                                        INGENIERIA
                                        </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="abmclientes" <?php echo $btn[5]; ?>>
                                        CLIENTES
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="costoservicio" <?php echo $btn[11]; ?> >
                                    COTIZAR SERVICIO
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                        <button class="btn btn-success" name="celdas1" <?php echo $btn[17]; ?> >
                                        CELDAS
                                        </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>
                            <div class="form-group">
                                <button class="btn btn-success" name="ag-serv" <?php echo $btn[6]; ?>>
                                Agente-Servicio
                                </button>
                            </div>
                            
                            </td>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-danger" name="admin" <?php echo $btn[12]; ?>>
                                    ADMINISTRACION
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <button class="btn btn-success" name="internos" <?php echo $btn[18]; ?>>
                                    INTERNOS LAGO <i class="fas fa-phone"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        </div>
    </div>
</div>

<?php
include ("includes/footer.php");
?>
