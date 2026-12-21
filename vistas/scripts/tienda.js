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
	$("#id_tienda").val("");
	$("#nombre").val("");
	$("#direccion").val("");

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
			url:'../ajax/tienda.php?op=listar',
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
    e.preventDefault(); // No se activará la acción predeterminada 
    console.log("id_tienda: ", $("#id_tienda").val());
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
        url: "../ajax/tienda.php?op=guardaryeditar",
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

function mostrar(id_tienda){
	limpiar();
	$.post("../ajax/tienda.php?op=mostrar",{id_tienda : id_tienda},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);

			$("#nombre").val(data.nombre);
			$("#direccion").val(data.direccion);
			$("#id_tienda").val(data.id_tienda);

			
		})
}


//funcion para desactivar
function desactivar(id_tienda) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea desactivar esta tienda?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, desactivar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/tienda.php?op=desactivar", { id_tienda: id_tienda }, function (e) {
                Swal.fire("Desactivado", "La tienda ha sido desactivada correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

function activar(id_tienda) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea activar esta tienda?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, activar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/tienda.php?op=activar", { id_tienda: id_tienda }, function (e) {
                Swal.fire("Activado", "La tienda ha sido activada correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}


init();