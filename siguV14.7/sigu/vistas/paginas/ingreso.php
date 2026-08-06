<head>
	
<link rel="stylesheet" href="assets/CSS/CSSri.css">

</head>

<body>
	
<div class="titulo">
	
<h1>SISTEMA DE GESTIÓN UNIVERSITARIO</h1>

</div>
	
<div class="form-box">
		
<form method="post">

<!-- EMAIL -->
	
<div style="text-align: center; font-size: 40px; margin-bottom: 10px; " ><span class="input-group-text">SISGU</span></div>


<div class="titulitos"><label for="nombre">Usuario:</label></div>
<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-user"></i></span>	
<input type="text" placeholder=" Nombre de usuario" id="nombre" name="ingresoNombre" required>

</div>


<!-- contraseña o password ya paresco gringo XD -->


<div class="titulitos"><label for="password">Contraseña:</label></div>

<div class="inputbox">

<span class="input-group-text"><i class="fa-solid fa-lock"></i></span>	
<input type="password" placeholder=" Ingresar contraseña" id="pwd" name="ingresoPassword" required>

</div>



<div style="text-align: left;">

	
<div class="titulitos"><a style="font-size: 12px; text-decoration: none; color: white; margin-left: 15px; opacity: 90%;" href="#">¿Olvidé mi contraseña?</a></div>

</div>


<?php 

		//FORMA EN QUE SE INSTACIA LA CLASE DE UN METODO NO ESTATICO

		// $registro = new ControladorFormulario();
		// $registro -> ctrRegistro();

		//FORMA EN QUE SE INSTANCIA LA CLASE DE UN METODO ESTATICO

		$ingreso = new ControladorFormulario();
		$ingreso -> ctrIngreso();



?>



<div  class="div-button">
	
	<button style="width: 100px; " type="submit" class="boton-enviar">Iniciar sesión</button>

</div>

<div style="border-bottom: 1px solid black; width: 150px; text-align: center; margin: auto; margin-top: 20px; opacity: 30%; "></div>

<div style="margin-left: 30px; margin-top: 20px; ">

<!-- 	no podemos dejar que se registren solos
<div class="titulitos"><a style="font-size: 12px; text-decoration: none; color: white; opacity: 90%;" href="index.php?pagina=registro">No tengo cuenta</a></div>

</div> -->
	
</form>

</div>

</body>