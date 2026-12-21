<?php
require_once "../modelos/Personalizacion.php";

$personalizacion = new Personalizacion();
$op = $_GET["op"] ?? "";

switch ($op) {
    case 'guardar':
        $header_background = $_POST["header_background"] ?? '';
        $sidebar_hover_background = $_POST["sidebar_hover_background"] ?? '';
        $sidebar_hover_color = $_POST["sidebar_hover_color"] ?? '';
        $sidebar_border_radius = $_POST["sidebar_border_radius"] ?? '';
        $table_header_background = $_POST["table_header_background"] ?? '';
        $table_header_color = $_POST["table_header_color"] ?? '';
        $table_text_color = $_POST["table_text_color"] ?? '';

        // Actualizamos todos
        $personalizacion->guardar('header_background', $header_background);
        $personalizacion->guardar('sidebar_hover_background', $sidebar_hover_background);
        $personalizacion->guardar('sidebar_hover_color', $sidebar_hover_color);
        $personalizacion->guardar('sidebar_border_radius', $sidebar_border_radius);
        $personalizacion->guardar('table_header_background', $table_header_background);
        $personalizacion->guardar('table_header_color', $table_header_color);
        $personalizacion->guardar('table_text_color', $table_text_color);

        // Si hay logo
        if (!empty($_FILES["logo"]["name"])) {
            $nombre_archivo = time() . "_" . basename($_FILES["logo"]["name"]);
            $ruta = "../files/logo/" . $nombre_archivo;
            move_uploaded_file($_FILES["logo"]["tmp_name"], $ruta);
            $personalizacion->guardar('logo', $nombre_archivo);
        }

        echo "ok";
        break;

    case 'mostrar':
        $data = $personalizacion->mostrar();
        echo json_encode($data);
        break;
}
