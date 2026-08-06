<!DOCTYPE html>
<html lang="es">

<!-- stilos -->

<head>
 <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Constancia de Estudios</title>

<link rel="stylesheet" href="assets/CSS/CSSstudent.css">
<link rel="stylesheet" href="assets/CSS/CSSstudent.css">
</head>

<!--php includes  -->

<?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php endif; ?>
 <?php require_once 'vistas/paginas/paginaDocentes/headerreportes.php';?>
<!-- puro codigo html -->




<body>

<section class="contenedorestudiantes">
	


<div class="div-izquierdo">



	</div>

<div class="div-central">


<h1>Constancia de Trabajo</h1>
	<form name='pdf' method='post' action='vistas/paginas/pdf/trabajo.php'>

		Nombre y apellido del rector/a:
		<input type="text" name="nombre" id="nombre" value="" required>
		<br><br>
		Cédula del rector/a:
		<input type="text" name="ci" id="ci" value="" required>
		<br><br>
		Núcleo:
		<select name="nucleo" id="nucleo">
			<option value="La Floresta">La Floresta</option>
			<option value="La Urbina">La Urbina</option>
			<option value="Altagracia">Altagracia</option>
			<option value="Los Cedros">Los Cedros</option>
		
		</select>
		<br><br>
		
		Nombre y Apellido del trabajador:
		<input type="text" name="trabajador" id="trabajador" value="" required>
		<br><br>
		
		Cédula del Trabajador:
		<input type="text" name="citrabajador" id="citrabajador" value="" required>
		<br><br>

		Cargo:
		<select name="cargo" id="cargo">
			<option value="ADMINISTRACION">ADMINISTRACIÓN</option>
			<option value="CONTADURÍA PÚBLICA">CONTADURÍA PÚBLICA</option>
			<option value="PROFESORA">PROFESORA</option>
			
		</select>
		<br><br>

		Turno:
		<select name="turno" id="turno">
			<option value="MATUTINO">MATUTINO</option>
			<option value="VESPERTINO">VESPERTINO</option>
			<option value="NOCTURNO">NOCTURNO</option>
		</select>
		<br><br>

		fecha de inicio:
		<input type="date" name="inicio" id="inicio">
		<br><br>

		fecha final:
		<input type="date" name="final" id="final">
		<br><br>

		fecha de expedición:
		<input type="date" name="expedicion" id="expedicion">
		<br><br>

		Nombre completo del rector/a :
		<input type="text" name="completo" id="completo">
		<br><br>

		Dirección de la institución:
		<input type="text" name="direccion" id="direccion" value="" required>
		<br><br>
		Teléfono:		
		<input type="text" name="tel" id="tel" value="" required>
		<br><br>
		<input type="submit" value="Generar PDF" />
	</form>



</div>




<!---------------------------------------- div derecho ------------------------>
<div class="div-derecho">

	<h3><i class="fa-solid fa-hands-clapping"></i><?php echo "Bienvenid@ ".$_SESSION['respuesta']['nombre'];?></h3>

<div class="status">

	<div class="statusicon">
		
		<i class="fa-solid fa-circle"></i> 
	</div>
	<div class="statususer">
		<p><i class="fa-solid fa-circle-user"></i></i> Profesor</p>
	</div>
</div>

</div>
	
<!-- ------------------------------------------cierre---------- -->

</section>

</body>
</html>
