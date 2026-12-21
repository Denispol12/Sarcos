<?php
// Iniciamos el buffer de salida
ob_start();
if (strlen(session_id()) < 1)
    session_start();

// Validación de sesión y permisos
if (!isset($_SESSION['nombre'])) {
    // No imprimir salida; redirigir o terminar sin generar PDF
    exit("Debe ingresar al sistema correctamente para visualizar el reporte");
} elseif ($_SESSION['ventas'] != 1) {
    exit("No tiene permiso para visualizar el reporte");
} else {
    // Definición de constantes
    define('EMPRESA', "SARCO'S");
    define('DOCUMENTO', "10431554408");
    define('DIRECCION', "Av. Alameda Perú #172");
    define('TELEFONO', "949325375");
    define('EMAIL', "tienda.sarcos22@gmail.com");
    define('LOGO', "logo.png");
    define('EXT_LOGO', "png");

    // Validación y sanitización del ID de venta
    $ventaId = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
    if (!$ventaId) {
        exit("ID de venta no válido");
    }

    require('Factura.php');
    require_once "../modelos/Venta.php";
    $venta = new Venta();
    try {
        $rsptav = $venta->ventacabecera($ventaId);
        $regv = $rsptav->fetch_object();

        if (!$regv) {
            exit("No se encontró la venta con el ID proporcionado.");
        }

        // Configuración de la factura
        $pdf = new PDF_Invoice('p', 'mm', 'A4');
        $pdf->AddPage();
        $pdf->addSociete(
            mb_convert_encoding(EMPRESA, 'ISO-8859-1', 'UTF-8'),
            mb_convert_encoding(DOCUMENTO . "\n" .
                "Dirección: " . DIRECCION . "\n" .
                "Teléfono: " . TELEFONO . "\n" .
                "Email: " . EMAIL, 'ISO-8859-1', 'UTF-8'),
            LOGO,
            EXT_LOGO
        );

        $pdf->fact_dev(
            mb_convert_encoding("$regv->id_comprobante", 'ISO-8859-1', 'UTF-8'),
            mb_convert_encoding("$regv->numero_comprobante", 'ISO-8859-1', 'UTF-8')
        );
        $pdf->temporaire("");
        $pdf->addDate($regv->fecha);
        $pdf->addClientAdresse(
            mb_convert_encoding($regv->cliente, 'ISO-8859-1', 'UTF-8'),
            mb_convert_encoding("Domicilio: " . $regv->direccion, 'ISO-8859-1', 'UTF-8'),
            mb_convert_encoding("N° Documento: " . $regv->numero_documento, 'ISO-8859-1', 'UTF-8'),
            mb_convert_encoding("Email: " . $regv->email, 'ISO-8859-1', 'UTF-8'),
            mb_convert_encoding("Teléfono: " . $regv->telefono, 'ISO-8859-1', 'UTF-8')
        );

        $cols = array(
            "MODELO" => 30,
            "DESCRIPCION" => 30,
            "SERIE" => 41,
            "CANTIDAD" => 22,
            "P.U." => 25,
            "DSCTO" => 20,
            "SUBTOTAL" => 22
        );
        $pdf->addCols($cols);
        $cols = array(
            "MODELO" => "L",
            "DESCRIPCION" => "C",
            "SERIE" => "C",
            "CANTIDAD" => "C",
            "P.U." => "R",
            "DSCTO" => "R",
            "SUBTOTAL" => "C"
        );
        $pdf->addLineFormat($cols);

        $y = 85;
        $rsptad = $venta->ventadetalles($ventaId);
        while ($regd = $rsptad->fetch_object()) {
            $line = array(
                "MODELO" => mb_convert_encoding($regd->modelo, 'ISO-8859-1', 'UTF-8'),
                "DESCRIPCION" => mb_convert_encoding($regd->articulo, 'ISO-8859-1', 'UTF-8'),
                "SERIE" => mb_convert_encoding($regd->serie, 'ISO-8859-1', 'UTF-8'),
                "CANTIDAD" => "$regd->cantidad",
                "P.U." => number_format($regd->precio_venta, 2, '.', ''),
                "DSCTO" => number_format($regd->descuento, 2, '.', ''),
                "SUBTOTAL" => number_format($regd->subtotal, 2, '.', '')
            );
            $size = $pdf->addLine($y, $line);
            $y += $size + 2;
        }

        // Conversión de números a letras (sin imprimir directamente)
        require_once "Letras.php";
        $V = new EnLetras();
        $V->substituir_un_mil_por_mil = true;
        $total =$regv->total_venta;
        $con_letra = strtoupper($V->ValorEnLetras($total, "SOLES"));
        // Agregar al PDF si deseas, usando un método interno de la clase, en lugar de echo
        $pdf->addCadreTVAs("---" . mb_convert_encoding($con_letra, 'ISO-8859-1', 'UTF-8'));

        // Mostramos el impuesto y otros datos en el PDF
        $pdf->addTVAs($regv->impuesto, $regv->total_venta, "S/ ");
        $pdf->addCadreEurosFrancs("IGV" . " $regv->impuesto %");

        // Limpia el buffer antes de enviar el PDF
        ob_end_clean();
        $pdf->Output('Reporte de Venta', 'I');

    } catch (Exception $e) {
        // En caso de error, asegurarse de que no se ha enviado salida previa
        ob_end_clean();
        exit("Error al generar el reporte: " . $e->getMessage());
    }
}
?>
