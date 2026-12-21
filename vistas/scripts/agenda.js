var tabla;
var calendar;
var eventoSeleccionado = null;

// Función que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();
    cargarEstadisticas();

    $("#formulario").on("submit", function (e) {
        guardaryeditar(e);
    });

    // Establecer fecha actual por defecto
    var hoy = new Date().toISOString().split('T')[0];
    $("#fecha").val(hoy);

    // Inicializar el selector de color por tipo de tarea
    $("#tipo_tarea").change(function () {
        var tipo = $(this).val();
        var colores = {
            'Reunión': '#28a745',
            'Tarea': '#007bff',
            'Cita': '#ffc107',
            'Llamada': '#17a2b8',
            'Evento': '#e83e8c',
            'Recordatorio': '#6f42c1',
            'Otro': '#6c757d'
        };
        $("#color").val(colores[tipo] || '#007bff');
    });
}

// Función limpiar
function limpiar() {
    $("#id").val("");
    $("#titulo").val("");
    $("#descripcion").val("");
    $("#fecha").val(new Date().toISOString().split('T')[0]);
    $("#hora").val("");
    $("#tipo_tarea").val("");
    $("#tipo_tarea").selectpicker('refresh');
    $("#color").val("#007bff");
}

// Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listadoregistros").hide();
        $("#vistaCalendario").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
        $("#estadisticas").hide();
        // Ocultar botones del header cuando está el formulario
        $("#btnVerCalendario").hide();
        $("#btnFiltrarEstado").hide();
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#vistaCalendario").hide();
        $("#btnagregar").show();
        $("#estadisticas").show();
        // Mostrar botones originales
        $("#btnVerCalendario").show();
        $("#btnFiltrarEstado").show();
    }
}

// Función cancelar formulario
function cancelarform() {
    limpiar();
    mostrarform(false);
}

// Función listar
function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../ajax/agenda.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10,
    }).DataTable();
}

// Función para guardar o editar
function guardaryeditar(e) {
    e.preventDefault();
    $("#btnGuardar").prop("disabled", true);
    var formData = new FormData($("#formulario")[0]);

    $.ajax({
        url: "../ajax/agenda.php?op=guardaryeditar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,

        success: function (datos) {
            bootbox.alert(datos);
            mostrarform(false);
            tabla.ajax.reload();
            cargarEstadisticas();
            if (calendar) {
                calendar.refetchEvents();
            }
        }
    });

    limpiar();
}

// Función para mostrar un registro
function mostrar(id) {
    $.post("../ajax/agenda.php?op=mostrar", { id: id }, function (data, status) {
        data = JSON.parse(data);
        mostrarform(true);

        $("#id").val(data.id);
        $("#titulo").val(data.titulo);
        $("#descripcion").val(data.descripcion);
        $("#fecha").val(data.fecha);
        $("#hora").val(data.hora);
        $("#tipo_tarea").val(data.tipo_tarea);
        $("#tipo_tarea").selectpicker('refresh');
        $("#color").val(data.color);
    });
}

// Función para ocultar botones de agenda
function ocultarBotonesAgenda() {
    $("#btnVerCalendario").hide();
    $("#btnFiltrarEstado").hide();
}

// Función para eliminar
// function anular(id) {
//     bootbox.confirm("¿Está seguro de anular este evento?", function (result) {
//         if (result) {
//             $.post("../ajax/agenda.php?op=anular", { id: id }, function (e) {
//                 bootbox.alert(e);
//                 tabla.ajax.reload();
//                 cargarEstadisticas();
//                 if (calendar) {
//                     calendar.refetchEvents();
//                 }
//             });
//         }
//     });
// }

// // Función para cancelar
// function cancelar(id) {
//     bootbox.confirm("¿Está seguro de cancelar este evento?", function (result) {
//         if (result) {
//             $.post("../ajax/agenda.php?op=cancelar", { id: id }, function (e) {
//                 bootbox.alert(e);
//                 tabla.ajax.reload();
//                 cargarEstadisticas();
//             });
//         }
//         inicializarCalendario();
//     });

// }

// // Función para activar
// function terminar(id) {
//     bootbox.confirm("¿Está seguro de terminar este evento?", function (result) {
//         if (result) {
//             $.post("../ajax/agenda.php?op=terminar", { id: id }, function (e) {
//                 bootbox.alert(e);
//                 tabla.ajax.reload();
//                 cargarEstadisticas();
//             });
//         }
//     });
// }

