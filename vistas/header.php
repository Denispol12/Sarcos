<?php
if (strlen(session_id()) < 1)
    session_start();

// Asegúrate de incluir la conexión (si no se ha incluido ya)
require_once "../config/Conexion.php";
$id_usuario = $_SESSION['id_usuario'];
$sql = "SELECT id_cargo, imagen, nombre FROM usuario WHERE id_usuario = '$id_usuario' LIMIT 1";
$result = $conexion->query($sql);

// Asignar valores de la sesión
// $nombre_usuario = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : "Usuario Desconocido";
// $imagen_usuario = (isset($_SESSION['imagen']) && !empty($_SESSION['imagen'])) ? $_SESSION['imagen'] : "default.png";
if ($result && $row = $result->fetch_assoc()) {
    $nombre_usuario = $row['nombre'];
    $imagen_usuario = $row['imagen'];
}


if (!isset($_SESSION['id_cargo']) || empty($_SESSION['id_cargo'])) {
    error_log("id_cargo no está definido en la sesión.");
    echo "<script>console.log('id_cargo no definido en sesión');</script>";
    // Opcional: Si tienes el id_usuario, puedes intentar obtener el id_cargo desde la BD
    if (isset($_SESSION['id_usuario'])) {
        require_once "../config/Conexion.php";
        $id_usuario = $_SESSION['id_usuario'];
        $sql = "SELECT id_cargo, imagen FROM usuario WHERE id_usuario = '$id_usuario' LIMIT 1";
        $result = $conexion->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $_SESSION['id_cargo'] = $row['id_cargo'];
            $imagen_usuario = $row['imagen'];
        }
    }
}

// Inicialmente cargo el id_cargo, pero luego obtengo su nombre:
$cargo_usuario = "Cargo no asignado";
if (isset($_SESSION['id_cargo']) && !empty($_SESSION['id_cargo'])) {
    $id_cargo = $_SESSION['id_cargo'];
    $sqlCargo = "SELECT nombre FROM cargo WHERE id_cargo = '$id_cargo' LIMIT 1";
    $resultCargo = $conexion->query($sqlCargo);
    if ($resultCargo && $rowCargo = $resultCargo->fetch_assoc()) {
        $cargo_usuario = $rowCargo['nombre'];
    }
}

// Si la sesión está iniciada y el usuario tiene acceso...
require_once '../modelos/Cliente.php';
require_once '../modelos/Pago_credito.php';

$cliente = new Cliente();
$pagoCredito = new PagoCredito();
// Actualiza los estados de los clientes según sus cuotas vencidas.
$cliente->actualizarEstadosClientes();
$pagoCredito->actualizarEstadoCreditoAtrasado();

// Establecer la zona horaria
date_default_timezone_set('America/Lima');
// Obtener la hora actual en formato 24h
$hour = date('H');
// Variables iniciales
$gradientClass = '';
$themeClass = '';
// Determinar el gradiente y tema según la hora
if ($hour >= 5 && $hour < 12) {
    $gradientClass = "morning-gradient";
    $themeClass = "morning-theme";
} elseif ($hour >= 12 && $hour < 18) {
    $gradientClass = "afternoon-gradient";
    $themeClass = "afternoon-theme";
} else {
    $gradientClass = "night-gradient";
    $themeClass = "night-theme";
}

?>

