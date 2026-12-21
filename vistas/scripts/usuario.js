var tabla;

//funcion que se ejecuta al inicio
function init() {
	mostrarform(false);
	listar();

	$("#formulario").on("submit", function (e) {
		guardaryeditar(e);
	})

	$("#imagenmuestra").hide();
	$("#fondomuestra").hide();

	//mostramos los permisos
	$.post("../ajax/usuario.php?op=permisos&id=", function (r) {
		$("#permisos").html(r);
	});

	$.post("../ajax/usuario.php?op=selectDocumento", function (r) {
		$("#id_documento").html(r);
		$("#id_documento").selectpicker('refresh');
	});

	//cargamos los items al celect marca
	$.post("../ajax/usuario.php?op=selectCargo", function (r) {
		$("#id_cargo").html(r);
		$("#id_cargo").selectpicker('refresh');
	});

	//cargamos los items al celect marca
	$.post("../ajax/usuario.php?op=selectTienda", function (r) {
		$("#id_tienda").html(r);
		$("#id_tienda").selectpicker('refresh');
	});

}

//funcion limpiar
function limpiar() {
	$("#nombre").val("");
	$("#id_documento").val("");
	$("#id_documento").selectpicker('refresh');
	$("#numero_documento").val("");
	$("#direccion").val("");
	$("#telefono").val("");
	$("#email").val("");
	$("#id_cargo").val("");
	$("#id_cargo").selectpicker('refresh');
	$("#login").val("");
	$("#clave").val("");
	$("#imagenmuestra").attr("src", "");
	$("#imagenactual").val("");
	$("#imagen").val("");
	$("#fondomuestra").attr("src", "");
	$("#fondocactual").val("");
	$("#fondo").val("");
	$("#id_usuario").val("");
	$("#id_tienda").val("");
	$("#id_tienda").selectpicker('refresh');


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
	}
	limpiar();
}

//cancelar form
function cancelarform() {
	mostrarform(false);
	limpiar();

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
			url: '../ajax/usuario.php?op=listar',
			type: "get",
			dataType: "json",
			error: function (e) {
				console.log(e.responseText);
			}
		},
		"bDestroy": true,
		"iDisplayLength": 5,//paginacion
		"order": [[0, "desc"]]//ordenar (columna, orden)
	}).DataTable();
}
//funcion para guardaryeditar
function guardaryeditar(e) {
	e.preventDefault(); // No se activará la acción predeterminada 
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
		url: "../ajax/usuario.php?op=guardaryeditar",
		type: "POST",
		data: formData,
		contentType: false,
		processData: false,
		success: function (datos) {

			// Cerrar la ventana de carga y mostrar mensaje de éxito
			Swal.fire({
				title: "Éxito",
				text: "Datos actualizados correctamente.",
				icon: "success"
			}).then(() => {
				limpiar();
				window.location.href = "usuario.php"; // Redirigir después de confirmar el mensaje
			});
		},
		error: function () {
			Swal.fire("Error", "Ocurrió un problema al guardar los datos.", "error");
		}
	});
}


function mostrar(id_usuario) {
	$.post("../ajax/usuario.php?op=mostrar", { id_usuario: id_usuario },
		function (data, status) {
			data = JSON.parse(data);
			mostrarform(true);

			$("#nombre").val(data.nombre);
			$("#id_documento").val(data.id_documento);
			$("#id_documento").selectpicker('refresh');
			$("#numero_documento").val(data.numero_documento);
			$("#direccion").val(data.direccion);
			$("#telefono").val(data.telefono);
			$("#email").val(data.email);
			$("#id_cargo").val(data.id_cargo);
			$("#id_cargo").selectpicker('refresh');
			$("#login").val(data.login);
			$("#clave").val("");
			$("#imagenmuestra").show();
			$("#imagenmuestra").attr("src", "../files/usuarios/" + data.imagen);
			$("#imagenactual").val(data.imagen);
			$("#fondomuestra").show();
			$("#fondomuestra").attr("src", "../files/fondo/" + data.fondo);
			$("#fondocactual").val(data.fondo);
			$("#id_usuario").val(data.id_usuario);
			$("#id_tienda").val(data.id_tienda);
			$("#id_tienda").selectpicker('refresh');


		});
	$.post("../ajax/usuario.php?op=permisos&id=" + id_usuario, function (r) {
		$("#permisos").html(r);
	});
}


//funcion para desactivar
function desactivar(id_usuario) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea desactivar este usuario?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, desactivar",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/usuario.php?op=desactivar", { id_usuario: id_usuario }, function (e) {
				Swal.fire("Desactivado", "El usuario ha sido desactivado correctamente.", "success");
				tabla.ajax.reload();
			});
		}
	});
}

function activar(id_usuario) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea activar este usuario?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, activar",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/usuario.php?op=activar", { id_usuario: id_usuario }, function (e) {
				Swal.fire("Activado", "El usuario ha sido activado correctamente.", "success");
				tabla.ajax.reload();
			});
		}
	});
}



init();