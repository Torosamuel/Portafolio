<!--php includes  -->

 <?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php endif; ?>  
 <?php require_once 'vistas/paginas/headerSecre.php';?>
<!-- puro codigo html -->



<head>
    
<link rel="stylesheet" href="assets/CSS/CSSri.css">

<style type="text/css"> 

    .ocultar{
        display: none;
    }

</style>

</head>

<body>
    
<div class="titulo">
    
<h1>Regístrar</h1>

</div>


<!-- botones -->

<form action="" method="post">

    <center>

        <input type="submit" value=" estudiante " name="btn">
        <input type="submit" value=" docente " name="btn">
        <input type="submit" value=" secretario " name="btn">
        <!-- <input type="submit" value=" administrador " name="btn"> -->


    </center>

</form>



<?php 


//verificacion de si los botones especficados se presionan

// PERMISOLOGIA DE DATOS

if (isset($_POST['btn'])) {
    $btnValue = $_POST['btn'];
    $permisoEst = 1;
    $permisoPrf = 2;
    $permisoScr = 3;
    $permisoAdm = 4;
  

// *******************************ALUMNO*************************************

    switch ($btnValue) {
        case ' estudiante ':
            echo '


<div class="form-box">
    <form method="post">
            
            <h3>Estudiante</h3>

        <!-- NOMBRE -->
        <div class="titulitos"><label for="nombre">Nombre:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" class="form-control" placeholder="Ingresar nombre" id="nombre" name="registroNombre">
        </div>


        <!-- APELLIDO -->


        <div class="titulitos"><label for="apellido">Apellido:</label></div>
        <div class="inputbox">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" class="form-control" placeholder="Ingresar apellido" id="apellido"       name="registroApellido" >
        </div>

        <!-- CEDULA -->
        <div class="titulitos"><label for="ci">Cedula de identidad:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-regular fa-address-card"></i></span>
            <input type="number" placeholder="Ingrese su cedula" id="ci" name="registroCi">
        </div>

        <!-- CORREO ELECTRONICO -->
        <div class="titulitos"><label for="email">Correo Electrónico:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
            <input type="email" placeholder="Ingrese su correo" id="email" name="registroEmail">
        </div>

                <!-- contraseña -->
        <div class="titulitos"><label for="password">Contraseña:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" placeholder="Ingrese su contraseña" id="pwd" name="registroPassword">
        </div>

    <div class="titulitos">
        <label for="selectSeccion">sección:</label>
    </div>
    <div class="inputbox">
        <select name="seleccionarSeccion" id="selectSeccion">
            <option>'; include("modelos/modelo_Seccion.php") ?>

            <?php echo '</option>
        </select>
    </div>

    <div class="titulitos">
    <label for="selectTrayecto">trayecto:</label>
</div>
<div class="inputbox">
    <select name="seleccionarTrayecto" id="selectTrayecto">
         <option>1</option>
         <option>2</option>
         <option>3</option>
         <option>4</option>
         <option>5</option>
         <option>6</option>
         <option>7</option>
         <option>8</option>
    </select>
</div>

<div class="titulitos">
    <label for="selectSemestre">semestre:</label>
</div>
<div class="inputbox">
    <select name="seleccionarSemestre" id="selectSemestre">
         <option>1</option>
         <option>2</option>
    </select>
</div>

<!-- Variable con valor 1 -->
        <input type="hidden" name="id_permiso" value="' . $permisoEst . '">


        <div class="div-button">
            <button type="submit" class="boton-enviar" name="btn1">Enviar</button>
        </div>

    </form>
</div> 
';


// *********************************DOCENTE************************************

        break;

        case ' docente ':
            echo '<div class="form-box">
        <form method="post">
            
            <h3>Docente</h3>

        <!-- NOMBRE -->
        <div class="titulitos"><label for="nombre">Nombre:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" class="form-control" placeholder="Ingresar nombre" id="nombre" name="registroNombre">
        </div>

        <!-- APELLIDO -->


        <div class="titulitos"><label for="apellido">Apellido:</label></div>
        <div class="inputbox">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" class="form-control" placeholder="Ingresar apellido" id="apellido"       name="registroApellido" >
        </div>

        <!-- CEDULA -->
        <div class="titulitos"><label for="ci">Cedula de identidad:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-regular fa-address-card"></i></span>
            <input type="number" placeholder="Ingrese su cedula" id="ci" name="registroCi">
        </div>

                <!-- CORREO ELECTRONICO -->


        <div class="titulitos"><label for="email">Correo Electrónico:</label></div>
        <div class="inputbox">

        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>  
        <input type="email" placeholder="Ingrese su correo" id="email" name="registroEmail" >
        <!--  -->

        <!-- contraseña -->
        <div class="titulitos"><label for="pwd">Contraseña:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" placeholder="Ingrese su contraseña" id="pwd" name="registroPassword">
        </div>

             <!-- materia -->

        <div class="titulitos"> <label for="materia">Materia:</label></div>
        <div class="inputbox">
        <select name="registroMateria" id="materia">

      <option>';include("modelos/modelo_materia.php") ?>
       

      <?php echo '
      </option>
      </select>
        </div>  


                                     <!-- Turno -->

        <div class="titulitos"> <label for="turno">Turno a trabajar:</label></div>
        <div class="inputbox">
        <select name="registroTurno" id="turno">
      <option>matutino</option>
      <option>vespertino</option>
      <option>nocturno</option>
 
        </select>
        </div>



<!-- Variable con valor 2 -->
        <input type="hidden" name="id_permiso" value="' . $permisoPrf . '">


        <div class="div-button">
            <button type="submit" class="boton-enviar" name="btn2">Enviar</button>
        </div>

    </form>
</div>';

    
// ***************************************SECRETARIO*********************

            break;

        case ' secretario ':
            echo '

            <div class="form-box">
        <form method="post">

        <h3>Secretario</h3>


        <!-- NOMBRE -->
        <div class="titulitos"><label for="nombre">Nombre:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" class="form-control" placeholder="Ingresar nombre" id="nombre" name="registroNombre">
        </div>

        <!-- APELLIDO -->


        <div class="titulitos"><label for="apellido">Apellido:</label></div>
        <div class="inputbox">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" class="form-control" placeholder="Ingresar apellido" id="apellido"       name="registroApellido" >
        </div>


        <!-- CEDULA -->
        <div class="titulitos"><label for="ci">Cedula de identidad:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-regular fa-address-card"></i></span>
            <input type="text" placeholder="Ingrese su cedula" id="ci" name="registroCi">
        </div>

                <!-- contraseña -->
        <div class="titulitos"><label for="password">Contraseña:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" placeholder="Ingrese su contraseña" id="pwd" name="registroPassword">
        </div>

        <!-- Variable con valor 2 -->
        <input type="hidden" name="id_permiso" value="' . $permisoScr . '">

                <div class="div-button">
            <button type="submit" class="boton-enviar" name="btn3">Enviar</button>
        </div>

    </form>
</div>';



// *********************************ADMIN********************************
            break;

        case ' administrador ':
            echo '          <div class="form-box">
        <form method="post">

        <h3>Administrador</h3>


        <!-- NOMBRE -->
        <div class="titulitos"><label for="nombre">Nombre:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
            <input type="text" class="form-control" placeholder="Ingresar nombre" id="nombre" name="registroNombre">
        </div>

        <!-- APELLIDO -->


        <div class="titulitos"><label for="apellido">Apellido:</label></div>
        <div class="inputbox">
        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
        <input type="text" class="form-control" placeholder="Ingresar apellido" id="apellido"       name="registroApellido" >
        </div>


        <!-- CEDULA -->
        <div class="titulitos"><label for="ci">Cedula de identidad:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-regular fa-address-card"></i></span>
            <input type="text" placeholder="Ingrese su cedula" id="ci" name="registroCi">
        </div>

          <!-- contraseña -->
        <div class="titulitos"><label for="password">Contraseña:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
            <input type="password" placeholder="Ingrese su contraseña" id="pwd" name="registroPassword">
        </div>

                <!-- Variable con valor 2 -->
        <input type="hidden" name="id_permiso" value="' . $permisoAdm . '">

                <div class="div-button">
            <button type="submit" class="boton-enviar" name="btn4">Enviar</button>
        </div>

    </form>
</div>';
            break;      
            
            default:
            echo "<P>hola</p>";
            break;
    }

}

 ?>