<?php include 'ventana_frase.php'; ?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="../public/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="../public/css/font-awesome.min.css">
    <link rel="icon" href="../files/logo/logo.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="../files/logo/logo.ico">

    <link rel="stylesheet" href="../public/css/AdminLTE.min.css">
    <link rel="stylesheet" href="../public/css/_all-skins.min.css">
    <!-- CSS personalizado -->
    <link rel="stylesheet" href="../public/css/styles.css">
    <link rel="stylesheet" href="../public/dist/css/AdminLTE.css">

    <!-- Morris chart --><!-- Daterange picker -->
    <link rel="stylesheet" href="img/apple-touch-ico.png">
    <link rel="stylesheet" href="img/favicon.ico">
    <!-- DATATABLES-->
    <link rel="stylesheet" href="../public/datatables/jquery.dataTables.min.css">
    <link rel="stylesheet" href="../public/datatables/buttons.dataTables.min.css">
    <link rel="stylesheet" href="../public/datatables/responsive.dataTables.min.css">
    <link rel="stylesheet" href="../public/css/bootstrap-select.min.css">
    <link rel="stylesheet" href="../public/css/font-awesome.css">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* 1. RESET Y CONFIGURACIÓN BASE */
        html,
        body {
            height: 100%;
            overflow: hidden !important;
        }

        /* 2. WRAPPER PRINCIPAL */
        .wrapper {
            height: 100vh !important;
            overflow: hidden !important;
            position: relative !important;
        }

        /* 3. HEADER FIJO */
        .header-branding {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 60px;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 15px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 
                        0 1px 2px rgba(0, 0, 0, 0.24);
        }

        .morning-gradient {
            background: linear-gradient(85deg, #3cd6e7 10%, #12f39a 100%);
        }

        .afternoon-gradient {
            background: linear-gradient(85deg, #e74c3c 10%, #f39c12 100%);
        }

        .night-gradient {
            background: linear-gradient(85deg, #127df3 10%, #8c3ce7 100%);
        }

        .main-header {
            position: fixed !important;
            width: 100% !important;
            top: 0 !important;
            left: 0 !important;
            z-index: 1030 !important;
        }

        /* 4. SIDEBAR FIJO */
        .main-sidebar {
            position: fixed !important;
            top: 51px !important;
            left: 0 !important;
            height: calc(100vh - 50px) !important;
            width: 230px !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            z-index: 1020 !important;
            transition: transform 0.3s ease-in-out, width 0.3s ease-in-out !important;
        }

        /* 5. CONTENT WRAPPER SCROLLEABLE */
        .content-wrapper {
            margin-left: 230px !important;
            margin-top: 50px !important;
            height: calc(100vh - 50px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            transition: margin-left 0.3s ease-in-out !important;
            background-color: #ecf0f5 !important;
        }

        /* 6. SCROLLBAR DEL SIDEBAR */
        .main-sidebar::-webkit-scrollbar {
            width: 6px !important;
        }

        .main-sidebar::-webkit-scrollbar-track {
            background: #1a2226 !important;
        }

        .main-sidebar::-webkit-scrollbar-thumb {
            background: #4b545c !important;
            border-radius: 3px !important;
        }

        .main-sidebar::-webkit-scrollbar-thumb:hover {
            background: #5a656f !important;
        }

        /* 7. SCROLLBAR DEL CONTENT */
        .content-wrapper::-webkit-scrollbar {
            width: 10px !important;
        }

        .content-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1 !important;
        }

        .content-wrapper::-webkit-scrollbar-thumb {
            background: #888 !important;
            border-radius: 5px !important;
        }

        .content-wrapper::-webkit-scrollbar-thumb:hover {
            background: #555 !important;
        }

        /* 8. SIDEBAR COLAPSADO */
        .sidebar-collapse .main-sidebar {
            transform: translate(-230px, 0) !important;
        }

        .sidebar-collapse .content-wrapper {
            margin-left: 0 !important;
        }

        /* 9. RESPONSIVE MÓVILES */
        @media (max-width: 767px) {
            .main-sidebar {
                transform: translate(-230px, 0) !important;
            }

            .sidebar-open .main-sidebar {
                transform: translate(0, 0) !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
            }
        }

        /* 10. SIDEBAR MINI */
        .sidebar-mini.sidebar-collapse .main-sidebar {
            width: 50px !important;
            transform: translate(0, 0) !important;
        }

        .sidebar-mini.sidebar-collapse .content-wrapper {
            margin-left: 50px !important;
        }

        /* 11. AJUSTES PARA EL CONTENIDO */
        .content {
            padding: 20px !important;
            min-height: calc(100vh - 100px) !important;
        }

        /* 12. FIX PARA EL DROPDOWN DEL USUARIO */
        .header-branding .dropdown-menu {
            position: absolute !important;
            top: 100% !important;
            right: 0 !important;
            margin-top: 5px !important;
        }

        /* 13. ESTILOS EXISTENTES DEL LOGO */
        .logo .logo-mini {
            display: none !important;
        }

        .logo .logo-lg {
            display: flex !important;
            align-items: center;
        }

        /* CONFIGURACION DE COLORES PARA CONFIGURACION ACORDE A LA EMPRESA */
        /* .skin-blue .sidebar-menu>li:hover>a,
        .skin-blue .sidebar-menu>li.active>a,
        .skin-blue .sidebar-menu>li.menu-open>a {
            color: #f1e8ffff;
            background: #F52718;
            border-radius: 15px;
            margin-top: 1px;
            margin-bottom: 1px;
        }

        .table thead {
            background-color: #F52718;
            color: #ffffffff;
        }

        .table tbody td {
            padding: 12px 15px;
            border: 1px solid #eee;
            color: var(--text-color);
        } */

        @media (max-width: 768px) {
            .logo .logo-mini {
                display: flex !important;
                align-items: center;
            }

            .logo .logo-lg {
                display: none !important;
            }
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini <?php echo $themeClass; ?>">

    <div class="header-branding <?php echo $gradientClass; ?>">
        <div style="display: flex; align-items: center; gap: 15px;">
            <!-- Botón de menú -->
            <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"
                style="font-size: 28px; color: #fff; margin-left: 20px;">
                <i class="fa fa-bars"></i>
            </a>

            <!-- Logo -->
            <a href="escritorio.php" class="logo" style="display: flex; align-items: center;">
                <span class="logo-mini">
                    <img src="../../files/logo/logo.png" alt="Mini Logo" width="60" height="60">
                </span>
                <span class="logo-lg" style="margin-left: 10px;">
                    <img src="../../files/logo/sarcos.png" alt="Logo" width="220" height="60px">
                </span>
            </a>
        </div>

        <!-- PERFIL a la derecha -->
        <div class="user-menu dropdown" style="position: relative; margin-right: 10px">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown"
                style="display: flex; align-items: center; gap: 10px; text-decoration: none;">
                <div style="display: flex; flex-direction: column; text-align: right;">
                    <p style="margin: 0; font-size: 18px; font-weight: bold; color: white"><?php echo $nombre_usuario; ?></p>
                    <small style="color: #eee; font-size: 14px;"><?php echo $cargo_usuario; ?></small>
                </div>
                <img src="../files/usuarios/<?php echo $imagen_usuario; ?>" class="user-image" alt="User Image"
                    style="width: 40px; height: 40px; border-radius: 50%;" onerror="this.src='../files/usuarios/default.png'">
            </a>

            <!-- MENÚ DESPLEGABLE -->
            <ul class="dropdown-menu"
                style="position: absolute; top: 111%; right: 0; transform: translateX(-30px); width: 205px; border-radius: 8px; padding: 10px; background: white;">
                <!-- Cabecera con imagen y nombre -->
                <li class="user-header" style="display: flex; align-items: center; padding: 10px; border-bottom: 1px solid #000000;">
                    <img style="width: 50px; height: 50px; border-radius: 50%;" src="../files/usuarios/<?php echo $imagen_usuario; ?>" alt="User Image" onerror="this.src='../files/usuarios/default.png'">
                    <div style="display: flex; flex-direction: column;">
                        <p style="margin: 0; font-size: 18px; font-weight: bold;"><?php echo $nombre_usuario; ?></p>
                        <small style="color: gray; font-size: 14px;"><?php echo $cargo_usuario; ?></small>
                    </div>
                </li>
                <!-- Botón de perfil -->
                <li style="border-bottom: 1px solid #f4f4f4;">
                    <a href="perfil.php" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: #333; text-decoration: none;">
                        <i class="fa fa-user"></i> <span>Mi Perfil</span>
                    </a>
                </li>
                <!-- Botón de logout -->
                <li>
                    <a href="../ajax/usuario.php?op=salir" style="display: flex; align-items: center; gap: 10px; padding: 10px; color: red; text-decoration: none;">
                        <i class="fa fa-sign-out-alt"></i> <span>Salir</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="wrapper">
        <header class="main-header">
            <!-- Header vacío ya que el contenido está en header-branding -->
        </header>
        <!-- Left side column. contains the logo and sidebar -->
        <aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar">
                <!-- Sidebar user panel -->
                <ul class="sidebar-menu" data-widget="tree">
                    <?php
                    if ($_SESSION['escritorio'] == 1) {
                        echo ' <li><a href="escritorio.php"><i class="fa  fa-dashboard (alias)"></i> <span>Escritorio</span></a></li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['escritorio'] == 1) {
                        echo ' <li><a href="agenda.php"><i class="fa  fa-calendar (alias)"></i> <span>Agenda</span></a></li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['escritorio'] == 1) {
                        echo ' <li><a href="catalogo.php"><i class="fa  fa-book (alias)"></i> <span>Catalogo</span></a></li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['escritorio'] == 1) {
                        echo ' <li><a href="simulador.php"><i class="fa  fa-calculator (alias)"></i> <span>Simulador</span></a></li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['clientes'] == 1) {
                        echo ' <li><a href="cliente.php"><i class="fa  fa-user (alias)"></i> <span>Clientes</span></a></li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['almacen'] == 1) {
                        echo ' <li class="treeview">
                    <a href="#">
                        <i class="fa fa-laptop"></i> <span>Almacen</span>
                        <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="articulo.php"><i class="fa fa-circle-o"></i> Articulos</a></li>
                        <li><a href="stock.php"><i class="fa fa-circle-o"></i> Stock</a></li>
                        <li><a href="categoria.php"><i class="fa fa-circle-o"></i> Categorias</a></li>
                        <li><a href="marca.php"><i class="fa fa-circle-o"></i> Marcas</a></li>
                        <li><a href="articulo_descuentos.php"><i class="fa fa-circle-o"></i> Descuentos</a></li>
                    </ul>
                    </li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['almacen'] == 1) {
                        echo ' <li class="treeview">
                    <a href="#">
                        <i class="fa fa-file-text-o"></i> <span>Reporte Articulos</span>
                        <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="reporte_ventas.php"><i class="fa fa-circle-o"></i> Articulos vendidos</a></li>
                        <li><a href="reporte_creditos.php"><i class="fa fa-circle-o"></i> Articulos en credito</a></li>
                        <li><a href="reporte_separados.php"><i class="fa fa-circle-o"></i> Articulos separados</a></li>
                        <li><a href="articulo_garantia.php"><i class="fa fa-circle-o"></i> Articulos en garantia</a></li>
                    </ul>
                    </li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['ventas'] == 1) {
                        echo '<li class="treeview">
                    <a href="#">
                        <i class="fa fa-shopping-cart"></i> <span>Ventas</span>
                        <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="nueva_venta.php"><i class="fa fa-circle-o"></i> Nueva venta</a></li>
                        <li><a href="venta.php"><i class="fa fa-circle-o"></i> Ventas</a></li>
                        <li><a href="servicio.php"><i class="fa fa-circle-o"></i> Servicios</a></li>
                        <li><a href="separado.php"><i class="fa fa-circle-o"></i> Separados</a></li>
                        <li><a href="plan_separado.php"><i class="fa fa-circle-o"></i> Plan Separados</a></li>
                    </ul>
                    </li>';
                    }
                    ?>



                    <?php
                    if ($_SESSION['admin_clientes'] == 1) {
                        echo '<li class="treeview">
                    <a href="#">
                        <i class="fa fa-user"></i> <span>Admin Clientes</span>
                        <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="consulta_api.php"><i class="fa fa-circle-o"></i> Consulta clientes</a></li>

                    </ul>
                    </li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['caja'] == 1) {
                        echo '<li class="treeview">
                        <a href="#">
                            <i class="fa fa-money"></i> <span>Caja</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="cuadre_caja.php"><i class="fa fa-circle-o"></i> Cuadre de caja</a></li>
                            <li><a href="ingreso.php"><i class="fa fa-circle-o"></i> Ingreso</a></li>
                            <li><a href="egreso.php"><i class="fa fa-circle-o"></i> Egreso</a></li>
                        </ul>
                    </li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['cobranza'] == 1) {
                        echo '<li class="treeview">
                        <a href="#">
                            <i class="fa fa-dollar"></i> <span>Cobranza</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="pago_credito.php"><i class="fa fa-circle-o"></i> Pago de Créditos</a></li>
                            <li><a href="pago_separado.php"><i class="fa fa-circle-o"></i> Pago de Separados</a></li>
                            <li><a href="pago_adelantado.php"><i class="fa fa-circle-o"></i> Pago adelantado</a></li>
                            <li><a href="pago_penalidades.php"><i class="fa fa-circle-o"></i> Pago penalidades</a></li>
                            <li><a href="reporte_pago_credito.php"><i class="fa fa-circle-o"></i> Rep. de pagos de crédito</a></li>

                        </ul>
                    </li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['creditos'] == 1) {
                        echo '<li class="treeview">
                        <a href="#">
                            <i class="fa fa-credit-card"></i> <span>Créditos</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="credito.php"><i class="fa fa-circle-o"></i> Créditos</a></li>
                            <li><a href="plan_pago.php"><i class="fa fa-circle-o"></i> Planes de pago</a></li>
                            <li><a href="morosos.php"><i class="fa fa-circle-o"></i> Lista de mora</a></li>
                            <li><a href="atrasos.php"><i class="fa fa-circle-o"></i> Lista de atrasos</a></li>
                        </ul>
                    </li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['creditos'] == 1) {
                        echo '<li class="treeview">
                        <a href="#">
                            <i class="fa fa-credit-card"></i> <span>Boletas y/o Facturas</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="venta_registrar.php"><i class="fa fa-circle-o"></i> Ventas</a></li>
                            <li><a href="separado_registrar.php"><i class="fa fa-circle-o"></i> Separados</a></li>
                            <li><a href="credito_registrar.php"><i class="fa fa-circle-o"></i> Créditos</a></li>
                        </ul>
                    </li>';
                    }
                    ?>

                    <?php
                    if ($_SESSION['acceso'] == 1) {
                        echo '  <li class="treeview">
                    <a href="#">
                        <i class="fa fa-folder"></i> <span>Acceso</span>
                        <span class="pull-right-container">
                        <i class="fa fa-angle-left pull-right"></i>
                        </span>
                    </a>
                    <ul class="treeview-menu">
                        <li><a href="usuario.php"><i class="fa fa-circle-o"></i> Usuarios</a></li>
                        <li><a href="tienda.php"><i class="fa fa-circle-o"></i> Tiendas</a></li>
                        <li><a href="permiso.php"><i class="fa fa-circle-o"></i> Permisos</a></li>
                    </ul>
                    </li>';
                    }
                    ?>
                </ul>
            </section>
            <!-- /.sidebar -->
        </aside>

        <script>
            // Guardar el último enlace clickeado
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.addEventListener('click', () => {
                    localStorage.setItem('menuActivo', link.getAttribute('href'));
                }); 
            });

            // Restaurar cuando carga la página
            window.addEventListener('DOMContentLoaded', () => {
                let menuActivo = localStorage.getItem('menuActivo');
                if (menuActivo) {
                    let link = document.querySelector(`.sidebar-menu a[href="${menuActivo}"]`);
                    if (link) {
                        link.parentElement.classList.add('active');
                        let tree = link.closest('.treeview');
                        if (tree) {
                            tree.classList.add('menu-open');
                            tree.querySelector('.treeview-menu').style.display = 'block';
                        }
                    }
                }
            });

            // Quitar selección al salir del sidebar
            document.querySelector('.main-sidebar').addEventListener('mouseleave', () => {
                document.querySelectorAll('.sidebar-menu li').forEach(li => {
                    li.classList.remove('active');
                });

            });
        </script>