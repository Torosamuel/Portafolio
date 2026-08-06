<?php 


//parametros a configurar para la conexion de la base de datos
$host = "localhost";
$basededatos= "bd-sigu";
$usuariodb= "root";
$clavedb = "";

$tabla_db1 = "registro";  //tabla de usuarios

//error_reporting(0); //no me muestra errores

$conexion = new mysqli($host,$usuariodb,$clavedb,$basededatos);


if ($conexion-> connect_errno) {
	echo "Nuestro sitio experimenta fallos...........";
		exit();
}



 ?>