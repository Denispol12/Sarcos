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
                                <!-- BOTON EJEMPLO (ponlo donde quieras en la vista ventas) -->
                                <button type="button" class="btn btn-success" id="btncliente" onclick="abrirModalCliente()">
                                    <i class="fa fa-user-plus"></i> Nuevo cliente
                                </button>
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
                                        <th>P. de Pago</th>
                                        <th>Inicial</th>
                                        <th>Deuda</th>
                                        <th>Tienda</th>
                                        <th>Articulos</th>
                                        <th>Estado</th>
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
                                        <th>P. de Pago</th>
                                        <th>Inicial</th>
                                        <th>Deuda</th>
                                        <th>Tienda</th>
                                        <th>Articulos</th>
                                        <th>Estado</th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="panel-body" id="formularioregistros">
                                <form action="" name="formulario" id="formulario" method="POST">
                                    <div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label>Buscar Cliente (DNI / Nombre):</label>
                                            <input class="form-control" type="hidden" name="id_credito" id="id_credito" required>
                                            <input class="form-control" type="hidden" name="id_cliente" id="id_cliente" required>
                                            <input type="text" class="form-control" name="busquedaCliente" id="busquedaCliente" placeholder="Ingrese DNI o nombre..." required>
                                            <!-- Sugerencias de búsqueda -->
                                            <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                            <label>Buscar Garante (DNI / Nombre):</label>
                                            <input class="form-control" type="hidden" name="id_credito" id="id_credito" required>
                                            <input class="form-control" type="hidden" name="id_cliente_garante" id="id_cliente_garante" required>
                                            <input type="text" class="form-control" name="busquedaGarante" id="busquedaGarante" placeholder="Ingrese DNI o nombre o PUBLICO GENERAL" required>
                                            <!-- Sugerencias de búsqueda -->
                                            <div id="suggestionsg" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12">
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
                                            </select>
                                        </div>

                                        <div class="form-group col-lg-4 col-md-4 col-xs-12" style="margin: auto;">
                                            <label for="id_tienda1">Tienda:</label>
                                            <select name="id_tienda1" id="id_tienda1" class="form-control selectpicker" data-Live-search="true" required></select>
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

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="interes">Interés (*)</label>
                                            <div class="input-group">
                                                <span class="input-group-addon">%</span>
                                                <input type="number" class="form-control" name="interes" id="interes" min="0" step="0.01" required>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="fecha_inicio">Fecha Inicio (*)</label>
                                            <input type="date" class="form-control" name="fecha_inicio"
                                                id="fecha_inicio" require>
                                        </div>
                                    </div> -->
                                    <div class="col-md-2">
                                        <label for="fecha_pago_fecha">Fecha Inicio (*):</label>
                                        <input type="date" class="form-control" id="fecha_pago_fecha" name="fecha_pago_fecha">
                                    </div>

                                    <!-- Hora -->
                                    <div class="col-md-2">
                                        <label for="fecha_pago_hora">Hora:</label>
                                        <input type="time" class="form-control" id="fecha_pago_hora" name="fecha_pago_hora">
                                    </div>

                                    <!-- Input oculto donde se guardará el resultado final -->
                                    <input type="hidden" name="fecha_inicio" id="fecha_inicio">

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
                                                id="garantia_extendida_credito" rows="3" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="garantia_tienda">Garantía Tienda</label>
                                            <textarea class="form-control" name="garantia_tienda"
                                                id="garantia_tienda" rows="3" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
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

        <div class="modal fade" id="modalCliente" tabindex="-1" aria-labelledby="modalClienteLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form id="formularioModalCliente" name="formularioModalCliente">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalClienteLabel">Registrar Cliente</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <!-- <div class="modal-body">
                  Campos - replicas del formulario de clientes (ajusta IDs/nombres según tu backend)
                  <input type="hidden" name="id_cliente" id="modal_id_cliente" value="">

                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="modal_nombre">Nombre</label>
                      <input class="form-control" type="text" name="nombre" id="modal_nombre" maxlength="100" placeholder="Nombre del cliente" required style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase();">
                    </div>

                  </div>

                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="modal_id_documento">Documento</label>
                      <select name="id_documento" id="modal_id_documento" class="form-control selectpicker" required></select>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="modal_numero_documento">Número Documento</label>
                      <input class="form-control" type="text" name="numero_documento" id="modal_numero_documento" maxlength="20" placeholder="Número de Documento" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label for="modal_numero_documento">Número Documento</label>
                      <div class="input-group">
                        <input
                          class="form-control"
                          type="text"
                          name="numero_documento"
                          id="modal_numero_documento"
                          maxlength="20"
                          placeholder="Número de Documento"
                          required>
                        <span class="input-group-btn">
                          <button class="btn btn-info" type="button" id="btnBuscarDniModal" title="Buscar en API">
                            <i class="fa fa-search"></i>
                          </button>
                        </span>
                      </div>
                    </div>


                    <div class="form-group col-md-6">
                      <label for="modal_telefono">Teléfono</label>
                      <input class="form-control" type="text" name="telefono" id="modal_telefono" maxlength="30" placeholder="Número de Teléfono" required>
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="modal_direccion">Dirección</label>
                      <input class="form-control" type="text" name="direccion" id="modal_direccion" maxlength="70" placeholder="Dirección" required style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase();">
                    </div>
                    <div class="form-group col-md-6">
                      <label for="modal_email">Email</label>
                      <input class="form-control" type="email" name="email" id="modal_email" maxlength="50" placeholder="Email">
                    </div>
                  </div>

                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label for="modal_referencia">Referencia</label>
                      <input class="form-control" type="text" name="referencia" id="modal_referencia" maxlength="70" placeholder="Referencia" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase();">
                    </div>
                    <div class="form-group col-md-6">
                      <label for="modal_direccion_dni">Dirección DNI</label>
                      <input class="form-control" type="text" name="direccion_dni" id="modal_direccion_dni" maxlength="70" placeholder="Dirección DNI" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase();">
                    </div>
                  </div>

                </div> -->

                        <div class="modal-body">
                            <input type="hidden" name="id_cliente" id="modal_id_cliente" value="">

                            <!-- FILA 1 (3 campos) -->
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="modal_numero_documento">Número Documento</label>
                                    <div class="input-group">
                                        <input class="form-control" type="text" name="numero_documento" id="modal_numero_documento"
                                            maxlength="20" placeholder="Número de Documento" required>
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" id="btnBuscarDniModal" title="Buscar en API">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="modal_id_documento">Documento</label>
                                    <select name="id_documento" id="modal_id_documento" class="form-control selectpicker" required></select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="modal_nombre">Nombre</label>
                                    <input class="form-control" type="text" name="nombre" id="modal_nombre" maxlength="100"
                                        placeholder="Nombre del cliente" required style="text-transform:uppercase;"
                                        oninput="this.value=this.value.toUpperCase();">
                                </div>
                            </div>

                            <!-- FILA 2 (4 campos) -->
                            <div class="form-row">
                                <div class="form-group col-md-3">
                                    <label for="modal_telefono">Teléfono</label>
                                    <input class="form-control" type="text" name="telefono" id="modal_telefono" maxlength="30"
                                        placeholder="Número de Teléfono" required>
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="modal_direccion">Dirección</label>
                                    <input class="form-control" type="text" name="direccion" id="modal_direccion" maxlength="70"
                                        placeholder="Dirección" required style="text-transform:uppercase;"
                                        oninput="this.value=this.value.toUpperCase();">
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="modal_referencia">Referencia</label>
                                    <input class="form-control" type="text" name="referencia" id="modal_referencia" maxlength="70"
                                        placeholder="Referencia" style="text-transform:uppercase;"
                                        oninput="this.value=this.value.toUpperCase();">
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="modal_direccion_dni">Dirección DNI</label>
                                    <input class="form-control" type="text" name="direccion_dni" id="modal_direccion_dni" maxlength="70"
                                        placeholder="Dirección DNI" style="text-transform:uppercase;"
                                        oninput="this.value=this.value.toUpperCase();">
                                </div>
                            </div>
                        </div>


                        <div class="modal-footer" id="modalFooterCliente" style="padding:12px;">
                            <button type="submit" id="btnGuardarModalCliente" class="btn btn-primary btn-block" style="margin-top:8px;"><i class="fa fa-save"></i> Guardar cliente</button>
                            <button type="button" id="btnCancelarModalCliente" class="btn btn-secondary btn-block" data-dismiss="modal" style=" background: #ffffffff; ">Cancelar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>



        <!--Modal-->
        <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <h4 class="modal-title">Seleccione la tienda y el Articulo</h4>
                            <div class="form-group col-lg-4 col-md-4 col-xs-12" style="margin: auto;">
                                <select name="id_tienda" id="id_tienda" class="form-control selectpicker" data-Live-search="true" required></select>
                            </div>
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        </div>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table id="tblarticulos" class="table table-striped table-bordered table-condensed table-hover">
                                <thead>
                                    <th>Opciones</th>
                                    <th>Nombre</th>
                                    <th>Categoria</th>
                                    <th>Marca</th>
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
                                    <th>Marca</th>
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
        <!-- Modal de confirmación antes de guardar -->
        <div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h4 class="modal-title" id="confirmModalLabel">Confirmar Registro de Crédito</h4>
                    </div>
                    <div class="modal-body">
                        <p class="lead">Por favor, revisa los datos que se registrarán:</p>
                        <div class="panel panel-default">
                            <div class="panel-body">
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <strong>Cliente:</strong> <span id="cf_cliente" class="text-muted pull-right"></span>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Monto inicial:</strong> <span id="cf_monto_inicial" class="text-muted pull-right"></span>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Plazo (meses):</strong> <span id="cf_plazo" class="text-muted pull-right"></span>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Tasa de interés:</strong> <span id="cf_tasa" class="text-muted pull-right"></span>%
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Fecha primer pago:</strong> <span id="cf_fecha_pago" class="text-muted pull-right"></span>
                                    </li>
                                    <!-- Añade aquí más campos según tu formulario -->
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-primary" id="confirmGuardar">Confirmar y Guardar</button>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } else {
        require 'noacceso.php';
    }

    require 'footer.php';
    ?>
    <script src="scripts/credito.js"></script>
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