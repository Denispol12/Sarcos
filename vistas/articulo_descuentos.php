<?php
// Activamos el almacenamiento en buffer y la sesión
ob_start();
session_start();

if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {
    require 'header.php';
    if ($_SESSION['id_cargo'] == 1 or $_SESSION['id_cargo'] == 2) {
?>
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content">
                <!-- Default box -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <!-- Panel de listado -->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th class="text-center">Editar Descuento</th>
                                        <th>Nombre</th>
                                        <th>Marca</th>
                                        <th>Categoría</th>
                                        <th>Descuento</th>
                                        <th>Precio de Venta</th>
                                        <th>Imagen</th>
                                        <th>Estado</th>
                                    </thead>
                                    <tbody>
                                        <!-- Las filas se generan vía AJAX -->
                                    </tbody>
                                    <tfoot>
                                        <th class="text-center">Editar Descuento</th>
                                        <th>Nombre</th>
                                        <th>Marca</th>
                                        <th>Categoría</th>
                                        <th>Descuento</th>
                                        <th>Precio de Venta</th>
                                        <th>Descuento</th>
                                        <th>Estado</th>
                                    </tfoot>
                                </table>
                            </div>
                            <!-- Modal para editar el descuento del artículo -->


                            <!-- Modal para editar el descuento del artículo -->
                            <div id="modal-editar-articulo_descuento" class="modal fade" tabindex="-1" role="dialog">
                                <div class="modal-dialog" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h4 class="modal-title">Modificar Descuento</h4>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Descuento actual: <span id="descuento"></span></p>
                                            <div class="form-group">
                                                <label for="nuevo_descuento">Nuevo descuento:</label>
                                                <input type="number" class="form-control" id="nuevo_descuento" name="nuevo_descuento" min="0" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" id="btnGuardarDescuento" class="btn btn-primary">Guardar</button>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Fin modal -->
                        </div>
                        <!-- Fin centro -->
                    </div>
                </div>
            </section>
            <!-- /.content -->
        </div>
    <?php
    } else {
        require 'noacceso.php';
    }
    require 'footer.php';
    ?>
    <!-- Scripts adicionales -->
    <script src="../public/js/JsBarcode.all.min.js"></script>
    <script src="../public/js/jquery.PrintArea.js"></script>
    <!-- Vinculamos el script para editar descuentos -->
    <script src="scripts/articulo_descuentos.js"></script>
    <style>
        /* CSS para centrar el modal en Bootstrap 3 */
        
        .modal-dialog.modal-dialog-centered {
            display: flex;
            align-items: center;
            min-height: calc(100% - 1rem);
        }

        /* Diseño del contenido del modal */
        .modal-content {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            border: none;
        }

        /* Cabecera con fondo degradado y texto en blanco */
        .modal-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: #fff;
            padding: 15px 20px;
            border-bottom: none;
        }

        .modal-header .modal-title {
            font-weight: bold;
            font-size: 1.25rem;
        }

        .modal-header .close {
            color: #fff;
            opacity: 1;
            font-size: 1.5rem;
        }

        /* Cuerpo del modal con un fondo claro */
        .modal-body {
            background-color: #f8f9fc;
            padding: 20px;
            font-size: 1rem;
            color: #333;
            font-size: 14px;
        }

        /* Pie del modal con fondo claro y botones personalizados */
        .modal-footer {
            background-color: #f1f2f6;
            padding: 10px 20px;
            border-top: none;
        }

        .modal-footer .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .modal-footer .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }
    </style>
<?php
}
ob_end_flush();
?>