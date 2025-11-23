<?php
include_once 'db.php';
session_start();

// ==============================
// LOGIN
// ==============================

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $contrasena = $_POST['contrasena'];

    if (!$email && !$contrasena) {
        header('Location:login.php?vacio');
    } else {
        $contrasena = md5($contrasena);
        $query = "SELECT * FROM usuario WHERE usuario = '$email' OR email='$email' AND contrasena='$contrasena'";
        $result = mysqli_query($conexion, $query);
        if (mysqli_num_rows($result) == 1) {
            $usuario = mysqli_fetch_assoc($result);
            $_SESSION['usuario'] = $usuario['usuario'];
            $_SESSION['usuario_id'] = $usuario['id'];
            header('Location:index.php?panel');
        } else {
            header('Location:login.php?errorInicio');
        }
    }
}

// ==============================
// GESTION DE HABITACIONES
// ==============================

// AGREGAR HABITACION
if (isset($_POST['agregar_habitacion'])) {
    $tipo_habitacion_id = $_POST['tipo_habitacion_id'];
    $numero_habitacion = $_POST['numero_habitacion'];

    if ($numero_habitacion != '') {
        $sql = "SELECT * FROM habitacion WHERE numero_habitacion = '$numero_habitacion'";
        if (mysqli_num_rows(mysqli_query($conexion, $sql)) >= 1) {
            $respuesta['hecho'] = false;
            $respuesta['datos'] = "El número de habitación ya existe";
        } else {
            $query = "INSERT INTO habitacion (tipo_habitacion_id,numero_habitacion) VALUES ('$tipo_habitacion_id','$numero_habitacion')";
            $result = mysqli_query($conexion, $query);

            if ($result) {
                $respuesta['hecho'] = true;
                $respuesta['datos'] = 'Habitación agregada exitosamente';
            } else {
                $respuesta['hecho'] = false;
                $respuesta['datos'] = "Error en la base de datos";
            }
        }
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Por favor, ingrese el número de habitación";
    }

    echo json_encode($respuesta);
}

// OBTENER DATOS HABITACION
if (isset($_POST['habitacion'])) {
    $habitacion_id = $_POST['habitacion_id'];

    $sql = "SELECT * FROM habitacion WHERE habitacion_id = '$habitacion_id'";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        $habitacion = mysqli_fetch_assoc($result);
        $respuesta['hecho'] = true;
        $respuesta['numero_habitacion'] = $habitacion['numero_habitacion'];
        $respuesta['tipo_habitacion_id'] = $habitacion['tipo_habitacion_id'];
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Error en la base de datos";
    }

    echo json_encode($respuesta);
}

// EDITAR HABITACION
if (isset($_POST['editar_habitacion'])) {
    $tipo_habitacion_id = $_POST['tipo_habitacion_id'];
    $numero_habitacion = $_POST['numero_habitacion'];
    $habitacion_id = $_POST['habitacion_id'];

    if ($numero_habitacion != '') {
        $query = "UPDATE habitacion SET numero_habitacion = '$numero_habitacion',tipo_habitacion_id = '$tipo_habitacion_id' where habitacion_id = '$habitacion_id'";
        $result = mysqli_query($conexion, $query);

        if ($result) {
            $respuesta['hecho'] = true;
            $respuesta['datos'] = 'Habitación editada correctamente';
        } else {
            $respuesta['hecho'] = false;
            $respuesta['datos'] = "Error en la base de datos";
        }
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Por favor, ingrese el número de habitación";
    }

    echo json_encode($respuesta);
}

// ELIMINAR HABITACION
if (isset($_GET['eliminar_habitacion'])) {
    $habitacion_id = $_GET['eliminar_habitacion'];
    $sql = "UPDATE habitacion set estado_eliminacion = '1' WHERE habitacion_id = '$habitacion_id' AND estado IS NULL";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        header("Location:index.php?gestion_habitaciones&exito");
    } else {
        header("Location:index.php?gestion_habitaciones&error");
    }
}

// OBTENER HABITACIONES POR TIPO
if (isset($_POST['tipo_habitacion'])) {
    $tipo_habitacion_id = $_POST['tipo_habitacion_id'];

    $sql = "SELECT * FROM habitacion WHERE tipo_habitacion_id = '$tipo_habitacion_id' AND estado IS NULL AND estado_eliminacion = '0'";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        echo "<option selected disabled>Seleccione tipo de habitación</option>";
        while ($habitacion = mysqli_fetch_assoc($result)) {
            echo "<option value='" . $habitacion['habitacion_id'] . "'>" . $habitacion['numero_habitacion'] . "</option>";
        }
    } else {
        echo "<option>No disponible</option>";
    }
}

