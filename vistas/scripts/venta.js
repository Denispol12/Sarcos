var tabla;

//funcion que se ejecuta al inicio
function init() {
	mostrarform(false);
	listar();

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
	marcarImpuesto();

	//cargamos los itemsx al celect marca
	$.post("../ajax/usuario.php?op=selectTienda", function (r) {
		$("#id_tienda").html(r);
		$("#id_tienda").selectpicker('refresh');
	});

	//cargamos los items al select tienda1
	$.post("../ajax/usuario.php?op=selectTienda", function (r) {
		$("#id_tienda1").html(r);
		$("#id_tienda1").selectpicker('refresh');
	});

	// Cada vez que cambie la tienda, recargamos los artículos
	$("#id_tienda").on("changed.bs.select change", function () {
		listarArticulos();
	});

	// Cuando el usuario escriba en el buscador de cliente
	$("#busquedaCliente").on("keyup", function () {
		$("#id_cliente").val("");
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


// llamar al cargar la página para inicializar el número con la fecha actual del input (o hoy)


function comprobante() {

	// obtener el valor actual del input fecha (si no existe, enviamos vacío y el servidor usará hoy)
	var fecha = $("#fecha_pago_fecha").val() || "";

	$.post("../ajax/venta.php?op=generarNumeroComprobante", { fecha_pago_fecha: fecha }, function (data) {
		console.log("Existe #fecha_pago_fecha?:", !!document.querySelector('#fecha_pago_fecha'));
		document.querySelector('#fecha_pago_fecha')?.addEventListener('change', e => console.log('change event, value=', e.target.value));

		// trimmed por si hay espacios
		var numero = data.toString().trim();
		$("#numero_comprobante").val(numero);
		console.log("Número de comprobante generado:", numero);
	}).fail(function (err) {
		console.error("Error al generar número de comprobante:", err);
	});
}



// ya tienes esto en tu código:
// $("#fecha_pago_fecha").on("change", function () { comprobante(); });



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


	$("#id_cliente").val(1);
	// $("#id_cliente").selectpicker('refresh');

	$("#id_metodo_pago").val(1);
	$("#id_metodo_pago").selectpicker('refresh');

	$("#id_comprobante").val(1);
	$("#id_comprobante").selectpicker('refresh');

	$("#id_tienda").val(1);
	$("#id_tienda").selectpicker('refresh');

	$("#id_tienda1").val(1);
	$("#id_tienda1").selectpicker('refresh');
	comprobante();

	$("#descripcion").val("");

	$("#registrar").val(0);
	$("#registrar").selectpicker('refresh');

	$("#total_venta").val("0");
	$(".filas").remove();
	$("#total").html("0");

	//obtenemos la fecha actual
	// var now = new Date();
	// var day = ("0" + now.getDate()).slice(-2);
	// var month = ("0" + (now.getMonth() + 1)).slice(-2);
	// var today = now.getFullYear() + "-" + (month) + "-" + (day);
	// $("#fecha_hora").val(today);

	let now = new Date();
	let year = now.getFullYear();
	let month = ("0" + (now.getMonth() + 1)).slice(-2);
	let day = ("0" + now.getDate()).slice(-2);
	let hours = ("0" + now.getHours()).slice(-2);
	let minutes = ("0" + now.getMinutes()).slice(-2);

	$("#fecha_pago_fecha").val(`${year}-${month}-${day}`);
	$("#fecha_pago_hora").val(`${hours}:${minutes}`);

}

//funcion mostrar formulario
function mostrarform(flag) {
	if (flag) {
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled", false);
		$("#btncliente").show();
		$("#btnagregar").hide();
		listarArticulos();

		$("#btnGuardar").hide();
		$("#btnCancelar").show();
		detalles = 0;
		$("#btnAgregarArt").show();

	} else {
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show();
		$("#btncliente").hide();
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
			url: '../ajax/venta.php?op=listar',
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
			data: { id_tienda: $("#id_tienda").val() }, // Enviamos el id_tienda seleccionado
			//data: { id_tienda: 1 }, // Enviamos el id
			dataType: "json",
			error: function (e) {
				console.log(e.responseText);
			}
		},
		"bDestroy": true,
		"iDisplayLength": 10,//paginacion
		"order": [[1, "asc"]]//ordenar (columna, orden)
	}).DataTable();
}
//funcion para guardaryeditar
function guardaryeditar(e) {
	marcarImpuesto();

	e.preventDefault(); // No se activará la acción predeterminada 
	$("#btnGuardar").prop("disabled", true);

	// Unimos fecha y hora antes de enviar
	let fecha = $("#fecha_pago_fecha").val(); // Ej: 2025-07-30
	let hora = $("#fecha_pago_hora").val();   // Ej: 15:45
	let fecha_pago = `${fecha} ${hora}:00`;   // Ej: 2025-07-30 15:45:00

	// Asignamos al campo oculto
	$("#fecha_hora").val(fecha_pago);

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

	console.log("ID Cliente:", $("#id_cliente").val());
	console.log("ID Venta:", $("#id_venta").val());

	$.ajax({
		url: "../ajax/venta.php?op=guardaryeditar",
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
	limpiar();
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
			$("#id_tienda1").val(data.id_tienda1);
			$("#id_tienda1").selectpicker('refresh');
			$("#id_usuario").val(data.id_usuario);

			console.log("ID Tienda 1:", data.id_cliente);
			console.log("ID venta:", data.id_venta);
			console.log("ID usuario:", data.id_usuario);

			// 1) Carga la cadena completa que viene del servidor
			//    Comprueba en consola que efectivamente sea "YYYY-MM-DD HH:MM:SS"
			const dt = (data.fecha || "").trim();
			console.log("Datetime recibido:", dt);

			if (dt.length >= 16) {
				// 2) Extrae la fecha y la hora
				const soloFecha = dt.substring(0, 10);   // "YYYY-MM-DD"
				const soloHora = dt.substring(11, 16);  // "HH:MM"

				console.log("Solo fecha:", soloFecha, "Solo hora:", soloHora);

				// 3) Asigna a los inputs (asegúrate de que existen con esos IDs)
				$("#fecha_pago_fecha").val(soloFecha);
				$("#fecha_pago_hora").val(soloHora);
				console.log("Fecha y hora asignadas a los inputs:", soloFecha, soloHora);
				console.log("Valor de #fecha_hora:", $("#id_tienda1").val());

			} else {

				console.warn("Formato inesperado de fecha_hora:", dt);
			}

			// Si sigues usando el hidden completo:
			$("#fecha_hora").val(dt);



			//ocultar y mostrar los botones
			$("#btnCancelar").show();
			$("#btnAgregarArt").hide();
		});
	$.post("../ajax/venta.php?op=listarDetalle&id=" + id_venta, function (r) {
		$("#detalles").html(r);
	});

}


