<?php
// Activar buffer y sesión
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {
    require 'header.php';
    require '../config/Conexion.php'; // Asegúrate de incluir el archivo que contiene la función limpiarCadena

    if ($_SESSION['id_cargo'] == 1 or $_SESSION['id_cargo'] == 2 or $_SESSION['id_cargo'] == 3) {

        define('CURRENCY_SYMBOL', 'S/.');
?>
        <div class="content-wrapper">
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <!-- Encabezado -->
                            <div class="box-header with-border">
                                <h1 class="box-title">Reporte de pagos de creditos:
                                </h1>
                            </div>
                            <!-- Listado principal -->
                            <div class="panel-body table-responsive" id="listadoregistros">
                                <table id="tbllistado"
                                    class="table table-striped table-bordered table-condensed table-hover">
                                    <thead>
                                        <th>Opciones</th>
                                        <th>Id credito</th>
                                        <th>N° Comp.</th>
                                        <th>Personal</th>
                                        <th>Titular</th>
                                        <th>N° Doc.</th>
                                        <th>Fecha de p.</th>
                                        <th>Monto</th>
                                        <th>Metodo de P.</th>
                                        <th>Tienda</th>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot>
                                        <th>Opciones</th>
                                        <th>Id credito</th>
                                        <th>N° Comprobante</th>
                                        <th>Personal</th>
                                        <th>Titular</th>
                                        <th>N° Doc.</th>
                                        <th>Fecha de p.</th>
                                        <th>Monto</th>
                                        <th>Metodo de P.</th>
                                        <th>Tienda</th>
                                    </tfoot>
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
    <!-- Script específico de esta vista -->
    <script src="scripts/reporte_pago_credito.js"></script>
<?php
}
ob_end_flush();
?>