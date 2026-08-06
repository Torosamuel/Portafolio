<?php 
require_once 'modelos/Formularios.modelo.php';

class ControladorFormulario{


//Registro estudiante**************

static public function ctrRegistroest(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "registro";

			$datos = array("nombre" => $_POST["registroNombre"],
		                   "password" => $_POST["registroPassword"],
		                   "id_permiso" => $_POST["id_permiso"]); 

			$estudiante = ModeloFormularios::mdlRegistro ($tabla, $datos);

			return $estudiante;


		}

	}

// profesores
static public function ctrRegistroprf(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "registro";

			$datos = array("nombre" => $_POST["registroNombre"],
		                   "password" => $_POST["registroPassword"],
		                   "id_permiso" => $_POST["id_permiso"]); 

			$estudiante = ModeloFormularios::mdlRegistro ($tabla, $datos);

			return $estudiante;


		}

	}


// SECRETARIO
static public function ctrRegistroScr(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "registro";

			$datos = array("nombre" => $_POST["registroNombre"],
		                   "password" => $_POST["registroPassword"],
		                   "id_permiso" => $_POST["id_permiso"]); 

			$estudiante = ModeloFormularios::mdlRegistro ($tabla, $datos);

			return $estudiante;


		}

	}


// ADMINISTRADOR
static public function ctrRegistroAdm(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "registro";

			$datos = array("nombre" => $_POST["registroNombre"],
		                   "password" => $_POST["registroPassword"],
		                   "id_permiso" => $_POST["id_permiso"]); 

			$estudiante = ModeloFormularios::mdlRegistro ($tabla, $datos);

			return $estudiante;


		}

	}



// estudiante
//Un metodo ESTATICO
	static public function ctrRegistroEstudiante(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "estudiante";

			$datos = array("nombre" => $_POST["registroNombre"],
							"apellido" => $_POST["registroApellido"],
		                   "ci" => $_POST["registroCi"],
		                   "email" => $_POST["registroEmail"],
		                   "password" => $_POST["registroPassword"],
		                   "id_seccion" => $_POST["seleccionarSeccion"],
		                   "trayecto" => $_POST["seleccionarTrayecto"],
		                   "semestre" => $_POST["seleccionarSemestre"]); 

			$estudiante = ModeloFormularios::mdlRegistroEstudiante ($tabla, $datos);

			return $estudiante;


		}

	}

	static public function ctrRegistroDocente(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "profesor";

			$datos = array("nombre" => $_POST["registroNombre"],
							"apellido" => $_POST["registroApellido"],
		                   "ci" => $_POST["registroCi"],
		                   "email" => $_POST["registroEmail"],
		                   "password" => $_POST["registroPassword"], 
		                   "id_materia" => $_POST["registroMateria"],
		                   "turno" => $_POST["registroTurno"]);
		                   

			$profesor = ModeloFormularios::mdlRegistroDocente ($tabla, $datos);

			return $profesor;


		}

	}

	static public function ctrRegistroSecretario(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "secretario";

			$datos = array("nombre" => $_POST["registroNombre"],
		                   "apellido" => $_POST["registroApellido"],
		                   "ci" => $_POST["registroCi"],
		                   "password" => $_POST["registroPassword"]); 

			$secretario = ModeloFormularios::mdlRegistroSecretario ($tabla, $datos);

			return $secretario;


		}

	}

	static public function ctrRegistroAdmin(){
		if (isset($_POST["registroNombre"])) {
			
			
			$tabla = "admin";

			$datos = array("nombre" => $_POST["registroNombre"],
		                   "apellido" => $_POST["registroApellido"],
		                   "ci" => $_POST["registroCi"],
		                   "password" => $_POST["registroPassword"]); 

			$admin = ModeloFormularios::mdlRegistroAdmin ($tabla, $datos);

			return $admin;


		}

	}

	static public function ctrRegistroNota(){
		if (isset($_POST["seleccionarMateria"])) {
			
			
			$tabla = "registro_notas";

			$datos = array("id_materia" => $_POST["seleccionarMateria"],
		                   "nota" => $_POST["registroNota"],
		                   "id_carrera" => $_POST["seleccionarCarrera"],
		                   "trayecto" => $_POST["seleccionarTrayecto"],
		                   "semestre" => $_POST["seleccionarSemestre"],
		                   "id_seccion" => $_POST["seleccionarSeccion"],
		                   "id_estudiante" => $_POST["seleccionarEstudiante"]); 

			$respuesta = ModeloFormularios::mdlRegistroNotas ($tabla, $datos);

			return $respuesta;


		}

	}	


	static public function ctrRegistroMateria(){
		if (isset($_POST["registroMateria"])) {
			
			
			$tabla = "materia";

			$datos = array("nombre" => $_POST["registroMateria"]); 

			$respuesta = ModeloFormularios::mdlRegistroMateria ($tabla, $datos);

			return $respuesta;


		}

	}	




