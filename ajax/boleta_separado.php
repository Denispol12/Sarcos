<?php
require_once "../modelos/Separado.php";
require_once "../modelos/Cliente.php";
require '../vendor/autoload.php';  // Dompdf instalado vía Composer

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Validar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
}

// 2. Obtener id_separado
$id_separado = isset($_GET["id"]) ? limpiarCadena($_GET["id"]) : "";
if (empty($id_separado)) {
    echo "No se recibió id_separado.";
    exit;
}

// 3. Instanciar modelos
$separado = new Separado();
$cliente  = new Cliente();

// 4. Obtener datos de la venta (tabla separado)
$rspta_separado = $separado->mostrar($id_separado);
if (!$rspta_separado || !isset($rspta_separado['id_cliente'])) {
    echo "Venta no encontrada o datos incompletos.";
    exit;
}

// 5. Obtener datos del cliente
$id_cliente    = $rspta_separado['id_cliente'];
$rspta_cliente = $cliente->mostrar($id_cliente);
if (!$rspta_cliente) {
    echo "Datos del cliente no encontrados.";
    exit;
}

// 6. Datos fijos de la empresa
$empresa = [
    'nombre'    => "SARCOS",
    'ruc'       => "10431554408",
    'direccion' => "Av. Alameda Peru #172",
    'telefono'  => "949325375",
    'email'     => "tienda.sarcos2@gmail.com",
];

// 7. Datos de la boleta
$boleta = [
    'numero' => $rspta_separado['numero_comprobante'] ?? $id_separado, 
    'fecha'  => $rspta_separado['fecha'] ?? date("Y-m-d"), 
];

// 8. Datos del cliente
$clienteData = [
    'nombre'    => $rspta_cliente['nombre'],
    'direccion' => $rspta_cliente['direccion'],
    'documento' => $rspta_cliente['numero_documento'],
    'telefono'  => $rspta_cliente['telefono'] ?? '', 
];

// 9. Logo en base64
$logoSrc = '';
$rutaLogo = '../reportes/logo.png';
if (file_exists($rutaLogo)) {
    $logoData = base64_encode(file_get_contents($rutaLogo));
    $logoSrc  = 'data:image/png;base64,' . $logoData;
}

// 10. Listar el detalle de los artículos
$rspta_detalle = $separado->listarDetalle($id_separado);

$subtotal = 0;
$detalleArticulos = [];
while ($reg = $rspta_detalle->fetch_object()) {
    // Ajusta nombres de campos a tu BD
    $itemSubtotal = ($reg->cantidad * $reg->monto_total) - $reg->descuento;
    $detalleArticulos[] = [
        'modelo'     => $reg->modelo,
        'nombre'     => $reg->nombre,
        'serie'      => $reg->serie,
        'cantidad'   => $reg->cantidad,
        'precio_uni' => $reg->monto_total,
        'descuento'  => $reg->descuento,
        'subtotal'   => $itemSubtotal
    ];
    $subtotal += $itemSubtotal;
}

// Si manejas IGV
$igv   = 0;
$total = $subtotal + $igv;

// 11. Función para convertir números a letras con decimales (requiere intl)
function numeroALetrasConDecimales($numero) {
    $fmt = new NumberFormatter("es", NumberFormatter::SPELLOUT);
    $numeroFormateado = number_format($numero, 2, '.', '');
    list($entero, $decimal) = explode('.', $numeroFormateado);
    $letras = ucfirst($fmt->format($entero));
    return $letras . " con " . $decimal . "/100";
}

