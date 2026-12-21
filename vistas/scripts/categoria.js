var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
   listar();

   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   })
   $("#imagenmuestra").hide();

}

//funcion limpiar
function limpiar(){
	$("#id_categoria").val("");
	$("#nombre").val("");
	$("#descripcion").val("");
	$("#imagenmuestra").attr("src", "");
	$("#imagenactual").val("");
	$("#imagen").val("");

}

//funcion mostrar formulario
function mostrarform(flag){
	if(flag){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
	}else{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show();
		limpiar();

	}
}

//cancelar form
function cancelarform(){
	limpiar();
	mostrarform(false);
}

//funcion listar
function listar(){
	tabla=$('#tbllistado').dataTable({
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
			url:'../ajax/categoria.php?op=listar',
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":100,//paginacion
		"order":[[0,"desc"]]//ordenar (columna, orden)
	}).DataTable();
}
//funcion para guardaryeditar
function guardaryeditar(e) {
    e.preventDefault(); 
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
        url: "../ajax/categoria.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {
            Swal.fire("Éxito", "Categoría guardada correctamente.", "success");

            // Recargar la tabla
            tabla.ajax.reload(null, false);

            mostrarform(false);
            limpiar();
        },
        error: function () {
            Swal.fire("Error", "Ocurrió un problema al guardar la categoría.", "error");
        }
    });
}


function mostrar(id_categoria){
	limpiar();
	$.post("../ajax/categoria.php?op=mostrar",{id_categoria : id_categoria},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);

			$("#nombre").val(data.nombre);
			$("#descripcion").val(data.descripcion);
			$("#id_categoria").val(data.id_categoria);
			$("#imagenmuestra").show();
			$("#imagenmuestra").attr("src", "../files/categorias/" + data.imagen);
			$("#imagenactual").val(data.imagen);
		})
}


//funcion para desactivar
function desactivar(id_categoria) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea desactivar este dato?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, desactivar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/categoria.php?op=desactivar", { id_categoria: id_categoria }, function (e) {
                Swal.fire("Desactivado", "El dato ha sido desactivado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

function activar(id_categoria) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea activar este dato?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, activar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/categoria.php?op=activar", { id_categoria: id_categoria }, function (e) {
                Swal.fire("Activado", "El dato ha sido activado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}


init();