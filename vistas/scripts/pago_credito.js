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
                url: "../ajax/pago_credito.php?op=buscarCliente",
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
    $("#id_credito").on("change", function () {
        var id_credito = $(this).val();
        if (id_credito) {
            $.post("../ajax/pago_credito.php?op=mostrarProximoPago", { id_credito: id_credito }, function (data) {
                if (data != "null") {
                    var info = JSON.parse(data);
                    var montoDeudaRestante = $("#monto_deuda_restante").val();
                    var estado = $("#estado").val();

                    $("#id_plan_pago").val(info.id_plan_pago);
                    $("#detalle_cuota").val("Cuota #" + info.num_cuota + " de " + info.cuotas +" / Monto: " + info.monto_cuota + " / Estado: " + info.estado);
                    $("#fecha_programada").val(info.fecha_programada);
                    $("#cuota_pagada").val(info.num_cuota);
                    // console.log("cuota pagada: ", info.num_cuota - 1);
                    // Si la cuota está "parcial", quizá quieras calcular cuánto falta
                    // Para simplificar, asume que info.monto_restante es lo que falta
                    $("#monto_pago").val(info.monto_restante);
                    if (estado === "Excedido" || estado === "Adelantado") {
                        $("#monto_pago").val(montoDeudaRestante);
                    }

                    // Convierte el valor de fecha_programada en un objeto Date
                    var fechaProgramada = new Date(info.fecha_programada);

                    // Crea un objeto Date con la fecha actual
                    var fechaActual = new Date();

                    // Suma 1 mes a la fecha programada
                    // Nota: setMonth se encarga de ajustar el año si es necesario
                    fechaProgramada.setMonth(fechaProgramada.getMonth() + 1);

                    // Si la fecha actual es mayor que la fecha programada + 1 mes, oculta el botón
                    // if (fechaActual > fechaProgramada && estado === "Atrasado") {
                    //     $("#btnGuardar").hide();
                    // } else {
                    //     $("#btnGuardar").show();
                    // }

                } else {
                    // No hay cuotas pendientes
                    $("#id_plan_pago").val("");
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
            //Para cambiar entre pago por cuptas de los creditos y ver por cuotas cambiar a listar
            //Para cambiar entre pago general de los creditos y ver en un solo pago cambiar a listart
            url: '../ajax/pago_credito.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 100,
        "order": [[6, "desc"]]
    }).DataTable();
}

// Función para limpiar formulario
function limpiar() {
    $("#busquedaCliente").val("");
    $("#suggestions").hide();
    $("#id_credito").empty().append('<option value="">Seleccione un crédito</option>');
    $("#id_plan_pago").val("");
    $("#detalle_cuota").val("");
    $("#fecha_pago").val("");
    $("#monto_pago").val("");
    $("#monto_deuda_restante").val("");
    $("#cuota_base").val("");
    $("#interes").val("");
    $("#estado").val("");
    $("#estado").css({
        "background-color": "white",
        "color": "white"
    });

    $("#num_comprobante").val("");

    // id_usuario ya viene con la sesión
    $("#id_metodo_pago").val(1);
    $("#id_metodo_pago").selectpicker('refresh');


    //obtenemos la fecha actual
    // var now = new Date();
    // var day = ("0" + now.getDate()).slice(-2);
    // var month = ("0" + (now.getMonth() + 1)).slice(-2);
    // var today = now.getFullYear() + "-" + (month) + "-" + (day);
    // $("#fecha_pago").val(today);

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
    e.preventDefault(); // Evita la acción predeterminada
    $("#btnGuardar").prop("disabled", true);

    // Unimos fecha y hora antes de enviar
    let fecha = $("#fecha_pago_fecha").val(); // Ej: 2025-07-30
    let hora = $("#fecha_pago_hora").val();   // Ej: 15:45
    let fecha_pago = `${fecha} ${hora}:00`;   // Ej: 2025-07-30 15:45:00

    // Asignamos al campo oculto
    $("#fecha_pago").val(fecha_pago);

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
        url: "../ajax/pago_credito.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {

            // Cerrar el mensaje de carga y mostrar éxito
            Swal.fire("Éxito", "Pago registrado correctamente.", "success");

            mostrarform(false);
            tabla.ajax.reload();
        },
        error: function () {
            Swal.fire("Error", "Ocurrió un problema al registrar el pago.", "error");
        }
    });
}

