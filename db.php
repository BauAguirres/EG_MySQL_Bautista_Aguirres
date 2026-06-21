<?php
    $servidor = "localhost";
    $usuario = "root";
    $clave = "";
    $baseDatos = "Capitales";

    $conexion = mysqli_connect($servidor, $usuario, $clave);
    mysqli_select_db($conexion, $baseDatos) or die("No se pudo seleccionar la base: " . mysqli_error($conexion));
?>