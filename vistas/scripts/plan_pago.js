var tabla;

//funcion que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function (e) {
        guardaryeditar(e);
    });
    //cargamos los items al select cliente
    $.post("../ajax/credito.php?op=selectCliente", function (r) {
        $("#id_cliente").html(r);
        $("#id_cliente").val(1);
        $('#id_cliente').selectpicker('refresh');
    });

    $.post("../ajax/credito.php?op=selectCliente", function (r) {
        $("#id_cliente_garante").html(r);
        $("#id_cliente_garante").val(1);
        $('#id_cliente_garante').selectpicker('refresh');
    });

}



//funcion limpiar
function limpiar() {

    $("#busquedaCliente").val("");
	$("#suggestions").hide();

    $("#busquedaGarante").val("");
	$("#suggestionsg").hide();

    $("#id_metodo_pago").val(1);
    $("#id_metodo_pago").selectpicker('refresh');

    $("#id_comprobante").val(1);
    $("#id_comprobante").selectpicker('refresh');


    $("#descripcion").val("");
    $("#inicial").val("");
    $("#periodo_pago").val("");
    $("#periodo_pago").selectpicker('refresh');

    $("#num_cuotas").val("");
    $("#monto_deuda").val("");

    $("#num_cuotas_restante").val("");
    $("#monto_deuda_restante").val("");

    $("#telefono").val("");


    var defaultIntereses = {
        diario: 0.3,
        semana: 2.5,
        quincenal: 5,
        mensual: 10
    };

    // Al cargar la página, se asigna el interés según el período de pago seleccionado (por defecto: diario)
    var periodo = $("#periodo_pago").val();  // Asume que el valor por defecto es "diario"
    if (defaultIntereses.hasOwnProperty(periodo)) {
        $("#interes").val(defaultIntereses[periodo]);
    }


    $("#monto_cuota").val("");
    $("#garantia_extendida_credito").val("");
    $("#garantia_tienda").val("");
    $("#id_estado_credito").val("");


    $("#total_credito").val("0");
    $(".filas").remove();
    $("#total").html("0");

    //obtenemos la fecha actual
    var now = new Date();
    var day = ("0" + now.getDate()).slice(-2);
    var month = ("0" + (now.getMonth() + 1)).slice(-2);
    var today = now.getFullYear() + "-" + (month) + "-" + (day);
    $("#fecha_inicio").val(today);

}

//funcion mostrar formulario
function mostrarform(flag) {
    if (flag) {
        $("#listadoregistros").hide();
        $("#formularioregistros").show();

        $("#btnCancelar").hide();

    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
        $("#btnCancelar").hide();

        limpiar();

    }
}

//cancelar form
function cancelarform() {
    mostrarform(false);
}

//funcion listar
function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true,//activamos el procedimiento del datatable
        "aServerSide": true,//paginacion y filrado realizados por el server
        dom: 'Bfrtip',//definimos los elementos del control de la tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax":
        {
            url: '../ajax/plan_pago.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 100,//paginacion
        "order": [[0, "desc"]]//ordenar (columna, orden)
    }).DataTable();
    limpiar();
}


