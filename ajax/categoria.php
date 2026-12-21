<?php
require_once "../modelos/Categoria.php";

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

$categoria = new Categoria();

$id_categoria = isset($_POST["id_categoria"]) ? limpiarCadena($_POST["id_categoria"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : "";

switch ($_GET["op"]) {
	case 'guardaryeditar':
		ini_set('memory_limit', '1024M');
        if (!empty($_FILES['imagen']['tmp_name']) && is_uploaded_file($_FILES['imagen']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));
            
            if (in_array($_FILES['imagen']['type'], ["image/jpg", "image/jpeg", "image/png"])) {
                // Generar un nombre único para la imagen, conservando la extensión original
                $imagen = $nombre . '.' . $ext;
                $ruta_destino = "../files/categorias/" . $imagen;
                
                // Definimos las dimensiones máximas deseadas
                $max_ancho = 800;
                $max_alto  = 800;
                
                // Procesar la imagen según su formato
                if ($ext == 'jpg' || $ext == 'jpeg') {
                    $origen = imagecreatefromjpeg($_FILES["imagen"]["tmp_name"]);
                } elseif ($ext == 'png') {
                    $origen = imagecreatefrompng($_FILES["imagen"]["tmp_name"]);
                } else {
                    // Si no es uno de los formatos permitidos, simplemente movemos el archivo
                    move_uploaded_file($_FILES["imagen"]["tmp_name"], $ruta_destino);
                    $origen = false;
                }
                
                if ($origen !== false) {
                    // Obtener dimensiones originales
                    $ancho_original = imagesx($origen);
                    $alto_original = imagesy($origen);
                    
                    // Calcular el ratio para mantener la proporción sin exceder las dimensiones máximas
                    $ratio = min($max_ancho / $ancho_original, $max_alto / $alto_original);
                    $nuevo_ancho = (int)($ancho_original * $ratio);
                    $nuevo_alto  = (int)($alto_original * $ratio);
                    
                    // Crear una nueva imagen con las dimensiones calculadas
                    $destino = imagecreatetruecolor($nuevo_ancho, $nuevo_alto);
                    
                    // Si es PNG, preservar la transparencia
                    if ($ext == 'png') {
                        imagealphablending($destino, false);
                        imagesavealpha($destino, true);
                    }
                    
                    // Redimensionar la imagen
                    imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevo_ancho, $nuevo_alto, $ancho_original, $alto_original);
                    
                    // Guardar la imagen redimensionada con compresión
                    if ($ext == 'jpg' || $ext == 'jpeg') {
                        // El tercer parámetro es la calidad (0 a 100)
                        imagejpeg($destino, $ruta_destino, 75);
                    } elseif ($ext == 'png') {
                        // El tercer parámetro es el nivel de compresión (0 sin compresión - 9 máxima)
                        imagepng($destino, $ruta_destino, 5);
                    }
                    
                    // Liberar la memoria
                    imagedestroy($origen);
                    imagedestroy($destino);
                }
            }
        } else {
            $imagen = $_POST["imagenactual"];
        }
		if (empty($id_categoria)) {
			$rspta = $categoria->insertar($nombre, $descripcion,$imagen);
			echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
		} else {
			$rspta = $categoria->editar($id_categoria, $nombre, $descripcion, $imagen);
			echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
		}
		break;


	case 'desactivar':
		$rspta = $categoria->desactivar($id_categoria);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta = $categoria->activar($id_categoria);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;

	case 'mostrar':
		$rspta = $categoria->mostrar($id_categoria);
		echo json_encode($rspta);
		break;

	case 'listar':
		$rspta = $categoria->listar();
		$data = array();

		while ($reg = $rspta->fetch_object()) {
			$data[] = array(
				"0" => ($reg->condicion)
					? '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_categoria . ')"><i class="fa fa-pencil"></i></button>' . ' ' . '<button class="btn btn-danger btn-xs" onclick="desactivar(' . $reg->id_categoria . ')"><i class="fa fa-close"></i></button>' : '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_categoria . ')"><i class="fa fa-pencil"></i></button>' . ' ' . '<button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_categoria . ')"><i class="fa fa-check"></i></button>',
				"1" => $reg->nombre,
				"2" => $reg->descripcion,
				"3" => ($reg->condicion) 
                ? '<div style="text-align:center;">' . '<span class="label bg-green">Activado</span>' . '</div>' 
                : '<div style="text-align:center;">' . '<span class="label bg-red">Desactivado</span>' . '</div>',
				// "4" => $reg->imagen,
				"4" => "<img src='../files/categorias/" . $reg->imagen . "' height='50px' width='50px'>",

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
