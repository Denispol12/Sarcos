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
                                <h1 class="box-title">Creditos <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
                                <div class="box-tools pull-right">

                                </div>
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
                                        <th>Estado Crédito</th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="panel-body" id="formularioregistros">
                                <form action="" name="formulario" id="formulario" method="POST">
                                    <div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label>Buscar Cliente (DNI / Nombre):</label>
                                            <input class="form-control" type="hidden" name="id_cliente" id="id_cliente" required>
                                            <input type="text" class="form-control" name="busquedaCliente" id="busquedaCliente" placeholder="Ingrese DNI o nombre..." required>
                                            <!-- Sugerencias de búsqueda -->
                                            <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label>Buscar Garante (DNI / Nombre):</label>
                                            <input class="form-control" type="hidden" name="id_cliente_garante" id="id_cliente_garante" required>
                                            <input type="text" class="form-control" name="busquedaGarante" id="busquedaGarante" placeholder="Ingrese DNI o nombre o PUBLICO GENERAL" required>
                                            <!-- Sugerencias de búsqueda -->
                                            <div id="suggestionsg" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <input class="form-control" type="hidden" name="id_credito" id="id_credito" required>
                                            <label for="id_comprobante">Tipo Comprobante(*): </label>
                                            <select name="id_comprobante" id="id_comprobante" class="form-control selectpicker" required>
                                            </select>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label for="id_metodo_pago">Metodo de Pago inicial(*): </label>
                                            <select name="id_metodo_pago" id="id_metodo_pago" class="form-control selectpicker" required>
                                            </select>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label for="registrar">Registrar:</label>
                                            <select class="form-control" name="registrar" id="registrar">
                                                <option value="0">No</option>
                                                <option value="1">Si</option>
                                                <option value="2">REGISTRADO</option>
                                            </select>
                                        </div>

                                    </div>

                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <a data-toggle="modal" href="#myModal">
                                            <button id="btnAgregarArt" type="button" class="btn btn-primary"><span class="fa fa-plus"></span>Agregar Articulos</button>
                                        </a>
                                    </div>
                                    <br>

                                    <div class="form-group col-lg-12 col-md-12 col-xs-12">
                                        <div class="table-responsive">
                                            <table id="detalles" class="table table-striped table-bordered table-condensed table-hover">
                                                <thead style="background-color:#A9D0F5">
                                                    <th>Opciones</th>
                                                    <th>Articulo</th>
                                                    <th>Marca</th>
                                                    <th>Modelo</th>
                                                    <th>Serie</th>
                                                    <th>Cantidad</th>
                                                    <th>Precio Contado</th>
                                                    <th>Descuento</th>
                                                    <th>Subtotal</th>
                                                </thead>
                                                <tfoot>
                                                    <th>TOTAL</th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th></th>
                                                    <th>
                                                        <h4 id="total">S/. 0.00</h4><input type="hidden" name="total_credito" id="total_credito" value="0">

                                                    </th>
                                                </tfoot>
                                                <tbody id="detalles">
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="inicial">Inicial (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="inicial"
                                                    id="inicial" min="0" step="0.01" required>
                                                <input type="hidden" name="monto_deuda_base" id="monto_deuda_base" value="">

                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="inicial">Inicial Sugerido (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">S/.</span>
                                                <input type="number" class="form-control" name="inicial_sugerido"
                                                    id="inicial_sugerido" min="0" step="0.01" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="periodo_pago">Periodo de Pago (*)</label>
                                            <select name="periodo_pago" id="periodo_pago"
                                                class="form-control selectpicker" required>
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
                                                id="num_cuotas" min="1" required>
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
                                                <input type="number" class="form-control" name="interes" id="interes" min="0" step="0.01" required>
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

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="garantia_extendida_credito">Garantía Extendida</label>
                                            <textarea class="form-control" name="garantia_extendida_credito"
                                                id="garantia_extendida_credito" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="garantia_tienda">Garantía Tienda</label>
                                            <textarea class="form-control" name="garantia_tienda"
                                                id="garantia_tienda" rows="3"></textarea>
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


                                    <!-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="id_estado_credito">Estado Crédito (*)</label>
                                            <select name="id_estado_credito" id="id_estado_credito"
                                                class="form-control selectpicker" required>
                                            </select>
                                        </div>
                                    </div> -->
                                    <!-- <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="id_fecha_pago_credito">Fecha Pago Crédito</label>
                                            <input type="date" class="form-control" name="id_fecha_pago_credito"
                                                id="id_fecha_pago_credito">
                                        </div>
                                    </div> -->

                                    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i> Guardar</button>
                                        <button class="btn btn-danger" onclick="cancelarform()" type="button" id="btnCancelar"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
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

        <!--Modal-->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Seleccione un Articulo</h4>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table id="tblarticulos" class="table table-striped table-bordered table-condensed table-hover">
                                <thead>
                                    <th>Opciones</th>
                                    <th>Nombre</th>
                                    <th>Categoria</th>
                                    <th>Código</th>
                                    <th>Stock</th>
                                    <th>Precio de venta</th>
                                    <th>Imagen</th>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <th>Opciones</th>
                                    <th>Nombre</th>
                                    <th>Categoria</th>
                                    <th>Código</th>
                                    <th>Stock</th>
                                    <th>Precio de venta</th>
                                    <th>Imagen</th>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-default" type="button" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- fin Modal-->
    <?php
    } else {
        require 'noacceso.php';
    }

    require 'footer.php';
    ?>
    <script src="scripts/credito_registrar.js"></script>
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