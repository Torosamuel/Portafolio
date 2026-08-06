<?php 

require_once "conexion.php";

/**
 * 
 */
class ModeloFormularios {

	// ==========================REGISTRO================================================================
// Registro permiso

	static public function mdlRegistro ($tabla, $datos) {


//		statement : declaracion

#		prepare() Prepara una sentencia SQL para ser ejecutada por el metodo PDOstatement::execute(). La sentencia SQL puede contener cero o mas marcadores de parametros con nombre (:name) o signos de interrogacion (?) por los cuales los valores reales seran sustituidos cuando la sentencia sea ejecutada. Ayuda a prevenir inyecciones SQL eliminado la necesidad de entrecomillar manualmente los parametros.

$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, password, id_permiso) VALUES (:nombre, :password, :id_permiso)");
		#binParam() vincula una variable de php a un paramentro de sustitucion con nombre o de signo de interogacion correspondiente de la sentencia sql que fue usada para preparar la sentencia.

    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
    $stmt->bindParam(":id_permiso", $datos["id_permiso"], PDO::PARAM_INT);


			if ($stmt->execute()) {
	    return "ok";
	} else {
	    // Manejar errores
	    $errorInfo = $stmt->errorInfo();
	    return "Error al insertar en la base de datos: " . $errorInfo[2];
	}
		
	}




// estudiante

	
	static public function mdlRegistroEstudiante ($tabla, $datos) {


//		statement : declaracion

#		prepare() Prepara una sentencia SQL para ser ejecutada por el metodo PDOstatement::execute(). La sentencia SQL puede contener cero o mas marcadores de parametros con nombre (:name) o signos de interrogacion (?) por los cuales los valores reales seran sustituidos cuando la sentencia sea ejecutada. Ayuda a prevenir inyecciones SQL eliminado la necesidad de entrecomillar manualmente los parametros.

$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, apellido, ci, email, password,id_seccion,trayecto,semestre) VALUES (:nombre, :apellido, :ci, :email, :password,:id_seccion,:trayecto,:semestre)");
		#binParam() vincula una variable de php a un paramentro de sustitucion con nombre o de signo de interogacion correspondiente de la sentencia sql que fue usada para preparar la sentencia.

    $stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
    $stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
    $stmt->bindParam(":ci", $datos["ci"], PDO::PARAM_INT);
    $stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
    $stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
    $stmt->bindParam(":id_seccion", $datos["id_seccion"], PDO::PARAM_INT);
    $stmt->bindParam(":trayecto", $datos["trayecto"], PDO::PARAM_INT);
	$stmt->bindParam(":semestre", $datos["semestre"], PDO::PARAM_INT);

			if ($stmt->execute()) {
	    return "ok";
	} else {
	    // Manejar errores
	    $errorInfo = $stmt->errorInfo();
	    return "Error al insertar en la base de datos: " . $errorInfo[2];
	}
		
	}

//docente

		static public function mdlRegistroDocente ($tabla, $datos) {


//		statement : declaracion

#		prepare() Prepara una sentencia SQL para ser ejecutada por el metodo PDOstatement::execute(). La sentencia SQL puede contener cero o mas marcadores de parametros con nombre (:name) o signos de interrogacion (?) por los cuales los valores reales seran sustituidos cuando la sentencia sea ejecutada. Ayuda a prevenir inyecciones SQL eliminado la necesidad de entrecomillar manualmente los parametros.

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, apellido, ci, email,  password, id_materia, turno) VALUES (:nombre, :apellido, :ci, :email, :password, :id_materia, :turno)");
		#binParam() vincula una variable de php a un paramentro de sustitucion con nombre o de signo de interogacion correspondiente de la sentencia sql que fue usada para preparar la sentencia.

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt->bindParam(":ci", $datos["ci"], PDO::PARAM_INT);
		$stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
		$stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
		$stmt->bindParam(":id_materia", $datos["id_materia"], PDO::PARAM_INT);
		$stmt->bindParam(":turno", $datos["turno"], PDO::PARAM_STR);

		if ($stmt -> execute()){

			return "ok";

		}else{

		}

	}



//secretario

		static public function mdlRegistroSecretario ($tabla, $datos) {


//		statement : declaracion

#		prepare() Prepara una sentencia SQL para ser ejecutada por el metodo PDOstatement::execute(). La sentencia SQL puede contener cero o mas marcadores de parametros con nombre (:name) o signos de interrogacion (?) por los cuales los valores reales seran sustituidos cuando la sentencia sea ejecutada. Ayuda a prevenir inyecciones SQL eliminado la necesidad de entrecomillar manualmente los parametros.

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, apellido, ci, password) VALUES (:nombre, :apellido, :ci, :password)");
		#binParam() vincula una variable de php a un paramentro de sustitucion con nombre o de signo de interogacion correspondiente de la sentencia sql que fue usada para preparar la sentencia.

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt->bindParam(":ci", $datos["ci"], PDO::PARAM_STR);
		$stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);

		if ($stmt -> execute()){

			return "ok";

		}else{

		}

	}