function anular(id_pago_credito, numero_comprobante) {
    console.log("comp: ", numero_comprobante)
    console.log("id: ", id_pago_credito)
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea anular este pago de crédito?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/pago_credito.php?op=anular", { id_pago_credito: id_pago_credito, numero_comprobante: numero_comprobante }, function (e) {
                Swal.fire("Anulado", "El crédito ha sido anulado correctamente.", "success");
                tabla.ajax.reload();
            });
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

    // Pedimos vía AJAX los créditos del cliente
    $.post("../ajax/pago_credito.php?op=listarCreditosCliente", { id_cliente: id_cliente }, function (data) {
        var creditos = JSON.parse(data);
        // Limpiamos y llenamos el select #id_credito
        $("#id_credito").empty().append('<option value="">Seleccione un crédito</option>');

        // Agregamos cada crédito como opción con los atributos de datos necesarios
        creditos.forEach(function (credito) {
            $("#id_credito").append(
                '<option value="' + credito.id_credito + '"' +
                ' data-id-credito="' + credito.id_credito + '"' +
                ' data-monto="' + credito.monto_deuda_restante + '"' +
                ' data-monto-base="' + credito.monto_deuda_base + '"' +
                ' data-monto-cuota="' + credito.monto_cuota + '"' +
                ' data-cuotas="' + credito.num_cuotas + '"' +
                ' data-estado="' + credito.id_estado_credito + '">' +
                'Crédito - ' + credito.detalle +
                '</option>'
            );
        });


        // Limpiamos el input de monto para que no muestre nada por defecto
        $("#monto_deuda_restante").val('');
        // (Opcional) Limpiar otros campos si es necesario
        $("#deuda_base").val('');
        $("#inicial").val('');
        $("#estado").val('');

    });
}

// Evento para actualizar los datos cuando se cambia la selección de crédito
$("#id_credito").on("change", function () {
    var id_credito = $(this).find(":selected").data("id-credito") || '';
    var montoRestanteExcedido = $(this).find(":selected").data("monto") || '';
    var montoRestanteAdelantado = $(this).find(":selected").data("monto") || '';
    var montoRestante = $(this).find(":selected").data("monto") || '';
    var montoBase = $(this).find(":selected").data("monto-base") || '';
    var cuotas = $(this).find(":selected").data("cuotas") || '';
    var montoCuota = $(this).find(":selected").data("monto-cuota") || '';
    var estadoCredito = $(this).find(":selected").data("estado") || '';

    $.post("../ajax/credito.php?op=listarDetallePago&id=" + id_credito, function (r) {
        $("#detalles_credito").html(r);
    });


    // Mapeo de estados
    var estadoTexto = "";

    switch (estadoCredito) {
        case 1:
            estadoTexto = "Activo";
            $("#estado").css({
                "background-color": "green",
                "color": "white"
            });
            break;
        case 2:
            estadoTexto = "Terminado";
            $("#estado").css({
                "background-color": "blue",
                "color": "white"
            });
            break;

        case 3:
            estadoTexto = "Atrasado";
            // Ponemos todo el input rojo y letras blancas
            $("#estado").css({
                "background-color": "#E43D30",
                "color": "white"
            });

            Swal.fire({
                title: "Pago atrasado",
                text: "Este cliente tiene pagos vencidos.",
                icon: "error",
                confirmButtonText: "Entendido"
            });

            break;

        case 4:
            estadoTexto = "Anulado";
            $("#estado").css({
                "background-color": "gray",
                "color": "white"
            });
            break;
        case 5:
            estadoTexto = "Excedido";
            $("#estado").css({
                "background-color": "gray",
                "color": "white"
            });
            Swal.fire({
                title: "Pago Excedido",
                text: "Este cliente tiene pagos vencidos. Comunique con el encargado para cobrar intereses por atraso",
                icon: "error",
                confirmButtonText: "Entendido"
            });

            $("#monto_pago").val(montoRestanteExcedido);
            break;

        case 6:
            estadoTexto = "Adelantado";
            $("#estado").css({
                "background-color": "white",
                "color": "black"
            });
            Swal.fire({
                title: "Pago Adelantado",
                text: "Este cliente pagará todas sus deudas adelantado.",
                icon: "info",
                confirmButtonText: "Entendido"
            });

            $("#monto_pago").val(montoRestanteAdelantado);
            console.log("monto pago adelantado: ", $("#monto_pago").val());
            break;
        
        case 7:
            estadoTexto = "Justificado";
            $("#estado").css({
                "background-color": "yellow",
                "color": "black"
            });
            Swal.fire({
                title: "Pago Justificado",
                text: "Este cliente justifico sus atrasos.",
                icon: "info",
                confirmButtonText: "Entendido"
            });

            $("#monto_pago").val(montoRestanteAdelantado);
            console.log("monto pago adelantado: ", $("#monto_pago").val());
            break;

        default:
            estadoTexto = "Desconocido";
            $("#estado").css({
                "background-color": "black",
                "color": "white"
            });
    }

    // Asignar valores a los demás campos
    $("#monto_deuda_restante").val(montoRestante);
    $("#cuota_base").val(montoBase / cuotas);
    $("#interes").val(montoCuota - (montoBase / cuotas));

    // Asignar el texto final al campo de estado
    $("#estado").val(estadoTexto);

});

init();