// seleccionar registros

	static public function ctrSeleccionarRegistros($item, $valor){
		 $tabla = "registro";

	$respuesta = ModeloFormularios::mdlSeleccionarRegistros($tabla, $item, $valor);

		 return $respuesta;

	}

// ==========================INGRESO================================================================

	public function ctrIngreso(){

if(isset($_POST["ingresoNombre"])){

	$tabla ="registro";
	$item ="nombre";
	$valor = $_POST["ingresoNombre"];
	$respuesta = ModeloFormularios::mdlSeleccionarRegistros($tabla, $item, $valor);

	if ($respuesta["nombre"] == $_POST["ingresoNombre"] && $respuesta["password"] == $_POST["ingresoPassword"]) {





	 switch ($respuesta["id_permiso"]) {
        
		// caso 1 si eres estudiante
		
        case 1:
            	 	$_SESSION['respuesta'] = $respuesta;
            	 	$_SESSION["validarIngreso"]= "1";
	
	 echo '<script>

	 		if (window.history.replaceState ) {window.history.replaceState (null, null, window.location.href );	
	 		}
	 		window.location="index.php?pagina=estudiantes";
		
	 	</script>';	

            break;

        // caso 2 si eres docente

        case 2:
            	 	$_SESSION['respuesta'] = $respuesta;
            	 	$_SESSION["validarIngreso"]= "2";
	
	 echo '<script>

	 		if (window.history.replaceState ) {window.history.replaceState (null, null, window.location.href );	
	 		}
	 		window.location="index.php?pagina=profesores";
		
	 	</script>';	

            break;

        // caso 3 si eres secretario

        case 3:
                    $_SESSION['respuesta'] = $respuesta;
                    $_SESSION["validarIngreso"]= "3";
	
	 echo '<script>

	 		if (window.history.replaceState ) {window.history.replaceState (null, null, window.location.href );	
	 		}
	 		window.location="index.php?pagina=registro";
		
	 	</script>';	

            break;

        // caso 4 si eres el administrador

        case "4":
                    $_SESSION['respuesta'] = $respuesta;
                    $_SESSION["validarIngreso"]= "4";
	
	 echo '<script>

	 		if (window.history.replaceState ) {window.history.replaceState (null, null, window.location.href );	
	 		}
	 		window.location="index.php?pagina=administrador";
		
	 	</script>';	

            break;

        // aqui si no eres nada

        default:
            echo '<script>

			if (window.history.replaceState ) {window.history.replaceState (null, null, window.location.href );}
		</script>';

	echo '<div class="alert alert-danger">Error al ingresar al sistema, el email o la contraseña no coinciden</div>';
    }

		}

			}
				}

// Atualizar Registro

	static public function  ctrActualizarRegistro(){


				if(isset($_POST["actualizarNombre"])){

					if ($_POST["actualizarPassword"] != ""){

						$password = $_POST["actualizarPassword"];
					
					}else{

						$password = $_POST["passwordActual"];

					}


			$tabla = "registros";

			$datos = array("id" => $_POST["idUsuario"],

							"nombre" => $_POST["actualizarNombre"],
		                   "email" => $_POST["actualizarEmail"],
		                   "password" => $password); 

			$respuesta = ModeloFormularios::mdlActualizarRegistro($tabla, $datos);

			return $respuesta;

			

		}


	}

// Eliminar Registro


		public function ctrEliminarRegistro(){

		  if(isset($_POST["eliminarRegistro"])){


		  	$tabla= "registros";
		  	$valor= $_POST["eliminarRegistro"];


$respuesta = ModeloFormularios::mdlEliminarRegistro($tabla, $valor);

			if ($respuesta == "ok") {
			

				echo '<script>

			if (window.history.replaceState ) {window.history.replaceState (null, null, window.location.href );	
			}
			window.location="index.php?pagina=inicio";
		
		</script>';	}

		  }




		  }	




}

//Un metodo NO ESTATICO
	// public function ctrRegistro(){

	// 	if (isset($_POST["registroNombre"])) {
			
	// 		echo $_POST["registroNombre"];



 ?>