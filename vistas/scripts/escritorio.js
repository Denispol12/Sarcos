function recargarTotales() {
    $.ajax({
        url: '../ajax/escritorio.php?op=totales',
        type: 'POST',
        dataType: 'json',
        success: function (response) {
            // Actualiza cada elemento con el valor correspondiente
            $("#totalIngresos").text(parseFloat(response.totalIngresos).toFixed(2));
            $("#totalEgresos").text(parseFloat(response.totalEgresos).toFixed(2));
            $("#totalVentas").text(parseFloat(response.totalVentas).toFixed(2));
            $("#totalServicios").text(parseFloat(response.totalServicios).toFixed(2));
            $("#totalCreditos").text(parseFloat(response.totalCreditos).toFixed(2));
            $("#totalIniciales").text(parseFloat(response.totalIniciales).toFixed(2));
            $("#totalSeparados").text(parseFloat(response.totalSeparados).toFixed(2));

            var saldo = parseFloat(response.totalIngresos) - parseFloat(response.totalEgresos);
            $("#saldoTotal").text(saldo.toFixed(2));
        },
        error: function (xhr, status, error) {
            console.error('Error al recargar totales:', error);
        }
    });
}

function recargarCreditos() {
    $.ajax({
        url: '../ajax/escritorio.php?op=creditos',
        type: 'POST',
        dataType: 'json',
        success: function (response) {
            // Actualiza cada elemento con el valor correspondiente
            $("#creditosActivos").text(response.creditosActivos);
            $("#creditosAtrasados").text(response.creditosAtrasados);
            $("#creditosExcedidos").text(response.creditosExcedidos);
            $("#montoAtrasados").text(parseFloat(response.montoAtrasados).toFixed(2));
            $("#montoExcedidos").text(parseFloat(response.montoExcedidos).toFixed(2));
        },
        error: function (xhr, status, error) {
            console.error('Error al recargar créditos:', error);
        }
    });
}


$(document).ready(function () {
    recargarTotales();
    recargarCreditos();
});


// Función de inicialización para la vista de escritorio
function init() {
    recargarTotales();
    recargarCreditos();
    cargarAgenda();
    cargarGarantia();
}

function cargarVentasUsuarioMes() {
    $.ajax({
        url: '../ajax/escritorio.php?op=ventasUsuarioMes',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            // data es un array de objetos: [{nombre_usuario: "Juan", total_ventas: 500}, ...]
            var labels = [];
            var ventas = [];
            data.forEach(function (item) {
                labels.push(item.nombre_usuario);
                ventas.push(item.total_ventas);
            });

            // Define un arreglo de colores para las barras
            var colors = [
                'rgba(255, 99, 132, 0.6)',
                'rgba(54, 162, 235, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(75, 192, 192, 0.6)',
                'rgba(153, 102, 255, 0.6)',
                'rgba(255, 159, 64, 0.6)'
            ];

            var borderColors = [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ];

            // Genera arrays de colores para cada barra (si hay más barras que colores, se reciclan)
            var backgroundColors = [];
            var dynamicBorderColors = [];
            for (var i = 0; i < labels.length; i++) {
                backgroundColors.push(colors[i % colors.length]);
                dynamicBorderColors.push(borderColors[i % borderColors.length]);
            }

            // Si ya existe un gráfico, destrúyelo para recrearlo
            if (window.ventasChartInstance) {
                window.ventasChartInstance.destroy();
            }
            var ctx = document.getElementById('ventasChart').getContext('2d');
            window.ventasChartInstance = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ingresos',
                        data: ventas,
                        backgroundColor: backgroundColors,
                        borderColor: dynamicBorderColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false, // ✅ Permite adaptarse al contenedor
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { size: 12 } // Tamaño fijo para que no se achate
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                font: { size: 12 } // Tamaño fijo
                            }
                        },
                        y: {
                            ticks: {
                                font: { size: 12 }
                            }
                        }
                    }
                }

            });
        },

        error: function (xhr, status, error) {
            console.error("Error al cargar ventas por usuario:", error);
        }
    });
}

var chartTop = null;

$(document).ready(function(){

    // Mostrar / ocultar filtros dinámicamente
    $("#filterRange").change(function() {
        let tipo = $(this).val();

        $("#filterDia, #filterMes, #filterAnio, #filterRango, #filterRangoHasta").hide();

        if (tipo === "dia") $("#filterDia").show();
        if (tipo === "mes") $("#filterMes").show();
        if (tipo === "anio") $("#filterAnio").show();
        if (tipo === "rango") {
            $("#filterRango").show();
            $("#filterRangoHasta").show();
        }
    });


    // Botón Filtrar
    $("#btnFiltrar").click(function () {
        cargarGrafico();
    });

    // Cargar gráfico por defecto (mes actual)
    $("#filterRange").val("mes").trigger("change");
    $("#filtroMes").val(new Date().toISOString().slice(0,7));
    cargarGrafico();
});

