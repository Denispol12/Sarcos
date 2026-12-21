<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.php");
  exit();
}

require 'header.php';

if ($_SESSION['clientes'] == 1) {
?>
  <div class="content-wrapper">
    <section class="content">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h1 class="box-title">Consulta DNI / RUC API</h1>
        </div>
        <div class="box-body">
          <!-- Formulario de consulta -->
          <form id="consultaForm" autocomplete="off" novalidate>
            <div class="form-group">
              <label for="tipo_consulta">Tipo de Consulta:</label>
              <select id="tipo_consulta" name="tipo_consulta" class="form-control" required>
                <option value="dni">DNI</option>
                <option value="ruc">RUC</option>
              </select>
            </div>
            <div class="form-group">
              <label for="numero">Número:</label>
              <input
                type="text"
                id="numero"
                name="numero"
                class="form-control"
                placeholder="Ingrese el número"
                inputmode="numeric"
                maxlength="8"
                required>
              <small id="ayuda-numero" class="form-text text-muted">Debe tener 8 dígitos para DNI.</small>
            </div>
            <div id="error-msg" style="color:red; margin-bottom:10px;"></div>
            <button type="submit" class="btn btn-primary" id="btnConsultar">Consultar</button>
          </form>

          <hr>
          <!-- Aquí se mostrará el resultado -->
          <div id="resultado" style="margin-bottom:15px;"></div>

          <!-- Botón para abrir modal, oculto por defecto -->
          <div id="btnGuardarClienteContainer" style="display:none; margin-top:15px;">
            <button type="button" class="btn btn-success" id="btnAbrirModalCliente">
              <i class="fa fa-user-plus"></i> Guardar como Cliente
            </button>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- MODAL - FORMULARIO CLIENTE -->
  <div class="modal fade" id="modalCliente" tabindex="-1" aria-labelledby="modalClienteLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <form id="formularioModalCliente" name="formularioModalCliente" autocomplete="off">
          <div class="modal-header">
            <h5 class="modal-title" id="modalClienteLabel">Registrar Cliente</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <!-- Campos - replicas del formulario de clientes -->
            <input type="hidden" name="id_cliente" id="modal_id_cliente" value="">

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="modal_nombre">Nombre</label>
                <input class="form-control" type="text" name="nombre" id="modal_nombre" maxlength="100" placeholder="Nombre del cliente" required style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase();">
              </div>
              <div class="form-group col-md-6">
                <label for="modal_id_documento">Documento</label>
                <select name="id_documento" id="modal_id_documento" class="form-control selectpicker" required></select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="modal_numero_documento">Número Documento</label>
                <input class="form-control" type="text" name="numero_documento" id="modal_numero_documento" maxlength="20" placeholder="Número de Documento" required>
              </div>
              <div class="form-group col-md-6">
                <label for="modal_telefono">Teléfono</label>
                <input class="form-control" type="text" name="telefono" id="modal_telefono" maxlength="30" placeholder="Número de Teléfono">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="modal_direccion">Dirección</label>
                <input class="form-control" type="text" name="direccion" id="modal_direccion" maxlength="70" placeholder="Dirección" style="text-transform:uppercase;" oninput="this.value=this.value.toUpperCase();">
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

          </div>
          <div class="modal-footer" id="modalFooterCliente" style="padding:12px;">
            <button type="submit" id="btnGuardarModalCliente" class="btn btn-primary btn-block" style="margin-top:8px;">
              <i class="fa fa-save"></i> Guardar cliente
            </button>
            <button type="button" id="btnCancelarModalCliente" class="btn btn-secondary btn-block" data-dismiss="modal" style="background: #ffffffff;">Cancelar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

<?php
} else {
  require 'noacceso.php';
}
require 'footer.php';
?>

<!-- SweetAlert2 (necesario para el JS) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Tu JS -->
<script src="scripts/consulta_api.js"></script>

<?php
ob_end_flush();
?>