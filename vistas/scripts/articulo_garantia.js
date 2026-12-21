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

    //cargamos los items al select cliente
    $.post("../ajax/venta.php?op=selectCliente", function (r) {
        $("#id_cliente").html(r);
        $("#id_cliente").val(1);
        $('#id_cliente').selectpicker('refresh');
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


//funcion limpiar
function limpiar() {

    $("#busquedaCliente").val("");
    $("#descripcion").val("");
    $("#fecha_ingreso").val("");
    $("#fecha_devolucion").val("");
    $("#id_tienda1").val(1);
    $("#id_tienda1").selectpicker('refresh');
    

    var now = new Date();
    var day = ("0" + now.getDate()).slice(-2);
    var month = ("0" + (now.getMonth() + 1)).slice(-2);
    var today = now.getFullYear() + "-" + (month) + "-" + (day);
    $("#fecha_ingreso").val(today);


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
            url: '../ajax/articulo_garantia.php?op=listar',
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
    $("#btnGuardar").prop("enable", true);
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
        url: "../ajax/articulo_garantia.php?op=guardaryeditar",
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



function mostrar(id_garantia) {
    $.post("../ajax/articulo_garantia.php?op=mostrar", { id_garantia: id_garantia },
        function (data, status) {
            data = JSON.parse(data);
            mostrarform(true);
            $("#busquedaCliente").val(data.cliente);
            $("#descripcion").val(data.descripcion);
            $("#fecha_ingreso").val(data.fecha_ingreso);
            $("#fecha_devolucion").val(data.fecha_devolucion);
            $("#btnGuardar").hide();
            $("#id_tienda1").val(data.id_tienda);
            $("#id_tienda1").selectpicker('refresh');
        })
}

function eliminar(id_garantia) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea eliminar este garantia?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/articulo_garantia.php?op=eliminar", { id_garantia: id_garantia }, function (e) {
                Swal.fire("Eliminado", "El garantia ha sido eliminado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

function en_proceso(id_garantia) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea continuar esta garantia?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, continuar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/articulo_garantia.php?op=en_proceso", { id_garantia: id_garantia }, function (e) {
                Swal.fire("Actualizado", "El articulo en garantia fue registrado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

function en_proceso(id_garantia) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea continuar esta garantia?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, continuar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/articulo_garantia.php?op=en_proceso", { id_garantia: id_garantia }, function (e) {
                Swal.fire("Actualizado", "El articulo en garantia fue registrado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

function continuar(id_garantia) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "Seleccione el resultado de la garantía",
        icon: "question",
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: "Resuelto",
        denyButtonText: "No Resuelto",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // Caso RESUELTO
            $.post("../ajax/articulo_garantia.php?op=resuelto", { id_garantia: id_garantia }, function (e) {
                Swal.fire("Actualizado", "El artículo en garantía fue marcado como RESUELTO.", "success");
                tabla.ajax.reload();
            });
        } else if (result.isDenied) {
            // Caso NO RESUELTO
            $.post("../ajax/articulo_garantia.php?op=no_resuelto", { id_garantia: id_garantia }, function (e) {
                Swal.fire("Actualizado", "El artículo en garantía fue marcado como NO RESUELTO.", "info");
                tabla.ajax.reload();
            });
        }
    });
}

function finalizar(id_garantia) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea finalizar esta garantía?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, finalizar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/articulo_garantia.php?op=finalizar", { id_garantia: id_garantia }, function (e) {
                Swal.fire("Finalizado", "La garantía fue cerrada correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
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

init();