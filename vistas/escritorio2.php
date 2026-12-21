<?php
// Activamos almacenamiento en el buffer y validamos sesión
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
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

                    <!-- <div class="col-md-3">
                        <div id="waifu-container" style="display: flex; justify-content: center; align-items: flex-start;">
                            <div class="waifu">
                                <canvas id="live2d" width="auto" height="400px" class="live2d"></canvas>
                            </div>
                        </div>
                    </div> -->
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

                <!-- <canvas id="graficoTop" style="width: 100%; height: 400px;"></canvas> -->

                <div id="contenedorGrafico">
                    <canvas id="graficoTop"></canvas>
                </div>

            </section>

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

        /* centra verticalmente contenido dentro de las info-box */
        .info-box .info-box-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* centra verticalmente */
            /* height: 100%; */
            /* padding-top: 0.6rem; */
            padding-bottom: 0.6rem;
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
    <style>
        /* Fuente kawaii */
        body {
            font-family: 'Poppins', sans-serif;
            background: #fdf6f9;
            /* Fondo pastel */
            color: #444;
            /* Mejor contraste para texto */
        }

        /* ===================== INFO-BOX ===================== */
        .info-box {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(255, 182, 193, 0.3);
            margin-bottom: 15px;
            transition: transform 0.2s ease-in-out, box-shadow 0.3s ease-in-out;
            background: #fff;
            /* Fondo blanco para legibilidad */
            display: flex;
            align-items: center;
            padding: 15px;
        }

        .info-box:hover {
            transform: scale(1.04);
            box-shadow: 0 6px 14px rgba(255, 182, 193, 0.4);
        }

        /* Colores pastel para cada info-box */
        .bg-green {
            background: linear-gradient(135deg, #a0e7e5, #b4f8c8);
        }

        .bg-red {
            background: linear-gradient(135deg, #ffadad, #ffd6a5);
        }

        .bg-blue {
            background: linear-gradient(135deg, #a2d2ff, #cdb4db);
        }

        .bg-orange {
            background: linear-gradient(135deg, #ffe5b4, #ffd6a5);
        }

        .bg-purple {
            background: linear-gradient(135deg, #d0a6ff, #f8c4ff);
        }

        .bg-yellow {
            background: linear-gradient(135deg, #fff9c4, #ffe0b2);
        }

        /* Iconos kawaii */
        .info-box-icon {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            font-size: 28px;
            color: #fff;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Texto dentro de info-box */
        .info-box-text {
            font-weight: 600;
            font-size: 14px;
            color: #5d5d5d;
        }

        .info-box-number {
            font-weight: bold;
            font-size: 20px;
            color: #333;
        }

        /* ===================== TÍTULOS ===================== */
        .box-title {
            font-weight: 700;
            color: #ff6f91;
            font-size: 18px;
            margin-bottom: 10px;
        }

        /* ===================== TABLAS KAWAII ===================== */
        .agenda-table-container {
            border-radius: 10px;
            /* overflow: hidden; */
            box-shadow: 0 4px 10px rgba(255, 182, 193, 0.2);
            background: #fff;
            /* Fondo limpio */
            max-height: 200px;
            overflow-y: auto;
        }

        .table thead {
            background: linear-gradient(135deg, #ff99ac, #ffc6ff);
            color: #fff;
            font-weight: 700;
            text-align: center;
            font-size: 14px;
        }

        .table tbody tr:nth-child(even) {
            background: #fff5f8;
        }

        .table tbody tr:hover {
            background: #ffe3ec;
        }

        /* ===================== BOTONES ===================== */
        .btn-xs {
            border-radius: 6px;
            background: linear-gradient(135deg, #f78fb3, #f8a5c2);
            color: #fff;
            border: none;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
            padding: 3px 6px;
            font-size: 12px;
        }

        .btn-xs:hover {
            background: linear-gradient(135deg, #f06595, #f78fb3);
            transform: scale(1.1);
        }

        /* ===================== SCROLL ===================== */
        .agenda-table-container::-webkit-scrollbar {
            width: 6px;
        }

        .agenda-table-container::-webkit-scrollbar-thumb {
            background: #f78fb3;
            border-radius: 10px;
        }

        /* ===================== GRÁFICO ===================== */
        #ventasChart {
            background: #fff;
            border-radius: 15px;
            padding: 15px;
            box-shadow: 0 4px 12px rgba(255, 182, 193, 0.3);
        }

        /* .waifu {
            position: relative !important;
            width: 240px;
            margin-top: 20px;
        } */

        /* .waifu .live2d {
            width: 240px !important; */
        /* Ajusta tamaño */
        /* height: auto !important;
        } */

        /* Opcional: Estilo del cuadro de mensajes */
        /* #waifu-tips {
            font-size: 14px;
            background: rgba(0, 0, 0, 0.6);
            color: #fff;
            border-radius: 8px;
            padding: 10px;
        } */

        /* ---------- Fix responsivo para info-box ---------- */
        /* Coloca estas reglas al final de tu archivo CSS para que tengan prioridad. */

        .info-box {
            box-sizing: border-box;
            display: flex;
            align-items: center;
            gap: 12px;
            /* separación entre ícono y contenido */
            padding: 12px;
            /* menos padding en pantallas pequeñas por media queries */
            border-radius: 15px;
            min-width: 0;
            /* permite que los hijos flexibles se encojan */
        }

        /* Contenido principal: permitir que el bloque de texto reduzca su tamaño */
        .info-box .info-box-content {
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-width: 0;
            margin-left: 0px;
            /* importantísimo para truncado dentro de flex */
            flex: 1 1 auto;
            /* tomar espacio restante y poder encoger */
        }

        /* Ícono: mantener siempre proporción 1:1 y tamaño responsive */
        .info-box .info-box-icon {
            /* Tamaño responsive (mín 44px, máximo 60px) */
            width: clamp(44px, 8vw, 60px);
            height: clamp(44px, 8vw, 60px);
            aspect-ratio: 1 / 1;
            /* garantiza cuadrado en navegadores modernos */
            flex: 0 0 auto;
            /* no permitir que el icono crezca o se reduzca extra */
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.3);
            overflow: hidden;
            font-size: clamp(18px, 3.2vw, 28px);
            /* icono escalable */
            line-height: 1;
        }

        /* Si usas <i class="fa ..."> dentro, asegúrate que no se estire: */
        .info-box .info-box-icon i,
        .info-box .info-box-icon svg {
            display: inline-block;
            width: auto;
            height: 60%;
            /* icono ocupa ~60% del contenedor */
            max-height: 60%;
            line-height: 1;
        }

        /* Texto y número: evitar overflow y controlar tamaños */
        .info-box .info-box-text {
            font-weight: 600;
            font-size: clamp(12px, 1.2vw, 14px);
            color: #5d5d5d;
            margin: 0;
            /* white-space: normal; */
            /* permitir wrap */
            overflow-wrap: break-word;
            word-break: break-word;
            hyphens: auto;
        }

        .info-box .info-box-number {
            font-weight: 700;
            font-size: clamp(16px, 2.3vw, 20px);
            margin: 0;
            white-space: nowrap;
            /* número en una sola línea */
            overflow: hidden;
            text-overflow: ellipsis;
            /* ... si falta espacio */
            max-width: 100%;
        }

        /* Tablas y celdas pequeñas: permitir quiebre de palabras para móviles */
        .table-sm th,
        .table-sm td {
            font-size: 13px;
            padding: 6px;
            white-space: normal;
            overflow-wrap: break-word;
            /* word-break: break-word; */
        }

        /* Contenedores con scroll: mantener tamaño y evitar overflow visual */
        .agenda-table-container {
            max-height: 200px;
            overflow-y: auto;
            padding: 0.25rem;
            box-sizing: border-box;
        }

        /* Ajustes por tamaños de pantalla */
        /* Tablets / pantallas medianas */
        @media (max-width: 992px) {
            .info-box {
                gap: 10px;
                padding: 10px;
            }

            .info-box .info-box-icon {
                width: clamp(44px, 7.5vw, 52px);
                height: clamp(44px, 7.5vw, 52px);
                font-size: clamp(16px, 3vw, 24px);
            }

            .info-box .info-box-text {
                font-size: 13px;
            }

            .info-box .info-box-number {
                font-size: 18px;
            }
        }

        /* Móviles */
        @media (max-width: 480px) {
            .info-box {
                gap: 8px;
                padding: 8px;
            }

            /* Si prefieres el ícono encima del texto en móviles, descomenta las 2 líneas siguientes:*/
            .info-box {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .info-box .info-box-content {
                align-items: center;
            }


            .info-box .info-box-icon {
                width: clamp(40px, 12vw, 48px);
                height: clamp(40px, 12vw, 48px);
                font-size: clamp(14px, 5vw, 20px);
            }

            .info-box .info-box-text {
                font-size: 12px;
            }

            .info-box .info-box-number {
                font-size: 16px;
            }
        }

        /* Safety: si hay reglas previas muy específicas que todavía rompen, puedes usar override con !important
   (usa esto sólo si no puedes editar reglas anteriores): */
        .info-box .info-box-icon {
            width: clamp(44px, 8vw, 60px) !important;
            height: clamp(44px, 8vw, 60px) !important;
        }

        /* Opcional: mejorar apariencia del header de tabla sticky en móviles */
        .table thead {
            background: linear-gradient(135deg, #ff99ac, #ffc6ff);
            color: #fff;
            font-weight: 700;
            text-align: center;
            font-size: 13px;
        }
    </style>

    <!-- <script>
        document.addEventListener("DOMContentLoaded", function() {
            const waifuContainer = document.getElementById("waifu-toggle");
            waifuContainer.style.position = "fixed"; // Para que no se mueva con el scroll
            waifuContainer.style.right = "20px"; // Posición inicial
            waifuContainer.style.bottom = "20px";

            let isDragging = false;
            let offsetX, offsetY;

            waifuContainer.addEventListener("mousedown", function(e) {
                isDragging = true;
                offsetX = e.clientX - waifuContainer.getBoundingClientRect().left;
                offsetY = e.clientY - waifuContainer.getBoundingClientRect().top;
                waifuContainer.style.cursor = "grabbing";
            });

            document.addEventListener("mousemove", function(e) {
                if (isDragging) {
                    waifuContainer.style.left = (e.clientX - offsetX) + "px";
                    waifuContainer.style.top = (e.clientY - offsetY) + "px";
                    waifuContainer.style.right = "auto"; // Para que no choque con right
                    waifuContainer.style.bottom = "auto"; // Para que no choque con bottom
                }
            });

            document.addEventListener("mouseup", function() {
                isDragging = false;
                waifuContainer.style.cursor = "grab";
            });
        });
    </script> -->





    <script src="scripts/escritorio.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php
}
ob_end_flush();
?>
<!-- 
--Muñeco interactivo
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/stevenjoezhang/live2d-widget@latest/autoload.css">
<script src="https://cdn.jsdelivr.net/gh/stevenjoezhang/live2d-widget@latest/autoload.js"></script> -->