//admin

		static public function mdlRegistroAdmin ($tabla, $datos) {


//		statement : declaracion

#		prepare() Prepara una sentencia SQL para ser ejecutada por el metodo PDOstatement::execute(). La sentencia SQL puede contener cero o mas marcadores de parametros con nombre (:name) o signos de interrogacion (?) por los cuales los valores reales seran sustituidos cuando la sentencia sea ejecutada. Ayuda a prevenir inyecciones SQL eliminado la necesidad de entrecomillar manualmente los parametros.

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre, apellido, ci, password) VALUES (:nombre, :apellido, :ci, :password)");
		#binParam() vincula una variable de php a un paramentro de sustitucion con nombre o de signo de interogacion correspondiente de la sentencia sql que fue usada para preparar la sentencia.

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":apellido", $datos["apellido"], PDO::PARAM_STR);
		$stmt->bindParam(":ci", $datos["ci"], PDO::PARAM_STR);
		$stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);

		if ($stmt -> execute()){

			return "ok";

		}else{

		}

	}



//Notas

		static public function mdlRegistroNotas ($tabla, $datos) {


//		statement : declaracion

#		prepare() Prepara una sentencia SQL para ser ejecutada por el metodo PDOstatement::execute(). La sentencia SQL puede contener cero o mas marcadores de parametros con nombre (:name) o signos de interrogacion (?) por los cuales los valores reales seran sustituidos cuando la sentencia sea ejecutada. Ayuda a prevenir inyecciones SQL eliminado la necesidad de entrecomillar manualmente los parametros.

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(id_materia, nota, id_carrera, trayecto, semestre, id_seccion, id_estudiante) VALUES (:id_materia, :nota, :id_carrera, :trayecto, :semestre, :id_seccion, :id_estudiante)");
		#binParam() vincula una variable de php a un paramentro de sustitucion con nombre o de signo de interogacion correspondiente de la sentencia sql que fue usada para preparar la sentencia.

		$stmt->bindParam(":id_materia", $datos["id_materia"], PDO::PARAM_INT);
		$stmt->bindParam(":nota", $datos["nota"], PDO::PARAM_INT);
		$stmt->bindParam(":id_carrera", $datos["id_carrera"], PDO::PARAM_INT);
		$stmt->bindParam(":trayecto", $datos["trayecto"], PDO::PARAM_STR);
		$stmt->bindParam(":semestre", $datos["semestre"], PDO::PARAM_STR);
		$stmt->bindParam(":id_seccion", $datos["id_seccion"], PDO::PARAM_INT);
		$stmt->bindParam(":id_estudiante", $datos["id_estudiante"], PDO::PARAM_INT);

		if ($stmt -> execute()){

			return "ok";

		}else{

		}

	}

//Materia

		static public function mdlRegistroMateria ($tabla, $datos) {


//		statement : declaracion

#		prepare() Prepara una sentencia SQL para ser ejecutada por el metodo PDOstatement::execute(). La sentencia SQL puede contener cero o mas marcadores de parametros con nombre (:name) o signos de interrogacion (?) por los cuales los valores reales seran sustituidos cuando la sentencia sea ejecutada. Ayuda a prevenir inyecciones SQL eliminado la necesidad de entrecomillar manualmente los parametros.

		$stmt = Conexion::conectar()->prepare("INSERT INTO $tabla(nombre) VALUES (:nombre)");
		#binParam() vincula una variable de php a un paramentro de sustitucion con nombre o de signo de interogacion correspondiente de la sentencia sql que fue usada para preparar la sentencia.

		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);

		if ($stmt -> execute()){

			return "ok";

		}else{

		}

	}




// seleccionar


static public function mdlSeleccionarRegistros($tabla, $item, $valor){

	if ($item== null && $valor== null) {
		
$stmt = Conexion::conectar()->prepare("SELECT *,DATE_FORMAT(fecha, '%d/%m/%Y') AS fecha FROM $tabla ORDER BY id DESC");

	$stmt -> execute();

	return $stmt -> fetchAll();


	}else{

		$stmt = Conexion::conectar()->prepare("SELECT *,DATE_FORMAT(fecha, '%d/%m/%Y') AS fecha 
			FROM $tabla WHERE $item = :$item ORDER BY id DESC");

	$stmt->bindParam(":".$item, $valor, PDO::PARAM_STR);
	
	$stmt-> execute();

	return $stmt -> fetch();

	}
		$stmt->close();

		$stmt =null;

}

	// ==========================Actualizar Datos del Registro================================================================
	
	static public function mdlActualizarRegistro ($tabla, $datos) {




		$stmt = Conexion::conectar( ) ->prepare("UPDATE $tabla SET nombre=:nombre, email=:email, ci=:ci, celular=:celular, password=:password WHERE id= :id");


		$stmt->bindParam(":nombre", $datos["nombre"], PDO::PARAM_STR);
		$stmt->bindParam(":email", $datos["email"], PDO::PARAM_STR);
		$stmt->bindParam(":ci", $datos["ci"], PDO::PARAM_STR);
		$stmt->bindParam(":celular", $datos["celular"], PDO::PARAM_STR);
		$stmt->bindParam(":password", $datos["password"], PDO::PARAM_STR);
		$stmt->bindParam(":id", $datos["id"], PDO::PARAM_INT);

		if ($stmt -> execute()){

			return "ok";

		}else{

			print_r(Conexion::conectar()->errorInfo());

		}
		$stmt->close();

		$stmt =null;


	}

		// ==========================Eliminar Datos del Registro===================================================

	static public function mdlEliminarRegistro ($tabla, $valor) {




		$stmt = Conexion::conectar( ) ->prepare("DELETE FROM $tabla WHERE id =:id");


		$stmt->bindParam(":id", $valor, PDO::PARAM_INT);

		if ($stmt -> execute()){

			return "ok";

		}else{

			print_r(Conexion::conectar()->errorInfo());

		}
		$stmt->close();

		$stmt =null;


	}



}





 ?>