function cargarGrafico() {
    let tipo = $("#filterRange").val();

    let data = { tipo: tipo };

    if (tipo === "dia")      data.dia = $("#filtroDia").val();
    if (tipo === "mes")      data.mes = $("#filtroMes").val();
    if (tipo === "anio")     data.anio = $("#filtroAnio").val();
    if (tipo === "rango") {
        data.desde = $("#filtroDesde").val();
        data.hasta = $("#filtroHasta").val();
    }

    $.post("../ajax/escritorio.php?op=topcategoriasdinamico", data, function(response){

        let datos = JSON.parse(response);
        let categorias = datos.map(i => i.categoria);
        let totales = datos.map(i => i.total_vendido);

        // Paleta automática de colores
        let colores = [
            "#FF5733", "#33A1FF", "#FF33A8", "#33FF57", "#FFC300",
            "#8E44AD", "#1ABC9C", "#D35400", "#2ECC71", "#3498DB",
            "#E74C3C", "#9B59B6", "#F1C40F", "#16A085", "#2980B9"
        ];

        // Generar color para cada barra
        let backgroundColors = categorias.map((_, i) => colores[i % colores.length]);

        // Destruir gráfico previo
        if(chartTop) chartTop.destroy();

        let ctx = document.getElementById("graficoTop").getContext("2d");

        chartTop = new Chart(ctx, {
            type: "bar",
            data: {
                labels: categorias,
                datasets: [{
                    label: "Total vendido",
                    data: totales,
                    backgroundColor: backgroundColors,
                    borderColor: "#222",
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    title: {
                        display: true,
                        text: "Categorías más Vendidas"
                    }
                }
            }
        });

    });
}



function cargarAgenda() {
    $.ajax({
        url: '../ajax/escritorio.php?op=agenda',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            var tablaActivos = $('#tablaAgendaActivos');

            tablaActivos.empty();

            if (data.length === 0) {
                tablaActivos.append('<tr><td colspan="3" class="text-center text-muted">Sin registros</td></tr>');
                return;
            }

            data.forEach(function (item) {
                var botones = `
                    <button class="btn btn-success btn-xs" onclick="terminar(${item.id})" title="Terminar"><i class="fa fa-check"></i></button>
                    <button class="btn btn-danger btn-xs" onclick="cancelar(${item.id})" title="Anular"><i class="fa fa-trash"></i></button>
                `;

                var fila = `
                    <tr>
                        <td>${item.titulo}</td>
                        <td>${item.fecha}</td>
                        <td>${botones}</td>
                    </tr>
                `;

                if (item.estado == 1) {
                    tablaActivos.append(fila);
                }
            });

            if (tablaActivos.children().length === 0) {
                tablaActivos.append('<tr><td colspan="3" class="text-center text-muted">Sin registros</td></tr>');
            }
        },
        error: function (xhr, status, error) {
            console.error("Error al cargar agenda:", error);
        }
    });
}

function cargarGarantia() {
    $.ajax({
        url: '../ajax/escritorio.php?op=garantia',
        type: 'GET',
        dataType: 'json',
        success: function (data) {
            var tablaGarantia = $('#tablaGarantia');

            tablaGarantia.empty();

            if (data.length === 0) {
                tablaGarantia.append('<tr><td colspan="3" class="text-center text-muted">Sin registros</td></tr>');
                return;
            }

            data.forEach(function (item) {
                var botones = `
                    <button class="btn btn-success btn-xs" onclick="terminar(${item.id_garantia})" title="Terminar"><i class="fa fa-check"></i></button>
                    <button class="btn btn-danger btn-xs" onclick="cancelar(${item.id_garantia})" title="Anular"><i class="fa fa-trash"></i></button>
                `;

                var fila = `
                    <tr>
                        <td>${item.descripcion}</td>
                        <td>${item.fecha_ingreso}</td>
                        <td>${formatEstado(item.estado)}</td>
                    </tr>
                `;

                if (item.estado == 'pendiente' || item.estado == 'en_proceso') {
                    tablaGarantia.append(fila);
                }
            });

            if (tablaGarantia.children().length === 0) {
                tablaGarantia.append('<tr><td colspan="3" class="text-center text-muted">Sin registros</td></tr>');
            }
        },
        error: function (xhr, status, error) {
            console.error("Error al cargar agenda:", error);
        }
    });
}

function formatEstado(estado) {
    // Reemplaza guiones bajos por espacios
    let texto = estado.replace(/_/g, " ");
    // Convierte la primera letra de cada palabra en mayúscula
    return texto.replace(/\b\w/g, c => c.toUpperCase());
}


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
                    cargarAgenda();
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
                    cargarAgenda();
                });
            }).fail(function () {
                Swal.fire("Error", "No se pudo terminar el evento.", "error");
            });
        }
    });
}


// Llama a la función cuando la página se cargue o en el evento deseado
$(document).ready(function () {
    cargarVentasUsuarioMes();
    cargarAgenda();
});


// Cuando el documento esté listo, se inicializa la vista
$(document).ready(function () {
    init();
});
