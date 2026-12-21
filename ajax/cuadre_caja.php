<?php
require_once "../modelos/Cuadre_caja.php";

// Iniciamos la sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificamos si el usuario está autenticado
if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
}

$cuadre_caja = new CuadreCaja();

$id_ingreso = isset($_POST["id_ingreso"]) ? limpiarCadena($_POST["id_ingreso"]) : "";
$id_usuario = $_SESSION["id_usuario"];
$id_comprobante = isset($_POST["id_comprobante"]) ? limpiarCadena($_POST["id_comprobante"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : "";
$fecha_hora = isset($_POST["fecha_hora"]) ? limpiarCadena($_POST["fecha_hora"]) : "";
$impuesto = isset($_POST["impuesto"]) ? limpiarCadena($_POST["impuesto"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$monto_ingreso = isset($_POST["monto_ingreso"]) ? limpiarCadena($_POST["monto_ingreso"]) : "";



error_log("id_cliente recibido: " . $id_usuario);
$id_cargo = $_SESSION["id_cargo"];



switch ($_GET["op"]) {

    case 'listari':
        // Recoge filtros
        $filtroDia    = isset($_REQUEST['fecha'])  ? trim($_REQUEST['fecha'])  : "";
        $filtroSemana = isset($_REQUEST['semana']) ? trim($_REQUEST['semana']) : "";
        $filtroMes    = isset($_REQUEST['mes'])    ? trim($_REQUEST['mes'])    : "";
        $filtroAnio   = isset($_REQUEST['anio'])   ? trim($_REQUEST['anio'])   : "";
        $filtroDesde  = isset($_REQUEST['desde'])  ? trim($_REQUEST['desde'])  : "";
        $filtroHasta  = isset($_REQUEST['hasta'])  ? trim($_REQUEST['hasta'])  : "";
        $filtroTienda = isset($_REQUEST['id_tienda']) ? intval($_REQUEST['id_tienda']) : 0;

        $rspta = $cuadre_caja->listari($id_usuario, $id_cargo, $filtroDia, $filtroMes, $filtroAnio, $filtroDesde, $filtroHasta, $filtroTienda);

        $data = array();

        while ($reg = $rspta->fetch_object()) {
            // Botón para mostrar los datos generales
            $botonMostrar = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_ingreso . ')"><i class="fa fa-eye"></i></button>';

            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/ticket_pago_credito.php?id=";


            // Botón extra que se muestra solo si el tipo_ingreso es venta o servicio.
            $botonDetalle = '';
            if ($reg->tipo_ingreso == 'Venta') {
                $botonDetalle = ' <a class="btn btn-success btn-xs" href="../vistas/venta.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
            } elseif ($reg->tipo_ingreso == 'Servicio') {
                $botonDetalle = ' <a class="btn btn-primary btn-xs" href="../vistas/servicio.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
            } elseif ($reg->tipo_ingreso == 'Inicial') {
                $botonDetalle = ' <a class="btn btn-warning btn-xs" href="../vistas/credito.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
            } elseif ($reg->tipo_ingreso == 'Credito') {
                $botonDetalle = ' <a class="btn btn-danger btn-xs" href="' . $url . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
            } elseif ($reg->tipo_ingreso == 'Separado') {
                $botonDetalle = ' <a class="btn btn-info btn-xs" href="../vistas/pago_separado.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
            } elseif ($reg->tipo_ingreso == 'Penalidad') {
                $botonDetalle = ' <a class="btn btn-info btn-xs" href="../vistas/pago_penalidad.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
            }

            $data[] = array(
                "0" => '<div style="text-align:center;">' . $botonDetalle . '</div>',
                "1" => '<div style="text-align:center;">' . $reg->id_ingreso . '</div>',
                "2" => '<div style="text-align:center;">' . $reg->fecha_hora . '</div>',
                "3" => $reg->usuario,
                "4" => '<div style="text-align:center;">' . $reg->tipo_ingreso . '</div>',
                "5" => '<div style="text-align:center;">' . $reg->metodo_pago . '</div>',
                "6" => '<div style="text-align:center;">' . $reg->monto_ingreso . '</div>',
                "7" => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
                "8" => ($reg->estado == 'Activado')
                    ? '<div style="text-align:center;">' . '<span class="label bg-green">Aceptado</span>' . '</div>'
                    : '<div style="text-align:center;">' . '<span class="label bg-red">Anulado</span>' . '</div>',
            );
        }
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        echo json_encode($results);
        break;

    case 'listare':
        // Listar egresos filtrando
        $filtroDia    = isset($_REQUEST['fecha'])  ? trim($_REQUEST['fecha'])  : "";
        $filtroSemana = isset($_REQUEST['semana']) ? trim($_REQUEST['semana']) : "";
        $filtroMes    = isset($_REQUEST['mes'])    ? trim($_REQUEST['mes'])    : "";
        $filtroAnio   = isset($_REQUEST['anio'])   ? trim($_REQUEST['anio'])   : "";
        $filtroDesde  = isset($_REQUEST['desde'])  ? trim($_REQUEST['desde'])  : "";
        $filtroHasta  = isset($_REQUEST['hasta'])  ? trim($_REQUEST['hasta'])  : "";
        $filtroTienda = isset($_REQUEST['id_tienda']) ? intval($_REQUEST['id_tienda']) : 0;

        $rspta = $cuadre_caja->listare($id_usuario, $id_cargo, $filtroDia, $filtroMes, $filtroAnio, $filtroDesde, $filtroHasta, $filtroTienda);

        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => ($reg->estado == 'activo') ? '<div style="text-align:center;">' . ' <a class="btn btn-success btn-xs" href="../vistas/egreso.php?id_egreso=' . $reg->id_egreso . '" target="_blank"><i class="fa fa-eye"></i></a>' . '</div>' : '',
                "1" => '<div style="text-align:center;">' . $reg->id_egreso . '</div>',
                "2" => '<div style="text-align:center;">' . $reg->fecha . '</div>',
                "3" => $reg->usuario,
                "4" => $reg->nombre,
                "5" => '<div style="text-align:center;">' . $reg->monto_egreso . '</div>',
                "6" => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
                "7" => ($reg->estado == 'activo') ? '<div style="text-align:center;">' . '<span class="label bg-green">Aceptado</span>' . '</div>' : '<div style="text-align:center;">' . '<span class="label bg-red">Anulado</span>' . '</div>',
            );
        }
        $results = array(
            "sEcho" => 1, //info para datatables
            "iTotalRecords" => count($data), //enviamos el total de registros al datatable
            "iTotalDisplayRecords" => count($data), //enviamos el total de registros a visualizar
            "aaData" => $data
        );
        echo json_encode($results);
        break;


    case 'totales':
        header('Content-Type: application/json');


        // Recoge los parámetros y quita espacios en blanco
        $filtroDia    = isset($_REQUEST['fecha'])  ? trim($_REQUEST['fecha'])  : "";
        $filtroSemana = isset($_REQUEST['semana']) ? trim($_REQUEST['semana']) : "";
        $filtroMes    = isset($_REQUEST['mes'])    ? trim($_REQUEST['mes'])    : "";
        $filtroAnio   = isset($_REQUEST['anio'])   ? trim($_REQUEST['anio'])   : "";
        $filtroDesde  = isset($_REQUEST['desde'])  ? trim($_REQUEST['desde'])  : "";
        $filtroHasta  = isset($_REQUEST['hasta'])  ? trim($_REQUEST['hasta'])  : "";
        $filtroTienda = isset($_REQUEST['id_tienda']) ? intval($_REQUEST['id_tienda']) : 0; // entero seguro

        //file_put_contents(__DIR__ . '/debug_venta_post_aniadir.txt', print_r($_REQUEST, true));

        // Consulta para ingresos usando la columna "fecha"

        if ($id_cargo == 1 or $id_cargo == 2) {
            $sqlIngresos = "SELECT IFNULL(SUM(monto_ingreso), 0) AS totalIngresos FROM ingreso WHERE 1=1 AND  estado='Activado'";

            if ($filtroTienda > 0) {
                $sqlIngresos .= " AND id_tienda = " . $filtroTienda;
            }


            if (!empty($filtroDia)) {
                $sqlIngresos .= " AND DATE(fecha_hora) = '" . $filtroDia . "'";
            } elseif (!empty($filtroMes)) {
                $sqlIngresos .= " AND DATE_FORMAT(fecha_hora, '%Y-%m') = '" . $filtroMes . "'";
            } elseif (!empty($filtroAnio)) {
                $sqlIngresos .= " AND DATE_FORMAT(fecha_hora, '%Y') = '" . $filtroAnio . "'";
            } elseif (!empty($filtroDesde) && !empty($filtroHasta)) {
                $sqlIngresos .= " AND DATE(fecha_hora) BETWEEN '" . $filtroDesde . "' AND '" . $filtroHasta . "'";
            }

            $resIngresos = ejecutarConsultaSimpleFila($sqlIngresos);
            $totalIngresos = $resIngresos['totalIngresos'];

            // Consulta para egresos usando la columna "fecha"
            $sqlEgresos = "SELECT IFNULL(SUM(monto_egreso), 0) AS totalEgresos FROM egreso WHERE 1=1 AND estado='activo'";
            if ($filtroTienda > 0) {
                $sqlEgresos .= " AND id_tienda = " . $filtroTienda;
            }
            if (!empty($filtroDia)) {
                $sqlEgresos .= " AND DATE(fecha) = '" . $filtroDia . "'";
            } elseif (!empty($filtroMes)) {
                $sqlEgresos .= " AND DATE_FORMAT(fecha, '%Y-%m') = '" . $filtroMes . "'";
            } elseif (!empty($filtroAnio)) {
                $sqlEgresos .= " AND DATE_FORMAT(fecha, '%Y') = '" . $filtroAnio . "'";
            } elseif (!empty($filtroDesde) && !empty($filtroHasta)) {
                $sqlEgresos .= " AND DATE(fecha) BETWEEN '" . $filtroDesde . "' AND '" . $filtroHasta . "'";
            }

            $resEgresos = ejecutarConsultaSimpleFila($sqlEgresos);
            $totalEgresos = $resEgresos['totalEgresos'];

            $data = array(
                "totalIngresos" => $totalIngresos,
                "totalEgresos"  => $totalEgresos
            );
            echo json_encode($data);
            break;
        } else {
            $sqlIngresos = "SELECT IFNULL(SUM(monto_ingreso), 0) AS totalIngresos FROM ingreso WHERE estado='Activado'";
            if ($filtroTienda > 0) {
                $sqlIngresos .= " AND id_tienda = " . $filtroTienda;
            }
            if (!empty($filtroDia)) {
                $sqlIngresos .= " AND DATE(fecha_hora) = '" . $filtroDia . "' AND id_usuario='$id_usuario'";
            } elseif (!empty($filtroMes)) {
                $sqlIngresos .= " AND DATE_FORMAT(fecha_hora, '%Y-%m') = '" . $filtroMes . "' AND id_usuario='$id_usuario'";
            } elseif (!empty($filtroAnio)) {
                $sqlIngresos .= " AND DATE_FORMAT(fecha_hora, '%Y') = '" . $filtroAnio . "' AND id_usuario='$id_usuario'";
            } elseif (!empty($filtroDesde) && !empty($filtroHasta)) {
                $sqlIngresos .= " AND DATE(fecha_hora) BETWEEN '" . $filtroDesde . "' AND '" . $filtroHasta . "' AND id_usuario='$id_usuario'";
            }

            $resIngresos = ejecutarConsultaSimpleFila($sqlIngresos);
            $totalIngresos = $resIngresos['totalIngresos'];

            // Consulta para egresos usando la columna "fecha"
            $sqlEgresos = "SELECT IFNULL(SUM(monto_egreso), 0) AS totalEgresos FROM egreso WHERE estado='activo'";
            if (!empty($filtroDia)) {
                $sqlEgresos .= " AND DATE(fecha) = '" . $filtroDia . "' AND id_usuario='$id_usuario'";
            } elseif (!empty($filtroMes)) {
                $sqlEgresos .= " AND DATE_FORMAT(fecha, '%Y-%m') = '" . $filtroMes . "' AND id_usuario='$id_usuario'";
            } elseif (!empty($filtroAnio)) {
                $sqlEgresos .= " AND DATE_FORMAT(fecha, '%Y') = '" . $filtroAnio . "' AND id_usuario='$id_usuario'";
            } elseif (!empty($filtroDesde) && !empty($filtroHasta)) {
                $sqlEgresos .= " AND DATE(fecha) BETWEEN '" . $filtroDesde . "' AND '" . $filtroHasta . "' AND id_usuario='$id_usuario'";
            }

            $resEgresos = ejecutarConsultaSimpleFila($sqlEgresos);
            $totalEgresos = $resEgresos['totalEgresos'];

            $data = array(
                "totalIngresos" => $totalIngresos,
                "totalEgresos"  => $totalEgresos
            );
            echo json_encode($data);
            break;
        }

    case 'mostrar':
        $rspta = $cuadre_caja->mostrare($id_ingreso);
        echo json_encode($rspta);
        break;

    case 'selectUsuario':
        require_once "../modelos/Usuario.php";
        $usuario = new Usuario();

        $rspta = $usuario->listar();

        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_usuario . '>' . $reg->nombre . '</option>';
        }
        break;

    case 'selectMetodoPago':
        require_once "../modelos/MetodoPago.php";
        $metodo_pago = new MetodoPago();

        $rspta = $metodo_pago->listar();

        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_metodo_pago . '>' . $reg->nombre . '</option>';
        }
        break;
}
