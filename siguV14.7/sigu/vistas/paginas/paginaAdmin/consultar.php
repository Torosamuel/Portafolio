<?php
require_once 'vistas/paginas/headerAdministrador.php';
?>
<link rel="stylesheet" href="assets/CSS/CSSri.css">

<body>
    <center>
        <div class="form-box">
            <form method="post">
                <div class="titulo">
                    <h1>CONSULTAR</h1>
                </div>
                <!-- consultar -->
                <center>
                    <input type="submit" value=" estudiante " name="btn">
                    <input type="submit" value=" docente " name="btn">
                    <input type="submit" value=" secretario " name="btn">
                    <input type="submit" value=" administrador " name="btn">
                </center>
            </form>

            <table class="table table-striped">

                <?php

                if (isset($_POST['btn'])) {
                    $btnValue = $_POST['btn'];

                    function abrir_conexion()
                    {
                        $host = "localhost";
                        $usuario = "root";
                        $contrasena = "";
                        $base_datos = "bd-sigu";

                        $conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

                        // Verifica si hay algún error en la conexión
                        if ($conexion->connect_error) {
                            die("Error en la conexión: " . $conexion->connect_error);
                        }

                        return $conexion;
                    }

                    $conexion = abrir_conexion();

                    switch ($btnValue) {
                        case ' estudiante ':
                            $query = "SELECT id, nombre, apellido, ci, email, id_seccion FROM estudiante";
                            $resultado = $conexion->query($query);
                            ?>
                                     <thead>
                                      <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Ci</th>
                                        <th>Correo</th>
                                        <th>Seccion</th>
                                      </tr>
                                    </thead>
                            <?php
                            // Verifica si hay resultados
                            if ($resultado->num_rows > 0) {
                                // Recorre los resultados con un bucle while
                                while ($fila = $resultado->fetch_assoc()) {
                                    $id = $fila["id"];
                                    $nombre = $fila["nombre"];
                                    $apellido = $fila["apellido"];
                                    $ci = $fila["ci"];
                                    $email = $fila["email"];
                                    $id_seccion = $fila["id_seccion"];

                                    // Aquí puedes realizar las operaciones que necesites con los datos obtenidos
                                    ?>

                                    <tbody>
                                        <tr>
                                            <th><?php echo "$id"; ?> </th>
                                            <th><?php echo "$nombre"; ?></th>
                                            <th><?php echo "$apellido"; ?></th>
                                            <th><?php echo "$ci"; ?></th>
                                            <th><?php echo "$email"; ?></th>
                                            <th><?php echo "$id_seccion <br> <br>"; ?></th>
                                        </tr>
                                    </tbody>
                            <?php
                                }
                            } else {
                                echo "No se encontraron resultados.";
                            }
                            break;

                        case ' docente ':

                            $query = "SELECT id, nombre, apellido, ci, email, turno FROM profesor";
                            $resultado = $conexion->query($query);
                            ?>
                                    <thead>
                                      <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Ci</th>
                                        <th>Correo</th>
                                        <th>turno</th>
                                      </tr>
                                    </thead>
                            <?php
                            // Verifica si hay resultados
                            if ($resultado->num_rows > 0) {
                                // Recorre los resultados con un bucle while
                                while ($fila = $resultado->fetch_assoc()) {
                                    $id = $fila["id"];
                                    $nombre = $fila["nombre"];
                                    $apellido = $fila["apellido"];
                                    $ci = $fila["ci"];
                                    $email = $fila["email"];
                                    $turno = $fila["turno"];
                                    ?>

                                    <tbody>
                                        <tr>
                                            <th><?php echo "$id"; ?> </th>
                                            <th><?php echo "$nombre"; ?></th>
                                            <th><?php echo "$apellido"; ?></th>
                                            <th><?php echo "$ci"; ?></th>
                                            <th><?php echo "$email"; ?></th>
                                            <th><?php echo "$turno <br> <br>"; ?></th>
                                        </tr>
                                    </tbody>
                            <?php
                                }
                            } else {
                                echo "No se encontraron resultados.";
                            }
                            break;
                            case ' secretario ':

                            $query = "SELECT id, nombre, apellido, ci, email, fecha FROM secretario";
                            $resultado = $conexion->query($query);
                            ?>
                                    <thead>
                                      <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Ci</th>
                                        <th>Correo</th>
                                        <th>turno</th>
                                      </tr>
                                    </thead>
                            <?php
                            // Verifica si hay resultados
                            if ($resultado->num_rows > 0) {
                                // Recorre los resultados con un bucle while
                                while ($fila = $resultado->fetch_assoc()) {
                                    $id = $fila["id"];
                                    $nombre = $fila["nombre"];
                                    $apellido = $fila["apellido"];
                                    $ci = $fila["ci"];
                                    $email = $fila["email"];
                                    $fecha = $fila["fecha"];
                                    ?>

                                    <tbody>
                                        <tr>
                                            <th><?php echo "$id"; ?> </th>
                                            <th><?php echo "$nombre"; ?></th>
                                            <th><?php echo "$apellido"; ?></th>
                                            <th><?php echo "$ci"; ?></th>
                                            <th><?php echo "$email"; ?></th>
                                            <th><?php echo "$fecha <br> <br>"; ?></th>
                                        </tr>
                                    </tbody>
                            <?php
                                }
                            } else {
                                echo "No se encontraron resultados.";
                            }
                            break;
                            case ' administrador ':

                            $query = "SELECT id, nombre, apellido, ci, email, fecha FROM admin";
                            $resultado = $conexion->query($query);
                            ?>
                                    <thead>
                                      <tr>
                                        <th>#</th>
                                        <th>Nombre</th>
                                        <th>Apellido</th>
                                        <th>Ci</th>
                                        <th>Correo</th>
                                        <th>turno</th>
                                      </tr>
                                    </thead>
                            <?php
                            // Verifica si hay resultados
                            if ($resultado->num_rows > 0) {
                                // Recorre los resultados con un bucle while
                                while ($fila = $resultado->fetch_assoc()) {
                                    $id = $fila["id"];
                                    $nombre = $fila["nombre"];
                                    $apellido = $fila["apellido"];
                                    $ci = $fila["ci"];
                                    $email = $fila["email"];
                                    $fecha = $fila["fecha"];
                                    ?>

                                    <tbody>
                                        <tr>
                                            <th><?php echo "$id"; ?> </th>
                                            <th><?php echo "$nombre"; ?></th>
                                            <th><?php echo "$apellido"; ?></th>
                                            <th><?php echo "$ci"; ?></th>
                                            <th><?php echo "$email"; ?></th>
                                            <th><?php echo "$fecha <br> <br>"; ?></th>
                                        </tr>
                                    </tbody>
                            <?php
                                }
                            } else {
                                echo "No se encontraron resultados.";
                            }
                            break;
                        // Agrega otros casos según sea necesario

                        default:
                            echo "Opción no válida.";
                            break;
                    }

                    // Cierra la conexión
                    $conexion->close();
                }
                ?>

            </table>
        </div>
    </center>
</body>