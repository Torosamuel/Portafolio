
<?php  

switch ($_SESSION["validarIngreso"]=1) {
        case 1:
            // estudiante vista
            
            require_once 'vistas/paginas/paginaEstudiantes/vistaEstudiantes1.php';

            break;
            
        default:
            // nada devuelta al inicio
            echo '<script> window.location="index.php?pagina=ingreso"; </script>';
    }



$usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null);


?>