// Función para anular
function anular(id) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea anular este evento?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar loading
            Swal.fire({
                title: "Procesando...",
                text: "Por favor, espere...",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.post("../ajax/agenda.php?op=anular", { id: id }, function (e) {
                Swal.fire("Anulado", e, "success").then(() => {
                    tabla.ajax.reload();
                    cargarEstadisticas();
                    if (calendar) {
                        calendar.refetchEvents();
                    }
                });
            }).fail(function () {
                Swal.fire("Error", "No se pudo anular el evento.", "error");
            });
        }
    });
}

// Función para cancelar
function cancelar(id) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea cancelar este evento?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, cancelar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: "Procesando...",
                text: "Por favor, espere...",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.post("../ajax/agenda.php?op=cancelar", { id: id }, function (e) {
                Swal.fire("Cancelado", e, "success").then(() => {
                    tabla.ajax.reload();
                    cargarEstadisticas();
                    inicializarCalendario();
                });
            }).fail(function () {
                Swal.fire("Error", "No se pudo cancelar el evento.", "error");
            });
        }
    });
}

// Función para terminar
function terminar(id) {
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea marcar este evento como terminado?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, terminar",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: "Procesando...",
                text: "Por favor, espere...",
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.post("../ajax/agenda.php?op=terminar", { id: id }, function (e) {
                Swal.fire("Terminado", e, "success").then(() => {
                    tabla.ajax.reload();
                    cargarEstadisticas();
                });
            }).fail(function () {
                Swal.fire("Error", "No se pudo terminar el evento.", "error");
            });
        }
    });
}


// Función para cargar estadísticas
function cargarEstadisticas() {
    $.ajax({
        url: "../ajax/agenda.php?op=estadisticas",
        type: "GET",
        dataType: "json",
        success: function (data) {
            $("#total_eventos").text(data.total_eventos || 0);
            $("#eventos_hoy").text(data.eventos_hoy || 0);
            $("#eventos_semana").text(data.eventos_semana || 0);
            $("#eventos_mes").text(data.eventos_mes || 0);
        }
    });
}

// Función para buscar eventos
function buscarEventos() {
    var busqueda = $("#busqueda").val();

    if (busqueda.trim() === "") {
        tabla.ajax.reload();
        return;
    }

    tabla = $('#tbllistado').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../ajax/agenda.php?op=buscar&busqueda=' + busqueda,
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [[2, "desc"]]
    }).DataTable();
}

// Función para mostrar el calendario
function mostrarCalendario() {
    $("#listadoregistros").hide();
    $("#formularioregistros").hide();
    $("#vistaCalendario").show();
    $("#btnagregar").hide();
    $("#estadisticas").hide();
    $("#btnVerCalendario").hide();
    $("#btnFiltrarEstado").hide();
    $("#btnVolverLista").show();

    if (!calendar) {
        inicializarCalendario();
    } else {
        setTimeout(function () {
            calendar.render();
        }, 500); // darle tiempo a que el div se muestre
    }
}

$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
    if (calendar) {
        calendar.updateSize();
    }
});

window.addEventListener('resize', function () {
    if (calendar) {
        calendar.updateSize();
    }
});



// Función para inicializar el calendario
// function inicializarCalendario() {
//     var calendarEl = document.getElementById('calendario');

//     calendar = new FullCalendar.Calendar(calendarEl, {
//         initialView: 'dayGridMonth',
//         locale: 'es',
//         height: 'auto',
//         headerToolbar: {
//             left: 'prev,next today',
//             center: 'title',
//             right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
//         },
//         buttonText: {
//             today: 'Hoy',
//             month: 'Mes',
//             week: 'Semana',
//             day: 'Día',
//             list: 'Lista'
//         },
//         events: {
//             url: '../ajax/agenda.php?op=listar_calendario',
//             method: 'GET',
//             failure: function() {
//                 bootbox.alert('Error al cargar los eventos');
//             }
//         },
//         eventClick: function(info) {
//             eventoSeleccionado = info.event.id;

//             // Mostrar información del evento en el modal
//             $("#modalEventoTitulo").text(info.event.title);
//             $("#modalEventoFecha").text(moment(info.event.start).format('DD/MM/YYYY'));
//             $("#modalEventoHora").text(moment(info.event.start).format('HH:mm'));
//             $("#modalEventoTipo").text(info.event.extendedProps.tipo_tarea);
//             $("#modalEventoDescripcion").text(info.event.extendedProps.descripcion || 'Sin descripción');

