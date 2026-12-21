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

    $.post("../ajax/credito.php?op=selectMetodoPago", function (r) {
        $("#id_metodo_pago").html(r);
        $('#id_metodo_pago').selectpicker('refresh');
    });

    $(document).ready(function() {
        // Escucha los cambios en el input #descuento
        $("#descuento").on("input", function() {
            // Obtener el valor actual del descuento; si no es un número, se asigna 0
            var descuento = parseFloat($(this).val()) || 0;
            // Obtener el valor actual de la penalidad; si no es un número, se asigna 0
            var penalidad = parseFloat($("#penalidad").val()) || 0;

            // Si el descuento es mayor a la penalidad, se ajusta al valor máximo permitido
            if (descuento > penalidad) {
                descuento = penalidad;
                $(this).val(penalidad.toFixed(2));
            }
            
            
            // Calcular el monto total restando el descuento a la penalidad
            var monto_total = penalidad - descuento;
            // Evitar que el monto total sea negativo
            if (monto_total < 0) {
                monto_total = 0;
            }
            
            // Actualizar el input #monto_total redondeado a dos decimales
            $("#monto_total").val(monto_total.toFixed(2));
        });
    });
}



//funcion limpiar
function limpiar() {
    $("#id_cliente").val(1);
    $("#id_cliente").selectpicker('refresh');


    $("#id_metodo_pago").val(1);
    $("#id_metodo_pago").selectpicker('refresh');

    $("#inicial").val("");
    $("#periodo_pago").val("");

    $("#num_cuotas").val("");
    $("#monto_deuda").val("");

    $("#num_cuotas_restante").val("");
    $("#monto_deuda_restante").val("");
    $("#interes").val("");

    $("#monto_cuota").val("");
    $("#monto_cuota").val("");
    $("#penalidad").val("");
    $("#descuento").val("0");
    $("#monto_total").val("0");


    //obtenemos la fecha actual
    var now = new Date();
    var day = ("0" + now.getDate()).slice(-2);
    var month = ("0" + (now.getMonth() + 1)).slice(-2);
    var today = now.getFullYear() + "-" + (month) + "-" + (day);
    $("#fecha").val(today);

}

//funcion mostrar formulario
function mostrarform(flag) {
    if (flag) {
        $("#listadoregistros").hide();
        $("#formularioregistros").show();

        $("#btnCancelar").show();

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
            url: '../ajax/pago_penalidades.php?op=listar',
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
    $.post("../ajax/pago_penalidades.php?op=mostrar", { id_credito: id_credito },
        function (data, status) {
            data = JSON.parse(data);
            mostrarform(true);
            $("#id_cliente").val(data.credito.id_cliente);
            $("#id_cliente").selectpicker('refresh');

            $("#id_credito").val(data.credito.id_credito);

            $("#id_cliente_garante").val(data.credito.id_cliente_garante);
            $("#id_cliente_garante").selectpicker('refresh');

            $("#id_metodo_pago").val(data.credito.id_metodo_pago);
            $("#id_metodo_pago").selectpicker('refresh')

            $("#inicial").val(data.credito.inicial);
            $("#periodo_pago").val(data.credito.periodo_pago);
            $("#periodo_pago").selectpicker('refresh');
            $("#num_cuotas").val(data.credito.num_cuotas);
            $("#monto_deuda").val(data.credito.monto_deuda);
            $("#fecha_inicio").val(data.credito.fecha_inicio);
            $("#fecha_final").val(data.credito.fecha_final);
            $("#interes").val(data.credito.interes);
            $("#monto_cuota").val(data.credito.monto_cuota);
            $("#garantia_extendida_credito").val(data.credito.garantia_extendida_credito);
            $("#garantia_tienda").val(data.credito.garantia_tienda);
            $("#id_estado_credito").val(data.credito.id_estado_credito);
            $("#num_cuotas_restante").val(data.credito.num_cuotas_restante);
            $("#monto_deuda_restante").val(data.credito.monto_deuda_restante);

            $("#num_cuotas_atrasadas").val(data.pago_atrasados.total_pagos_atrasados);

            $("#monto_atraso").val(data.deuda_atrasada.deuda_atrasada);

            //$("#penalidad").val(parseFloat(data.penalidad).toFixed(0));

            $("#penalidad").val((data.meses.meses_transcurridos*data.deuda_atrasada.deuda_atrasada*0.05).toFixed(0));
            $("#monto_total").val((data.meses.meses_transcurridos*data.deuda_atrasada.deuda_atrasada*0.05).toFixed(0));

            //ocultar y mostrar los botones
            $("#btnGuardar").hide();
            $("#btnCancelar").show();
            $("#btnAgregarArt").hide();

        });

    $.post("../ajax/credito.php?op=listarDetalle&id=" + id_credito, function (r) {
        $("#detalles_credito").html(r);
    });
    
    $.post("../ajax/pago_penalidades.php?op=listarPlanPago&id=" + id_credito, function (r) {
        $("#detalles").html(r);
    });
}

function guardaryeditar(e) {
    e.preventDefault();
    $("#btnGuardar").prop("disabled", true);
    var formData = new FormData($("#formulario")[0]);

    // Mostrar ventana de carga con SweetAlert2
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
        url: "../ajax/pago_penalidades.php?op=guardar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {

            // Cerrar la ventana de carga y mostrar mensaje de éxito
            Swal.fire("Éxito", "Pago de penalidad registrado correctamente.", "success");

            mostrarform(false);
            tabla.ajax.reload();
            limpiar();
        },
        error: function () {
            Swal.fire("Error", "Ocurrió un problema al registrar el pago de penalidad.", "error");
        }
    });
}



init();