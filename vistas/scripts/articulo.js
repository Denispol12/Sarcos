var tabla;

//funcion que se ejecuta al inicio
function init() {
	limpiar();
	mostrarform(false);
	listar();

	$("#formulario").on("submit", function (e) {
		guardaryeditar(e);
	})

	//cargamos los items al celect categoria
	$.post("../ajax/articulo.php?op=selectCategoria", function (r) {
		$("#id_categoria").html(r);
		$("#id_categoria").selectpicker('refresh');
	});

	//cargamos los items al celect marca
	$.post("../ajax/articulo.php?op=selectMarca", function (r) {
		$("#id_marca").html(r);
		$("#id_marca").selectpicker('refresh');
	});

	//cargamos los items al celect marca
	$.post("../ajax/usuario.php?op=selectTienda", function (r) {
		$("#id_tienda").html(r);
		$("#id_tienda").selectpicker('refresh');
	});
	$("#imagenmuestra").hide();
}

function autoGrow(element) {
	// Restablece la altura para calcular el scrollHeight correctamente
	element.style.height = 'auto';
	// Ajusta la altura al contenido
	element.style.height = (element.scrollHeight) + 'px';
}

//funcion limpiar
function limpiar() {
	$("#nombre").val("");
	$("#id_categoria").val(1);
	$("#id_categoria").selectpicker('refresh');
	$("#id_marca").val(1);
	$("#id_marca").selectpicker('refresh');
	$("#modelo").val("");
	$("#stock").val("0");

	$("#descripcion").val("");
	document.getElementById("descripcion").style.height = "auto";


	$("#imagenmuestra").attr("src", "");
	$("#imagenactual").val("");
	$("#imagen").val("");
	$("#precio_compra").val("");
	$("#precio_venta").val("");
	$("#fecha_ingreso").val("");
	$("#garantia_fabrica").val("");
	$("#print").hide();
	$("#id_articulo").val("");

	$('#stock').closest('.form-group').show();
    $('#id_tienda').closest('.form-group').show();

    // También resetear valores si quieres
    $('#stock').val('0');
    $('#id_tienda').val('1');
    $('#id_tienda').selectpicker('refresh');

	var now = new Date();
	var day = ("0" + now.getDate()).slice(-2);
	var month = ("0" + (now.getMonth() + 1)).slice(-2);
	var today = now.getFullYear() + "-" + (month) + "-" + (day);
	$("#fecha_ingreso").val(today);
	$("#garantia_fabrica").val(today);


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
	limpiar();
	mostrarform(false);

}

//funcion listar
function listar() {
	limpiar();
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
			url: '../ajax/articulo.php?op=listar',
			type: "get",
			dataType: "json",
			error: function (e) {
				console.log(e.responseText);
			}
		},
		"bDestroy": false,
		"iDisplayLength": 30,//paginacion
		"order": [[1, "asc"]]//ordenar (columna, orden)

	}).DataTable();

}
// //funcion para guardaryeditar
// function guardaryeditar(e) {
// 	e.preventDefault();//no se activara la accion predeterminada 
// 	$("#btnGuardar").prop("disabled", true);
// 	var formData = new FormData($("#formulario")[0]);

// 	$.ajax({
// 		url: "../ajax/articulo.php?op=guardaryeditar",
// 		type: "POST",
// 		data: formData,
// 		contentType: false,
// 		processData: false,

// 		success: function (datos) {
// 			bootbox.alert(datos);
// 			mostrarform(false);
// 			tabla.ajax.reload();
// 			// Forzar la recarga de imágenes sin caché
//             $(".imagen-producto").each(function () {
//                 var src = $(this).attr("src");
//                 $(this).attr("src", src + "?t=" + new Date().getTime());
//             });
// 			limpiar();

// 		}
// 	});

