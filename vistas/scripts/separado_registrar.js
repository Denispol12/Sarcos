var tabla;

//funcion que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function (e) {
        guardaryeditar(e);
    });
    //cargamos los items al select cliente
    $.post("../ajax/separado.php?op=selectCliente", function (r) {
        $("#id_cliente").html(r);
        $("#id_cliente").val(1);
        $('#id_cliente').selectpicker('refresh');
    });

    //cargamos los items al select metodoPago
    $.post("../ajax/separado.php?op=selectMetodoPago", function (r) {
        $("#id_metodo_pago").html(r);
        $('#id_metodo_pago').selectpicker('refresh');
    });

    //cargamos los items al select comprobante
	$.post("../ajax/separado.php?op=selectComprobante", function (r) {
		$("#id_comprobante").html(r);
		$('#id_comprobante').selectpicker('refresh');
	});

    $("#deuda_pagada, #total_separado").on("change keyup", function () {
        actualizarSeparado();
    });


}


function comprobante() {
    $.post("../ajax/separado.php?op=generarNumeroComprobante", function (data) {
        $("#numero_comprobante").val(data);
    });
}

function autoGrow(element) {
    // Restablece la altura para calcular el scrollHeight correctamente
    element.style.height = 'auto';
    // Ajusta la altura al contenido
    element.style.height = (element.scrollHeight) + 'px';
}

//funcion limpiar
function limpiar() {
    // $("#id_cliente").val(1);
    // $("#id_cliente").selectpicker('refresh');

    $("#busquedaCliente").val("");
	$("#suggestions").hide();

    $("#id_metodo_pago").val(1);
    $("#id_metodo_pago").selectpicker('refresh');

    $("#id_comprobante").val(1);
	$("#id_comprobante").selectpicker('refresh');

    $("#descripcion").val("");
    $("#deuda_total").val("");
    $("#deuda_pagada").val("");
    $("#deuda_restante").val("");

    $("#total_separado").val("0");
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
        $("#btnGuardar").prop("disabled", false);
        $("#btnTerminarVenta").prop("disabled", false);
        $("#btnagregar").hide();
        listarArticulos();

        $("#btnCancelar").show();
        detalles = 0;
        $("#btnAgregarArt").show();

    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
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
            url: '../ajax/separado.php?op=listarregistrar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 100,//paginacion
        "order": [[1, "desc"]]//ordenar (columna, orden)
    }).DataTable();
    limpiar();
}

function listarArticulos() {
    tabla = $('#tblarticulos').dataTable({
        "aProcessing": true,//activamos el procedimiento del datatable
        "aServerSide": true,//paginacion y filrado realizados por el server
        dom: 'Bfrtip',//definimos los elementos del control de la tabla
        buttons: [

        ],
        "ajax":
        {
            url: '../ajax/separado.php?op=listarArticulos',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }

        },
        "bDestroy": true,
        "iDisplayLength": 10,//paginacion
        "order": [[0, "desc"]]//ordenar (columna, orden)
    }).DataTable();
}
//funcion para guardaryeditar
function guardaryeditar(e) {
    e.preventDefault(); // Evita que se active la acción predeterminada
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
        url: "../ajax/separado.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {

            // Cerrar la ventana de carga y mostrar mensaje de éxito
            Swal.fire("Éxito", "Datos guardados correctamente.", "success");

            mostrarform(false);
            listar();
            limpiar();
        },
        error: function () {
            Swal.fire("Error", "Ocurrió un problema al guardar los datos.", "error");
        }
    });
}


function mostrar(id_separado) {
    $.post("../ajax/separado.php?op=mostrar", { id_separado: id_separado },
        function (data, status) {
            data = JSON.parse(data);
            mostrarform(true);

            $("#id_separado").val(data.id_separado);

            // $("#id_cliente").val(data.id_cliente);
            // $("#id_cliente").selectpicker('refresh');

            $("#busquedaCliente").val(data.cliente);


            $("#id_metodo_pago").val(data.id_metodo_pago);
            $("#id_metodo_pago").selectpicker('refresh');

            $("#id_comprobante").val(data.id_comprobante);
			$("#id_comprobante").selectpicker('refresh');

            $("#deuda_pagada").val(data.deuda_pagada);
            $("#descripcion").val(data.descripcion);
            $("#deuda_total").val(data.deuda_total);
            $("#fecha_inicio").val(data.fecha_inicio);
            $("#deuda_restante").val(data.deuda_restante);
            
            $("#registrar").val(data.registrar);
			$("#registrar").selectpicker('refresh');

            // Ocultar botones de edición normal
            $("#btnGuardarSeries").hide();

            $("#btnCancelar").show();

            $("#btnAgregarArt").hide();


            // Mostrar el botón Terminar Venta solo si el estado es 2
            if (data.estado == 2) {
                $("#btnTerminarVenta").show();
            } else {
                $("#btnTerminarVenta").hide();
            }

            // Forzamos la verificación del estado después de 200 ms
            setTimeout(function () {
                // Aseguramos que el estado es un número, eliminando espacios
                var estado = parseInt(data.estado.toString().trim(), 10);
                console.log("Estado recibido (verificado con delay):", estado);
                if (estado === 2) {
                    $("#btnGuardarSeries").show();
                } else {
                    $("#btnGuardarSeries").hide();
                }
            }, 10);
        }
    );
    $.post("../ajax/separado.php?op=listarDetalle&id=" + id_separado, function (r) {
        $("#detalles").html(r);
        console.log("is_detalle:separado: ", id_detalle_separado);

    });

}

$(document).ready(function () {
	$("#btnGuardar").on("click", function (e) {
		e.preventDefault(); // Prevenir la acción por defecto del submit

		// Obtén el valor de id_separado según tu lógica (puede venir de un campo oculto o de una variable)
		var id_separado = $("#id_separado").val(); // Ejemplo: suponiendo que tienes un input con id "id_separado"

		// Llama a la función registrar pasándole el id_separado
		registrar(id_separado);
	});

    $("#btnCancelar").on("click", function (e) {
		e.preventDefault(); // Prevenir la acción por defecto del submit

		// Llama a la función registrar pasándole el id_separado
		listar();
	});

});

function registrar(id_separado) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea registrar?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, registrar",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/separado.php?op=registrar", { id_separado: id_separado }, function (e) {
				Swal.fire("Registrada", "Se ha sido registrada correctamente.", "success");
				tabla.ajax.reload();
			});
			mostrar(id_separado);
            listar();
		}
	});
    listar();
}

init();