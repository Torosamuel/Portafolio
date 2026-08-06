<!--php includes  -->

<?php $usuarios = ControladorFormulario::ctrSeleccionarRegistros(null, null); ?>
<?php if(isset($_SESSION['respuesta'])): ?>
<?php endif; ?>
 <?php require_once 'vistas/paginas/headerSecre.php';?>
<!-- puro codigo html -->
<link rel="stylesheet" href="assets/CSS/CSSri.css">


<body>
    
<div class="titulo">
    
<h1>Regístrar</h1>

</div>



<div class="form-box">
    	<form method="post">

    	<h3>nota</h3>

<!-- seleccionar materia -->
<div class="titulitos">
    <label for="selectMateria">materia:</label>
</div>
<div class="inputbox">
    <select name="seleccionarMateria" id="selectMateria">
         <option><?php  include("modelos/modelo_materia.php") ?></option>
    </select>
</div>


        <!-- nota -->
        <div class="titulitos"><label for="nota">Nota asignada:</label></div>
        <div class="inputbox">
            <span class="input-group-text"><i class="fa-regular fa-address-card"></i></span>
<SELECT  placeholder="Ingrese la nota" id="nota" name="registroNota">  
        <option>01</option>
        <option>02</option>
        <option>03</option>
        <option>04</option>
        <option>05</option>
        <option>06</option>
        <option>07</option>
        <option>08</option>
        <option>09</option>
        <option>10</option>
        <option>11</option>
        <option>12</option>
        <option>13</option>
        <option>14</option>
        <option>15</option>
        <option>16</option>
        <option>17</option>
        <option>18</option>
        <option>19</option>
        <option>20</option>
</SELECT>
        </div>


        <!-- carrera -->

<div class="titulitos">
    <label for="selectCarrera">carrera:</label>
</div>
<div class="inputbox">
    <select name="seleccionarCarrera" id="selectCarrera">
         <option><?php  include("modelos/modelo_Carrera.php") ?></option>
    </select>
</div>



        <!-- trayecto -->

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


        <!-- semestre -->

<div class="titulitos">
    <label for="selectSemestre">semestre:</label>
</div>
<div class="inputbox">
    <select name="seleccionarSemestre" id="selectSemestre">
         <option>1_semestre</option>
         <option>2_semestre</option>
         <option>3_semestre</option>
         <option>4_semestre</option>
         <option>5_semestre</option>
         <option>6_semestre</option>
         <option>7_semestre</option>
         <option>8_semestre</option>
    </select>
</div>


        <!-- seccion -->

<div class="titulitos">
    <label for="selectSeccion">sección:</label>
</div>
<div class="inputbox">
    <select name="seleccionarSeccion" id="selectSeccion">
         <option><?php  include("modelos/modelo_Seccion.php") ?></option>
    </select>
</div>



        <!-- estudiante -->

<div class="titulitos">
    <label for="selectEstudiante">estudiante:</label>
</div>
<div class="inputbox">
    <select name="seleccionarEstudiante" id="selectEstudiante">
         <option><?php  include("modelos/modelo_estudiante.php") ?></option>
    </select>
</div>



    	        <div class="div-button">
            <button type="submit" class="boton-enviar" name="btn5">Enviar</button>
        </div>

    </form>
</div>';

<?php if (isset($_POST['btn5'])): $nota = ControladorFormulario::ctrRegistroNota();

        if ($nota == "OK") {

            echo '<script>

        // si el navegador tiene informacion en su historico vamos a limpiar esa informacion.

            if (window.history.replaceState){

        // 1 y 2 parametro nulo y que lo devuelva a donde estaba la URL.
                
            window.history.replaceState(null, null, window.location.href);  


            }

            </script>';
            
            
            echo '<div class="alert alert-success">El usuario ha sido registrado</div>';}  ?>
<?php endif ?>
				

</body>