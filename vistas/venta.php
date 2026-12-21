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
                <h1 class="box-title">Ventas <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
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
                    <th>Fecha</th>
                    <th>Personal</th>
                    <th>Cliente</th>
                    <th>N° Doc.</th>
                    <th>Comprobante</th>
                    <th>Total Venta</th>
                    <th>Metodo de pago</th>
                    <th>Tienda</th>
                    <th>Estado</th>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                    <th>Opciones</th>
                    <th>N°</th>
                    <th>Fecha</th>
                    <th>Personal</th>
                    <th>Cliente</th>
                    <th>N° Doc.</th>
                    <th>Comprobante</th>
                    <th>Total Venta</th>
                    <th>Metodo de pago</th>
                    <th>Tienda</th>
                    <th>Estado</th>
                  </tfoot>
                </table>
              </div>
              <div class="panel-body" id="formularioregistros">
                <form action="" name="formulario" id="formulario" method="POST">

                  <div class="form-group col-lg-4 col-md-4 col-xs-12">
                    <label>Buscar Cliente (DNI / Nombre):</label>
                    <input class="form-control" type="hidden" name="id_venta" id="id_venta" required>
                    <input class="form-control" type="hidden" name="id_cliente" id="id_cliente" required>
                    <input class="form-control" type="hidden" name="id_usuario" id="id_usuario" required>

                    <!-- <input type="text" class="form-control" name="busquedaCliente" id="busquedaCliente" placeholder="Ingrese DNI o nombre..." required style="text-transform: uppercase;"> -->
                    <div class="input-group">

                      <input
                        type="text"
                        class="form-control"
                        id="busquedaCliente"
                        placeholder="Ingrese DNI o Nombre">

                      <span class="input-group-btn">

                        <button
                          type="button"
                          id="btnBuscarApi"
                          class="btn btn-info">

                          <i class="fa fa-search"></i>

                        </button>

                      </span>

                    </div>
                    <input type="hidden" id="api_dni">
                    <input type="hidden" id="modal_nombre">
                    <input type="hidden" id="modal_direccion">
                    <input type="hidden" id="modal_direccion_dni">

                    <!-- Sugerencias de búsqueda -->
                    <div id="suggestions" style="border:1px solid #ccc; display:none; position:absolute; background:#fff; z-index:999;"></div>
                  </div>

                  <div class="form-group col-lg-4 col-md-4 col-xs-12">
                    <label for="fecha_pago_fecha">Fecha:</label>
                    <input type="date" class="form-control" id="fecha_pago_fecha" name="fecha_pago_fecha">
                  </div>

                  <!-- Hora -->
                  <div class="form-group col-lg-4 col-md-4 col-xs-12">
                    <label for="fecha_pago_hora">Hora:</label>
                    <input type="time" class="form-control" id="fecha_pago_hora" name="fecha_pago_hora">
                  </div>

                  <!-- Input oculto donde se guardará el resultado final -->
                  <input type="hidden" name="fecha_hora" id="fecha_hora">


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

                  <div class="form-group col-lg-2 col-md-2 col-xs-6">
                    <label for="">Número de Comprobante: </label>
                    <input class="form-control" type="text" readonly name="numero_comprobante" id="numero_comprobante" maxlength="20" placeholder="Número" required>
                  </div>

                  <div class="form-group col-lg-2 col-md-2 col-xs-6">
                    <label for="impuesto">Impuesto: </label>
                    <input class="form-control" readonly type="text" name="impuesto" id="impuesto" value="0">
                  </div>

                  <div class="form-group col-lg-2 col-md-2 col-xs-6">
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


                  <div class="form-group col-lg-12 col-md-12 col-xs-12">
                    <label for="descripcion">Descripción: </label>
                    <textarea class="form-control" name="descripcion" id="descripcion" rows="5" cols="40" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                  </div>

                  <div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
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
                          <th style="width:250px;">Articulo</th>
                          <th>Marca</th>
                          <th style="width:150px;">Modelo</th>
                          <th>Serie</th>
                          <th>Cantidad</th>
                          <th>Precio Venta</th>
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
                            <h4 id="total">S/. 0.00</h4><input type="hidden" name="total_venta" id="total_venta">
                          </th>
                        </tfoot>
                        <tbody id="detalles">

                        </tbody>
                      </table>
                    </div>

                  </div>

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
                  <th>Modelo</th>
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
                  <th>Modelo</th>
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

    <iframe
      id="iframePrint"
      style="display:none">
    </iframe>

  <?php
  } else {
    require 'noacceso.php';
  }

  require 'footer.php';
  ?>
  <script src="scripts/venta.js"></script>
  <!-- <script src="scripts/consulta_api.js"></script> -->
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