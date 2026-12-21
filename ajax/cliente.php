<?php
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

$cliente = new Cliente();

$id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$id_documento = isset($_POST["id_documento"]) ? limpiarCadena($_POST["id_documento"]) : "";
$numero_documento = isset($_POST["numero_documento"]) ? limpiarCadena($_POST["numero_documento"]) : "";
$direccion = isset($_POST["direccion"]) ? limpiarCadena($_POST["direccion"]) : "";
$direccion_dni = isset($_POST["direccion_dni"]) ? limpiarCadena($_POST["direccion_dni"]) : "";
$referencia = isset($_POST["referencia"]) ? limpiarCadena($_POST["referencia"]) : "";
$telefono = isset($_POST["telefono"]) ? limpiarCadena($_POST["telefono"]) : "";
//$email = isset($_POST["email"]) ? limpiarCadena($_POST["email"]) : "";

switch ($_GET["op"]) {
    case 'guardaryeditar':
        if (empty($id_cliente)) {
            $rspta = $cliente->insertar($nombre, $id_documento, $numero_documento, $direccion, $referencia, $direccion_dni, $telefono);
            echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
        } else {
            $rspta = $cliente->editar($id_cliente, $nombre, $id_documento, $numero_documento, $direccion, $referencia, $direccion_dni, $telefono);
            echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
        }
        break;


    case 'eliminar':
        $rspta = $cliente->eliminar($id_cliente);
        echo $rspta ? "Datos eliminados correctamente" : "No se pudo eliminar los datos";
        break;

    case 'activar':
        $rspta = $cliente->activar($id_cliente);
        echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
        break;

    case 'mostrar':
        $rspta = $cliente->mostrar($id_cliente);
        echo json_encode($rspta);
        break;

    case 'listar':
        $rspta = $cliente->listar();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => ($reg->id_estado_cliente != 4)
                    ? '<div class="text-center">
                            <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_cliente . ')">
                            <i class="fa fa-pencil"></i>
                            </button>
                            <button class="btn btn-danger btn-xs" onclick="eliminar(' . $reg->id_cliente . ')">
                            <i class="fa fa-close"></i>
                            </button>
                        </div>'
                    : '<div class="text-center">
                            <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_cliente . ')">
                            <i class="fa fa-pencil"></i>
                            </button>
                            <button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_cliente . ')">
                            <i class="fa fa-check"></i>
                            </button>
                        </div>',

                "1" => $reg->nombre,
                "2" => '<div style="text-align:center;">' . $reg->documento . '</div>',
                "3" => '<div style="text-align:center;">' . $reg->numero_documento . '</div>',
                "4" => '<div style="text-align:center;">' . $reg->telefono . '</div>',
                "5" => (
                    $reg->estado == 'Regular'
                    ? '<div style="text-align:center;">' . '<span class="badge bg-yellow">Regular</span>' . '</div>'
                    : ($reg->estado == 'Deudor'
                        ? '<div style="text-align:center;">' . '<span class="badge bg-green">Deudor</span>' . '</div>'
                        : ($reg->estado == 'Desactivado'
                            ? '<div style="text-align:center;">' . '<span class="badge bg-gray">Desactivado</span>' . '</div>'
                            : '<div style="text-align:center;">' . '<span class="badge bg-red">Moroso</span>' . '</div>'
                        )
                    )
                )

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

    case 'listarMorosos':
        $rspta = $cliente->listarMorosos();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => ($reg->id_estado_cliente != 4)
                    ? '<div class="text-center">
                                <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_cliente . ')">
                                <i class="fa fa-pencil"></i>
                                </button>
                                <button class="btn btn-danger btn-xs" onclick="eliminar(' . $reg->id_cliente . ')">
                                <i class="fa fa-close"></i>
                                </button>
                            </div>'
                    : '<div class="text-center">
                                <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_cliente . ')">
                                <i class="fa fa-pencil"></i>
                                </button>
                                <button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_cliente . ')">
                                <i class="fa fa-check"></i>
                                </button>
                            </div>',

                "1" => $reg->nombre,
                "2" => '<div style="text-align:center;">' . $reg->documento . '</div>',
                "3" => '<div style="text-align:center;">' . $reg->numero_documento . '</div>',
                "4" => '<div style="text-align:center;">' . $reg->telefono . '</div>',
                "5" => (
                    $reg->estado == 'Regular'
                    ? '<div style="text-align:center;">' . '<span class="badge bg-yellow">Regular</span>' . '</div>'
                    : ($reg->estado == 'Deudor'
                        ? '<div style="text-align:center;">' . '<span class="badge bg-green">Deudor</span>' . '</div>'
                        : ($reg->estado == 'Desactivado'
                            ? '<div style="text-align:center;">' . '<span class="badge bg-gray">Desactivado</span>' . '</div>'
                            : '<div style="text-align:center;">' . '<span class="badge bg-red">Moroso</span>' . '</div>'
                        )
                    )
                )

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

    case 'selectDocumento':
        require_once "../modelos/Documento.php";
        $documento = new Documento();
        $rspta = $documento->listar();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_documento . '>' . $reg->nombre . '</option>';
        }
        break;

    case 'listarAtrasos':
        $rspta = $cliente->listarAtrasos();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => $reg->id_credito,
                "1" => $reg->nombre,
                "2" => $reg->direccion,
                "3" => $reg->referencia,
                "4" => '<div style="text-align:center;">' . $reg->telefono . '</div>',
                "5" => '<div style="text-align:center;">' . $reg->monto_deuda_restante . '</div>',
                "6" => '<div style="text-align:center;">' . $reg->fecha_programada . '</div>',
                "7" => '<div style="text-align:center;">' . $reg->monto_cuota . '</div>',
                "8" => '<div style="text-align:center;">' . $reg->productos . '</div>',
                "9" => '<div style="text-align:center;">' . $reg->justificacion . '</div>',
                "10" => ($reg->id_estado_credito == 1)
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
            "sEcho" => 1, //info para datatables
            "iTotalRecords" => count($data), //enviamos el total de registros al datatable
            "iTotalDisplayRecords" => count($data), //enviamos el total de registros a visualizar
            "aaData" => $data
        );
        echo json_encode($results);
        break;
}
