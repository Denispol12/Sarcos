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
        $id_egreso = isset($_GET["id_egreso"]) ? limpiarCadena($_GET["id_egreso"]) : "";
?>
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content">

                <!-- Default box -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">Egresos <button class="btn btn-success" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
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
                                        <th>Egreso</th>
                                        <th>Fecha</th>
                                        <th>Monto</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>N°</th>
                                        <th>Personal</th>
                                        <th>Egreso</th>
                                        <th>Fecha</th>
                                        <th>Monto</th>
                                        <th>Tienda</th>
                                        <th>Estado</th>
                                    </tfoot>
                                </table>
                            </div>
                            <div class="panel-body" id="formularioregistros">
                                <form action="" name="formulario" id="formulario" method="POST">

                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <label for="">Egreso</label>
                                        <!-- <input class="form-control" type="hidden" name="nombre" id="nombre"> -->
                                        <input class="form-control" type="text" name="nombre" id="nombre" maxlength="100" placeholder="Egreso" required style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();">

                                    </div>

                                    <div class="form-group col-lg-4 col-md-4 col-xs-12">
                                        <label for="">Fecha(*): </label>
                                        <input class="form-control" type="date" name="fecha" id="fecha" required>
                                    </div>

                                    <div class="form-group col-lg-4 col-md-4 col-xs-12" style="margin: auto;">
                                        <label for="id_tienda1">Tienda:</label>
                                        <select name="id_tienda1" id="id_tienda1" class="form-control selectpicker" data-Live-search="true" required></select>
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="descripcion">Descripcion: </label>
                                        <textarea class="form-control" name="descripcion" id="descripcion" rows="5" cols="40" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase();"></textarea>
                                    </div>


                                    <div class="form-group col-lg-6 col-md-6 col-xs-12">
                                        <label for="">Monto</label>
                                        <input class="form-control" type="number" name="monto_egreso" id="monto_egreso" maxlength="20" placeholder="Monto" required>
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
    <script src="scripts/egreso.js"></script>

    <script>
    // Llama a la función mostrar si id_egreso está presente en la URL
    var id_egreso = "<?php echo $id_egreso; ?>";
    if (id_egreso) {
      mostrarPorIdEgreso(id_egreso);
    }
  </script>

<?php
}

ob_end_flush();
?>