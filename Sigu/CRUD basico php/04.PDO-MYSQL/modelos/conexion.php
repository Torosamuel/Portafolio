<?php 

class Conexion{

	static public function conectar(){

		//PDO("nombre del servidor; nombre de la base de datos"; "usuario"; "contraseña") 

		$link = new PDO("mysql:host=localhost;dbname=crud-basico", "root", ""); //Instancio

		$link->exec("set names utf8"); // Todo lo que ejecute lo coloque con la sintaxis UTF8.

		return $link;


	}

}


 ?>