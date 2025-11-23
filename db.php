<?php
$conexion = mysqli_connect("localhost","root","","sistemahotel");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>