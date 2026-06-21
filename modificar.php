<?php
include_once "db.php";

if (isset($_POST['actualizar'])) {
    $id = $_POST['id'];
    $ciudad = $_POST['ciudad'];
    $pais = $_POST['pais'];
    $habitantes = $_POST['habitantes'];
    $superficie = $_POST['superficie'];
    $tieneMetro = isset($_POST['tieneMetro']) ? 1 : 0;

    $consulta = "UPDATE ciudades SET ciudad='$ciudad', pais='$pais', habitantes=$habitantes, superficie=$superficie, tieneMetro=$tieneMetro WHERE id=$id";
    mysqli_query($conexion, $consulta) or die("Error al modificar: " . mysqli_error($conexion));
    mysqli_close($conexion);
    header("Location: listar.php");
    exit;
}

$id = $_GET['id'];
$consulta = "SELECT * FROM ciudades WHERE id = $id";
$resultado = mysqli_query($conexion, $consulta) or die("Error en la consulta: " . mysqli_error($conexion));
$fila = mysqli_fetch_array($resultado);
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Modificar Ciudad</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
    <div class="container mt-5">
        <h1 class="mb-4">Modificar Ciudad</h1>
        <form method="post" action="modificar.php">
            <input type="hidden" name="id" value="<?php echo $fila['id']; ?>">
            <div class="mb-3">
                <label class="form-label">Ciudad</label>
                <input type="text" name="ciudad" class="form-control" value="<?php echo $fila['ciudad']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">País</label>
                <input type="text" name="pais" class="form-control" value="<?php echo $fila['pais']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Habitantes</label>
                <input type="number" name="habitantes" class="form-control" value="<?php echo $fila['habitantes']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Superficie</label>
                <input type="text" name="superficie" class="form-control" value="<?php echo $fila['superficie']; ?>" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="tieneMetro" class="form-check-input" id="metro" <?php echo $fila['tieneMetro'] == 1 ? "checked" : ""; ?>>
                <label class="form-check-label" for="metro">Tiene Metro</label>
            </div>
            <button type="submit" name="actualizar" class="btn btn-warning">Actualizar</button>
            <a href="listar.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
    </body>
</html>