// OBTENER PRECIO HABITACION
if (isset($_POST['precio_habitacion'])) {
    $habitacion_id = $_POST['habitacion_id'];

    $sql = "SELECT * FROM habitacion NATURAL JOIN tipo_habitacion WHERE habitacion_id = '$habitacion_id'";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        $habitacion = mysqli_fetch_assoc($result);
        echo $habitacion['precio'];
    } else {
        echo "0";
    }
}

// ==============================
// RESERVACIONES
// ==============================

// PROCESAR RESERVA
if (isset($_POST['reserva'])) {
    $habitacion_id = $_POST['habitacion_id'];
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $precio_total = $_POST['precio_total'];
    $nombre = $_POST['nombre'];
    $contacto = $_POST['contacto'];
    $email = $_POST['email'];
    $tipo_identificacion_id = $_POST['tipo_identificacion_id'];
    $numero_identificacion = $_POST['numero_identificacion'];
    $direccion = $_POST['direccion'];

    $cliente_sql = "INSERT INTO cliente (nombre_cliente,contacto,email,tipo_identificacion_id,numero_identificacion,direccion) VALUES ('$nombre','$contacto','$email','$tipo_identificacion_id','$numero_identificacion','$direccion')";
    $cliente_result = mysqli_query($conexion, $cliente_sql);

    if ($cliente_result) {
        $cliente_id = mysqli_insert_id($conexion);
        $reserva_sql = "INSERT INTO reserva (cliente_id,habitacion_id,check_in,check_out,precio_total,precio_pendiente) VALUES ('$cliente_id','$habitacion_id','$check_in','$check_out','$precio_total','$precio_total')";
        $reserva_result = mysqli_query($conexion, $reserva_sql);
        if ($reserva_result) {
            $estado_habitacion_sql = "UPDATE habitacion SET estado = '1' WHERE habitacion_id = '$habitacion_id'";
            if (mysqli_query($conexion, $estado_habitacion_sql)) {
                $respuesta['hecho'] = true;
                $respuesta['datos'] = 'Reserva realizada correctamente';
            } else {
                $respuesta['hecho'] = false;
                $respuesta['datos'] = "Error en el cambio de estado de la habitación";
            }
        } else {
            $respuesta['hecho'] = false;
            $respuesta['datos'] = "Error en la base de datos (reserva)";
        }
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Error al agregar cliente";
    }

    echo json_encode($respuesta);
}

// ==============================
// DETALLES DEL CLIENTE
// ==============================

if (isset($_POST['detallesCliente'])) {
    $habitacion_id = $_POST['habitacion_id'];

    if ($habitacion_id != '') {
        $sql = "SELECT * FROM habitacion NATURAL JOIN tipo_habitacion NATURAL JOIN reserva NATURAL JOIN cliente WHERE habitacion_id = '$habitacion_id' AND estado_pago = '0'";
        $result = mysqli_query($conexion, $sql);
        if ($result) {
            $detalles_cliente = mysqli_fetch_assoc($result);
            $tipo_id = $detalles_cliente['tipo_identificacion_id'];
            $query = "select tipo_identificacion from tipo_identificacion where tipo_identificacion_id = '$tipo_id'";
            $result = mysqli_query($conexion, $query);
            $nombre_tipo_id = mysqli_fetch_assoc($result);
            $respuesta['hecho'] = true;
            $respuesta['cliente_id'] = $detalles_cliente['cliente_id'];
            $respuesta['nombre_cliente'] = $detalles_cliente['nombre_cliente'];
            $respuesta['contacto'] = $detalles_cliente['contacto'];
            $respuesta['email'] = $detalles_cliente['email'];
            $respuesta['numero_identificacion'] = $detalles_cliente['numero_identificacion'];
            $respuesta['tipo_identificacion_id'] = $nombre_tipo_id['tipo_identificacion'];
            $respuesta['direccion'] = $detalles_cliente['direccion'];
            $respuesta['precio_pendiente'] = $detalles_cliente['precio_pendiente'];
        } else {
            $respuesta['hecho'] = false;
            $respuesta['datos'] = "Error en la base de datos";
        }

        echo json_encode($respuesta);
    }
}

// ==============================
// CHECK-IN / CHECK-OUT
// ==============================

// OBTENER DATOS HABITACION RESERVADA
if (isset($_POST['habitacion_reservada'])) {
    $habitacion_id = $_POST['habitacion_id'];

    $sql = "SELECT * FROM habitacion NATURAL JOIN tipo_habitacion NATURAL JOIN reserva NATURAL JOIN cliente WHERE habitacion_id = '$habitacion_id' AND estado_pago = '0'";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        $habitacion = mysqli_fetch_assoc($result);
        $respuesta['hecho'] = true;
        $respuesta['reserva_id'] = $habitacion['reserva_id'];
        $respuesta['nombre'] = $habitacion['nombre_cliente'];
        $respuesta['numero_habitacion'] = $habitacion['numero_habitacion'];
        $respuesta['tipo_habitacion'] = $habitacion['tipo_habitacion'];
        $respuesta['check_in'] = date('d M, Y', strtotime($habitacion['check_in']));
        $respuesta['check_out'] = date('d M, Y', strtotime($habitacion['check_out']));
        $respuesta['precio_total'] = $habitacion['precio_total'];
        $respuesta['precio_pendiente'] = $habitacion['precio_pendiente'];
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Error en la base de datos";
    }

    echo json_encode($respuesta);
}

