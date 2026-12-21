<?php
require_once "../modelos/Separado.php";
require_once "../modelos/Pago_separado.php";
require_once "../modelos/Plan_separado.php";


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

$separado = new Separado();
$planSeparado = new PlanSeparado();


// Recuperamos y limpiamos los parámetros enviados vía POST
$id_separado = isset($_POST["id_separado"]) ? limpiarCadena($_POST["id_separado"]) : "";

$id_usuario = $_SESSION["id_usuario"];
$id_cargo = $_SESSION["id_cargo"];


switch ($_GET["op"]) {

    case 'mostrar':
        // Devuelve los datos de un crédito específico en formato JSON
        $rspta = $separado->mostrar($id_separado);
        echo json_encode($rspta);
        break;

    case 'listar':
        // Lista todos los créditos en formato JSON para la tabla de administración
        $rspta = $separado->listar($id_usuario, $id_cargo);
        $data  = array();

        while ($reg = $rspta->fetch_object()) {


            $data[] = array(
                "0" =>
                '<div style="text-align:center;">' . '<button class="btn btn-warning btn-xs" style="margin-right:5px; text-align:center;" onclick="mostrar(' . $reg->id_separado . ')"><i class="fa fa-eye"></i></button>' . '</div>',

                "1"  => '<div style="text-align:center;">' . $reg->id_separado . '</div>',
                "2"  => $reg->usuario,
                "3"  => $reg->cliente,
                "4"  => '<div style="text-align:center;">' . $reg->documento . '</div>',
                "5"  => '<div style="text-align:center;">' . $reg->fecha_inicio . '</div>',
                "6"  => '<div style="text-align:center;">' . $reg->deuda_total . '</div>',
                "7"  => '<div style="text-align:center;">' . $reg->deuda_pagada . '</div>',
                "8"  => '<div style="text-align:center;">' . $reg->deuda_restante . '</div>',
                "9"  => $reg->nombre_tienda,
                "10" => ($reg->estado == 1) ? '<div style="text-align:center;">' . '<span class="label bg-green">Activo</span>' . '</div>' : (($reg->estado == 2) ? '<div style="text-align:center;">' . '<span class="label bg-blue">Terminado</span>' . '</div>' : (($reg->estado == 3) ? '<div style="text-align:center;">' . '<span class="label bg-red">FInalizado</span>' . '</div>' : (($reg->estado == 4) ? '<div style="text-align:center;">' . '<span class="label bg-gray">Anulado</span>' . '</div>' : ''))),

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
        // Recibimos el id (por ejemplo, el id_separado)
        $id = $_GET['id'];
        $rspta = $planSeparado->listarPlanPago($id);

        echo '<thead style="background-color:#A9D0F5;">
                <tr>
                    <th style="text-align:center;">Fecha pagada.</th>
                    <th style="text-align:center;">Monto</th>
                </tr>
              </thead>';
        echo '<tbody>';
        while ($reg = $rspta->fetch_object()) {

            echo '<tr class="filas">
                    <td style="text-align:center;">' . $reg->fecha . '</td>
                    <td style="text-align:center;">' . $reg->monto_pago . '</td>

            
                  </tr>';
        }
        echo '</tbody>';
        echo '<tfoot>
                <tr>
                  <th></th>
                  <th></th>
                </tr>
              </tfoot>';
        break;
}
