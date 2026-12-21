<?php
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
    header("Location: login.php");
} else {
    require 'header.php';
    if ($_SESSION['id_cargo'] == 1 || $_SESSION['id_cargo'] == 2) {
?>
        <div class="content-wrapper">
            <section class="content">
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h3 class="box-title">Personalización General</h3>
                            </div>
                            <div class="box-body">
                                <form id="formPersonalizacion" enctype="multipart/form-data" style="display:flex; flex-wrap:wrap; gap:20px;">

                                    <!-- Card Header -->
                                    <div class="card" style="flex:1; min-width:300px; padding:15px; border:1px solid #ccc; border-radius:8px;">
                                        <h4>Header</h4>
                                        <div class="form-group">
                                            <label>Color 1:</label>
                                            <input type="color" id="header_color1" name="header_color1" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Color 2:</label>
                                            <input type="color" id="header_color2" name="header_color2" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Dirección:</label>
                                            <select id="header_direction" name="header_direction" class="form-control">
                                                <option value="90deg">Horizontal</option>
                                                <option value="180deg">Vertical</option>
                                                <option value="135deg">Diagonal</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Card Sidebar -->
                                    <div class="card" style="flex:1; min-width:300px; padding:15px; border:1px solid #ccc; border-radius:8px;">
                                        <h4>Sidebar</h4>
                                        <div class="form-group">
                                            <label>Fondo Hover:</label>
                                            <input type="color" id="sidebar_hover_background" name="sidebar_hover_background" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Texto Hover:</label>
                                            <input type="color" id="sidebar_hover_color" name="sidebar_hover_color" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Border Radius:</label>
                                            <input type="text" id="sidebar_border_radius" name="sidebar_border_radius" class="form-control">
                                        </div>
                                    </div>

                                    <!-- Card Tabla -->
                                    <div class="card" style="flex:1; min-width:300px; padding:15px; border:1px solid #ccc; border-radius:8px;">
                                        <h4>Tabla</h4>
                                        <div class="form-group">
                                            <label>Header Background:</label>
                                            <input type="color" id="table_header_background" name="table_header_background" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Header Texto:</label>
                                            <input type="color" id="table_header_color" name="table_header_color" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label>Texto Celdas:</label>
                                            <input type="color" id="table_text_color" name="table_text_color" class="form-control">
                                        </div>
                                    </div>

                                    <!-- Card Logo -->
                                    <!-- Card Logos -->
                                    <div class="card" style="flex:1; min-width:250px; max-width:300px; padding:15px; border:1px solid #ccc; border-radius:8px; text-align:center;">
                                        <h4>Logo Normal</h4>
                                        <img id="logoPreview" src="../../files/logo/sarcos.png" alt="Logo Normal" style="width:220px; height:60px; object-fit:contain; margin-bottom:10px; border:1px solid #ddd; border-radius:6px;">
                                        <input type="file" id="logo_normal" name="logo_normal" class="form-control" accept="image/*">

                                        <h4 style="margin-top:20px;">Logo Mini</h4>
                                        <img id="logoMiniPreview" src="../../files/logo/logo.png" alt="Logo Mini" style="width:60px; height:60px; object-fit:contain; margin-bottom:10px; border:1px solid #ddd; border-radius:6px;">
                                        <input type="file" id="logo_mini" name="logo_mini" class="form-control" accept="image/*">
                                    </div>

                                    <!-- Botón Guardar -->
                                    <div class="form-group" style="width:100%; text-align:center; margin-top:20px;">
                                        <button class="btn btn-primary" type="submit"><i class="fa fa-save"></i> Guardar</button>
                                    </div>

                                </form>

                                <!-- Previsualización -->
                                <div style="margin-top:30px;">
                                    <h4>Vista Previa</h4>
                                    <div id="headerPreview" style="width:100%; height:50px; display:flex; align-items:center; justify-content:center; color:white; font-weight:bold;">
                                        Header Preview
                                    </div>
                                    <div id="sidebarPreview" style="margin-top:10px; padding:10px; background:#eee; border-radius:5px;">
                                        <p style="margin:0;">Sidebar Hover <span style="display:inline-block; width:30px; height:30px;" id="sidebarColorBox"></span></p>
                                    </div>
                                    <table style="width:100%; margin-top:10px; border-collapse:collapse;">
                                        <thead>
                                            <tr>
                                                <th id="tableHeaderPreview">Header</th>
                                                <th id="tableHeaderPreview2">Header</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td id="tableCellPreview">Celda</td>
                                                <td id="tableCellPreview2">Celda</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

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
    <script src="scripts/personalizacion.js"></script>
<?php
}
ob_end_flush();
