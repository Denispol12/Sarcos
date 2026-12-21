<?php
// ajax/consulta_api.php
// require_once "../modelos/ConsultaAPI.php";
// require_once "../config/Conexion.php"; // Para la función limpiarCadena

// // Iniciamos la sesión si no está iniciada
// if (session_status() === PHP_SESSION_NONE) {
//     session_start();
// }

// // Verificamos si el usuario está autenticado
// if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
//     http_response_code(401);
//     echo json_encode(['error' => 'Acceso no autorizado']);
//     exit;
// }

// $op = isset($_GET["op"]) ? $_GET["op"] : "";

// switch ($op) {
//     case 'query':
//         $tipo = isset($_POST["tipo"]) ? limpiarCadena($_POST["tipo"]) : "";
//         $numero = isset($_POST["numero"]) ? limpiarCadena($_POST["numero"]) : "";

//         if (empty($numero) || empty($tipo)) {
//             echo json_encode(["success" => false, "message" => "Faltan datos"]);
//             exit();
//         }

//         $consultaAPI = new ConsultaAPI();
//         $response = $consultaAPI->query($tipo, $numero);

//         header('Content-Type: application/json');
//         echo $response;
//         break;
// }

// ajax/consulta_api.php
require_once "../modelos/ConsultaAPI.php";
require_once "../config/Conexion.php"; // Para la función limpiarCadena

// Iniciamos la sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificamos si el usuario está autenticado
if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
    sendJsonResponse(['success' => false, 'message' => 'Acceso no autorizado'], 401);
}

// Obtenemos la operación
$op = $_GET["op"] ?? "";

// Procesamos según la operación
switch ($op) {
    case 'query':
        handleQuery();
        break;

    default:
        sendJsonResponse(['success' => false, 'message' => 'Operación no válida'], 400);
        break;
}

/**
 * Maneja la operación de consulta a la API
 */
function handleQuery(): void
{
    $tipo = isset($_POST["tipo"]) ? limpiarCadena($_POST["tipo"]) : "";
    $numero = isset($_POST["numero"]) ? limpiarCadena($_POST["numero"]) : "";

    if (empty($numero) || empty($tipo)) {
        sendJsonResponse(["success" => false, "message" => "Faltan datos"], 422);
    }

    // Configuración
    $token = "sk_18771.S0135BA3NgrKPuNy2yc0nscQbScxTa72"; // Mejor cargar desde .env o config
    $certPath = $_SERVER['DOCUMENT_ROOT'] . '/cretificado/cacert-2025-02-25.pem';

    // Instanciamos la clase
    $consultaAPI = new ConsultaAPI($token, $certPath);
    $response = $consultaAPI->query($tipo, $numero);

    // Devolvemos respuesta en JSON
    sendJsonResponse($response);
}

/**
 * Envía una respuesta JSON con código HTTP
 *
 * @param array $data
 * @param int $statusCode
 */

function sendJsonResponse(array $data, int $statusCode = 200): void
{
    header('Content-Type: application/json');
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}
