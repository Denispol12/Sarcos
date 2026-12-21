<?php
require "../config/Conexion.php";

class Egreso
{
    public function __construct() {}

    /**
     * Insertar un nuevo egreso.
     */
    public function insertar($id_usuario, $id_tienda1, $nombre, $descripcion, $fecha, $monto_egreso)
    {
        $sql = "INSERT INTO egreso (id_usuario, id_tienda, nombre, descripcion, monto_egreso, fecha, estado) 
                VALUES (?, ?, ?, ?, ?, ?, 'activo')";
        
        // Tipos: i = integer, s = string, d = double
        return ejecutarConsultaPreparadaRetornarID($sql, "iissds", [
            $id_usuario,
            $id_tienda1,
            $nombre,
            $descripcion,
            $monto_egreso,
            $fecha
        ]);
    }

    /**
     * Eliminar egreso por ID.
     */
    public function eliminar($id_egreso)
    {
        $sql = "DELETE FROM egreso WHERE id_egreso = ?";
        return ejecutarConsultaPreparada($sql, "i", [$id_egreso]);
    }

    /**
     * Anular egreso (cambiar estado a anulado).
     */
    public function anular($id_egreso)
    {
        $sql = "UPDATE egreso SET estado = 'anulado' WHERE id_egreso = ?";
        return ejecutarConsultaPreparada($sql, "i", [$id_egreso]);
    }

    /**
     * Mostrar un egreso por ID.
     */
    public function mostrar($id_egreso)
    {
        $sql = "SELECT * FROM egreso WHERE id_egreso = ?";
        return ejecutarConsultaSimpleFilaPreparada($sql, "i", [$id_egreso]);
    }

    /**
     * Listar todos los egresos.
     */
    public function listar()
    {
        // Aquí no hay parámetros, por lo que se puede usar la función normal
        $sql = "SELECT
            egreso.id_egreso,
            usuario.nombre as usuario,
            egreso.nombre,
            egreso.fecha,
            egreso.monto_egreso,
            egreso.estado,
            tienda.nombre AS nombre_tienda
            FROM egreso
            INNER JOIN usuario ON egreso.id_usuario = usuario.id_usuario
            INNER JOIN tienda ON egreso.id_tienda = tienda.id_tienda";
        
        return ejecutarConsulta($sql);
    }
}
