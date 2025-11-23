// ==============================
// GESTION DE HABITACIONES
// ==============================

// AGREGAR HABITACION
$('#agregarHabitacion').submit(function () {
    var tipo_habitacion_id = $('#tipo_habitacion_id').val();
    var numero_habitacion = $('#numero_habitacion').val();

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            tipo_habitacion_id: tipo_habitacion_id,
            numero_habitacion: numero_habitacion,
            agregar_habitacion: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#agregarHabitacion').modal('hide');
                window.location.href = 'index.php?gestion_habitaciones';
            } else {
                $('.respuesta').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });

    return false;
});

// EDITAR HABITACION - CARGAR DATOS
$(document).on('click', '#editarHabitacionBtn', function (e) {
    e.preventDefault();

    var habitacion_id = $(this).data('id');
    console.log(habitacion_id);

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            habitacion_id: habitacion_id,
            habitacion: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#editar_tipo_habitacion').val(response.tipo_habitacion_id);
                $('#editar_numero_habitacion').val(response.numero_habitacion);
                $('#editar_habitacion_id').val(habitacion_id);
            } else {
                $('.respuesta_edicion').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });
});

// EDITAR HABITACION - ENVIAR DATOS
$('#formularioEditarHabitacion').submit(function () {
    var tipo_habitacion_id = $('#editar_tipo_habitacion').val();
    var numero_habitacion = $('#editar_numero_habitacion').val();
    var habitacion_id = $('#editar_habitacion_id').val();

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            tipo_habitacion_id: tipo_habitacion_id,
            numero_habitacion: numero_habitacion,
            habitacion_id: habitacion_id,
            editar_habitacion: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#editarHabitacion').modal('hide');
                window.location.href = 'index.php?gestion_habitaciones';
            } else {
                $('.respuesta').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });

    return false;
});

// OBTENER HABITACIONES POR TIPO
function obtener_habitaciones(val) {
    $.ajax({
        type: 'post',
        url: 'ajax.php',
        data: {
            tipo_habitacion_id: val,
            tipo_habitacion: ''
        },
        success: function (response) {
            $('#numero_habitacion').html(response);
        }
    });
}

// ==============================
// RESERVACIONES
// ==============================

// PROCESAMIENTO DE RESERVA
$('#reserva').submit(function () {
    var tipo_habitacion_id = $('#tipo_habitacion').val();
    var tipo_habitacion = $("#tipo_habitacion :selected").text();
    var habitacion_id = $('#numero_habitacion').val();
    var numero_habitacion = $("#numero_habitacion :selected").text();
    var fecha_check_in = $('#fecha_check_in').val();
    var fecha_check_out = $('#fecha_check_out').val();
    var primer_nombre = $('#primer_nombre').val();
    var apellido = $('#apellido').val();
    var contacto = $('#contacto').val();
    var email = $('#email').val();
    var tipo_identificacion_id = $('#tipo_identificacion_id').val();
    var numero_identificacion = $('#numero_identificacion').val();
    var direccion = $('#direccion').val();
    var precio_total = document.getElementById('precio_total').innerHTML;

    if (!numero_habitacion && !primer_nombre && !contacto && !numero_identificacion && !direccion) {
        $('.respuesta').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>Por favor complete todos los campos obligatorios</div>');
    } else {
        $.ajax({
            type: 'post',
            url: 'ajax.php',
            dataType: 'JSON',
            data: {
                tipo_habitacion_id: tipo_habitacion_id,
                habitacion_id: habitacion_id,
                check_in: fecha_check_in,
                check_out: fecha_check_out,
                precio_total: precio_total,
                nombre: primer_nombre + ' ' + apellido,
                contacto: contacto,
                email: email,
                tipo_identificacion_id: tipo_identificacion_id,
                numero_identificacion: numero_identificacion,
                direccion: direccion,
                reserva: ''
            },
            success: function (response) {
                if (response.hecho == true) {
                    $('#obtenerNombreCliente').html(primer_nombre + ' ' + apellido);
                    $('#obtenerTipoHabitacion').html(tipo_habitacion);
                    $('#obtenerNumeroHabitacion').html(numero_habitacion);
                    $('#obtenerCheckIn').html(fecha_check_in);
                    $('#obtenerCheckOut').html(fecha_check_out);
                    $('#obtenerPrecioTotal').html(precio_total);
                    $('#obtenerEstadoPago').html("No pagado");
                    $('#confirmacionReserva').modal('show');
                    document.getElementById("reserva").reset();
                } else {
                    $('.respuesta').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
                }
            }
        });
    }

    return false;
});

