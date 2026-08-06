<center>  <h1>ha cerrado secion con exito</h1>  </center>

<?php session_destroy() ?>

<script>
    	 history.replaceState(null, null, 'index.php?pagina=ingreso');
      // Código para cerrar sesión (puede ser una petición AJAX al servidor)
      // Redirigir a la página de login
      window.location.href = 'index.php?pagina=ingreso';

      // Modificar el historial del navegador para evitar retroceder
     
  </script>