// }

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
		url: "../ajax/articulo.php?op=guardaryeditar",
		type: "POST",
		data: formData,
		contentType: false,
		processData: false,
		success: function (datos) {

			// Cerrar el mensaje de carga y mostrar éxito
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



function mostrar(id_articulo) {
	$.post("../ajax/articulo.php?op=mostrar", { id_articulo: id_articulo },
		function (data, status) {
			data = JSON.parse(data);
			mostrarform(true);

			$("#id_categoria").val(data.id_categoria);
			$("#id_categoria").selectpicker('refresh');
			$("#modelo").val(data.modelo);
			$("#nombre").val(data.nombre);
			$("#id_marca").val(data.id_marca);
			$("#id_marca").selectpicker('refresh')
			$("#stock").val(data.stock);
			$("#descripcion").val(data.descripcion);
			autoGrow(document.getElementById("descripcion"));

			$("#imagenmuestra").show();
			$("#imagenmuestra").attr("src", "../files/articulos/" + data.imagen);
			$("#imagenactual").val(data.imagen);
			$("#id_articulo").val(data.id_articulo);
			$("#precio_compra").val(data.precio_compra);
			$("#precio_venta").val(data.precio_venta);

			//Provicional para añadir stock:
			$('#stock').closest('.form-group').hide();
			$('#id_tienda').closest('.form-group').hide();
			generarbarcode();
		})
	limpiar();
}


//funcion para desactivar
function desactivar(id_articulo) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea desactivar este dato?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, desactivar",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/articulo.php?op=desactivar", { id_articulo: id_articulo }, function (e) {
				Swal.fire("Desactivado", "El dato ha sido desactivado correctamente.", "success");
				tabla.ajax.reload();
			});
		}
	});
}

function activar(id_articulo) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea activar este dato?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, activar",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/articulo.php?op=activar", { id_articulo: id_articulo }, function (e) {
				Swal.fire("Activado", "El dato ha sido activado correctamente.", "success");
				tabla.ajax.reload();
			});
		}
	});
}

function generarbarcode() {
	modelo = $("#modelo").val();
	JsBarcode("#barcode", modelo);
	$("#print").show();

}

function imprimir() {
	$("#print").printArea();
}

function generarSeries() {
	// Obtener el valor del stock
	var stockInput = document.getElementById('stock');
	var stock = parseInt(stockInput.value, 10);
	var container = document.getElementById('seriesContainer');
	container.innerHTML = ''; // Limpiar campos previos

	// Verificar que se haya ingresado un número válido mayor que cero
	if (!isNaN(stock) && stock > 0) {
		for (var i = 0; i < stock; i++) {
			// Crear un contenedor para cada campo (opcional, para mejorar el estilo)
			var div = document.createElement('div');
			div.className = 'form-group';

			// Crear la etiqueta para el campo
			var label = document.createElement('label');
			label.textContent = 'Serie ' + (i + 1) + ':';
			div.appendChild(label);

			// Crear el campo de texto para la serie
			var input = document.createElement('input');
			input.type = 'text';
			input.name = 'serie[]'; // Permite enviar un array de series en el formulario
			input.className = 'form-control';
			// Valor por defecto
			input.value = 'Sin serie';
			div.appendChild(input);

			// Agregar el contenedor al contenedor principal
			container.appendChild(div);
		}
	} else {
		container.innerHTML = '';
	}
}

//###############################################################################################
$(document).ready(function () {
	$("#fileInput").change(function () {
		var file = this.files[0];
		if (!file) return;

		var formData = new FormData();
		formData.append("archivo", file);

		$.ajax({
			url: "../ajax/articulo.php?op=importarExcel",
			type: "POST",
			data: formData,
			contentType: false,
			processData: false,
			beforeSend: function () {
				Swal.fire({
					title: "Subiendo...",
					text: "Por favor, espere...",
					showConfirmButton: false,
					allowOutsideClick: false,
					willOpen: () => {
						Swal.showLoading();
					},
				});
			},
			success: function (response) {
				console.log(response); // Verifica en la consola

				Swal.fire("Éxito", "Archivo importado correctamente.", "success");
				tabla.ajax.reload(); // Recargar la tabla
			},
			error: function () {
				Swal.fire("Error", "No se pudo importar el archivo.", "error");
			}
		});
	});
});


init();