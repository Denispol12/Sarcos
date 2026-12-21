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
                                <h1 class="box-title">Planes de pago separados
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
                                        <th>Deuda total</th>
                                        <th>Deuda pagada</th>
                                        <th>Deuda restante</th>
                                        <th>Tienda</th>
                                        <th>Estado Separado</th>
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
                                        <th>Deuda total</th>
                                        <th>Deuda pagada</th>
                                        <th>Deuda restante</th>
                                        <th>Tienda</th>
                                        <th>Estado Separado</th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="panel-body" id="formularioregistros">
                                <form action="" name="formulario" id="formulario" method="POST">
                                    <div>
                                        <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                            <label for="">Cliente(*):</label>
                                            <input class="form-control" type="hidden" name="id_separado" id="id_separado">
                                            <select name="id_cliente" id="id_cliente" class="form-control selectpicker" data-live-search="true" required>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="deuda_total">Deuda Total (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="deuda_total"
                                                    id="deuda_total" min="0" step="0.01" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="deuda_pagada">Deuda pagada (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="deuda_pagada"
                                                    id="deuda_pagada" min="0" step="0.01" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="fecha_inicio">Fecha Inicio (*)</label>
                                            <input type="date" class="form-control" name="fecha_inicio"
                                                id="fecha_inicio" require>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="deuda_restante"> Deuda RESTANTE(*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="deuda_restante" id="deuda_restante" min="0" step="0.01" value="0.00" readonly>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group col-lg-12 col-md-12 col-xs-12">
                                        <label for="descripcion">Descripción: </label>
                                        <textarea class="form-control" name="descripcion" id="descripcion" rows="5" cols="40"></textarea>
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
    <script src="scripts/plan_separado.js"></script>

<?php
}

ob_end_flush();
?>