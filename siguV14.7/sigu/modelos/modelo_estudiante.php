<?php
include("modelos/conectar_materias.php");

// Consulta para obtener las materias
$sql = "SELECT id, nombre FROM estudiante";
$result = $conn->query($sql);

// Verificar si hay resultados
if ($result->num_rows > 0) {
    // Crear opciones del select con los datos de la base de datos
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . $row['id'] . "'>" . $row['nombre'] . "</option>";
    }
} else {
    echo "<option value=''>No hay estudiantes disponibles</option>";
}

// Cerrar conexión a la base de datos
$conn->close();
?>