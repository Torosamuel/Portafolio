<!-- parte stilos -->

<head>
	
<link rel="stylesheet" href="assets/CSS/CSSprofesor.css">

</head>


<!-- parte php -->
<?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php endif; ?>


<section class="contenedorprofesores">
	
<div class="div-izquierdo">

	<div class="menucito">
		
		<a href="#"><i class="fa-solid fa-bars"></i> Más opciones</a>

	</div>
	
	

</div>

<div class="div-central">
	<h1 style="color: red">!  En mantenimiento >:(  !</h1>
	<p> Contenido de las vistas configuracion</p>

</div>

<div class="div-derecho">

<h3><i class="fa-solid fa-hands-clapping"></i><?php echo "Bienvenid@ ".$_SESSION['respuesta']['nombre'];?>
</h3>

<div class="status">

	<div class="statusicon">
		
		<i class="fa-solid fa-circle"></i> 
	</div>
	<div class="statususer">
		<p><i class="fa-solid fa-circle-user"></i></i>
			<?php 
			switch ($_SESSION['respuesta']['rol']) {
    case 1:
        $cargo = "Estudiante";
        break;
    case 2:
        $cargo = "Docente";
        break;
    case 3:
        $cargo = "Administrador";
        break;
    case 4:
        $cargo = "Registro";
        break;
    default:
        $cargo = "Rol no válido";
}

			echo $cargo;

			?> </p>
	</div>
</div>

</div>

</section>









