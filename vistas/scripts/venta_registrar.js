var tabla;

//funcion que se ejecuta al inicio
function init() {
	mostrarform(false);
	listarregistrar();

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

	});
}


function comprobante() {
	$.post("../ajax/venta.php?op=generarNumeroComprobante", function (data) {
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
	$("#busquedaCliente").val("");
	$("#suggestions").hide();


	// $("#id_cliente").val(1);
	// $("#id_cliente").selectpicker('refresh');

	$("#id_metodo_pago").val(1);
	$("#id_metodo_pago").selectpicker('refresh');

	$("#id_comprobante").val(1);
	$("#id_comprobante").selectpicker('refresh');
	comprobante();

	$("#descripcion").val("");

	$("#registrar").val(0);
	$("#registrar").selectpicker('refresh');

	$("#total_venta").val("0");
	$(".filas").remove();
	$("#total").html("0");

	//obtenemos la fecha actual
	var now = new Date();
	var day = ("0" + now.getDate()).slice(-2);
	var month = ("0" + (now.getMonth() + 1)).slice(-2);
	var today = now.getFullYear() + "-" + (month) + "-" + (day);
	$("#fecha_hora").val(today);

}

//funcion mostrar formulario
function mostrarform(flag) {
	if (flag) {
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled", false);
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
function listarregistrar() {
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
			url: '../ajax/venta.php?op=listarregistrar',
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
			url: '../ajax/venta.php?op=listarArticulos',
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

function mostrar(id_venta) {
	$.post("../ajax/venta.php?op=mostrar", { id_venta: id_venta },
		function (data, status) {
			data = JSON.parse(data);
			mostrarform(true);
			$("#id_cliente").val(data.id_cliente);
			$("#busquedaCliente").val(data.cliente);
			$("#id_cliente").selectpicker('refresh');
			$("#id_comprobante").val(data.id_comprobante);
			$("#id_comprobante").selectpicker('refresh');
			$("#id_metodo_pago").val(data.id_metodo_pago);
			$("#id_metodo_pago").selectpicker('refresh');
			$("#numero_comprobante").val(data.numero_comprobante);
			$("#fecha_hora").val(data.fecha);
			$("#impuesto").val(data.impuesto);
			$("#descripcion").val(data.descripcion);
			$("#registrar").val(data.registrar);
			$("#registrar").selectpicker('refresh');
			$("#id_venta").val(data.id_venta);
			//ocultar y mostrar los botones
			$("#btnCancelar").show();
			$("#btnAgregarArt").hide();
		});
	$.post("../ajax/venta.php?op=listarDetalle&id=" + id_venta, function (r) {
		$("#detalles").html(r);
	});

}

$(document).ready(function () {
	$("#btnGuardar").on("click", function (e) {
		e.preventDefault(); // Prevenir la acción por defecto del submit

		// Obtén el valor de id_venta según tu lógica (puede venir de un campo oculto o de una variable)
		var id_venta = $("#id_venta").val(); // Ejemplo: suponiendo que tienes un input con id "id_venta"

		// Llama a la función registrar pasándole el id_venta
		registrar(id_venta);
	});
});

function registrar(id_venta) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea registrar esta venta?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, anular",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/venta.php?op=registrar", { id_venta: id_venta }, function (e) {
				Swal.fire("Registrada", "La venta ha sido registrada correctamente.", "success");
				tabla.ajax.reload();
			});
			mostrar(id_venta);
			listarregistrar();

		}
	});
	listarregistrar();
}



// Llamar a la función al cargar la página
init();