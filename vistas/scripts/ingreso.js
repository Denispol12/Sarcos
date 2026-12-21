var tabla;

//funcion que se ejecuta al inicio
function init() {
	mostrarform(false);
	listar();

	$("#formulario").on("submit", function (e) {
		guardaryeditar(e);
	});

	$.post("../ajax/ingreso.php?op=selectUsuario", function (r) {
		$("#id_usuario").html(r);
		$('#id_usuario').selectpicker('refresh');
	});

	//cargamos los items al select metodoPago
	$.post("../ajax/ingreso.php?op=selectMetodoPago", function (r) {
		$("#id_metodo_pago").html(r);
		$('#id_metodo_pago').selectpicker('refresh');
	});

	//cargamos los items al select comprobante
	$.post("../ajax/ingreso.php?op=selectComprobante", function (r) {
		$("#id_comprobante").html(r);
		$('#id_comprobante').selectpicker('refresh');
	});


}

//funcion limpiar
function limpiar() {

	$("#id_usuario").val("");
	$("#metodo_pago").val("");
	$("#monto_ingreso").val("");


	$("#total_ingreso").val("");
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
		$("#btnagregar").hide();

		$("#btnCancelar").show();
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
	limpiar();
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
			url: '../ajax/ingreso.php?op=listar',
			type: "get",
			dataType: "json",
			error: function (e) {
				console.log(e.responseText);
			}
		},
		"bDestroy": true,
		"iDisplayLength": 100,//paginacion
		"order": [[2, "desc"]]//ordenar (columna, orden)
	}).DataTable();
}


function mostrar(id_ingreso) {
	$.post("../ajax/ingreso.php?op=mostrar", { id_ingreso: id_ingreso },
		function (data, status) {
			data = JSON.parse(data);
			mostrarform(true);
			$("#id_usuario").val(data.id_usuario);
			$("#id_usuario").selectpicker('refresh');
			// Usamos id_metodo_pago en lugar de tipo_pago
			$("#id_metodo_pago").val(data.id_metodo_pago);
			$("#id_metodo_pago").selectpicker('refresh');
			$("#fecha_hora").val(data.fecha_hora);
			$("#tipo_ingreso").val(data.tipo_ingreso);
			$("#numero_comprobante").val(data.numero_comprobante);
			$("#monto_ingreso").val(data.monto_ingreso);
			$("#id_ingreso").val(data.id_ingreso);

			//ocultar y mostrar los botones
			$("#btnGuardar").hide();
			$("#btnCancelar").show();
			$("#btnAgregarArt").hide();
		});

}

function mostrarVenta(id_ingreso) {
	$.post("../ajax/Ventas.php?op=mostrar", { id_ingreso: id_ingreso },
		function (data, status) {
			window.location.href = "./venta.php"
			data = JSON.parse(data);
			mostrarform(true);
			$("#id_usuario").val(data.id_usuario);
			$("#id_usuario").selectpicker('refresh');
			// Usamos id_metodo_pago en lugar de tipo_pago
			$("#id_metodo_pago").val(data.id_metodo_pago);
			$("#id_metodo_pago").selectpicker('refresh');
			$("#fecha_hora").val(data.fecha_hora);
			$("#tipo_ingreso").val(data.tipo_ingreso);
			$("#numero_comprobante").val(data.numero_comprobante);
			$("#monto_ingreso").val(data.monto_ingreso);
			$("#id_ingreso").val(data.id_ingreso);

			//ocultar y mostrar los botones
			$("#btnGuardar").hide();
			$("#btnCancelar").show();
			$("#btnAgregarArt").hide();
		});

}



init();