function mostrar(id_credito) {
    $.post("../ajax/plan_pago.php?op=mostrar", { id_credito: id_credito },
        function (data, status) {
            data = JSON.parse(data);
            mostrarform(true);
            $("#id_cliente").val(data.id_cliente);
            $("#id_cliente").selectpicker('refresh');

            $("#id_credito").val(data.id_credito);

            $("#busquedaCliente").val(data.cliente);
            $("#busquedaGarante").val(data.garante);

            // $("#id_cliente_garante").val(data.id_cliente_garante);
            // $("#id_cliente_garante").selectpicker('refresh');

            $("#id_metodo_pago").val(data.id_metodo_pago);
            $("#id_metodo_pago").selectpicker('refresh')

            $("#inicial").val(data.inicial);
            $("#periodo_pago").val(data.periodo_pago);
            $("#periodo_pago").selectpicker('refresh');
            $("#num_cuotas").val(data.num_cuotas);
            $("#monto_deuda").val(data.monto_deuda);
            let soloFecha = data.fecha_inicio.split(" ")[0]; // "2025-02-15"
            $("#fecha_inicio").val(soloFecha);
            $("#fecha_final").val(data.fecha_final);
            $("#interes").val(data.interes);
            $("#monto_cuota").val(data.monto_cuota);
            $("#garantia_extendida_credito").val(data.garantia_extendida_credito);
            $("#garantia_tienda").val(data.garantia_tienda);
            $("#id_estado_credito").val(data.id_estado_credito);
            $("#num_cuotas_restante").val(data.num_cuotas_restante);
            $("#monto_deuda_restante").val(data.monto_deuda_restante);
            $("#telefono").val(data.telefono);
            $("#justificacion").val(data.justificacion);

            //ocultar y mostrar los botones
            $("#btnGuardar").hide();
            $("#btnCancelar").show();
            $("#btnAgregarArt").hide();

        });

    $.post("../ajax/credito.php?op=listarDetalle&id=" + id_credito, function (r) {
        $("#detalles_credito").html(r);
    });
    
    $.post("../ajax/plan_pago.php?op=listarPlanPago&id=" + id_credito, function (r) {
        $("#detalles").html(r);
    });
}
function pagoAdelantado() {
    var id_credito = $("#id_credito").val();
    console.log("cuota pagada: ", $("#cuota_pagada").val());
    var cuota_pagada = $("#cuota_pagada").val() || 0; // Si está vacío, asigna 0
    console.log("cuota pagada: ", cuota_pagada);

    if (!id_credito) {
        Swal.fire("Advertencia", "Seleccione un crédito.", "warning");
        return;
    }

    Swal.fire({
        title: "¿Está seguro?",
        text: "Se aplicará el pago adelantados y se descontará el interés en las cuotas restantes.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, aplicar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar mensaje de carga
            Swal.fire({
                title: "Procesando...",
                text: "Por favor, espere...",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "../ajax/pago_credito.php?op=pagoAdelantado",
                type: "POST",
                data: { id_credito: id_credito, cuota_pagada: cuota_pagada },
                dataType: "json",
                success: function (response) {
                    Swal.fire("Éxito", response.message, "success").then(() => {
                        $("#id_credito").change(); // Refrescar select de crédito
                        tabla.ajax.reload(null, false); // Recargar la tabla sin perder paginación
                        $("#formulario")[0].reset(); // Reiniciar el formulario
                        mostrar(id_credito); // Mostrar los datos del crédito
                    });
                },
                error: function (err) {
                    console.error("Error en pago adelantado:", err);
                    Swal.fire("Error", "Ocurrió un problema al aplicar el pago adelantado.", "error");
                }
            });

            limpiar();
        }
    });
}

function cancelarPagoAdelantado() {
    var id_credito = $("#id_credito").val();
    console.log("cuota pagada: ", $("#cuota_pagada").val());
    var cuota_pagada = $("#cuota_pagada").val() || 0; // Si está vacío, asigna 0
    console.log("cuota pagada: ", cuota_pagada);

    if (!id_credito) {
        Swal.fire("Advertencia", "Seleccione un crédito.", "warning");
        return;
    }

    Swal.fire({
        title: "¿Está seguro?",
        text: "Se aplicará la cancelación de los pagos adelantados.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, aplicar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar mensaje de carga
            Swal.fire({
                title: "Procesando...",
                text: "Por favor, espere...",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "../ajax/pago_credito.php?op=cancelarPagoAdelantado",
                type: "POST",
                data: { id_credito: id_credito, cuota_pagada: cuota_pagada },
                dataType: "json",
                success: function (response) {
                    Swal.fire("Éxito", response.message, "success").then(() => {
                        $("#id_credito").change(); // Refrescar select de crédito
                        tabla.ajax.reload(null, false); // Recargar la tabla sin perder paginación
                        $("#formulario")[0].reset(); // Reiniciar el formulario
                        mostrar(id_credito); // Mostrar los datos del crédito
                    });
                },
                error: function (err) {
                    console.error("Error en pago adelantado:", err);
                    Swal.fire("Error", "Ocurrió un problema al aplicar el pago adelantado.", "error");
                }
            });

            limpiar();
        }
    });
}

