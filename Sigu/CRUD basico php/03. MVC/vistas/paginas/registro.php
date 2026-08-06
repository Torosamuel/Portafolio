<div class="text-center">

	<h1>Registro</h1>

</div>

<div class="d-flex justify-content-center text-center">
	<form class="p-5 bg-light" method="post">
		<div class="form-group">
			<label for="nombre">Nombre:</label>

			<div class="input-group">

				<div class="input-group-prepend"><span class="input-group-text"><i class="fa-solid fa-user"></i></span></div>


				<input type="text" class="form-control" placeholder="Ingresa tu nombre" id="nombre" name="registroNombre">
			</div>

		</div>

		<div class="form-group">
			<label for="email">Correo electrónico:</label>

			<div class="input-group">
				<div class="input-group-prepend"><span class="input-group-text"><i class="fa-solid fa-envelope"></i></span></div>
				<input type="email" class="form-control" placeholder="Ingresa tu correo electrónico" id="email" name="registroEmail">

			</div>

		</div>

		<div class="form-group">
			<label for="pwd">Contraseña:</label>

			<div class="input-group">
				<div class="input-group-prepend"><span class="input-group-text"><i class="fa-solid fa-lock"></i></span>



				</div>
				<input type="password" class="form-control" placeholder="Ingresa tu contraseña" id="pwd" name="registroPassword">
			</div>
		</div>

		<?php 

		//FORMA EN QUE SE INSTACIA LA CLASE DE UN METODO NO ESTATICO

		// $registro = new ControladorFormulario();
		// $registro -> ctrRegistro();

		//FORMA EN QUE SE INSTANCIA LA CLASE DE UN METODO ESTATICO

		$registro = ControladorFormulario::ctrRegistro();

		if ($registro == "OK") {

			echo '<script>

		// si el navegador tiene informacion en su historico vamos a limpiar esa informacion.

			if (window.history.replaceState){

// 1 y 2 parametro nulo y que lo devuelva a donde estaba la URL.
				
			window.history.replaceState(null, null, window.location.href);	


			}

			</script>';
			
			echo '<div class="alert alert-success">El usuario ha sido registrado</div>';

		}

		 ?>

		<button type="submit" class="btn btn-primary">Enviar</button>

		

	</form>
</div>