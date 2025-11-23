<?php
if (isset($_GET['habitacion_id'])){
    $obtener_habitacion_id = $_GET['habitacion_id'];
    $obtener_habitacion_sql = "SELECT * FROM habitacion NATURAL JOIN tipo_habitacion WHERE habitacion_id = '$obtener_habitacion_id'";
    $obtener_habitacion_result = mysqli_query($conexion,$obtener_habitacion_sql);
    $obtener_habitacion = mysqli_fetch_assoc($obtener_habitacion_result);

    $obtener_tipo_habitacion_id = $obtener_habitacion['tipo_habitacion_id'];
    $obtener_tipo_habitacion = $obtener_habitacion['tipo_habitacion'];
    $obtener_numero_habitacion = $obtener_habitacion['numero_habitacion'];
    $obtener_precio_habitacion = $obtener_habitacion['precio'];
}
?>
<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><em class="fa fa-home"></em></a></li>
            <li class="active">Reservación</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <form role="form" id="reserva" data-toggle="validator">
                <div class="respuesta"></div>
                <div class="col-lg-12">
                    <?php
                    if (isset($_GET['habitacion_id'])){?>
                        <div class="panel panel-default">
                            <div class="panel-heading">Información de la Habitación:
                                <a class="btn btn-secondary pull-right" href="index.php?gestion_habitaciones">Replanificar Reservación</a>
                            </div>
                            <div class="panel-body">
                                <div class="form-group col-lg-6">
                                    <label>Tipo de Habitación</label>
                                    <select class="form-control" id="tipo_habitacion" data-error="Seleccione Tipo de Habitación" required>
                                        <option selected disabled>Seleccione Tipo de Habitación</option>
                                        <option selected value="<?php echo $obtener_tipo_habitacion_id; ?>"><?php echo $obtener_tipo_habitacion; ?></option>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label>Número de Habitación</label>
                                    <select class="form-control" id="numero_habitacion" onchange="obtener_precio(this.value)" required data-error="Seleccione Número de Habitación">
                                        <option selected disabled>Seleccione Número de Habitación</option>
                                        <option selected value="<?php echo $obtener_habitacion_id; ?>"><?php echo $obtener_numero_habitacion; ?></option>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label>Fecha de Entrada</label>
                                    <input type="date" class="form-control" placeholder="mm/dd/yyyy" id="fecha_check_in" data-error="Seleccione Fecha de Entrada" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label>Fecha de Salida</label>
                                    <input type="date" class="form-control" placeholder="mm/dd/yyyy" id="fecha_check_out" data-error="Seleccione Fecha de Salida" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="col-lg-12">
                                    <h4 style="font-weight: bold">Total Días : <span id="dias_estadia">0</span> Días</h4>
                                    <h4 style="font-weight: bold">Precio: <span id="precio"><?php echo $obtener_precio_habitacion; ?></span> /-</h4>
                                    <h4 style="font-weight: bold">Monto Total : <span id="precio_total">0</span> /-</h4>
                                </div>
                            </div>
                        </div>
                    <?php } else{?>
                        <div class="panel panel-default">
                            <div class="panel-heading">Información de la Habitación:
                                <a class="btn btn-secondary pull-right" style="border-radius:0%" href="index.php?reservacion">Replanificar Reservación</a>
                            </div>
                            <div class="panel-body">
                                <div class="form-group col-lg-6">
                                    <label>Tipo de Habitación</label>
                                    <select class="form-control" id="tipo_habitacion" onchange="obtener_habitaciones(this.value);" required data-error="Seleccione Tipo de Habitación">
                                        <option selected disabled>Seleccione Tipo de Habitación</option>
                                        <?php
                                        $query  = "SELECT * FROM tipo_habitacion";
                                        $result = mysqli_query($conexion,$query);
                                        if (mysqli_num_rows($result) > 0){
                                            while ($tipo_habitacion = mysqli_fetch_assoc($result)){
                                                echo '<option value="'.$tipo_habitacion['tipo_habitacion_id'].'">'.$tipo_habitacion['tipo_habitacion'].'</option>';
                                            }}
                                        ?>
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label>Número de Habitación</label>
                                    <select class="form-control" id="numero_habitacion" onchange="obtener_precio(this.value)" required data-error="Seleccione Número de Habitación">
                                    </select>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label>Fecha de Entrada</label>
                                    <input type="date" class="form-control" placeholder="mm/dd/yyyy" id="fecha_check_in" data-error="Seleccione Fecha de Entrada" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label>Fecha de Salida</label>
                                    <input type="date" class="form-control" placeholder="mm/dd/yyyy" id="fecha_check_out" data-error="Seleccione Fecha de Salida" required>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="col-lg-12">
                                    <h4 style="font-weight: bold">Total Días : <span id="dias_estadia">0</span> Días</h4>
                                    <h4 style="font-weight: bold">Precio: <span id="precio">0</span> /-</h4>
                                    <h4 style="font-weight: bold">Monto Total : <span id="precio_total">0</span> /-</h4>
                                </div>
                            </div>
                        </div>
                    <?php }
                    ?>
                    <div class="panel panel-default">
                        <div class="panel-heading">Detalle del Cliente:</div>
                        <div class="panel-body">
                            <div class="form-group col-lg-6">
                                <label>Nombre</label>
                                <input class="form-control" placeholder="Nombre" id="primer_nombre" data-error="Ingrese Nombre" required>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Apellido</label>
                                <input class="form-control" placeholder="Apellido" id="apellido">
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Número de Contacto</label>
                                <input type="number" class="form-control" data-error="Ingrese mínimo 8 dígitos" data-minlength="8" placeholder="Número de Contacto" id="contacto" required>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Correo Electrónico</label>
                                <input type="email" class="form-control" placeholder="Correo Electrónico" id="email" data-error="Ingrese un correo válido" required>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Tipo de Documento</label>
                                <select class="form-control" id="tipo_identificacion_id" data-error="Seleccione Tipo de Documento" required onchange="validarIdentificacion(this.value);">
                                    <option selected disabled>Seleccione Tipo de Documento</option>
                                    <?php
                                    $query  = "SELECT * FROM tipo_identificacion";
                                    $result = mysqli_query($conexion,$query);
                                    if (mysqli_num_rows($result) > 0){
                                        while ($tipo_identificacion = mysqli_fetch_assoc($result)){
                                            echo '<option value="'.$tipo_identificacion['tipo_identificacion_id'].'">'.$tipo_identificacion['tipo_identificacion'].'</option>';
                                        }}
                                    ?>
                                </select>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-lg-6">
                                <label>Número de Documento</label>
                                <input type="text" class="form-control" placeholder="Número de Documento" id="numero_identificacion" data-error="Ingrese un número válido" required>
                                <div class="help-block with-errors"></div>
                            </div>

                            <div class="form-group col-lg-12">
                                <label>Dirección Residencial</label>
                                <input type="text" class="form-control" placeholder="Dirección Completa" id="direccion" required>
                                <div class="help-block with-errors"></div>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-lg btn-success pull-right" style="border-radius:0%">Enviar</button>
                </div>
            </form>
        </div>
    </div>
    <script>
