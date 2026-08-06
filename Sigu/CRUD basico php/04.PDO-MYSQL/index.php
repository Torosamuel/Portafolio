<?php

// El index: es donde mostraremos la salida de las vistas al usuario y tambien atraves de el vamos a enviar las distintas acciones que el usuario envie al controlador.

//Require() establece que el codigo del archivo invocado es requerido, es decir, obligatorio para el funcionamiento del programa. Por ello, si el archivo especificado en la funcion require() no se encuentra saltará un error "PHP Fatal Error" y el programa se detendrá.

//La version require_once() funcionan de la misma forma que sus respectivo, salvo que, al utilizar la versión _once, se impide la carga de un mismo archivo más de una vez. Si requerimos el mismo código más de una vez corremos el riesgo de redeclaraciones de variables, funciones o clases.

require_once "controladores/plantilla.controlador.php";
require_once "controladores/formularios.controlador.php";
require_once "modelos/formularios.modelo.php";

$plantilla = new ControladorPlantilla();
$plantilla -> ctrTraerPlantilla(); 