// 12. Construir el HTML
$html = '
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Boleta de Venta</title>
  <style>
    /* Configuración de página en DOMPDF */
    @page {
      margin: 20px;
    }
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
      margin: 0;
      padding: 0;
    }

    /* Contenedor principal con un borde que cubra toda la página */
    .page-border {
      border: 1px solid #000;
      /* Ajusta la altura mínima para tu tamaño de hoja */
      padding: 10px;
      box-sizing: border-box;
    }

    /* Encabezado principal */
    .header {
      display: table;
      width: 100%;
      margin-bottom: 10px;
    }
    .header-left, .header-right {
      display: table-cell;
      vertical-align: top;
      /* Se quita el borde individual para no duplicar */
      /* border: 1px solid #000; */
      padding: 10px;
    }
    .header-left {
      width: 60%;
    }
    .header-right {
      width: 40%;
      text-align: center;
    }

    /* Logo */
    .logo img {
      width: 70px;
      display: block;
      margin-bottom: 5px;
    }
    /* Datos de la empresa */
    .empresa {
      font-weight: bold;
      font-size: 14px;
      margin-bottom: 5px;
    }
    .empresa span {
      font-weight: normal;
      font-size: 12px;
      display: block;
    }

    /* Info boleta (N° y fecha) */
    .info-boleta {
      margin-top: 5px;
      font-size: 14px;
      font-weight: bold;
    }
    .info-boleta .num {
      margin-bottom: 8px;
      font-size: 16px;
    }
    .info-boleta .label-fecha {
      background-color: #ccc;
      padding: 2px 5px;
      margin-bottom: 5px;
      display: inline-block;
      font-weight: bold;
      font-size: 12px;
    }
    .info-boleta .fecha-valor {
      font-size: 14px;
    }

    /* Datos del cliente */
    .cliente {
      /* border: 1px solid #000;  (Lo retiramos para usar el borde global) */
      margin-bottom: 10px;
      padding: 10px;
    }
    .cliente p {
      margin: 3px 0;
    }

    /* Contenedor principal de los artículos */
    .content {
      /* min-height para "empujar" hacia abajo si se desea */
      min-height: 400px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    /* Tabla de artículos */
    .tabla-articulos {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
    }
    .tabla-articulos th, .tabla-articulos td {
      border: 1px solid #000;
      padding: 6px;
      text-align: center;
    }
    .tabla-articulos th {
      background-color: #f2f2f2;
    }

    /* Totales en letras */
    .total-letras {
      margin: 10px 0;
      font-weight: bold;
      font-size: 12px;
    }

    /* Totales numéricos */
    .totales {
      width: 30%;
      float: right;
      border: 1px solid #000;
      border-collapse: collapse;
      margin-bottom: 10px;
    }
    .totales th, .totales td {
      border: 1px solid #000;
      padding: 5px;
      text-align: right;
      font-size: 12px;
    }
    .totales th {
      background-color: #f2f2f2;
      width: 60%;
    }
    .totales td {
      width: 40%;
    }

    /* Pie de página */
    .footer {
      clear: both;
      margin-top: 10px;
      text-align: center;
      font-size: 12px;
    }
  </style>
</head>
<body>
<div class="page-border">
  <!-- Encabezado -->
  <div class="header">
    <div class="header-left">
      <div class="logo">';

if (!empty($logoSrc)) {
  $html .= '<img src="' . $logoSrc . '" alt="Logo">';
}

$html .= '
      </div>
      <div class="empresa">
        ' . htmlspecialchars($empresa["nombre"]) . '
      </div>
      <span>' . htmlspecialchars($empresa["ruc"]) . '</span>
      <span>Dirección: ' . htmlspecialchars($empresa["direccion"]) . '</span>
      <span>Teléfono: ' . htmlspecialchars($empresa["telefono"]) . '</span>
      <span>Email: ' . htmlspecialchars($empresa["email"]) . '</span>
    </div>
    <div class="header-right">
      <div class="info-boleta">
        <div class="num">N°: 000' . htmlspecialchars($boleta["numero"]) . '</div>
        <div class="label-fecha">FECHA</div>
        <div class="fecha-valor">' . htmlspecialchars($boleta["fecha"]) . '</div>
      </div>
    </div>
  </div>

  <!-- Datos del Cliente -->
  <div class="cliente">
    <p><strong>CLIENTE:</strong> ' . htmlspecialchars($clienteData["nombre"]) . '</p>
    <p><strong>Domicilio:</strong> ' . htmlspecialchars($clienteData["direccion"]) . '</p>
    <p><strong>N° Documento:</strong> ' . htmlspecialchars($clienteData["documento"]) . '</p>
    <p><strong>Teléfono:</strong> ' . htmlspecialchars($clienteData["telefono"]) . '</p>
  </div>

  <!-- Contenido principal -->
  <div class="content">
    <!-- Tabla de artículos -->
    <table class="tabla-articulos">
      <thead>
        <tr>
          <th>MODELO</th>
          <th>DESCRIPCIÓN</th>
          <th>SERIE</th>
          <th>CANTIDAD</th>
          <th>P.U.</th>
          <th>DSCTO</th>
          <th>SUBTOTAL</th>
        </tr>
      </thead>
      <tbody>';

foreach ($detalleArticulos as $item) {
    $html .= '<tr>
        <td>' . htmlspecialchars($item["modelo"]) . '</td>
        <td>' . htmlspecialchars($item["nombre"]) . '</td>
        <td>' . htmlspecialchars($item["serie"]) . '</td>
        <td>' . number_format($item["cantidad"], 0) . '</td>
        <td>' . number_format($item["precio_uni"], 2) . '</td>
        <td>' . number_format($item["descuento"], 2) . '</td>
        <td>' . number_format($item["subtotal"], 2) . '</td>
      </tr>';
}

$html .= '
      </tbody>
    </table>

    <!-- Total en letras -->
    <div class="total-letras">
      *' . strtoupper(numeroALetrasConDecimales($total)) . ' SOLES*
    </div>

    <!-- Totales numéricos -->
    <table class="totales">
      <tr>
        <th>SUBTOTAL</th>
        <td>S/. ' . number_format($subtotal, 2) . '</td>
      </tr>
      <tr>
        <th>IGV</th>
        <td>S/. ' . number_format($igv, 2) . '</td>
      </tr>
      <tr>
        <th>TOTAL</th>
        <td>S/. ' . number_format($total, 2) . '</td>
      </tr>
    </table>
  </div>

  <!-- Pie de página -->
  <div class="footer">
    Gracias por su compra.
  </div>
</div>
</body>
</html>
';

// 13. Configurar Dompdf
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();

// 14. Mostrar o descargar
$dompdf->stream("boleta_" . $boleta["numero"] . ".pdf", ["Attachment" => 0]);
?>
