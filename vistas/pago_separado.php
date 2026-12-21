<?php
// Activar buffer y sesión
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {
    require 'header.php';
    // Verifica permisos de caja, etc.
    require '../config/Conexion.php'; // Asegúrate de incluir el archivo que contiene la función limpiarCadena

    if ($_SESSION['id_cargo'] == 1 or $_SESSION['id_cargo'] == 2 or $_SESSION['id_cargo'] == 3 ) {

?>
        <div class="content-wrapper">
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <!-- Encabezado -->
                            <div class="box-header with-border">
                                <h1 class="box-title">Pagos de Separados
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
                                        <th>ID Separado</th>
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
                                        <th>ID Separado</th>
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
                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label>Buscar Cliente (DNI / Nombre):</label>
                                        <input type="text" class="form-control" name="busquedaCliente" id="busquedaCliente" placeholder="Ingrese DNI o nombre...">
                                        <!-- Sugerencias de búsqueda -->
                                        <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                    </div>

                                    <!-- LISTADO DE CRÉDITOS DEL CLIENTE SELECCIONADO -->
                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="id_separado">Seleccionar Separado:</label>
                                        <select name="id_separado" id="id_separado" class="form-control" required>
                                            <option value="">Seleccione un crédito</option>
                                        </select>
                                    </div>

                                    <!-- MOSTRAR INFORMACIÓN DE LA PRÓXIMA CUOTA -->
                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label>Deuda restante:</label>
                                        <input type="text" class="form-control" id="detalle_cuota" name="detalle_cuota" readonly>
                                    </div>

                                    <!-- FECHA DE PAGO -->
                                    <!-- <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="fecha">Fecha de Pago:</label>
                                        <input type="date" class="form-control" name="fecha" id="fecha" readonly>
                                    </div> -->

                                    <!-- Fecha -->
                                    <div class="form-group col-lg-3 col-md-3 col-xs-12">
                                        <label for="fecha_pago_fecha">Fecha:</label>
                                        <input type="date" class="form-control" id="fecha_pago_fecha" name="fecha_pago_fecha">
                                    </div>

                                    <!-- Hora -->
                                    <div class="form-group col-lg-3 col-md-3 col-xs-12">
                                        <label for="fecha_pago_hora">Hora:</label>
                                        <input type="time" class="form-control" id="fecha_pago_hora" name="fecha_pago_hora">
                                    </div>

                                    <!-- Input oculto donde se guardará el resultado final -->
                                    <input type="hidden" name="fecha" id="fecha">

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

                                    <!-- USUARIO Y MÉTODO DE PAGO (ejemplo básico) -->

                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <label for="id_metodo_pago">Método de Pago:</label>
                                        <select name="id_metodo_pago" id="id_metodo_pago" class="form-control selectpicker" required>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-4 col-md-4 col-xs-12" style="margin: auto;">
                                        <label for="id_tienda1">Tienda:</label>
                                        <select name="id_tienda1" id="id_tienda1" class="form-control selectpicker" data-Live-search="true" required></select>
                                    </div>

                                    
                                    <div class="form-group col-lg-12 col-md-12 col-xs-12">
                                        <br>
                                        <p>
                                            <strong>LISTA DE ARTICULOS:</strong>
                                        </p>
                                        <div class="table-responsive">
                                            <table id="detalles_separado" class="table table-striped table-bordered table-condensed table-hover">

                                                <tbody id="detalles_separado">

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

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
    <script src="scripts/pago_separado.js"></script>
<?php
}
ob_end_flush();
?>