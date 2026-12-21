<?php
require_once "../modelos/Servicio.php";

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

$servicio = new Servicio();

$id_servicio = isset($_POST["id_servicio"]) ? limpiarCadena($_POST["id_servicio"]) : "";
$id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
$id_usuario = $_SESSION["id_usuario"]; // Se asume que está en la sesión
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$fecha = isset($_POST["fecha"]) ? limpiarCadena($_POST["fecha"]) : "";
$id_comprobante = isset($_POST["id_comprobante"]) ? limpiarCadena($_POST["id_comprobante"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : "";
$precio = isset($_POST["precio"]) ? limpiarCadena($_POST["precio"]) : "";
$numero_comprobante = isset($_POST["numero_comprobante"]) ? limpiarCadena($_POST["numero_comprobante"]) : "";

$id_cargo = $_SESSION["id_cargo"];

switch ($_GET["op"]) {
	case 'guardaryeditar':
		if (empty($id_servicio)) {
			// Insertar un nuevo servicio
			$rspta = $servicio->insertar($id_usuario, $id_cliente, $nombre, $descripcion, $fecha, $id_comprobante, $id_metodo_pago, $precio, $numero_comprobante);
			echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
		}
		break;

	case 'eliminar':
		$rspta = $servicio->eliminar($id_servicio);
		echo $rspta ? "Datos eliminados correctamente" : "No se pudo eliminar los datos";
		break;

	case 'anular':
		$rspta = $servicio->anular($id_servicio, $numero_comprobante);
		echo $rspta ? "Servicio anulado correctamente" : "No se pudo anular el ingreso";
		break;

	case 'mostrar':
		$rspta = $servicio->mostrar($id_servicio);
		echo json_encode($rspta);
		break;

	case 'mostrarPorNumeroComprobante':
		$numero_comprobante = $_POST["numero_comprobante"];
		$rspta = $servicio->mostrarPorNumeroComprobante($numero_comprobante);
		echo json_encode($rspta);
		break;

	case 'listar':
		$rspta = $servicio->listar($id_usuario,$id_cargo);
		$data = array();

		while ($reg = $rspta->fetch_object()) {
			$data[] = array(
				"0" => (
					($reg->estado == 1)
					? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_servicio . ')"><i class="fa fa-eye"></i></button> ' .
					'<button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id_servicio . ', \'' . $reg->numero_comprobante . '\')"><i class="fa fa-trash"></i></button>'
					: '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_servicio . ')"><i class="fa fa-eye"></i></button>'
				),
				"1" => $reg->usuario,
				"2" => $reg->cliente,
				"3" => $reg->nombre,
				"4" => $reg->comprobante,
				"5" => $reg->numero_comprobante,
				"6" => $reg->fecha,
				"7" => $reg->metodo_pago,
				"8" => $reg->precio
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

	case 'generarNumeroComprobante':
		// Asumiendo que creaste una instancia de la clase Venta en $venta
		$numero_comprobante = $servicio->generarNumeroComprobante();
		echo $numero_comprobante;
		break;
}
