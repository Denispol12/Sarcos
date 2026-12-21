<?php
// Asegúrate de que este archivo no tenga espacios ni líneas en blanco antes de la etiqueta de apertura

require_once "../modelos/Credito.php";
require_once "../modelos/Cliente.php";
require_once "../modelos/Plan_pago.php";
require_once "../modelos/Pago_credito.php";
require_once "../modelos/Tienda.php";

require '../vendor/autoload.php';  // Dompdf instalado vía Composer

use Dompdf\Dompdf;
use Dompdf\Options;


if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificamos si el usuario está autenticado
if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
}

// Recibimos el id del pago
$id_ticket_credito = isset($_GET["id"]) ? limpiarCadena($_GET["id"]) : "";
if (empty($id_ticket_credito)) {
    echo "No se recibió id_ticket_credito.";
    exit;
}

// Instanciamos los modelos
$credito      = new Credito();
$cliente      = new Cliente();
$planPago     = new PlanPago();
$pago_credito = new PagoCredito();

// Obtenemos los datos del pago
//$rspta_pago2_no = $pago_credito->mostrar($id_pago_credito);
$rspta_pago = $pago_credito->mostrart($id_ticket_credito);

if (!$rspta_pago) {
    $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/ticket_credito.php?id=" . $id_ticket_credito;
    header("Location: $url");
    exit;
}

$id_credito = $rspta_pago['id_credito'];

// Obtenemos datos del crédito
$rspta_credito = $credito->mostrar($id_credito);

// Obtenemos datos del cliente
$clienteData = $cliente->mostrar($rspta_credito['id_cliente']);

// Opcional: convertir logo a base64
$logoSrc = '';
//$rutaLogo = __DIR__ . '/../reportes/logo.png';
$rutaLogo = __DIR__ . '/../files/logo/sarcos.png';

if (file_exists($rutaLogo)) {
    $logoData = base64_encode(file_get_contents($rutaLogo));
    $logoSrc  = 'data:image/png;base64,' . $logoData;
}

// Detalle de artículos del crédito
$rspta_detalle = $credito->listarDetalle($id_credito);

// Iniciamos la generación del HTML (formato ticket ~80mm)
ob_start();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Recibo de Cobranza #<?php echo htmlspecialchars($rspta_pago['num_comprobante']); ?></title>
    <style>

        /* Define márgenes del PDF (top right bottom left) en mm */
        @page {
            size: 80mm auto;   /* ancho fijo en mm, alto automático */
            margin: 4mm 3mm 4mm 3mm;
            /* arriba derecha abajo izquierda */
        }

        /* Estilos ticket ancho ~80mm */
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 16px;
            margin: 0;
            padding: 0;
            color: #000;
        }

        .ticket {
            width: 100%;
            padding: 0mm;
            box-sizing: border-box;
        }

        .center {
            text-align: center;
        }

        .logo img {
            max-width: auto;
            height: 15mm;
            display: block;
            margin: 0 auto 4px;
        }

        .empresa h2 {
            font-size: 16px;
            margin: 0;
        }

        .empresa p {
            font-size: 14px;
            margin: 0;
            line-height: 1.1;
        }

        .numero {
            font-weight: bold;
            font-size: 14px;
            margin-top: 6px;
        }

        .line {
            border-top: 1px dashed #333;
            margin: 6px 0;
        }

        .datos,
        .items,
        .totales {
            width: 100%;
            font-size: 14px;
        }

        .datos td {
            padding: 2px 0;
            vertical-align: top;
        }

        .items th,
        .items td {
            font-size: 12px;
            padding: 3px 0;
        }

        .items th {
            text-align: left;
        }

        .items td.cant {
            width: 12mm;
            text-align: center;
        }

        .items td.desc {
            padding-left: 6px;
            text-align: left;
        }

        .items td.imp {
            text-align: right;
            width: 20mm;
        }

        .totales td {
            padding: 3px 0;
        }

        .bold {
            font-weight: bold;
        }

        .small {
            font-size: 12px;
        }

        .qr {
            text-align: center;
            margin-top: 6px;
            font-size: 12px;
            word-break: break-all;
        }

        .cuotas {
            margin-top: 6px;
            font-size: 12px;
        }

        .anulado {
            color: red;
            font-weight: bold;
            text-align: center;
            margin-top: 6px;
        }

        

        
    </style>
</head>

