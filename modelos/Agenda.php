<?php
// Incluir la conexión a la base de datos
require_once "../config/Conexion.php";

class Agenda
{

    // Constructor
    public function __construct() {}

    // Método para insertar un registro en la agenda
    public function insertar($titulo, $descripcion, $fecha, $hora, $tipo_tarea, $color, $id_usuario)
    {
        $sql = "INSERT INTO agenda (titulo, descripcion, fecha, hora, tipo_tarea, color, id_usuario, estado) 
                VALUES ('$titulo', '$descripcion', '$fecha', '$hora', '$tipo_tarea', '$color', '$id_usuario', '1')";
        return ejecutarConsulta($sql);
    }

    // Método para editar un registro
    public function editar($id, $titulo, $descripcion, $fecha, $hora, $tipo_tarea, $color)
    {
        $sql = "UPDATE agenda 
                SET titulo='$titulo', descripcion='$descripcion', fecha='$fecha', 
                    hora='$hora', tipo_tarea='$tipo_tarea', color='$color' 
                WHERE id='$id'";
        return ejecutarConsulta($sql);
    }

    // Método para cancelar un registro
    public function cancelar($id)
    {
        $sql = "UPDATE agenda SET estado='4' WHERE id='$id'";
        return ejecutarConsulta($sql);
    }

    // Método para activar un registro
    public function terminar($id)
    {
        $sql = "UPDATE agenda SET estado='2' WHERE id='$id'";
        return ejecutarConsulta($sql);
    }

    // Método para eliminar un registro
    public function anular($id)
    {
        $sql = "UPDATE agenda SET estado='5' WHERE id='$id'";
        return ejecutarConsulta($sql);
    }

    // Método para mostrar un registro
    public function mostrar($id)
    {
        $sql = "SELECT * FROM agenda WHERE id='$id'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para listar todos los registros
    public function listar($id_usuario)
    {
        $sql = "SELECT id, titulo, descripcion, fecha, hora, tipo_tarea, color, estado, usuario.nombre as usuario,
                DATE_FORMAT(fecha, '%d/%m/%Y') as fecha_formato,
                DATE_FORMAT(hora, '%h:%i %p') as hora_formato
                FROM agenda 
                INNER JOIN usuario ON agenda.id_usuario = usuario.id_usuario
                -- WHERE usuario.id_usuario='$id_usuario'
                ORDER BY fecha DESC, hora DESC";
        return ejecutarConsulta($sql);
    }

    // Método para obtener eventos por rango de fechas (para el calendario)
    public function listarEventosCalendario($id_usuario, $fecha_inicio = null, $fecha_fin = null)
    {
        $condicion_fecha = "";
        if ($fecha_inicio && $fecha_fin) {
            $condicion_fecha = " AND fecha BETWEEN '$fecha_inicio' AND '$fecha_fin'";
        }

        $sql = "SELECT id, titulo as title, descripcion, 
                CONCAT(fecha, 'T', hora) as start,
                fecha, hora, tipo_tarea, color, estado
                FROM agenda 
                -- WHERE id_usuario='$id_usuario' AND estado='1' 
                WHERE  estado !='5' 
                $condicion_fecha
                ORDER BY fecha ASC, hora ASC";
        return ejecutarConsulta($sql);
    }

    // Método para obtener eventos del día
    public function eventosDia($id_usuario, $fecha)
    {
        $sql = "SELECT id, titulo, descripcion, fecha, hora, tipo_tarea, color,
                DATE_FORMAT(hora, '%h:%i %p') as hora_formato
                FROM agenda 
                -- WHERE id_usuario='$id_usuario' AND fecha='$fecha' AND estado='1'
                WHERE fecha='$fecha' AND estado='1'
                ORDER BY hora ASC";
        return ejecutarConsulta($sql);
    }

    // Método para obtener eventos de la semana
    public function eventosSemana($id_usuario, $fecha_inicio, $fecha_fin)
    {
        $sql = "SELECT id, titulo, descripcion, fecha, hora, tipo_tarea, color,
                DATE_FORMAT(fecha, '%d/%m') as fecha_corta,
                DATE_FORMAT(hora, '%h:%i %p') as hora_formato,
                DAYNAME(fecha) as dia_semana
                FROM agenda 
                -- WHERE id_usuario='$id_usuario' 
                WHERE fecha BETWEEN '$fecha_inicio' AND '$fecha_fin' 
                AND estado='1'
                ORDER BY fecha ASC, hora ASC";
        return ejecutarConsulta($sql);
    }

    // Método para obtener eventos del mes
    public function eventosMes($id_usuario, $mes, $anio)
    {
        $sql = "SELECT id, titulo, descripcion, fecha, hora, tipo_tarea, color,
                DAY(fecha) as dia,
                DATE_FORMAT(hora, '%h:%i %p') as hora_formato
                FROM agenda 
                -- WHERE id_usuario='$id_usuario' 
                WHERE MONTH(fecha)='$mes' 
                AND YEAR(fecha)='$anio' 
                AND estado='1'
                ORDER BY fecha ASC, hora ASC";
        return ejecutarConsulta($sql);
    }

    // Método para obtener estadísticas
    public function obtenerEstadisticas($id_usuario)
    {
        $sql = "SELECT 
                COUNT(*) as total_eventos,
                COUNT(CASE WHEN fecha = CURDATE() THEN 1 END) as eventos_hoy,
                COUNT(CASE WHEN fecha BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY) THEN 1 END) as eventos_semana,
                COUNT(CASE WHEN MONTH(fecha) = MONTH(CURDATE()) AND YEAR(fecha) = YEAR(CURDATE()) THEN 1 END) as eventos_mes
                FROM agenda 
                -- WHERE id_usuario='$id_usuario' AND estado='1'
                WHERE estado='1'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para buscar eventos
    public function buscar($id_usuario, $busqueda)
    {
        $sql = "SELECT id, titulo, descripcion, fecha, hora, tipo_tarea, color,
                DATE_FORMAT(fecha, '%d/%m/%Y') as fecha_formato,
                DATE_FORMAT(hora, '%h:%i %p') as hora_formato
                FROM agenda 
                -- WHERE id_usuario='$id_usuario' 
                WHERE (titulo LIKE '%$busqueda%' OR descripcion LIKE '%$busqueda%' OR tipo_tarea LIKE '%$busqueda%')
                AND estado='1'
                ORDER BY fecha DESC, hora DESC";
        return ejecutarConsulta($sql);
    }

    public function actualizarEstado(){
        $sql = "UPDATE agenda SET estado='3' WHERE fecha < CURDATE() AND estado='1'";
        return ejecutarConsulta($sql);
    }
}