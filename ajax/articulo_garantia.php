<?php
require_once "../modelos/Articulo_garantia.php";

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

$garantia = new Garantia();

$id_garantia = isset($_POST["id_garantia"]) ? limpiarCadena($_POST["id_garantia"]) : "";
$id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
$id_usuario = $_SESSION["id_usuario"];
$id_tienda = isset($_POST["id_tienda1"]) ? limpiarCadena($_POST["id_tienda1"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$fecha_ingreso = isset($_POST["fecha_ingreso"]) ? limpiarCadena($_POST["fecha_ingreso"]) : "";
$fecha_devolucion = isset($_POST["fecha_devolucion"]) ? limpiarCadena($_POST["fecha_devolucion"]) : "";


switch ($_GET["op"]) {
    case 'guardaryeditar':
        //file_put_contents(__DIR__ . '/debug_venta_post_editar.txt', print_r($_POST, true));
        if (empty($id_garantia)) {
            $rspta = $garantia->insertar($id_cliente, $id_usuario, $id_tienda, $descripcion, $fecha_ingreso, $fecha_devolucion);
            echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
        } else {
            $rspta = $garantia->editar($id_garantia, $id_cliente, $id_usuario, $id_tienda, $descripcion, $fecha_ingreso, $fecha_devolucion);
            echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
        }
        break;


    case 'eliminar':
        $rspta = $garantia->eliminar($id_garantia);
        echo $rspta ? "Datos eliminados correctamente" : "No se pudo eliminar los datos";
        break;

    case 'mostrar':
        $rspta = $garantia->mostrar($id_garantia);
        echo json_encode($rspta);
        break;
    
    case 'en_proceso':
        $rspta = $garantia->en_proceso($id_garantia);
        echo json_encode($rspta);
        break;
    
    case 'resuelto':
        $rspta = $garantia->resuelto($id_garantia);
        echo json_encode($rspta);
        break;

    case 'no_resuelto':
        $rspta = $garantia->no_resuelto($id_garantia);
        echo json_encode($rspta);
        break;

    case 'finalizar':
        $rspta = $garantia->finalizar($id_garantia);
        echo json_encode($rspta);
        break;

    case 'listar':
        $rspta = $garantia->listar();
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => (
                        $reg->estado == 'pendiente'
                            ? '<div class="text-center">
                                    <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_garantia . ')">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <button class="btn btn-danger btn-xs" onclick="eliminar(' . $reg->id_garantia . ')">
                                        <i class="fa fa-close"></i>
                                    </button>
                                    <button class="btn btn-success btn-xs" onclick="en_proceso(' . $reg->id_garantia . ')">
                                        <i class="fa fa-check"></i>
                                    </button>
                                </div>'

                        : ($reg->estado == 'en_proceso'
                            ? '<div class="text-center">
                                    <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_garantia . ')">
                                        <i class="fa fa-eye"></i>
                                    </button>
                                    <button class="btn btn-primary btn-xs" onclick="continuar(' . $reg->id_garantia . ')">
                                        <i class="fa fa-forward"></i>
                                    </button>
                                </div>'

                            : (($reg->estado == 'resuelto')
                                ? '<div class="text-center">
                                        <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_garantia . ')">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                        <button class="btn btn-success btn-xs" onclick="finalizar(' . $reg->id_garantia . ')">
                                            <i class="fa fa-check"></i>
                                        </button>
                                    </div>'

                                : '<div class="text-center">
                                        <button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_garantia . ')">
                                            <i class="fa fa-eye"></i>
                                        </button>
                                    </div>'
                            )
                        )
                    ),

                "1" => $reg->id_garantia,
                "2" => $reg->usuario,
                "3" => $reg->cliente,
                "4" => $reg->documento,
                "5" => '<div style="text-align:center;">' . $reg->fecha_ingreso . '</div>',
                "6" => '<div style="text-align:center;">' . $reg->fecha_devolucion . '</div>',
                "7" => '<div style="text-align:center;">' . $reg->tienda . '</div>',
                "8" => (
                        $reg->estado == 'en_proceso'
                            ? '<div style="text-align:center;"><span class="badge bg-yellow">En proceso</span></div>'
                            : ($reg->estado == 'pendiente'
                                ? '<div style="text-align:center;"><span class="badge bg-green">Recibido</span></div>'
                                : ($reg->estado == 'finalizado'
                                    ? '<div style="text-align:center;"><span class="badge bg-blue">Finalizado</span></div>'
                                    : ($reg->estado == 'cancelado'
                                        ? '<div style="text-align:center;"><span class="badge bg-red">Cancelado</span></div>'
                                        : ($reg->estado == 'resuelto'
                                            ? '<div style="text-align:center;"><span class="badge bg-gray">Resuelto</span></div>'
                                            : ($reg->estado == 'no_resuelto'
                                                ? '<div style="text-align:center;"><span class="badge bg-black">No resuelto</span></div>'
                                                : '<div style="text-align:center;"><span class="badge bg-secondary">Desconocido</span></div>'
                                            )
                                        )
                                    )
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
}
