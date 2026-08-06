<?php 

class ControladorFormulario{


	//Registro**************

//Un metodo NO ESTATICO
	// public function ctrRegistro(){

	// 	if (isset($_POST["registroNombre"])) {
			
	// 		echo $_POST["registroNombre"];

//Un metodo ESTATICO
		static public function ctrRegistro(){
			if (isset($_POST["registroNombre"])) {
			
			return "OK";
		}

	}
}




 ?>