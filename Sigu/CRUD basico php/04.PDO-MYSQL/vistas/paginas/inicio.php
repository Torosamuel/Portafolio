<?php 

if(!isset($_SESSION["validarIngreso"])){

echo '<script>window.location = "index.php?pagina=ingreso";
</script>';

return;

}else{

	if($_SESSION["validarIngreso"] != "ok"){

		echo '<script>window.location = "index.php?pagina=ingreso";</script>';
		return;
	}

}



$usuarios = ControladorFormularios::ctrSeleccionarRegistros(null, null);

// echo '<pre>'; print_r($usuarios); echo '</pre>';


 ?>

<table class="table table-striped">
	<thead>
		<tr>
			<td>N°</td>
			<th>Nombre</th>
			<th>Email</th>
			<th>Fecha</th>
			<th>Acciones</th>
		</tr>
	</thead>
	<tbody>

		<!-- //del objeto $usuario toma el valor -->
		<?php foreach ($usuarios as $key => $value): ?>

		<tr>
			<!-- $key el numero de indices al que pertenece el valor dentro de la raiz usuarios  -->
			<td><?php echo ($key+1); ?></td>
			<td><?php echo $value["nombre"];?></td>
			<td><?php echo $value["email"];?></td>
			<td><?php echo $value["fecha"];?></td>
			<td>
			<div class="btn-group">

		<div class="px-1">
			
<a href="index.php?pagina=editar&id=<?php echo $value["id"]; ?>" class="btn btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>

</div>

	<form method="post">

	<input type="hidden" value="<?php echo $value["id"]; ?>" name= "eliminarRegistro">

		<button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash-can"></i></button>

		<?php 

		$eliminar = new ControladorFormularios();
		$eliminar -> ctrEliminarRegistro();


		 ?>



	</form>


			</div>	

			</td>
		
		</tr>

		<?php endforeach ?>

	</tbody>
</table>