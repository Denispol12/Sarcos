<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class Garantia
{

    // Implementamos nuestro constructor
    public function __construct() {}
    //metodo insertar regiustro
    public function insertar($id_cliente, $id_usuario, $id_tienda, $descripcion, $fecha_ingreso, $fecha_devolucion)
    {
        $sql = "INSERT INTO garantia (id_cliente, id_usuario, id_tienda, descripcion, fecha_ingreso, fecha_devolucion, estado) VALUES ('$id_cliente', '$id_usuario', '$id_tienda', '$descripcion', '$fecha_ingreso', '$fecha_devolucion', '1')";
        return ejecutarConsulta($sql);
    }


    public function editar($id_garantia, $id_cliente, $id_usuario, $id_tienda, $descripcion, $fecha_ingreso, $fecha_devolucion)
    {
        $sql = "UPDATE garantia SET id_cliente='$id_cliente', id_usuario='$id_usuario', id_tienda='$id_tienda', descripcion='$descripcion', fecha_ingreso='$fecha_ingreso', fecha_devolucion='$fecha_devolucion' WHERE id_garantia='$id_garantia'";
        return ejecutarConsulta($sql);
    }
    //funcion para eliminar datos
    public function eliminar($id_garantia)
    {
        $sql = "UPDATE garantia 
                SET estado = '4'
                WHERE id_garantia='$id_garantia'";
        return ejecutarConsulta($sql);
    }

    // Método para mostrar registros
    public function mostrar($id_garantia)
    {
        $sql = "SELECT
                g.id_garantia,
                    c.nombre AS cliente,
                    g.descripcion,
                    g.id_tienda,
                    g.fecha_ingreso,
                    g.fecha_devolucion
                FROM garantia g
                INNER JOIN cliente c ON g.id_cliente = c.id_cliente
                INNER JOIN tienda t ON g.id_tienda = t.id_tienda
                WHERE g.id_garantia = '$id_garantia'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para listar registros
    public function listar()
    {
        $sql = "SELECT
                g.id_garantia as id_garantia,
                c.nombre AS cliente,
                u.nombre AS usuario,
                u.numero_documento AS documento,
                t.nombre AS tienda,
                g.fecha_ingreso,
                g.fecha_devolucion,
                g.estado
                FROM garantia g
                INNER JOIN cliente c ON g.id_cliente = c.id_cliente
                INNER JOIN usuario u ON g.id_usuario = u.id_usuario
                INNER JOIN tienda t ON g.id_tienda = t.id_tienda
                ORDER BY g.id_garantia DESC";
        return ejecutarConsulta($sql);
    }

    public function en_proceso($id_garantia){
        $sql = "UPDATE garantia
                SET estado = 'en_proceso'
                WHERE id_garantia = '$id_garantia'";
        return ejecutarConsulta($sql);
    }

    public function resuelto($id_garantia){
        $sql = "UPDATE garantia
                SET estado = 'resuelto'
                WHERE id_garantia = '$id_garantia'";
        return ejecutarConsulta($sql);
    }

    public function no_resuelto($id_garantia){
        $sql = "UPDATE garantia
                SET estado = 'no_resuelto'
                WHERE id_garantia = '$id_garantia'";
        return ejecutarConsulta($sql);
    }

    public function finalizar($id_garantia){
        $sql = "UPDATE garantia
                SET estado = 'finalizado'
                WHERE id_garantia = '$id_garantia'";
        return ejecutarConsulta($sql);
    }
}
