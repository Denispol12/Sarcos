var tabla;

//funcion que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();

    $("#formulario").on("submit", function (e) {
        guardaryeditar(e);
    })

    $("#imagenmuestra").hide();
    //mostramos los permisos
    $.post("../ajax/perfil.php?op=permisos&id=", function (r) {
        $("#permisos").html(r);
    });

    $.post("../ajax/perfil.php?op=selectDocumento", function (r) {
        $("#id_documento").html(r);
        $("#id_documento").selectpicker('refresh');
    });

    //cargamos los items al celect marca
    $.post("../ajax/perfil.php?op=selectCargo", function (r) {
        $("#id_cargo").html(r);
        $("#id_cargo").selectpicker('refresh');
    });

}

//funcion limpiar
function limpiar() {
    $("#nombre").val("");
    $("#documento").val("");
    $("#numero_documento").val("");
    $("#direccion").val("");
    $("#telefono").val("");
    $("#email").val("");
    $("#cargo").val("");
    $("#login").val("");
    $("#clave").val("");
    $("#imagenmuestra").attr("src", "");
    $("#imagenactual").val("");
    $("#id_usuario").val("");
}

//funcion mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listadoregistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

//cancelar form
function cancelarform() {
    limpiar();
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
            url: '../ajax/perfil.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5,//paginacion
        "order": [[0, "desc"]]//ordenar (columna, orden)
    }).DataTable();
}



//funcion para guardaryeditar
function guardaryeditar(e) {
    e.preventDefault(); // Evita el envío del formulario por defecto
    $("#btnGuardar").prop("disabled", true);

    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea editar sus datos?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, guardar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            var formData = new FormData($("#formulario")[0]);

            // Mostrar mensaje de carga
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
                url: "../ajax/perfil.php?op=guardaryeditar",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(datos) {
                    // Cerrar el mensaje de carga y mostrar éxito
                    Swal.fire({
                        title: "Éxito",
                        text: "Datos actualizados correctamente.",
                        icon: "success"
                    }).then(() => {
                        limpiar();
                        window.location.href = "escritorio.php"; // Redirigir después de confirmar el mensaje
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire("Error", "Ocurrió un problema al actualizar los datos.", "error");
                    $("#btnGuardar").prop("disabled", false);
                }
            });
        } else {
            $("#btnGuardar").prop("disabled", false);
        }
    });
}



function mostrar(id_usuario) {
    $.post("../ajax/perfil.php?op=mostrar", { id_usuario: id_usuario },
        function (data, status) {
            data = JSON.parse(data);
            mostrarform(true);

            $("#nombre").val(data.nombre);
            $("#id_documento").val(data.id_documento);
            $("#id_documento").selectpicker('refresh');
            $("#numero_documento").val(data.numero_documento);
            $("#direccion").val(data.direccion);
            $("#telefono").val(data.telefono);
            $("#email").val(data.email);
            $("#id_cargo").val(data.id_cargo);
            $("#id_cargo").selectpicker('refresh');
            $("#login").val(data.login);
            $("#clave").val("");
            $("#imagenmuestra").show();
            $("#imagenmuestra").attr("src", "../files/usuarios/" + data.imagen);
            $("#imagenactual").val(data.imagen);
            $("#fondoactual").val(data.fondo);
            $("#id_usuario").val(data.id_usuario);


        });
    $.post("../ajax/perfil.php?op=permisos&id=" + id_usuario, function (r) {
        $("#permisos").html(r);
    });
}

document.getElementById('btnEditarImagen').addEventListener('click', function () {
    document.getElementById('file-input').click();
});

document.getElementById('btnEditarFondo').addEventListener('click', function () {
    document.getElementById('file-fondo').click();
});

document.getElementById('file-input').addEventListener('change', function (event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('preview-img').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
});

document.getElementById('file-fondo').addEventListener('change', function (event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('fondo-img').style.backgroundImage = `url(${e.target.result})`;
        };
        reader.readAsDataURL(file);
    }
});

init();