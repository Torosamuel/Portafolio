<?php  

if (!isset($_SESSION["validarIngreso"])) {
            
        echo '<script> window.location="index.php?pagina=ingreso"; </script>';

        return;

}else{ switch ($_SESSION["validarIngreso"]) {
        case 1:
            // estudiante vista
            require_once 'vistas/paginas/paginaEstudiantes/Pestudiante.php';
            

            break;
        case 2:
            // docente vista
            require_once 'vistas/paginas/paginaDocentes/Pdocente.php';

            break;
        case 3:
            // administrador vista
            

            break;
        case 4:
            // registro vista
            

            break;
        default:
            // nada devuelta al inicio
            echo '<script> window.location="index.php?pagina=ingreso"; </script>';
    }

}

$usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null);

?>

