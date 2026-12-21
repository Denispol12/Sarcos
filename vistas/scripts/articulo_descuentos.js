var tabla;

// Función que se ejecuta al inicio
function init(){
    listar();
    // Si hubiera un formulario, se podría usar $("#formulario").on("submit", function(e){...});
}

// Función para limpiar campos (si se utiliza en otro contexto)
function limpiar(){
    $("#modelo").val("");
    $("#nombre").val("");
    $("#descripcion").val("");
    $("#imagenmuestra").attr("src", "");
    $("#imagenactual").val("");
    $("#precio_compra").val("");
    $("#precio_venta").val("");
    $("#id_articulo").val("");
}

// Función listar: configura y carga el DataTable
function listar(){
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true, // Activa el proceso del DataTable
        "aServerSide": true, // Paginación y filtrado realizados en el servidor
        dom: 'frtip', // Elementos de control de la tabla
        "ajax": {
            url: '../ajax/articulo_descuentos.php?op=listar',
            type: "get",
            dataType: "json",
            error: function(e){
                console.log(e.responseText);
            }
        },
        "bDestroy": false,
        "iDisplayLength": 7, // Registros por página
        "order": [[1, "asc"]] // Ordenar por la columna 1 ascendente
    }).DataTable();
}

// Función para mostrar el modal de edición del descuento
function editarDescuento(id_articulo, descuentoActual) {
    // Muestra el descuento actual en el modal
    $("#descuento").text(descuentoActual);
    // Limpia el campo para el nuevo descuento
    $("#nuevo_descuento").val("");
    // Guarda el id del artículo en el modal para usarlo después
    $("#modal-editar-articulo_descuento").data("id_articulo", id_articulo);
    // Muestra el modal
    $("#modal-editar-articulo_descuento").modal("show");
}

// Evento para guardar el nuevo descuento
$("#btnGuardarDescuento").click(function(){
    // Obtener el id del artículo almacenado en el modal
    var id_articulo = $("#modal-editar-articulo_descuento").data("id_articulo");
    // Obtener el nuevo descuento ingresado
    var nuevoDescuento = parseInt($("#nuevo_descuento").val());

    // Mostrar mensaje de carga con SweetAlert2
    Swal.fire({
        title: "Actualizando descuento...",
        text: "Por favor, espere...",
        allowOutsideClick: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });

    // Enviar la información al servidor para actualizar el descuento
    $.post("../ajax/articulo_descuentos.php?op=editarDescuento", { 
        id_articulo: id_articulo, 
        nuevo_descuento: nuevoDescuento 
    }, function(response){
        Swal.fire("Éxito", response, "success").then(function(){
            // Recargar la tabla y ocultar el modal después de aceptar el mensaje
            tabla.ajax.reload();
            $("#modal-editar-articulo_descuento").modal("hide");
        });
    }).fail(function(){
        Swal.fire("Error", "No se pudo actualizar el descuento.", "error");
    });
});


// Función para mostrar los datos del artículo (por ejemplo, para pre-cargar el modal o un formulario)
function mostrar(id_articulo){
    $.post("../ajax/articulo_descuentos.php?op=mostrar", { id_articulo: id_articulo }, function(data, status){
        data = JSON.parse(data);
        // Se pueden cargar datos en un formulario o en el modal según se requiera
        $("#id_categoria").val(data.id_categoria);
        $("#id_categoria").selectpicker('refresh');
        $("#id_marca").val(data.id_marca);
        $("#id_marca").selectpicker('refresh');
        $("#modelo").val(data.modelo);
        $("#nombre").val(data.nombre);
        // Mostrar el descuento actual en el modal
        $("#descuento").text(data.descuento);
        $("#descripcion").val(data.descripcion);
        $("#imagenmuestra").show();
        $("#imagenmuestra").attr("src", "../files/articulos/" + data.imagen);
        $("#imagenactual").val(data.imagen);
        $("#id_articulo").val(data.id_articulo);
        $("#precio_compra").val(data.precio_compra);
        $("#precio_venta").val(data.precio_venta);
        generarbarcode();
    });
}

init();
