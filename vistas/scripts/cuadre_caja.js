var tablaIngresos, tablaEgresos;

//funcion que se ejecuta al inicio
// $(document).ready(function() {
//     // Configurar filtro por defecto a "día"
//     var now = new Date();
//     var day = ("0" + now.getDate()).slice(-2);
//     var month = ("0" + (now.getMonth() + 1)).slice(-2);
//     var today = now.getFullYear() + "-" + month + "-" + day;

//     // Asigna la fecha de hoy al input del filtro de día y selecciona el filtro "dia"
//     $("#filtroDia").val(today);
//     $("#filterRange").val("dia").trigger("change");



//     // Llama a la función que recarga totales con el parámetro predeterminado
//     recargarTotales({fecha: today});

//     // Inicializa las tablas u otras funciones de la página
// });

$(document).ready(function () {
    // Configurar filtro por defecto a "día"
    var now = new Date();
    var day = ("0" + now.getDate()).slice(-2);
    var month = ("0" + (now.getMonth() + 1)).slice(-2);
    var today = now.getFullYear() + "-" + month + "-" + day;

    $("#filtroDia").val(today);
    $("#filterRange").val("dia").trigger("change");

    // Inicializamos la UI completa (carga select, tablas, etc.)
    init();
});

function init() {
    mostrarform(false);
    listari();
    listare();
    configurarFiltros();

    // cargamos los items al select tienda1 y luego recargamos totales con el filtro actual
    $.post("../ajax/usuario.php?op=selectTienda", function (r) {
        $("#id_tienda1").html(r);
        $("#id_tienda1").selectpicker('refresh');

        // seleccionar primera si no hay seleccionada
        if (!$("#id_tienda1").val()) {
            $("#id_tienda1").val($("#id_tienda1 option:first").val()).selectpicker('refresh');
        }

        // usamos getFilterParams para respetar el filtro actual
        var params = getFilterParams();

        // carga inicial de totales y tablas con los params actuales
        recargarTotales(params);
        tablaIngresos.ajax.url('../ajax/cuadre_caja.php?op=listari&' + $.param(params)).load();
        tablaEgresos.ajax.url('../ajax/cuadre_caja.php?op=listare&' + $.param(params)).load();
    });

    // cuando cambie la tienda recargamos usando el filtro actual
    $("#id_tienda1").on('changed.bs.select change', function () {
        var params = getFilterParams();
        recargarTotales(params);
        tablaIngresos.ajax.url('../ajax/cuadre_caja.php?op=listari&' + $.param(params)).load();
        tablaEgresos.ajax.url('../ajax/cuadre_caja.php?op=listare&' + $.param(params)).load();
    });

    // dentro de init(), justo después de recargar totales/tablas
    // botón para ver cuadre global (todas las tiendas)
    // dentro de init(), justo después de poblar el select...
    $("#btnTodasTiendas").off('click').on('click', function () {
        console.log("Botón Todas presionado");

        // 1) Cambiar el select correctamente según si usas bootstrap-select
        if (typeof $("#id_tienda1").selectpicker === 'function') {
            // método correcto para bootstrap-select
            $("#id_tienda1").selectpicker('val', '0'); // selecciona "Todas"
            $("#id_tienda1").trigger('changed.bs.select'); // forzar evento
        } else {
            // fallback si no hay bootstrap-select
            $("#id_tienda1").val("0").trigger('change');
        }

        // 2) debug rápido: imprime el valor real después de cambiar
        console.log("Valor select tras set:", $("#id_tienda1").val());

        // 3) reconstruir params y recargar
        var params = getFilterParams();
        console.log("Recargando (Todas) con params:", params);
        recargarTotales(params);
        tablaIngresos.ajax.url(`../ajax/cuadre_caja.php?op=listari&fecha=${fecha}&mes=${mes}&anio=${anio}&desde=${desde}&hasta=${hasta}&id_tienda=${id_tienda}`).load();
        tablaEgresos.ajax.url(`../ajax/cuadre_caja.php?op=listare&fecha=${fecha}&mes=${mes}&anio=${anio}&desde=${desde}&hasta=${hasta}&id_tienda=${id_tienda}`).load();

    });
}



