var tabla;

//funcion que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();

    // $("#formulario").on("submit", function (e) {
    //     guardaryeditar(e);
    // });
    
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

    //cargamos los items al select metodoPago
    $.post("../ajax/credito.php?op=selectMetodoPago", function (r) {
        $("#id_metodo_pago").html(r);
        $('#id_metodo_pago').selectpicker('refresh');
    });

    //cargamos los items al select comprobante
    $.post("../ajax/credito.php?op=selectComprobante", function (r) {
        $("#id_comprobante").html(r);
        $('#id_comprobante').selectpicker('refresh');
    });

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


    var defaultIntereses = {
        diario: 0.3,
        semana: 2.5,
        quincenal: 5,
        mensual: 10
    };

    // Al cargar la página, se asigna el interés según el período de pago seleccionado (por defecto: diario)
    var periodo = $("#periodo_pago").val();  // Asume que el valor por defecto es "diario"
    if (defaultIntereses.hasOwnProperty(periodo)) {
        $("#interes").val(defaultIntereses[periodo]);
    }

    $("#periodo_pago").on("change", function () {
        var periodo = $(this).val();
        if (defaultIntereses.hasOwnProperty(periodo)) {
            $("#interes").val(defaultIntereses[periodo]);
        }
        actualizarCredito();
    });

    // Actualizar cálculos cuando cambian los demás campos
    $("#inicial, #num_cuotas, #interes, #fecha_inicio, #total_credito").on("change keyup", function () {
        actualizarCredito();
    });


}

// $(function() {
//   // 1) Al hacer submit, prevenimos el guardado directo y volcamos datos al modal
//   $('#formulario').on('submit', function(e) {
//     e.preventDefault();

//     // Rellenar campos del modal (ajusta IDs si cambian)
//     $('#cf_cliente').text($('#id_cliente option:selected').text() || $('#busquedaCliente').val());
//     $('#cf_monto_inicial').text($('#inicial').val());
//     $('#cf_plazo').text($('#num_cuotas').val());
//     $('#cf_tasa').text($('#interes').val());
//     $('#cf_fecha_pago').text($('#fecha_inicio').val());
//     // …añade aquí más campos si quieres mostrarlos…

//     // Mostrar modal
//     $('#confirmModal').modal('show');
//   });

//   // 2) Si confirma, enviamos realmente el formulario
//   $('#confirmGuardar').on('click', function() {
//     $('#confirmModal').modal('hide');
//     // // Desvinculamos para que no vuelva a entrar aquí y enviamos
//     //$('#formulario').off('submit').submit();

//     $("#formulario").on("submit", function (e) {
//          guardaryeditar(e);
//     });
//   });

  
// });

$(function() {
  // 1) Cuando hagan submit, sólo mostramos el modal
  $('#formulario').on('submit', function(e) {
    e.preventDefault();
    // Rellenas los datos del modal...
    $('#cf_cliente').text($('#id_cliente option:selected').text() || $('#busquedaCliente').val());
    $('#cf_monto_inicial').text($('#inicial').val());
    $('#cf_plazo').text($('#num_cuotas').val());
    $('#cf_tasa').text($('#interes').val() + '%');
    $('#cf_fecha_pago').text($('#fecha_inicio').val());
    // etc...
    $('#confirmModal').modal('show');
  });

  // 2) En el botón de confirmar, ocultamos el modal y llamamos a guardaryeditar
  $('#confirmGuardar').on('click', function() {
    $('#confirmModal').modal('hide');

    // Podrías disparar el submit real:
    // $('#formulario').off('submit').submit();

    // O mejor: llama directamente a tu función de guardado:
    // Creas un evento fake con preventDefault desactivado
    const fakeEvent = { preventDefault: () => {} };
    guardaryeditar(fakeEvent);
  });
});


// Función para calcular la Fecha Final según la Fecha de Inicio, Periodo de Pago y Número de Cuotas



