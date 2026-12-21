<?php
require_once "../modelos/Pago_credito.php";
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

$pagocredito = new PagoCredito();
$clienteModel  = new Cliente();


$id_plan_pago   = isset($_POST["id_plan_pago"]) ? limpiarCadena($_POST["id_plan_pago"]) : "";
$fecha_pago     = isset($_POST["fecha_pago"]) ? limpiarCadena($_POST["fecha_pago"]) : "";
$monto_pago     = isset($_POST["monto_pago"]) ? limpiarCadena($_POST["monto_pago"]) : 0;
$monto_deuda_restante = isset($_POST["monto_deuda_restante"]) ? limpiarCadena($_POST["monto_deuda_restante"]) : 0;
$id_usuario     = isset($_POST["id_usuario"]) ? limpiarCadena($_POST["id_usuario"]) : $_SESSION["id_usuario"];
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : 1;
$num_comprobante = isset($_POST["num_comprobante"]) ? limpiarCadena($_POST["num_comprobante"]) : "";
$id_tienda1       = isset($_POST["id_tienda1"]) ? limpiarCadena($_POST["id_tienda1"]) : 1;
$id_cargo = $_SESSION["id_cargo"];
$id_pago_credito = isset($_POST["id_pago_credito"]) ? limpiarCadena($_POST["id_pago_credito"]) : "";
$id_ticket_credito = isset($_POST["id_ticket_credito"]) ? limpiarCadena($_POST["id_ticket_credito"]) : "";


