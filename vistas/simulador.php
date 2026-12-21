<?php
// simulador.php

// Activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
   header("Location: login.php");
  exit;
} else {
  require 'header.php';
  if ($_SESSION['escritorio'] == 1) {
?>
    <div class="content-wrapper">
      <section class="content">
        <div class="row">
          <div class="col-md-12">
            <div class="box">
              <div class="box-header with-border">
                <h1 class="box-title">Simulador de Préstamo</h1>
              </div>
              <!-- Formulario -->
              <div class="panel-body">
                <form action="" name="formulario" id="formulario" method="POST">
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Forma de pago(*):</label>
                    <select name="forma_pago" id="forma_pago" class="form-control selectpicker" required>
                      <option value="">Seleccione...</option>
                      <option value="diario">Diario</option>
                      <option value="semanal">Semanal</option>
                      <option value="quincenal">Quincenal</option>
                      <option value="mensual">Mensual</option>
                    </select>
                  </div>
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Inicio pago(*):</label>
                    <input class="form-control" type="date" name="inicio_pago" id="inicio_pago" required>
                  </div>
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Monto del Crédito(*):</label>
                    <input class="form-control" type="number" name="monto" id="monto" required>
                  </div>
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Inicial(*):</label>
                    <input class="form-control" type="number" name="inicial" id="inicial" required>
                  </div>
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Número de Cuotas(*):</label>
                    <input class="form-control" type="number" name="plazo" id="plazo" required>
                  </div>
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Interés(*):</label>
                    <input class="form-control" type="number" name="interes" id="interes" required>
                  </div>
                  <div class="form-group col-lg-6 col-md-6 col-xs-12">
                    <label for="">Cronograma</label>
                    <button class="btn btn-info" type="button" id="btnGenerar">Generar</button>
                  </div>
                </form>
              </div>
              <!-- Tabla de Cronograma -->
              <div class="panel-body table-responsive">
                <table id="tblcronograma" class="table table-striped table-bordered table-condensed table-hover">
                  <thead>
                    <tr>
                      <th style="text-align: center;">N°</th>
                      <th style="text-align: center;">Vencimiento</th>
                      <th style="text-align: center;">Interés</th>
                      <th style="text-align: center;">Capital</th>
                      <th style="text-align: center;">Cuota</th>
                    </tr>
                  </thead>
                  <tbody></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
<?php
  } else {
    require 'noacceso.php'; 
  }
  require 'footer.php';
?>
<script src="scripts/simulador.js"></script>
<?php
}
ob_end_flush();
?>
