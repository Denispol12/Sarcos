<?php
require_once "../modelos/Perfil.php";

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

$perfil = new Perfil();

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
$fondo = isset($_POST["fondo"]) ? limpiarCadena($_POST["fondo"]) : "";


switch ($_GET["op"]) {
    case 'guardaryeditar':

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        //file_put_contents(__DIR__ . '/debug_venta_post_aniadir.txt', print_r($_POST, true));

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


        // Edición: solo se actualiza la contraseña si se ingresó un valor nuevo
        if (empty($clave)) {
            //file_put_contents(__DIR__ . '/debug_venta_post_aniadir.txt', print_r($_POST, true));

            // Si no se ingresó contraseña, se llama a un método que no la actualiza.
            $rspta = $perfil->editarPerfil($id_usuario, $nombre, $direccion, $email, $telefono, $login, $imagen, $fondo);
        } else {
            // Se ingresó una nueva contraseña, se procesa y se actualiza
            $clavehash = hash("SHA256", $clave);
            $rspta = $perfil->editarPerfilContra($id_usuario, $nombre, $direccion, $email, $telefono, $login, $imagen, $fondo, $clavehash);
        }
        echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";

        // Si no se ingresó contraseña, se llama a un método que no la actualiza.

        break;

    case 'mostrar':
        $rspta = $perfil->mostrar($id_usuario);
        echo json_encode($rspta);
        break;
}