//funcion para desactivar
function anular(id_venta, numero_comprobante) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea anular esta venta?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, anular",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/venta.php?op=anular", { id_venta: id_venta, numero_comprobante: numero_comprobante }, function (e) {
				Swal.fire("Anulada", "La venta ha sido anulada correctamente.", "success");
				tabla.ajax.reload();
			});
		}
	});
}


function mostrarPorNumeroComprobante(numero_comprobante) {

	$("#fecha_pago_fecha").off("change");

	$.post("../ajax/venta.php?op=mostrarPorNumeroComprobante", { numero_comprobante: numero_comprobante },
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
			$("#id_tienda1").val(data.id_tienda1);
			$("#id_tienda1").selectpicker('refresh');
			$("#id_usuario").val(data.id_usuario);

			// 1) Carga la cadena completa que viene del servidor
			//    Comprueba en consola que efectivamente sea "YYYY-MM-DD HH:MM:SS"
			const dt = (data.fecha || "").trim();
			console.log("Datetime recibido:", dt);

			if (dt.length >= 16) {
				// 2) Extrae la fecha y la hora
				const soloFecha = dt.substring(0, 10);   // "YYYY-MM-DD"
				const soloHora = dt.substring(11, 16);  // "HH:MM"

				console.log("Solo fecha:", soloFecha, "Solo hora:", soloHora);

				// 3) Asigna a los inputs (asegúrate de que existen con esos IDs)
				$("#fecha_pago_fecha").val(soloFecha);
				$("#fecha_pago_hora").val(soloHora);
				console.log("Fecha y hora asignadas a los inputs:", soloFecha, soloHora);
				console.log("Valor de #fecha_hora:", $("#id_tienda1").val());

			} else {

				console.warn("Formato inesperado de fecha_hora:", dt);
			}

			// Si sigues usando el hidden completo:
			$("#fecha_hora").val(dt);


			//ocultar y mostrar los botones
			$("#btnGuardar").hide();
			$("#btnCancelar").show();
			$("#btnAgregarArt").hide();
		});
	$.post("../ajax/venta.php?op=listarDetallePorNumeroComprobante&numero_comprobante=" + numero_comprobante, function (r) {
		$("#detalles").html(r);
	});

}

