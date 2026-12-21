<?php
require_once "../modelos/Venta.php";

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

$venta = new Venta();

$id_venta = isset($_POST["id_venta"]) ? limpiarCadena($_POST["id_venta"]) : "";
$id_cliente = isset($_POST["id_cliente"]) ? limpiarCadena($_POST["id_cliente"]) : "";
$id_usuario = $_SESSION["id_usuario"];
$id_comprobante = isset($_POST["id_comprobante"]) ? limpiarCadena($_POST["id_comprobante"]) : "";
$id_metodo_pago = isset($_POST["id_metodo_pago"]) ? limpiarCadena($_POST["id_metodo_pago"]) : "";
$numero_comprobante = isset($_POST["numero_comprobante"]) ? limpiarCadena($_POST["numero_comprobante"]) : "";
$fecha_hora = isset($_POST["fecha_hora"]) ? limpiarCadena($_POST["fecha_hora"]) : "";
$impuesto = isset($_POST["impuesto"]) ? limpiarCadena($_POST["impuesto"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$total_venta = isset($_POST["total_venta"]) ? limpiarCadena($_POST["total_venta"]) : "";
$garantia_tienda = isset($_POST["garantia_tienda"]) ? limpiarCadena($_POST["garantia_tienda"]) : "";
$registrar = isset($_POST["registrar"]) ? limpiarCadena($_POST["registrar"]) : "";


$id_tienda1 = isset($_POST["id_tienda1"]) ? limpiarCadena($_POST["id_tienda1"]) : "";

$id_cargo = $_SESSION["id_cargo"];

switch ($_GET["op"]) {
	case 'guardaryeditar':

		if (empty($id_venta)) {
			// Depuración temporal: mostrar POST recibido
			//file_put_contents(__DIR__ . '/debug_venta_post_aniadir.txt', print_r($_POST, true));
			// Asegurarse de obtener correctamente los arrays enviados por POST
			$id_articulo = isset($_POST["id_articulo"]) ? $_POST["id_articulo"] : array();
			$cantidad    = isset($_POST["cantidad"]) ? $_POST["cantidad"] : array();
			$serie       = isset($_POST["serie"]) ? $_POST["serie"] : array();
			$precio_venta = isset($_POST["precio_venta"]) ? $_POST["precio_venta"] : array();
			$descuento   = isset($_POST["descuento"]) ? $_POST["descuento"] : array();
			$id_tienda   = isset($_POST["id_tienda"]) ? $_POST["id_tienda"] : array();

			$rspta = $venta->insertar($id_cliente, $id_usuario, $id_comprobante, $id_metodo_pago, $numero_comprobante, $fecha_hora, $impuesto, $total_venta, $descripcion, $registrar, $id_articulo, $cantidad, $serie, $precio_venta, $descuento, $id_tienda, $id_tienda1);
			echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
		} else {
			if ($id_cargo == 1 || $id_cargo == 2) {
				// Depuración temporal: mostrar POST recibido
				//file_put_contents(__DIR__ . '/debug_venta_post_editar.txt', print_r($_POST, true));
				// Asegurarse de obtener correctamente los arrays enviados por POST
				$id_detalle_venta = isset($_POST["id_detalle_venta"]) ? $_POST["id_detalle_venta"] : array();
				//$id_articulo = isset($_POST["id_articulo"]) ? $_POST["id_articulo"] : array();
				$cantidad    = isset($_POST["cantidad"]) ? $_POST["cantidad"] : array();
				$serie       = isset($_POST["serie"]) ? $_POST["serie"] : array();
				$precio_venta = isset($_POST["precio_venta"]) ? $_POST["precio_venta"] : array();
				$descuento   = isset($_POST["descuento"]) ? $_POST["descuento"] : array();
				//$id_tienda   = isset($_POST["id_tienda"]) ? $_POST["id_tienda"] : array();

				$rspta = $venta->editar($id_venta, $id_cliente, $id_usuario, $id_comprobante, $id_metodo_pago, $numero_comprobante, $fecha_hora, $impuesto, $total_venta, $descripcion, $registrar, $id_tienda1, $id_detalle_venta, $cantidad, $serie, $precio_venta, $descuento);
			}
			echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
		}
		break;


	case 'anular':
		error_log("ID Venta: " . $id_venta);

		error_log("Número comprobante: " . $numero_comprobante);

		$rspta = $venta->anular($id_venta, $numero_comprobante);
		echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
		break;

	case 'mostrar':
		$rspta = $venta->mostrar($id_venta);
		echo json_encode($rspta);
		break;

	case 'mostrarNumero':
		$rspta = $venta->mostrarNumero($numero_comprobante);
		echo json_encode($rspta);
		break;

	case 'mostrarPorNumeroComprobante':
		$numero_comprobante = $_POST["numero_comprobante"];
		$rspta = $venta->mostrarPorNumeroComprobante($numero_comprobante);
		echo json_encode($rspta);
		break;

	case 'listarDetallePorNumeroComprobante':
		$numero_comprobante = $_GET["numero_comprobante"];
		$rspta = $venta->listarDetallePorNumeroComprobante($numero_comprobante);

		$total = 0;
		echo ' <thead style="background-color:#A9D0F5">
        <th>Articulo</th>
		<th>Serie</th>
        <th>Cantidad</th>
        <th>Precio Venta</th>
        <th>Descuento</th>
        <th>Subtotal</th>
       </thead>';
		while ($reg = $rspta->fetch_object()) {
			echo '<tr class="filas">
						<td>' . $reg->nombre . '</td>
						<td>
							<textarea class="serieAuto" readonly="autoGrow(this)" style="overflow:hidden; resize:none; width:100%;" rows="1" >' . htmlspecialchars($reg->serie) . '</textarea>
						</td>
						<td>' . $reg->cantidad . '</td>
						<td>' . $reg->precio_venta . '</td>
						<td>' . $reg->descuento . '</td>
						<td>' . $reg->subtotal . '</td></tr>';
			$total = $total + ($reg->precio_venta * $reg->cantidad - $reg->descuento);
		}
		echo '<tfoot>
         <th>TOTAL</th>
         <th></th>
         <th></th>
         <th></th>
         <th></th>
         <th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_venta" id="total_venta"></th>
       </tfoot>';

		echo '<script>
				document.querySelectorAll(".serieAuto").forEach(function(textarea) {
					setTimeout(function() {
						autoGrow(textarea);
					}, 100);
				});
				</script>';

		break;


	// case 'listarDetalle':
	// 	// Recibimos el id_venta
	// 	$id = $_GET['id'];
	// 	$rspta = $venta->listarDetalle($id);
	// 	$total = 0;
	// 	echo '<thead style="background-color:#A9D0F5">
	// 			<th>Opciones</th>
	// 			<th>Articulo</th>
	// 			<th style="width:100px;">Marca</th>
	// 			<th style="width:150px;">Modelo</th>
	// 			<th>Serie</th>
	// 			<th>Cantidad</th>
	// 			<th>Precio Venta</th>
	// 			<th>Descuento</th>
	// 			<th>Subtotal</th>
	// 		</thead>';
	// 	while ($reg = $rspta->fetch_object()) {
	// 		echo '<tr class="filas">
	// 					<td></td>
	// 					<td>' . $reg->articulo . '</td>
	// 					<td>' . $reg->marca . '</td>
	// 					<td>' . $reg->modelo . '</td>
	// 					<td>
	// 					  <textarea class="serieAuto" readonly="autoGrow(this)" style="overflow:hidden; resize:none; width: 150px;" rows="1" >' . htmlspecialchars($reg->serie) . '</textarea>
	// 					</td>
	// 					<td>' . $reg->cantidad . '</td>
	// 					<td>' . $reg->precio_venta . '</td>
	// 					<td>' . $reg->descuento . '</td>
	// 					<td>' . $reg->subtotal . '</td>
	// 				</tr>';
	// 		$total = $total + ($reg->precio_venta * $reg->cantidad - $reg->descuento);
	// 	}
	// 	echo '<tfoot>
	// 				<th>TOTAL</th>
	// 				<th></th>
	// 				<th></th>
	// 				<th></th>
	// 				<th></th>
	// 				<th></th>
	// 				<th></th>
	// 				<th></th>
	// 				<th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_venta" id="total_venta"></th>
	// 			</tfoot>';
	// 	echo '<script>
	// 			document.querySelectorAll(".serieAuto").forEach(function(textarea) {
	// 				setTimeout(function() {
	// 					autoGrow(textarea);
	// 				}, 100);
	// 			});
	// 			</script>';

	// 	break;

	case 'listarDetalle':
		$id = $_GET['id'];
		$rspta = $venta->listarDetalle($id);
		$total = 0;

		if ($id_cargo == 1 || $id_cargo == 2) {
			echo '<thead style="background-color:#A9D0F5">
					<th>Opciones</th>
					<th>Artículo</th>
					<th style="width:100px;">Marca</th>
					<th style="width:150px;">Modelo</th>
					<th>Serie</th>
					<th>Cantidad</th>
					<th>Precio Venta</th>
					<th>Descuento</th>
					<th>Subtotal</th>
				</thead>';

			while ($reg = $rspta->fetch_object()) {
				$subtotal = ($reg->precio_venta * $reg->cantidad) - $reg->descuento;
				echo '<tr class="filas">
					<td>
						<input type="hidden" name="id_detalle_venta[]" value="' . $reg->id_detalle_venta . '">
					</td>
					<td>' . $reg->articulo . '</td>
					<td>' . $reg->marca . '</td>
					<td>' . $reg->modelo . '</td>
					<td>
						<textarea name="serie[]" class="serieAuto" style="overflow:hidden; resize:none; width:150px;" rows="1" 
							oninput="autoGrow(this)">' . htmlspecialchars($reg->serie) . '</textarea>
					</td>
					<td>
						<input type="number" name="cantidad[]" value="' . $reg->cantidad . '" 
							class="form-control cantidad" min="1" step="1" style="width:80px;">
					</td>
					<td>
						<input type="number" name="precio_venta[]" value="' . $reg->precio_venta . '" 
							class="form-control precio_venta" step="0.01" style="width:100px;">
					</td>
					<td>
						<input type="number" name="descuento[]" value="' . $reg->descuento . '" 
							class="form-control descuento" step="0.01" style="width:100px;">
					</td>
					<td>
						<span class="subtotal">' . number_format($subtotal, 2) . '</span>
					</td>
				</tr>';
				$total += $subtotal;
			}

			echo '<tfoot>
					<th>TOTAL</th>
					<th></th><th></th><th></th><th></th><th></th><th></th><th></th>
					<th><h4 id="total">S/. ' . number_format($total, 2) . '</h4>
						<input type="hidden" name="total_venta" id="total_venta" value="' . $total . '">
					</th>
				</tfoot>';

			echo '<script>
					function recalcularTotales() {
						let total = 0;
						document.querySelectorAll("tr.filas").forEach(function(row) {
							let cantidad = parseFloat(row.querySelector(".cantidad").value) || 0;
							let precio = parseFloat(row.querySelector(".precio_venta").value) || 0;
							let descuento = parseFloat(row.querySelector(".descuento").value) || 0;
							let subtotal = (cantidad * precio) - descuento;
							row.querySelector(".subtotal").textContent = subtotal.toFixed(2);
							total += subtotal;
						});
						document.getElementById("total").textContent = "S/. " + total.toFixed(2);
						document.getElementById("total_venta").value = total.toFixed(2);
					}

					document.querySelectorAll(".cantidad, .precio_venta, .descuento").forEach(function(input) {
						input.addEventListener("input", recalcularTotales);
					});

					document.querySelectorAll(".serieAuto").forEach(function(textarea) {
						setTimeout(function() { autoGrow(textarea); }, 100);
					});
				</script>';
		} else {
			echo '<thead style="background-color:#A9D0F5">
				<th>Opciones</th>
				<th>Articulo</th>
				<th style="width:100px;">Marca</th>
				<th style="width:150px;">Modelo</th>
				<th>Serie</th>
				<th>Cantidad</th>
				<th>Precio Venta</th>
				<th>Descuento</th>
				<th>Subtotal</th>
			</thead>';
			while ($reg = $rspta->fetch_object()) {
				echo '<tr class="filas">
						<td></td>
						<td>' . $reg->articulo . '</td>
						<td>' . $reg->marca . '</td>
						<td>' . $reg->modelo . '</td>
						<td>
						  <textarea class="serieAuto" readonly="autoGrow(this)" style="overflow:hidden; resize:none; width: 150px;" rows="1" >' . htmlspecialchars($reg->serie) . '</textarea>
						</td>
						<td>' . $reg->cantidad . '</td>
						<td>' . $reg->precio_venta . '</td>
						<td>' . $reg->descuento . '</td>
						<td>' . $reg->subtotal . '</td>
					</tr>';
				$total = $total + ($reg->precio_venta * $reg->cantidad - $reg->descuento);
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
					<th><h4 id="total">S/. ' . $total . '</h4><input type="hidden" name="total_venta" id="total_venta"></th>
				</tfoot>';
			echo '<script>
				document.querySelectorAll(".serieAuto").forEach(function(textarea) {
					setTimeout(function() {
						autoGrow(textarea);
					}, 100);
				});
				$("#btnGuardar").hide();
				</script>';
		}
		break;


	case 'listar':
		$rspta = $venta->listar($id_usuario, $id_cargo);

		$data = array();

		while ($reg = $rspta->fetch_object()) {

			$url = "http://" . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['REQUEST_URI']), '/\\') . "/ticket_venta.php?id=";


			// Botón “ver” (siempre visible)
			$btnVer = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_venta . ')">'
				. '<i class="fa fa-eye"></i></button>';

			// Botón “anular” sólo si está activo y el cargo es 1 o 2
			$btnAnular = '';
			if ($reg->id_estado_venta == 1 && in_array($id_cargo, [1, 2])) {
				$btnAnular = ' <button class="btn btn-danger btn-xs" '
					. 'onclick="anular(' . $reg->id_venta
					. ', \'' . $reg->numero_comprobante . '\')">'
					. '<i class="fa fa-close"></i></button>';
			}

			// Botón “archivo” (siempre visible)
			$btnArchivo = '
			<button class="btn btn-info btn-xs"
			onclick="verTicket(' . $reg->id_venta . ')">
			<i class="fa fa-file-text-o"></i>
			</button>';

			$data[] = array(
				"0" => '<div style="text-align:center;">' . $btnVer . $btnAnular . $btnArchivo . '</div>',
				"1" => '<div style="text-align:center;">' . $reg->id_venta . '</div>',
				"2" => '<div style="text-align:center;">' . $reg->fecha_hora,
				'</div>',
				"3" => $reg->usuario,
				"4" => $reg->cliente,
				"5" => '<div style="text-align:center;">' . $reg->documento . '</div>',
				"6" => $reg->comprobante,
				"7" => '<div style="text-align:center;">' . $reg->total_venta . '</div>',
				"8" => $reg->metodo_pago,
				"9" => $reg->nombre_tienda,
				"10" => ($reg->id_estado_venta == 1)
					? '<div style="text-align:center;">' . '<span class="label bg-green">Aceptado</span>' . '</div>'
					: '<div style="text-align:center;">' . '<span class="label bg-red">Anulado</span>' . '</div>',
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

	case 'registrar':
		error_log("ID Venta: " . $id_venta);
		$rspta = $venta->registrar($id_venta);
		echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
		break;

	case 'listarregistrar':
		$rspta = $venta->listarregistrar();

		$data = array();

		while ($reg = $rspta->fetch_object()) {
			if ($reg->id_comprobante == 1) {
				$url = '../reportes/exFactura.php?id=';
			} else {
				$url = '../reportes/exFactura.php?id=';
			}

			$data[] = array(
				// "0" => $reg->id_comprobante,
				"0" => (
					($reg->registrar == 1)
					? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_venta . ')"><i class="fa fa-eye"></i></button> ' .
					'<button class="btn btn-success
					 btn-xs" onclick="registrar(' . $reg->id_venta . ')"><i class="fa fa-check"></i></button>'
					: '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_venta . ')"><i class="fa fa-eye"></i></button>'
				) . '<a target="_blank" href="' . $url . $reg->id_venta . '"> <button class="btn btn-info btn-xs"><i class="fa fa-file"></i></button></a>',
				"1" => $reg->id_venta,
				"2" => $reg->fecha_hora,
				"3" => $reg->usuario,
				"4" => $reg->cliente,
				"5" => $reg->documento,
				"6" => $reg->comprobante,
				"7" => $reg->total_venta,
				"8" => $reg->metodo_pago,
				"9" => ($reg->id_estado_venta == 1) ? '<span class="label bg-green">Aceptado</span>' : '<span class="label bg-red">Anulado</span>',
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
		$fecha_pago_fecha = isset($_POST["fecha_pago_fecha"]) ? limpiarCadena($_POST["fecha_pago_fecha"]) : "";
		// Asumiendo que creaste una instancia de la clase Venta en $venta
		$numero_comprobante = $venta->generarNumeroComprobante($fecha_pago_fecha);
		echo $numero_comprobante;
		break;

	case 'selectCliente':
		require_once "../modelos/Cliente.php";
		$cliente = new Cliente();

		$rspta = $cliente->listar();

		while ($reg = $rspta->fetch_object()) {
			echo '<option value=' . $reg->id_cliente . '>' . $reg->nombre . '</option>';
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


	case 'selectComprobante':
		require_once "../modelos/Comprobante.php";
		$comprobante = new Comprobante();

		$rspta = $comprobante->listar();

		while ($reg = $rspta->fetch_object()) {
			echo '<option value=' . $reg->id_comprobante . '>' . $reg->nombre . '</option>';
		}
		break;

	case 'listarArticulos':
		require_once "../modelos/Articulo.php";

		$id_tienda = isset($_GET["id_tienda"]) ? intval($_GET["id_tienda"]) : 0;

		$articulo = new Articulo();

		$rspta = $articulo->listarStock($id_tienda);
		$data = array();

		while ($reg = $rspta->fetch_object()) {
			$data[] = array(
				// "0" => '<button class="btn btn-warning" onclick="agregarDetalle(' . $reg->id_articulo . ',\'' . $reg->nombre . '\',' . $reg->precio_venta . ', ' . $reg->stock . ')"><span class="fa fa-plus"></span></button>',
				// "0" => '<button class="btn btn-warning" onclick="agregarDetalle(' . $reg->id_articulo . ', \'' . addslashes($reg->nombre) . '\', ' . $reg->precio_venta . ', \'\', ' . $reg->stock . ')"><span class="fa fa-plus"></span></button>',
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
				"7" => "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px'>"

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

	case 'buscarCliente':
		$termino = isset($_POST["termino"]) ? limpiarCadena($_POST["termino"]) : "";
		$rspta = $venta->buscarCliente($termino);

		// Construimos un array para almacenar los resultados
		$data = array();
		while ($reg = $rspta->fetch_object()) {
			$data[] = array(
				"id_cliente"        => $reg->id_cliente,
				"nombre"            => $reg->nombre,
				"numero_documento"  => $reg->numero_documento
			);
		}

		// Devolvemos la respuesta como JSON puro
		echo json_encode($data);
		break;
}
