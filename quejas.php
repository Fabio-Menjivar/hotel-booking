<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#">
                    <em class="fa fa-home"></em>
                </a></li>
            <li class="active">Quejas</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Registrar Queja</div>
                <div class="panel-body">
                    <?php
                    if (isset($_GET['error'])) {
                        echo "<div class='alert alert-danger'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Error al registrar la queja!
                            </div>";
                    }
                    if (isset($_GET['exito'])) {
                        echo "<div class='alert alert-success'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Queja registrada exitosamente!
                            </div>";
                    }
                    ?>
                    <form role="form" data-toggle="validator" method="post" action="ajax.php">
                        <div class="row">
                            <div class="form-group col-lg-6">
                                <label>Nombre del quejoso</label>
                                <input type="text" class="form-control" placeholder="Nombre del quejoso" name="nombre_quejoso" required>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Tipo de queja</label>
                                <input type="text" class="form-control" placeholder="Tipo de queja" name="tipo_queja" required>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-lg-12">
                                <label>Describa su queja</label>
                                <textarea class="form-control" name="queja" placeholder="Detalle de la queja" required></textarea>
                            </div>

                        </div>

                        <button type="submit" class="btn btn-lg btn-success" name="crearQueja" style="border-radius:0%">Enviar</button>
                        <button type="reset" class="btn btn-lg btn-danger" style="border-radius:0%">Restablecer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Gestión de Quejas</div>
                <div class="panel-body">
                    <?php
                    if (isset($_GET['errorResolucion'])) {
                        echo "<div class='alert alert-danger'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Error al resolver la queja!
                            </div>";
                    }
                    if (isset($_GET['exitoResolucion'])) {
                        echo "<div class='alert alert-success'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Queja resuelta exitosamente!
                            </div>";
                    }
                    if (isset($_GET['errorEliminar'])) {
                        echo "<div class='alert alert-danger'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Error al eliminar la queja!
                            </div>";
                    }
                    if (isset($_GET['exitoEliminar'])) {
                        echo "<div class='alert alert-success'>
                                <span class='glyphicon glyphicon-info-sign'></span> &nbsp; ¡Queja eliminada exitosamente!
                            </div>";
                    }
                    ?>
                    <table class="table table-striped table-bordered table-responsive" cellspacing="0" width="100%" id="quejas">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Nombre del quejoso</th>
                            <th>Tipo de queja</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php
                        $consulta_quejas = "SELECT * FROM queja";
                        $resultado_quejas = mysqli_query($conexion, $consulta_quejas);
                        if (mysqli_num_rows($resultado_quejas) > 0) {
                            $num = 0;
                            while ($queja = mysqli_fetch_assoc($resultado_quejas)) {
                                $num++
                                ?>
                                <tr>
                                    <td><?php echo $num ?></td>
                                    <td><?php echo $queja['nombre_quejoso'] ?></td>
                                    <td><?php echo $queja['tipo_queja'] ?></td>
                                    <td><?php echo $queja['queja'] ?></td>
                                    <td>
                                        <button title="Editar Queja" style="border-radius:60px;" data-toggle="modal"
                                                data-target="#editarQueja" data-id="<?php echo $queja['id']; ?>"
                                                id="editarQuejaBtn" class="btn btn-info"><i class="fa fa-pencil"></i></button>
                                        <a href="ajax.php?eliminar_queja=<?php echo $queja['id']; ?>" class="btn btn-danger" style="border-radius:60px;" onclick="return confirm('¿Está Seguro de eliminar esta queja?')"><i class="fa fa-trash" alt="eliminar"></i></a>
                                    </td>
                                </tr>
                            <?php }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>No hay quejas registradas</td></tr>";
                        }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div id="editarQueja" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <h4 class="modal-title">Editar Queja</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <form id="formularioEditarQueja" data-toggle="validator" role="form">
                                <div class="respuesta_edicion"></div>
                                <div class="form-group">
                                    <label>Nombre del quejoso</label>
                                    <input type="text" class="form-control" placeholder="Nombre del quejoso" id="editar_nombre_quejoso" required data-error="Ingrese el nombre del quejoso">
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group">
                                    <label>Tipo de queja</label>
                                    <input type="text" class="form-control" placeholder="Tipo de queja" id="editar_tipo_queja" required data-error="Ingrese el tipo de queja">
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group">
                                    <label>Descripción de la queja</label>
                                    <textarea class="form-control" id="editar_descripcion_queja" placeholder="Detalle de la queja" required data-error="Ingrese la descripción de la queja"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <input type="hidden" id="editar_queja_id">
                                <button type="submit" class="btn btn-success pull-right">Editar Queja</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>