var impuesto = 18;  // Valor de impuesto para Factura
var cont = 0;
var detalles = 0;


// Cuando cambie el select, se ejecuta la función

// Llamar a la función al cargar la página
// $(document).ready(function () {
// 	marcarImpuesto();
// });

$(document).ready(function () {
	let bloqueaEvento = false; // Evita ejecuciones no deseadas

	marcarImpuesto();
	function comprobante() {
		if (bloqueaEvento) return; // Si estamos en modo carga, no regenerar

		var fecha = $("#fecha_pago_fecha").val() || "";
		console.log("[comprobante] Fecha a enviar:", fecha);

		$.ajax({
			url: "../ajax/venta.php?op=generarNumeroComprobante",
			method: "POST",
			data: { fecha_pago_fecha: fecha },
			dataType: "text",
			cache: false,
			success: function (data, textStatus, jqXHR) {
				console.log("[comprobante] respuesta raw:", data);
				var numero = (data || "").toString().trim();
				if (numero.length === 0) {
					console.warn("[comprobante] respuesta vacía del servidor");
					$("#numero_comprobante").val("");
				} else {
					$("#numero_comprobante").val(numero);
					console.log("[comprobante] Número de comprobante generado:", numero);
				}
			},
			error: function (jqXHR, textStatus, errorThrown) {
				console.error("[comprobante] Error AJAX:", textStatus, errorThrown);
				console.error("[comprobante] responseText:", jqXHR.responseText);
				$("#numero_comprobante").val("");
			}
		});
	}

	// // Llamada inicial si existe input
	// if ($("#fecha_pago_fecha").length) {
	// 	comprobante();
	// }

	// // Enlazamos eventos
	// $(document).on('change input', '#fecha_pago_fecha', function () {
	// 	console.log("evento change/input detectado value=", $(this).val());
	// 	comprobante();
	// });

	// // Si usas datepicker tipo bootstrap-datepicker:
	// $(document).on('changeDate', '#fecha_pago_fecha', function () {
	// 	console.log("evento changeDate detectado (datepicker)");
	// 	comprobante();
	// });

	// Eventos unificados (solo uno, no duplicar)
	$(document).on('change', '#fecha_pago_fecha', comprobante);

	// Si usas datepicker, evita duplicidad con un solo listener
	$('#fecha_pago_fecha').on('changeDate', comprobante);

	// Exponer función para bloquear eventos cuando cargues datos
	window.bloquearGeneracionComprobante = function (estado) {
		bloqueaEvento = estado;
		console.log("bloqueaEvento =", bloqueaEvento);
	};
});


function marcarImpuesto() {
	$("#id_comprobante").change(marcarImpuesto);
	// Obtener el texto de la opción seleccionada y quitar espacios
	var id_comprobante = $("#id_comprobante option:selected").text().trim();

	// Si la opción es 'Factura', asigna el impuesto (18), de lo contrario, 0
	if (id_comprobante === 'Factura') {
		$("#impuesto").val(impuesto);
	} else if (id_comprobante === 'Boleta simple') {
		$("#busquedaCliente").val("PUBLICO GENERAL");
		$("#impuesto").val("0");
	} else {
		$("#impuesto").val("0");
	}
}


