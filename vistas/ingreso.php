<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.php");
} else {

  require 'header.php';

  if ($_SESSION['ventas'] == 1) {

?>
    <div class="content-wrapper">
      <!-- Main content -->
      <section class="content">

        <!-- Default box -->
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <div class="box-header with-border">
                <h1 class="box-title">Ingresos:</h1>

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
                    <th>Tipo de ingreso</th>
                    <th>M. de Pago</th>
                    <th>Total Ingreso</th>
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
                    <th>Tipo de ingreso</th>
                    <th>M. de Pago</th>
                    <th>Total Ingreso</th>
                    <th>Tienda</th>
                    <th>Estado</th>
                  </tfoot>
                </table>
              </div>
              <!--fin centro-->
            </div>
          </div>
        </div>
        <!-- /.box -->

      </section>
      <!-- /.content -->

      <!-- fin Modal-->
    <?php
  } else {
    require 'noacceso.php';
  }

  require 'footer.php';
    ?>
    <script src="scripts/ingreso.js"></script>
  <?php
}

ob_end_flush();
  ?>