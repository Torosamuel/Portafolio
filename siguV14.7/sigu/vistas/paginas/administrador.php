<?php  

switch ($_SESSION["validarIngreso"]=4) {
        case 4:
            // estudiante vista
            
            require_once 'vistas/paginas/paginaAdmin/añadir.php';

            break;
            
        default:
            // nada devuelta al inicio
            echo '<script> window.location="index.php?pagina=ingreso"; </script>';
    }



$usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null);


?>






