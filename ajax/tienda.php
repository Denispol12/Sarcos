<?php
require_once "../modelos/Tienda.php";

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


$tienda = new Tienda();

$id_tienda = isset($_POST["id_tienda"]) ? limpiarCadena($_POST["id_tienda"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$direccion = isset($_POST["direccion"]) ? limpiarCadena($_POST["direccion"]) : "";



switch ($_GET["op"]) {
	case 'guardaryeditar':
		if (empty($id_tienda)) {
			$rspta = $tienda->insertar($nombre,$direccion);
			echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
		} else {
			$rspta = $tienda->editar($id_tienda, $nombre, $direccion);
			echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
		}
		break;


	case 'desactivar':
		$rspta = $tienda->desactivar($id_tienda);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta = $tienda->activar($id_tienda);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;

	case 'mostrar':
		$rspta = $tienda->mostrar($id_tienda);
		echo json_encode($rspta);
		break;

	case 'listar':
		$rspta = $tienda->listarTiendas();
		$data = array();

		while ($reg = $rspta->fetch_object()) {
			$data[] = array(
				"0" => ($reg->condicion)
					? '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_tienda . ')"><i class="fa fa-pencil"></i></button>' . ' ' . '<button class="btn btn-danger btn-xs" onclick="desactivar(' . $reg->id_tienda . ')"><i class="fa fa-close"></i></button>' : '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_tienda . ')"><i class="fa fa-pencil"></i></button>' . ' ' . '<button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_tienda . ')"><i class="fa fa-check"></i></button>',
				"1" => $reg->nombre,
                "2" => $reg->direccion,
				"3" => ($reg->condicion) ? '<span class="label bg-green">Activado</span>' : '<span class="label bg-red">Desactivado</span>',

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