function agregarDetalle(id_articulo, articulo, marca, modelo, precio_venta, serie, stock, id_tienda) {
	$("#btnGuardar").show();
	// Si el stock es undefined o null, se asigna 0 para evitar errores.
	if (!stock || parseInt(stock) <= 0) {
		alert("El artículo " + articulo + " no tiene stock disponible.");
		return;
	}
	var cantidad = 1;
	var descuento = 0;
	var serie = ""; // Si deseas limpiar o ignorar la variable 'serie' pasada

	if (id_articulo != "") {
		var subtotal = cantidad * precio_venta;
		var fila = '<tr class="filas" id="fila' + cont + '">' +
			'<td><button type="button" class="btn btn-danger" onclick="eliminarDetalle(' + cont + ')">X</button></td>' +
			'<td><input type="hidden" name="id_articulo[]" value="' + id_articulo + '" data-articulo="' + articulo + '">' + articulo + '</td>' +
			'<td><input type="hidden" name="marca[]" value="' + marca + '">' + marca + '</td>' +
			'<td><input type="hidden" name="modelo[]" value="' + modelo + '">' + modelo + '</td>' +
			'<td><textarea name="serie[]" required oninput="autoGrow(this)" style="overflow:hidden; resize:none; width:150px;" rows="1">' + serie + '</textarea></td>' +
			'<td><input type="number" name="cantidad[]" style="width:80px;" value="' + cantidad + '" onchange="modificarSubtotales()"></td>' +
			'<td><input type="number" name="precio_venta[]" style="width:80px;" value="' + precio_venta + '" onchange="modificarSubtotales()"></td>' +
			'<td><input type="number" name="descuento[]" style="width:80px;" value="' + descuento + '" onchange="modificarSubtotales()"></td>' +
			'<td><span id="subtotal' + cont + '" name="subtotal">' + subtotal.toFixed(2) + '</span></td>' +
			'<td><input type="hidden" name="id_tienda[]" value="' + id_tienda + '"></td>' +
			'<td><input type="hidden" name="stock[]" value="' + stock + '"></td>' +
			'</tr>';

		cont++;
		detalles++;
		// Asegúrate de que en tu HTML exista un contenedor con id="detalles", por ejemplo:
		// <tbody id="detalles"></tbody>
		$('#detalles').append(fila);
		modificarSubtotales();
	} else {
		alert("Error al ingresar el detalle, revisar los datos del artículo");
	}
	var formData = new FormData($("#formulario")[0]);

	for (var pair of formData.entries()) {
		console.log(pair[0] + ': ' + pair[1]);
	}
}

function modificarSubtotales() {
	var cant = document.getElementsByName("cantidad[]");
	var prev = document.getElementsByName("precio_venta[]");
	var desc = document.getElementsByName("descuento[]");
	var sub = document.getElementsByName("subtotal");
	var stk = document.getElementsByName("stock[]");

	for (var i = 0; i < cant.length; i++) {
		var inpV = cant[i];
		var inpP = prev[i];
		var inpS = sub[i];
		var des = desc[i];
		var stkV = stk[i];

		//console.log("Fila " + i + ": Cantidad = " + inpV.value + ", Stock = " + (stkV ? stkV.value : "undefined"));

		if (parseInt(inpV.value) > parseInt(stkV.value)) {
			bootbox.alert(" La cantidad es stock de este articulo es: " + stkV.value, function () {
				inpV.value = stkV.value;
				modificarSubtotales();
			});
			return;
		}

		var precio = parseFloat(inpP.value) || 0;
		var descuento = parseFloat(des.value) || 0;
		var cantidad = parseInt(inpV.value) || 0;
		var calculoSubtotal = (cantidad * precio) - (cantidad * descuento);
		inpS.value = calculoSubtotal;
		inpS.innerHTML = calculoSubtotal.toFixed(2);
	}
	calcularTotales();
}


function calcularTotales() {
	var sub = document.getElementsByName("subtotal");
	var total = 0.0;
	for (var i = 0; i < sub.length; i++) {
		total += parseFloat(sub[i].value) || 0;
	}
	$("#total").html("S/." + total.toFixed(2));
	$("#total_venta").val(total.toFixed(2));
	evaluar();
}



