<?php 


session_start()

 ?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>SISGU UNEXCA</title>

	<link rel="stylesheet" href="assets/CSS/CSSheaderBienvenida.css">

	<!-- PARA ICONOS -->
	<script src="https://kit.fontawesome.com/b1b9db5116.js" crossorigin="anonymous"></script>

	<!-- LETRAS -->

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">

	<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"> -->


</head>


<body>

	

<!-- CONTENIDO -->

<div class="container-fluid">
	
	<div class="container py-5">

		<?php

//ISSET: isset() Determina si una variable esta definida y no es NULL

		if(isset($_GET["pagina"])){

		 if($_GET["pagina"] == "inicio"||
		 	$_GET["pagina"] == "registro"||
			$_GET["pagina"] == "ingreso" ||
			$_GET["pagina"] == "estudiantes" ||
			$_GET["pagina"] == "profesores" ||
			$_GET["pagina"] == "unidadesC" ||
			$_GET["pagina"] == "pnf" ||
			$_GET["pagina"] == "configuracion" ||
			$_GET["pagina"] == "cont1" ||
			$_GET["pagina"] == "cont2" ||
			$_GET["pagina"] == "cont3" ||
			$_GET["pagina"] == "cont4" ||
			$_GET["pagina"] == "cont5" ||
			$_GET["pagina"] == "perfil" ||
			$_GET["pagina"] == "cajita2" ||
			$_GET["pagina"] == "cajita3" ||
			$_GET["pagina"] == "bloke1" ||
			$_GET["pagina"] == "bloke2" ||
			$_GET["pagina"] == "bloke3" ||
			$_GET["pagina"] == "bloke4" ||
			$_GET["pagina"] == "bloke5" ||
			$_GET["pagina"] == "bloke6" ||
			$_GET["pagina"] == "estudios" ||
			$_GET["pagina"] == "inscripcion" ||
			$_GET["pagina"] == "trabajo" ||
			$_GET["pagina"] == "administrador" ||
			$_GET["pagina"] == "lista" ||
			$_GET["pagina"] == "salir"){

		   include "paginas/".$_GET["pagina"].".php";

		}else{

			include "paginas/error404.php";
		}

	}else{

	include "paginas/ingreso.php";
}

		?>


		</div>
	</div>
	
</body>
</html>