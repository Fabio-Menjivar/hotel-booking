<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><em class="fa fa-home"></em></a></li>
            <li class="active">Administrar Habitaciones</li>
        </ol>
    </div>

    <br>

    <div class="row">
        <div class="col-lg-12">
            <div id="success"></div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Administrar Habitaciones
                    <button class="btn btn-secondary pull-right" style="border-radius:0%" data-toggle="modal" data-target="#agregarHabitacion">Agregar Habitaciones</button>
                </div>
                <div class="panel-body">
                    <?php
                    if (isset($_GET['error'])) {
                        echo "<div class='alert alert-danger'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Error al Eliminar!
                            </div>";
                    }
                    if (isset($_GET['exito'])) {
                        echo "<div class='alert alert-success'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Eliminado Correctamente!
                            </div>";
                    }
                    ?>
                    <table class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%" id="habitaciones">
                        <thead>
                        <tr>
                            <th>Número de Habitación</th>
                            <th>Tipo de Habitación</th>
                            <th>Estado de Reserva</th>
                            <th>Entrada</th>
                            <th>Salida</th>
                            <th>Acción</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $consulta_habitaciones = "SELECT * FROM habitacion NATURAL JOIN tipo_habitacion WHERE estado_eliminacion = 0";
                        $resultado_habitaciones = mysqli_query($conexion, $consulta_habitaciones);
                        if (mysqli_num_rows($resultado_habitaciones) > 0) {
                            while ($habitacion = mysqli_fetch_assoc($resultado_habitaciones)) { ?>
                                <tr>
                                    <td><?php echo $habitacion['numero_habitacion'] ?></td>
                                    <td><?php echo $habitacion['tipo_habitacion'] ?></td>
                                    <td>
                                        <?php
                                        if ($habitacion['estado'] == 0 || $habitacion['estado'] === NULL) {
                                            echo '<a href="index.php?reservacion&habitacion_id=' . $habitacion['habitacion_id'] . '&tipo_habitacion_id=' . $habitacion['tipo_habitacion_id'] . '" class="btn btn-success" style="border-radius:0%">Reservar</a>';
                                        } else {
                                            echo '<a href="#" class="btn btn-danger" style="border-radius:0%">Reservado</a>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($habitacion['estado'] == 1 && $habitacion['estado_check_in'] == 0) {
                                            echo '<button class="btn btn-warning" id="checkInHabitacion"  data-id="' . $habitacion['habitacion_id'] . '" data-toggle="modal" style="border-radius:0%" data-target="#checkIn">Check In</button>';
                                        } elseif ($habitacion['estado'] == 0 || $habitacion['estado'] === NULL) {
                                            echo '-';
                                        } else {
                                            echo '<a href="#" class="btn btn-danger" style="border-radius:0%">Check In Realizado</a>';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php
                                        if ($habitacion['estado'] == 1 && $habitacion['estado_check_in'] == 1) {
                                            echo '<button class="btn btn-primary" style="border-radius:0%" id="checkOutHabitacion" data-id="' . $habitacion['habitacion_id'] . '">Check Out</button>';
                                        } elseif ($habitacion['estado'] == 0 || $habitacion['estado'] === NULL) {
                                            echo '-';
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <button title="Editar Información de la Habitación" style="border-radius:60px;" data-toggle="modal"
                                                data-target="#editarHabitacion" data-id="<?php echo $habitacion['habitacion_id']; ?>"
                                                id="editarHabitacionBtn" class="btn btn-info"><i class="fa fa-pencil"></i></button>
                                        <?php
                                        if ($habitacion['estado'] == 1) {
                                            echo '<button title="Información del Cliente" data-toggle="modal" data-target="#modalDetallesCliente" data-id="' . $habitacion['habitacion_id'] . '" id="detallesCliente" class="btn btn-warning" style="border-radius:60px;"><i class="fa fa-eye"></i></button>';
                                        }
                                        ?>
                                        <a href="ajax.php?eliminar_habitacion=<?php echo $habitacion['habitacion_id']; ?>" class="btn btn-danger" style="border-radius:60px;" onclick="return confirm('¿Está Seguro?')"><i class="fa fa-trash" alt="eliminar"></i></a>
                                    </td>
                                </tr>
                            <?php }
                        } else {
                            echo "No Hay Habitaciones";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="agregarHabitacion" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Agregar Nueva Habitación</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form id="agregarHabitacion" data-toggle="validator" role="form">
                                <div class="respuesta"></div>
                                <div class="form-group">
                                    <label>Tipo de Habitación</label>
                                    <select class="form-control" id="tipo_habitacion_id" required data-error="Seleccione Tipo de Habitación">
                                        <option selected disabled>Seleccione Tipo de Habitación</option>
                                        <?php
                                        $query = "SELECT * FROM tipo_habitacion";
                                        $result = mysqli_query($conexion, $query);
                                        if (mysqli_num_rows($result) > 0) {
                                            while ($tipo_habitacion = mysqli_fetch_assoc($result)) {
                                                echo '<option value="' . $tipo_habitacion['tipo_habitacion_id'] . '">' . $tipo_habitacion['tipo_habitacion'] . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group">
                                    <label>Número de Habitación</label>
                                    <input class="form-control" placeholder="Número de Habitación" id="numero_habitacion" data-error="Ingrese Número de Habitación" required>
                                    <div class="help-block with-errors"></div>
                                </div>
                                <button class="btn btn-success pull-right">Agregar Habitación</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="editarHabitacion" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Editar Habitación</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form id="formularioEditarHabitacion" data-toggle="validator" role="form">
                                <div class="respuesta_edicion"></div>
                                <div class="form-group">
                                    <label>Tipo de Habitación</label>
                                    <select class="form-control" id="editar_tipo_habitacion" required data-error="Seleccione Tipo de Habitación">
                                        <option selected disabled>Seleccione Tipo de Habitación</option>
                                        <?php
                                        $query = "SELECT * FROM tipo_habitacion";
                                        $result = mysqli_query($conexion, $query);
                                        if (mysqli_num_rows($result) > 0) {
                                            while ($tipo_habitacion = mysqli_fetch_assoc($result)) {
                                                echo '<option value="' . $tipo_habitacion['tipo_habitacion_id'] . '">' . $tipo_habitacion['tipo_habitacion'] . '</option>';
                                            }
                                        }
                                        ?>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group">
                                    <label>Número de Habitación</label>
                                    <input class="form-control" placeholder="Número de Habitación" id="editar_numero_habitacion" required data-error="Ingrese Número de Habitación">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <input type="hidden" id="editar_habitacion_id">
                                <button class="btn btn-success pull-right">Editar Habitación</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modalDetallesCliente" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center"><b>Detalles del Cliente</b></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-responsive table-bordered">
                                <tbody>
                                <tr><td><b>Nombre</b></td><td id="nombre_cliente"></td></tr>
                                <tr><td><b>Número de Contacto</b></td><td id="contacto_cliente"></td></tr>
                                <tr><td><b>Correo Electrónico</b></td><td id="email_cliente"></td></tr>
                                <tr><td><b>Tipo de Documento</b></td><td id="tipo_identificacion_cliente"></td></tr>
                                <tr><td><b>Número de Documento</b></td><td id="numero_identificacion_cliente"></td></tr>
                                <tr><td><b>Dirección</b></td><td id="direccion_cliente"></td></tr>
                                <tr><td><b>Monto Restante</b></td><td id="precio_pendiente"></td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="checkIn" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center"><b>Check In de Habitación</b></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-responsive table-bordered">
                                <tbody>
                                <tr><td><b>Nombre del Cliente</b></td><td id="obtenerNombreCliente"></td></tr>
                                <tr><td><b>Tipo de Habitación</b></td><td id="obtenerTipoHabitacion"></td></tr>
                                <tr><td><b>Número de Habitación</b></td><td id="obtenerNumeroHabitacion"></td></tr>
                                <tr><td><b>Entrada</b></td><td id="obtenerCheckIn"></td></tr>
                                <tr><td><b>Salida</b></td><td id="obtenerCheckOut"></td></tr>
                                <tr><td><b>Precio Total</b></td><td id="obtenerPrecioTotal"></td></tr>
                                </tbody>
                            </table>
                            <form role="form" id="pagoAdelantado">
                                <div class="respuesta-pago"></div>
                                <div class="form-group col-lg-12">
                                    <label>Pago por Adelantado</label>
                                    <input type="number" class="form-control" id="pago_adelantado" placeholder="Ingrese Monto Aquí..">
                                </div>
                                <input type="hidden" id="obtenerIDReserva" value="">
                                <button type="submit" class="btn btn-primary pull-right">Pagar & Check In</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="checkOut" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title text-center"><b>Check Out de Habitación</b></h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-responsive table-bordered">
                                <tbody>
                                <tr><td><b>Nombre del Cliente</b></td><td id="obtenerNombreCliente_n"></td></tr>
                                <tr><td><b>Tipo de Habitación</b></td><td id="obtenerTipoHabitacion_n"></td></tr>
                                <tr><td><b>Número de Habitación</b></td><td id="obtenerNumeroHabitacion_n"></td></tr>
                                <tr><td><b>Entrada</b></td><td id="obtenerCheckIn_n"></td></tr>
                                <tr><td><b>Salida</b></td><td id="obtenerCheckOut_n"></td></tr>
                                <tr><td><b>Monto Total</b></td><td id="obtenerPrecioTotal_n"></td></tr>
                                <tr><td><b>Monto Restante</b></td><td id="obtenerPrecioPendiente_n"></td></tr>
                                </tbody>
                            </table>
                            <form role="form" id="checkOutHabitacion_n" data-toggle="validator">
                                <div class="respuesta-checkout"></div>
                                <div class="form-group col-lg-12">
                                    <label><b>Pago Restante</b></label>
                                    <input type="text" class="form-control" id="monto_pendiente" placeholder="Pago Restante" required data-error="Ingrese Monto Restante">
                                    <div class="help-block with-errors"></div>
                                </div>
                                <input type="hidden" id="obtenerIdReserva_n" value="">
                                <button type="submit" class="btn btn-primary pull-right">Proceder a Check Out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>