<?php
require_once "../modelos/Credito.php";
require_once "../modelos/Cliente.php";
require_once "../modelos/Plan_pago.php";

require '../vendor/autoload.php';  // Dompdf instalado vía Composer

use Dompdf\Dompdf;

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
  http_response_code(401);
  echo json_encode(['error' => 'Acceso no autorizado']);
  exit;
}

$id_credito = isset($_GET["id"]) ? limpiarCadena($_GET["id"]) : "";

if (empty($id_credito)) {
  echo "No se recibió id_credito.";
  exit;
}

// Depuración: mostrar el id recibido
error_log("Id de crédito recibido: " . $id_credito);

$credito = new Credito();
$cliente = new Cliente();
$planPago = new PlanPago();


$rspta_credito = $credito->mostrar($id_credito);
$rspta_plan = $planPago->listarPlanPago($id_credito);

// Depuración: mostrar lo obtenido del crédito
//file_put_contents('debug.log', "Mensaje de seguimiento: id_credito = " . $id_credito . ", id_cliente = " . $rspta_credito['id_cliente'] . "\n", FILE_APPEND);

if ($rspta_credito && isset($rspta_credito['id_cliente'])) {
  $id_cliente = $rspta_credito['id_cliente'];
  $id_garante = $rspta_credito['id_garante'];
  error_log("Id de cliente extraído: " . $id_cliente);

  $rspta_cliente = $cliente->mostrar($id_cliente);
  // Obtenemos los datos del cliente (se asume que retorna un array asociativo)
  if (!$rspta_cliente) {
    echo "Datos del cliente no encontrados.";
    exit;
  }

  // Asignación de variables
  $nombre           = $rspta_cliente['nombre'];
  $numero_documento = $rspta_cliente['numero_documento'];
  $direccion        = $rspta_cliente['direccion'];
  $referencia       = $rspta_cliente['referencia'];
  $direccion_dni    = $rspta_cliente['direccion_dni'];
  $celular          = $rspta_cliente['telefono'];

  $rspta_cliente_garante = $cliente->mostrar($id_garante);
  // Obtenemos los datos del cliente (se asume que retorna un array asociativo)
  if (!$rspta_cliente_garante) {
    echo "Datos del cliente no encontrados.";
    exit;
  }

  // Asignación de variables
  $garante_nombre           = $rspta_cliente_garante['nombre'];
  $garante_celular          = $rspta_cliente_garante['telefono'];

  // file_put_contents('debug.log', "Mensaje de seguimiento: nombre = " . $nombre . ", id_cliente = " . $numero_documento . ", direccion = " . $direccion . ", referencia = " . $referencia . ", direccion_dni = " . $direccion_dni . "\n", FILE_APPEND);

  // Convertir el logo a base64
  $rutaLogo = '../reportes/logoContrato.png';
  if (file_exists($rutaLogo)) {
    $logoData = base64_encode(file_get_contents($rutaLogo));
    $logoSrc  = 'data:image/png;base64,' . $logoData;

    // file_put_contents('debug.log', "img " . $logoSrc . "\n", FILE_APPEND);

  } else {
    $logoSrc = '';
  }

  // Iniciamos la plantilla HTML con codificación UTF-8
  $html = '
    <!DOCTYPE html>
    <html lang="es">
    <head>
      <meta charset="utf-8">
      <title>Contrato</title>
      <style>
        @page {
          margin-left: 2cm;
          /* Puedes ajustar otros márgenes si es necesario, por ejemplo: */
          margin-top: 1cm;
          margin-right: 1cm;
          margin-bottom: 1cm;
        }
        body { font-family: Arial, sans-serif;  font-size: 12px; }
        .logo { text-align: center; margin-bottom: 10px; }
        .logo img { width: 200px; }
        .titulo { text-align: center; font-weight: bold; font-size: 14px; margin-top: 10px; text-decoration: underline; }
        .subtitulo { text-align: center; margin-bottom: 10px; }
        .tabla-datos, .tabla-datos th, .tabla-datos td { border: 1px solid #000; border-collapse: collapse; }
        .tabla-datos th, .tabla-datos td { padding: 5px; text-align: left; }
        .tabla-datos { width: 100%; margin-bottom: 10px; }
        .firmas { margin-top: 40px; width: 100%; }
        .firmas td { width: 50%; text-align: center; vertical-align: bottom; }
        .encabezado { margin-top: 5px; margin-bottom: 5px; }
      </style>
    </head>
    <body>
      <div class="logo" >
        <img src="' . $logoSrc . '" alt="Logo" />
      </div>
      <div class="titulo" style="font-family: DejaVu Sans, sans-serif;">
        CONTRATO DE VENTA AL CRÉDITO CON PACTO DE RESERVA DE DOMINIO
      </div>
      <div class="subtitulo" style="font-family: DejaVu Sans, sans-serif; font-size: 9px;">
        Se otorga un crédito para la adquisición de los productos detallados a continuación, de parte de la empresa <strong> SARCO\'S</strong> con RUC: 10431554408, Telf: 949 325 375, Av. Alameda #172 / Av. Raimondi #713
      </div>
      <div class="encabezado" style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">
        <strong>N°:</strong> ' . $id_credito . ' &nbsp;&nbsp;&nbsp; 
        <strong>Fecha:</strong> ' . $rspta_credito['fecha_inicio'] . '
      </div>
      <hr>
      <h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px; margin-top: 1px; margin-bottom: 1px;">Datos del Cliente</h3>
      <table style="font-family: DejaVu Sans, sans-serif; font-size: 9px; width:100%;" cellpadding="2">
        <tr>
          <td style="vertical-align: top; width:40%;">  
            <strong>Cliente:</strong> ' . $nombre . '<br>
            <strong>Garante:</strong> ' . $garante_nombre . '<br>
            <strong>DNI:</strong> ' . $numero_documento . '<br>
            <strong>Dirección DNI:</strong> ' . $direccion_dni . '
          </td>
          <td style="vertical-align: top; width:60%;">  
            <strong>N° de teléfono:</strong> ' . $celular . '<br>
            <strong>N° de teléfono:</strong> ' . $garante_celular . '<br>
            <strong>Dirección:</strong> ' . $direccion . '<br>
            <strong>Referencia:</strong> ' . $referencia . '<br>
          </td>
        </tr>
      </table>
    ';

  //Listar el detalle del crédito sin la columna "Opciones", agregando "N°"
  $rspta_detalle = $credito->listarDetalle($id_credito);
  $total = 0;
  $detalleHTML = '<h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Detalle de los Artículos</h3>';
  $detalleHTML .= '<table class="tabla-datos" style="margin: 0 auto; text-align:center; border-collapse: collapse; font-size: 9px;">';
  $detalleHTML .= '<thead style="background-color:#A9D0F5; text-align:center;">';
  $detalleHTML .= '<tr>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">N°</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Artículo</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Marca</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Modelo</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Serie</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Cantidad</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Precio Venta</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Descuento</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Subtotal</th>';
  $detalleHTML .= '</tr>';
  $detalleHTML .= '</thead>';
  $n = 1;
  $detalleHTML .= '<tbody style="text-align:center;">';
  while ($reg = $rspta_detalle->fetch_object()) {
    $detalleHTML .= '<tr class="filas" style="text-align:center;">';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $n++ . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->nombre . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->marca . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->modelo . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px; white-space: pre-wrap; word-wrap: break-word;">' . nl2br(htmlspecialchars($reg->serie)) . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->cantidad . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->monto_total . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->descuento . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->subtotal . '</td>';
    $detalleHTML .= '</tr>';
    $total += ($reg->monto_total * $reg->cantidad - $reg->descuento);
  }
  $detalleHTML .= '</tbody>';
  $detalleHTML .= '<tfoot style="text-align:center;">';
  $detalleHTML .= '<tr>';
  $detalleHTML .= '<th>';
  $detalleHTML .= '<th colspan="7" style="text-align:right; font-size:9px; padding:2px;">TOTAL</th>';
  $detalleHTML .= '<th style="text-align: center; font-size:9px; padding:2px;"><h4 id="total" style="margin:0;">S/.' . number_format($total, 2) . '</h4></th>';
  $detalleHTML .= '</th>';
  $detalleHTML .= '</tfoot>';
  $detalleHTML .= '</table>';

  // // Agregar el detalle a la plantilla HTML principal
  $html .= $detalleHTML;

  // ///////////////////////////////////////////////////////

  // Agregar la sección de "Detalles del Crédito

  $detalleCreditoHTML = '<h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Detalles del Crédito y costos</h3>';

  $detalleCreditoHTML .= '<table class="tabla-datos" style="margin: 0 auto; text-align: center; border-collapse: collapse; font-size: 9px;">';
  $detalleCreditoHTML .= '<tr style="background-color:#A9D0F5">';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Fecha de Inicio</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Periodo de Pago</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Cuota Inicial</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Deuda Base</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Interés</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Monto Deuda Restante</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">N° de Cuotas</th>';
  $detalleCreditoHTML .= '</tr>';
  $detalleCreditoHTML .= '<tr>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['fecha_inicio'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['periodo_pago'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['inicial'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['monto_deuda_base'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['interes'] . '%</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['monto_deuda'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['num_cuotas'] . '</td>';
  $detalleCreditoHTML .= '</tr>';
  $detalleCreditoHTML .= '</table>';

  //Se agrega la sección de detalles del crédito a la plantilla
  $html .= $detalleCreditoHTML;

  // Recolectamos las cuotas en un array y sumamos el total global
  $allRows = [];
  $totalGlobal = 0.0;
  while ($reg = $rspta_plan->fetch_object()) {
    $allRows[] = $reg;
    $totalGlobal += floatval($reg->monto_cuota);
  }
  $totalRows = count($allRows);

  // Número de columnas deseado (máximo 3)
  $numColumnas = ($totalRows < 5) ? $totalRows : 5;

  // Creamos filas de la tabla principal dividiendo en grupos de 'n' cuotas por fila
  // Cada fila contendrá hasta $numColumnas cuotas (cada cuota se compone de 3 celdas)
  $cuotasAgrupadas = array_chunk($allRows, $numColumnas);

  // Iniciamos la tabla principal
  $planPagoHTML = '<h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Plan de Pago</h3>';
  $planPagoHTML .= '<table class="tabla-datos" style="width:100%; border-collapse:collapse; text-align:center; font-size:9px;">';

  // Encabezado de la tabla
  // Se crean $numColumnas grupos de tres columnas (Cuota N°, Fecha programada y Monto)
  $planPagoHTML .= '<thead style="background-color:#A9D0F5;">';
  $planPagoHTML .= '  <tr>';
  for ($i = 0; $i < $numColumnas; $i++) {
    $planPagoHTML .= '    <th style="padding:1px; text-align:center;">Cuota N°</th>';
    $planPagoHTML .= '    <th style="padding:1px; text-align:center;">Fecha programada</th>';
    $planPagoHTML .= '    <th style="padding:1px; text-align:center;">Monto</th>';
  }
  $planPagoHTML .= '  </tr>';
  $planPagoHTML .= '</thead>';

  // Cuerpo de la tabla: cada fila muestra hasta $numColumnas cuotas
  $planPagoHTML .= '<tbody>';
  foreach ($cuotasAgrupadas as $filaCuotas) {
    $planPagoHTML .= '<tr>';
    foreach ($filaCuotas as $cuota) {
      $planPagoHTML .= '<td style="padding:1px; text-align:center;"><strong>' . $cuota->num_cuota . '</strong></td>';
      $planPagoHTML .= '<td style="padding:1px; text-align:center;">' . $cuota->fecha_programada . '</td>';
      $planPagoHTML .= '<td style="padding:1px; text-align:center;">' . number_format($cuota->monto_cuota, 2) . '</td>';
    }
    // Si la última fila no alcanza para llenar las columnas, completamos celdas vacías
    $faltan = $numColumnas - count($filaCuotas);
    for ($i = 0; $i < $faltan; $i++) {
      $planPagoHTML .= '<td style="padding:1px;"></td><td style="padding:1px;"></td><td style="padding:1px;"></td>';
    }
    $planPagoHTML .= '</tr>';
  }
  $planPagoHTML .= '</tbody>';

  // Pie de tabla: agregamos una fila con el total global, que abarca todas las columnas
  $totalColumnas = $numColumnas * 3; // ya que cada cuota tiene 3 celdas
  $planPagoHTML .= '<tfoot>';
  $planPagoHTML .= '  <tr>';
  $planPagoHTML .= '    <th colspan="' . $totalColumnas . '" style="text-align:right; padding:2px; font-size:9px;">Total General: S/. ' . number_format($totalGlobal, 2) . '</th>';
  $planPagoHTML .= '  </tr>';
  $planPagoHTML .= '</tfoot>';

  $planPagoHTML .= '</table>';

  // Finalmente, se agrega el contenido generado al HTML principal
  $html .= $planPagoHTML;



  // //////////////////////////////////////////////
  //CLAUSULAS
  $html .= '
      <h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Cláusulas del Contrato</h3>
    <ol style="font-family: DejaVu Sans, sans-serif; font-size: 9px;">
      <li>El cliente se compromete a pagar el monto total de la deuda en los plazos establecidos; en caso de incumplimiento, se penalizará con el retiro de la mercadería por la empresa.</li>
      <li>La empresa “SARCO’S” se reserva la propiedad del bien hasta el cumplimiento total de la obligación.</li>
      <li>El cliente asume la responsabilidad de los daños que se pudieran ocasionar a la mercadería en su poder.</li>
      <li>En caso de pérdida o deterioro total, el cliente asume el pago total de la deuda pendiente.</li>
      <li>Cualquier disputa será resuelta de conformidad con la legislación correspondiente.</li>
    </ol>

    <p style="font-family: DejaVu Sans, sans-serif; font-size: 9px;">
      Este documento se firma en conformidad, quedando sujeto a las normas y condiciones establecidas por la empresa.
    </p>
    ';



  // Sección de firmas
  $html .= '
  <br><br>
<table class="firmas" style="font-family: DejaVu Sans, sans-serif; width:100%; margin:40px auto 0; text-align:center; border-collapse:collapse;">
  <tr style="height:150px;"> <!-- Altura uniforme -->
    <td style="text-align:center; vertical-align:bottom;">
      <div style="border-top:1px solid #000; padding-top:10px; width:70%; margin:0 auto;">
        <strong>' . $nombre . '</strong><br>
        DNI: ' . $numero_documento . '
      </div>
    </td>
    <td style="text-align:center; vertical-align:bottom;">
      <div style="border-top:1px solid #000; padding-top:10px; width:70%; margin:0 auto;">
        <strong>SALOMON SARCO CALDERON</strong><br>
        GERENTE GENERAL
      </div>
    </td>
  </tr>
</table>
';

  $html .= '
  <div style="page-break-before: always;  font-family: Arial, sans-serif;">
      <div class="logo">
        <img src="' . $logoSrc . '" alt="Logo" />
      </div>
      <div class="titulo" style="font-family: DejaVu Sans, sans-serif;">
        CONTRATO DE VENTA AL CRÉDITO CON PACTO DE RESERVA DE DOMINIO
      </div>
      <div class="subtitulo" style="font-family: DejaVu Sans, sans-serif; font-size: 9px;">
        Se otorga un crédito para la adquisición de los productos detallados a continuación, de parte de la empresa <strong> SARCO\'S</strong> con RUC: 10431554408, Telf: 949 325 375, Av. Alameda #172 / Av. Raimondi #713
      </div>
      <div class="encabezado" style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">
        <strong>N°:</strong> ' . $id_credito . ' &nbsp;&nbsp;&nbsp; 
        <strong>Fecha:</strong> ' . $rspta_credito['fecha_inicio'] . '
      </div>
      <hr>
      <h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Datos del Cliente</h3>
      <table style="font-family: DejaVu Sans, sans-serif; font-size: 9px; width:100%;" cellpadding="2">
        <tr>
          <td style="vertical-align: top; width:40%;">  
            <strong>Cliente:</strong> ' . $nombre . '<br>
            <strong>Garante:</strong> ' . $garante_nombre . '<br>
            <strong>DNI:</strong> ' . $numero_documento . '<br>
            <strong>Dirección DNI:</strong> ' . $direccion_dni . '
          </td>
          <td style="vertical-align: top; width:60%;">  
            <strong>N° de teléfono:</strong> ' . $celular . '
            <strong>N° de teléfono:</strong> ' . $garante_celular . ' <br>
            <strong>Dirección:</strong> ' . $direccion . '<br>
            <strong>Referencia:</strong> ' . $referencia . '<br>
          </td>
        </tr>
      </table>
    ';

  //Listar el detalle del crédito sin la columna "Opciones", agregando "N°"
  $rspta_detalle = $credito->listarDetalle($id_credito);
  $total = 0;
  $detalleHTML = '<h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Detalle de los Artículos</h3>';
  $detalleHTML .= '<table class="tabla-datos" style="margin: 0 auto; text-align:center; border-collapse: collapse; font-size: 9px;">';
  $detalleHTML .= '<thead style="background-color:#A9D0F5; text-align:center;">';
  $detalleHTML .= '<tr>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">N°</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Artículo</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Marca</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Modelo</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Serie</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Cantidad</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Precio Venta</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Descuento</th>';
  $detalleHTML .= '<th style="text-align: center; padding: 2px;">Subtotal</th>';
  $detalleHTML .= '</tr>';
  $detalleHTML .= '</thead>';
  $n = 1;
  $detalleHTML .= '<tbody style="text-align:center;">';
  while ($reg = $rspta_detalle->fetch_object()) {
    $detalleHTML .= '<tr class="filas" style="text-align:center;">';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $n++ . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->nombre . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->marca . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->modelo . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px; white-space: pre-wrap; word-wrap: break-word;">' . nl2br(htmlspecialchars($reg->serie)) . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->cantidad . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->monto_total . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->descuento . '</td>';
    $detalleHTML .= '<td style="text-align: center; padding: 2px;">' . $reg->subtotal . '</td>';
    $detalleHTML .= '</tr>';
    $total += ($reg->monto_total * $reg->cantidad - $reg->descuento);
  }
  $detalleHTML .= '</tbody>';
  $detalleHTML .= '<tfoot style="text-align:center;">';
  $detalleHTML .= '<tr>';
  $detalleHTML .= '<th>';
  $detalleHTML .= '<th colspan="7" style="text-align:right; font-size:9px; padding:2px;">TOTAL</th>';
  $detalleHTML .= '<th style="text-align: center; font-size:9px; padding:2px;"><h4 id="total" style="margin:0;">S/.' . number_format($total, 2) . '</h4></th>';
  $detalleHTML .= '</th>';
  $detalleHTML .= '</tfoot>';
  $detalleHTML .= '</table>';  

  // // Agregar el detalle a la plantilla HTML principal
  $html .= $detalleHTML;

  // ///////////////////////////////////////////////////////

  // Agregar la sección de "Detalles del Crédito

  $detalleCreditoHTML = '<h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Detalles del Crédito y costos</h3>';

  $detalleCreditoHTML .= '<table class="tabla-datos" style="margin: 0 auto; text-align: center; border-collapse: collapse; font-size: 9px;">';
  $detalleCreditoHTML .= '<tr style="background-color:#A9D0F5">';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Fecha de Inicio</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Periodo de Pago</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Cuota Inicial</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Deuda Base</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Interés</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">Monto Deuda Restante</th>';
  $detalleCreditoHTML .= '<th style="text-align: center; padding: 2px;">N° de Cuotas</th>';
  $detalleCreditoHTML .= '</tr>';
  $detalleCreditoHTML .= '<tr>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['fecha_inicio'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['periodo_pago'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['inicial'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['monto_deuda_base'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['interes'] . '%</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['monto_deuda'] . '</td>';
  $detalleCreditoHTML .= '<td style="text-align: center; padding: 2px;">' . $rspta_credito['num_cuotas'] . '</td>';
  $detalleCreditoHTML .= '</tr>';
  $detalleCreditoHTML .= '</table>';

  //Se agrega la sección de detalles del crédito a la plantilla
  $html .= $detalleCreditoHTML;

  $rspta_plan = $planPago->listarPlanPago($id_credito);
  ///////////////////////////////////////////////////////////
  // Listar el plan de pago para este crédito
  // Recolectamos las cuotas en un array y sumamos el total global
  $allRows = [];
  $totalGlobal = 0.0;
  while ($reg = $rspta_plan->fetch_object()) {
    $allRows[] = $reg;
    $totalGlobal += floatval($reg->monto_cuota);
  }
  $totalRows = count($allRows);

  // Número de columnas deseado (máximo 3)
  $numColumnas = ($totalRows < 5) ? $totalRows : 5;

  // Creamos filas de la tabla principal dividiendo en grupos de 'n' cuotas por fila
  // Cada fila contendrá hasta $numColumnas cuotas (cada cuota se compone de 3 celdas)
  $cuotasAgrupadas = array_chunk($allRows, $numColumnas);

  // Iniciamos la tabla principal
  $planPagoHTML = '<h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Plan de Pago</h3>';
  $planPagoHTML .= '<table class="tabla-datos" style="width:100%; border-collapse:collapse; text-align:center; font-size:9px;">';

  // Encabezado de la tabla
  // Se crean $numColumnas grupos de tres columnas (Cuota N°, Fecha programada y Monto)
  $planPagoHTML .= '<thead style="background-color:#A9D0F5;">';
  $planPagoHTML .= '  <tr>';
  for ($i = 0; $i < $numColumnas; $i++) {
    $planPagoHTML .= '    <th style="padding:1px; text-align:center;">Cuota N°</th>';
    $planPagoHTML .= '    <th style="padding:1px; text-align:center;">Fecha programada</th>';
    $planPagoHTML .= '    <th style="padding:1px; text-align:center;">Monto</th>';
  }
  $planPagoHTML .= '  </tr>';
  $planPagoHTML .= '</thead>';

  // Cuerpo de la tabla: cada fila muestra hasta $numColumnas cuotas
  $planPagoHTML .= '<tbody>';
  foreach ($cuotasAgrupadas as $filaCuotas) {
    $planPagoHTML .= '<tr>';
    foreach ($filaCuotas as $cuota) {
      $planPagoHTML .= '<td style="padding:1px; text-align:center;"><strong>' . $cuota->num_cuota . '</strong></td>';
      $planPagoHTML .= '<td style="padding:1px; text-align:center;">' . $cuota->fecha_programada . '</td>';
      $planPagoHTML .= '<td style="padding:1px; text-align:center;">' . number_format($cuota->monto_cuota, 2) . '</td>';
    }
    // Si la última fila no alcanza para llenar las columnas, completamos celdas vacías
    $faltan = $numColumnas - count($filaCuotas);
    for ($i = 0; $i < $faltan; $i++) {
      $planPagoHTML .= '<td style="padding:1px;"></td><td style="padding:1px;"></td><td style="padding:1px;"></td>';
    }
    $planPagoHTML .= '</tr>';
  }
  $planPagoHTML .= '</tbody>';

  // Pie de tabla: agregamos una fila con el total global, que abarca todas las columnas
  $totalColumnas = $numColumnas * 3; // ya que cada cuota tiene 3 celdas
  $planPagoHTML .= '<tfoot>';
  $planPagoHTML .= '  <tr>';
  $planPagoHTML .= '    <th colspan="' . $totalColumnas . '" style="text-align:right; padding:2px; font-size:9px;">Total General: S/. ' . number_format($totalGlobal, 2) . '</th>';
  $planPagoHTML .= '  </tr>';
  $planPagoHTML .= '</tfoot>';

  $planPagoHTML .= '</table>';

  // Finalmente, se agrega el contenido generado al HTML principal
  $html .= $planPagoHTML;




  // //////////////////////////////////////////////
  //CLAUSULAS
  $html .= '
      <h3 style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">Cláusulas del Contrato</h3>
    <ol style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">
      <li>El cliente se compromete a pagar el monto total de la deuda en los plazos establecidos; en caso de incumplimiento, se penalizará con el retiro de la mercadería por la empresa.</li>
      <li>La empresa “SARCO’S” se reserva la propiedad del bien hasta el cumplimiento total de la obligación.</li>
      <li>El cliente asume la responsabilidad de los daños que se pudieran ocasionar a la mercadería en su poder.</li>
      <li>En caso de pérdida o deterioro total, el cliente asume el pago total de la deuda pendiente.</li>
      <li>Cualquier disputa será resuelta de conformidad con la legislación correspondiente.</li>
    </ol>

    <p style="font-family: DejaVu Sans, sans-serif; font-size: 10px;">
      Este documento se firma en conformidad, quedando sujeto a las normas y condiciones establecidas por la empresa.
    </p>
    ';



  // Sección de firmas
  $html .= '
  <br><br>
<table class="firmas" style="font-family: DejaVu Sans, sans-serif; width:100%; margin:40px auto 0; text-align:center; border-collapse:collapse;">
  <tr style="height:150px;"> <!-- Altura uniforme -->
    <td style="text-align:center; vertical-align:bottom;">
      <div style="border-top:1px solid #000; padding-top:10px; width:70%; margin:0 auto;">
        <strong>' . $nombre . '</strong><br>
        DNI: ' . $numero_documento . '
      </div>
    </td>
    <td style="text-align:center; vertical-align:bottom;">
      <div style="border-top:1px solid #000; padding-top:10px; width:70%; margin:0 auto;">
        <strong>SALOMON SARCO CALDERON</strong><br>
        GERENTE GENERAL
      </div>
    </td>
  </tr>
</table>
';

  // Aquí se agrega la sección que debe iniciar en una hoja nueva
  // NOTA: Estamos manteniendo todo el contenido tal como lo tenías,
  //       únicamente se agregan estilos para darle un diseño más formal.

  $html .= '
  <div style="page-break-before: always; line-height: 1.2; font-family: DejaVu Sans, sans-serif;">
    
    <!-- Logo centrado con un margen superior ligero -->
    <div class="logo">
        <img src="' . $logoSrc . '" alt="Logo" />
      </div>
    
     <div style="text-align: center;">
        <span style="display: inline-block; font-size: 18px; font-weight: bold; border-bottom: 2px solid black;">
          NOTA INFORMATIVA Y DECLARACIÓN DE CONDICIONES
        </span>
      </div>

      <div style="text-align: center; margin-top: 10px;">
        <span style="display: inline-block; font-size: 18px; font-weight: bold; border-bottom: 2px solid black;">
          CONTRACTUALES: SARCO’S
        </span>
      </div>

      <div style="font-size: 14px; margin-bottom: 20px;">
        <strong>FECHA:</strong> ' . $rspta_credito['fecha_inicio'] . ' <br>
        <strong>INFORMADO:</strong> ' . $nombre . '    <strong>   DNI:</strong> ' . $numero_documento . '
      </div>
      
      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;  ">
        Con el fin de fortalecer nuestra relación comercial y garantizar una transacción justa y transparente, en <strong>"SARCO’S"</strong> nos complace proporcionar información detallada sobre los términos y condiciones que rigen la adquisición de créditos con nuestra empresa.
        Es de suma importancia que usted esté plenamente informado y consciente de los compromisos que asume al aceptar nuestra oferta crediticia.
      </p>
      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>1. AUTORIZACIÓN DE INGRESO AL DOMICILIO:</strong> Al aceptar un crédito con la empresa <strong>"SARCO’S"</strong>, otorga <strong>USTED SU CONSENTIMIENTO EXPRESO PARA QUE NUESTROS REPRESENTANTES, DEBIDAMENTE IDENTIFICADOS, PUEDAN INGRESAR A SU DOMICILIO CON EL ÚNICO PROPÓSITO DE LA RECUPERACIÓN DEL PRODUCTO ADQUIRIDO MEDIANTE EL CRÉDITO CONCEDIDO; EN CASO DE INCUMPLIMIENTO EN EL PAGO DE LAS CUOTAS CONVENIDAS. ESTE PROCEDIMIENTO, AVALADO LEGALMENTE, TIENE COMO OBJETIVO SALVAGUARDAR EL BIEN, HASTA LA CANCELACIÓN TOTAL DEL CRÉDITO. DESPUÉS DEL CUAL SERÁ DEVUELTO AL CLIENTE. SE FILMARÁ UN VIDEO DE LOS HECHOS EN MENCIÓN.</strong>
      </p>
      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>2. PROCESO LEGAL POR APROPIACIÓN ILÍCITA:</strong> En virtud de salvaguardar los intereses comerciales y proteger nuestros activos, es fundamental destacar que ciertos comportamientos por parte del cliente podrían ser interpretados como indicativos de hurto o robo, lo cual podría derivar en acciones legales. Entre estos comportamientos, se incluyen:
      </p>
      <ul style="margin-left: 20px; margin-bottom: 10px; font-size: 12px; text-align: justify;">
        <li>La omisión de informar a la empresa <strong>"SARCO’S"</strong> sobre cualquier traslado del artefacto adquirido a una ubicación distinta a la dirección registrada en el contrato de crédito.</li>
        <li>La falta de respuesta a las comunicaciones y la evidencia de falta de intención de cumplir con las obligaciones crediticias pactadas.</li>
        <li>La modificación de sus datos de contacto, incluyendo el cambio de número telefónico, sin notificación previa a nuestra empresa.</li>
      </ul>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>3. BREVE ANALISIS DEL DELITO DE APROPIACION ILICITA: :</strong> 
        <br />
        En virtud de salvaguardar los intereses comerciales y proteger nuestros activos, es fundamental destacar que ciertos comportamientos por parte del cliente podrían ser interpretados como indicativos de hurto o robo, lo cual podría derivar en acciones legales. Entre estos comportamientos, se incluyen:
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;  ">
        <strong>a). De acuerdo con el artículo 190° del Código Penal Peruano, se considera apropiación ilícita cuando:</strong>
        <br />
        <blockquote style="margin-left: 30px; font-size: 12px; font-style: italic; text-align: justify;">
          "El que, en su aprovecho o de un tercero, <strong>se apropia indebidamente de un bien mueble,</strong> una suma de dinero o un valor que ha recibido en depósito, comisión, administración u otro título semejante que produzca obligación de entregar, devolver, o hacer uso determinado, será reprimido con pena privativa de libertad no menor de dos ni mayor de cuatro años."
        </blockquote>
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;  ">
        <strong>b). Bien jurídico protegido:</strong>
        <br />
        La Corte Suprema de Justicia, en la Casación N° 301-2011/Lambayeque, ha determinado de manera explícita cual es el bien jurídico que se resguarda en delito de apropiación ilícita estableciendo lo siguiente:
        <blockquote style="margin-left: 30px; font-size: 12px; font-style: italic; text-align: justify;"> 
        "El bien jurídico protegido por ese delito también incluye deterinadas lesiones del patrimonio de modo que no solamente la propiedad o lo que se protege sino también el derecho de los acreedores a ver satisfecho su crédito de modo que las deslealtades o irregularidades mas graves del acreedor, únicos a su insolvencia, colmarán el plus de desvalor material que justifican la tipificación y la sanción de tales conductas." (Casación N° 301-2011/Lambayeque, 2011, fundamento 6).
        </blockquote>
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>c). Elementos del tipo:</strong>
        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>Sujeto Activo: </strong> Puede ser cualquier persona, pues de la propia estructuración típica se revela una condición especícifa para ser autor de este injusto, al requerirse una determinada relación jurídica con el sujeto pasivo, de la cual se derive el derecho de restitución que ostenta la víctima sobre el bien; por lo que trataría de un delito especial.
        </p>

        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>Sujeto Pasivo: </strong> Será en definitiva el propietario, quien va mermado sus facultades inherentes al derecho real de propiedad, cuando el bien mueble no es restituido a su esfera de custodia.
        </p>

        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>d). Conducta típica: </strong> El agente se encuentra incurso en esta infracción criminal, cuando se dé un bien mueble; quiere decir esto, que el objeto material del delito debe haber ingresado a su esfera de custodia de una forma, no puede haber obtenido el bien, mediando la modalidad de sustracción que toma lugar en el caso del delito de Hurto .
        </p>

        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>e). Tipicidad subjetiva: </strong> La figura delictiva in examine, solo resulta reprimible a título de dolo, conciencia y voluntad de realización típica; el agente debe dirigir su conducta a la apropiación de un bien o su uso determinado, sabiendo que tenía el deber de devolverlo.
        </p>
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>4. OBLIGACIONES Y RESPONSABILIDADES DEL CLIENTE:</strong> Al aceptar nuestro crédito, usted se compromete a cumplir con una serie de obligaciones y responsabilidades, incluyendo:
      </p>
      <ul style="margin-left: 20px; margin-bottom: 10px; font-size: 12px; text-align: justify;">
        <li>Mantener actualizados y veraces sus datos personales como de contacto en nuestros registros.</li>
        <li>Abonar puntualmente las cuotas acordadas conforme a los términos establecidos en el contrato de crédito.</li>
        <li>Notificar de manera inmediata cualquier cambio relevante que afecte su situación económica que pueda imposibilitar su capacidad de pago.</li>
      </ul>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>5. CONSENTIMIENTO Y AUTORIZACIONES:</strong> El cliente brinda su consentimiento para los siguientes procedimientos complementarios relacionados con el crédito:
      </p>
      <ul style="margin-left: 20px; margin-bottom: 10px; font-size: 12px; text-align: justify;">
        <li>Filmación de un video acerca de las condiciones del crédito brindado.</li>
        <li>Toma de fotografías del domicilio del cliente.</li>
        <li>Cobro adicional de S/. 5.00 por día de extenporáneo, que se sumará a la cuota de crédito.</li>
        <li>Consentimiento para el tratamiento de datos personales por parte de la empresa, conforme a la normativa vigente.</li>
      </ul>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        Recuerde que en <strong>"SARCO’S"</strong> nos esforzamos por ofrecerle un servicio de calidad y una experiencia de compra satisfactoria. Valoramos su confianza y estamos comprometidos a proteger sus intereses y los nuestros. Para cualquier consulta adicional o para obtener asistencia, no dude en ponerse en contacto con la empresa, que estará al servicio de asistirle en todo momento. Agradecemos su atención y colaboración.
      </p>
    
    <br><br><br><br><br>
    <div style="text-align: center; margin-top: 40px; border-top: 1px solid #000; padding-top: 10px; width:40%; margin:0 auto; font-size: 14px;">
        <strong>"SARCO’S"<br>
        RUC: 10431554408<br>
        Cel: 949 325 375</strong>
      </div>
    
  </div>