//             $("#modalEvento").modal('show');
//         },
//         dateClick: function(info) {
//             // Al hacer clic en una fecha, abrir el formulario con la fecha seleccionada
//             limpiar();
//             $("#fecha").val(info.dateStr);
//             mostrarform(true);
//         },
//         eventMouseEnter: function(info) {
//             // Mostrar tooltip con información del evento
//             $(info.el).tooltip({
//                 title: info.event.title + ' - ' + moment(info.event.start).format('HH:mm'),
//                 placement: 'top',
//                 trigger: 'hover',
//                 container: 'body'
//             });
//         }
//     });

//     calendar.render();
// }

function inicializarCalendario() {
    var calendarEl = document.getElementById('calendario');

    calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'es',
        height: 'auto',
        contentHeight: 'auto',
        expandRows: true,
        dayMaxEventRows: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            day: 'Día',
            list: 'Lista'
        },
        events: {
            url: '../ajax/agenda.php?op=listar_calendario',
            method: 'GET',
            failure: function () {
                // bootbox puede no existir; fallback a alert
                if (typeof bootbox !== 'undefined' && bootbox.alert) bootbox.alert('Error al cargar los eventos');
                else alert('Error al cargar los eventos');
            }
        },

        eventClick: function (info) {
            try {
                console.log('eventClick:', info);

                var ev = info.event || {};
                eventoSeleccionado = ev.id || (ev._def && ev._def.publicId) || null;

                // Título
                $('#modalEventoTitulo').text(ev.title || 'Sin título');

                // Fecha/hora: usa moment si está, si no usa Date nativo
                var start = ev.start || (ev.startStr ? new Date(ev.startStr) : null);
                if (typeof moment !== 'undefined' && start) {
                    $('#modalEventoFecha').text(moment(start).format('DD/MM/YYYY'));
                    $('#modalEventoHora').text(moment(start).format('HH:mm'));
                } else if (start && start instanceof Date && !isNaN(start)) {
                    var dd = ('0' + start.getDate()).slice(-2);
                    var mm = ('0' + (start.getMonth() + 1)).slice(-2);
                    var yyyy = start.getFullYear();
                    $('#modalEventoFecha').text(dd + '/' + mm + '/' + yyyy);
                    var hh = ('0' + start.getHours()).slice(-2);
                    var min = ('0' + start.getMinutes()).slice(-2);
                    $('#modalEventoHora').text(hh + ':' + min);
                } else {
                    $('#modalEventoFecha').text('Sin fecha');
                    $('#modalEventoHora').text('—');
                }

                // Tipo y descripción (extendedProps)
                var ext = ev.extendedProps || {};
                var tipo = ext.tipo_tarea || ext.tipo || '—';
                $('#modalEventoTipo').text(tipo);

                var rawDesc = ext.descripcion || '';
                $('#modalEventoDescripcion').html(nl2br(escapeHtml(rawDesc)) || 'Sin descripción');

                // Mostrar modal: soporte Bootstrap 4 (jQuery) y 5 (vanilla)
                if (typeof $('#modalEvento').modal === 'function') {
                    $('#modalEvento').modal('show');
                } else if (window.bootstrap && bootstrap.Modal) {
                    var modalEl = document.getElementById('modalEvento');
                    var bsModal = new bootstrap.Modal(modalEl);
                    bsModal.show();
                } else {
                    console.warn('No se detectó método modal(). Revisa que jQuery y Bootstrap estén cargados.');
                }
            } catch (err) {
                console.error('Error en eventClick:', err);
                $('#modalEventoTitulo').text(info && info.event && info.event.title ? info.event.title : 'Evento');
                $('#modalEventoDescripcion').text('Ocurrió un error al mostrar los detalles. Revisa la consola.');
                if (typeof $('#modalEvento').modal === 'function') $('#modalEvento').modal('show');
            }
        },

        dateClick: function (info) {
            limpiar();
            $('#fecha').val(info.dateStr);
            mostrarform(true);
        },

        eventMouseEnter: function (info) {
            // Destruye tooltip anterior si lo hubiera y crea uno nuevo (soporta Bootstrap tooltip si está cargado)
            try {
                var $el = $(info.el);
                if ($el.data('bs.tooltip')) {
                    $el.tooltip('dispose');
                }
                var hora = '—';
                var start = info.event.start || (info.event.startStr ? new Date(info.event.startStr) : null);
                if (start) {
                    if (typeof moment !== 'undefined') hora = moment(start).format('HH:mm');
                    else if (start instanceof Date && !isNaN(start)) {
                        hora = ('0' + start.getHours()).slice(-2) + ':' + ('0' + start.getMinutes()).slice(-2);
                    }
                }
                $el.tooltip({
                    title: (info.event.title || 'Evento') + ' - ' + hora,
                    placement: 'top',
                    trigger: 'hover',
                    container: 'body'
                });
            } catch (e) {
                console.warn('No se pudo inicializar tooltip:', e);
            }
        }
    });

    calendar.render();
}

