<?php
require_once "../modelos/Pago_separado.php";
require_once "../modelos/Cliente.php";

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

$pago_separado = new PagoSeparado();
$clienteModel  = new Cliente();


$id_separado   = isset($_POST["id_separado"]) ? limpiarCadena($_POST["id_separado"]) : "";
$fecha     = isset($_POST["fecha"]) ? limpiarCadena($_POST["fecha"]) : "";
$monto_pago     = isset($_POST["monto_pago"]) ? limpiarCadena($_POST["monto_pago"]) : 0;
$id_usuario     = isset($_POST["id_usuario"]) ? limpiarCadena($_POST["id_usuario"]) : $_SESSION["id_usuario"];
$id_separado = isset($_POST["id_separado"]) ? limpiarCadena($_POST["id_separado"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : 1;
$id_tienda1       = isset($_POST["id_tienda1"]) ? limpiarCadena($_POST["id_tienda1"]) : 1;
$num_comprobante = isset($_POST["num_comprobante"]) ? limpiarCadena($_POST["num_comprobante"]) : "";


switch ($_GET["op"]) {

    // 1) Listar todos los pagos (DataTable principal)
    case 'listar':
        $rspta = $pago_separado->listar();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/ticket_pago_separado.php?id=";

            $data[] = array(
                "0" => '<div style="text-align:center;">' .'<a target="_blank" href="' . $url . $reg->id_pago_separado . '"><button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button></a></div>',
                "1" => '<div style="text-align:center;">' . $reg->id_separado . '</div>',
                "2" => $reg->personal,
                "3" => $reg->cliente,
                "4" => '<div style="text-align:center;">' . $reg->numero_documento . '</div>',
                "5" => '<div style="text-align:center;">' . $reg->fecha . '</div>',
                "6" => '<div style="text-align:center;">' . $reg->monto_pago . '</div>',
                "7" => '<div style="text-align:center;">' . $reg->metodo_pago . '</div>',
                "8" => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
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

    // 2) Guardar o editar un pago
    case 'guardaryeditar':

        // 1. Insertar el pago en la tabla pago_separado
        $rspta = $pago_separado->insertar($id_separado, $fecha, $monto_pago, $id_usuario, $id_tienda1, $id_metodo_pago, $num_comprobante);

        // 2. Actualizar la tabla separado: aumentar deuda_pagada y disminuir deuda_restante según el monto pagado
        $actualizarSeparado = $pago_separado->actualizarSeparadoPorPago($id_separado, $monto_pago);
        
        // 3. Verificar si se cumple la condición para actualizar el estado del separado
        // Si la deuda_restante es 0 o la deuda_pagada es mayor o igual al monto_total, se actualiza el estado de 1 a 2.
        $actualizarEstado = $pago_separado->actualizarEstadoSeparado($id_separado);
        
        echo ($rspta && $actualizarSeparado) ? "Pago registrado correctamente" : "No se pudo registrar el pago";
        break;
    
    
    case 'buscarCliente':
        $termino = isset($_POST["termino"]) ? limpiarCadena($_POST["termino"]) : "";
        $rspta = $pago_separado->buscarCliente($termino);

        // Construimos un array para almacenar los resultados
        $data = array();
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "id_cliente"        => $reg->id_cliente,
                "nombre"            => $reg->nombre,
                "numero_documento"  => $reg->numero_documento
            );
        }

        // Devolvemos la respuesta como JSON puro
        echo json_encode($data);
        break;


    // 4) Listar créditos de un cliente
    case 'listarSeparadoCliente':
        $id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
        $rspta = $pago_separado->listarSeparadoCliente($id_cliente);
        $data = array();
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "id_separado" => $reg->id_separado,
                "detalle"    => $reg->detalle
            );
        }
        echo json_encode($data);
        break;

    // 5) Mostrar la próxima cuota pendiente o parcial de un crédito
    case 'mostrarDeudaRestante':
        $id_separado = isset($_POST["id_separado"]) ? limpiarCadena($_POST["id_separado"]) : "";
        $rspta = $pago_separado->mostrarDeudaRestante($id_separado);
        echo json_encode($rspta);
        break;    
}
