<?php
require_once "../modelos/Credito.php";
require_once "../modelos/Pago_penalidades.php";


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

$credito = new Credito();
$pago_penalidades = new PagoPenalidades();


// Recuperamos y limpiamos los parámetros enviados vía POST
$id_credito = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
$penalidad = isset($_POST["penalidad"]) ? limpiarCadena($_POST["penalidad"]) : "";
$descuento = isset($_POST["descuento"]) ? limpiarCadena($_POST["descuento"]) : "";
$fecha = isset($_POST["fecha"]) ? limpiarCadena($_POST["fecha"]) : "";
$id_usuario = isset($_POST["id_usuario"]) ? limpiarCadena($_POST["id_usuario"]) : ""; 
$monto_total = isset($_POST["monto_total"]) ? limpiarCadena($_POST["monto_total"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : "";




$id_usuario = $_SESSION["id_usuario"];
$id_cargo = $_SESSION["id_cargo"];


switch ($_GET["op"]) {

    case 'guardar':
        $rspta = $pago_penalidades->insertar($id_credito, $fecha, $penalidad, $descuento, $id_usuario, $monto_total, $id_metodo_pago);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
        break;
        
    case 'mostrar':
        // Devuelve los datos del crédito específico en formato JSON
        $creditoData = $credito->mostrar($id_credito);
        // Obtiene los pagos pendientes o parciales cuya fecha_programada ya pasó
        $pagoAtrasados = $pago_penalidades->atrasados($id_credito);
        // Obtenemos el monto de los pagos atrasados
        $deuda_atrasada = $pago_penalidades->deudaAtrasada($id_credito);

        $penalidad = $pago_penalidades->calcularPenalidad($id_credito);

        $meses = $pago_penalidades->mesesTranscurridos($id_credito);

        // Combina la información en un solo arreglo
        $datos = array(
            "credito"        => $creditoData,
            "pago_atrasados" => $pagoAtrasados,
            "deuda_atrasada" => $deuda_atrasada,
            "penalidad"      => $penalidad,
            "meses"          => $meses
        );
        echo json_encode($datos);
        break;

    case 'listar':
        // Lista todos los créditos en formato JSON para la tabla de administración
        $rspta = $pago_penalidades->listar($id_usuario, $id_cargo);
        $data  = array();

        while ($reg = $rspta->fetch_object()) {

            $url = '../reportes/exFactura.php?id=';

            $data[] = array(
                "0" =>
                '<div style="text-align:center;">' .  '<button class="btn btn-warning btn-xs" style="margin-right:5px;" onclick="mostrar(' . $reg->id_credito . ')"><i class="fa fa-eye"></i></button></div>',

                "1"  => '<div style="text-align:center;">' . $reg->id_credito . '</div>',
                "2"  => $reg->usuario,
                "3"  => $reg->cliente,
                "4"  => '<div style="text-align:center;">' . $reg->documento . '</div>',
                "5"  => '<div style="text-align:center;">' . $reg->fecha_inicio . '</div>',
                "6"  => '<div style="text-align:center;">' . $reg->periodo_pago . '</div>',
                "7"  => '<div style="text-align:center;">' . $reg->inicial . '</div>',
                "8"  => '<div style="text-align:center;">' . $reg->monto_deuda_restante . '</div>',
                "9"  => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
                "10" => ($reg->id_estado_credito == 1)
                ? '<div style="text-align:center;">' . '<span class="label bg-green">Activo</span>' . '</div>'
                : (($reg->id_estado_credito == 2) ? '<div style="text-align:center;">' . '<span class="label bg-blue">Terminado</span>' . '</div>' : (($reg->id_estado_credito == 3) ? '<div style="text-align:center;">' . '<span class="label bg-red">Atrasado</span>' . '</div>' : (($reg->id_estado_credito == 4) ? '<div style="text-align:center;">' . '<span class="label bg-gray">Anulado</span>' . '</div>' : (($reg->id_estado_credito == 5) ? '<div style="text-align:center;">' . '<span class="label bg-orange">Excedido</span>' . '</div>' : '')))),
            );
        }
        $results = array(
            "sEcho"                => 1, // Información para datatables
            "iTotalRecords"        => count($data), // Total de registros
            "iTotalDisplayRecords" => count($data), // Registros a visualizar
            "aaData"               => $data
        );
        echo json_encode($results);
        break;

    case 'listarPlanPago':
        // Recibimos el id (por ejemplo, el id_credito)
        $id = $_GET['id'];
        $rspta = $pago_penalidades->listarPlanPago($id);

        echo '<thead style="background-color:#A9D0F5;">
                <tr>
                    <th style="text-align:center;">Cuota N°</th>
                    <th style="text-align:center;">Fecha prog.</th>
                    <th style="text-align:center;">Monto cuota</th>
                    <th style="text-align:center;">Monto pagado</th>
                    <th style="text-align:center;">Estado</th>
                    <th style="text-align:center;">Pagado</th>

                </tr>
              </thead>';
        echo '<tbody>';
        while ($reg = $rspta->fetch_object()) {
            $estado = (strtolower($reg->estado) == 'pagado') ? '<i class="fa fa-check text-green"></i>' : '';

            // Convertir el estado a mayúsculas
            $estado_text = strtoupper($reg->estado);
            // Definir el color según el estado
            if (strtolower($reg->estado) == 'pagado') {
                $color = 'green';
            } elseif (strtolower($reg->estado) == 'pendiente') {
                $color = 'red';
            } else {
                $color = 'black';
            }

            echo '<tr class="filas">
                    <td style="text-align:center;">' . $reg->num_cuota . '</td>
                    <td style="text-align:center;">' . $reg->fecha_programada . '</td>
                    <td style="text-align:center;">' . number_format($reg->monto_cuota, 2) . '</td>
                    <td style="text-align:center;">' . number_format($reg->monto_pago, 2) . '</td>
                    <td style="text-align:center; color: ' . $color . ';">' . $estado_text . '</td>
                    <td style="text-align:center;">' . $estado . '</td>
                  </tr>';
        }
        echo '</tbody>';
        echo '<tfoot>
                <tr>
                  <th></th>
                  <th></th>
                  <th></th>
                  <th></th>
                  <th></th>
                  <th></th>
                </tr>
              </tfoot>';
        break;
}
