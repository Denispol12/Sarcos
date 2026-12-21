<?php
require_once "../modelos/Separado.php";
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

$separado = new Separado();
$clienteModel  = new Cliente();


// Recuperamos y limpiamos los parámetros enviados vía POST
$id_separado = isset($_POST["id_separado"]) ? limpiarCadena($_POST["id_separado"]) : "";
$id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : "";

$fecha_inicio = isset($_POST["fecha_inicio"]) ? limpiarCadena($_POST["fecha_inicio"]) : "";
$id_comprobante = isset($_POST["id_comprobante"]) ? limpiarCadena($_POST["id_comprobante"]) : "";

$deuda_total = isset($_POST["deuda_total"]) ? limpiarCadena($_POST["deuda_total"]) : "";
$deuda_pagada = isset($_POST["deuda_pagada"]) ? limpiarCadena($_POST["deuda_pagada"]) : "";
$deuda_restante = isset($_POST["deuda_restante"]) ? limpiarCadena($_POST["deuda_restante"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$registrar = isset($_POST["registrar"]) ? limpiarCadena($_POST["registrar"]) : "";

$id_usuario = $_SESSION["id_usuario"];
$id_cargo = $_SESSION["id_cargo"];

$id_tienda1 = isset($_POST["id_tienda1"]) ? limpiarCadena($_POST["id_tienda1"]) : "";




switch ($_GET["op"]) {

    case 'guardaryeditar':
        if (empty($id_separado)) {
            // Asegurarse de obtener correctamente los arrays enviados por POST
            $id_articulo = isset($_POST["id_articulo"]) ? $_POST["id_articulo"] : array();
            $cantidad    = isset($_POST["cantidad"]) ? $_POST["cantidad"] : array();
            $serie       = isset($_POST["serie"]) ? $_POST["serie"] : array();
            $monto_total = isset($_POST["monto_total"]) ? $_POST["monto_total"] : array();
            $descuento   = isset($_POST["descuento"]) ? $_POST["descuento"] : array();
            $id_tienda   = isset($_POST["id_tienda"]) ? $_POST["id_tienda"] : array();


            $rspta = $separado->insertar($id_usuario, $id_cliente, $id_comprobante, $id_metodo_pago, $fecha_inicio, $deuda_total, $deuda_pagada, $deuda_restante, $descripcion, $registrar, $id_articulo, $cantidad, $serie, $monto_total, $descuento, $id_tienda, $id_tienda1);

            // $clienteModel->actualizarEstadoPorCredito($id_cliente);


            echo $rspta ? "Crédito registrado correctamente" : "No se pudo registrar el crédito";
        }
        break;

    case 'activar':
        // Activa el crédito
        $rspta = $separado->activar($id_separado);
        echo $rspta ? "Crédito activado correctamente" : "No se pudo activar el crédito";
        break;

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

            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/boleta_separado.php?id=";

            // Botón “ver” (siempre visible)
            $btnVer = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_separado . ')">'
                . '<i class="fa fa-eye"></i></button>';

            // Botón “anular” solo si el estado es 1 y el cargo es 1 o 2
            $btnAnular = '';
            if ($reg->estado == 1 && in_array($_SESSION['id_cargo'], [1, 2])) {
                $btnAnular = ' <button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_separado . ')">'
                    . '<i class="fa fa-close"></i></button>';
            }

            // Botón “archivo” (siempre visible)
            $btnArchivo = ' <a target="_blank" href="' . $url . $reg->id_separado . '">'
                . '<button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button>'
                . '</a>';

            $data[] = array(
                // "0" => (
                //     ($reg->estado == 1)
                //     ? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_separado . ')"><i class="fa fa-eye"></i></button> ' .
                //     '<button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_separado . ')"><i class="fa fa-close"></i></button>'
                //     : '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_separado . ')"><i class="fa fa-eye"></i></button>'
                // ) . '<a target="_blank" href="' . $url . $reg->id_separado . '"> <button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button></a>',
                "0" => '<div style="text-align:center;">' . $btnVer . $btnAnular . $btnArchivo . '</div>',
                "1"  => '<div style="text-align:center;">' . $reg->id_separado . '</div>', 
                "2"  => $reg->usuario,
                "3"  => $reg->cliente,
                "4"  => $reg->documento,
                "5"  => '<div style="text-align:center;">' . $reg->fecha_inicio . '</div>',
                "6"  => '<div style="text-align:center;">' . $reg->deuda_total . '</div>',
                "7"  => '<div style="text-align:center;">' . $reg->deuda_pagada . '</div>',
                "8"  => '<div style="text-align:center;">' . $reg->deuda_restante . '</div>',
                "9"  => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
                "10" => ($reg->estado == 1) 
                ? '<div style="text-align:center;">' . '<span class="label bg-green">Activo</span>' . '</div>'
                : (($reg->estado == 2) ? '<div style="text-align:center;">' . '<span class="label bg-blue">Terminado</span>' . '</div>'
                : (($reg->estado == 3) ? '<div style="text-align:center;">' . '<span class="label bg-red">FInalizado</span>' . '</div>'
                : (($reg->estado == 4) ? '<div style="text-align:center;">' . '<span class="label bg-gray">Anulado</span>' . '</div>' : ''))),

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

    case 'registrar':
        error_log("ID Venta: " . $id_separado);
        $rspta = $separado->registrar($id_separado);
        echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
        break;

    case 'listarregistrar':
        // Lista todos los créditos en formato JSON para la tabla de administración
        $rspta = $separado->listarregistrar();
        $data  = array();

        while ($reg = $rspta->fetch_object()) {

            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/boleta_separado.php?id=";

            $data[] = array(
                "0" => (
                    ($reg->registrar == 1)
                    ? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_separado . ')"><i class="fa fa-eye"></i></button> ' .
                    '<button class="btn btn-success
					 btn-xs" onclick="registrar(' . $reg->id_separado . ')"><i class="fa fa-check"></i></button>'
                    : '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_separado . ')"><i class="fa fa-eye"></i></button>'
                ) . '<a target="_blank" href="' . $url . $reg->id_separado . '"> <button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button></a>',
                "1"  => $reg->id_separado,
                "2"  => $reg->usuario,
                "3"  => $reg->cliente,
                "4"  => $reg->documento,
                "5"  => $reg->fecha_inicio,
                "6"  => $reg->deuda_total,
                "7"  => $reg->deuda_pagada,
                "8"  => $reg->deuda_restante,
                "9" => ($reg->estado == 1) ? '<span class="label bg-green">Activo</span>' : (($reg->estado == 2) ? '<span class="label bg-blue">Terminado</span>' : (($reg->estado == 3) ? '<span class="label bg-red">FInalizado</span>' : (($reg->estado == 4) ? '<span class="label bg-gray">Anulado</span>' : ''))),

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


    case 'listarDetalle':
        // Recibimos el id_separado
        $id = $_GET['id'];
        $rspta = $separado->listarDetalle($id);
        $total = 0;
        echo '<thead style="background-color:#A9D0F5">
                <th>Opciones</th>
                <th>Articulo</th>
                <th style="width:100px;">Marca</th>
				<th style="width:150px;">Modelo</th>
                <th>Serie</th>
                <th>Cantidad</th>
                <th>Precio Contado</th>
                <th>Descuento</th>
                <th>Subtotal</th>
              </thead>';
        while ($reg = $rspta->fetch_object()) {
            // Agregamos el id_detalle_separado y el id_articulo en atributos data
            echo '<tr class="filas" 
                data-id-detalle-separado="' . $reg->id_detalle_separado . '" 
                data-id-articulo="' . $reg->id_articulo . '"
                data-cantidad="' . $reg->cantidad . '">
                <td></td>
                <td>' . $reg->nombre . '</td>
                <td>' . $reg->marca . '</td>
				<td>' . $reg->modelo . '</td>
                <td>
                <textarea class="serieAuto" style="overflow:hidden; resize:none; width:150px;" rows="1">' . htmlspecialchars($reg->serie) . '</textarea>
                </td>
                <td>' . $reg->cantidad . '</td>
                <td>' . $reg->monto_total . '</td>
                <td>' . $reg->descuento . '</td>
                <td>' . $reg->subtotal . '</td>
            </tr>';

            $total += ($reg->monto_total * $reg->cantidad - $reg->descuento);
        }
        echo '<tfoot>
                <th>TOTAL</th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th>
                    <h4 id="total">S/. ' . $total . '</h4>
                    <input type="hidden" name="total_separado" id="total_separado">
                    <button class="btn btn-info" type="button" id="btnGuardarSeries" onclick="actualizarSeries()">Guardar Series</button>
                </th>
              </tfoot>';
        echo '<script>
              // Define la función autoGrow con retardo
              function autoGrow(textarea) {
                  setTimeout(function() {
                      textarea.style.height = "auto";
                      textarea.style.height = (textarea.scrollHeight) + "px";
                  }, 50);
              }
              // Vincula el evento "input" a todos los textarea con clase "serieAuto"
              document.querySelectorAll(".serieAuto").forEach(function(textarea) {
                  // Ajusta la altura inicial con retardo
                  autoGrow(textarea);
                  // Cada vez que se modifique el contenido, se ajusta con retardo
                  textarea.addEventListener("input", function() {
                      autoGrow(this);
                  });
              });
          </script>';

        break;



    case 'mostrarPorNumeroComprobante':
        $numero_comprobante = $_POST["numero_comprobante"];
        $rspta = $separado->mostrarPorNumeroComprobante($numero_comprobante);
        echo json_encode($rspta);
        break;

    case 'listarDetallePorNumeroComprobante':
        $numero_comprobante = $_GET["numero_comprobante"];
        $rspta = $separado->listarDetallePorNumeroComprobante($numero_comprobante);

        $total = 0;
        echo '<thead style="background-color:#A9D0F5">
                    <th>Opciones</th>
                    <th>Articulo</th>
                    <th>Serie</th>
                    <th>Cantidad</th>
                    <th>Precio Venta</th>
                    <th>Descuento</th>
                    <th>Subtotal</th>
                </thead>';
        while ($reg = $rspta->fetch_object()) {
            echo '<tr class="filas">
                            <td></td>
                            <td>' . $reg->nombre . '</td>
                            <td>
                              <textarea class="serieAuto" readonly="autoGrow(this)" style="overflow:hidden; resize:none; width:100%;" rows="1" >' . htmlspecialchars($reg->serie) . '</textarea>
                            </td>
                            <td>' . $reg->cantidad . '</td>
                            <td>' . $reg->monto_total . '</td>
                            <td>' . $reg->descuento . '</td>
                            <td>' . $reg->subtotal . '</td>
                        </tr>';
            $total = $total + ($reg->monto_total * $reg->cantidad - $reg->descuento);
        }
        echo '<tfoot>
                        <th>TOTAL</th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th></th>
                        <th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_separado" id="total_separado"></th>
                    </tfoot>';
        echo '<script>
                    document.querySelectorAll(".serieAuto").forEach(function(textarea) {
                        setTimeout(function() {
                            autoGrow(textarea);
                        }, 100);
                    });
                    </script>';

        break;


    case 'anular':
        $rspta = $separado->anular($id_separado);
        echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
        break;

    case 'selectCliente':
        // Lista los clientes disponibles
        require_once "../modelos/Cliente.php";
        $cliente = new Cliente();
        $rspta   = $cliente->select();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value="' . $reg->id_cliente . '">' . $reg->nombre . '</option>';
        }
        break;

    case 'selectClienteGarante':
        // Lista los clientes que pueden ser garante
        require_once "../modelos/Cliente.php";
        $cliente = new Cliente();
        $rspta   = $cliente->select();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value="' . $reg->id_cliente . '">' . $reg->nombre . '</option>';
        }
        break;

    case 'listarArticulos':
        // Lista los artículos disponibles
        require_once "../modelos/Articulo.php";
        $id_tienda = isset($_GET["id_tienda"]) ? intval($_GET["id_tienda"]) : 0;

        $articulo = new Articulo();

        $rspta = $articulo->listarStock($id_tienda);
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                // "0" => '<button class="btn btn-warning" onclick="agregarDetalle('
                //     . $reg->id_articulo . ', \''
                //     . addslashes($reg->nombre) . '\', \''
                //     . addslashes($reg->marca) . '\', \''
                //     . addslashes($reg->modelo) . '\', '
                //     . $reg->precio_venta . ', \'\', '
                //     . $reg->stock . ')"><span class="fa fa-plus"></span></button>',
                "0" => '<button class="btn btn-warning" onclick="agregarDetalle('
                    . $reg->id_articulo   . ', \''
                    . addslashes($reg->nombre) . '\', \''
                    . addslashes($reg->marca)  . '\', \''
                    . addslashes($reg->modelo) . '\', '
                    . $reg->precio_venta   . ', \'\' , '
                    . $reg->stock          . ', '    // parámetro 7: stock
                    . $reg->id_tienda      . ' )">'   // parámetro 8: id_tienda
                    . '<span class="fa fa-plus"></span></button>',

                "1" => $reg->nombre,
                "2" => $reg->categoria,
                "3" => $reg->marca,
                "4" => $reg->modelo,
                "5" => $reg->stock,
                "6" => $reg->precio_venta,
                "7" => "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px'>",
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
    case 'selectMetodoPago':
        require_once "../modelos/MetodoPago.php";
        $metodo_pago = new MetodoPago();

        $rspta = $metodo_pago->listar();

        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_metodo_pago . '>' . $reg->nombre . '</option>';
        }
        break;

    // case 'terminarVenta':
    //     $rspta = $separado->terminarVenta($id_separado);
    //     echo $rspta ? "Venta terminada correctamente" : "No se pudo terminar la venta";
    //     break;

    case 'terminarVenta':
        $id_separado = isset($_POST['id_separado']) ? limpiarCadena($_POST['id_separado']) : "";
        // Finaliza la venta (por ejemplo, actualiza el estado del separado a 3)
        $rspta = $separado->terminarVenta($id_separado);
        if ($rspta) {
            // Actualiza la columna 'despachado' a 1 en la tabla detalle_separado para los detalles de este separado,
            // utilizando el id_separado (o, si requieres hacerlo por id_detalle_despacho, deberías tener la lista de ellos)
            $detalleOk = $separado->actualizarDetalleDespacho($id_separado);
            echo $detalleOk ? "Venta terminada correctamente" : "Venta terminada, pero error al actualizar detalles";
        } else {
            echo "No se pudo terminar la venta";
        }
        break;


    case 'actualizarSeries':
        // Recibimos la variable seriesData que viene en formato JSON
        $seriesData = isset($_POST['seriesData']) ? $_POST['seriesData'] : '';
        $seriesArray = json_decode($seriesData, true);

        if (is_array($seriesArray)) {
            $result = true;
            foreach ($seriesArray as $item) {
                $id_detalle = isset($item['id_detalle']) ? limpiarCadena($item['id_detalle']) : '';
                $serie = isset($item['serie']) ? limpiarCadena($item['serie']) : '';
                // Actualizamos el registro en el detalle (se asume que el método existe en el modelo)
                $res = $separado->actualizarSerieDetalle($id_detalle, $serie);
                if (!$res) {
                    $result = false;
                    break;
                }
            }
            echo $result ? "Series actualizadas correctamente" : "Error al actualizar algunas series";
        } else {
            echo "Datos inválidos";
        }
        break;

    // case 'actualizarStock':
    //     $stockData = isset($_POST['stockData']) ? $_POST['stockData'] : '';
    //     $dataArray = json_decode($stockData, true);
    //     if (is_array($dataArray)) {
    //         $result = true;
    //         foreach ($dataArray as $item) {
    //             $id_articulo = isset($item['id_articulo']) ? limpiarCadena($item['id_articulo']) : '';
    //             $cantidad = isset($item['cantidad']) ? intval($item['cantidad']) : 0;
    //             $id_tienda1 = isset($item['id_tienda1']) ? intval($item['id_tienda1']) : 1; // Valor por defecto 1 si no se proporciona
    //             // Resta la cantidad enviada del stock
    //             $res = $separado->actualizarStock($id_articulo, $cantidad, $id_tienda1);
    //             if (!$res) {
    //                 $result = false;
    //                 break;
    //             }
    //         }
    //         echo $result ? "Stock actualizado correctamente" : "Error al actualizar stock";
    //     } else {
    //         echo "Datos inválidos";
    //     }
    //     break;

    case 'actualizarStock':
        $stockData = $_POST['stockData'] ?? '';
        $arr = json_decode($stockData, true);
        $result = true;

        if (is_array($arr)) {
            foreach ($arr as $item) {
                $id_articulo = limpiarCadena($item['id_articulo'] ?? '');
                $cantidad    = intval($item['cantidad']    ?? 0);
                $id_tienda1  = intval($item['id_tienda1']  ?? 1);

                $ok = $separado->actualizarStock($id_articulo, $cantidad, $id_tienda1);
                if (!$ok) {
                    $result = false;
                    break;
                }
            }
            echo $result
                ? "Stock actualizado correctamente"
                : "Error al actualizar stock";
        } else {
            echo "Datos inválidos";
        }
        break;


    case 'selectComprobante':
        require_once "../modelos/Comprobante.php";
        $comprobante = new Comprobante();

        $rspta = $comprobante->listar();

        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_comprobante . '>' . $reg->nombre . '</option>';
        }
        break;
}
