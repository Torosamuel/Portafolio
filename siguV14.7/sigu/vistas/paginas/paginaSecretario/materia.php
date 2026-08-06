<!--php includes  -->

<?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php endif; ?>
 <?php require_once 'vistas/paginas/headerSecre.php';?>
<!-- puro codigo html -->

<link rel="stylesheet" href="assets/CSS/CSSri.css">

<div class="form-box">
    	<form method="post">

        <h1>Regístrar</h1>

    	<h3>materia</h3>


        <!-- NOMBRE de MATERIAS -->
        <div class="titulitos"><label for="materia">Nombre:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" class="form-control" placeholder="Ingresar nombre" id="materia" name="registroMateria">
        </div>


    	        <div class="div-button">
            <button type="submit" class="boton-enviar" name="btn6">Enviar</button>
        </div>

    </form>
</div>


<?php if (isset($_POST['btn6'])): $materia = ControladorFormulario::ctrRegistroMateria();

        if ($materia == "OK") {

            echo '<script>

        // si el navegador tiene informacion en su historico vamos a limpiar esa informacion.

            if (window.history.replaceState){

        // 1 y 2 parametro nulo y que lo devuelva a donde estaba la URL.
                
            window.history.replaceState(null, null, window.location.href);  


            }

            </script>';
            
            
            echo '<div class="alert alert-success">El usuario ha sido registrado</div>';} ?>
    
<?php endif ?>
</body>