<?php
require_once "../modelos/Articulo.php";
require_once "../modelos/Serie.php";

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


$articulo = new Articulo();
$serie = new Serie();

$id_articulo = isset($_POST["id_articulo"]) ? limpiarCadena($_POST["id_articulo"]) : "";
$id_categoria = isset($_POST["id_categoria"]) ? limpiarCadena($_POST["id_categoria"]) : "";
$id_marca = isset($_POST["id_marca"]) ? limpiarCadena($_POST["id_marca"]) : "";
$modelo = isset($_POST["modelo"]) ? limpiarCadena($_POST["modelo"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$stock = isset($_POST["stock"]) ? limpiarCadena($_POST["stock"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : "";
$precio_compra = isset($_POST["precio_compra"]) ? limpiarCadena($_POST["precio_compra"]) : "0";
$precio_venta = isset($_POST["precio_venta"]) ? limpiarCadena($_POST["precio_venta"]) : "0";
$id_condicion_producto = isset($_POST["id_condicion_producto"]) ? limpiarCadena($_POST["id_condicion_producto"]) : "";
$fecha_ingreso = isset($_POST["fecha_ingreso"]) ? limpiarCadena($_POST["fecha_ingreso"]) : "";
$garantia_fabrica = isset($_POST["garantia_fabrica"]) ? limpiarCadena($_POST["garantia_fabrica"]) : "";

$stock = isset($_POST["stock"]) ? limpiarCadena($_POST["stock"]) : 0;
$id_tienda_stock = isset($_POST["id_tienda"]) ? limpiarCadena($_POST["id_tienda"]) : null;


switch ($_GET["op"]) {

    case 'guardaryeditar':

        ini_set('memory_limit', '1024M');
        if (!empty($_FILES['imagen']['tmp_name']) && is_uploaded_file($_FILES['imagen']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));

            if (in_array($_FILES['imagen']['type'], ["image/jpg", "image/jpeg", "image/png"])) {
                // Generar un nombre único para la imagen, conservando la extensión original
                $imagen = $modelo . '.' . $ext;
                $ruta_destino = "../files/articulos/" . $imagen;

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


        if (empty($id_articulo)) {
            if ($stock == 0) {
                $rspta = $articulo->insertarSinStock($id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica);
                echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
            } else {
                $rspta = $articulo->insertarConStock($id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica, $stock, $id_tienda_stock);
                echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
            }
        } else {
            if ($stock == 0) {
                $rspta = $articulo->editarSinStock($id_articulo, $id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica);
                echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
            } else {
                $rspta = $articulo->editarConStock($id_articulo, $id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica);
                echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
            }
        }

        // $rspta = $serie->insertar($id_articulo,$serie);
        break;

    case 'mostrar':
        echo json_encode($articulo->mostrar($id_articulo));
        break;

    case 'listar':
        $rspta = $articulo->listar();
        $data = [];

        while ($reg = $rspta->fetch_object()) {
            $data[] = [
                "0" => ($reg->id_condicion_producto == 1 || $reg->id_condicion_producto == 2 )
                    ? '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_articulo . ')"><i class="fa fa-pencil"></i></button> 
                    <button class="btn btn-danger btn-xs" onclick="desactivar(' . $reg->id_articulo . ')"><i class="fa fa-close"></i></button></div>' : '
                    <div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_articulo . ')"><i class="fa fa-pencil"></i></button> 
                    <button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_articulo . ')"><i class="fa fa-check"></i></button></div>',
                "1" => $reg->nombre,
                "2" => $reg->marca,
                "3" => $reg->categoria,
                "4" => $reg->modelo,
                "5" => '<div style="text-align:center;">' . $reg->stock . '</div>',
                "6" => '<div style="text-align:center;">' . "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px'></div>",
                "7" => '<div style="text-align:center;">' . $reg->precio_compra . '</div>',
                "8" => '<div style="text-align:center;">' . $reg->precio_venta . '</div>',
                // "10" => $reg->condicion_produto,
                "9" => '<div style="text-align:center;">' . $reg->fecha_ingreso . '</div>',
                "10" => '<div style="text-align:center;">' . $reg->garantia_fabrica . '</div>',
                // "12" => ($reg->stock>=1) ? '<span class="label bg-green">Diponoble</span>' : '<span class="label bg-red">No disponible</span>'
                "11" => ($reg->id_condicion_producto == 1)
            ? '<span class="label bg-green">En stock</span>'
            : (($reg->id_condicion_producto == 3)
                ? '<span class="label bg-gray">Descontinuado</span>'
                : '<span class="label bg-red">Sin stock</span>')

            ];
        }
        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;

    case 'listarFiltros':
        $id_categoria = isset($_POST["id_categoria"]) ? limpiarCadena($_POST["id_categoria"]) : '0';
        $id_marca = isset($_POST["id_marca"]) ? limpiarCadena($_POST["id_marca"]) : '0';

        // Consulta base
        $sql = "SELECT
                articulo.id_articulo,
                articulo.nombre,
                marca.nombre as marca,
                categoria.nombre as categoria,
                articulo.modelo,
                articulo.stock,
                articulo.imagen,
                articulo.descripcion,
                articulo.precio_compra,
                articulo.precio_venta,
                articulo.fecha_ingreso,
                articulo.garantia_fabrica,
                articulo.descuento,
                articulo.id_condicion_producto,
                condicion_producto.nombre as condicion
                FROM articulo
                INNER JOIN categoria ON articulo.id_categoria = categoria.id_categoria
                INNER JOIN marca ON articulo.id_marca = marca.id_marca
                INNER JOIN condicion_producto ON articulo.id_condicion_producto = condicion_producto.id_condicion_producto
                WHERE 1=1
            ";

        // Filtramos si $id_categoria != 0
        if ($id_categoria != '0') {
            $sql .= " AND articulo.id_categoria = '$id_categoria' ";
        }

        // Filtramos si $id_marca != 0
        if ($id_marca != '0') {
            $sql .= " AND articulo.id_marca = '$id_marca' ";
        }

        $rspta = ejecutarConsulta($sql);
        $data = [];

        while ($reg = $rspta->fetch_object()) {
            $data[] = [
                "0" => ($reg->id_condicion_producto == 1)
                    ? '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_articulo . ')"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-danger btn-xs" onclick="desactivar(' . $reg->id_articulo . ')"><i class="fa fa-close"></i></button></div>'
                    : '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_articulo . ')"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_articulo . ')"><i class="fa fa-check"></i></button></div>',
                "1" => $reg->nombre,
                "2" => $reg->marca,
                "3" => $reg->categoria,
                "4" => $reg->modelo,
                "5" => $reg->stock,
                "6" => "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px'>",
                "7" => $reg->descripcion,
                "8" => $reg->precio_compra,
                "9" => $reg->precio_venta,
                "10" => $reg->fecha_ingreso,
                "11" => $reg->garantia_fabrica,
                "12" => $reg->descuento,
                "13" => ($reg->id_condicion_producto == 1)
            ? '<span class="label bg-green">En stock</span>'
            : (($reg->id_condicion_producto == 3)
                ? '<span class="label bg-gray">Descontinuado</span>'
                : '<span class="label bg-red">Sin stock</span>')

            ];
        }

        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;


    case 'desactivar':
        echo $articulo->desactivar($id_articulo) ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
        break;

    case 'activar':
        echo $articulo->activar($id_articulo) ? "Datos activados correctamente" : "No se pudo activar los datos";
        break;

    case 'mostrar':
        echo json_encode($articulo->mostrar($id_articulo));
        break;

    case 'selectMarca':
        require_once "../modelos/Marca.php";
        $marca = new Marca();
        $rspta = $marca->select();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_marca . '>' . $reg->nombre . '</option>';
        }
        break;

    case 'selectCategoria':
        require_once "../modelos/Categoria.php";
        $categoria = new Categoria();
        $rspta = $categoria->select();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_categoria . '>' . $reg->nombre . '</option>';
        }
        break;


        // ####################################################################################endregion
    case 'importarExcel':
        if (!empty($_FILES['archivo']['name'])) {
            $archivo = $_FILES['archivo']['tmp_name'];
            require_once "../modelos/Articulo.php";
            $articulo = new Articulo();
            $respuesta = $articulo->importarExcel($archivo);
            echo json_encode($respuesta);
        } else {
            echo json_encode(["error" => "No se recibió el archivo"]);
        }
        break;
}
