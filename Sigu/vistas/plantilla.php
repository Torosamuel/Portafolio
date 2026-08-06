<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>SIGU UNEXCA</title>

	<link rel="stylesheet" href="http://localhost/cursophp/sigu/assets/CSS/CSSview.css">

	<!-- PARA ICONOS -->
	<script src="https://kit.fontawesome.com/b1b9db5116.js" crossorigin="anonymous"></script>

	<!-- LETRAS -->

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">


</head>

<header>

		<div class="logotipo"><H1>SIGU</H1></div>

		<div class="botonera">

			<div class="nav">
				
			<ul>

		<?php if (isset($_GET["pagina"])): ?>
		<?php if ($_GET["pagina"] == "estudiantes"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=estudiantes"><i class="fa-solid fa-user-graduate"></i> Estudiantes</a>
			</li>
			<?php else: ?>
				
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=estudiantes"><i class="fa-solid fa-user-graduate"></i> Estudiantes</a>
			</li>
			
		<?php endif ?>

		<?php if ($_GET["pagina"] == "profesores"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=profesores"><i class="fa-solid fa-chalkboard-user"></i> Profesores</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=profesores"><i class="fa-solid fa-chalkboard-user"></i> Profesores</a>
			</li>
			
		<?php endif ?>

				<?php if ($_GET["pagina"] == "unidadesC"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=unidadesC"><i class="fa-solid fa-clipboard-list"></i> Unidades Curriculares</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=unidadesC"><i class="fa-solid fa-clipboard-list"></i> Unidades Curriculares</a>
			</li>
			
		<?php endif ?>

			<?php if ($_GET["pagina"] == "pnf"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=pnf"><i class="fa-solid fa-book-open-reader"></i> PNF</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=pnf"><i class="fa-solid fa-book-open-reader"></i> PNF</a>
			</li>
			
		<?php endif ?>

		<?php if ($_GET["pagina"] == "configuracion"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=configuracion"><i class="fa-solid fa-gear"></i> Configuración</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=configuracion"><i class="fa-solid fa-gear"></i> Configuración</a>
			</li>
			
		<?php endif ?>

		
		<?php else: ?>
			<!-- GET: $_GET["variable"] Variables que se pasan como parametros Vía URL ( Tambien conocido como cadena de consulta a través de la URL) cuando es la primera variable se separa con ? las que siguen a continuacion se separan con & -->

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=estudiantes"><i class="fa-solid fa-user-graduate"></i> Estudiantes</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=profesores"><i class="fa-solid fa-chalkboard-user"></i> Profesores</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=unicadesC"><i class="fa-solid fa-clipboard-list"></i> Unidades Curriculares</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=pnf"><i class="fa-solid fa-book-open-reader"></i> PNF</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=configuracion"><i class="fa-solid fa-gear"></i> Configuración</a>
				</li>
				

		<?php endif ?>
	

		<!-- <li><a href="index.php?pagina=estudiantes"><i class="fa-solid fa-user-graduate"></i> Estudiantes</a></li>
		<li><a href="index.php?pagina=profesores"><i class="fa-solid fa-chalkboard-user"></i> Profesores</a></li>
		<li><a href="index.php?pagina=unicadesC"><i class="fa-solid fa-clipboard-list"></i> Unidades Curriculares</a></li>
		<li><a href="index.php?pagina=pnf"><i class="fa-solid fa-book-open-reader"></i> PNF</a></li>
		<li><a href="index.php?pagina=configuracion"><i class="fa-solid fa-gear"></i> Configuración</a></li> -->

		
			</ul>

			</div>
			
		<div class="login">
				
				<ul>

		<?php if (isset($_GET["pagina"])): ?>
		<?php if ($_GET["pagina"] == "ingreso"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=ingreso"><i class="fa-solid fa-user"></i> Ingrese</a>
			</li>
			<?php else: ?>
				
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=ingreso"><i class="fa-solid fa-user"></i> Ingrese</a>
			</li>
			
		<?php endif ?>

		<?php if ($_GET["pagina"] == "registro"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=registro"><i class="fa-solid fa-user-pen"></i> Regístrese</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=registro"><i class="fa-solid fa-user-pen"></i> Regístrese</a>
			</li>
			
		<?php endif ?>

		
		<?php else: ?>
			<!-- GET: $_GET["variable"] Variables que se pasan como parametros Vía URL ( Tambien conocido como cadena de consulta a través de la URL) cuando es la primera variable se separa con ? las que siguen a continuacion se separan con & -->

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=ingreso"><i class="fa-solid fa-user"></i> Ingrese</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=ingreso"><i class="fa-solid fa-user-pen"></i> Regístrese</a>
				</li>
				

		<?php endif ?>


				</ul>

			</div>

		</div>

	</header>

<body>

	

<!-- CONTENIDO -->

<div class="container-fluid">
	
	<div class="container py-5">

		<?php

//ISSET: isset() Determina si una variable esta definida y no es NULL

		if(isset($_GET["pagina"])){

		 if($_GET["pagina"] == "registro"||
			$_GET["pagina"] == "ingreso" ||
			$_GET["pagina"] == "estudiantes" ||
			$_GET["pagina"] == "profesores" ||
			$_GET["pagina"] == "unidadesC" ||
			$_GET["pagina"] == "pnf" ||
			$_GET["pagina"] == "configuracion" ||
			$_GET["pagina"] == "salir"){

		   include "paginas/".$_GET["pagina"].".php";

		}else{

			include "paginas/error404.php";
		}

	}else{

	include "paginas/registro.php";
}

		?>


		</div>
	</div>
	
</body>
</html>