';

  // Aquí se agrega la sección que debe iniciar en una hoja nueva
  // NOTA: Estamos manteniendo todo el contenido tal como lo tenías,
  //       únicamente se agregan estilos para darle un diseño más formal.

  $html .= '
  <div style="page-break-before: always; line-height: 1.2; font-family: DejaVu Sans, sans-serif;">
    
    <!-- Logo centrado con un margen superior ligero -->
    <div class="logo">
        <img src="' . $logoSrc . '" alt="Logo" />
      </div>
    
     <div style="text-align: center;">
        <span style="display: inline-block; font-size: 18px; font-weight: bold; border-bottom: 2px solid black;">
          NOTA INFORMATIVA Y DECLARACIÓN DE CONDICIONES
        </span>
      </div>

      <div style="text-align: center; margin-top: 10px;">
        <span style="display: inline-block; font-size: 18px; font-weight: bold; border-bottom: 2px solid black;">
          CONTRACTUALES: SARCO’S
        </span>
      </div>

      <div style="font-size: 14px; margin-bottom: 20px;">
        <strong>FECHA:</strong> ' . $rspta_credito['fecha_inicio'] . ' <br>
        <strong>INFORMADO:</strong> ' . $nombre . '    <strong>   DNI:</strong> ' . $numero_documento . '
      </div>
      
      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;  ">
        Con el fin de fortalecer nuestra relación comercial y garantizar una transacción justa y transparente, en <strong>"SARCO’S"</strong> nos complace proporcionar información detallada sobre los términos y condiciones que rigen la adquisición de créditos con nuestra empresa.
        Es de suma importancia que usted esté plenamente informado y consciente de los compromisos que asume al aceptar nuestra oferta crediticia.
      </p>
      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>1. AUTORIZACIÓN DE INGRESO AL DOMICILIO:</strong> Al aceptar un crédito con la empresa <strong>"SARCO’S"</strong>, otorga <strong>USTED SU CONSENTIMIENTO EXPRESO PARA QUE NUESTROS REPRESENTANTES, DEBIDAMENTE IDENTIFICADOS, PUEDAN INGRESAR A SU DOMICILIO CON EL ÚNICO PROPÓSITO DE LA RECUPERACIÓN DEL PRODUCTO ADQUIRIDO MEDIANTE EL CRÉDITO CONCEDIDO; EN CASO DE INCUMPLIMIENTO EN EL PAGO DE LAS CUOTAS CONVENIDAS. ESTE PROCEDIMIENTO, AVALADO LEGALMENTE, TIENE COMO OBJETIVO SALVAGUARDAR EL BIEN, HASTA LA CANCELACIÓN TOTAL DEL CRÉDITO. DESPUÉS DEL CUAL SERÁ DEVUELTO AL CLIENTE. SE FILMARÁ UN VIDEO DE LOS HECHOS EN MENCIÓN.</strong>
      </p>
      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>2. PROCESO LEGAL POR APROPIACIÓN ILÍCITA:</strong> En virtud de salvaguardar los intereses comerciales y proteger nuestros activos, es fundamental destacar que ciertos comportamientos por parte del cliente podrían ser interpretados como indicativos de hurto o robo, lo cual podría derivar en acciones legales. Entre estos comportamientos, se incluyen:
      </p>
      <ul style="margin-left: 20px; margin-bottom: 10px; font-size: 12px; text-align: justify;">
        <li>La omisión de informar a la empresa <strong>"SARCO’S"</strong> sobre cualquier traslado del artefacto adquirido a una ubicación distinta a la dirección registrada en el contrato de crédito.</li>
        <li>La falta de respuesta a las comunicaciones y la evidencia de falta de intención de cumplir con las obligaciones crediticias pactadas.</li>
        <li>La modificación de sus datos de contacto, incluyendo el cambio de número telefónico, sin notificación previa a nuestra empresa.</li>
      </ul>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>3. BREVE ANALISIS DEL DELITO DE APROPIACION ILICITA: :</strong> 
        <br />
        En virtud de salvaguardar los intereses comerciales y proteger nuestros activos, es fundamental destacar que ciertos comportamientos por parte del cliente podrían ser interpretados como indicativos de hurto o robo, lo cual podría derivar en acciones legales. Entre estos comportamientos, se incluyen:
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;  ">
        <strong>a). De acuerdo con el artículo 190° del Código Penal Peruano, se considera apropiación ilícita cuando:</strong>
        <br />
          <blockquote style="margin-left: 30px; font-size: 12px; font-style: italic; text-align: justify;">
          "El que, en su aprovecho o de un tercero, <strong>se apropia indebidamente de un bien mueble,</strong> una suma de dinero o un valor que ha recibido en depósito, comisión, administración u otro título semejante que produzca obligación de entregar, devolver, o hacer uso determinado, será reprimido con pena privativa de libertad no menor de dos ni mayor de cuatro años."
        </blockquote>
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;  ">
        <strong>b). Bien jurídico protegido:</strong>
        <br />
        La Corte Suprema de Justicia, en la Casación N° 301-2011/Lambayeque, ha determinado de manera explícita cual es el bien jurídico que se resguarda en delito de apropiación ilícita estableciendo lo siguiente:
        <blockquote style="margin-left: 30px; font-size: 12px; font-style: italic; text-align: justify;"> 
        "El bien jurídico protegido por ese delito también incluye deterinadas lesiones del patrimonio de modo que no solamente la propiedad o lo que se protege sino también el derecho de los acreedores a ver satisfecho su crédito de modo que las deslealtades o irregularidades mas graves del acreedor, únicos a su insolvencia, colmarán el plus de desvalor material que justifican la tipificación y la sanción de tales conductas." (Casación N° 301-2011/Lambayeque, 2011, fundamento 6).
        </blockquote>
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>c). Elementos del tipo:</strong>
        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>Sujeto Activo: </strong> Puede ser cualquier persona, pues de la propia estructuración típica se revela una condición especícifa para ser autor de este injusto, al requerirse una determinada relación jurídica con el sujeto pasivo, de la cual se derive el derecho de restitución que ostenta la víctima sobre el bien; por lo que trataría de un delito especial.
        </p>

        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>Sujeto Pasivo: </strong> Será en definitiva el propietario, quien va mermado sus facultades inherentes al derecho real de propiedad, cuando el bien mueble no es restituido a su esfera de custodia.
        </p>

        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>d). Conducta típica: </strong> El agente se encuentra incurso en esta infracción criminal, cuando se dé un bien mueble; quiere decir esto, que el objeto material del delito debe haber ingresado a su esfera de custodia de una forma, no puede haber obtenido el bien, mediando la modalidad de sustracción que toma lugar en el caso del delito de Hurto .
        </p>

        <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>e). Tipicidad subjetiva: </strong> La figura delictiva in examine, solo resulta reprimible a título de dolo, conciencia y voluntad de realización típica; el agente debe dirigir su conducta a la apropiación de un bien o su uso determinado, sabiendo que tenía el deber de devolverlo.
        </p>
      </p>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>4. OBLIGACIONES Y RESPONSABILIDADES DEL CLIENTE:</strong> Al aceptar nuestro crédito, usted se compromete a cumplir con una serie de obligaciones y responsabilidades, incluyendo:
      </p>
      <ul style="margin-left: 20px; margin-bottom: 10px; font-size: 12px; text-align: justify;">
        <li>Mantener actualizados y veraces sus datos personales como de contacto en nuestros registros.</li>
        <li>Abonar puntualmente las cuotas acordadas conforme a los términos establecidos en el contrato de crédito.</li>
        <li>Notificar de manera inmediata cualquier cambio relevante que afecte su situación económica que pueda imposibilitar su capacidad de pago.</li>
      </ul>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        <strong>5. CONSENTIMIENTO Y AUTORIZACIONES:</strong> El cliente brinda su consentimiento para los siguientes procedimientos complementarios relacionados con el crédito:
      </p>
      <ul style="margin-left: 20px; margin-bottom: 10px; font-size: 12px; text-align: justify;">
        <li>Filmación de un video acerca de las condiciones del crédito brindado.</li>
        <li>Toma de fotografías del domicilio del cliente.</li>
        <li>Cobro adicional de S/. 5.00 por día de extenporáneo, que se sumará a la cuota de crédito.</li>
        <li>Consentimiento para el tratamiento de datos personales por parte de la empresa, conforme a la normativa vigente.</li>
      </ul>

      <p style="text-align: justify; margin-bottom: 10px; font-size: 12px;">
        Recuerde que en <strong>"SARCO’S"</strong> nos esforzamos por ofrecerle un servicio de calidad y una experiencia de compra satisfactoria. Valoramos su confianza y estamos comprometidos a proteger sus intereses y los nuestros. Para cualquier consulta adicional o para obtener asistencia, no dude en ponerse en contacto con la empresa, que estará al servicio de asistirle en todo momento. Agradecemos su atención y colaboración.
      </p>
    
    <br><br><br><br><br>
    <div style="text-align: center; margin-top: 40px; border-top: 1px solid #000; padding-top: 10px; width:40%; margin:0 auto; font-size: 14px;">
        <strong>"SARCO’S"<br>
        RUC: 10431554408<br>
        Cel: 949 325 375</strong>
      </div>
    
  </div>
';

  // Cierre del HTML
  $html .= '
    </body>
    </html>
    ';

  $dompdf = new Dompdf();
  $dompdf->loadHtml($html);
  $dompdf->setPaper('A4', 'portrait');
  $dompdf->render();
  $dompdf->stream("contrato_" . $id_credito . ".pdf", array("Attachment" => 0));
} else {
  echo "Crédito no encontrado o datos incompletos.";
}
