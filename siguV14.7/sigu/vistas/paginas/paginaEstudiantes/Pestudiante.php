<!-- stilos -->

<head>

<link rel="stylesheet" href="assets/CSS/CSSstudent.css">
<link rel="stylesheet" href="assets/CSS/CSSstudent.css">
</head>

<!--php includes  -->

<?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php endif; ?>
 <?php require_once 'vistas/paginas/headerEstudiante.php';?>
<!-- puro codigo html -->


<section class="contenedorestudiantes">
	


<div class="div-izquierdo">



	</div>

<div class="div-central">

	<p>Perfil  </p>
	<p>Cambio de clave  </p>
	<a href="index.php?pagina=salir"><h1>Salir</h1></a> 
	<p>cont4  </p>
	<p>cont5  </p>
	<p>cont6  </p>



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


