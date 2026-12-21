<?php
require_once "../modelos/Credito.php";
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

$credito = new Credito();
$clienteModel  = new Cliente();


// Recuperamos y limpiamos los parámetros enviados vía POST
$id_credito = isset($_POST["id_credito"]) ? limpiarCadena($_POST["id_credito"]) : "";
$id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
$id_cliente_garante = isset($_POST["id_cliente_garante"]) ? limpiarCadena($_POST["id_cliente_garante"]) : "";
$periodo_pago = isset($_POST["periodo_pago"]) ? limpiarCadena($_POST["periodo_pago"]) : "";
$num_cuotas = isset($_POST["num_cuotas"]) ? limpiarCadena($_POST["num_cuotas"]) : "";
$num_cuotas_restante = isset($_POST["num_cuotas_restante"]) ? limpiarCadena($_POST["num_cuotas_restante"]) : "";
$fecha_inicio = isset($_POST["fecha_inicio"]) ? limpiarCadena($_POST["fecha_inicio"]) : "";
$fecha_final = isset($_POST["fecha_final"]) ? limpiarCadena($_POST["fecha_final"]) : "";
$garantia_extendida_credito = isset($_POST["garantia_extendida_credito"]) ? limpiarCadena($_POST["garantia_extendida_credito"]) : "";
$garantia_tienda = isset($_POST["garantia_tienda"]) ? limpiarCadena($_POST["garantia_tienda"]) : "";
$periodo_pago = isset($_POST["periodo_pago"]) ? limpiarCadena($_POST["periodo_pago"]) : "";
$interes = isset($_POST["interes"]) ? limpiarCadena($_POST["interes"]) : "";
$inicial = isset($_POST["inicial"]) ? limpiarCadena($_POST["inicial"]) : "";
$monto_cuota = isset($_POST["monto_cuota"]) ? limpiarCadena($_POST["monto_cuota"]) : "";
$monto_deuda = isset($_POST["monto_deuda"]) ? limpiarCadena($_POST["monto_deuda"]) : "";
$monto_deuda_restante = isset($_POST["monto_deuda_restante"]) ? limpiarCadena($_POST["monto_deuda_restante"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : "";

$id_comprobante = isset($_POST["id_comprobante"]) ? limpiarCadena($_POST["id_comprobante"]) : "";
$registrar = isset($_POST["registrar"]) ? limpiarCadena($_POST["registrar"]) : "";

$monto_deuda_base = isset($_POST["monto_deuda_base"]) ? limpiarCadena($_POST["monto_deuda_base"]) : "";

$id_tienda1 = isset($_POST["id_tienda1"]) ? limpiarCadena($_POST["id_tienda1"]) : "";

$id_usuario = $_SESSION["id_usuario"];
$id_cargo = $_SESSION["id_cargo"];




switch ($_GET["op"]) {

    case 'guardaryeditar':
        if (empty($id_credito)) {

            // file_put_contents(__DIR__ . '/debug_venta_post_aniadir.txt', print_r($_POST, true));

            // Asegurarse de obtener correctamente los arrays enviados por POST
            $id_articulo = isset($_POST["id_articulo"]) ? $_POST["id_articulo"] : array();
            $cantidad    = isset($_POST["cantidad"]) ? $_POST["cantidad"] : array();
            $serie       = isset($_POST["serie"]) ? $_POST["serie"] : array();
            $monto_total = isset($_POST["monto_total"]) ? $_POST["monto_total"] : array();
            $descuento   = isset($_POST["descuento"]) ? $_POST["descuento"] : array();
            $id_tienda   = isset($_POST["id_tienda"]) ? $_POST["id_tienda"] : array();

            $rspta = $credito->insertar($id_usuario, $id_cliente_garante, $id_cliente, $id_metodo_pago, $num_cuotas, $num_cuotas_restante, $fecha_inicio, $fecha_final, $garantia_extendida_credito, $garantia_tienda, $periodo_pago, $interes, $inicial, $monto_cuota, $monto_deuda, $monto_deuda_base, $monto_deuda_restante, $id_articulo, $cantidad, $serie, $monto_total, $descuento, $id_comprobante, $registrar, $id_tienda, $id_tienda1);

            $clienteModel->actualizarEstadoPorCredito($id_cliente);


            echo $rspta ? "Crédito registrado correctamente" : "No se pudo registrar el crédito";
        }
        break;

    // case 'desactivar':
    //     // Desactiva el crédito
    //     $rspta = $credito->desactivar($id_credito);
    //     echo $rspta ? "Crédito desactivado correctamente" : "No se pudo desactivar el crédito";
    //     break;

    case 'activar':
        // Activa el crédito
        $rspta = $credito->activar($id_credito);
        echo $rspta ? "Crédito activado correctamente" : "No se pudo activar el crédito";
        break;

    case 'mostrar':
        // Devuelve los datos de un crédito específico en formato JSON
        $rspta = $credito->mostrar($id_credito);
        echo json_encode($rspta);
        break;

    case 'listar':
        // Lista todos los créditos en formato JSON para la tabla de administración
        $rspta = $credito->listar($id_usuario, $id_cargo);
        $data  = array();

        while ($reg = $rspta->fetch_object()) {

            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/generar_contrato.php?id=";

            // Botón “ver”
            $btnVer    = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_credito . ')"><i class="fa fa-eye"></i></button>';

            // Botón “anular” solo para id_estado_credito == 1 y cargo 1 o 2
            // $btnAnular = '';
            // if ($reg->id_estado_credito == 1 && in_array($id_cargo, [1, 2])) {
            //     $btnAnular = ' <button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_credito . ')"><i class="fa fa-close"></i></button>';
            // }
            // if ($reg->id_estado_credito == 5 or $reg->id_estado_credito == 3 && in_array($id_cargo, [1])) {
            //     $btnAnular = ' <button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_credito . ')"><i class="fa fa-close"></i></button>';
            // }

            $btnAnular = '';
            $btnHtml = ' <button class="btn btn-danger btn-xs" onclick="anular(%d)"><i class="fa fa-close"></i></button>';

            if ($reg->id_estado_credito == 1 && in_array($id_cargo, [1, 2])) {
                $btnAnular = sprintf($btnHtml, $reg->id_credito);
            } elseif (($reg->id_estado_credito == 5 || $reg->id_estado_credito == 3) && $id_cargo == 1) {
                $btnAnular = sprintf($btnHtml, $reg->id_credito);
            }


            // Botón “archivo”
            $btnArchivo = ' <a target="_blank" href="' . $url . $reg->id_credito . '">
                      <button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button>
                   </a>';

            $data[] = array(
                // "0" => (
                //     ($reg->id_estado_credito == 1)
                //     ? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_credito . ')"><i class="fa fa-eye"></i></button> ' .
                //     '<button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_credito . ')"><i class="fa fa-close"></i></button>'
                //     : '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_credito . ')"><i class="fa fa-eye"></i></button>'
                // ) . ' <a target="_blank" href="' . $url . $reg->id_credito . '"><button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button></a>',
                "0" => '<div style="text-align:center;">' . $btnVer . $btnAnular . $btnArchivo . '</div>',

                "1"  => '<div style="text-align:center;">' . $reg->id_credito . '</div>',
                "2"  => $reg->usuario,
                "3"  => $reg->cliente,
                "4"  => '<div style="text-align:center;">' . $reg->documento . '</div>',
                "5"  => '<div style="text-align:center;">' . $reg->fecha_inicio . '</div>',
                "6"  => '<div style="text-align:center;">' . $reg->periodo_pago . '</div>',
                "7"  => '<div style="text-align:center;">' . $reg->inicial . '</div>',
                "8"  => '<div style="text-align:center;">' . $reg->monto_deuda_restante . '</div>',
                "9"  => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
                "10" => '<div style="text-align:center;">' . $reg->productos . '</div>',
                "11" => ($reg->id_estado_credito == 1)
                ? '<div style="text-align:center;">' .'<span class="label bg-green">Activo</span>' . '</div>'
                : (($reg->id_estado_credito == 2) ? '<div style="text-align:center;">' . '<span class="label bg-blue">Terminado</span>' . '</div>'
                : (($reg->id_estado_credito == 3) ? '<div style="text-align:center;">' . '<span class="label bg-red">Atrasado</span>' . '</div>'
                : (($reg->id_estado_credito == 4) ? '<div style="text-align:center;">' . '<span class="label bg-gray">Anulado</span>' . '</div>'
                : (($reg->id_estado_credito == 5) ? '<div style="text-align:center;">' . '<span class="label bg-orange">Excedido</span>' . '</div>'
                : (($reg->id_estado_credito == 6) ? '<div style="text-align:center;">' . '<span class="label bg-orange">Excedido</span>' . '</div>'
                : (($reg->id_estado_credito == 7) ? '<div style="text-align:center;">' . '<span class="label bg-purple">Justificado</span>' : '')))))),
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


    case 'rregistrar':
        error_log("ID Venta: " . $id_credito);
        $rspta = $credito->registrar($id_credito);
        break;

    case 'listarregistrar':
        // Lista todos los créditos en formato JSON para la tabla de administración
        $rspta = $credito->listarregistrar();
        $data  = array();

        while ($reg = $rspta->fetch_object()) {

            $url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/generar_contrato.php?id=";

            $data[] = array(
                "0" => (
                    ($reg->registrar == 1)
                    ? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_credito . ')"><i class="fa fa-eye"></i></button> ' .
                    '<button class="btn btn-success
					 btn-xs" onclick="registrar(' . $reg->id_credito . ')"><i class="fa fa-check"></i></button>'
                    : '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_credito . ')"><i class="fa fa-eye"></i></button>'
                ) . '<a target="_blank" href="' . $url . $reg->id_credito . '"> <button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button></a>',
                "1"  => $reg->id_credito,
                "2"  => $reg->usuario,
                "3"  => $reg->cliente,
                "4"  => $reg->documento,
                "5"  => $reg->fecha_inicio,
                "6"  => $reg->periodo_pago,
                "7"  => $reg->inicial,
                "8"  => $reg->monto_deuda_restante,
                "9" => ($reg->id_estado_credito == 1) ? '<span class="label bg-green">Activo</span>' : (($reg->id_estado_credito == 2) ? '<span class="label bg-blue">Terminado</span>' : (($reg->id_estado_credito == 3) ? '<span class="label bg-red">Atrasado</span>' : (($reg->id_estado_credito == 4) ? '<span class="label bg-gray">Anulado</span>' : (($reg->id_estado_credito == 5) ? '<span class="label bg-orange">Excedido</span>' : '')))),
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
        // Recibimos el id_venta
        $id = $_GET['id'];
        $rspta = $credito->listarDetalle($id);
        $total = 0;
        echo '<thead style="background-color:#A9D0F5">
                    <th>Opciones</th>
                    <th>Articulo</th>
                    <th>Marca</th>
                    <th>Modelo</th>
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
                            <td>' . $reg->marca . '</td>
                            <td>' . $reg->modelo . '</td>
                            <td>
                              <textarea class="serieAuto" readonly="autoGrow(this)" style="overflow:hidden; resize:none; width:150px;" rows="1" >' . htmlspecialchars($reg->serie) . '</textarea>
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
                        <th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_credito" id="total_credito"></th>
                    </tfoot>';
        echo '<script>
                    document.querySelectorAll(".serieAuto").forEach(function(textarea) {
                        setTimeout(function() {
                            autoGrow(textarea);
                        }, 100);
                    });
                    </script>';

        break;

    case 'listarDetallePago':
        // Recibimos el id_venta
        $id = $_GET['id'];
        $rspta = $credito->listarDetalle($id);
        $total = 0;
        echo '<thead style="background-color:#A9D0F5">
                    <th>Articulo</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Serie</th>
                </thead>';
        while ($reg = $rspta->fetch_object()) {
            echo '<tr class="filas">
                            <td>' . $reg->nombre . '</td>
                            <td>' . $reg->marca . '</td>
                            <td>' . $reg->modelo . '</td>
                            <td>
                              <textarea class="serieAuto" readonly="autoGrow(this)" style="overflow:hidden; resize:none; width:150px;" rows="1" >' . htmlspecialchars($reg->serie) . '</textarea>
                            </td>

                        </tr>';
            $total = $total + ($reg->monto_total * $reg->cantidad - $reg->descuento);
        }
        echo '<tfoot>
                        <th>TOTAL</th>
                        <th></th>
                        <th></th>
                        <th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_credito" id="total_credito"></th>
                    </tfoot>';
        echo '<script>
                    document.querySelectorAll(".serieAuto").forEach(function(textarea) {
                        setTimeout(function() {
                            autoGrow(textarea);
                        }, 100);
                    });
                    </script>';

        break;

    case 'mostrarPorNumeroComprobante':
        $numero_comprobante = $_POST["numero_comprobante"];
        $rspta = $credito->mostrarPorNumeroComprobante($numero_comprobante);
        echo json_encode($rspta);
        break;

    case 'listarDetallePorNumeroComprobante':
        $numero_comprobante = $_GET["numero_comprobante"];
        $rspta = $credito->listarDetallePorNumeroComprobante($numero_comprobante);

        $total = 0;
        echo '<thead style="background-color:#A9D0F5">
                    <th>Opciones</th>
                    <th>Articulo</th>
                    <th>Marca</th>
                    <th>Modelo</th>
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
                            <td>' . $reg->marca . '</td>
                            <td>' . $reg->modelo . '</td>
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
                        <th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_credito" id="total_credito"></th>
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
        $rspta = $credito->anular($id_credito);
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

    case 'selectComprobante':
        require_once "../modelos/Comprobante.php";
        $comprobante = new Comprobante();

        $rspta = $comprobante->listar();

        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_comprobante . '>' . $reg->nombre . '</option>';
        }
        break;
}
