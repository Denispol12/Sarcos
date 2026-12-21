<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.php");
  echo "Antes del mensaje.<br>";
} else {

  require 'header.php';
  if ($_SESSION['almacen'] == 1) {
?>
    <div class="content-wrapper">
      <!-- Main content -->
      <section class="content">

        <!-- Default box -->
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <div class="box-header with-border">
                <h1 class="box-title">Articulo
                  <button class="btn btn-success" onclick="mostrarform(true)" id="btnagregar">
                    <i class="fa fa-plus-circle"></i>Agregar</button>
                  <a target="_blank" href="../reportes/rptarticulos.php">
                    <button class="btn btn-info">Reporte</button>
                    <!-- <button class="btn btn-warning" onclick="$('#fileInput').click();">
                        <i class="fa fa-upload"></i> Importar Excel
                    </button> -->
                  </a>
                  <input type="file" id="fileInput" style="display: none;" accept=".xls,.xlsx">
                </h1>
                <div class="box-tools pull-right">

                </div>
              </div>


              <div class="panel-body table-responsive" id="listadoregistros">
                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover" style="font-size: 12px;">
                  <thead>
                    <tr>
                      <th>Opciones</th>
                      <th>Nombre</th>
                      <th>Marca</th>
                      <th>Categoria</th>
                      <th>Modelo</th>
                      <th>Stock</th>
                      <th>Imagen</th>
                      <th>P. tope</th>
                      <th>P. de venta</th>
                      <th>F. ingreso</th>
                      <th>garantia</th>
                      <th>Estado</th>
                    </tr>
                  </thead>
                  <tbody>
                    <!-- Aquí se insertarán dinámicamente los registros -->
                  </tbody>
                  <tfoot>
                    <tr>
                      <th>Opciones</th>
                      <th>Nombre</th>
                      <th>Marca</th>
                      <th>Categoria</th>
                      <th>Modelo</th>
                      <th>Stock</th>
                      <th>Imagen</th>
                      <th>P. tope</th>
                      <th>P. de venta</th>
                      <th>F. ingreso</th>
                      <th>garantia</th>
                      <th>Estado</th>
                    </tr>
                  </tfoot>
                </table>
              </div>

              <div class="panel-body" id="formularioregistros">
                <form action="" name="formulario" id="formulario" method="POST">
                  <!-- Campo oculto para el ID -->
                  <input class="form-control" type="hidden" name="id_articulo" id="id_articulo">

                  <!-- Nombre -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="nombre">Nombre (*):</label>
                    <input class="form-control" type="text" name="nombre" id="nombre" maxlength="100" placeholder="Nombre" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">
                  </div>

                  <!-- Categoria -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="id_categoria">Categoria (*):</label>
                    <select name="id_categoria" id="id_categoria" class="form-control selectpicker" data-Live-search="true" required></select>
                  </div>

                  <!-- Categoria -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="id_marca">Marca (*):</label>
                    <select name="id_marca" id="id_marca" class="form-control selectpicker" data-Live-search="true" required></select>
                  </div>

                  <div class="form-group col-lg-4 col-md-4 col-xs-12">
                    <label for="">Fecha de ingreso(*): </label>
                    <input class="form-control" type="date" name="fecha_ingreso" id="fecha_ingreso" required>
                  </div>

                  <!-- Imagen -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="imagen">Imagen:</label>
                    <input type="hidden" name="imagenactual" id="imagenactual">
                    <input class="form-control" type="file" name="imagen" id="imagen">
                  </div>


                  <div class="form-group col-lg-4 col-md-4 col-xs-12">
                    <label for="">garantia de tienda(*): </label>
                    <input class="form-control" type="date" name="garantia_fabrica" id="garantia_fabrica" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">
                  </div>
                  <!-- Precio de Compra -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="precio_compra">Precio de tope(*):</label>
                    <input class="form-control" type="number" step="0.01" name="precio_compra" id="precio_compra" placeholder="Precio de Compra" required>
                  </div>

                  <!-- Precio de Venta -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="precio_venta">Precio de Venta (*):</label>
                    <input class="form-control" type="number" step="0.01" name="precio_venta" id="precio_venta" placeholder="Precio de Venta" required>
                  </div>

                  <!-- Stock inicial (opcional) -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="stock">Stock inicial (opcional):</label>
                    <input class="form-control" type="number" name="stock" id="stock" min="0" step="1" placeholder="Cantidad inicial">
                  </div>

                    <!-- Seleccionar tienda donde aplicar ese stock -->
                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="id_tienda_stock">Tienda (stock inicial):</label>
                    <select name="id_tienda" id="id_tienda" class="form-control selectpicker" data-live-search="true">
                      <!-- Opciones se cargan igual que tus otros selects de tienda -->
                    </select>
                  </div>


                  <!-- Descripcion -->
                  <!-- <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="descripcion">Descripcion:</label>
                    <textarea class="form-control" type="text" name="descripcion" id="descripcion" rows="5" cols="40"></textarea>
                  </div> -->

                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="descripcion">Descripción:</label>
                    <textarea class="form-control"
                      id="descripcion"
                      name="descripcion"
                      oninput="autoGrow(this)"
                      style="overflow: hidden; resize: none; text-transform: uppercase;"
                      oninput="this.value = this.value.toUpperCase();"
                      rows="1"></textarea>
                  </div>


                  <!-- <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="stock">Stock:</label>
                    <input class="form-control" type="number" name="stock" id="stock" required>
                    <div id="seriesContainer"></div>
                  </div> -->


                  <!-- Modelo y botones de barcode -->
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="modelo">Modelo:</label>
                    <input class="form-control" type="text" name="modelo" id="modelo" placeholder="Modelo del producto" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">
                    <button class="btn btn-success" type="button" onclick="generarbarcode()">Generar</button>
                    <button class="btn btn-info" type="button" onclick="imprimir()">Imprimir</button>
                    <div id="print">
                      <svg id="barcode"></svg>
                    </div>
                  </div>


                  <!-- Botones de Guardar y Cancelar -->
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
  require 'footer.php'
  ?>
  <script src="../public/js/JsBarcode.all.min.js"></script>
  <script src="../public/js/jquery.PrintArea.js"></script>
  <script src="scripts/articulo.js"></script>

<?php
}

ob_end_flush();
?>