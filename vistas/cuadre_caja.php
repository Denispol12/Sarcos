<?php
// Activamos almacenamiento en el buffer y validamos sesión
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {

    require 'header.php';

    if ($_SESSION['ventas'] == 1) {
?>
        <div class="content-wrapper">
            <section class="content">
                <!-- Resumen superior del cuadre de caja -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-success">
                            <div class="box-header with-border" style="display: ruby;">
                                <h3 class="box-title">Cuadre de Caja de hoy por tienda:</h3>

                                <div class="form-group col-lg-4 col-md-4 col-xs-12" style="margin: auto;">
                                    <select name="id_tienda1" id="id_tienda1" class="form-control selectpicker" data-Live-search="true" required></select>

                                </div>
                                <!-- <button id="btnTodasTiendas" class="btn btn-primary" type="button" title="Ver cuadre global">
                                    Todas
                                </button> -->
                            </div>
                            <div class="box-body">
                                <!-- Resumen de Ingresos, Egresos y Saldo -->
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="info-box bg-green">
                                            <span class="info-box-icon"><i class="fa fa-arrow-down"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Total Ingresos</span>
                                                <span class="info-box-number" id="totalIngresos">0</span>
                                            </div>
                                        </div>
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
                                <!-- Filtros -->
                                <div class="row">

                                    <div class="col-md-3">
                                        <label for="filterRange">Filtrar por:</label>
                                        <select id="filterRange" class="form-control">
                                            <!-- <option value="">Todos</option> -->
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
                                        <input type="number" id="filtroAnio" class="form-control" value="<?php echo date('Y'); ?>">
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
                                        <!-- <button class="btn btn-primary" id="btnFiltrar">Filtrar</button> -->
                                        <button id="btnTodasTiendas" class="btn btn-primary" type="button" title="Ver cuadre global">
                                            Filtrar
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Ingresos -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">Ingresos:</h1>
                            </div>
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistadoi" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>N°</th>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                        <th>Tipo de Ingreso</th>
                                        <th>Método de Pago</th>
                                        <th>Monto Ingreso</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>N°</th>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                        <th>Tipo de Ingreso</th>
                                        <th>Método de Pago</th>
                                        <th>Monto Ingreso</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabla de Egresos -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">Egresos:</h1>
                            </div>
                            <div class="panel-body table-responsive">
                                <table id="tbllistadoe" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>N°</th>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                        <th>Egreso</th>
                                        <th>Monto Egreso</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>N°</th>
                                        <th>Fecha</th>
                                        <th>Usuario</th>
                                        <th>Egreso</th>
                                        <th>Monto Egreso</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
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
    <script src="scripts/cuadre_caja.js"></script>
<?php
}
ob_end_flush();
?>