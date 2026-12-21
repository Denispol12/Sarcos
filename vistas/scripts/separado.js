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

    $("#registrar").val(0);
    $("#registrar").selectpicker('refresh');

    $("#descripcion").val("");
    $("#deuda_total").val("");
    $("#deuda_pagada").val("");
    $("#deuda_restante").val("");

    $("#id_tienda").val(1);
    $("#id_tienda").selectpicker('refresh');

    $("#id_tienda1").val(1);
    $("#id_tienda1").selectpicker('refresh');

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
            url: '../ajax/separado.php?op=listar',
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
			'copyHtml5',
			'excelHtml5',
			'csvHtml5',
			'pdf'
		],
        "ajax":
        {
            url: '../ajax/separado.php?op=listarArticulos',
            type: "get",
            data: { id_tienda: $("#id_tienda").val() }, // Enviamos el id_tienda seleccionado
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

            $("#id_tienda1").val(data.id_tienda1);
            $("#id_tienda1").selectpicker('refresh');

            // Ocultar botones de edición normal
            $("#btnGuardar").hide();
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
                console.log("Valor de #fecha_hora:", $("#fecha_inicio").val());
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

// function terminarVenta() {
//     if (confirm("¿Está seguro que desea terminar la venta?")) {
//         // Obtén el id_separado desde el select o el campo correspondiente
//         var id_separado = $("#id_separado").val();
//         console.log("is_separado: ", id_separado);

//         // Realiza la petición para actualizar el estado a 3
//         $.post("../ajax/separado.php?op=terminarVenta", { id_separado: id_separado }, function (data) {
//             alert(data);
//             // Luego de terminar la venta, se recarga la página o se actualiza la interfaz
//             location.reload();
//         });
//         actualizarStockArticulos();
//         // Limpia el formulario si es necesario
//         limpiar();
//     }
// }

function terminarVenta() {
    // Mostrar confirmación con SweetAlert2
    Swal.fire({
        title: "¿Está seguro?",
        text: "Esta acción terminará la venta.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, terminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            var id_separado = $("#id_separado").val();
            console.log("id_separado:", id_separado);

            // Mostrar ventana de carga
            Swal.fire({
                title: "Procesando...",
                text: "Terminando la venta, por favor espere.",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.post("../ajax/separado.php?op=terminarVenta", { id_separado: id_separado }, function (data) {
                Swal.fire("Éxito", "Venta terminada correctamente.", "success").then(() => {
                    location.reload(); // recargar luego del OK
                });

                actualizarStockArticulos();
                limpiar();
            }).fail(() => {
                Swal.fire("Error", "Ocurrió un problema al terminar la venta.", "error");
            });
        }
    });
}


function actualizarSeries() {
    // Crear un arreglo para guardar la información de cada detalle
    var seriesData = [];

    // Recorrer cada fila de la tabla que tenga la clase "filas"
    document.querySelectorAll("tr.filas").forEach(function (row) {
        // Obtener el id_detalle_separado de la fila (del atributo data)
        var idDetalle = row.getAttribute("data-id-detalle-separado");
        // Buscar el textarea dentro de la fila (con la clase "serieAuto")
        var textarea = row.querySelector("textarea.serieAuto");
        var serie = textarea ? textarea.value.trim() : "";
        // Agregar el objeto al arreglo
        seriesData.push({ id_detalle: idDetalle, serie: serie });
    });

    console.log("Series Data: ", seriesData);

    // Enviar la información al servidor vía AJAX (enviamos el arreglo como JSON)
    $.ajax({
        url: "../ajax/separado.php?op=actualizarSeries",
        type: "POST",
        data: { seriesData: JSON.stringify(seriesData) },
        success: function (response) {
            alert(response);
        },
        error: function (err) {
            console.error("Error al actualizar series:", err);
        }
    });
}

// function actualizarStockArticulos() {
//     var stockData = [];

//     // Recorremos cada fila de la tabla con clase "filas"
//     document.querySelectorAll("tr.filas").forEach(function (row) {
//         var idArticulo = row.getAttribute("data-id-articulo");
//         var cantidad = row.getAttribute("data-cantidad");
//         var tienda = row.getAttribute("data-id-tienda1");

//         // Convertir cantidad a número y agregar al arreglo
//         stockData.push({
//             id_articulo: idArticulo,
//             cantidad: parseInt(cantidad, 10),
//             id_tienda1: parseInt(tienda, 10) // Aseguramos que id_tienda1 sea un número
//         });
//     });

//     console.log("Stock Data:", stockData);
//     console.log("tienda seleccionada:",id_tienda1);

//     // Enviar los datos al servidor vía AJAX
//     $.ajax({
//         url: "../ajax/separado.php?op=actualizarStock",
//         type: "POST",
//         data: { stockData: JSON.stringify(stockData) },
//         success: function (response) {
//             console.log("Respuesta al actualizar stock:", response);
//         },
//         error: function (err) {
//             console.error("Error al actualizar stock:", err);
//         }
//     });
// }

function actualizarStockArticulos() {
    // 1) Tomamos la tienda seleccionada del select
    const tienda1 = parseInt(document.getElementById("id_tienda1").value, 10);
    console.log("tienda seleccionada:", tienda1);

    const stockData = [];

    // 2) Recorremos cada fila de detalle
    document.querySelectorAll("tr.filas").forEach(row => {
        const idArticulo = parseInt(row.getAttribute("data-id-articulo"), 10);
        const cantidad = parseInt(row.getAttribute("data-cantidad"), 10);

        // Solo agregamos si todo es válido
        if (!isNaN(idArticulo) && !isNaN(cantidad)) {
            stockData.push({
                id_articulo: idArticulo,
                cantidad: cantidad,
                id_tienda1: tienda1  // usamos la misma tienda para todas las filas
            });
        }
        console.log("idArticulo:", idArticulo);
        console.log("cantidad:", cantidad);
        console.log("idTienda1:", tienda1);
    });

    console.log("Stock Data:", stockData);

    // 3) Envío vía AJAX
    $.ajax({
        url: "../ajax/separado.php?op=actualizarStock",
        type: "POST",
        data: { stockData: JSON.stringify(stockData) },
        success: function (response) {
            console.log("Respuesta al actualizar stock:", response);
        },
        error: function (err) {
            console.error("Error al actualizar stock:", err);
        }
    });
}

// function actualizarStockArticulos() {
//   const tienda1 = parseInt($("#id_tienda1").val(), 10);
//   const stockData = [];

//   $("#detalles tr.filas").each(function() {
//     const $row = $(this);

//     // Leer el value del hidden id_articulo
//     const idArticulo = parseInt($row.find('input[name="id_articulo[]"]').val(), 10);
//     // Leer el value del input cantidad
//     const cantidad   = parseInt($row.find('input[name="cantidad[]"]').val(),    10);

//     if (!isNaN(idArticulo) && !isNaN(cantidad)) {
//       stockData.push({ id_articulo: idArticulo, cantidad, id_tienda1: tienda1 });
//     }

//     console.log("idArticulo:", idArticulo);
//     console.log("cantidad:", cantidad);
//     console.log("idTienda1:", tienda1);
//   });

//   console.log("Stock Data:", stockData);

//   $.ajax({
//     url: "../ajax/separado.php?op=actualizarStock",
//     type: "POST",
//     data: { stockData: JSON.stringify(stockData) },
//     success(resp) { console.log("OK:", resp); },
//     error(e)      { console.error("ERROR:", e); }
//   });
// }

//funcion para desactivar
function anular(id_separado, numero_comprobante) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea anular este dato?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/separado.php?op=anular", { id_separado: id_separado, numero_comprobante: numero_comprobante }, function (e) {
                Swal.fire("Anulado", "El dato ha sido anulado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

var cont = 0;
var detalles = 0;



function agregarDetalle(id_articulo, articulo, marca, modelo, monto_total, serie, stock, id_tienda) {
    // Si el stock es undefined o null, se asigna 0 para evitar errores.
    if (!stock || parseInt(stock) <= 0) {
        alert("El artículo " + articulo + " no tiene stock disponible.");
        return;
    }
    var cantidad = 1;
    var descuento = 0;
    var serie = ""; // Si deseas limpiar o ignorar la variable 'serie' pasada

    if (id_articulo != "") {
        var subtotal = cantidad * monto_total;
        var fila = '<tr class="filas" id="fila' + cont + '">' +
            '<td><button type="button" class="btn btn-danger" onclick="eliminarDetalle(' + cont + ')">X</button></td>' +
            '<td><input type="hidden" name="id_articulo[]" value="' + id_articulo + '" data-articulo="' + articulo + '">' + articulo + '</td>' +
            '<td><input type="hidden" name="marca[]" value="' + marca + '">' + marca + '</td>' +
            '<td><input type="hidden" name="modelo[]" value="' + modelo + '">' + modelo + '</td>' +
            '<td><textarea name="serie[]" oninput="autoGrow(this)" style="overflow:hidden; resize:none; width:100%;" rows="1">' + serie + '</textarea></td>' +
            '<td><input type="number" name="cantidad[]" style="width:80px;" value="' + cantidad + '" onchange="modificarSubtotales()"></td>' +
            '<td><input type="number" name="monto_total[]" style="width:80px;" value="' + monto_total + '" onchange="modificarSubtotales()"></td>' +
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
}


// Función de redondeo personalizada:
// Si la parte decimal es >= 0.45, suma 1 al entero; de lo contrario, deja el entero.

function customRound(num) {
    var parteEntera = Math.floor(num);
    var parteDecimal = num - parteEntera;
    return (parteDecimal >= 0.35) ? parteEntera + 1 : parteEntera;
}

function actualizarSeparado() {

    // Obtener otros valores para realizar los cálculos
    var total = parseFloat($("#total_separado").val()) || 0;
    var deudaPagada = parseFloat($("#deuda_pagada").val()) || 0;

    // Calcular deuda_total: total menos el deuda_pagada, más el interés acumulado en cada cuota
    var deudaTotal = total;
    var deudaRestante = deudaTotal - deudaPagada;

    $("#deuda_total").val(deudaTotal.toFixed(0));
    $("#deuda_restante").val(deudaRestante.toFixed(0));
}



function modificarSubtotales() {
    var cant = document.getElementsByName("cantidad[]");
    var prev = document.getElementsByName("monto_total[]");
    var desc = document.getElementsByName("descuento[]");
    var sub = document.getElementsByName("subtotal");
    var stk = document.getElementsByName("stock[]");

    for (var i = 0; i < cant.length; i++) {
        var inpV = cant[i];
        var inpP = prev[i];
        var inpS = sub[i];
        var des = desc[i];
        var stkV = stk[i];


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
    $("#total_separado").val(total.toFixed(2));
    evaluar();

    actualizarSeparado();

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
				$("#modal_direccion").val("");
				$("#modal_direccion_dni").val("");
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

init();