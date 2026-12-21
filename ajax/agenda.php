<?php
// Incluir conexión a base de datos
require_once "../modelos/Agenda.php";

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

$agenda = new Agenda();

// Obtenemos el ID del usuario de la sesión
$id_usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0;

// Limpiamos las variables
$id = isset($_POST["id"]) ? limpiarCadena($_POST["id"]) : "";
$titulo = isset($_POST["titulo"]) ? limpiarCadena($_POST["titulo"]) : "";
$descripcion = isset($_POST["descripcion"]) ? limpiarCadena($_POST["descripcion"]) : "";
$fecha = isset($_POST["fecha"]) ? limpiarCadena($_POST["fecha"]) : "";
$hora = isset($_POST["hora"]) ? limpiarCadena($_POST["hora"]) : "";
$tipo_tarea = isset($_POST["tipo_tarea"]) ? limpiarCadena($_POST["tipo_tarea"]) : "";
$color = isset($_POST["color"]) ? limpiarCadena($_POST["color"]) : "#007bff";

switch ($_GET["op"]) {

    case 'guardaryeditar':
        if (empty($id)) {
            $rspta = $agenda->insertar($titulo, $descripcion, $fecha, $hora, $tipo_tarea, $color, $id_usuario);
            echo $rspta ? "Evento registrado correctamente" : "No se pudo registrar el evento";
        } else {
            $rspta = $agenda->editar($id, $titulo, $descripcion, $fecha, $hora, $tipo_tarea, $color);
            echo $rspta ? "Evento actualizado correctamente" : "No se pudo actualizar el evento";
        }
        break;

    case 'cancelar':
        $rspta = $agenda->cancelar($id);
        echo $rspta ? "Evento desactivado correctamente" : "No se pudo desactivar el evento";
        break;

    case 'terminar':
        $rspta = $agenda->terminar($id);
        echo $rspta ? "Evento terminado correctamente" : "No se pudo terminar el evento";
        break;

    case 'anular':
        $rspta = $agenda->anular($id);
        echo $rspta ? "Evento eliminado correctamente" : "No se pudo eliminar el evento";
        break;

    case 'mostrar':
        $rspta = $agenda->mostrar($id);
        echo json_encode($rspta);
        break;

    case 'listar':
        $rspta = $agenda->listar($id_usuario);
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            // Botones según el estado
            if ($reg->estado == 1 || $reg->estado == 2 || $reg->estado == 3) {
                $botones = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id . ')" title="Editar"><i class="fa fa-pencil"></i></button>' .
                    ' <button class="btn btn-danger btn-xs" onclick="cancelar(' . $reg->id . ')" title="Cancelar"><i class="fa fa-close"></i></button>' .
                    ' <button class="btn btn-success btn-xs" onclick="terminar(' . $reg->id . ')" title="Terminar"><i class="fa fa-check"></i></button>' .
                    ' <button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id . ')" title="Anular"><i class="fa fa-trash"></i></button>';
            } else {
                $botones = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id . ')" title="Mostrar"><i class="fa fa-pencil"></i></button>' .
                    ' <button class="btn btn-info btn-xs" onclick="mostrar(' . $reg->id . ')" title="Ver detalles"><i class="fa fa-eye"></i></button>';
            }

            $data[] = array(
                "0" => $botones,
                "1" => $reg->usuario,
                "2" => $reg->titulo,
                "3" => $reg->fecha_formato,
                "4" => $reg->hora_formato,
                "5" => '<span class="label" style="background-color: ' . $reg->color . '">' . $reg->tipo_tarea . '</span>',
                "6" => substr($reg->descripcion, 0, 50) . (strlen($reg->descripcion) > 50 ? '...' : ''),
                ($reg->estado == 1)
                    ? '<div style="text-align:center;">' . '<span class="label bg-green">Activo</span>' . '</div>'
                    : (($reg->estado == 2) ? '<div style="text-align:center;">' . '<span class="label bg-blue">Completado</span>' . '</div>'
                        : (($reg->estado == 3) ? '<div style="text-align:center;">' . '<span class="label bg-red">Olvidado</span>' . '</div>'
                            : (($reg->estado == 4) ? '<div style="text-align:center;">' . '<span class="label bg-orange">Cancelado</span>' . '</div>'
                                : (($reg->estado == 5) ? '<div style="text-align:center;">' . '<span class="label bg-gray">Anulado</span>' : '')))),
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

    case 'listar_filtrado':
        $estado = isset($_GET["estado"]) ? $_GET["estado"] : '';
        $condicion_estado = "";

        if ($estado !== '') {
            $condicion_estado = "estado='$estado'";
        } else {
            $condicion_estado = "estado='1' OR estado='0'";
        }

        $sql = "SELECT id, titulo, descripcion, fecha, hora, tipo_tarea, color, estado, usuario.nombre as usuario,
                DATE_FORMAT(fecha, '%d/%m/%Y') as fecha_formato,
                DATE_FORMAT(hora, '%h:%i %p') as hora_formato
                FROM agenda 
                INNER JOIN usuario ON agenda.id_usuario = usuario.id_usuario
                -- WHERE usuario.id_usuario='$id_usuario' $condicion_estado
                WHERE $condicion_estado
                ORDER BY fecha DESC, hora DESC";

        $rspta = ejecutarConsulta($sql);
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            // Botones según el estado
            if ($reg->estado == 1 || $reg->estado == 2 || $reg->estado == 3) {
                $botones = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id . ')" title="Editar"><i class="fa fa-pencil"></i></button>' .
                    ' <button class="btn btn-danger btn-xs" onclick="cancelar(' . $reg->id . ')" title="Cancelar"><i class="fa fa-close"></i></button>' .
                    ' <button class="btn btn-success btn-xs" onclick="terminar(' . $reg->id . ')" title="Terminar"><i class="fa fa-check"></i></button>' .
                    ' <button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id . ')" title="Anular"><i class="fa fa-trash"></i></button>';
            } else {
                $botones = '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id . ')" title="Editar"><i class="fa fa-pencil"></i></button>' .
                    ' <button class="btn btn-info btn-xs" onclick="verDetalle(' . $reg->id . ')" title="Ver detalles"><i class="fa fa-eye"></i></button>' .
                    ' <button class="btn btn-danger btn-xs" onclick="cancelar(' . $reg->id . ')" title="Cancelar"><i class="fa fa-close"></i></button>' .
                    ' <button class="btn btn-danger btn-xs" onclick="anular(' . $reg->id . ')" title="Anular"><i class="fa fa-trash"></i></button>';
            }

            $data[] = array(
                "0" => $botones,
                "1" => $reg->usuario,
                "2" => $reg->titulo,
                "3" => $reg->fecha_formato,
                "4" => $reg->hora_formato,
                "5" => '<span class="label" style="background-color: ' . $reg->color . '">' . $reg->tipo_tarea . '</span>',
                "6" => substr($reg->descripcion, 0, 50) . (strlen($reg->descripcion) > 50 ? '...' : ''),
                ($reg->estado == 1)
                    ? '<div style="text-align:center;">' . '<span class="label bg-green">Activo</span>' . '</div>'
                    : (($reg->estado == 2) ? '<div style="text-align:center;">' . '<span class="label bg-blue">Completado</span>' . '</div>'
                        : (($reg->estado == 3) ? '<div style="text-align:center;">' . '<span class="label bg-red">Olvidado</span>' . '</div>'
                            : (($reg->estado == 4) ? '<div style="text-align:center;">' . '<span class="label bg-orange">Cancelado</span>' . '</div>'
                                : (($reg->estado == 5) ? '<div style="text-align:center;">' . '<span class="label bg-gray">Anulado</span>' : '')))),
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

    case 'listar_calendario':
        $fecha_inicio = isset($_GET["start"]) ? $_GET["start"] : null;
        $fecha_fin = isset($_GET["end"]) ? $_GET["end"] : null;

        $rspta = $agenda->listarEventosCalendario($id_usuario, $fecha_inicio, $fecha_fin);
        $eventos = array();

        while ($reg = $rspta->fetch_object()) {
            $eventos[] = array(
                'id' => $reg->id,
                'title' => $reg->title,
                'start' => $reg->start,
                'color' => $reg->color,
                'description' => $reg->descripcion,
                'tipo' => $reg->tipo_tarea,
                'extendedProps' => array(
                    'descripcion' => $reg->descripcion,
                    'tipo_tarea' => $reg->tipo_tarea,
                    'hora' => $reg->hora
                )
            );
        }

        echo json_encode($eventos);
        break;

    case 'eventos_dia':
        $fecha = isset($_GET["fecha"]) ? $_GET["fecha"] : date('Y-m-d');
        $rspta = $agenda->eventosDia($id_usuario, $fecha);
        $eventos = array();

        while ($reg = $rspta->fetch_object()) {
            $eventos[] = $reg;
        }

        echo json_encode($eventos);
        break;

    case 'eventos_semana':
        $fecha_inicio = isset($_GET["fecha_inicio"]) ? $_GET["fecha_inicio"] : date('Y-m-d', strtotime('monday this week'));
        $fecha_fin = isset($_GET["fecha_fin"]) ? $_GET["fecha_fin"] : date('Y-m-d', strtotime('sunday this week'));

        $rspta = $agenda->eventosSemana($id_usuario, $fecha_inicio, $fecha_fin);
        $eventos = array();

        while ($reg = $rspta->fetch_object()) {
            $eventos[] = $reg;
        }

        echo json_encode($eventos);
        break;

    case 'eventos_mes':
        $mes = isset($_GET["mes"]) ? $_GET["mes"] : date('m');
        $anio = isset($_GET["anio"]) ? $_GET["anio"] : date('Y');

        $rspta = $agenda->eventosMes($id_usuario, $mes, $anio);
        $eventos = array();

        while ($reg = $rspta->fetch_object()) {
            $eventos[] = $reg;
        }

        echo json_encode($eventos);
        break;

    case 'estadisticas':
        $rspta = $agenda->obtenerEstadisticas($id_usuario);
        echo json_encode($rspta);
        break;

    case 'buscar':
        $busqueda = isset($_GET["busqueda"]) ? limpiarCadena($_GET["busqueda"]) : "";
        $rspta = $agenda->buscar($id_usuario, $busqueda);
        $data = array();

        while ($reg = $rspta->fetch_object()) {
            $data[] = array(
                "0" => '<button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id . ')"><i class="fa fa-pencil"></i></button>' .
                    ' <button class="btn btn-info btn-xs" onclick="verDetalle(' . $reg->id . ')"><i class="fa fa-eye"></i></button>' .
                    ' <button class="btn btn-danger btn-xs" onclick="eliminar(' . $reg->id . ')"><i class="fa fa-trash"></i></button>',
                "1" => $reg->titulo,
                "2" => $reg->fecha_formato,
                "3" => $reg->hora_formato,
                "4" => '<span class="label" style="background-color: ' . $reg->color . '">' . $reg->tipo_tarea . '</span>',
                "5" => substr($reg->descripcion, 0, 50) . (strlen($reg->descripcion) > 50 ? '...' : ''),
                "6" => '<span class="label label-success">Activo</span>'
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
}

// Función para limpiar cadenas (si no está definida)
if (!function_exists('limpiarCadena')) {
    function limpiarCadena($str)
    {
        global $conexion;
        $str = mysqli_real_escape_string($conexion, $str);
        return htmlspecialchars($str);
    }
}
