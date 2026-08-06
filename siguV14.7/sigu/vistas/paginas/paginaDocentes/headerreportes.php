
	


	<link rel="stylesheet" href="assets/CSS/CSSview.css">

	<!-- PARA ICONOS -->
	<script src="https://kit.fontawesome.com/b1b9db5116.js" crossorigin="anonymous"></script>

	<!-- LETRAS -->

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">

	<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"> -->


</head>

<header>

		<div class="logotipo"><a href=""><img src="https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_Unexca_Positivo.jpg" style="width: 90px;"></a><H1>SISGU</H1></div>

		<div class="botonera">

			<div class="nav">
				
			<ul>
				
				<?php if (isset($_GET["pagina"])): ?>

			<?php if ($_GET["pagina"] == "cont1"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=cont1"> Constancia de Trabajo</a>
			</li>
			<?php else: ?>
				
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=cont1"> Constancia de Trabajo</a>
			</li>
			
		<?php endif ?>


				<?php if ($_GET["pagina"] == "cont2"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=cont2"> Constancia de Pago</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=cont2"> Constancia de Pago</a>
			</li>
			
		<?php endif ?>

			<?php if ($_GET["pagina"] == "cont3"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=cont3"> Constancia de Nomina</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=cont3"> Constancia de Nomina</a>
			</li>
			
		<?php endif ?>

		<?php if ($_GET["pagina"] == "cont4"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=cont4"> Horario</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=cont4"> Horario</a>
			</li>
			
		<?php endif ?>

		<?php if ($_GET["pagina"] == "cont5"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=cont5"> Secciones a trabajar</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=cont5"> Secciones a trabajar</a>
			</li>
			
		<?php endif ?>

		<?php if ($_GET["pagina"] == "profesores"): ?>

		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=profesores"> Inicio</a>
			</li>
			<?php else: ?>
			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=profesores"> Inicio</a>
			</li>

		<?php endif ?>

		<?php else: ?>
			<!-- GET: $_GET["variable"] Variables que se pasan como parametros Vía URL ( Tambien conocido como cadena de consulta a través de la URL) cuando es la primera variable se separa con ? las que siguen a continuacion se separan con & -->

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=cont1"><i class="fa-solid fa-house"></i> Constancia de Trabajo</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=cont2"><i class="fa-solid fa-clipboard-list"></i> Constancia de Pago</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=con3"><i class="fa-solid fa-book-open-reader"></i> Constancia de Nomina</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=con4"><i class="fa-solid fa-medal"></i> Horario</a>
				</li>
				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=cont5"><i class="fa-solid fa-key"></i></i> Secciones a trabajar</a>
				</li>
				<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=profesores"> Inicio</a>
				</li>

		<?php endif ?>

			</ul>
			</div>
			</div>
			</div>

	</header>