/* Helpers */
function escapeHtml(unsafe) {
    if (!unsafe) return '';
    return String(unsafe)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
function nl2br(str) {
    return (str || '').replace(/\r?\n/g, '<br>');
}

document.addEventListener('DOMContentLoaded', function () {
    // 1) Mueve el modal al body para evitar herencias de layout
    var modal = document.getElementById('modalEvento');
    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    // 2) Asegura que si usas Bootstrap 4 la clase "modal-dialog-centered" funcione correctamente.
    // No hace nada si usas BS5/BS4 ya que la clase viene incluida en ambas.
});



// Función para volver a la lista
function volverLista() {
    $("#vistaCalendario").hide();
    $("#listadoregistros").show();
    $("#btnagregar").show();
    $("#estadisticas").show();
    //Botones de VER, FILTRAR y VOLVER
    $("#btnVerCalendario").show();
    $("#btnFiltrarEstado").show();
    $("#btnVolverLista").hide();
    tabla.ajax.reload();
}

// Función para cambiar vista del calendario
function cambiarVista(vista) {
    if (!calendar) {
        mostrarCalendario();
    } else {
        $("#listadoregistros").hide();
        $("#formularioregistros").hide();
        $("#vistaCalendario").show();
        $("#btnagregar").hide();
        $("#estadisticas").hide();
        // Ocultar los botones originales y mostrar "Volver a la Lista" en el header
        $("#btnVerCalendario").hide();
        $("#btnFiltrarEstado").hide();
        $("#btnVolverLista").show();
    }

    switch (vista) {
        case 'dia':
            calendar.changeView('timeGridDay');
            break;
        case 'semana':
            calendar.changeView('timeGridWeek');
            break;
        case 'mes':
            calendar.changeView('dayGridMonth');
            break;
    }

    // Actualizar botones activos
    $(".btn-group button").removeClass("active");
    event.target.classList.add("active");
}

// Función para ver detalle del evento
// function verDetalle(id) {
//     $.post("../ajax/agenda.php?op=mostrar", { id: id }, function (data, status) {
//         data = JSON.parse(data);
//         eventoSeleccionado = id;

//         $("#modalEventoTitulo").text(data.titulo);
//         $("#modalEventoFecha").text(moment(data.fecha).format('DD/MM/YYYY'));
//         $("#modalEventoHora").text(data.hora);
//         $("#modalEventoTipo").text(data.tipo_tarea);
//         $("#modalEventoDescripcion").text(data.descripcion || 'Sin descripción');

//         $("#modalEvento").modal('show');
//     });
// }

// Función para editar evento desde el modal
function editarEvento() {
    $("#modalEvento").modal('hide');
    mostrar(eventoSeleccionado);
}

// Función para anular evento desde el modal
function anularEvento() {
    $("#modalEvento").modal('hide');
    anular | (eventoSeleccionado);
}

function cancelarEvento() {
    $("#modalEvento").modal('hide');
    cancelar(eventoSeleccionado);
}

function terminarEvento() {
    $("#modalEvento").modal('hide');
    terminar(eventoSeleccionado);
}


// Función para filtrar por estado
function filtrarEstado(estado) {
    var estadoFiltro = '';

    if (estado === 'activos') {
        estadoFiltro = '1';
    } else if (estado === 'inactivos') {
        estadoFiltro = '0';
    }

    tabla = $('#tbllistado').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../ajax/agenda.php?op=listar_filtrado&estado=' + estadoFiltro,
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 10,
        "order": [[2, "desc"]]
    }).DataTable();
}

// Actualizar estadísticas cada 30 segundos
setInterval(function () {
    cargarEstadisticas();
}, 30000);

// Inicializar
init();