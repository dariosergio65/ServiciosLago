<?php //include ("db.php"); ?>
<?php date_default_timezone_set('America/Argentina/Buenos_Aires');
 //me da la hora argentina independiente del servidor ?>

<?php 	

include ("includes/header.php"); 

?>



<div class="container p-4 col-3">

	<div class="panel panel-primary">

		<div class="panel-heading text-center">

			<h2>INGRESO AL SISTEMA</h2>

		</div>



		<br><br><br><br>

		<div class="panel-body">

			<a href="login.php"><button class="btn btn-primary">Login</button></a>

		</div>

		<br>

		<!-- registro usuarios desde el menuadmin.php 

		<div class="panel-body">

			<a href="registrar-user.php"><button class="btn btn-primary">Registrar</button></a>

		</div>

		-->

	</div>

</div>





<?php include ("includes/footer.php"); ?>





