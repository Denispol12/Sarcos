<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {

    require 'header.php';
    require '../config/Conexion.php'; // Asegúrate de incluir el archivo que contiene la función limpiarCadena
    if ($_SESSION['ventas'] == 1) {
        $numero_comprobante = isset($_GET["numero_comprobante"]) ? limpiarCadena($_GET["numero_comprobante"]) : "";
?>
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content">

                <!-- Default box -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">Servicios <button class="btn btn-success" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
                                <div class="box-tools pull-right">

                                </div>
                            </div>
                            <!--box-header-->
                            <!--centro-->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>Personal</th>
                                        <th>Cliente</th>
                                        <th>Servicio</th>
                                        <th>Comprobante</th>
                                        <th>N° de Comprobante</th>
                                        <th>Fecha</th>
                                        <th>M. de pago</th>
                                        <th>Monto</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>Personal</th>
                                        <th>Cliente</th>
                                        <th>Servicio</th>
                                        <th>Comprobante</th>
                                        <th>N° de Comprobante</th>
                                        <th>Fecha</th>
                                        <th>M. de pago</th>
                                        <th>Monto</th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="panel-body" id="formularioregistros">
                                <form action="" name="formulario" id="formulario" method="POST">

                                    <!-- <div class="form-group col-lg-8 col-md-8 col-xs-12">
                                        <label for="">Cliente(*):</label>
                                        <input class="form-control" type="hidden" name="id_servicio" id="id_servicio">
                                        <select name="id_cliente" id="id_cliente" class="form-control selectpicker" data-live-search="true" required>

                                        </select>
                                    </div> -->

                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label>Buscar Cliente (DNI / Nombre):</label>
                                        <input class="form-control" type="hidden" name="id_venta" id="id_venta">
                                        <input class="form-control" type="hidden" name="id_cliente" id="id_cliente">
                                        <input type="text" class="form-control" name="busquedaCliente" id="busquedaCliente" placeholder="Ingrese DNI o nombre..." style="text-transform: uppercase;">
                                        <!-- Sugerencias de búsqueda -->
                                        <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                    </div>

                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <label for="">Fecha(*): </label>
                                        <input class="form-control" type="date" name="fecha" id="fecha" required>
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="">Servicio</label>
                                        <!-- <input class="form-control" type="hidden" name="nombre" id="nombre"> -->
                                        <input class="form-control" type="text" name="nombre" id="nombre" maxlength="100" placeholder="Servicio realizado" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="id_comprobante">Tipo Comprobante(*): </label>
                                        <select name="id_comprobante" id="id_comprobante" class="form-control selectpicker" required>
                                        </select>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="id_metodo_pago">Metodo de Pago(*): </label>
                                        <select name="id_metodo_pago" id="id_metodo_pago" class="form-control selectpicker" required>
                                        </select>
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="precio">Precio</label>
                                        <input class="form-control" type="number" name="precio" id="precio" maxlength="20" placeholder="Monto por el servicio" required>
                                    </div>


                                    <div class="form-group col-lg-2 col-md-2 col-xs-12">
                                        <label for="">Número de Comprobante: </label>
                                        <input type="text" readonly class="form-control" name="numero_comprobante" id="numero_comprobante" maxlength="20" placeholder="Número de Comprobante">
                                    </div>

                                    <div class="form-group col-lg-12 col-md-12 col-xs-12">
                                        <label for="descripcion">Descripcion: </label>
                                        <textarea class="form-control" name="descripcion" id="descripcion" rows="5" cols="40" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                    </div>
                                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>

                                        <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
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
    <?php
    } else {
        require 'noacceso.php';
    }
    require 'footer.php';
    ?>
    <script src="scripts/servicio.js"></script>
    <script src="scripts/busqueda_cliente.js"></script>
    <script>
        // Llama a la función mostrar si numero_comprobante está presente en la URL
        var numero_comprobante = "<?php echo $numero_comprobante; ?>";
        if (numero_comprobante) {
            mostrarPorNumeroComprobante(numero_comprobante);
        }
    </script>
<?php
}

ob_end_flush();
?>