<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {
    require 'header.php';

    // Verificamos que el usuario tenga permiso para ver esta sección
    if ($_SESSION['escritorio'] == 1) {
?>
        <!-- Contenido principal -->
        <div class="content-wrapper">
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <!-- Encabezado -->
                            <div class="box-header with-border">
                                <div class="catalog-header">
                                    <!-- Título -->
                                    <div class="catalog-title">
                                        <h1>Catálogo de Productos</h1>
                                    </div>
                                    <div>
                                    </div>
                                    <!-- Filtros -->
                                    <div class="catalog-filters">

                                        <input type="text" id="searchInput" class="form-control" placeholder="Buscar productos...">

                                        <select id="id_categoria" class="form-control selectpicker" data-live-search="true" title="Categoría"></select>
                                        <select id="id_marca" class="form-control selectpicker" data-live-search="true" title="Marca"></select>
                                        <button class="btn-clear-filters" id="btnLimpiarFiltros">Limpiar Filtros</button>

                                    </div>

                                    <!-- Botón Imprimir -->
                                    <!-- <button class="btn btn-danger" onclick="imprimirPromociones()">
                                            Imprimir Promociones
                                        </button> -->
                                </div>
                            </div>
                        </div>

                        <!-- Contenido principal: Aquí se cargan las tarjetas -->
                        <div class="box-body">
                            <div class="row" id="catalogo-container">
                                <!-- Las tarjetas se inyectarán por JavaScript -->
                            </div>
                        </div>
                        <!-- Fin contenido principal -->
                    </div>
                </div>
            </section>
        </div>
        <!-- Fin del contenido -->

        <!-- Modal para mostrar detalles del producto -->
        <div class="modal fade custom-modal" id="modalDetalles" tabindex="-1" aria-labelledby="modalDetallesLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg"><!-- modal-lg para mayor tamaño -->
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal-product-title">Detalles del Producto</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <!-- Estructura en 2 columnas: izquierda la imagen, derecha los datos -->
                    <div class="modal-body">
                        <div class="row align-items-center">
                            <!-- Columna Izquierda: Imagen -->
                            <div class="col-md-5 d-flex align-items-center justify-content-center" id="modal-product-image-container">
                                <!-- Aquí inyectamos la imagen con JS -->
                            </div>

                            <!-- Columna Derecha: Detalles -->
                            <div class="col-md-7">
                                <p><strong>Marca:</strong> <span id="modal-product-brand"></span></p>
                                <p><strong>Categoría:</strong> <span id="modal-product-category"></span></p>
                                <p><strong>Modelo:</strong> <span id="modal-product-model"></span></p>
                                <p><strong>Precio:</strong> S/ <span id="modal-product-price"></span></p>
                                <p><strong>Stock:</strong> <span id="modal-product-stock"></span></p>
                                <p><strong>Descripción:</strong> <span id="modal-product-desc"></span></p>
                                <p><strong>Fecha de ingreso:</strong> <span id="modal-product-date"></span></p>
                                <p><strong>Garantía de fábrica:</strong> <span id="modal-product-warranty"></span></p>
                            </div>
                        </div>
                    </div>
                    <!-- Botón Cerrar -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fin del modal -->

    <?php
    } else {
        require 'noacceso.php';
    }

    require 'footer.php';
    ?>
    <!-- Vinculamos el script de catálogo -->
    <script src="scripts/catalogo.js"></script>
    <link rel="stylesheet" href="../public/css/catalogo.css">

<?php
}
ob_end_flush();
?>