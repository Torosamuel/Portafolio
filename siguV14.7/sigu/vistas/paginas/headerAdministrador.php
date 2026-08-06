
	


	<link rel="stylesheet" href="assets/CSS/CSSheaderBienvenida.css">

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

			<?php if ($_GET["pagina"] == "inicio"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=bloke1"><i class="fa-solid fa-house"></i> Inicio</a>
			</li>
			<?php else: ?>
				
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=bloke1"><i class="fa-solid fa-house"></i> Inicio</a>
			</li>
			
		<?php endif ?>


				<?php if ($_GET["pagina"] == "consultar"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=bloke2"><i class="fa-solid fa-clipboard-list"></i> Consultar</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=bloke2"><i class="fa-solid fa-clipboard-list"></i> Consultar</a>
			</li>
			
		<?php endif ?>

		<!-- <?php if ($_GET["pagina"] == "auditoriayRegistro"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=bloke3"><i class="fa-solid fa-clipboard-list"></i> auditoria</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=bloke3"><i class="fa-solid fa-clipboard-list"></i> auditoria</a>
			</li>
			
		<?php endif ?> -->


		<?php if ($_GET["pagina"] == "nota"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=bloke4"><i class="fa-solid fa-clipboard-list"></i> Nota</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=bloke4"><i class="fa-solid fa-clipboard-list"></i> Nota</a>
			</li>
			
		<?php endif ?>



		<?php if ($_GET["pagina"] == "materia"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=bloke5"><i class="fa-solid fa-clipboard-list"></i> Materia</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=bloke5"><i class="fa-solid fa-clipboard-list"></i> Materia</a>
			</li>
			
		<?php endif ?>

				<?php if ($_GET["pagina"] == "lista"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=bloke6"><i class="fa-solid fa-clipboard-list"></i> Lista</a>
			</li>
			<?php else: ?>
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=bloke6"><i class="fa-solid fa-clipboard-list"></i> Lista</a>
			</li>
			
		<?php endif ?>

				<?php if ($_GET["pagina"] == "salir"): ?>

			<li class="nav-item">
				<a class="nav-link active" href="index.php?pagina=salir"><i class="fa-solid fa-user"></i> salir</a>

			</li>
			<?php else: ?>
				
		<li class="nav-item">
				<a class="nav-link" href="index.php?pagina=salir"><i class="fa-solid fa-user"></i> salir</a>



			</li>
			
		<?php endif ?>


		<?php else: ?>
			<!-- GET: $_GET["variable"] Variables que se pasan como parametros Vía URL ( Tambien conocido como cadena de consulta a través de la URL) cuando es la primera variable se separa con ? las que siguen a continuacion se separan con & -->

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=bloke1"><i class="fa-solid fa-house"></i> Inicio</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=bloke2"><i class="fa-solid fa-clipboard-list"></i> Consultar</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=bloke3"><i class="fa-solid fa-clipboard-list"></i> Registro</a>
				</li>

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=bloke4"><i class="fa-solid fa-clipboard-list"></i> Nota</a>

				</li>

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=bloke5"><i class="fa-solid fa-clipboard-list"></i> Materia</a>

				</li>

				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=bloke6"><i class="fa-solid fa-clipboard-list"></i> Lista</a>

				</li>


				<li class="nav-item">
					<a class="nav-link" href="index.php?pagina=salir"><i class="fa-solid fa-clipboard-list"></i> Salir</a>

				</li>
				
		<?php endif ?>
	

			</ul>

			</div>
			
			</ul>

			</div>

		</div>

	</header>