function evaluar() {

	if (detalles > 0) {
		$("#btnGuardar").show();
	}
	else {
		$("#btnGuardar").hide();
		cont = 0;
	}
}

function eliminarDetalle(indice) {
	$("#fila" + indice).remove();
	calcularTotales();
	detalles = detalles - 1;

}

function mostrarSugerencias(clientes) {
	// Asegura que #suggestions tenga el mismo ancho que #busquedaCliente
	$("#suggestions").css({
		"width": $("#busquedaCliente").outerWidth() + "px",
		"box-sizing": "border-box"
	});

	let html = "<ul class='list-group' style='margin:0;'>";
	clientes.forEach((cli) => {
		// Cuando el usuario haga clic en la sugerencia, se autocompletará el nombre
		html += `
        <li class='list-group-item' style='cursor:pointer;' 
            onclick='seleccionarCliente("${cli.id_cliente}", "${cli.nombre}")'>
          ${cli.numero_documento} - ${cli.nombre}
        </li>`;
	});
	html += "</ul>";

	$("#suggestions").html(html).show();
}


function seleccionarCliente(id_cliente, nombre) {
	// Completa el input con el nombre del cliente
	$("#busquedaCliente").val(nombre);
	$("#id_cliente").val(id_cliente);


	// Oculta las sugerencias
	$("#suggestions").hide();
}

// --- Abrir modal y cargar select de tipos de documento (si usas endpoint que lo devuelve) ---
function abrirModalCliente() {
	// limpiar formulario
	$('#formularioModalCliente')[0].reset();
	$('#modal_id_cliente').val('');
	// Cargar select de documentos (reutiliza tu endpoint que ya usabas)
	$.post("../ajax/cliente.php?op=selectDocumento", function (r) {
		$("#modal_id_documento").html(r);
		$('#modal_id_documento').selectpicker('refresh');
		$('#modal_id_documento').val('2'); // Selecciona DNI por defecto
	});

	// mostrar modal
	$('#modalCliente').modal('show');
}

// --- Envío del formulario del modal por AJAX ---
$(document).on('submit', '#formularioModalCliente', function (e) {
	e.preventDefault();
	$('#btnGuardarModalCliente').prop('disabled', true);

	var formData = new FormData(this);

	// Mostrar SweetAlert (cargando)
	Swal.fire({
		title: "Guardando cliente...",
		text: "Por favor espere...",
		allowOutsideClick: false,
		showConfirmButton: false,
		didOpen: () => { Swal.showLoading(); }
	});

	$.ajax({
		url: "../ajax/cliente.php?op=guardaryeditar",
		type: "POST",
		data: formData,
		contentType: false,
		processData: false,
		success: function (res) {
			// res podría ser texto simple; mostramos éxito
			Swal.close();
			Swal.fire("Éxito", "Cliente registrado correctamente.", "success");

			// Cerrar modal
			$('#modalCliente').modal('hide');
			$('#btnGuardarModalCliente').prop('disabled', false);

			// Recargar select de clientes en la vista ventas y seleccionar el último
			$.post("../ajax/venta.php?op=selectCliente", function (r) {
				$("#id_cliente").html(r);
				// seleccionar la última opción añadida (si tu backend añade al final)
				var lastVal = $("#id_cliente option:last").val();
				if (lastVal) {
					$("#id_cliente").val(lastVal);
				}
				$("#id_cliente").selectpicker('refresh');
			});

		},
		error: function (xhr, status, err) {
			Swal.close();
			$('#btnGuardarModalCliente').prop('disabled', false);
			Swal.fire("Error", "No se pudo guardar el cliente. Revise la consola.", "error");
			console.error(xhr.responseText);
		}
	});
});


