<?php
session_start();
require_once "../modelos/Usuario.php";

$usuario = new Usuario();

$id_usuario = isset($_POST["id_usuario"]) ? limpiarCadena($_POST["id_usuario"]) : "";
$nombre = isset($_POST["nombre"]) ? limpiarCadena($_POST["nombre"]) : "";
$id_documento = isset($_POST["id_documento"]) ? limpiarCadena($_POST["id_documento"]) : "";
$numero_documento = isset($_POST["numero_documento"]) ? limpiarCadena($_POST["numero_documento"]) : "";
$direccion = isset($_POST["direccion"]) ? limpiarCadena($_POST["direccion"]) : "";
$telefono = isset($_POST["telefono"]) ? limpiarCadena($_POST["telefono"]) : "";
$email = isset($_POST["email"]) ? limpiarCadena($_POST["email"]) : "";
$id_cargo = isset($_POST["id_cargo"]) ? limpiarCadena($_POST["id_cargo"]) : "";
$login = isset($_POST["login"]) ? limpiarCadena($_POST["login"]) : "";
$clave = isset($_POST["clave"]) ? limpiarCadena($_POST["clave"]) : "";
$imagen = isset($_POST["imagen"]) ? limpiarCadena($_POST["imagen"]) : "";
$id_tienda = isset($_POST["id_tienda"]) ? limpiarCadena($_POST["id_tienda"]) : "";

