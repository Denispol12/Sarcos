    <?php
    // Asegúrate de que este archivo no tenga espacios ni líneas en blanco antes de la etiqueta de apertura

    require_once "../modelos/Credito.php";
    require_once "../modelos/Venta.php";
    require_once "../modelos/Cliente.php";
    require_once "../modelos/Plan_pago.php";
    require_once "../modelos/Tienda.php";

    require '../vendor/autoload.php';  // Dompdf instalado vía Composer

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
    $id_venta = isset($_GET["id"]) ? limpiarCadena($_GET["id"]) : "";
    if (empty($id_venta)) {
        echo "No se recibió id_venta$id_venta.";
        exit;
    }

    // Instanciamos los modelos
    $venta       = new Venta();
    $cliente      = new Cliente();
    $planPago     = new PlanPago();

    // Obtenemos los datos del pago
    // $rspta_venta = $pago_venta->mostrar($id_venta);
    // if (!$rspta_venta) {
    //     echo "Pago no encontrado.";
    //     exit;
    // }
    // $id_venta = $rspta_venta['id_venta'];

    // Obtenemos datos del crédito
    $rspta_venta = $venta->mostrar($id_venta);

    // Obtenemos datos del cliente
    $clienteData = $cliente->mostrar($rspta_venta['id_cliente']);

    // Opcional: convertir logo a base64
    $logoSrc = '';
    //$rutaLogo = __DIR__ . '/../reportes/logo.png';
    $rutaLogo = __DIR__ . '/../files/logo/sarcos.png';

    if (file_exists($rutaLogo)) {
        $logoData = base64_encode(file_get_contents($rutaLogo));
        $logoSrc  = 'data:image/png;base64,' . $logoData;
    }

    // Detalle de artículos del crédito
    $rspta_detalle = $venta->listarDetalle($id_venta);

    // Iniciamos la generación del HTML (formato ticket ~80mm)
    ob_start();
    ?>
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Recibo de Venta #<?php echo htmlspecialchars($rspta_venta['id_venta']); ?></title>
        <style>
            .texto {
                font-size: 3.1mm !important;
            }

            .texto3mm {
                font-size: 2.7mm !important;
            }

            .texto-mini {
                font-size: 2.4mm;
            }

            .negrita {
                font-weight: bolder;
            }

            .titulo {
                font-weight: bolder;
                font-size: 4.5mm;
            }

            .centrado {
                text-align: center;
            }

            .centrado img {
                display: block;
                margin: 0 auto;
            }

            .importe {
                text-align: right;
            }

            .sinespacios {
                margin: 0;
                padding: 0;
            }

            th,
            td {
                padding-left: 1mm;
                padding-right: 1mm;
            }

            .sinmargen {
                margin: 0;
            }

            .resaltado {
                font-size: 2.8mm !important;
                font-weight: bold;
            }

            .resaltado4mm {
                font-weight: bold;
                font-size: 4mm !important;
            }

            .resaltado5mm {
                font-weight: bold;
                font-size: 4.5mm !important;
            }

            .resaltado6mm {
                font-weight: bold;
                font-size: 5.4mm !important;
            }

            .sinResaltado {
                font-size: 3.1mm !important;
                font-weight: normal !important;
            }

            body.receipt .sheet {
                width: 70.5mm;
                height: auto;
            }

            /*  sheet size */
            @page {
                size: 58mm auto;
                margin: 0;
            }

            /* output size */
            @media print {
                body.receipt {
                    width: 70.5mm;
                    height: auto;
                }
            }

            /* fix for Chro */

            .contenedor-comprobante {
                position: relative;
                z-index: 1;
            }

            .linea {
                border: 1px solid grey;
                border-collapse: collapse;
            }

            .marca-agua {
                position: absolute;
                z-index: -1;
                font-size: 4em;
                font-family: Arial;
                color: white;
                text-shadow: -1px 1px 0 #000, 1px 1px 0 #000, 1px -1px 0 #000, -1px -1px 0 #000;
                display: flex;
                align-items: center;
                justify-content: center;
                top: 0;
                right: 0;
                bottom: 0;
                left: 0;
                transform: rotate(-60deg)
            }

            @media print {

                body * {
                    visibility: hidden;
                }

                #pdfDocumento,
                #pdfDocumento * {
                    visibility: visible;
                }

                #pdfDocumento {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 58mm;
                    margin: 0;
                    padding: 0;
                }

                button {
                    display: none;
                }

            }
        </style>
    </head>

    <body>
        <form name="comprobante" class="form-horizontal ng-pristine ng-valid">
            <div class="col-md-12 table-responsive" style="padding-left:0">
                <div id="pdfDocumento" style="width:58mm; border:none; border-width: thin; margin:auto; margin-top:0px">

                    <meta name="viewport" content="width=device-width">

                    <title></title>

                    <section class="sheet" style="font-family:Consolas">
                        <div class="texto">
                            <div class="">

                                <div class="centrado">
                                    <img style="max-height:120px; max-width:230px;"
                                        src=<?php echo $logoSrc; ?> alt="logo">
                                </div>

                                <div class="centrado">
                                    <div class="titulo">TODOS TUS PRODUCTOS EN UN SOLO LUGAR</div>
                                    <div class="texto3mm">
                                        <div>SARCO CALDERON SALOMON | AV. RAYMONDI N° 713, HUANUCO -
                                            LEONCIO
                                            PRADO - RUPA RUPA</div>
                                        <div>RUC: 10431554408</div>
                                        <div>TF: 949325375</div>
                                        </div>
                                        <div></div>
                                    </div>
                                </div>

                                <div class="centrado">
                                    <div class="texto3mm">RECIBO DE VENTA </div>
                                    <div>
                                        <span>N°: <?php echo htmlspecialchars($rspta_venta['numero_comprobante']); ?></span>
                                    </div>
                                    <div>Emisión: <?php echo htmlspecialchars($rspta_venta['fecha'] ?? ''); ?></div>

                                </div>
                                <hr class="sinmargen">


                                <div>
                                    <div class="resaltado"><span class="sinResaltado">Cliente:</span> <?php echo htmlspecialchars($clienteData['nombre'] ?? ''); ?></div>
                                    <div class="resaltado"><span class="sinResaltado">DNI: </span> <?php echo htmlspecialchars($clienteData['numero_documento'] ?? ''); ?></div>
                                </div>

                                <div><span class="negrita">Forma de pago:</span> <?php echo htmlspecialchars($rspta_venta['id_comprobante'] ?? ''); ?></div>
                                <hr class="sinmargen">

                                <div width="100%">
                                    <table width="100%">
                                        <tbody>
                                            <tr>
                                                <th>Cant.</th>
                                                <th>Concepto</th>
                                                <th>P.U.</th>
                                                <th>Importe</th>
                                            </tr>
                                        <tbody>
                                        <tbody>
                                            <?php
                                            if ($rspta_detalle && $rspta_detalle->num_rows > 0) {
                                                while ($r = $rspta_detalle->fetch_object()) {
                                                    $desc = htmlspecialchars(trim($r->articulo . (isset($r->modelo) ? ' ' . $r->modelo : '') . (isset($r->marca) ? ' ' . $r->marca : '')));
                                                    $cant = (int)$r->cantidad;
                                                    // si en tu detalle no tienes precio, puedes cambiar a otro campo
                                                    $imp  = isset($r->precio_venta) ? number_format((float)$r->precio_venta, 2) : number_format(0, 2);
                                                    $sub  = isset($r->subtotal) ? number_format((float)$r->subtotal, 2) : number_format(0, 2);
                                                    echo "<tr>";
                                                    echo "<td width='15%' class='importe'>{$cant}</td>";
                                                    echo "<td width='50%'>{$desc}</td>";
                                                    echo "<td width='15%' class='importe'>{$imp}</td>";
                                                    echo "<td width='20%' class='importe'>{$sub}</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='3' class='center small'>-- Sin detalle --</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>

                                <div>
                                    <table width="100%" style="table-layout:fixed;border-collapse:collapse;">
                                        <tr>
                                            <td width="70%" class="importe">Op. Gravadas S/</td>
                                            <td width="30%" class="importe">0.00</td>
                                        </tr>

                                        <tr>
                                            <td class="importe">Op. Inafectas S/</td>
                                            <td class="importe">0.00</td>
                                        </tr>

                                        <tr>
                                            <td class="importe">Op. Exoneradas S/</td>
                                            <td class="importe"><?php echo number_format($rspta_venta['total_venta'], 2); ?>0</td>
                                        </tr>

                                        <tr>
                                            <td class="importe">IGV S/</td>
                                            <td class="importe">0.00</td>
                                        </tr>

                                        <tr>
                                            <td class="importe">ICBPER S/</td>
                                            <td class="importe">0.00</td>
                                        </tr>

                                        <tr>
                                            <td class="importe resaltado4mm">Importe Total S/</td>
                                            <td class="importe resaltado5mm"><?php echo number_format($rspta_venta['total_venta'], 2); ?></td>
                                        </tr>
                                    </table>

                                    <hr class="sinmargen">
                                    <div class="centrado">
                                        <div class="texto3mm">BIENES Y/O SERVICIOS TRANSFERIDOS/PRESTADOS EN LA AMAZONÍA
                                            PARA
                                            SER CONSUMIDOS EN LA MISMA</div>
                                        <!-- <img height="140mm"
                                            src="data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAgGBgcGBQgHBwcJCQgKDBQNDAsLDBkSEw8UHRofHh0aHBwgJC4nICIsIxwcKDcpLDAxNDQ0Hyc5PTgyPC4zNDL/2wBDAQkJCQwLDBgNDRgyIRwhMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjIyMjL/wAARCABkAGQDASIAAhEBAxEB/8QAHwAAAQUBAQEBAQEAAAAAAAAAAAECAwQFBgcICQoL/8QAtRAAAgEDAwIEAwUFBAQAAAF9AQIDAAQRBRIhMUEGE1FhByJxFDKBkaEII0KxwRVS0fAkM2JyggkKFhcYGRolJicoKSo0NTY3ODk6Q0RFRkdISUpTVFVWV1hZWmNkZWZnaGlqc3R1dnd4eXqDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uHi4+Tl5ufo6erx8vP09fb3+Pn6/8QAHwEAAwEBAQEBAQEBAQAAAAAAAAECAwQFBgcICQoL/8QAtREAAgECBAQDBAcFBAQAAQJ3AAECAxEEBSExBhJBUQdhcRMiMoEIFEKRobHBCSMzUvAVYnLRChYkNOEl8RcYGRomJygpKjU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6goOEhYaHiImKkpOUlZaXmJmaoqOkpaanqKmqsrO0tba3uLm6wsPExcbHyMnK0tPU1dbX2Nna4uPk5ebn6Onq8vP09fb3+Pn6/9oADAMBAAIRAxEAPwD3+iivnzUNQhtbfxL4g8QeKvGsMEXii60u3t9I1AKqKAXX5XOAANw4PpxQB9B0V8+afqEN1b+GvEHh/wAVeNZoJfFFrpdxb6vqAZXUgO3yocEEbRyfXiun1q21LxPrOvI/ifUtOn0+3uDa3ej37Q6XEsbHYl2/JW4BbMgGMIARQB65RXk+q3/iTQvhZZahq93PqF9YSxz2dz4dkkljuI0gLI92zYLwsQTIRgEFcV0lzq2paz4F8O3CahpumT62lsl1JLM0LBZosuLU5J8/J+QHPTnNAHaUV4/4q1Xxh4O+Iei/2RYa5rmiR6VBa3n7ma53YlbfJ8pCm4KKPmP97ng1JqHiDUtZuPEut29xqWjQW/he6jj0i/dre7EykuLpYQSNmDsEmc7gR2oA9cor50l1TUpNG8G6XYePJLmDV72yOoNHq7PqkE0q7ZEGDhYFGOGBIc85rq/FVzrH/CPaLpH/AAkv/M1waR9t0i+f7T9n2Mu24f8A5+O7jGM4OKAPYKK+eP7X8N/8Jl/wi/8Awl/xO+3f2h/Z/mf2lH5fmeZ5ec5ztz3xnHavR/hPJef2d4ls7zUr7UPsHiC6s4Zr6cyyeWgQKCx/E8YGSeKAPQKKKKACvnzUNPhurfxL4f8AEHhXxrNBL4outUt7jSNPDK6kFF+ZxggjceB6c19B14J4g8N+KrXx1O+qfFC00nS7q9a4W0bX5YJ0tWlPCIw2ghcgfw5GO1AFfT9Phtbfw14f8P8AhXxrDBF4otdUuLjV9PCqigBG+ZBgADaeR68116eItSjuLvRk8N6as974oe2urJbFg0+mOdr3jpnLBj8plIKHoaj1mzs4fh48Gh+NPEeqb9QO3VrbVBP9lkMRA+0TJ9y2Xhn7jIPeuc0/TfFWjXHhq1uG1LWtUuNYtbuTxBYGW4gOmMQDbtcEBtm4eYU+5ghu9AHd+I47PxH4ej0P+zfFel2KaqNK2aZAIN0YQpvI5BtMHrjHA44rgLrWbzwtp0Fnob2OoaJYeIF0pZvFhMslneIMB42QhY7dEUEHhlJbjFZZ8a+NvCXxc1t7iDWb7S1uJ5ZLSdJpVisPP5miQsFACrhX+6M4qTWfCuj+I/GT6dFr19ZWPiHSj4hsba+vEjjbUZ5CsalcEHg4wuXwDhjQAf25Z33iH7ZqPxC1y3sZ7v7DcQ6frQTy7xny00SscCwAJCufmHHFSakmpaZ4VW9e9kmnl8W/YLXVNalZlu9MKEossvWS1cjcwHyHkgVl6v4Xs/B3jLwX4LlsbG8+1XdjfX11NEJJGkaQxSQq+Bm3O3IRlzk5J7V6Xq2m+FZLe+0u4bWdT0vRLiTXpGjMU1pA0IKnTxkbVCr/AMsMDCnqKAOYe5htfCtpe6p4Y8MaTPdeI00pdUsbAQKlqyZ+2W0rcgg5ZJfu8A44oe9m1DwraXGl6VJqcGieOELSaVbmae9hhTP2iQrxJK4IzJwGJHSt/wAReItN8T+BdAt7fw3JaaXqmsW+kRx6nYrG0UMsRAntgCVUhW+R+QMHg1iQyf8ACOajq+h6RqUCf2bp8zXiaZPiNdOjOx5SFxjVeB8xATGM0AZ/9keG/wDhMv8AhKP+EQ+J327+0P7Q8v8As2Py/M8zzMYxnbntnOO9ej/CeO8/s7xLeXmm32n/AG/xBdXkMN9AYpPLcIVJU/iOMjIPNcB4L8Zax4j1HxDqN5NrieFtN8P3NrDcws4kbyyrLIzFihu/LJJYY59q9b8Cz6ldeFbW4v5Y5oJUR9PkLM072pRTGbgngzkZ3lflz0oA6SiiigArx/XdA8N2P9p3nj/V7G4voNVl1iwh+0xvcyWa5MdrtmGTGSHHlr8pPQ9a9gr5s8a6lNqfxsh0vVF8P6jBqCLoytagzNaQyXLLuO44jukBPOCBkcUAdXYWuj32nW3iP7RPb6JPqCxf2Z4adEso7dgH3alF90MEO2Y5wF2jpVDStZ8YQ6je6HpzwPompa3Jb26RGY3trp0hCLc2wU7UtlTGyQAoG9qr6N4Rs9C8ZJpVneeK/wCxPtYt5tHaUeZcSeYFa5lhChXsGQBGkIyTx0ru/CWuQ6zceJreytfD9t4i0i4utL02NYwjC1iKiLeAS/lbyM7cLxwAaAMvxFoH9qfDzxHLeavBLfaNFc20N/pdzuuZreGI7be8kIJZiSWkQYBODxXMaRHZw/DzwtL/AGbfPfalqtppX2/WoAbm1jkiHz2MnVI1PzRHkA5OKsLf3k3h7xPq+q3elaXs1C60XVrK1kMFtdRhN00sCN9+9bkKznBAAI4rbs9D03w14V0rxBZXXiDWYLi3hOm2+tSLcWmmMyb4riVQAIUjCgNIp+VScdaAOY8QXsOn3E/hnS9K1m+8RLcMW17xRbiVrK1yY/tEVwvzxxI4DrJjauWbrWej+NtM0a71S9so5vDsqPpGpLpsUzNdwld0uprn5JHdAcXDHB4yMVsPpmmx/Fy0uPEni6RYL3Qk1CeRtSUWk7PPlrVC4w1qw3YjOcr3qTxZqtn/AMIbrmkadYfED7D5s91b3tvCPsXl+WyrGjqcfYsYIUDG3mgCPw/pnhXWfCsHiCy8XeILaDSL1U0238S6lEloLqJA8QKgEbMEDCkNtDYxXR6VdaP43069s9Bt/Dlvrc8sljr80SIklxbsALma2ZMsys7Ao8nBP3hmuU0DxFDa+FfCPh+48N+H9Rg1DU7NJLiCxE1oiyIEIlYnAvgOWGD8pqOz1Wz8Lad4t/siwg+3f8JLeWt5/Z8I+22elY+eSLaQY1QqNrH5FbGaANTTPDGm6h4V8UPcajrOlaX4euLvTZLTRJ1gW9ht0GZZkI2yTupwzcBsKMDFel/D77Z/whth5/kfYfKj/svZnzPsflp5XnZ487H3tvy56V45ZT6br/gXUvEFxL4uh0uK9l0+S30FlVrmERBzdXqnKvKynEkmcH5eK9j+H32z/hDbDz/I+w+VH/ZezPmfY/LTyvOzx52Pvbflz0oA6iiiigAry+/sPB/in7TqOnWljpGt6V4gaC3ubiOG3+2ajFllR2XLSRu7AkDDtjsRXqFePyWGj32nah/YdprlxfQeNZJ13Ro8ceoqOHl2ci0BI3H74FAGBHD5Px10/wA3Wtc1S+e0je+/sa68+O1uDc/vIH7paKeqNyARnrVM+J9S0b4l634rsNO0ZoLK9n0rULGwgY3ZtUm8yS8aMEDOAFMrELuwCKEfQfDHjq71S9svHkPiKJ3v9SXTYkW0lUS7pWXOHa1LqcFjyuMnNaniPw5Z/wBnR6hp0k9rY+MpQ9vcowS9+2XgLLBMyjH2LGCyDc24d6ANeHQv+Ex+Hmr/APCL6V5X9s6rNfP/AMJVb7dvnRczW3lg4xuXY3P8XJqOA6lpnhWK38Ya/wCHx4d0FBAY9EvG8+7mgTH2SYSfJIHQNui4JO3oM1ykfjLxh4I8Zafp0s1jrNjpOlR2t9baM01xHb28Um2SR13ALcKFwWbAAIzjNGs+FdH8R+Mn06LXr6ysfEOlHxDY219eJHG2ozyFY1K4IPBxhcvgHDGgDcng1L4iW8tvo0Xw1mglsilnHIrNf2NqRhAQu4RugccD5VbpVPxpoHiTQvBvh6LXNXvv+Pu20NrDw9cyeXcWfltn924G+4bBX+6RtGKz9M1mz+EvjLRvDmmPod59q8hda1OYiSS2kaQJPEsqldka+WGCuMgnJrs/Gum6la28OqWTal4i0s3q6zpq2pa7nS/wzRKcDaLELjhTuywweaADSfg5ptro1jf6NqfiCGeJ49Us9O1SdVgS6Cgp58apkEHCtj5sZANZ+peCodA1lXtZ5L3xF4pf7Jr1pC4kW2tblj9ouIUCh0RXGFd9yjOGyazNCXxJfeIdMvNR8WX1vfT6rFdXEP8AaMiabHGzgtp+1uRdgkjyDwErq5dc1KTxV4rOqWumtpdlo94F1rQo2N3AqP8A8e7TsdqzquXMfGG2mgDA0zwxpuoeFfFD3Go6zpWl+Hri702S00SdYFvYbdBmWZCNsk7qcM3AbCjAxXofw0v/ALd4Nt/Ku7G4sYNsFj9mk3yR26xp5aXHYXAB+cLwDjFeKWU83jPRtSuLCXxBp2l6e8r6hJAxhgv7CNQZDKRlZdQdWG4thWA5r2P4U/Y/+ENX+zv7K+w+b/o/2DHmeX5abftW3j7TjG/HGcUAdxRRRQAV4/4a1m8t/GXirxHePY2eiWt3d6VDpliTHJfXiyB1cRE7ZLh0yuQdzEAYxXsFeISah4b/ALR1Czs/D3jnUPsHiuTVZprGyjlj+2IcMgYH/V9Dg4bBHNAFt9H8K6n4qtNbTXPE+o6pqFwkV1pEV3FM1pDI+94bqHG6O3RjsdCSBnBqvps+vaz46a/eXwxbeHdI1j+wrXTr1nRQ0UoKSQR8p9o2HarDHQgACmWGoeG7HxDbS/8ACPeOdGvtW8QLcfb7iyjt/Mklcf6M8mcm3JG4x8k4zziuPhsNY/4XJq+nT2muf8hWbVNLtkjf7N9o+0bYrmZT/wAu/ZpF5x0NAHo/ibw5Z6p4N8Z6j5mlWd9ay3z/AGnw6wjkmjWMt5F22CWYk5kToSFrmNIjs4fh54Wl/s2+e+1LVbTSvt+tQA3NrHJEPnsZOqRqfmiPIBycVoXP9sW/h7xBq/iH7DofmXdzpmoWUW+2tr63Kbpbi2R/9Zdv8wR2OGC4I4qnr3g6bT/CvhDxB4b1nxBfQLe2V1Bb61dGW0sodhdZJVRcRogChmBwqk0Ac3rvg3+1PEOp+ENIh+x/ZfN1e81nxOvl3M21zG7LOqndbnIcEjkhiT2rs7PVte8FW+lXGqahaNBZaZCiyQzOdLurBBnEJYgPqDBTtHClKgg1zUtA1mKw1m103XdU1q4F7eajHG11aW2iTNh0EjEMkSsC2DmMK2STmo/FEmj6p8PLy80PUoJbHRvEr3Cw65OjW03kxMRbWypkNCQQEj4yN3SgDn/F2lWd94etfFGh3/iPRv7W8SpIseszC3to5JUaQXSBBwoyMSZJAB64qx4RudHm1G68L6Z4lvnvtS32utSapfIbK68wrHPJZleXuGOPLZwcrnNdBo3jjR/FfwsT/hNNLsbexn1UaLbfYbdEjs90A2SjzWIj2Bn+YfdGOOtcv4R+HHhu++1ajFc+I7jyPEr6ZY3OjPG/lxrtaO4dtvCjOS68DjAoA6vw7oemto2v39xdalZaX4Wvbiyk07TJFjg1GG2UEvcxkbZZZF+Vz8oYADArrPhHa2cPh7VbzTrixex1LVZr63htHB+yxyJGVhkVeEkUYBQZA45rzTTNDm0zRvFF/b3Xi7Vp7XxHd2UenWkhngu2VQQ95GBmRHI2yHuCBjmvR/g5ps2n+FdQe4bTVnvdTku5LSwJC2TOkebdkIzG6EYKc7eBmgD0SiiigAr541f/AIST/hDfFP8Awi/9q/bv+E6u9/8AZnmeZ5flnOfL5252+2cV9D15/J8J7P8AtHULyz8VeK9P+33cl5NDY6iIo/Mc5YhQn0HOTgDmgDzjSP8AhJP+EN8Lf8JR/av27/hOrTZ/afmeZ5fljGPM5253e2c1qWE/iqS48caykumtpdlqd/a3V7K0p1SC1QhnjtX+6oVfmRSQofk12cfwns/7R0+8vPFXivUPsF3HeQw32oiWPzEOVJUp9Rxg4J5q5bfDXTbW48ROmrayYNeS5F1aNcr5CNOfndE24DgcAnPHBzQBydro154x+Fk9noaX159qu2ZZvHAMkixtBgS27IDjG4FG6ZL1mQatqWmW8Xh/xhqGmjw7oNkGNxokzbbuaAbPsEzSHZI7oGLQYBPy9BmvRx4EhjuNEe38Q+ILaDSLeC3jtIL0JBOsR4MqBcMWHDdMgY4rn9W+COg6zcXz3GteIFgvb2S/ktI7pBAJnJywQxkZwcZ5OOM0Acx4Y1KbxP8AEu/eyXw/NBL4Ski020iBaCKEzDyobpASFcBgHReAOBXP+K/DWpXXhU3+s6Jd6dBp+u/ZrzTtAtWhtHtY0YveJGwwXIyolOF2hQa9f8MfDHQfCWjX9hpcl2s96kiNqLFBdxK6gYSRUBABUMBzhua0Nc8HQ6/4VtvD9xrOswwRIqSXEF0FnuVCFCJWKkOGBywxyaAPIH8FeFdM0a0eyn8TzQS2Sa3ptpqTxNYXd0V/dWzIFxJO4ABjX5iuQDWH4Bh/t3/hKNO/trXPDGtw/a9Q+zWl19i023xtXEi8sm1zgjsijnIr6Ls/D+m2ujaVpb20d3BpaQi1a6RZGRol2o44wHA7gDqcYoTw1oMdxd3CaJpqz3qOl1ItqgadXOXDnGWDHqDnPegDxzwr4Ps9U8G61qOkeOPEdnfWss6Xlz/awjsprxY1Z59yqS0JJB3n5io5r0v4d6bqWmeFY01RtGmnlcSrd6UWZbtSifvpHYZklcgkv34NR3Xw40ebUYJ7O5vtLsU2+dpOnOkFldYOW86ELh9wwrZ6qAO1dZBBDa28VvbxRwwRIEjjjUKqKBgAAcAAdqAJKKKKACiiigAooooAKKKKACiiigAooooAKKKKACiiigD/2Q=="
                                            alt="codigo Qr Siges Facturacion electrónica"> -->
                                    </div>
                                </div>

                                <hr class="sinmargen">

                                <div class="centrado">
                                    <!-- <div class="texto3mm">Representación impresa de la Boleta de Venta Electrónica</div> -->

                                    <!-- <div class="texto3mm">Consulte su comprobante en:</div>
                                <div class="texto3mm negrita">https://www.comprobantes.sigestsol.com</div> -->
                                    <div>GUARDA TU COMPROBANTE DE PAGO. ES EL SUSTENTO PARA VALIDAR TU COMPRA.</div>
                                </div>

                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </form>
    </body>
    <!-- <script>
        window.onload = function() {
            window.print();
        };
    </script> -->

    </html>
    <?php
    // Capturamos el HTML generado y limpiamos el búfer de salida
    $html = ob_get_clean();

    echo $html;
    exit;