function comprobante() {
    $.post("../ajax/credito.php?op=generarNumeroComprobante", function (data) {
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

    $("#busquedaGarante").val("");
	$("#suggestionsg").hide();

    $("#id_cliente_garante").val(1);
    $("#id_cliente_garante").selectpicker('refresh');

    $("#id_metodo_pago").val(1);
    $("#id_metodo_pago").selectpicker('refresh');

    $("#id_comprobante").val(1);
    $("#id_comprobante").selectpicker('refresh');

    $("#registrar").val(0);
	$("#registrar").selectpicker('refresh');

    $("#id_tienda").val(1);
	$("#id_tienda").selectpicker('refresh');

	$("#id_tienda1").val(1);
	$("#id_tienda1").selectpicker('refresh');

    comprobante();

    $("#descripcion").val("");
    $("#inicial").val("");
    $("#periodo_pago").val("");
    $("#periodo_pago").selectpicker('refresh');

    $("#num_cuotas").val("");
    $("#monto_deuda").val("");

    $("#num_cuotas_restante").val("");
    $("#monto_deuda_restante").val("");


    var defaultIntereses = {
        diario: 0.3,
        semana: 2.5,
        quincenal: 5,
        mensual: 10
    };

    // Al cargar la página, se asigna el interés según el período de pago seleccionado (por defecto: diario)
    var periodo = $("#periodo_pago").val();  // Asume que el valor por defecto es "diario"
    if (defaultIntereses.hasOwnProperty(periodo)) {
        $("#interes").val(defaultIntereses[periodo]);
    }


    $("#monto_cuota").val("");
    $("#garantia_extendida_credito").val("");
    $("#garantia_tienda").val("");
    $("#id_estado_credito").val("");


    $("#total_credito").val("0");
    $(".filas").remove();
    $("#total").html("0");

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
            url: '../ajax/credito.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 100,//paginacion
        "order": [[5, "desc"]]//ordenar (columna, orden)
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
            url: '../ajax/credito.php?op=listarArticulos',
            type: "get",
            dataType: "json",
            data: { id_tienda: $("#id_tienda").val() }, // Enviamos el id_tienda seleccionado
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
    
    e.preventDefault(); // Evita que se active la acción predeterminada 
    
    // Unimos fecha y hora antes de enviar
	let fecha = $("#fecha_pago_fecha").val(); // Ej: 2025-07-30
	let hora = $("#fecha_pago_hora").val();   // Ej: 15:45
	let fecha_pago = `${fecha} ${hora}:00`;   // Ej: 2025-07-30 15:45:00

    console.log("fecha_inicio: ", fecha_pago);
	// Asignamos al campo oculto
	$("#fecha_inicio").val(fecha_pago);
    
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
        url: "../ajax/credito.php?op=guardaryeditar",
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

function mostrar(id_credito) {
    $.post("../ajax/credito.php?op=mostrar", { id_credito: id_credito },
        function (data, status) {
            data = JSON.parse(data);
            mostrarform(true);
            // $("#id_cliente").val(data.id_cliente);
            // $("#id_cliente").selectpicker('refresh');

            $("#busquedaCliente").val(data.cliente);
            $("#busquedaGarante").val(data.garante);


            // $("#id_cliente_garante").val(data.id_cliente_garante);
            // $("#id_cliente_garante").selectpicker('refresh');

            $("#id_metodo_pago").val(data.id_metodo_pago);
            $("#id_metodo_pago").selectpicker('refresh')

            $("#inicial").val(data.inicial);
            $("#periodo_pago").val(data.periodo_pago);
            $("#periodo_pago").selectpicker('refresh');
            $("#num_cuotas").val(data.num_cuotas);
            $("#monto_deuda").val(data.monto_deuda);
            console.log("data.fecha_inicio:", data.fecha_inicio);
            let soloFecha = data.fecha_inicio.split(" ")[0]; // "2025-02-15"
            $("#fecha_inicio").val(soloFecha);
            $("#fecha_final").val(data.fecha_final);
            $("#interes").val(data.interes);
            $("#monto_cuota").val(data.monto_cuota);
            $("#garantia_extendida_credito").val(data.garantia_extendida_credito);
            $("#garantia_tienda").val(data.garantia_tienda);
            $("#id_estado_credito").val(data.id_estado_credito);
            $("#num_cuotas_restante").val(data.num_cuotas_restante);
            $("#monto_deuda_restante").val(data.monto_deuda_restante);

            $("#id_comprobante").val(data.id_comprobante);
			$("#id_comprobante").selectpicker('refresh');

            $("#registrar").val(data.registrar);
			$("#registrar").selectpicker('refresh');

            $("#id_tienda1").val(data.id_tienda1);
            $("#id_tienda1").selectpicker('refresh');

            //ocultar y mostrar los botones
            $("#btnGuardar").hide();
            $("#btnCancelar").show();
            $("#btnAgregarArt").hide();
        });
    $.post("../ajax/credito.php?op=listarDetalle&id=" + id_credito, function (r) {
        $("#detalles").html(r);
    });

}

function mostrarPorNumeroComprobante(numero_comprobante) {
	$.post("../ajax/credito.php?op=mostrarPorNumeroComprobante", { numero_comprobante: numero_comprobante },
		function (data, status) {
			data = JSON.parse(data);
            mostrarform(true);
            $("#busquedaCliente").val(data.cliente);
            $("#busquedaGarante").val(data.garante);

            $("#id_metodo_pago").val(data.id_metodo_pago);
            $("#id_metodo_pago").selectpicker('refresh')

            $("#inicial").val(data.inicial);
            $("#periodo_pago").val(data.periodo_pago);
            $("#periodo_pago").selectpicker('refresh');
            $("#num_cuotas").val(data.num_cuotas);
            $("#monto_deuda").val(data.monto_deuda);
            $("#fecha_inicio").val(data.fecha_inicio);
            $("#fecha_final").val(data.fecha_final);
            $("#interes").val(data.interes);
            $("#monto_cuota").val(data.monto_cuota);
            $("#garantia_extendida_credito").val(data.garantia_extendida_credito);
            $("#garantia_tienda").val(data.garantia_tienda);
            $("#id_estado_credito").val(data.id_estado_credito);
            $("#num_cuotas_restante").val(data.num_cuotas_restante);
            $("#monto_deuda_restante").val(data.monto_deuda_restante);

            $("#id_tienda1").val(data.id_tienda);
            $("#id_tienda1").selectpicker('refresh');

            //ocultar y mostrar los botones
            $("#btnGuardar").hide();
            $("#btnCancelar").show();
            $("#btnAgregarArt").hide();
		});
	$.post("../ajax/credito.php?op=listarDetallePorNumeroComprobante&numero_comprobante=" + numero_comprobante, function (r) {
		$("#detalles").html(r);
	});
}


//funcion para desactivar
function anular(id_credito, numero_comprobante) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea anular este crédito?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/credito.php?op=anular", { id_credito: id_credito, numero_comprobante: numero_comprobante }, function (e) {
                Swal.fire("Anulado", "El crédito ha sido anulado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

// function mostrarPorNumeroComprobante(numero_comprobante) {

var impuesto = 18;  // Valor de impuesto para Factura
var cont = 0;
var detalles = 0;

$("#btnGuardar").hide();

// Cuando cambie el select, se ejecuta la función

// Llamar a la función al cargar la página
$(document).ready(function () {
    marcarImpuesto();
});

function marcarImpuesto() {
    $("#id_comprobante").change(marcarImpuesto);
    // Obtener el texto de la opción seleccionada y quitar espacios
    var id_comprobante = $("#id_comprobante option:selected").text().trim();

    // Si la opción es 'Factura', asigna el impuesto (18), de lo contrario, 0
    if (id_comprobante === 'Factura') {
        $("#impuesto").val(impuesto);
    } else {
        $("#impuesto").val("0");
    }
}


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
			'<td><input type="hidden" name="modelo[]" value="' + modelo + '">' + modelo + '</td>'+
            '<td><textarea name="serie[]" required oninput="autoGrow(this)" style="overflow:hidden; resize:none; width:150px;" rows="1">' + serie + '</textarea></td>' +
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

function actualizarCredito() {

    // Obtener otros valores para realizar los cálculos
    var total = parseFloat($("#total_credito").val()) || 0;
    var inicial = parseFloat($("#inicial").val()) || 0;
    var numCuotas = parseInt($("#num_cuotas").val()) || 1;
    var interes = parseFloat($("#interes").val()) || 0;
    var fechaInicioStr = $("#fecha_pago_fecha").val();
    var fechaInicio = new Date(fechaInicioStr);

    //Calcular la deuda base
    var deudaBase = total - inicial;
    
    // Calcular el interés sin redondeo
    var interesCalculado = (total - inicial) * (interes / 100);
    // Usar la función customRound para redondear según la regla: a partir de .45 se redondea al siguiente entero
    var montoInteres = customRound(interesCalculado);

    // Calcular monto_deuda: total menos el inicial, más el interés acumulado en cada cuota
    var montoDeuda = (total - inicial) + montoInteres * numCuotas;
    console.log("montoDeuda:", montoDeuda);

    if (montoDeuda < 0) { montoDeuda = 0; }

    // Calcular la cuota base (sin redondear)
    var cuotaBase = montoDeuda / numCuotas;
    console.log("cuotaBase:", cuotaBase.toFixed(2));


    var deuda = ((cuotaBase).toFixed(2) * numCuotas).toFixed(2);
    console.log("deuda:", deuda);


    // Si se desea, se puede redondear la cuota a 1 decimal (o dejarla entera si se prefiere)
    var montoCuota = cuotaBase;
    $("#monto_cuota").val(montoCuota.toFixed(2));
    // $("#monto_deuda").val(Math.round(montoDeuda).toFixed(1));

    $("#monto_deuda").val(deuda);


    // Ajuste del inicial sugerido (para evitar decimales en la cuota)
    var isug = (((cuotaBase - Math.floor(cuotaBase)).toFixed(2)) * numCuotas) + inicial;
    $("#inicial_sugerido").val(isug.toFixed(0));

    console.log("deuda base:", deudaBase);
    console.log("interesCalculado:", interesCalculado);
    console.log("montoInteres (redondeado):", montoInteres);
    console.log("montoDeuda:", montoDeuda);
    console.log("cuotaBase:", cuotaBase);
    console.log("montoCuota:", montoCuota);

    // Asignar automáticamente el número de cuotas restantes y el monto de deuda restante
    
    $("#monto_deuda_base").val(deudaBase.toFixed(0));
    $("#num_cuotas_restante").val(numCuotas);
    $("#monto_deuda_restante").val(montoDeuda.toFixed(0));

    // Calcular la fecha final según el período de pago y número de cuotas
    var periodoPago = $("#periodo_pago").val();
    var incrementos = {
        diario: { dias: 1 },
        semana: { dias: 7 },
        quincenal: { dias: 15 },
        mensual: { meses: 1 }
    };
    var incremento = incrementos[periodoPago] || { dias: 0 };

    var fechaFinal = new Date(fechaInicio);
    if (incremento.dias) {
        fechaFinal.setDate(fechaFinal.getDate() + (incremento.dias * numCuotas));
    } else if (incremento.meses) {
        fechaFinal.setMonth(fechaFinal.getMonth() + (incremento.meses * numCuotas));
    }

    fechaFinal.setDate(fechaFinal.getDate() + 1);

    // Formatear la fecha final a YYYY-MM-DD
    var anio = fechaFinal.getFullYear();
    var mes = ("0" + (fechaFinal.getMonth() + 1)).slice(-2);
    var dia = ("0" + fechaFinal.getDate()).slice(-2);
    var fechaFinalFormateada = anio + "-" + mes + "-" + dia;
    $("#fecha_final").val(fechaFinalFormateada);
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

        // console.log("Fila " + i + ": Cantidad = " + inpV.value + ", Stock = " + (stkV ? stkV.value : "undefined"));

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
    $("#total_credito").val(total.toFixed(2));
    evaluar();

    actualizarCredito();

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
    $.post("../ajax/cliente.php?op=selectDocumento", function(r){
        $("#modal_id_documento").html(r);
        $('#modal_id_documento').selectpicker('refresh');
        $('#modal_id_documento').val('2'); // Selecciona DNI por defecto
    });

    // mostrar modal
    $('#modalCliente').modal('show');
}

// --- Envío del formulario del modal por AJAX ---
$(document).on('submit', '#formularioModalCliente', function(e) {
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
        success: function(res) {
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
        error: function(xhr, status, err) {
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