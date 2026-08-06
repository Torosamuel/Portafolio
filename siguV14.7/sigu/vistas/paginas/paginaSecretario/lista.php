	


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="assets/CSS/CSSri.css">
    <title>listas de estudiantes</title>
    <?php
require_once 'vistas/paginas/headerAdministrador.php';
?>
</head>
<body>

    <h1>listas de estudiantes</h1>
	<form name='pdf' method='post' action='vistas/paginas/pdf/lista_estudiantes.php'>
        Núcleo:
		<select name="nucleo" id="nucleo">
			<option value="La Floresta">La Floresta</option>
			<option value="La Urbina">La Urbina</option>
			<option value="Altagracia">Altagracia</option>
			<option value="Los Cedros">Los Cedros</option>
		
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
        Turno:
		<select name="turno" id="turno">
			<option value="MATUTINO">MATUTINO</option>
			<option value="VESPERTINO">VESPERTINO</option>
			<option value="NOCTURNO">NOCTURNO</option>
		</select>
		<br><br>

		<input type="submit" value="Generar PDF" />
	</form>
    
</body>
</html>
