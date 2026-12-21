<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {

    require 'header.php';
    require '../config/Conexion.php'; // Asegúrate de incluir el archivo que contiene la función limpiarCadena

    if ($_SESSION['id_cargo'] == 1 or $_SESSION['id_cargo'] == 2) {

?>
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content">

                <!-- Default box -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">Administración para pagos por atrasos de créditos:
                                    <button class="btn btn-danger" onclick="cancelarform()" type="button" id="btnCancelar"><i class="fa fa-arrow-circle-left"></i> Atras</button>

                                </h1>
                            </div>
                            <!--box-header-->
                            <!--centro-->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>N°</th>
                                        <th>Personal</th>
                                        <th>Cliente</th>
                                        <th>N° Doc.</th>
                                        <th>Fecha</th>
                                        <th>Periodo de Pago</th>
                                        <th>Inicial</th>
                                        <th>Deuda</th>
                                        <th>Tienda</th>
                                        <th>Estado Crédito</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>N°</th>
                                        <th>Personal</th>
                                        <th>Cliente</th>
                                        <th>N° Doc.</th>
                                        <th>Fecha</th>
                                        <th>Periodo de Pago</th>
                                        <th>Inicial</th>
                                        <th>Deuda</th>
                                        <th>Tienda</th>
                                        <th>Estado Crédito</th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="panel-body" id="formularioregistros">
                                <form action="" name="formulario" id="formulario" method="POST">
                                    <div>
                                        <!-- cliente -->
                                        <div class="form-group col-lg-6 col-md-4 col-xs-12">
                                            <label for="">Cliente(*):</label>
                                            <input class="form-control" type="hidden" name="id_credito" id="id_credito">
                                            <select name="id_cliente" id="id_cliente" class="form-control selectpicker" data-live-search="true" require>
                                            </select>
                                        </div>

                                        <!-- garante -->
                                        <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                            <label for="id_metodo_pago">Metodo de Pago inicial(*): </label>
                                            <select name="id_metodo_pago" id="id_metodo_pago" class="form-control selectpicker" required>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="inicial">Inicial (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="inicial"
                                                    id="inicial" min="0" step="0.01" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="periodo_pago">Periodo de Pago (*)</label>
                                            <input type="text" class="form-control" name="periodo_pago"
                                                id="periodo_pago">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="monto_deuda">Monto Deuda (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="monto_deuda"
                                                    id="monto_deuda" min="0" step="0.01" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="monto_cuota">Monto Cuota (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="monto_cuota"
                                                    id="monto_cuota" min="0" step="0.01" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="num_cuotas_restante">Número de Cuotas RESTANTES(*)</label>
                                            <input type="number" class="form-control" name="num_cuotas_restante" id="num_cuotas_restante" min="0" value="0" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="monto_deuda_restante">Monto Deuda RESTANTE(*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="monto_deuda_restante" id="monto_deuda_restante" min="0" step="0.01" value="0.00" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="num_cuotas">Monto atraso (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="monto_atraso"
                                                    id="monto_atraso" min="1" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="num_cuotas_restante">Número de Cuotas ATRASADAS(*)</label>
                                            <input type="number" class="form-control" name="num_cuotas_atrasadas" id="num_cuotas_atrasadas" min="0" value="0" readonly>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="num_cuotas_restante">Penalidad (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="hidden" name="fecha" id="fecha">
                                                <input type="number" class="form-control" name="penalidad" id="penalidad" min="0" value="0" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="num_cuotas_restante">Descuento</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="descuento" id="descuento" min="0" value="0">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="num_cuotas_restante">TOTAL</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="monto_total" id="monto_total" min="0" value="0" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="monto_deuda_restante"> PAGAR PENALIDADES:</label>
                                            <button class="btn btn-danger" type="submit" id="btnPenalidades">
                                                <i class="fa fa-save"></i> Pagar Penalidades
                                            </button>
                                        </div>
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

                                    <div class="form-group col-lg-12 col-md-12 col-xs-12">
                                        <div class="table-responsive">
                                            <table id="detalles" class="table table-striped table-bordered table-condensed table-hover">

                                                <tbody id="detalles">

                                                </tbody>
                                            </table>
                                        </div>


                                </form>
                            </div>
                            <!--fin centro-->
                        </div>
                    </div>
                </div>
                <!-- /.box -->

            </section>
            <!-- /.content -->
        </div>
        <!-- fin Modal-->
    <?php
    } else {
        require 'noacceso.php';
    }

    require 'footer.php';
    ?>
    <script src="scripts/pago_penalidades.js"></script>

<?php
}

ob_end_flush();
?>