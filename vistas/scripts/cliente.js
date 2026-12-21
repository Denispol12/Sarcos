var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
   listar();

   $("#formulario").on("submit",function(e){
   	guardaryeditar(e);
   });

   $.post("../ajax/usuario.php?op=selectDocumento", function (r) {
	$("#id_documento").html(r);
	$("#id_documento").selectpicker('refresh');
});
}

//funcion limpiar
function limpiar(){
	$("#id_documento").val(1);
	$("#id_documento").selectpicker('refresh');

	$("#nombre").val("");
	$("#numero_documento").val("");
	$("#direccion").val("");
	$("#direccion_dni").val("");
	$("#referencia").val("");
	$("#telefono").val("");
	//$("#email").val("");
	$("#id_cliente").val("");
}

//funcion mostrar formulario 
function mostrarform(flag){
	limpiar();
	if(flag){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
	}else{
		$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show();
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
			url:'../ajax/cliente.php?op=listar',
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":100,//paginacion
		"order":[[1,"asc"]]//ordenar (columna, orden)
	}).DataTable();
}
//funcion para guardaryeditar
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
        url: "../ajax/cliente.php?op=guardaryeditar",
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

function mostrar(id_cliente){
	$.post("../ajax/cliente.php?op=mostrar",{id_cliente : id_cliente},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);

			$("#nombre").val(data.nombre);
			$("#id_documento").val(data.id_documento);
			$("#id_documento").selectpicker('refresh');
			$("#numero_documento").val(data.numero_documento);
			$("#direccion").val(data.direccion);referencia
			$("#direccion_dni").val(data.direccion_dni);
			$("#referencia").val(data.referencia);
			$("#telefono").val(data.telefono);
			//$("#email").val(data.email);
			$("#id_cliente").val(data.id_cliente);
		})
}


//funcion para desactivar
function eliminar(id_cliente) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea desactivar este dato?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, desactivar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/cliente.php?op=eliminar", { id_cliente: id_cliente }, function (e) {
                Swal.fire("Desactivado", "El dato ha sido desactivado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

function activar(id_cliente) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea activar este dato?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, activar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/cliente.php?op=activar", { id_cliente: id_cliente }, function (e) {
                Swal.fire("Activado", "El dato ha sido activado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}

init();