switch ($_GET["op"]) {

    // 1) Listar todos los pagos (DataTable principal)
    case 'listar':
        $rspta = $pagocredito->listar();
        $data = array();

        while ($reg = $rspta->fetch_object()) {

            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/ticket_pago_credito.php?id=";

            // $btnAnular = '';
            // if ($id_cargo== 1 || $id_cargo == 2) {
            //     $btnAnular = '<button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_pago_credito . ')">
            //                     <i class="fa fa-close"></i>
            //                 </button> ';
            // }

            $data[] = array(
                "0" => '<div style="text-align:center;">'
                  . // $btnAnular . // aquí concatenamos el botón anular
                '<a target="_blank" href="' . $url . $reg->id_pago_credito . '">
                    <button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button>
                 </a></div>',
                "1" => '<div style="text-align:center;"><a href="../vistas/credito.php?numero_comprobante=' . $reg->id_credito . '" target="_blank">' . $reg->id_credito . '</a></div>',
                "2" => $reg->num_comprobante,
                "3" => $reg->personal,
                "4" => $reg->cliente,
                "5" => $reg->numero_documento,
                "6" => '<div style="text-align:center;">' . $reg->fecha_pago . '</div>',
                "7" => '<div style="text-align:center;">' . $reg->monto_pago . '</div>',
                "8" => '<div style="text-align:center;">' . $reg->metodo_pago . '</div>',
                "9" => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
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

    case 'listart':
        $rspta = $pagocredito->listart();
        $data = array();

        while ($reg = $rspta->fetch_object()) {

            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/ticket_pago_credito.php?id=";

            $btnAnular = '';
            if ($id_cargo== 1 || $id_cargo == 2) {
                $btnAnular = '<button class="btn btn-danger btn-xs" onclick="anulart(' . $reg->id_ticket_credito . ', \'' . $reg->num_comprobante . '\')">
                                <i class="fa fa-close"></i>
                            </button> ';
            }

            $data[] = array(
                "0" => '<div style="text-align:center;">' . $btnAnular .  '<a target="_blank" href="' . $url . $reg->id_ticket_credito . '"><button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button></a></div>',

                "1" => '<div style="text-align:center;"><a href="../vistas/credito.php?numero_comprobante=' . $reg->id_credito . '" target="_blank">' . $reg->id_credito . '</a></div>',
                "2" => $reg->num_comprobante,
                "3" => $reg->personal,
                "4" => $reg->cliente,
                "5" => $reg->numero_documento,
                "6" => '<div style="text-align:center;">' . $reg->fecha_pago . '</div>',
                "7" => '<div style="text-align:center;">' . $reg->monto_pago . '</div>',
                "8" => '<div style="text-align:center;">' . $reg->metodo_pago . '</div>',
                "9" => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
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

    case 'anular':
        $rspta = $pagocredito->anular($id_pago_credito);
        echo $rspta ? "Pago de credito anulado correctamente" : "No se pudo anular el Pago de credito";
        break;

    case 'anulart':
        $rspta = $pagocredito->anulart($id_ticket_credito, $num_comprobante);
        echo $rspta ? "Pago de credito anulado correctamente" : "No se pudo anular el Pago de credito";
        break;

    case 'guardaryeditar':

        // Primero, obtenemos el id_credito a partir del id_plan_pago
        $filaIdCredito = $pagocredito->obtenerIdCreditoPorPlan($id_plan_pago);
        $id_credito = $filaIdCredito['id_credito'];

        // Monto que se desea pagar (por ejemplo, 30 soles)
        $remainingPayment = $monto_pago;

        // Obtenemos las cuotas pendientes o parcialmente pagadas para este crédito, ordenadas por fecha de vencimiento
        $cuotas = $pagocredito->obtenerCuotasPendientes($id_credito);

        // Variable para almacenar el resultado de la inserción (última operación realizada)
        $rspta = false;

        $restante_cuota = $monto_deuda_restante;

        // Recorremos las cuotas para distribuir el pago recibido
        foreach ($cuotas as $cuota) {
            // Calculamos el monto pendiente real para esta cuota:
            // Obtenemos el total ya pagado para esta cuota
            $filaPago = $pagocredito->obtenerTotalPagado($cuota['id_plan_pago']);
            $total_pagado_cuota = $filaPago['total_pagado'];
            // El pendiente es el monto fijo de la cuota menos lo que ya se abonó
            $cuotaPendiente = $cuota['monto_cuota'] - $total_pagado_cuota;

            if ($remainingPayment >= $cuotaPendiente) {
                // Se inserta un pago que completa el saldo pendiente de la cuota
                $restante_cuota -= $cuotaPendiente;
                $rspta = $pagocredito->insertar($cuota['id_plan_pago'], $fecha_pago, $cuotaPendiente, $id_usuario, $id_tienda1, $id_metodo_pago, $num_comprobante, $restante_cuota);
                // Se actualiza el estado de la cuota a "pagado"
                $pagocredito->actualizarEstadoCuota($cuota['id_plan_pago'], 'pagado');
                // Se descuenta el monto aplicado
                $remainingPayment -= $cuotaPendiente;
            } elseif ($remainingPayment > 0) {
                $restante_cuota -= $remainingPayment;
                // Se registra un pago parcial para la cuota
                $rspta = $pagocredito->insertar($cuota['id_plan_pago'], $fecha_pago, $remainingPayment, $id_usuario, $id_tienda1, $id_metodo_pago, $num_comprobante, $restante_cuota);
                // Recalculamos el total pagado para esa cuota luego del pago parcial
                $filaPago = $pagocredito->obtenerTotalPagado($cuota['id_plan_pago']);
                $total_pagado_cuota = $filaPago['total_pagado'];
                // Si ya se completó la cuota con el acumulado, se actualiza a "pagado"
                if ($total_pagado_cuota >= $cuota['monto_cuota']) {
                    $pagocredito->actualizarEstadoCuota($cuota['id_plan_pago'], 'pagado');
                } else {
                    // Sino, se mantiene en "parcial"
                    $pagocredito->actualizarEstadoCuota($cuota['id_plan_pago'], 'parcial');
                }
                // Se agota el pago restante
                $remainingPayment = 0;
                break;
            } else {
                break;
            }
        }

        $monto_ticket = $monto_deuda_restante - $monto_pago;
        $pagocredito->insertarTicket($id_usuario, $id_credito, $id_metodo_pago, $fecha_pago, $monto_pago, $num_comprobante, $monto_ticket, $id_tienda1);

        // Actualizamos los campos de la tabla credito según el pago realizado
        $pagocredito->actualizarCreditoPorPago($id_plan_pago);

        // Obtenemos el id_cliente a partir del id_plan_pago
        $filaCliente = $pagocredito->obtenerIdClientePorPlan($id_plan_pago);
        $id_cliente = $filaCliente['id_cliente'];

        // Obtenemos la próxima cuota pendiente o parcial para ese crédito
        $filaPlan = $pagocredito->mostrarProximoPago($id_credito);
        $fecha_programada = $filaPlan ? $filaPlan['fecha_programada'] : null;

        // Verificamos si el crédito está terminado
        $creditoTerminado = $pagocredito->isCreditoTerminado($id_credito);

        // Determinamos si el pago se realizó con atraso
        $pagoAtrasado = false;
        if ($fecha_programada) {
            if (strtotime($fecha_pago) > strtotime($fecha_programada)) {
                $pagoAtrasado = true;
            }
        }

        // Actualizamos el estado del cliente según el pago recibido
        if ($creditoTerminado) {
            $clienteModel->actualizarEstadoACreditoTerminado($id_cliente);
        } else if ($pagoAtrasado) {
            $clienteModel->actualizarEstadoPorPagoAtrasado($id_cliente);
        } else {
            $clienteModel->actualizarEstadoPorPagoRecibido($id_cliente);
        }

        echo $rspta ? "Pago registrado correctamente" : "No se pudo registrar el pago";

        $cliente = new Cliente();
        $cliente->actualizarEstadosClientes();
        $pagocredito->actualizarEstadoCreditoAtrasado();
        break;



    case 'buscarCliente':
        $termino = isset($_POST["termino"]) ? limpiarCadena($_POST["termino"]) : "";
        $rspta = $pagocredito->buscarCliente($termino);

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
    case 'listarCreditosCliente':
        $id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
        $rspta = $pagocredito->listarCreditosCliente($id_cliente);
        $data = array();
        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "id_credito" => $reg->id_credito,
                "detalle"    => $reg->detalle,
                "monto_deuda_restante" => $reg->monto_deuda_restante,
                "monto_deuda_base" => $reg->monto_deuda_base,
                "num_cuotas" => $reg->num_cuotas,
                "monto_cuota" => $reg->monto_cuota,
                "id_estado_credito" => $reg->id_estado_credito

            );
        }
        echo json_encode($data);
        break;

    // 5) Mostrar la próxima cuota pendiente o parcial de un crédito
    case 'mostrarProximoPago':
        $id_credito = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
        $rspta = $pagocredito->mostrarProximoPago($id_credito);
        if ($rspta) {
            // Calcula cuánto se ha pagado ya en esa cuota
            $filaTotal = $pagocredito->obtenerTotalPagado($rspta['id_plan_pago']);
            $total_pagado = $filaTotal['total_pagado'];

            $monto_cuota = $rspta['monto_cuota'];
            $estado      = $rspta['estado'];

            // Cuánto falta para completar la cuota
            $monto_restante = $monto_cuota - $total_pagado;
            // $monto_restante = $monto_cuota - ($total_pagado % $monto_cuota);
            if ($monto_restante < 0) $monto_restante = 0;

            $respuesta = array(
                "id_plan_pago"    => $rspta['id_plan_pago'],
                "num_cuota"       => $rspta['num_cuota'],
                "fecha_programada" => $rspta['fecha_programada'],
                "monto_cuota"     => $monto_cuota,
                "estado"          => $estado,
                "monto_restante"  => $monto_restante,
                "cuotas"          => $rspta['cuotas']
            );
            echo json_encode($respuesta);
        } else {
            echo "null";
        }
        break;

    case 'pagoAdelantado':
        $id_credito   = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
        $cuota_pagada = isset($_POST["cuota_pagada"]) ? limpiarCadena($_POST["cuota_pagada"]) : 0;

        $rspta = $pagocredito->aplicarCancelacionAnticipada($id_credito, $cuota_pagada);
        if ($rspta) {
            echo json_encode(array("success" => true, "message" => "Pago adelantado aplicado correctamente."));
        } else {
            echo json_encode(array("success" => false, "message" => "Error al aplicar pago adelantado."));
        }
        break;

    case 'cancelarPagoAdelantado':
        $id_credito   = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
        $cuota_pagada = isset($_POST["cuota_pagada"]) ? limpiarCadena($_POST["cuota_pagada"]) : 0;

        $rspta = $pagocredito->cancelarPagoAdelantado($id_credito, $cuota_pagada);
        if ($rspta) {
            echo json_encode(array("success" => true, "message" => "Pago adelantado cancelado correctamente."));
        } else {
            echo json_encode(array("success" => false, "message" => "Error al cancelar pago adelantado."));
        }
        break;

    case 'anularInteres':
        $id_credito = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
        $rspta = $pagocredito->anularInteres($id_credito);
        if ($rspta) {
            echo json_encode(array("success" => true, "message" => "Interés anulado correctamente."));
        } else {
            echo json_encode(array("success" => false, "message" => "Error al anular interés."));
        }
        break;

    case 'justificar':
        $id_credito = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
        $justificacion = isset($_POST["justificacion"]) ? limpiarCadena($_POST["justificacion"]) : "";
        $rspta = $pagocredito->justificarAtraso($id_credito, $justificacion);
        if ($rspta) {
            echo json_encode(array("success" => true, "message" => "Atraso justificado correctamente."));
        } else {
            echo json_encode(array("success" => false, "message" => "Error al justificar atraso."));
        }
        break;

    case 'justificarAnular':
        $id_credito = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
        $rspta = $pagocredito->justificarAtrasoAnular($id_credito);
        if ($rspta) {
            echo json_encode(array("success" => true, "message" => "Atraso justificado correctamente."));
        } else {
            echo json_encode(array("success" => false, "message" => "Error al justificar atraso."));
        }
        break;
}