// ---- Buscar DNI desde el modal ----
$(document).on("click", "#btnBuscarDniModal", function () {
	const numero = $("#modal_numero_documento").val().trim();
	const tipoDoc = $("#modal_id_documento").val(); // Valor del select (1 = DNI, 2 = RUC, según tu backend)

	console.log("Buscar DNI/RUC:", numero, "Tipo:", tipoDoc);

	// Validamos que sea DNI
	if (tipoDoc !== "2") {
		Swal.fire("Atención", "La búsqueda automática solo está disponible para DNI.", "warning");
		return;
	}

	// Validamos longitud de DNI
	if (numero.length !== 8 || !/^\d+$/.test(numero)) {
		Swal.fire("Error", "El DNI debe tener exactamente 8 dígitos numéricos.", "error");
		return;
	}

	// Mostrar loader
	Swal.fire({
		title: "Consultando...",
		text: "Por favor, espere...",
		allowOutsideClick: false,
		showConfirmButton: false,
		didOpen: () => {
			Swal.showLoading();
		},
	});

	// Llamamos a la API
	$.ajax({
		url: "../ajax/consulta_api.php?op=query",
		type: "POST",
		data: { tipo: "dni", numero: numero },
		dataType: "json",
		success: function (response) {
			Swal.close();


			// Asignamos valores al modal
			if (response && response.document_number) {
				$("#modal_nombre").val(response.full_name || "");
				$("#modal_id_documento").val("2"); // DNI
				$("#modal_numero_documento").val(response.document_number || "");
				$("#modal_direccion").val("-");
				$("#modal_direccion_dni").val("-");
			} else {
				Swal.fire("Error", "No se encontró información para este DNI.", "error");
			}
			$('#modal_id_documento').selectpicker('refresh'); // Refrescamos después de asignar valor
		},
		error: function (xhr, status, error) {
			Swal.close();
			Swal.fire("Error", "Error en la consulta: " + error, "error");
		},
	});
});

function verTicket(id) {

	let iframe = document.getElementById("iframePrint");

	iframe.onload = function () {

		iframe.contentWindow.print();

	};

	iframe.src = "../../ajax/ticket_venta.php?id=" + id;

}

$(document).on("click", "#btnBuscarApi", function () {

	let dni = $("#busquedaCliente").val().trim();

	if (!/^\d{8}$/.test(dni)) {

		Swal.fire(
			"Error",
			"Ingrese un DNI válido.",
			"error"
		);

		return;
	}

	consultarReniec(dni);

});

function consultarReniec(dni) {

	Swal.fire({

		title: "Consultando RENIEC...",

		allowOutsideClick: false,

		showConfirmButton: false,

		didOpen: () => {

			Swal.showLoading();

		}

	});

	$.ajax({

		url: "../ajax/consulta_api.php?op=query",

		type: "POST",

		data: {

			tipo: "dni",

			numero: dni

		},

		dataType: "json",

		success: function (response) {

			Swal.close();

			if (!response.document_number) {

				Swal.fire(

					"No encontrado",

					"El DNI no existe.",

					"error"

				);

				return;

			}

			guardarClienteAutomatico(response);

		},

		error: function () {

			Swal.close();

			Swal.fire(

				"Error",

				"No se pudo consultar RENIEC.",

				"error"

			);

		}

	});

}

function guardarClienteAutomatico(cliente) {

	// Swal.fire({

	// 	title: "Registrando cliente...",

	// 	allowOutsideClick: false,

	// 	showConfirmButton: false,

	// 	didOpen: () => {

	// 		Swal.showLoading();

	// 	}

	// });

	$.ajax({

		url: "../ajax/cliente.php?op=guardaryeditar",

		type: "POST",

		data: {

			id_cliente: "",

			id_documento: 2,

			numero_documento: cliente.document_number,

			nombre: cliente.full_name,

			telefono: "-",

			direccion: "-",

			referencia: "-",

			direccion_dni: "-"

		},

		success: function (res) {

			Swal.close();

			// Colocar nuevamente el DNI en el buscador
			$("#busquedaCliente").val(cliente.document_number);

			// Disparar nuevamente la búsqueda AJAX
			$("#busquedaCliente").trigger("keyup");

			// Mostrar mensaje
			// Swal.fire({
			// 	icon: "success",
			// 	title: "Cliente registrado",
			// 	text: "Seleccione el cliente de la lista.",
			// 	timer: 1500,
			// 	showConfirmButton: false
			// });
		},

		error: function () {

			Swal.close();

			Swal.fire(

				"Error",

				"No fue posible registrar el cliente.",

				"error"

			);

		}

	});
}

init();