<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Reporte
{
    //implementamos nuestro constructor
    public function __construct() {}

    //listar registros
    public function listarVendidos()
    {
        $sql = "SELECT 
                    a.nombre,
                    v.fecha_hora,
                    v.id_venta,
                    dv.cantidad,
                    dv.precio_venta,
                    dv.descuento,
                    (dv.cantidad * dv.precio_venta - dv.descuento) AS subtotal,
                    m.nombre AS marca,
                    a.modelo,
                    cl.nombre AS cliente
                FROM detalle_venta dv 
                INNER JOIN articulo a ON dv.id_articulo = a.id_articulo
                INNER JOIN marca m ON a.id_marca = m.id_marca
                INNER JOIN categoria ct ON a.id_categoria = ct.id_categoria
				INNER JOIN venta v ON dv.id_venta = v.id_venta 
                INNER JOIN cliente cl ON v.id_cliente = cl.id_cliente";
        return ejecutarConsulta($sql);
    }

    public function listarCreditos()
    {
        $sql = "SELECT 
                    a.nombre,
                    c.fecha_inicio,
                    c.id_credito,
                    dc.cantidad,
                    dc.monto_total,
                    dc.descuento,
                    (dc.cantidad * dc.monto_total - dc.descuento) AS subtotal,
                    m.nombre AS marca,
                    a.modelo,
                    cl.nombre AS cliente
                FROM detalle_credito dc 
                INNER JOIN articulo a ON dc.id_articulo = a.id_articulo
                INNER JOIN marca m ON a.id_marca = m.id_marca
                INNER JOIN categoria ct ON a.id_categoria = ct.id_categoria
				INNER JOIN credito c ON dc.id_credito = c.id_credito 
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente";
        return ejecutarConsulta($sql);
    }

    public function listarSeparados()
    {
        $sql = "SELECT 
                    a.nombre,
                    s.fecha_inicio,
                    s.id_separado,
                    ds.cantidad,
                    ds.monto_total,
                    ds.descuento,
                    (ds.cantidad * ds.monto_total - ds.descuento) AS subtotal,
                    m.nombre AS marca,
                    a.modelo,
                    cl.nombre AS cliente
                FROM detalle_separado ds
                INNER JOIN articulo a ON ds.id_articulo = a.id_articulo
                INNER JOIN marca m ON a.id_marca = m.id_marca
                INNER JOIN categoria ct ON a.id_categoria = ct.id_categoria
				INNER JOIN separado s ON ds.id_separado = s.id_separado
                INNER JOIN cliente cl ON s.id_cliente = cl.id_cliente
				WHERE ds.despachado = '1'";
        return ejecutarConsulta($sql);
    }
}
