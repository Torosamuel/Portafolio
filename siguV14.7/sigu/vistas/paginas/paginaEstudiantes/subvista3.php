<!-- stilos -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Constancia de inscripción</title>
<link rel="stylesheet" href="assets/CSS/CSSstudent.css">
<link rel="stylesheet" href="assets/CSS/CSSstudent.css">
</head>

<!--php includes  -->

<?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php endif; ?>
 <?php require_once 'vistas/paginas/paginaEstudiantes/headerreportes.php';?>
<!-- puro codigo html -->

<body>

    <h1>Constancia de Inscripción</h1>
	<form name='pdf' method='post' action='vistas/paginas/pdf/inscripcion.php'>


<div class="div-derecho">

			Nombre y apellido del rector/a o coordinador/a:
		<input type="text" name="nombre" id="nombre" value="" required>
		<br><br>
		Cédula del rector/a o coordinador/a:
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
		
		Nombre y Apellido del estudiante:
		<input type="text" name="estudiante" id="estudiante" value="" required>
		<br><br>
		
		Cédula del estudiante:
		<input type="text" name="ciestudiante" id="ciestudiante" value="" required>
		<br><br>

        donde nacio:
		<input type="text" name="nacimiento" id="nacimiento" value="" required>
		<br><br>

        fecha de nacimiento:
		<input type="date" name="fechaN" id="fechaN">
		<br><br>

        trayecto:
        <select name="trayecto" id="trayecto">
			<option value="Trayecto Inicial">Trayecto Inicial</option>
			<option value="Trayecto 1">Trayecto 1</option>
			<option value="Trayecto 2">Trayecto 2</option>
			<option value="Trayecto 3">Trayecto 3</option>
			<option value="Trayecto 4">Trayecto 4</option>
		
		</select>
		<br><br>


		Formación:
		<select name="formacion" id="formacion">
			<option value="ADMINISTRACION">ADMINISTRACIÓN</option>
			<option value="CONTADURÍA PÚBLICA">CONTADURÍA PÚBLICA</option>
			<option value="DISTRIBUCIÓN Y LOGÍSTICA">DISTRIBUCIÓN Y LOGÍSTICA</option>
			<option value="TURISMO">TURISMO</option>
			<option value="TRABAJO SOCIAL">TRABAJO SOCIAL</option>
			<option value="EDUCACIÓN">EDUCACIÓN</option>
			<option value="INFORMATICA">INFORMATICA</option>
		
		</select>
		<br><br>

		<!--Sección:
		<input type="text" name="seccion" id="seccion" value="" required>
		<br><br>-->

		Turno:
		<select name="turno" id="turno">
			<option value="MATUTINO">MATUTINO</option>
			<option value="VESPERTINO">VESPERTINO</option>
			<option value="NOCTURNO">NOCTURNO</option>
		</select>
		<br><br>

		fecha de entrega:
		<input type="date" name="entrega" id="entrega">
		<br><br>

		<!--fecha final:
		<input type="date" name="final" id="final">
		<br><br>

		fecha de expedición:
		<input type="date" name="expedicion" id="expedicion">
		<br><br>-->

		Nombre completo del rector/a o coordinador/a:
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
    



</body>
</html>