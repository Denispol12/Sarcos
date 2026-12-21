<?php
require_once "../modelos/Egreso.php";
require_once "../config/Conexion.php";

// Iniciar sesión si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
    sendJsonResponse(['success' => false, 'message' => 'Acceso no autorizado'], 401);
}

$egreso = new Egreso();

// Capturar operación
$op = $_GET["op"] ?? "";

switch ($op) {
    case 'guardaryeditar':
        handleGuardarEditar($egreso);
        break;

    case 'eliminar':
        handleEliminar($egreso);
        break;

    case 'anular':
        handleAnular($egreso);
        break;

    case 'mostrar':
        handleMostrar($egreso);
        break;

    case 'listar':
        handleListar($egreso);
        break;

    default:
        sendJsonResponse(['success' => false, 'message' => 'Operación no válida'], 400);
}

/**
 * Maneja la inserción o edición de egresos
 */
function handleGuardarEditar(Egreso $egreso): void
{
    $id_egreso = limpiarCadena($_POST["id_egreso"] ?? "");
    $id_usuario = $_SESSION["id_usuario"];
    $id_tienda1 = limpiarCadena($_POST["id_tienda1"] ?? "");
    $nombre = limpiarCadena($_POST["nombre"] ?? "");
    $descripcion = limpiarCadena($_POST["descripcion"] ?? "");
    $fecha = limpiarCadena($_POST["fecha"] ?? "");
    $monto_egreso = limpiarCadena($_POST["monto_egreso"] ?? "");

    if (empty($id_tienda1) || empty($nombre) || empty($fecha) || empty($monto_egreso)) {
        sendJsonResponse(["success" => false, "message" => "Faltan datos obligatorios"], 422);
    }

    if (empty($id_egreso)) {
        $idNuevo = $egreso->insertar($id_usuario, $id_tienda1, $nombre, $descripcion, $fecha, $monto_egreso);
        sendJsonResponse([
            "success" => true,
            "message" => "Egreso registrado correctamente",
            "id_egreso" => $idNuevo
        ]);
    } else {
        // Aquí podrías implementar lógica para editar en el futuro
        sendJsonResponse(["success" => false, "message" => "Edición no implementada"], 501);
    }
}

/**
 * Maneja eliminación de un egreso
 */
function handleEliminar(Egreso $egreso): void
{
    $id_egreso = limpiarCadena($_POST["id_egreso"] ?? "");
    if (empty($id_egreso)) {
        sendJsonResponse(["success" => false, "message" => "ID requerido"], 422);
    }

    $resultado = $egreso->eliminar($id_egreso);
    sendJsonResponse([
        "success" => (bool)$resultado,
        "message" => $resultado ? "Egreso eliminado correctamente" : "No se pudo eliminar el egreso"
    ]);
}

/**
 * Maneja anulación de un egreso
 */
function handleAnular(Egreso $egreso): void
{
    $id_egreso = limpiarCadena($_POST["id_egreso"] ?? "");
    if (empty($id_egreso)) {
        sendJsonResponse(["success" => false, "message" => "ID requerido"], 422);
    }

    $resultado = $egreso->anular($id_egreso);
    sendJsonResponse([
        "success" => (bool)$resultado,
        "message" => $resultado ? "Egreso anulado correctamente" : "No se pudo anular el egreso"
    ]);
}

/**
 * Muestra un egreso por ID
 */
function handleMostrar(Egreso $egreso): void
{
    $id_egreso = limpiarCadena($_POST["id_egreso"] ?? "");
    if (empty($id_egreso)) {
        sendJsonResponse(["success" => false, "message" => "ID requerido"], 422);
    }

    $data = $egreso->mostrar($id_egreso);
    sendJsonResponse($data ?: ["success" => false, "message" => "Egreso no encontrado"]);
}

/**
 * Lista todos los egresos (para DataTables)
 */
function handleListar(Egreso $egreso): void
{
    $rspta = $egreso->listar();
    $data = [];

    while ($reg = $rspta->fetch_object()) {
        $data[] = [
            "0" => (
                $reg->estado == 'activo'
                ? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_egreso . ')"><i class="fa fa-eye"></i></button> ' .
                  '<button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_egreso . ')"><i class="fa fa-close"></i></button>'
                : '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_egreso . ')"><i class="fa fa-eye"></i></button>'
            ),
            "1" => $reg->id_egreso,
            "2" => $reg->usuario,
            "3" => $reg->nombre,
            "4" => $reg->fecha,
            "5" => $reg->monto_egreso,
            "6" => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
            "7" => ($reg->estado == 'activo') ? '<span class="label bg-green">Aceptado</span>' : '<span class="label bg-red">Anulado</span>',
        ];
    }

    sendJsonResponse([
        "sEcho" => 1,
        "iTotalRecords" => count($data),
        "iTotalDisplayRecords" => count($data),
        "aaData" => $data
    ]);
}

/**
 * Envía respuesta JSON y termina ejecución
 */
function sendJsonResponse(array $data, int $statusCode = 200): void
{
    header('Content-Type: application/json');
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}
