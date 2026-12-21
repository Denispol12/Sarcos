<?php
require_once "../modelos/Reporte.php";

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

$reporte = new Reporte();


switch ($_GET["op"]) {

    case 'listarVentas':
        $rspta = $reporte->listarVendidos();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => $reg->id_venta,
                "1" => $reg->fecha_hora,
                "2" => $reg->cliente,
                "3" => $reg->nombre,
                "4" => $reg->marca . ' ' . $reg->modelo,
                "5" => $reg->cantidad,
                "6" => $reg->precio_venta,
                "7" => $reg->descuento,
                "8" => $reg->subtotal,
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

    case 'listarCreditos':
        $rspta = $reporte->listarCreditos();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => $reg->id_credito,
                "1" => $reg->fecha_inicio,
                "2" => $reg->cliente,
                "3" => $reg->nombre,
                "4" => $reg->marca . ' ' . $reg->modelo,
                "5" => $reg->cantidad,
                "6" => $reg->monto_total,
                "7" => $reg->descuento,
                "8" => $reg->subtotal,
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

    case 'listarSeparados':
        $rspta = $reporte->listarSeparados();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => $reg->id_separado,
                "1" => $reg->fecha_inicio,
                "2" => $reg->cliente,
                "3" => $reg->nombre,
                "4" => $reg->marca . ' ' . $reg->modelo,
                "5" => $reg->cantidad,
                "6" => $reg->monto_total,
                "7" => $reg->descuento,
                "8" => $reg->subtotal,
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
}
