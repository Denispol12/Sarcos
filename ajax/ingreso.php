<?php
require_once "../modelos/Ingreso.php";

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

$ingreso = new Ingreso();

$id_ingreso = isset($_POST["id_ingreso"]) ? limpiarCadena($_POST["id_ingreso"]) : "";
$id_usuario = $_SESSION["id_usuario"];
$id_comprobante = isset($_POST["id_comprobante"]) ? limpiarCadena($_POST["id_comprobante"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : "";
$fecha_hora = isset($_POST["fecha_hora"]) ? limpiarCadena($_POST["fecha_hora"]) : "";
$impuesto = isset($_POST["impuesto"]) ? limpiarCadena($_POST["impuesto"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$monto_ingreso = isset($_POST["monto_ingreso"]) ? limpiarCadena($_POST["monto_ingreso"]) : "";


$id_cargo = $_SESSION["id_cargo"];

switch ($_GET["op"]) {
	case 'guardaryeditar':
		if (empty($id_ingreso)) {
			$rspta = $ingreso->insertar($id_usuario, $id_usuario, $id_comprobante, $id_metodo_pago, $numero_comprobante, $fecha_hora, $impuesto, $monto_ingreso, $descripcion, $_POST["id_articulo"], $_POST["cantidad"], $_POST["precio_venta"], $_POST["descuento"]);
			echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
		}
		break;


	case 'anular':
		$rspta = $ingreso->anular($id_ingreso);
		echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
		break;

	case 'mostrar':
		$rspta = $ingreso->mostrar($id_ingreso);
		echo json_encode($rspta);
		break;


	case 'listar':
		$rspta = $ingreso->listar($id_usuario, $id_cargo);
		$data = array();

		while ($reg = $rspta->fetch_object()) {
			// Botón para mostrar los datos generales
			$botonMostrar = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_ingreso . ')"><i class="fa fa-eye"></i></button>';

			$url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/ticket_pago_credito.php?id=";


			// Botón extra que se muestra solo si el tipo_ingreso es venta o servicio.
			$botonDetalle = '';
			if ($reg->tipo_ingreso == 'Venta') {
				$botonDetalle = ' <a class="btn btn-success btn-xs" href="../vistas/venta.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
			} elseif ($reg->tipo_ingreso == 'Servicio') {
				$botonDetalle = ' <a class="btn btn-primary btn-xs" href="../vistas/servicio.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
			} elseif ($reg->tipo_ingreso == 'Inicial') {
				$botonDetalle = ' <a class="btn btn-warning btn-xs" href="../vistas/credito.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
			} elseif ($reg->tipo_ingreso == 'Credito') {
				$botonDetalle = ' <a class="btn btn-danger btn-xs" href="' . $url . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
			} elseif ($reg->tipo_ingreso == 'Separado') {
				$botonDetalle = ' <a class="btn btn-info btn-xs" href="../vistas/pago_separado.php?numero_comprobante=' . $reg->numero_comprobante . '" target="_blank"><i class="fa fa-eye"></i></a>';
			}


			$data[] = array(
				"0" => '<div style="text-align:center;">' . $botonDetalle . '</div>',
				"1" => '<div style="text-align:center;">' . $reg->id_ingreso . '</div>',
				"2" => '<div style="text-align:center;">' . $reg->fecha_hora . '</div>',
				"3" =>  $reg->usuario,
				"4" => '<div style="text-align:center;">' . $reg->tipo_ingreso . '</div>',
				"5" => '<div style="text-align:center;">' . $reg->metodo_pago . '</div>',
				"6" => '<div style="text-align:center;">' . $reg->monto_ingreso . '</div>',
				"7" => '<div style="text-align:center;">' . $reg->nombre_tienda . '</div>',
				"8" => ($reg->estado == 'Activado')
					? '<div style="text-align:center;">' . '<span class="label bg-green">Aceptado</span>' . '</div>'
					: '<div style="text-align:center;">' . '<span class="label bg-red">Anulado</span>' . '</div>',
			);
		}
		$results = array(
			"sEcho" => 1,
			"iTotalRecords" => count($data),
			"iTotalDisplayRecords" => count($data),
			"aaData" => $data
		);
		echo json_encode($results);
		break;


	case 'selectUsuario':
		require_once "../modelos/Usuario.php";
		$usuario = new Usuario();

		$rspta = $usuario->listar();

		while ($reg = $rspta->fetch_object()) {
			echo '<option value=' . $reg->id_usuario . '>' . $reg->nombre . '</option>';
		}
		break;

	case 'selectMetodoPago':
		require_once "../modelos/MetodoPago.php";
		$metodo_pago = new MetodoPago();

		$rspta = $metodo_pago->listar();

		while ($reg = $rspta->fetch_object()) {
			echo '<option value=' . $reg->id_metodo_pago . '>' . $reg->nombre . '</option>';
		}
		break;
}
