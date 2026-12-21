var tabla;

//funcion que se ejecuta al inicio
function init() {
	mostrarform(false);
	listar();
	limpiar();

	$("#formulario").on("submit", function (e) {
		guardaryeditar(e);
	});
	//cargamos los items al select cliente
	$.post("../ajax/venta.php?op=selectCliente", function (r) {
		$("#id_cliente").html(r);
		$("#id_cliente").val(1);
		$('#id_cliente').selectpicker('refresh');
	});

	//cargamos los items al select metodoPago
	$.post("../ajax/venta.php?op=selectMetodoPago", function (r) {
		$("#id_metodo_pago").html(r);
		$('#id_metodo_pago').selectpicker('refresh');
	});

	//cargamos los items al select comprobante
	$.post("../ajax/venta.php?op=selectComprobante", function (r) {
		$("#id_comprobante").html(r);
		$('#id_comprobante').selectpicker('refresh');
	});

}
function comprobante() {
	$.post("../ajax/servicio.php?op=generarNumeroComprobante", function (data) {
		$("#numero_comprobante").val(data);
	});
}


//funcion limpiar
function limpiar() {
	$("#busquedaCliente").val("");
	$("#suggestions").hide();
	
	$("#nombre").val("");
	$("#descripcion").val("");
	$("#fecha").val("");


	$("#id_metodo_pago").val(1);
	$("#id_metodo_pago").selectpicker('refresh');


	$("#id_comprobante").val(1);
	$("#id_comprobante").selectpicker('refresh');

	comprobante();


	$("#monto_ingreso").val("");
	$("#precio").val("");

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
		$("#btnGuardar").show();
		$("#btnagregar").hide();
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
			url: '../ajax/servicio.php?op=listar',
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


//funcion para guardaryeditar
function guardaryeditar(e) {
    e.preventDefault(); // Evita que se active la acción predeterminada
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
        url: "../ajax/servicio.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {

            // Cerrar la ventana de carga y mostrar mensaje de éxito
            Swal.fire("Éxito", "Datos guardados correctamente.", "success");

            mostrarform(false);
            tabla.ajax.reload();
            limpiar();
        },
        error: function () {
            Swal.fire("Error", "Ocurrió un problema al guardar los datos.", "error");
        }
    });
}


function mostrar(id_servicio) {
	$.post("../ajax/servicio.php?op=mostrar", { id_servicio: id_servicio },
		function (data, status) {
			data = JSON.parse(data);
			mostrarform(true);
			// $("#id_cliente").val(data.id_cliente);
			// $("#id_cliente").selectpicker('refresh');

			$("#busquedaCliente").val(data.cliente);

			$("#nombre").val(data.nombre);
			$("#descripcion").val(data.descripcion);
			$("#fecha").val(data.fecha);
			$("#monto_ingreso").val(data.monto_ingreso);
			$("#numero_comprobante").val(data.numero_comprobante);
			$("#precio").val(data.precio);
			$("#btnGuardar").hide();

		})
}

function mostrarPorNumeroComprobante(numero_comprobante) {
	$.post("../ajax/servicio.php?op=mostrarPorNumeroComprobante", { numero_comprobante: numero_comprobante },
		function (data, status) {
			data = JSON.parse(data);
			mostrarform(true);
			$("#busquedaCliente").val(data.cliente);
			
			$("#nombre").val(data.nombre);
			$("#descripcion").val(data.descripcion);
			$("#fecha").val(data.fecha);
			$("#monto_ingreso").val(data.monto_ingreso);
			$("#numero_comprobante").val(data.numero_comprobante);
			$("#precio").val(data.precio);
			$("#btnGuardar").hide();

		})
}


function anular(id_servicio, numero_comprobante) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea anular este dato?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/servicio.php?op=anular", { id_servicio: id_servicio, numero_comprobante: numero_comprobante }, function (e) {
                Swal.fire("Anulado", "El dato ha sido anulado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}


init();