// CHECK-IN HABITACION
if (isset($_POST['check_in_habitacion'])) {
    $reserva_id = $_POST['reserva_id'];
    $pago_adelantado = $_POST['pago_adelantado'];

    if ($reserva_id != '') {
        $query = "select * from reserva where reserva_id = '$reserva_id'";
        $result = mysqli_query($conexion, $query);
        $detalles_reserva = mysqli_fetch_assoc($result);
        $habitacion_id = $detalles_reserva['habitacion_id'];
        $precio_pendiente = $detalles_reserva['precio_total'] - $pago_adelantado;

        $actualizarReserva = "UPDATE reserva SET precio_pendiente = '$precio_pendiente' where reserva_id = '$reserva_id'";
        $result = mysqli_query($conexion, $actualizarReserva);
        if ($result) {
            $actualizarHabitacion = "UPDATE habitacion SET estado_check_in = '1' WHERE habitacion_id = '$habitacion_id'";
            $resultado_actualizacion = mysqli_query($conexion, $actualizarHabitacion);
            if ($resultado_actualizacion) {
                $respuesta['hecho'] = true;
            } else {
                $respuesta['hecho'] = false;
                $respuesta['datos'] = "Error al actualizar el estado de check-in de la habitación";
            }
        } else {
            $respuesta['hecho'] = false;
            $respuesta['datos'] = "Problema en el pago";
        }
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Error con la reserva";
    }
    echo json_encode($respuesta);
}

// ==============================
// GESTION DE QUEJAS
// ==============================

// AGREGAR QUEJA
if (isset($_POST['agregar_queja'])) {
    $nombre_quejoso = $_POST['nombre_quejoso'];
    $tipo_queja = $_POST['tipo_queja'];
    $queja = $_POST['queja'];

    if ($nombre_quejoso != '' && $tipo_queja != '' && $queja != '') {
        $query = "INSERT INTO queja (nombre_quejoso, tipo_queja, queja) VALUES ('$nombre_quejoso','$tipo_queja','$queja')";
        $result = mysqli_query($conexion, $query);

        if ($result) {
            $respuesta['hecho'] = true;
            $respuesta['datos'] = 'Queja agregada exitosamente';
        } else {
            $respuesta['hecho'] = false;
            $respuesta['datos'] = "Error en la base de datos";
        }
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Por favor, complete todos los campos";
    }

    echo json_encode($respuesta);
}

// OBTENER DATOS QUEJA
if (isset($_POST['obtener_queja'])) {
    $queja_id = $_POST['queja_id'];

    $sql = "SELECT * FROM queja WHERE id = '$queja_id'";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        $queja = mysqli_fetch_assoc($result);
        $respuesta['hecho'] = true;
        $respuesta['nombre_quejoso'] = $queja['nombre_quejoso'];
        $respuesta['tipo_queja'] = $queja['tipo_queja'];
        $respuesta['queja'] = $queja['queja'];
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Error en la base de datos";
    }

    echo json_encode($respuesta);
}

// EDITAR QUEJA
if (isset($_POST['editar_queja'])) {
    $queja_id = $_POST['queja_id'];
    $nombre_quejoso = $_POST['nombre_quejoso'];
    $tipo_queja = $_POST['tipo_queja'];
    $queja = $_POST['queja'];

    if ($nombre_quejoso != '' && $tipo_queja != '' && $queja != '') {
        $query = "UPDATE queja SET nombre_quejoso = '$nombre_quejoso', tipo_queja = '$tipo_queja', queja = '$queja' WHERE id = '$queja_id'";
        $result = mysqli_query($conexion, $query);

        if ($result) {
            $respuesta['hecho'] = true;
            $respuesta['datos'] = 'Queja editada correctamente';
        } else {
            $respuesta['hecho'] = false;
            $respuesta['datos'] = "Error en la base de datos";
        }
    } else {
        $respuesta['hecho'] = false;
        $respuesta['datos'] = "Por favor, complete todos los campos";
    }

    echo json_encode($respuesta);
}

// ELIMINAR QUEJA
if (isset($_GET['eliminar_queja'])) {
    $queja_id = $_GET['eliminar_queja'];
    $sql = "DELETE FROM queja WHERE id = '$queja_id'";
    $result = mysqli_query($conexion, $sql);
    if ($result) {
        header("Location:index.php?quejas&exitoEliminar");
    } else {
        header("Location:index.php?quejas&errorEliminar");
    }
}