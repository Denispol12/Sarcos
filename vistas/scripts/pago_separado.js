var tabla;

function init() {
    mostrarform(false);
    listar();

    // Cuando se envíe el formulario, llamamos a guardaryeditar
    $("#formulario").on("submit", function (e) {
        guardaryeditar(e);
    });

    // Cuando el usuario escriba en el buscador de cliente
    $("#busquedaCliente").on("keyup", function () {
        var termino = $(this).val().trim();
        if (termino.length >= 2) {
            // Llamar por AJAX a buscarCliente
            $.ajax({
                url: "../ajax/pago_separado.php?op=buscarCliente",
                type: "POST",
                data: { termino: termino },
                success: function (data) {
                    // 'data' debe ser un JSON válido
                    console.log("Respuesta del servidor:", data); // Para depurar
                    try {
                        var clientes = JSON.parse(data);
                        mostrarSugerencias(clientes);
                    } catch (e) {
                        console.error("No se pudo parsear la respuesta como JSON:", e);
                    }
                },
                error: function (err) {
                    console.error("Error en AJAX:", err);
                }
            });
        } else {
            $("#suggestions").hide();
        }

        //cargamos los items al select metodoPago
        $.post("../ajax/venta.php?op=selectMetodoPago", function (r) {
            $("#id_metodo_pago").html(r);
            $('#id_metodo_pago').selectpicker('refresh');
        });

        //cargamos los items al select tienda1
        $.post("../ajax/usuario.php?op=selectTienda", function (r) {
            $("#id_tienda1").html(r);
            $("#id_tienda1").selectpicker('refresh');
        });

    });


    // Cuando se cambie el crédito seleccionado, buscar la próxima cuota pendiente
    $("#id_separado").on("change", function () {
        var id_separado = $(this).val();
        if (id_separado) {
            $.post("../ajax/pago_separado.php?op=mostrarDeudaRestante", { id_separado: id_separado }, function (data) {
                var info = JSON.parse(data);
                if (info && info.deuda_restante !== null) {
                    // Mostramos la deuda restante en detalle y en el monto a pagar
                    $("#detalle_cuota").val("Deuda restante: " + info.deuda_restante);
                    $("#monto_pago").val("");
                    // Guardamos el valor máximo permitido (deuda restante) en un atributo data
                    $("#monto_pago").data("max", parseFloat(info.deuda_restante));

                    // Al modificar el monto, se valida que no exceda la deuda restante
                    $("#monto_pago").off("input").on("input", function () {
                        var valor = parseFloat($(this).val());
                        var max = $(this).data("max");
                        if (valor > max) {
                            alert("El monto de pago no puede exceder la deuda restante de: " + max);
                            $(this).val(max);
                        }
                    });

                    $.post("../ajax/separado.php?op=listarDetalle&id=" + id_separado, function (r) {
                        $("#detalles_separado").html(r);
                       $("#btnGuardarSeries").hide(); // Oculta el botón

                    });
                } else {
                    // No hay cuotas pendientes
                    $("#id_separado").val("");
                    $("#detalle_cuota").val("No hay cuotas pendientes");
                    $("#monto_pago").val("");
                }
            });
        }
    });


}

// Función para listar pagos en el DataTable
function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdf'],
        "ajax": {
            url: '../ajax/pago_separado.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 100,
        "order": [[5, "desc"]]
    }).DataTable();
}

// Función para limpiar formulario
function limpiar() {
    $("#busquedaCliente").val("");
    $("#suggestions").hide();
    $("#id_separado").empty().append('<option value="">Seleccione un Separado</option>');
    $("#id_separado").val("");
    $("#detalle_cuota").val("");
    $("#fecha").val("");
    $("#monto_pago").val("");
    // id_usuario ya viene con la sesión
    $("#id_metodo_pago").val(1);
    $("#id_metodo_pago").selectpicker('refresh');


    //obtenemos la fecha actual
    // var now = new Date();
    // var day = ("0" + now.getDate()).slice(-2);
    // var month = ("0" + (now.getMonth() + 1)).slice(-2);
    // var today = now.getFullYear() + "-" + (month) + "-" + (day);
    // $("#fecha").val(today);

    let now = new Date();
    let year = now.getFullYear();
    let month = ("0" + (now.getMonth() + 1)).slice(-2);
    let day = ("0" + now.getDate()).slice(-2);
    let hours = ("0" + now.getHours()).slice(-2);
    let minutes = ("0" + now.getMinutes()).slice(-2);

    $("#fecha_pago_fecha").val(`${year}-${month}-${day}`);
    $("#fecha_pago_hora").val(`${hours}:${minutes}`);
}

// Mostrar u ocultar el formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listadoregistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
    }
}

// Cancelar el formulario
function cancelarform() {
    limpiar();
    mostrarform(false);
}

// Guardar o editar
function guardaryeditar(e) {
    e.preventDefault();
    $("#btnGuardar").prop("disabled", true);

    // Unimos fecha y hora antes de enviar
    let fecha = $("#fecha_pago_fecha").val(); // Ej: 2025-07-30
    let hora = $("#fecha_pago_hora").val();   // Ej: 15:45
    let fecha_pago = `${fecha} ${hora}:00`;   // Ej: 2025-07-30 15:45:00

    // Asignamos al campo oculto
    $("#fecha").val(fecha_pago);

    var formData = new FormData($("#formulario")[0]);

    // Mostrar mensaje de carga
    Swal.fire({
        title: "Guardando...",
        text: "Por favor, espere...",
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: "../ajax/pago_separado.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {

            // Cerrar el mensaje de carga y mostrar éxito
            Swal.fire("Éxito", "Pago separado registrado correctamente.", "success");

            mostrarform(false);
            tabla.ajax.reload();
        },
        error: function () {
            Swal.fire("Error", "Ocurrió un problema al registrar el pago separado.", "error");
        }
    });
}


function mostrarSugerencias(clientes) {
    // Asegura que #suggestions tenga el mismo ancho que #busquedaCliente
    $("#suggestions").css({
        "width": $("#busquedaCliente").outerWidth() + "px",
        "box-sizing": "border-box"
    });

    let html = "<ul class='list-group' style='margin:0;'>";
    clientes.forEach((cli) => {
        // Cuando el usuario haga clic en la sugerencia, se autocompletará el nombre
        html += `
        <li class='list-group-item' style='cursor:pointer;' 
            onclick='seleccionarCliente("${cli.id_cliente}", "${cli.nombre}")'>
          ${cli.numero_documento} - ${cli.nombre}
        </li>`;
    });
    html += "</ul>";

    $("#suggestions").html(html).show();
}

function seleccionarCliente(id_cliente, nombre) {
    // Completa el input con el nombre del cliente
    $("#busquedaCliente").val(nombre);
    // Oculta las sugerencias
    $("#suggestions").hide();

    // Luego, si necesitas cargar los créditos del cliente:
    // Pedimos vía AJAX los créditos de ese cliente
    $.post("../ajax/pago_separado.php?op=listarSeparadoCliente", { id_cliente: id_cliente }, function (data) {
        var separado = JSON.parse(data);
        // Llenar el select #id_separado
        $("#id_separado").empty().append('<option value="">Seleccione un separado</option>');
        for (var i in separado) {
            $("#id_separado").append('<option value="' + separado[i].id_separado + '">Separado - ' + separado[i].detalle + '</option>');
        }
    });
}

init();
