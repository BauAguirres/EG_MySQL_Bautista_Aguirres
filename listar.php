<?php include_once "db.php"; ?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Listado de Ciudades</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <div class="container mt-5">
        <h1 class="mb-4">Listado de Ciudades</h1>
        <a href="alta.php" class="btn btn-success mb-3">Nueva Ciudad</a>
        <a href="index.php" class="btn btn-secondary mb-3">Volver al menú</a>
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Ciudad</th>
                    <th>País</th>
                    <th>Habitantes</th>
                    <th>Superficie</th>
                    <th>Tiene Metro</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php
            $consulta = "SELECT * FROM ciudades";
            $resultado = mysqli_query($conexion, $consulta) or die("Error en la consulta: " . mysqli_error($conexion));
            while ($fila = mysqli_fetch_array($resultado)) {
            ?>
                <tr>
                    <td><?php echo $fila['id']; ?></td>
                    <td><?php echo $fila['ciudad']; ?></td>
                    <td><?php echo $fila['pais']; ?></td>
                    <td><?php echo $fila['habitantes']; ?></td>
                    <td><?php echo $fila['superficie']; ?></td>
                    <td><?php echo $fila['tieneMetro'] == 1 ? "Sí" : "No"; ?></td>
                    <td>
                        <a href="modificar.php?id=<?php echo $fila['id']; ?>" class="btn btn-warning btn-sm">Modificar</a>
                        <a href="baja.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta ciudad?');">Baja</a>
                    </td>
                </tr>
            <?php
            }
            mysqli_free_result($resultado);
            mysqli_close($conexion);
            ?>
            </tbody>
        </table>
    </div>
    </body>
</html>