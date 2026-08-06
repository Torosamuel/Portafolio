<?php 

if (!isset($_SESSION["validarIngreso"])) {
			
		echo '<script> window.location="index.php?pagina=ingreso"; </script>';

		return;

}else{

if ($_SESSION["validarIngreso"] != "1") {

echo '<script> window.location="index.php?pagina=ingreso"; </script>';

	return;

}

}
$usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null);



?>

<h1 style="color: red">!  En mantenimiento >:(  !</h1>