<!-- **************************************JAVASCRIP NO TOCAR POR QUE TAMPOCO SE COMO FUNCIONA XD MENTIRA SI SE SOLO QUE ME DA FLOJERA JSJSJSJSJSJSJSJ***************** -->
 <script type="text/javascript">
    
    document.querySelector('[name="btn"]').forEach (function(button){
        button.addEventListener('click', function() {
            var divId = 'div' + button.value.split('')[2];
            var div = document.getElementById(divId);
            div.style.display = (div.style.display === 'none') ? 'block' : 'none';
        });
    }); 
        
    

</script> 


<!--******************************* php no tocar ********************************SUPER DELICADO OJITO CON ESTO********************-->

<?php if (isset($_POST['btn1'])):  

    $estudiante = ControladorFormulario::ctrRegistroest();
    $estudiante = ControladorFormulario::ctrRegistroEstudiante();

        if ($estudiante == "OK") {

            echo '<script>

        // si el navegador tiene informacion en su historico vamos a limpiar esa informacion.

            if (window.history.replaceState){

        // 1 y 2 parametro nulo y que lo devuelva a donde estaba la URL.
                
            window.history.replaceState(null, null, window.location.href);  


            }

            </script>';
            
            echo '<div class="alert alert-success">El usuario ha sido registrado</div>';} ?>
    