function recargarTotales(params) {
    var tienda = $("#id_tienda1").val();
    if (tienda) params.id_tienda = tienda;
    console.log("Recargando totales con parámetros id:", params);

    $.post("../ajax/cuadre_caja.php?op=totales", params, function (response) {
        // Se asume que la respuesta es un objeto JSON
        $("#totalIngresos").text(parseFloat(response.totalIngresos).toFixed(2));
        $("#totalEgresos").text(parseFloat(response.totalEgresos).toFixed(2));
        var saldo = parseFloat(response.totalIngresos) - parseFloat(response.totalEgresos);
        $("#saldoTotal").text(saldo.toFixed(2));
    }, "json");
}


// function init() {
//     mostrarform(false);
//     listari();
//     listare();
//     configurarFiltros();
//     tablaEgresos.ajax.reload();
//     tablaIngresos.ajax.reload();

//     //cargamos los items al select tienda1
// 	$.post("../ajax/usuario.php?op=selectTienda", function (r) {
// 		$("#id_tienda1").html(r);
// 		$("#id_tienda1").selectpicker('refresh');
// 	});

// }

function configurarFiltros() {
    // Mostrar/ocultar campos según el filtro seleccionado
    $("#filterRange").change(function () {
        var filtro = $(this).val();
        $("#filterDia, #filterSemana, #filterMes, #filterAnio, #filterRango, #filterRangoHasta").hide();
        if (filtro === "dia") {
            $("#filterDia").show();
        } else if (filtro === "semana") {
            $("#filterSemana").show();
        } else if (filtro === "mes") {
            $("#filterMes").show();
        } else if (filtro === "anio") {
            $("#filterAnio").show();
        } else if (filtro === "rango") {
            $("#filterRango, #filterRangoHasta").show();
        }
    });


    var debounceTimer;

    $("#btnFiltrar").click(function () {
        $("#btnFiltrar").prop("disabled", true);

        var params = getFilterParams(); // aquí obtenemos fecha/mes/rango + id_tienda

        tablaIngresos.ajax.url('../ajax/cuadre_caja.php?op=listari&' + $.param(params)).load();
        tablaEgresos.ajax.url('../ajax/cuadre_caja.php?op=listare&' + $.param(params)).load();

        clearTimeout(window._debounceTotales);
        window._debounceTotales = setTimeout(function () {
            recargarTotales(params);
            $("#btnFiltrar").prop("disabled", false);
        }, 150);
    });

    // $("#btnFiltrar").click(function () {
    //     // Deshabilitar el botón para evitar múltiples clics consecutivos
    //     $("#btnFiltrar").prop("disabled", true);

    //     // Construir el objeto de parámetros según el filtro seleccionado
    //     var filtro = $("#filterRange").val();
    //     var params = {};
    //     if (filtro === "dia") {
    //         params.fecha = $("#filtroDia").val();
    //     } else if (filtro === "semana") {
    //         params.semana = $("#filtroSemana").val();
    //     } else if (filtro === "mes") {
    //         params.mes = $("#filtroMes").val();
    //     } else if (filtro === "anio") {
    //         params.anio = $("#filtroAnio").val();
    //     } else if (filtro === "rango") {
    //         params.desde = $("#filtroDesde").val();
    //         params.hasta = $("#filtroHasta").val();
    //     } else{
    //         params.fecha = $("#filtroDia").val();
    //     }

    //     // Añadir id_tienda siempre
    //     params.id_tienda = $("#id_tienda1").val() || "";

    //     // Recargar las tablas con los parámetros de filtrado
    //     tablaIngresos.ajax.url('../ajax/cuadre_caja.php?op=listari&' + $.param(params)).load();
    //     tablaEgresos.ajax.url('../ajax/cuadre_caja.php?op=listare&' + $.param(params)).load();


    //     // Usa debounce para evitar llamadas repetidas en sucesión rápida
    //     clearTimeout(debounceTimer);
    //     debounceTimer = setTimeout(function () {
    //         var tienda = $("#id_tienda1").val();
    //         if (tienda) params.id_tienda = tienda;
    //         console.log("Recargando totales con parámetros id 3:", params);
    //         $.post("../ajax/cuadre_caja.php?op=totales", params, function (response) {
    //             // Asumimos que el servidor devuelve JSON con totalIngresos y totalEgresos
    //             $("#totalIngresos").text(parseFloat(response.totalIngresos).toFixed(2));
    //             $("#totalEgresos").text(parseFloat(response.totalEgresos).toFixed(2));
    //             var saldo = parseFloat(response.totalIngresos) - parseFloat(response.totalEgresos);
    //             $("#saldoTotal").text(saldo.toFixed(2));
    //             $("#btnFiltrar").prop("disabled", false);
    //         }, "json").fail(function () {
    //             $("#btnFiltrar").prop("disabled", false);
    //         });
    //     }, 50);  // 300 milisegundos de retardo (ajústalo según necesites)
    // });


}

