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
    $("#id_cliente").val(1);
    $("#id_cliente").selectpicker('refresh');

    $("#id_metodo_pago").val(1);
    $("#id_metodo_pago").selectpicker('refresh');

    $("#descripcion").val("");
    $("#fecha_inicio").val("");

    $("#deuda_total").val("");
    $("#deuda_pagada").val("");
    $("#deuda_restante").val("");

    $("#deuda_total").val("");
    $("#deuda_pagada").val("");
    $("#deuda_restante").val("");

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
            url: '../ajax/plan_separado.php?op=listar',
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


function mostrar(id_separado) {
    $.post("../ajax/plan_separado.php?op=mostrar", { id_separado: id_separado },
        function (data, status) {
            data = JSON.parse(data);
            mostrarform(true);
            $("#id_cliente").val(data.id_cliente);
            $("#id_cliente").selectpicker('refresh');

            $("#descripcion").val(data.descripcion);

            $("#fecha_inicio").val(data.fecha_inicio);

            $("#deuda_total").val(data.deuda_total);
            $("#deuda_pagada").val(data.deuda_pagada);
            $("#deuda_restante").val(data.deuda_restante);

            //ocultar y mostrar los botones
            $("#btnGuardar").hide();
            $("#btnCancelar").show();
            $("#btnAgregarArt").hide();

        });

    $.post("../ajax/separado.php?op=listarDetalle&id=" + id_separado, function (r) {
        $("#detalles_separado").html(r);
        $("#btnGuardarSeries").hide();
    });

    $.post("../ajax/plan_separado.php?op=listarPlanPago&id=" + id_separado, function (r) {
        $("#detalles").html(r);
    });
}

init();