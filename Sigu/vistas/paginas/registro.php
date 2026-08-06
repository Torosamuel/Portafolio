<head>
	
<link rel="stylesheet" href="http://localhost/cursophp/sigu/assets/CSS/CSSri.css">

</head>

<body>
	
<div class="titulo">
	
<h1>Regístrese</h1>

</div>
	
<div class="form-box">
		
<form action="">
	

<div class="titulitos"><label for="">Nombre y Apellido:</label></div>
<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-user"></i></span>
<input type="text" required>


</div>

<div class="titulitos"><label for="">Correo Electrónico:</label></div>
<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>	
<input type="email" required>


</div>

<div class="titulitos"><label for="">Cedula de identidad:</label></div>
<div class="inputbox">

<span class="input-group-text"><i class="fa-regular fa-address-card"></i></span>	
<input type="text" required>


</div>

<div class="titulitos"><label for="">Número celular:</label></div>
<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-mobile-screen-button"></i></span>	
<input type="telf" required>


</div>

<div class="titulitos"><label for="">Contraseña:</label></div>

<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-lock"></i></span>	
<input type="password" required>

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

<div class="div-button">
	
	<button type="submit" class="boton-enviar">Enviar</button>

</div>
	
</form>

</div>

</body>