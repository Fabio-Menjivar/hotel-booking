<?php
include_once "db.php";
session_start();
if (isset($_SESSION['usuario_id'])){
    $usuario_id = $_SESSION['usuario_id'];
    $consulta_usuario = "SELECT * FROM usuario WHERE id = '$usuario_id'";
    $resultado = mysqli_query($conexion, $consulta_usuario);
    $usuario = mysqli_fetch_assoc($resultado);
}else{
    header('Location:login.php');
}
include_once "encabezado.php";
include_once "menu.php";

if (isset($_GET['Administrar_Habitaciones'])){
    include_once "Administrar Habitaciones.php";
}
elseif (isset($_GET['dashboard'])){
    include_once "panel de control.php";
}
elseif (isset($_GET['reservacion'])){
    include_once "reservacion.php";
}
elseif (isset($_GET['quejas'])){
    include_once "quejas.php";
}
elseif (isset($_GET['acerca_de'])){
    include_once "acerca de.php";
}
else{
    include_once "panel de control.php";
}

include_once "pie de pagina.php";
?>