switch ($_GET["op"]) {
    case 'guardaryeditar':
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

        ini_set('memory_limit', '1024M');
        if (!empty($_FILES['imagen']['tmp_name']) && is_uploaded_file($_FILES['imagen']['tmp_name'])) {
            $ext = strtolower(pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION));

            if (in_array($_FILES['imagen']['type'], ["image/jpg", "image/jpeg", "image/png"])) {
                // Generar un nombre único para la imagen, conservando la extensión original
                $fecha_actual = date('Ymd_His'); // AAAAMMDD_HHMMSS
                $imagen = $nombre . '_' . $fecha_actual . '.' . $ext;

                $ruta_destino = "../files/usuarios/" . $imagen;

                // Antes de guardar la nueva imagen, borrar la anterior si existe y no es default.png
                if (!empty($_POST["imagenactual"]) && $_POST["imagenactual"] != "default.png") {
                    $imagen_anterior = "../files/usuarios/" . $_POST["imagenactual"];
                    if (file_exists($imagen_anterior)) {
                        unlink($imagen_anterior);
                    }
                }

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

        if (!empty($_FILES['fondo']['tmp_name']) && is_uploaded_file($_FILES['fondo']['tmp_name'])) {
            
            $ext = strtolower(pathinfo($_FILES["fondo"]["name"], PATHINFO_EXTENSION));

            if (in_array($_FILES['fondo']['type'], ["image/jpg", "image/jpeg", "image/png"])) {
                // Generar un nombre único para la fondo, conservando la extensión original
                $fecha_actual = date('Ymd_His'); // AAAAMMDD_HHMMSS
                $fondo = $nombre . '_' . $fecha_actual . '.' . $ext;

                $ruta_destino = "../files/fondo/" . $fondo;

                // Antes de guardar la nueva fondo, borrar la anterior si existe y no es default.png
                if (!empty($_POST["fondoactual"]) && $_POST["fondoactual"] != "default.png") {
                    $fondo_anterior = "../files/fondo/" . $_POST["fondoactual"];
                    if (file_exists($fondo_anterior)) {
                        unlink($fondo_anterior);
                    }
                }

                // Definimos las dimensiones máximas deseadas
                $max_ancho = 1280;
                $max_alto  = 720;

                // Procesar la fondo según su formato
                if ($ext == 'jpg' || $ext == 'jpeg') {
                    $origen = imagecreatefromjpeg($_FILES["fondo"]["tmp_name"]);
                } elseif ($ext == 'png') {
                    $origen = imagecreatefrompng($_FILES["fondo"]["tmp_name"]);
                } else {
                    // Si no es uno de los formatos permitidos, simplemente movemos el archivo
                    move_uploaded_file($_FILES["fondo"]["tmp_name"], $ruta_destino);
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

                    // Crear una nueva fondo con las dimensiones calculadas
                    $destino = imagecreatetruecolor($nuevo_ancho, $nuevo_alto);

                    // Si es PNG, preservar la transparencia
                    if ($ext == 'png') {
                        imagealphablending($destino, false);
                        imagesavealpha($destino, true);
                    }

                    // Redimensionar la fondo
                    imagecopyresampled($destino, $origen, 0, 0, 0, 0, $nuevo_ancho, $nuevo_alto, $ancho_original, $alto_original);

                    // Guardar la fondo redimensionada con compresión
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
            
            $fondo = $_POST["fondoactual"];
            
        }

        if (empty($id_usuario)) {
            // Inserción: siempre se procesa la contraseña
            $clavehash = hash("SHA256", $clave);
            $permisos = isset($_POST['permiso']) ? $_POST['permiso'] : array();
            $rspta = $usuario->insertar($nombre, $id_documento, $numero_documento, $direccion, $telefono, $email, $id_cargo, $login, $clavehash, $imagen, $fondo, $permisos, $id_tienda);
            echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar todos los datos del usuario";
        } else {
            // Edición: solo se actualiza la contraseña si se ingresó un valor nuevo
            if (empty($clave)) {
                // Si no se ingresó contraseña, se llama a un método que no la actualiza.
                $permisos = isset($_POST['permiso']) ? $_POST['permiso'] : array();
                $rspta = $usuario->editarSinClave($id_usuario, $nombre, $id_documento, $numero_documento, $direccion, $telefono, $email, $id_cargo, $login, $imagen, $fondo, $permisos, $id_tienda);
            } else {
                // Se ingresó una nueva contraseña, se procesa y se actualiza
                $clavehash = hash("SHA256", $clave);
                $permisos = isset($_POST['permiso']) ? $_POST['permiso'] : array();
                $rspta = $usuario->editar($id_usuario, $nombre, $id_documento, $numero_documento, $direccion, $telefono, $email, $id_cargo, $login, $clavehash, $imagen, $fondo, $permisos, $id_tienda);
            }
            echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
        }
        break;
    case 'desactivar':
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
        $rspta = $usuario->desactivar($id_usuario);
        echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
        break;

    case 'activar':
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
        $rspta = $usuario->activar($id_usuario);
        echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
        break;

    case 'mostrar':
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
        $rspta = $usuario->mostrar($id_usuario);
        echo json_encode($rspta);
        break;

    case 'listar':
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
        $rspta = $usuario->listar();
        $data = array();

        if ($rspta && $rspta instanceof mysqli_result) {
            while ($reg = $rspta->fetch_object()) {
                $data[] = array(
                    "0" => ($reg->condicion) ? '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_usuario . ')"><i class="fa fa-pencil"></i></button>' . ' ' . '<button class="btn btn-danger btn-xs" onclick="desactivar(' . $reg->id_usuario . ')"><i class="fa fa-close"></i></button>' : '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_usuario . ')"><i class="fa fa-pencil"></i></button>' . ' ' . '<button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_usuario . ')"><i class="fa fa-check"></i></button>',
                    "1" => $reg->nombre,
                    "2" => $reg->documento,
                    "3" => '<div style="text-align:center;">' . $reg->numero_documento . '</div>',
                    "4" => '<div style="text-align:center;">' . $reg->telefono . '</div>',
                    "5" => $reg->email,
                    "6" => '<div style="text-align:center;">' . $reg->cargo . '</div>',
                    "7" => '<div style="text-align:center;">' . "<img src='../files/usuarios/" . $reg->imagen . "' height='50px' width='50px'>" . '</div>',
                    "8" => ($reg->condicion) 
                    ? '<div style="text-align:center;">' . '<span class="label bg-green">Activado</span>' . '</div>'
                    : '<div style="text-align:center;">' . '<span class="label bg-red">Desactivado</span>' . '</div>'
                );
            }

            $results = array(
                "sEcho" => 1, // info para datatables
                "iTotalRecords" => count($data), // enviamos el total de registros al datatable
                "iTotalDisplayRecords" => count($data), // enviamos el total de registros a visualizar
                "aaData" => $data
            );
            echo json_encode($results);
        } else {
            echo json_encode(array("error" => "No se pudo obtener la lista de usuarios."));
        }
        break;

    case 'permisos':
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
        require_once "../modelos/Permiso.php";
        $permiso = new Permiso();
        $rspta = $permiso->listar();
        // obtener permisos asignados
        $id = $_GET['id'];
        $marcados = $usuario->listarmarcados($id);
        $valores = array();

        // almacenar permisos asignados
        while ($per = $marcados->fetch_object()) {
            array_push($valores, $per->id_permiso);
        }
        // mostrar la lista de permisos
        while ($reg = $rspta->fetch_object()) {
            $sw = in_array($reg->id_permiso, $valores) ? 'checked' : '';
            echo '<li><input type="checkbox" ' . $sw . ' name="permiso[]" value="' . $reg->id_permiso . '">' . $reg->nombre . '</li>';
        }
        break;

    case 'verificar':
        $logina = $_POST['logina'];
        $clavea = $_POST['clavea'];

        // Hash SHA256 en la contraseña
        $clavehash = hash("SHA256", $clavea);

        $rspta = $usuario->verificar($logina, $clavehash);

        $fetch = $rspta->fetch_object();
        if (isset($fetch)) {
            # Declaramos las variables de sesión
            $_SESSION['id_usuario'] = $fetch->id_usuario;
            $_SESSION['nombre'] = $fetch->nombre;
            $_SESSION['imagen'] = $fetch->imagen;
            $_SESSION['login'] = $fetch->login;

            // <<< NUEVO >>>
            $_SESSION['mostrar_mensaje'] = true;

            // obtenemos los permisos
            $marcados = $usuario->listarmarcados($fetch->id_usuario);

            // declaramos el array para almacenar todos los permisos
            $valores = array();

            // almacenamos los permisos marcados en el array
            while ($per = $marcados->fetch_object()) {
                array_push($valores, $per->id_permiso);
            }

            // determinamos los accesos al usuario
            in_array(1, $valores) ? $_SESSION['escritorio'] = 1 : $_SESSION['escritorio'] = 0;
            in_array(2, $valores) ? $_SESSION['almacen'] = 1 : $_SESSION['almacen'] = 0;
            in_array(3, $valores) ? $_SESSION['ventas'] = 1 : $_SESSION['ventas'] = 0;
            in_array(4, $valores) ? $_SESSION['acceso'] = 1 : $_SESSION['acceso'] = 0;
            // ... después de haber establecido otros permisos de sesión
            in_array(5, $valores) ? $_SESSION['caja'] = 1 : $_SESSION['caja'] = 0; // Suponiendo que 8 es el ID para el permiso de caja
            in_array(6, $valores) ? $_SESSION['cobranza'] = 1 : $_SESSION['cobranza'] = 0; // Suponiendo que 9 es para cobranza
            in_array(7, $valores) ? $_SESSION['creditos'] = 1 : $_SESSION['creditos'] = 0; // Suponiendo que 10 es para créditos
            in_array(8, $valores) ? $_SESSION['clientes'] = 1 : $_SESSION['clientes'] = 0;
            in_array(9, $valores) ? $_SESSION['admin_clientes'] = 1 : $_SESSION['admin_clientes'] = 0;
        }
        echo json_encode($fetch);
        break;

    case 'selectDocumento':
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
        require_once "../modelos/Documento.php";
        $documento = new Documento();
        $rspta = $documento->listar();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_documento . '>' . $reg->nombre . '</option>';
        }
        break;

    case 'selectCargo':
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
        require_once "../modelos/Cargo.php";
        $cargo = new Cargo();
        $rspta = $cargo->listar();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_cargo . '>' . $reg->nombre . '</option>';
        }
        break;

    case 'selectTienda':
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
        require_once "../modelos/Tienda.php";
        $tienda = new Tienda();
        $rspta = $tienda->listar();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_tienda . '>' . $reg->nombre . '</option>';
        }
        break;

    case 'salir':
        // limpiamos las variables de la sesión
        session_unset();

        // destruimos la sesión
        session_destroy();

        // redireccionamos al login
        header("Location: /");
        break;
}
