<head>
	
<link rel="stylesheet" href="http://localhost/cursophp/sigu/assets/CSS/CSSri.css">

</head>

<body>
	
<div class="titulo">
	
<h1>Inicie sesión</h1>

</div>
	
<div class="form-box">
		
<form action="">
	
<div style="text-align: center; font-size: 40px; margin-bottom: 10px;" ><span class="input-group-text"><i class="fa-solid fa-user"></i></span></div>


<div class="titulitos"><label for="">Correo Electrónico:</label></div>
<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>	
<input type="email" required>

</div>

<div class="titulitos"><label for="">Contraseña:</label></div>

<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-lock"></i></span>	
<input type="password" required>

</div>



<div style="text-align: left;">

	
<div class="titulitos"><a style="font-size: 12px; text-decoration: none; color: white; margin-left: 15px; opacity: 90%;" href="#">¿Olvidé mi contraseña?</a></div>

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

<div  class="div-button">
	
	<button style="width: 100px; " type="submit" class="boton-enviar">Iniciar sesión</button>

</div>

<div style="border-bottom: 1px solid black; width: 150px; text-align: center; margin: auto; margin-top: 20px; opacity: 30%; "></div>

<div style="margin-left: 30px; margin-top: 20px; ">

	
<div class="titulitos"><a style="font-size: 12px; text-decoration: none; color: white; opacity: 90%;" href="index.php?pagina=registro">No tengo cuenta</a></div>

</div>
	
</form>

</div>

</body>