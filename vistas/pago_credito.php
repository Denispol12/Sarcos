<?php
// Activar buffer y sesión
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {
    require 'header.php';
    require '../config/Conexion.php'; // Asegúrate de incluir el archivo que contiene la función limpiarCadena

    if ($_SESSION['id_cargo'] == 1 or $_SESSION['id_cargo'] == 2 or $_SESSION['id_cargo'] == 3) {

        define('CURRENCY_SYMBOL', 'S/.');
?>
        <div class="content-wrapper">
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <!-- Encabezado -->
                            <div class="box-header with-border">
                                <h1 class="box-title">Pagos de Crédito
                                    <button class="btn btn-success" id="btnAgregar" onclick="mostrarform(true)">
                                        <i class="fa fa-plus-circle"></i> Agregar
                                    </button>
                                </h1>
                            </div>
                            <!-- Listado principal -->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistado"
                                    class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>Id credito</th>
                                        <th>N° Comp.</th>
                                        <th>Personal</th>
                                        <th>Titular</th>
                                        <th>N° Doc.</th>
                                        <th>Fecha de pago</th>
                                        <th>Monto</th>
                                        <th>Metodo de P.</th>
                                        <th>Tienda</th>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>Id credito</th>
                                        <th>N° Comprobante</th>
                                        <th>Personal</th>
                                        <th>Titular</th>
                                        <th>N° Doc.</th>
                                        <th>Fecha de pago</th>
                                        <th>Monto</th>
                                        <th>Metodo de P.</th>
                                        <th>Tienda</th>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- Formulario para nuevo pago -->
                            <div class="panel-body" id="formularioregistros">
                                <form name="formulario" id="formulario" method="POST">
                                    <!-- BUSCADOR DE CLIENTE -->
                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <label>Buscar Cliente (DNI / Nombre):</label>
                                        <input type="text" class="form-control" name="busquedaCliente" id="busquedaCliente" placeholder="Ingrese DNI o nombre...">
                                        <!-- Sugerencias de búsqueda -->
                                        <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                    </div>

                                    <!-- LISTADO DE CRÉDITOS DEL CLIENTE SELECCIONADO -->
                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <label for="id_credito">Seleccionar Crédito:</label>
                                        <select name="id_credito" id="id_credito" class="form-control" required>
                                            <option value="">Seleccione un crédito</option>
                                        </select>
                                    </div>

                                    <!-- DEUDA DEL CLIENTE SELECCIONADO -->
                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <label for="monto_deuda_restante">Monto Deuda restante</label>
                                        <input type="text" class="form-control" id="monto_deuda_restante" name="monto_deuda_restante" readonly>
                                    </div>
                                    <div>
                                        <!-- MOSTRAR INFORMACIÓN DE LA PRÓXIMA CUOTA -->
                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label>Próxima cuota (Pendiente / Parcial):</label>
                                            <input type="hidden" id="id_plan_pago" name="id_plan_pago">
                                            <input type="text" class="form-control" id="detalle_cuota" name="detalle_cuota" readonly>
                                        </div>

                                        <!-- MOSTRAR INFORMACIÓN DE LA PRÓXIMA CUOTA -->
                                        <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                            <label>Fecha programada</label>
                                            <input type="text" class="form-control" id="fecha_programada" name="fecha_programada" readonly>
                                        </div>

                                        <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                            <label>ESTADO DEL CREDITO</label>
                                            <input type="text" class="form-control" id="estado" name="estado" readonly>
                                        </div>

                                        <!-- DEUDA DEL CLIENTE SELECCIONADO -->
                                        <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                            <label for="cuota_base">Cuota base</label>
                                            <input type="text" class="form-control" id="cuota_base" name="cuota_base" readonly>
                                        </div>

                                        <!-- DEUDA DEL CLIENTE SELECCIONADO -->
                                        <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                            <label for="interes">interes</label>
                                            <input type="text" class="form-control" id="interes" name="interes" readonly>
                                        </div>
                                    </div>

                                    <!-- MONTO A PAGAR (AUTOCOMPLETADO PERO EDITABLE) -->
                                    <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                        <label for="monto_pago">Monto a Pagar:</label>
                                        <input type="number" step="0.01" class="form-control" name="monto_pago" id="monto_pago" required>
                                    </div>

                                    <!-- RECIBO (AUTOCOMPLETADO PERO EDITABLE) -->
                                    <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                        <label for="monto_pago">RECIBO N°:</label>
                                        <input type="text" class="form-control" name="num_comprobante" id="num_comprobante" required>
                                    </div>

                                    <!-- Fecha -->
                                    <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                        <label for="fecha_pago_fecha">Fecha:</label>
                                        <input type="date" class="form-control" id="fecha_pago_fecha" name="fecha_pago_fecha">
                                    </div>

                                    <!-- Hora -->
                                    <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                        <label for="fecha_pago_hora">Hora:</label>
                                        <input type="time" class="form-control" id="fecha_pago_hora" name="fecha_pago_hora">
                                    </div>

                                    <!-- Input oculto donde se guardará el resultado final -->
                                    <input type="hidden" name="fecha_pago" id="fecha_pago">


                                    <!-- USUARIO Y MÉTODO DE PAGO (ejemplo básico) -->

                                    <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                        <label for="id_metodo_pago">Método de Pago:</label>
                                        <select name="id_metodo_pago" id="id_metodo_pago" class="form-control selectpicker" required>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-2 col-md-2 col-xs-12" style="margin: auto;">
                                        <label for="id_tienda1">Tienda:</label>
                                        <select name="id_tienda1" id="id_tienda1" class="form-control selectpicker" data-Live-search="true" required></select>
                                    </div>

                                    <div class="form-group col-lg-12 col-md-12 col-xs-12">
                                        <br>
                                        <p>
                                            <strong>LISTA DE ARTICULOS:</strong>
                                        </p>
                                        <div class="table-responsive">
                                            <table id="detalles_credito" class="table table-striped table-bordered table-condensed table-hover">

                                                <tbody id="detalles_credito">

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Campo oculto para guardar la última cuota pagada -->
                                    <input type="hidden" id="cuota_pagada" name="cuota_pagada" value="0">

                                    <!-- Botones -->
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <button class="btn btn-primary" type="submit" id="btnGuardar">
                                            <i class="fa fa-save"></i> Guardar
                                        </button>

                                        <button class="btn btn-danger" onclick="cancelarform()" type="button">
                                            <i class="fa fa-arrow-circle-left"></i> Cancelar
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <!-- fin formulario -->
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
    <!-- Script específico de esta vista -->
    <script src="scripts/pago_credito.js"></script>
<?php
}
ob_end_flush();
?>