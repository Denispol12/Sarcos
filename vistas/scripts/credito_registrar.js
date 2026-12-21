var tabla;

//funcion que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function (e) {
        guardaryeditar(e);
    });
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
            url: '../ajax/credito.php?op=listarregistrar',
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
            url: '../ajax/credito.php?op=listarArticulos',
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
//funcion para guardaryeditar
function guardaryeditar(e) {
    marcarImpuesto();
    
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
            
            $("#id_credito").val(data.id_credito);

            // $("#id_cliente_garante").val(data.id_cliente_garante);
            // $("#id_cliente_garante").selectpicker('refresh');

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

            $("#id_comprobante").val(data.id_comprobante);
			$("#id_comprobante").selectpicker('refresh');

            $("#registrar").val(data.registrar);
			$("#registrar").selectpicker('refresh');

            //ocultar y mostrar los botones
            $("#btnCancelar").show();
            $("#btnAgregarArt").hide();
        });
    $.post("../ajax/credito.php?op=listarDetalle&id=" + id_credito, function (r) {
        $("#detalles").html(r);
    });

}

$(document).ready(function () {
	$("#btnGuardar").on("click", function (e) {
		e.preventDefault(); // Prevenir la acción por defecto del submit

		// Obtén el valor de id_credito según tu lógica (puede venir de un campo oculto o de una variable)
		var id_credito = $("#id_credito").val(); // Ejemplo: suponiendo que tienes un input con id "id_credito"
        console.log("id: ", id_credito);
		// Llama a la función registrar pasándole el id_credito
		registrar(id_credito);
	});
});


function registrar(id_credito) {
	Swal.fire({
		title: "¿Está seguro?",
		text: "¿Desea registrar?",
		icon: "warning",
		showCancelButton: true,
		confirmButtonText: "Sí, registrar",
		cancelButtonText: "Cancelar"
	}).then((result) => {
		if (result.isConfirmed) {
			$.post("../ajax/credito.php?op=rregistrar", { id_credito: id_credito }, function (e) {
				Swal.fire("Registrada", "Se ha sido registrada correctamente.", "success");
				tabla.ajax.reload();
			});
            mostrar(id_credito);
            listar();
		}
	});
    listar();
}

init();