<!-- parte stilos -->

<head>
	<link rel="stylesheet" href="assets/CSS/CSSstudent.css">


</head>


<!-- parte php -->
<?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php require_once 'vistas/paginas/headerEstudiante.php';?>
<?php endif; ?>


<section class="contenedorestudiantes">
	
<div class="div-izquierdo">




	</div>

<div class="div-central">

	<p> Unidades curriculares</p>

	

</div>

<div class="div-derecho">

	<h3><i class="fa-solid fa-hands-clapping"></i><?php echo "Bienvenid@ ".$_SESSION['respuesta']['nombre'];?></h3>

<div class="status">

	<div class="statusicon">
		
		<i class="fa-solid fa-circle"></i> 
	</div>
	<div class="statususer">
		<p><i class="fa-solid fa-circle-user"></i></i> Estudiante</p>
	</div>
</div>

</div>

</section>










