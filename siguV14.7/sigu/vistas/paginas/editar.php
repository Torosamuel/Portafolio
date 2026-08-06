<link rel="stylesheet" href="assets/CSS/CSSeditar.css">

<div class="text-center">
	<h1>Editando usuario</h1>
</div>

<?php 

if(isset($_GET["id"])){

	$item = "id";
	$valor = $_GET["id"];

	$usuario = ControladorFormularios::ctrSeleccionarRegistros($item, $valor);



}



 ?>

<div class="formularioContainer">
	<form method="post">

		<div class="form-group">

			

			<div class="titulitos"><label for="password">Contraseña:</label></div>

			<div class="inputbox">

			<span class="input-group-text"><i class="fa-solid fa-user"></i></span>	
			<input type="text" value="<?php echo $usuario["nombre"]; ?>" placeholder="Escriba su nombre" id="nombre" name="actualizarNombre">

			</div>

				


				
		</div>

		<div class="form-group">

			<div class="input-group">
				<div class="input-group-prepend"><span class="input-group-text"><i class="fa-solid fa-envelope"></i></span></div>
				<input type="email" class="form-control" value="<?php echo $usuario["email"]; ?>" placeholder="Escriba su email" id="email" name="actualizarEmail">

			</div>

		</div>

		<div class="form-group">

			<div class="input-group">
				<span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
				<input type="password" class="form-control" placeholder="Escriba su contraseña" id="pwd" name="actualizarPassword">

				<input type="hidden" name="passwordActual" value="<?php echo $usuario["password"]; ?>">

				<input type="hidden" name="idUsuario" value="<?php echo $usuario["id"]; ?>">
			</div>
		</div>

<?php 

	$actualizar = ControladorFormularios::ctrActualizarRegistro();

if ($actualizar == "ok") {
					
					echo '<script>

		if(window.history.replaceState){
	
			window.history.replaceState(null, null, window.location.href);	


			}

			</script>';
			
			echo '<div class="alert alert-success">El usuario ha sido actualizado</div>

			<script>

			setTimeout(function(){

	window.location = "index.php?pagina=inicio";



			},1500);

			</script>';



				}

 ?>

		<button type="submit" class="btn btn-primary">Actualizar</button>

	</form>
</div>