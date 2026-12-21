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

$id_usuario = $_SESSION["id_usuario"];


error_log("id_cliente recibido: " . $id_usuario);


switch ($_GET["op"]) {

    case 'totales':
        header('Content-Type: application/json');

        // Consulta para ingresos solo del mes actual
        $sqlIngresos = "SELECT IFNULL(SUM(monto_ingreso), 0) AS totalIngresos 
                        FROM ingreso 
                        WHERE estado='Activado' 
                          AND DATE_FORMAT(fecha_hora, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
        $resIngresos = ejecutarConsultaSimpleFila($sqlIngresos);
        $totalIngresos = $resIngresos['totalIngresos'];

        // Consulta para egresos solo del mes actual
        $sqlEgresos = "SELECT IFNULL(SUM(monto_egreso), 0) AS totalEgresos 
                       FROM egreso 
                       WHERE estado='activo' 
                         AND DATE_FORMAT(fecha, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
        $resEgresos = ejecutarConsultaSimpleFila($sqlEgresos);
        $totalEgresos = $resEgresos['totalEgresos'];

        // Consulta para obtener el total de ventas del mes actual
        $sqlVentas = "SELECT IFNULL(SUM(monto_ingreso), 0) AS totalVentas 
                    FROM ingreso 
                    WHERE DATE_FORMAT(fecha_hora, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m') AND tipo_ingreso='Venta' AND estado='Activado'";
        $resVentas = ejecutarConsultaSimpleFila($sqlVentas);
        $totalVentas = $resVentas['totalVentas'];

        // Consulta para obtener el total de servicios del mes actual
        $sqlServicios = "SELECT IFNULL(SUM(monto_ingreso), 0) AS serviciosTotales 
                        FROM ingreso 
                        WHERE DATE_FORMAT(fecha_hora, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m') AND tipo_ingreso='Servicio' AND estado='Activado'";
        $resServicios = ejecutarConsultaSimpleFila($sqlServicios);
        $totalServicios = $resServicios['serviciosTotales'];

        // Consulta para obtener el total de Creditos del mes actual
        $sqlCreditos = "SELECT IFNULL(SUM(monto_ingreso), 0) AS creditosTotales 
                        FROM ingreso 
                        WHERE DATE_FORMAT(fecha_hora, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m') AND tipo_ingreso='Credito' AND estado='Activado'";
        $resCreditos = ejecutarConsultaSimpleFila($sqlCreditos);
        $totalCreditos = $resCreditos['creditosTotales'];

        // Consulta para obtener el total de Iniciales del mes actual
        $sqlIniciales = "SELECT IFNULL(SUM(monto_ingreso), 0) AS inicialesTotales 
                        FROM ingreso 
                        WHERE DATE_FORMAT(fecha_hora, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m') AND tipo_ingreso='Inicial' AND estado='Activado'";
        $resIniciales = ejecutarConsultaSimpleFila($sqlIniciales);
        $totalIniciales = $resIniciales['inicialesTotales'];

        // Consulta para obtener el total de Iniciales del mes actual
        $sqlSeparados = "SELECT IFNULL(SUM(monto_ingreso), 0) AS inicialesSeparados 
                FROM ingreso 
                WHERE DATE_FORMAT(fecha_hora, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m') AND tipo_ingreso='Separado' AND estado = 'Activado'";
        $resSeparados = ejecutarConsultaSimpleFila($sqlSeparados);
        $totalSeparados = $resSeparados['inicialesSeparados'];

        $data = array(
            "totalIngresos"   => $totalIngresos,
            "totalEgresos"    => $totalEgresos,
            "totalVentas"     => $totalVentas,
            "totalServicios"  => $totalServicios,
            "totalCreditos"   => $totalCreditos,
            "totalIniciales"  => $totalIniciales,
            "totalSeparados"  => $totalSeparados
        );

        // Limpia el buffer para asegurarse de que no hay salida previa
        if (ob_get_length()) {
            ob_clean();
        }
        echo json_encode($data);
        break;

    case 'creditos':
        header('Content-Type: application/json');

        // Créditos activos (estado = 1)
        $sqlActivos = "SELECT COUNT(*) AS creditosActivos 
                   FROM credito 
                   WHERE id_estado_credito = 1";
        $resActivos = ejecutarConsultaSimpleFila($sqlActivos);
        $creditosActivos = $resActivos['creditosActivos'];

        // Créditos atrasados (estado = 3)
        $sqlAtrasados = "SELECT COUNT(*) AS creditosAtrasados 
                     FROM credito 
                     WHERE id_estado_credito = 3";
        $resAtrasados = ejecutarConsultaSimpleFila($sqlAtrasados);
        $creditosAtrasados = $resAtrasados['creditosAtrasados'];

        // Créditos excedidos (estado = 5)
        $sqlExcedidos = "SELECT COUNT(*) AS creditosExcedidos 
                     FROM credito 
                     WHERE id_estado_credito = 5";
        $resExcedidos = ejecutarConsultaSimpleFila($sqlExcedidos);
        $creditosExcedidos = $resExcedidos['creditosExcedidos'];

        // Monto deuda de créditos atrasados
        $sqlMontoAtrasados = "SELECT IFNULL(SUM(monto_deuda_restante), 0) AS montoAtrasados 
                          FROM credito 
                          WHERE id_estado_credito = 3";
        $resMontoAtrasados = ejecutarConsultaSimpleFila($sqlMontoAtrasados);
        $montoAtrasados = $resMontoAtrasados['montoAtrasados'];

        // Monto deuda de créditos excedidos
        $sqlMontoExcedidos = "SELECT IFNULL(SUM(monto_deuda_restante), 0) AS montoExcedidos 
                          FROM credito 
                          WHERE id_estado_credito = 5";
        $resMontoExcedidos = ejecutarConsultaSimpleFila($sqlMontoExcedidos);
        $montoExcedidos = $resMontoExcedidos['montoExcedidos'];

        $data = array(
            "creditosActivos"   => $creditosActivos,
            "creditosAtrasados" => $creditosAtrasados,
            "creditosExcedidos" => $creditosExcedidos,
            "montoAtrasados"    => $montoAtrasados,
            "montoExcedidos"    => $montoExcedidos
        );

        if (ob_get_length()) {
            ob_clean();
        }
        echo json_encode($data);
        break;

    case 'agenda':
        header('Content-Type: application/json');

        $sql = "SELECT id, titulo, fecha, estado 
            FROM agenda 
            WHERE estado IN (1, 3)
            ORDER BY fecha ASC"; // Ordenado por fecha

        $rspta = ejecutarConsulta($sql);

        $data = [];
        while ($reg = $rspta->fetch_object()) {
            $data[] = [
                "id"     => $reg->id,
                "titulo" => $reg->titulo,
                "fecha"  => date('d/m/Y', strtotime($reg->fecha)),
                "estado" => $reg->estado
            ];
        }

        if (ob_get_length()) {
            ob_clean();
        }
        echo json_encode($data);
        break;

    case 'garantia':
        header('Content-Type: application/json');

        $sql = "SELECT id_garantia, descripcion, fecha_ingreso, estado 
            FROM garantia 
            WHERE estado IN ('pendiente','en_proceso')
            ORDER BY fecha_ingreso ASC"; // Ordenado por fecha

        $rspta = ejecutarConsulta($sql);

        $data = [];
        while ($reg = $rspta->fetch_object()) {
            $data[] = [
                "id_garantia"     => $reg->id_garantia,
                "descripcion" => $reg->descripcion,
                "fecha_ingreso"  => date('d/m/Y', strtotime($reg->fecha_ingreso)),
                "estado" => $reg->estado
            ];
        }

        if (ob_get_length()) {
            ob_clean();
        }
        echo json_encode($data);
        break;


    case 'ventasUsuarioMes':
        header('Content-Type: application/json');

        // Consulta: suma total de ventas por usuario para el mes actual
        $sql = "SELECT 
                u.nombre AS nombre_usuario, 
                SUM(i.monto_ingreso) AS total_ventas 
                FROM ingreso i
                INNER JOIN usuario u ON i.id_usuario = u.id_usuario
                WHERE DATE_FORMAT(i.fecha_hora, '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m') AND i.estado='Activado'
                GROUP BY i.id_usuario";

        $result = ejecutarConsulta($sql);
        $data = array();
        while ($row = $result->fetch_object()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;

    case 'topcategoriasdinamico':

        // Opcional: activar debug temporal si necesitas ver errores SQL
        error_reporting(E_ALL);
        ini_set('display_errors', 1);

        $tipo  = $_POST['tipo']  ?? null;
        $dia   = $_POST['dia']   ?? null;    // formato: YYYY-MM-DD
        $mes   = $_POST['mes']   ?? null;    // formato: YYYY-MM
        $anio  = $_POST['anio']  ?? null;    // formato: YYYY
        $desde = $_POST['desde'] ?? null;    // formato: YYYY-MM-DD
        $hasta = $_POST['hasta'] ?? null;    // formato: YYYY-MM-DD

        // Si no envían tipo, asumimos mes actual
        if (!$tipo) {
            $tipo = 'mes';
            $mes = date('Y-m');
        }

        // Validaciones básicas
        if ($tipo === 'mes' && !preg_match('/^\d{4}-\d{2}$/', $mes)) {
            echo json_encode([]);
            break;
        }
        if ($tipo === 'dia' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dia)) {
            echo json_encode([]);
            break;
        }
        if ($tipo === 'rango' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $desde) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $hasta))) {
            echo json_encode([]);
            break;
        }
        if ($tipo === 'anio' && !preg_match('/^\d{4}$/', $anio)) {
            echo json_encode([]);
            break;
        }

        // Construir condición según tipo
        $condicion = "";
        if ($tipo === 'mes') {
            list($y, $m) = explode('-', $mes);
            $y = (int)$y;
            $m = (int)$m;
            $condicion = "mes = $m AND anio = $y";
        } elseif ($tipo === 'anio') {
            $y = (int)$anio;
            $condicion = "anio = $y";
        } elseif ($tipo === 'dia') {
            // usamos DATE(fecha) para comparar
            $condicion = "DATE(fecha) = '$dia'";
        } elseif ($tipo === 'rango') {
            $condicion = "DATE(fecha) BETWEEN '$desde' AND '$hasta'";
        } else {
            // fallback: mes actual
            $condicion = "mes = " . (int)date('m') . " AND anio = " . (int)date('Y');
        }

        // Consulta: mantiene la estructura que pediste (mes/anio en subconsultas)
        $sql = "
            SELECT 
                categoria,
                SUM(total) AS total_vendido
            FROM (

                -- Ventas normales
                SELECT 
                    ct.nombre AS categoria,
                    dv.cantidad AS total,
                    v.fecha_hora AS fecha,
                    MONTH(v.fecha_hora) AS mes,
                    YEAR(v.fecha_hora) AS anio
                FROM detalle_venta dv
                INNER JOIN articulo a ON dv.id_articulo = a.id_articulo
                INNER JOIN categoria ct ON a.id_categoria = ct.id_categoria
                INNER JOIN venta v ON dv.id_venta = v.id_venta

                UNION ALL

                -- Créditos
                SELECT 
                    ct.nombre AS categoria,
                    dc.cantidad AS total,
                    c.fecha_inicio AS fecha,
                    MONTH(c.fecha_inicio) AS mes,
                    YEAR(c.fecha_inicio) AS anio
                FROM detalle_credito dc
                INNER JOIN articulo a ON dc.id_articulo = a.id_articulo
                INNER JOIN categoria ct ON a.id_categoria = ct.id_categoria
                INNER JOIN credito c ON dc.id_credito = c.id_credito

                UNION ALL

                -- Separados despachados
                SELECT 
                    ct.nombre AS categoria,
                    ds.cantidad AS total,
                    s.fecha_inicio AS fecha,
                    MONTH(s.fecha_inicio) AS mes,
                    YEAR(s.fecha_inicio) AS anio
                FROM detalle_separado ds
                INNER JOIN articulo a ON ds.id_articulo = a.id_articulo
                INNER JOIN categoria ct ON a.id_categoria = ct.id_categoria
                INNER JOIN separado s ON ds.id_separado = s.id_separado
                WHERE ds.despachado = '1'

            ) AS todos

            WHERE $condicion

            GROUP BY categoria
            ORDER BY total_vendido DESC
            LIMIT 10
        ";

        // Ejecutar la consulta
        $rspta = ejecutarConsulta($sql);

        // Si la consulta falló, devolver array vacío para evitar error JSON en frontend
        if (!$rspta) {
            echo json_encode([]);
            break;
        }

        $data = [];
        while ($reg = $rspta->fetch_object()) {
            $data[] = $reg;
        }

        echo json_encode($data);

    break;

}