<?php endif ?>

<?php if (isset($_POST['btn2'])): 
// docente
$profesor = ControladorFormulario::ctrRegistroprf();
$profesor = ControladorFormulario::ctrRegistroDocente();

        if ($profesor == "OK") {

            echo '<script>

        // si el navegador tiene informacion en su historico vamos a limpiar esa informacion.

            if (window.history.replaceState){

        // 1 y 2 parametro nulo y que lo devuelva a donde estaba la URL.
                
            window.history.replaceState(null, null, window.location.href);  


            }

            </script>';
            
            
            echo '<div class="alert alert-success">El usuario ha sido registrado</div>';} ?>
    
<?php endif ?>

<?php if (isset($_POST['btn3'])): // secretario


$secretario = ControladorFormulario::ctrRegistroScr();
$secretario = ControladorFormulario::ctrRegistroSecretario();

        if ($secretario == "OK") {

            echo '<script>

        // si el navegador tiene informacion en su historico vamos a limpiar esa informacion.

            if (window.history.replaceState){

        // 1 y 2 parametro nulo y que lo devuelva a donde estaba la URL.
                
            window.history.replaceState(null, null, window.location.href);  


            }

            </script>';
            
            
            echo '<div class="alert alert-success">El usuario ha sido registrado</div>';} ?>
    
<?php endif ?>


<?php if (isset($_POST['btn4'])): 
// administrador

            $admin = ControladorFormulario::ctrRegistroAdm();
            $admin = ControladorFormulario::ctrRegistroAdmin();

        if ($admin == "OK") {

            echo '<script>

        // si el navegador tiene informacion en su historico vamos a limpiar esa informacion.

            if (window.history.replaceState){

        // 1 y 2 parametro nulo y que lo devuelva a donde estaba la URL.
                
            window.history.replaceState(null, null, window.location.href);  


            }

            </script>';
            
            
            echo '<div class="alert alert-success">El usuario ha sido registrado</div>';} ?>
    
<?php endif ?>



<!-- nota -->










<?php 

        //FORMA EN QUE SE INSTACIA LA CLASE DE UN METODO NO ESTATICO

        // $registro = new ControladorFormulario();
        // $registro -> ctrRegistro();

        //FORMA EN QUE SE INSTANCIA LA CLASE DE UN METODO ESTATICO


         ?>


</div>

</body>