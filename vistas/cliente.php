<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.php");
} else {

  require 'header.php';
  if ($_SESSION['clientes'] == 1) {
?>
    <div class="content-wrapper">
      <!-- Main content -->
      <section class="content">

        <!-- Default box -->
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <div class="box-header with-border">
                <h1 class="box-title">Clientes <button class="btn btn-success" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
                <div class="box-tools pull-right">

                </div>
              </div>
              <!--box-header-->
              <!--centro-->
              <div class="panel-body table-responsive" id="listadoregistros">
                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                  <thead>
                    <th>Opciones</th>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Numero</th>
                    <th>Telefono</th>
                    <th>Estado</th>
                  </thead>
                  <tbody>
                  </tbody>
                  <tfoot>
                    <th>Opciones</th>
                    <th>Nombre</th>
                    <th>Documento</th>
                    <th>Numero</th>
                    <th>Telefono</th>
                    <th>Estado</th>
                  </tfoot>
                </table>
              </div>
              <div class="panel-body" id="formularioregistros">
                <form action="" name="formulario" id="formulario" method="POST">
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Nombre</label>
                    <input class="form-control" type="hidden" name="id_cliente" id="id_cliente">
                    <!-- <input class="form-control" type="hidden" name="tipo_persona" id="tipo_persona" value="Cliente"> -->
                    <input class="form-control" type="text" name="nombre" id="nombre" maxlength="100" placeholder="Nombre del cliente" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();"> 
                  </div>

                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="id_documento">Documento (*):</label>
                    <select name="id_documento" id="id_documento" class="form-control selectpicker" required></select>
                  </div>


                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Número Documento</label>
                    <input class="form-control" type="text" name="numero_documento" id="numero_documento" maxlength="20" placeholder="Número de Documento" required>
                  </div>

                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Direccion</label>
                    <input class="form-control" type="text" name="direccion" id="direccion" maxlength="70" placeholder="Direccion" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">
                  </div>

                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Referencia</label>
                    <input class="form-control" type="text" name="referencia" id="referencia" maxlength="70" placeholder="Direccion" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">
                  </div>

                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Direccion DNI</label>
                    <input class="form-control" type="text" name="direccion_dni" id="direccion_dni" maxlength="70" placeholder="Direccion" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">
                  </div>

                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Telefono</label>
                    <input class="form-control" type="text" name="telefono" id="telefono" maxlength="30" placeholder="Número de Telefono" required>
                  </div>
                  <!-- <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Email</label>
                    <input class="form-control" type="email" name="email" id="email" maxlength="50" placeholder="Email" required>
                  </div> -->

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
  <script src="scripts/cliente.js"></script>
<?php
}

ob_end_flush();
?>