// Calcular dias de estadia automaticamente
function calcularDias() {
    var checkIn = document.getElementById('fecha_check_in').value;
    var checkOut = document.getElementById('fecha_check_out').value;
    var precio = document.getElementById('precio').innerHTML;
    
    if (checkIn && checkOut) {
        var fechaInicio = new Date(checkIn);
        var fechaFin = new Date(checkOut);
        
        // Validar que la fecha de salida sea mayor a la de entrada
        if (fechaFin <= fechaInicio) {
            alert('La fecha de salida debe ser posterior a la fecha de entrada');
            document.getElementById('fecha_check_out').value = '';
            document.getElementById('dias_estadia').innerHTML = '0';
            document.getElementById('precio_total').innerHTML = '0';
            return;
        }
        
        // Calcular diferencia en dias
        var diferenciaTiempo = fechaFin.getTime() - fechaInicio.getTime();
        var diferenciaDias = Math.ceil(diferenciaTiempo / (1000 * 3600 * 24));
        
        document.getElementById('dias_estadia').innerHTML = diferenciaDias;
        
        // Calcular precio total
        if (precio && !isNaN(precio)) {
            var precioTotal = diferenciaDias * parseFloat(precio);
            document.getElementById('precio_total').innerHTML = precioTotal;
        }
    }
}

// Establecer fecha minima (hoy) para los campos de fecha
window.onload = function() {
    var today = new Date();
    var dd = String(today.getDate()).padStart(2, '0');
    var mm = String(today.getMonth() + 1).padStart(2, '0');
    var yyyy = today.getFullYear();
    
    today = yyyy + '-' + mm + '-' + dd;
    
    document.getElementById('fecha_check_in').setAttribute('min', today);
    document.getElementById('fecha_check_out').setAttribute('min', today);
    
    // Agregar event listeners para el cálculo automático
    document.getElementById('fecha_check_in').addEventListener('change', function() {
        var checkIn = this.value;
        if (checkIn) {
            document.getElementById('fecha_check_out').setAttribute('min', checkIn);
            calcularDias();
        }
    });
    
    document.getElementById('fecha_check_out').addEventListener('change', calcularDias);
};
</script>
</div>