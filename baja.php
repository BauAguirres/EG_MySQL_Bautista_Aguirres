<?php
include_once "db.php";

$id = $_GET['id'];
$consulta = "DELETE FROM ciudades WHERE id = $id";
mysqli_query($conexion, $consulta) or die("Error al eliminar: " . mysqli_error($conexion));
mysqli_close($conexion);
header("Location: listar.php");
exit;
?>