<?php
include_once 'db.php';

if (isset($_POST['login'])) {
    $usuario = $_POST['usuario'];
    $contrasena = $_POST['contrasena'];
    
    echo $usuario;
    echo $contrasena;

    $query = "SELECT * FROM usuario WHERE usuario = '$usuario' AND contrasena='$contrasena'";
    $result = mysqli_query($conexion, $query);

    $detalles_usuario = mysqli_fetch_assoc($result);

    if($detalles_usuario['usuario'] == 'admin') {
        header('Location: index.php?gestion_habitaciones');
    } else {
        header('Location: login.php');
    }
}
?>
