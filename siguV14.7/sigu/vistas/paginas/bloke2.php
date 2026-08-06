<?php  

if (!isset($_SESSION["validarIngreso"])) {
            
        echo '<script> window.location="index.php?pagina=ingreso"; </script>';

        return;

}else{ switch ($_SESSION["validarIngreso"]) {
        case 1:
            // estudiante vista
            require_once '';
            

            break;
        case 2:
            // docente vista
            require_once '';

            break;
        case 3:
            // administrador vista
            require_once 'vistas/paginas/paginaSecretario/consultar.php';            

            break;
        case 4:
            // registro vista
            require_once 'vistas/paginas/paginaAdmin/consultar.php';

            break;
        default:
            // nada devuelta al inicio
            echo '<script> window.location="index.php?pagina=ingreso"; </script>';
    }

}

$usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null);

?>
