<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {

    require 'header.php';
    require '../config/Conexion.php'; // Asegúrate de incluir el archivo que contiene la función limpiarCadena

    if ($_SESSION['creditos'] == 1) {

?>
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content">

                <!-- Default box -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">Planes de pago
                                    <button class="btn btn-danger" onclick="cancelarform()" type="button" id="btnCancelar"><i class="fa fa-arrow-circle-left"></i> Atras</button>

                                </h1>
                            </div>
                            <!--box-header-->
                            <!--centro-->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>N° Crédito</th>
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
                                        <th>N° Crédito</th>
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


                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label>Buscar Cliente (DNI / Nombre):</label>
                                            <input class="form-control" type="hidden" name="id_credito" id="id_credito">
                                            <input class="form-control" type="hidden" name="id_cliente" id="id_cliente">
                                            <input type="text" class="form-control" name="busquedaCliente" id="busquedaCliente" placeholder="Ingrese DNI o nombre..." readonly>
                                            <!-- Sugerencias de búsqueda -->
                                            <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label for="telefono">Numero de celular</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">Cel: </span>
                                                <input type="telefono" class="form-control" name="telefono" id="telefono" readonly>
                                            </div>
                                        </div>



                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label>Buscar Cliente (DNI / Nombre):</label>
                                            <input class="form-control" type="hidden" name="id_credito" id="id_credito">
                                            <input class="form-control" type="hidden" name="id_cliente_garante" id="id_cliente_garante">
                                            <input type="text" class="form-control" name="busquedaGarante" id="busquedaGarante" placeholder="Ingrese DNI o nombre o PUBLICO GENERAL" readonly>
                                            <!-- Sugerencias de búsqueda -->
                                            <div id="suggestionsg" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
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
                                            <select name="periodo_pago" id="periodo_pago"
                                                class="form-control selectpicker" readonly>
                                                <option value="diario">Diario</option>
                                                <option value="semana">Semana</option>
                                                <option value="quincenal">Quincenal</option>
                                                <option value="mensual">Mensual</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="num_cuotas">Número de Cuotas (*)</label>
                                            <input type="number" class="form-control" name="num_cuotas"
                                                id="num_cuotas" min="1" readonly>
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
                                            <label for="interes">Interés (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">%</span>
                                                <input type="number" class="form-control" name="interes" id="interes" min="0" step="0.01" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="fecha_inicio">Fecha Inicio (*)</label>
                                            <input type="date" class="form-control" name="fecha_inicio"
                                                id="fecha_inicio" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="fecha_final">Fecha Final (*)</label>
                                            <input type="date" class="form-control" name="fecha_final"
                                                id="fecha_final" readonly>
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
                                            <label for="justificacion">Justificación</label>
                                            <div class="input-group" style="width:100%;">
                                                <textarea class="form-control"
                                                    name="justificacion"
                                                    id="justificacion"
                                                    rows="3"
                                                    readonly
                                                    style="resize: none; font-size: 14px; width:100%;"></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="monto_deuda_restante">JUSTIFICAR ATRASO:</label>
                                            <button class="btn btn-success" type="button" id="btnJustificarAtraso" onclick="justificarAtraso()">
                                                <i class="fa fa-forward"></i> Justificar Atraso
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="monto_deuda_restante">CANCELAR JUSTIFIC</label>
                                            <button class="btn btn-danger" type="button" id="btnJustificarCancelar" onclick="justificarAtrasoCancelar()">
                                                <i class="fa fa-forward"></i> Can. justificacion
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
    <script src="scripts/plan_pago.js"></script>

<?php
}

ob_end_flush();
?>