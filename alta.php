<?php
include_once "db.php";

if (isset($_POST['guardar'])) {
    $ciudad = $_POST['ciudad'];
    $pais = $_POST['pais'];
    $habitantes = $_POST['habitantes'];
    $superficie = $_POST['superficie'];
    $tieneMetro = isset($_POST['tieneMetro']) ? 1 : 0;

    $consulta = "INSERT INTO ciudades (ciudad, pais, habitantes, superficie, tieneMetro) VALUES ('$ciudad', '$pais', $habitantes, $superficie, $tieneMetro)";
    mysqli_query($conexion, $consulta) or die("Error al insertar: " . mysqli_error($conexion));
    mysqli_close($conexion);
    header("Location: listar.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Alta de Ciudad</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <div class="container mt-5">
        <h1 class="mb-4">Alta de Ciudad</h1>
        <form method="post" action="alta.php">
            <div class="mb-3">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">País</label>
                <input type="text" name="pais" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Habitantes</label>
                <input type="number" name="habitantes" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Superficie</label>
                <input type="text" name="superficie" class="form-control" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="tieneMetro" class="form-check-input" id="metro">
                <label class="form-check-label" for="metro">Tiene Metro</label>
            </div>
            <button type="submit" name="guardar" class="btn btn-success">Guardar</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    </body>
</html>