// --- función que obtiene los parámetros del filtro actual y la tienda ---
function getFilterParams() {
    var filtro = $("#filterRange").val();
    var params = {};

    if (filtro === "dia") {
        params.fecha = $("#filtroDia").val();
    } else if (filtro === "semana") {
        params.semana = $("#filtroSemana").val();
    } else if (filtro === "mes") {
        params.mes = $("#filtroMes").val();
    } else if (filtro === "anio") {
        params.anio = $("#filtroAnio").val();
    } else if (filtro === "rango") {
        params.desde = $("#filtroDesde").val();
        params.hasta = $("#filtroHasta").val();
    } else {
        // por si no hay filtro seleccionado, usar día actual
        params.fecha = $("#filtroDia").val();
    }

    // añadir id_tienda sólo si no es 0 ni vacío
    var tienda = $("#id_tienda1").val();
    if (tienda && tienda !== "0") {
        params.id_tienda = tienda;
    }

    return params;
}


// --- recargarTotales ahora recibe directamente params (sigue igual) ---
function recargarTotales(params) {
    console.log("Recargando totales con parámetros:", params);
    $.post("../ajax/cuadre_caja.php?op=totales", params, function (response) {
        $("#totalIngresos").text(parseFloat(response.totalIngresos).toFixed(2));
        $("#totalEgresos").text(parseFloat(response.totalEgresos).toFixed(2));
        var saldo = parseFloat(response.totalIngresos) - parseFloat(response.totalEgresos);
        $("#saldoTotal").text(saldo.toFixed(2));
    }, "json").fail(function (xhr, status, err) {
        console.error("Error totales:", status, err, xhr.responseText);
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


//funcion listar
function listari() {
    tablaIngresos = $('#tbllistadoi').dataTable({
        "aProcessing": true,//activamos el procedimiento del datatable
        "aServerSide": true,//paginacion y filrado realizados por el server
        "lengthChange": false,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax":
        {
            url: '../ajax/cuadre_caja.php?op=listari',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5,//paginacion
        "order": [[2, "desc"]],//ordenar (columna, orden)
        // "drawCallback": function(settings) {
        //     calcularTotales();
        // }
    }).DataTable();
    // tablaIngresos.on('draw.dt', function () {
    //     calcularTotales();
    // });


}

function listare() {
    tablaEgresos = $('#tbllistadoe').dataTable({
        "aProcessing": true,//activamos el procedimiento del datatable
        "aServerSide": true,//paginacion y filrado realizados por el server
        "lengthChange": false,
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax":
        {
            url: '../ajax/cuadre_caja.php?op=listare',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5,//paginacion
        "order": [[2, "desc"]],//ordenar (columna, orden)
        // "drawCallback": function(settings) {
        //     calcularTotales();
        // }
    }).DataTable();
    ;
    // tablaEgresos.on('draw.dt', function () {
    //     calcularTotales();
    // });


}

// Asegúrate de definir esta función antes de usarla en calcularTotales()
function parseCurrency(value) {
    if (typeof value === "string") {
        // Elimina cualquier carácter que no sea dígito, punto o signo negativo
        value = value.replace(/[^0-9.-]+/g, '');
    }
    return parseFloat(value) || 0;
}

function calcularTotales() {
    var totalIngresos = 0, totalEgresos = 0;

    // Sumar la columna de Total Ingreso (índice 6) en la tabla de ingresos
    tablaIngresos.column(6, { search: 'applied' }).data().each(function (value, index) {
        var num = parseCurrency(value);
        totalIngresos += num;
    });

    // Sumar la columna de Monto (índice 4) en la tabla de egresos
    tablaEgresos.column(4, { search: 'applied' }).data().each(function (value, index) {
        var num = parseCurrency(value);
        totalEgresos += num;
    });

    // Actualizar la vista con los totales calculados
    $("#totalIngresos").text(totalIngresos.toFixed(2));
    $("#totalEgresos").text(totalEgresos.toFixed(2));
    var saldo = totalIngresos - totalEgresos;
    $("#saldoTotal").text(saldo.toFixed(2));
}

init();