// OBTENER PRECIO DE HABITACIÓN
function obtener_precio(val) {
    $.ajax({
        type: 'post',
        url: 'ajax.php',
        data: {
            habitacion_id: val,
            precio_habitacion: ''
        },
        success: function (response) {
            $('#precio').html(response);
            var dias = document.getElementById('dias_estadia').innerHTML;
            $('#precio_total').html(response * dias);
        }
    });
}

// ==============================
// CHECK-IN / CHECK-OUT
// ==============================

// CHECK-IN DE HABITACION
$(document).on('click', '#checkInHabitacion', function (e) {
    e.preventDefault();

    var habitacion_id = $(this).data('id');

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            habitacion_id: habitacion_id,
            habitacion_reservada: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#habitacion_id').val(habitacion_id);
                $('#obtenerNombreCliente').html(response.nombre);
                $('#obtenerTipoHabitacion').html(response.tipo_habitacion);
                $('#obtenerNumeroHabitacion').html(response.numero_habitacion);
                $('#obtenerCheckIn').html(response.check_in);
                $('#obtenerCheckOut').html(response.check_out);
                $('#obtenerPrecioTotal').html(response.precio_total + '/-');
                $('#obtenerIDReserva').val(response.reserva_id);
                $('#checkIn').modal('show');
            } else {
                alert(response.datos);
            }
        }
    });
});

// PAGO ADELANTADO - CHECK-IN
$('#pagoAdelantado').submit(function () {
    var reserva_id = $('#obtenerIDReserva').val();
    var pago_adelantado = $('#pago_adelantado').val();

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            reserva_id: reserva_id,
            pago_adelantado: pago_adelantado,
            check_in_habitacion: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#checkIn').modal('hide');
                window.location.href = 'index.php?gestion_habitaciones';
            } else {
                $('.respuesta-pago').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });

    return false;
});

// CHECK-OUT DE HABITACION
$(document).on('click', '#checkOutHabitacion', function (e) {
    e.preventDefault();

    var habitacion_id = $(this).data('id');

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            habitacion_id: habitacion_id,
            habitacion_reservada: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#obtenerNombreCliente_n').html(response.nombre);
                $('#obtenerTipoHabitacion_n').html(response.tipo_habitacion);
                $('#obtenerNumeroHabitacion_n').html(response.numero_habitacion);
                $('#obtenerCheckIn_n').html(response.check_in);
                $('#obtenerCheckOut_n').html(response.check_out);
                $('#obtenerPrecioTotal_n').html(response.precio_total + '/-');
                $('#obtenerPrecioPendiente_n').html(response.precio_pendiente + '/-');
                $('#obtenerIdReserva_n').val(response.reserva_id);
                $('#checkOut').modal('show');
            } else {
                alert(response.datos);
            }
        }
    });
});

// PROCESAR CHECK-OUT
$('#checkOutHabitacion_n').submit(function () {
    var reserva_id = $('#obtenerIdReserva_n').val();
    var monto_pendiente = $('#monto_pendiente').val();

    console.log(reserva_id);

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            reserva_id: reserva_id,
            monto_pendiente: monto_pendiente,
            check_out_habitacion: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#checkIn').modal('hide');
                window.location.href = 'index.php?gestion_habitaciones';
            } else {
                $('.respuesta-checkout').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });

    return false;
});

// ==============================
// DETALLES DEL CLIENTE
// ==============================

$(document).on('click', '#detallesCliente', function (e) {
    e.preventDefault();

    var habitacion_id = $(this).data('id');
    console.log(habitacion_id);

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            habitacion_id: habitacion_id,
            detallesCliente: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#nombre_cliente').html(response.nombre_cliente);
                $('#contacto_cliente').html(response.contacto);
                $('#email_cliente').html(response.email);
                $('#tipo_identificacion_cliente').html(response.tipo_identificacion_id);
                $('#numero_identificacion_cliente').html(response.numero_identificacion);
                $('#direccion_cliente').html(response.direccion);
                $('#precio_pendiente').html(response.precio_pendiente);
            } else {
                $('.respuesta_edicion').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });
});

