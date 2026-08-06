<?php 

class ControladorFormulario{


//Registro**************

//Un metodo ESTATICO
	static public function ctrRegistro(){
		if (isset($_POST["registroNombre"])) {
			
			return "OK";
		}

	}
}

//Un metodo NO ESTATICO
	// public function ctrRegistro(){

	// 	if (isset($_POST["registroNombre"])) {
			
	// 		echo $_POST["registroNombre"];


 ?>