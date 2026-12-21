var tabla;

//funcion que se ejecuta al inicio
function init() {
	mostrarform(false);
	listar();

	//cargamos los items al select tienda1
	$.post("../ajax/usuario.php?op=selectTienda", function (r) {
		$("#id_tienda1").html(r);
		$("#id_tienda1").selectpicker('refresh');
	});

	$("#formulario").on("submit", function (e) {
		guardaryeditar(e);
	})

}


//funcion limpiar
function limpiar() {

	$("#nombre").val("");
	$("#descripcion").val("");
	$("#fecha").val("");
	$("#monto_egreso").val("");
	$("numero_comprobante").val("");

	$("#id_tienda1").val(1);
	$("#id_tienda1").selectpicker('refresh');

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
		$("#btnGuardar").prop("disabled", false);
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
			url: '../ajax/egreso.php?op=listar',
			type: "get",
			dataType: "json",
			error: function (e) {
				console.log(e.responseText);
			}
		},
		"bDestroy": true,
		"iDisplayLength": 100,//paginacion
		"order": [[4, "desc"]]//ordenar (columna, orden)
	}).DataTable();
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
		url: "../ajax/egreso.php?op=guardaryeditar",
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



function mostrar(id_egreso) {
	$.post("../ajax/egreso.php?op=mostrar", { id_egreso: id_egreso },
		function (data, status) {
			//data = JSON.parse(data);
			mostrarform(true);
			$("#nombre").val(data.nombre);
			$("#descripcion").val(data.descripcion);
			$("#fecha").val(data.fecha);
			$("#monto_egreso").val(data.monto_egreso);
			$("#btnGuardar").hide();
			$("#id_tienda1").val(data.id_tienda);
			$("#id_tienda1").selectpicker('refresh');
		})
}

function mostrarPorIdEgreso(id_egreso) {
	$.post("../ajax/egreso.php?op=mostrar", { id_egreso: id_egreso },
		function (data, status) {
			// data = JSON.parse(data);
			mostrarform(true);
			$("#nombre").val(data.nombre);
			$("#descripcion").val(data.descripcion);
			$("#fecha").val(data.fecha);
			$("#monto_egreso").val(data.monto_egreso);
			$("#btnGuardar").hide();
			$("#id_tienda1").val(data.id_tienda1);
			$("#id_tienda1").selectpicker('refresh');
		});
}


function anular(id_egreso, numero_comprobante) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea anular este egreso?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, anular",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/egreso.php?op=anular", { id_egreso: id_egreso, numero_comprobante: numero_comprobante }, function (e) {
				Swal.fire("Anulado", "El egreso ha sido anulado correctamente.", "success");
				tabla.ajax.reload();
			});
		}
	});
}

init();