<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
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

                            <!--box-header-->
                            <!--centro-->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th class="text-center">Editar Stock</th>
                                        <th>Nombre</th>
                                        <th>Marca</th>
                                        <th>Categoria</th>
                                        <th>Modelo</th>
                                        <th>Stock</th>
                                        <th>Imagen</th>
                                        <th>Estado</th>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <th class="text-center">Editar Stock</th>
                                        <th>Nombre</th>
                                        <th>Marca</th>
                                        <th>Categoria</th>
                                        <th>Modelo</th>
                                        <th>Stock</th>
                                        <th>Imagen</th>
                                        <th>Estado</th>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                        <!-- Modal para aumentar stock -->
                        <div id="modal-editar-stock" class="modal fade" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg" role="document"><!-- hacemos modal más ancho -->
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Ajustar Stock por Tienda</h4>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Aquí irá la tabla generada con JS -->
                                        <table class="table table-bordered" id="tabla-stock-tiendas">
                                            <thead>
                                                <tr>
                                                    <th>Tienda</th>
                                                    <th>Stock actual</th>
                                                    <th>Ajuste (+ / -)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- filas inyectadas vía JS -->
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" id="btnGuardarStock" class="btn btn-primary">Guardar Cambios</button>
                                        <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                                    </div>
                                </div>
                            </div>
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
    <script src="scripts/stock.js"></script>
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
            background: linear-gradient(135deg, #dc5b42ca, #eb0202ff);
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

        #tabla-stock-tiendas th,
        #tabla-stock-tiendas td {
            vertical-align: middle;
            text-align: center;
        }

        #tabla-stock-tiendas input[type="number"] {
            width: 100px;
            margin: auto;
            text-align: center;
        }

        #modal-editar-stock .modal-header {
            background-color: #007bff;
            color: white;
            border-bottom: 2px solid #0056b3;
        }

        #modal-editar-stock .modal-footer {
            border-top: none;
            justify-content: space-between;
        }

        #modal-editar-stock .table {
            margin-bottom: 0;
        }

        #modal-editar-stock .modal-body {
            max-height: 400px;
            overflow-y: auto;
        }

        #modal-editar-stock .table-responsive {
            margin: 10px 0;
        }
    </style>

<?php
}

ob_end_flush();
?>