// ==============================
// GESTION DE QUEJAS
// ==============================

// AGREGAR QUEJA
$('#formAgregarQueja').submit(function () {
    var nombre_quejoso = $('#nombre_quejoso').val();
    var tipo_queja = $('#tipo_queja').val();
    var descripcion_queja = $('#descripcion_queja').val();

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            nombre_quejoso: nombre_quejoso,
            tipo_queja: tipo_queja,
            queja: descripcion_queja,
            agregar_queja: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#agregarQueja').modal('hide');
                window.location.href = 'index.php?quejas';
            } else {
                $('.respuesta').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });

    return false;
});

// EDITAR QUEJA - CARGAR DATOS
$(document).on('click', '#editarQuejaBtn', function (e) {
    e.preventDefault();

    var queja_id = $(this).data('id');
    console.log(queja_id);

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            queja_id: queja_id,
            obtener_queja: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#editar_nombre_quejoso').val(response.nombre_quejoso);
                $('#editar_tipo_queja').val(response.tipo_queja);
                $('#editar_descripcion_queja').val(response.queja);
                $('#editar_queja_id').val(queja_id);
            } else {
                $('.respuesta_edicion').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });
});

// EDITAR QUEJA - ENVIAR DATOS
$('#formularioEditarQueja').submit(function () {
    var nombre_quejoso = $('#editar_nombre_quejoso').val();
    var tipo_queja = $('#editar_tipo_queja').val();
    var descripcion_queja = $('#editar_descripcion_queja').val();
    var queja_id = $('#editar_queja_id').val();

    $.ajax({
        type: 'post',
        url: 'ajax.php',
        dataType: 'JSON',
        data: {
            queja_id: queja_id,
            nombre_quejoso: nombre_quejoso,
            tipo_queja: tipo_queja,
            queja: descripcion_queja,
            editar_queja: ''
        },
        success: function (response) {
            if (response.hecho == true) {
                $('#editarQueja').modal('hide');
                window.location.href = 'index.php?quejas';
            } else {
                $('.respuesta_edicion').html('<div class="alert bg-danger alert-dismissable" role="alert"><em class="fa fa-lg fa-warning">&nbsp;</em>' + response.datos + '</div>');
            }
        }
    });

    return false;
});

// ==============================
// VALIDACIONES
// ==============================

// VALIDACION DE IDENTIFICACION
function validarIdentificacion(val) {
    // ETIQUETA: Configurar campo según tipo de identificación
    if (val == 1) {
        document.getElementById('numero_identificacion').setAttribute('type', 'number');
        document.getElementById('numero_identificacion').setAttribute('data-minlength', '9');
        document.getElementById('numero_identificacion').setAttribute('placeholder', "01234567-8");
        document.getElementById('numero_identificacion').setAttribute('data-error', "Ingrese un DUI válido (9 dígitos)");
    } else if (val == 2) {
        document.getElementById('numero_identificacion').setAttribute('type', 'text');
        document.getElementById('numero_identificacion').setAttribute('data-minlength', '8');
        document.getElementById('numero_identificacion').setAttribute('placeholder', "Pasaporte123");
        document.getElementById('numero_identificacion').setAttribute('data-error', "Ingrese un número de pasaporte válido");
    } else if (val == 3) {
        document.getElementById('numero_identificacion').setAttribute('type', 'text');
        document.getElementById('numero_identificacion').setAttribute('data-minlength', '14');
        document.getElementById('numero_identificacion').setAttribute('placeholder', "0614-190786-101-3");
        document.getElementById('numero_identificacion').setAttribute('data-error', "Ingrese un NIT válido");
    } else if (val == 4) {
        document.getElementById('numero_identificacion').setAttribute('type', 'text');
        document.getElementById('numero_identificacion').setAttribute('data-minlength', '16');
        document.getElementById('numero_identificacion').setAttribute('placeholder', "RJ29 20210040869");
        document.getElementById('numero_identificacion').setAttribute('data-error', "Ingrese un número de licencia válido de 16 caracteres (incluyendo espacio)");
    }
}