function anularInteres() {
    var id_credito = $("#id_credito").val();
    console.log("cuota pagada: ", $("#cuota_pagada").val());
    var cuota_pagada = $("#cuota_pagada").val() || 0; // Si está vacío, asigna 0
    console.log("cuota pagada: ", cuota_pagada);

    if (!id_credito) {
        Swal.fire("Advertencia", "Seleccione un crédito.", "warning");
        return;
    }

    Swal.fire({
        title: "¿Está seguro?",
        text: "Se descontará el interés en las cuotas restantes.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, aplicar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar mensaje de carga
            Swal.fire({
                title: "Procesando...",
                text: "Por favor, espere...",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "../ajax/pago_credito.php?op=anularInteres",
                type: "POST",
                data: { id_credito: id_credito, cuota_pagada: cuota_pagada },
                dataType: "json",
                success: function (response) {
                    Swal.fire("Éxito", response.message, "success").then(() => {
                        $("#id_credito").change(); // Refrescar select de crédito
                        tabla.ajax.reload(null, false); // Recargar la tabla sin perder paginación
                        $("#formulario")[0].reset(); // Reiniciar el formulario
                        mostrar(id_credito); // Mostrar los datos del crédito
                    });
                },
                error: function (err) {
                    console.error("Error en pago adelantado:", err);
                    Swal.fire("Error", "Ocurrió un problema al aplicar el pago adelantado.", "error");
                }
            });

            limpiar();
        }
    });
}

function justificarAtraso() {
    var id_credito = $("#id_credito").val();

    if (!id_credito) {
        Swal.fire("Advertencia", "Seleccione un crédito.", "warning");
        return;
    }

     Swal.fire({
        title: "Justificar Atraso",
        input: "textarea",
        inputLabel: "Escriba la justificación del atraso",
        inputPlaceholder: "Ingrese la justificación aquí...",
        inputAttributes: {
            "aria-label": "Justificación del atraso",
            style: "height: 150px; font-size: 16px;" // textarea más alto y letra más grande
        },
        customClass: {
            popup: "swal-wide" // popup más ancho
        },
        width: "700px", // ancho del modal
        showCancelButton: true,
        confirmButtonText: "Guardar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#28a745",
        cancelButtonColor: "#d33",
        preConfirm: (justificacion) => {
            if (!justificacion) {
                Swal.showValidationMessage("Debe ingresar una justificación");
            }
            return justificacion;
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar cargando
            Swal.fire({
                title: "Procesando...",
                text: "Guardando justificación...",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: "../ajax/pago_credito.php?op=justificar",
                type: "POST",
                data: { id_credito: id_credito, justificacion: result.value },
                dataType: "json",
                success: function (response) {
                    Swal.fire("Éxito", response.message, "success").then(() => {
                        $("#id_credito").change(); // Refrescar select
                        tabla.ajax.reload(null, false); // Recargar tabla
                        $("#formulario")[0].reset(); // Reset formulario
                        mostrar(id_credito); // Mostrar datos del crédito
                    });
                },
                error: function (err) {
                    console.error("Error en justificación de atraso:", err);
                    Swal.fire("Error", "Ocurrió un problema al guardar la justificación.", "error");
                }
            });
        }
    });
}

function justificarAtrasoCancelar(){
    var id_credito = $("#id_credito").val();
    console.log("id: ", id_credito);

    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea aular la justificación?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/pago_credito.php?op=justificarAnular", { id_credito: id_credito}, function (e) {
                Swal.fire("Anulado", "La justificacion se anuló correctamente.", "success");
                tabla.ajax.reload();
                 $("#formulario")[0].reset(); // Reset formulario
                        mostrar(id_credito); // Mostrar datos del crédito
            });
        }
    });
}

init();