<body>
    <div class="ticket">
        <?php if ($logoSrc): ?>
            <div class="logo center"><img src="<?php echo $logoSrc; ?>" alt="logo"></div>
        <?php endif; ?>

        <div class="empresa center">
            <!-- <h2 style="font-size: 28px;"><?php echo htmlspecialchars("SARCO'S"); ?></h2>
            <P style="font-size: 12px;">WORLD ORIENTS</P> -->
            <p><?php echo htmlspecialchars($rspta_pago['nombre_tienda']); ?> Tingo María - Huánuco</p>
            <p>Telf: 914 278 559 / 992 345 907</p>
            <p class="numero">RECIBO DE COBRANZA N° <?php echo htmlspecialchars($rspta_pago['num_comprobante']); ?></p>
        </div>

        <div class="line"></div>

        <table class="datos">
            <tr>
                <td>Fecha:</td>
                <td style="text-align:right;"><?php echo htmlspecialchars($rspta_pago['fecha_pago']); ?></td>
            </tr>
            <tr>
                <td>Crédito N°:</td>
                <td style="text-align:right;"><?php echo htmlspecialchars($id_credito); ?></td>
            </tr>
        </table>

        <div class="line"></div>

        <table class="datos">
            <tr>
                <td><strong>Cliente:</strong></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($clienteData['nombre'] ?? ''); ?></td>
            </tr>
            <tr>
                <td><strong>Doc:</strong></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($clienteData['numero_documento'] ?? ''); ?></td>
            </tr>
            <tr>
                <td><strong>Dirección:</strong></td>
                <td style="text-align:right;"><?php echo htmlspecialchars($clienteData['direccion'] ?? ''); ?></td>
            </tr>
        </table>

        <div class="line"></div>

        <table class="items" cellpadding="0" cellspacing="0">
            <thead>
                <tr>
                    <th class="cant">Cant</th>
                    <th class="desc">Descripción</th>
                    <th class="imp">Importe</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($rspta_detalle && $rspta_detalle->num_rows > 0) {
                    while ($r = $rspta_detalle->fetch_object()) {
                        $desc = htmlspecialchars(trim($r->nombre . (isset($r->modelo) ? ' ' . $r->modelo : '') . (isset($r->marca) ? ' ' . $r->marca : '')));
                        $cant = (int)$r->cantidad;
                        // si en tu detalle no tienes precio, puedes cambiar a otro campo
                        $imp  = isset($r->monto_total) ? number_format((float)$r->monto_total, 2) : number_format(0, 2);
                        echo "<tr>";
                        echo "<td class='cant'>{$cant}</td>";
                        echo "<td class='desc'>{$desc}</td>";
                        echo "<td class='imp'>S/ {$imp}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' class='center small'>-- Sin detalle --</td></tr>";
                }
                ?>
            </tbody>
        </table>

        <div class="line"></div>

        <table class="totales">
            <tr>
                <td>Total Pagado:</td>
                <td style="text-align:right;" class="bold">S/ <?php echo number_format($rspta_pago['monto_pago'], 2); ?></td>
            </tr>
            <tr>
                <td>Deuda Restante:</td>
                <td style="text-align:right;">S/ <?php echo number_format($rspta_pago['deuda_restante'], 2); ?></td>
            </tr>
        </table>

        <?php
        // Mostrar plan de cuotas (si aplica)
        $plan = $planPago->listarPlanPago($id_credito);
        if ($plan && $plan->num_rows > 0) {
            echo '<div class="cuotas"><strong>Plan de Pagos:</strong><br>';
            while ($p = $plan->fetch_object()) {
                $estado = strtoupper($p->estado);
                echo '<div style="display:flex;justify-content:space-between;">';
                echo '<span>' . htmlspecialchars($p->num_cuota . '   -   ' . $p->fecha_programada) . '</span>' . '   ';
                echo '<span>' . '-   S/.' . number_format((float)$p->monto_cuota, 2) . ' -  ' . $estado . '</span>';
                echo '</div>';
            }
            echo '</div>';
        }
        ?>

        <div class="line"></div>

        <div class="qr">
            <?php
            // Generar texto para QR (ajusta campos si lo deseas)
            $ruc = '20400000000'; // reemplaza si tienes emisor.ruc real
            $tipo_doc = '99';
            $serie = 'CR';
            $correl = $rspta_pago['num_comprobante'];
            $igv = 0;
            $total = number_format($rspta_pago['monto_pago'], 2, '.', '');
            $fecha = date('Y-m-d', strtotime($rspta_pago['fecha_pago']));
            $tipodoccliente = ($clienteData['documento']) ?? '';
            $nro_doc_cliente = $clienteData['numero_documento'] ?? '';
            // $texto_qr = implode('|', [$ruc, $tipo_doc, $serie, $correl, $igv, $total, $fecha, $tipodoccliente, $nro_doc_cliente]);
            // echo nl2br(htmlspecialchars($texto_qr));
            ?>
        </div>

        <?php if (isset($rspta_pago['anulado']) && $rspta_pago['anulado'] == 's'): ?>
            <div class="anulado">*** ANULADO ***</div>
        <?php endif; ?>

        <div class="center small" style="margin-top:6px; font-size:14px;">
            Gracias por su pago<br>
            <?php echo htmlspecialchars($rspta_pago['fecha_pago']); ?>
        </div>
    </div>
</body>

</html>
<?php
// Capturamos el HTML generado y limpiamos el búfer de salida
$html = ob_get_clean();
if (ob_get_length()) {
    ob_end_clean();
}

// Generamos el PDF con Dompdf en tamaño ticket (~80mm ancho)
$dompdf = new Dompdf();

// --- Configurar tamaño personalizado evitando el error de indices ---
$width_mm  = 80;   // ancho del ticket en mm (ajusta si necesitas otro ancho)
$height_mm = 800;  // altura máxima en mm (evita cortar; ajusta según tu contenido)

// Conversión mm -> puntos (pt). 1 mm ≈ 2.83465 pt
$width_pt  = (int) round($width_mm  * 2.83465);
$height_pt = (int) round($height_mm * 2.83465);

// Dompdf espera un array [x0, y0, x1, y1]
$paper_box = array(0, 0, $width_pt, $height_pt);

// Establecer papel con box de 4 valores y orientación portrait (o 'landscape' si lo quieres)
$dompdf->setPaper($paper_box, 'portrait');

// Cargar, renderizar y enviar
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("recibo_" . $id_ticket_credito . ".pdf", array("Attachment" => 0));
exit;
