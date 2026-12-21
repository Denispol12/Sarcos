<?php
// Activamos almacenamiento en el buffer y validamos sesión
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} elseif ($_SESSION['id_usuario'] == 1) {
    header("Location: escritorio2.php");
} else {

    require 'header.php';

    if ($_SESSION['almacen'] == 1) {
?>
        <div class="content-wrapper">
            <section class="content-header">
                <!-- Resumen superior del cuadre de caja -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-success">
                            <div class="box-header with-border">
                                <h3 class="box-title">RESUMEN GENERAL DEL MES</h3>
                            </div>
                            <div class="box-body">
                                <!-- Resumen de Ingresos, Egresos y Saldo -->
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="ingreso.php">
                                            <div class="info-box bg-green">
                                                <span class="info-box-icon"><i class="fa fa-arrow-down"></i></span>
                                                <div class="info-box-content">
                                                    <span class="info-box-text">Total Ingresos</span>
                                                    <span class="info-box-number" id="totalIngresos">0</span>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-box bg-red">
                                            <span class="info-box-icon"><i class="fa fa-arrow-up"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Total Egresos</span>
                                                <span class="info-box-number" id="totalEgresos">0</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-box bg-blue">
                                            <span class="info-box-icon"><i class="fa fa-calculator"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Saldo</span>
                                                <span class="info-box-number" id="saldoTotal">0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section>
            <section class="content container-fluid">
                <!-- Sección para el gráfico y los cuadros de totales del último mes -->
                <div class="row">
                    <!-- Área del gráfico: ocupa 9 columnas (3/4 de la pantalla) -->
                    <!-- <div class="col-md-9">
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title">Ingresos por Personal (Último Mes)</h3>
                            </div>
                            <div class="box-body">
                                <canvas id="ventasChart" style="width: 100%; height: 400px;"></canvas>
                            </div>
                        </div>
                    </div> -->

                    <div class="col-md-4">
                        <!-- Tabla Activos -->
                        <div class="box box-success">
                            <div class="box-header with-border">
                                <h3 class="box-title">Agenda Activos</h3>
                            </div>
                            <div class="box-body agenda-table-container">
                                <table class="table table-striped table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Título</th>
                                            <th>Fecha</th>
                                            <th>Opciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaAgendaActivos">
                                        <!-- Items dinámicos -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Tabla Olvidados -->
                        <div class="box box-warning" style="margin-top: 10px;">
                            <div class="box-header with-border">
                                <h3 class="box-title">Articulos garantia</h3>
                            </div>
                            <div class="box-body agenda-table-container">
                                <table class="table table-striped table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Descripcion</th>
                                            <th>Fecha</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tablaGarantia">
                                        <!-- Items dinámicos -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                    <!-- Columna derecha: Activos / Olvidados -->
                    <!-- <div class="col-md-4">
                        <div class="box box-warning">
                            <div class="box-header with-border">
                                <h3 class="box-title">Activos & Olvidados</h3>
                            </div>
                            <div class="box-body activos-container">
                                <ul id="listaActivos" class="list-group">
                                </ul>
                            </div>
                        </div>
                    </div>-->

                    <!-- Sección de créditos en el centro -->
                    <div class="col-md-4">
                        <div class="info-box bg-green">
                            <span class="info-box-icon"><i class="fa fa-check-circle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Créditos Regulares</span>
                                <span class="info-box-number" id="creditosActivos">0</span>
                            </div>
                        </div>
                        <div class="info-box bg-orange">
                            <span class="info-box-icon"><i class="fa fa-clock"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Créditos Atrasados</span>
                                <span class="info-box-number" id="creditosAtrasados">0</span>
                            </div>
                        </div>
                        <div class="info-box bg-red">
                            <span class="info-box-icon"><i class="fa fa-exclamation-triangle"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Créditos Excedidos</span>
                                <span class="info-box-number" id="creditosExcedidos">0</span>
                            </div>
                        </div>
                        <div class="info-box bg-yellow">
                            <span class="info-box-icon"><i class="fa fa-money-bill-wave"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Monto Créditos Atrasados</span>
                                <span class="info-box-number" id="montoAtrasados">0.00</span>
                            </div>
                        </div>
                        <div class="info-box bg-purple">
                            <span class="info-box-icon"><i class="fa fa-money-bill-wave"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Monto Créditos Excedidos</span>
                                <span class="info-box-number" id="montoExcedidos">0.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Área de los cuadros totales: ocupa 3 columnas (1/4 de la pantalla) -->
                    <div class="col-md-4">
                        <div class="info-box bg-green">
                            <span class="info-box-icon"><i class="fa fa-shopping-cart"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Ingresos Ventas</span>
                                <span class="info-box-number" id="totalVentas">0</span>
                            </div>
                        </div>
                        <div class="info-box bg-blue">
                            <span class="info-box-icon"><i class="fa fa-concierge-bell"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Ingreso Servicios</span>
                                <span class="info-box-number" id="totalServicios">0</span>
                            </div>
                        </div>
                        <div class="info-box bg-orange">
                            <span class="info-box-icon"><i class="fa fa-credit-card"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Ingreso Créditos</span>
                                <span class="info-box-number" id="totalCreditos">0</span>
                            </div>
                        </div>
                        <div class="info-box bg-purple">
                            <span class="info-box-icon"><i class="fa fa-money"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Ingreso Iniciales</span>
                                <span class="info-box-number" id="totalIniciales">0</span>
                            </div>
                        </div>
                        <div class="info-box bg-green">
                            <span class="info-box-icon"><i class="fa fa-money"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Ingreso Separados</span>
                                <span class="info-box-number" id="totalSeparados">0</span>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="content container-fluid" style="justify-content: center;">
                <!-- Sección para el gráfico y los cuadros de totales del último mes -->
                <div class="row">
                    <!-- Área del gráfico: ocupa 9 columnas (3/4 de la pantalla) -->
                    <div class="col-md-12">
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title">Ingresos por Personal (Último Mes)</h3>
                            </div>
                            <div class="box-body">
                                <canvas id="ventasChart" style="width: 100%; height: 400px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <section class="content container-fluid" style="justify-content: center;">
                <h3 class="box-title">TOP CATEGORIAS MAS VENDIDAS</h3>
                <div class="row" style="padding-bottom: 50px;">

                    <div class="col-md-3">
                        <label for="filterRange">Filtrar por:</label>
                        <select id="filterRange" class="form-control">
                            <option value="dia">Día</option>
                            <option value="mes">Mes</option>
                            <option value="anio">Año</option>
                            <option value="rango">Rango</option>
                        </select>
                    </div>

                    <div class="col-md-3" id="filterDia" style="display: none;">
                        <label>Día:</label>
                        <input type="date" id="filtroDia" class="form-control">
                    </div>

                    <div class="col-md-3" id="filterMes" style="display: none;">
                        <label>Mes:</label>
                        <input type="month" id="filtroMes" class="form-control">
                    </div>

                    <div class="col-md-3" id="filterAnio" style="display: none;">
                        <label>Año:</label>
                        <input type="number" id="filtroAnio" class="form-control" value="<?= date('Y') ?>">
                    </div>

                    <div class="col-md-3" id="filterRango" style="display: none;">
                        <label>Desde:</label>
                        <input type="date" id="filtroDesde" class="form-control">
                    </div>

                    <div class="col-md-3" id="filterRangoHasta" style="display: none;">
                        <label>Hasta:</label>
                        <input type="date" id="filtroHasta" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <br>
                        <button id="btnFiltrar" class="btn btn-primary" type="button">
                            Filtrar
                        </button>
                    </div>
                </div>

                <div id="contenedorGrafico">
                    <canvas id="graficoTop"></canvas>
                </div>

            </section>

        </div>

    <?php
    } else {
        require 'noacceso.php';
    }
    require 'footer.php';
    ?>
    <!-- Incluye el archivo JS de cuadre de caja -->
    <style>
        #contenedorGrafico {
            width: 100%;
            height: 400px;   /* o el tamaño que quieras */
            position: relative;
        }
        
        .info-box {
            border-radius: 15px;
        }

        /* centra verticalmente contenido dentro de las info-box */
        .info-box .info-box-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* centra verticalmente */
            /* height: 100%; */
            /* padding-top: 0.6rem; */
            padding-bottom: 0.6rem;
            border-radius: 10px;
        }

        /* Asegura que el número se muestre sin saltos raros */
        .info-box .info-box-number {
            margin: 0;
            /* line-height: 1.1; */
        }

        /* Centrar el icono verticalmente también */
        .info-box .info-box-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
        }

        /* Asegura que el contenedor del chart tenga altura para evitar redimensionados sorpresivos */
        #ventasChart {
            width: 100% !important;
            height: 380px !important;
            /* ajusta a tu preferencia */
        }

        .content {
            padding: 20px !important;
            min-height: 0px !important;
        }

        .agenda-container .list-group-item {
            border-radius: 8px;
            margin-bottom: 8px;
            padding: 12px;
            background: #f9f9f9;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .agenda-container .badge {
            margin-right: 8px;
            font-size: 12px;
            padding: 5px 8px;
        }

        .agenda-container button {
            margin-left: 5px;
        }

        .agenda-table-container {
            max-height: 200px;
            /* Altura fija */
            overflow-y: auto;
            /* Scroll interno */
            padding: 0;
        }

        .table-sm th,
        .table-sm td {
            font-size: 13px;
            padding: 6px;
        }

        .table thead {
            position: sticky;
            top: 0;
            background: #ff3636ff;
            z-index: 2;
        }

        .btn-xs {
            padding: 3px 6px;
            font-size: 11px;
        }
    </style>
    <script src="scripts/escritorio.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
}
ob_end_flush();
?>