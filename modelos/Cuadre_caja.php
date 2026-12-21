<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class CuadreCaja
{


    //implementamos nuestro constructor
    public function __construct() {}

    //metodo insertar registro
    public function insertar($id_cliente, $id_usuario, $id_comprobante, $id_metodo_pago, $numero_comprobante, $fecha_hora, $impuesto, $total_ingreso, $descripcion, $id_articulo, $cantidad, $precio_ingreso, $descuento)
    {
        $sql = "INSERT INTO ingreso (id_cliente,id_usuario,id_comprobante,id_metodo_pago,numero_comprobante,fecha_hora,impuesto,total_ingreso,descripcion,id_estado_ingreso) VALUES ('$id_cliente','$id_usuario','$id_comprobante','$id_metodo_pago','$numero_comprobante','$fecha_hora','$impuesto','$total_ingreso','$descripcion','1')";
        //return ejecutarConsulta($sql);
        $id_ingresonew = ejecutarConsulta_retornarID($sql);
        $num_elementos = 0;
        $sw = true;
        while ($num_elementos < count($id_articulo)) {

            $sql_detalle = "INSERT INTO detalle_ingreso (id_ingreso,id_articulo,cantidad,precio_ingreso,descuento) VALUES('$id_ingresonew','$id_articulo[$num_elementos]','$cantidad[$num_elementos]','$precio_ingreso[$num_elementos]','$descuento[$num_elementos]')";

            ejecutarConsulta($sql_detalle) or $sw = false;

            $sql_actualizar_stock = "UPDATE articulo 
                                 SET stock = stock - {$cantidad[$num_elementos]} 
                                 WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            ejecutarConsulta($sql_actualizar_stock) or $sw = false;

            $num_elementos = $num_elementos + 1;
        }
        return $sw;
    }

    public function anular($id_ingreso)
    {
        $sql = "UPDATE ingreso SET id_estado_ingreso='2' WHERE id_ingreso='$id_ingreso'";
        return ejecutarConsulta($sql);
    }

    //implementar un metodopara mostrar los datos de unregistro a modificar
    public function mostrar($id_ingreso)
    {
        $sql = "SELECT * FROM ingreso WHERE id_ingreso='$id_ingreso'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function mostrare($id_egreso)
    {
        $sql = "SELECT * FROM egreso WHERE id_egreso='$id_egreso'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listarDetalle($id_ingreso)
    {
        $sql = "SELECT dv.id_ingreso,dv.id_articulo,a.nombre,dv.cantidad,dv.precio_ingreso,dv.descuento,(dv.cantidad*dv.precio_ingreso-dv.descuento) as subtotal FROM detalle_ingreso dv INNER JOIN articulo a ON dv.id_articulo=a.id_articulo WHERE dv.id_ingreso='$id_ingreso'";
        return ejecutarConsulta($sql);
    }

    //listar registros
    // public function listari($id_usuario, $id_cargo)
    // {
    //     if ($id_cargo == 1 or $id_cargo == 2) {
    //         $sql = "SELECT
    //                 ingreso.id_ingreso,
    //                 ingreso.fecha_hora,
    //                 usuario.nombre as usuario,
    //                 ingreso.tipo_ingreso,
    //                 ingreso.numero_comprobante,
    //                 metodo_pago.nombre as metodo_pago,
    //                 ingreso.monto_ingreso,
    //                 ingreso.estado,
    //                 ingreso.numero_comprobante,
    //                 tienda.nombre AS nombre_tienda
    //                 FROM
    //                 ingreso
    //                 INNER JOIN usuario ON ingreso.id_usuario = usuario.id_usuario
    //                 INNER JOIN metodo_pago ON ingreso.id_metodo_pago = metodo_pago.id_metodo_pago
    //                 INNER JOIN tienda ON ingreso.id_tienda = tienda.id_tienda
    //                 WHERE ingreso.estado = 'Activado'
    //                 ORDER BY ingreso.id_ingreso DESC";
    //         return ejecutarConsulta($sql);
    //     }else {
    //         $sql = "SELECT
    //         ingreso.id_ingreso,
    //         ingreso.fecha_hora,
    //         usuario.nombre as usuario,
    //         ingreso.tipo_ingreso,
    //         ingreso.numero_comprobante,
    //         metodo_pago.nombre as metodo_pago,
    //         ingreso.monto_ingreso,
    //         ingreso.estado,
    //         ingreso.numero_comprobante,
    //         tienda.nombre AS nombre_tienda
    //         FROM
    //         ingreso
    //         INNER JOIN usuario ON ingreso.id_usuario = usuario.id_usuario
    //         INNER JOIN metodo_pago ON ingreso.id_metodo_pago = metodo_pago.id_metodo_pago
    //         INNER JOIN tienda ON ingreso.id_tienda = tienda.id_tienda
    //         WHERE ingreso.estado = 'Activado'
    //         AND usuario.id_usuario = '$id_usuario'
    //         ORDER BY ingreso.id_ingreso DESC";
    //     return ejecutarConsulta($sql);
    //     }
    // }

    public function listari($id_usuario, $id_cargo, $dia = "", $mes = "", $anio = "", $desde = "", $hasta = "", $tienda = 0)
    {
        $sql = "SELECT i.*, u.nombre as usuario, mp.nombre as metodo_pago, t.nombre as nombre_tienda
            FROM ingreso i
            INNER JOIN usuario u ON i.id_usuario=u.id_usuario
            INNER JOIN metodo_pago mp ON i.id_metodo_pago=mp.id_metodo_pago
            INNER JOIN tienda t ON i.id_tienda=t.id_tienda
            WHERE i.estado='Activado'";

        if ($id_cargo != 1 && $id_cargo != 2) {
            $sql .= " AND i.id_usuario='$id_usuario'";
        }

        if ($tienda > 0) {
            $sql .= " AND i.id_tienda = $tienda";
        }
        if (!empty($dia)) {
            $sql .= " AND DATE(i.fecha_hora) = '$dia'";
        } elseif (!empty($mes)) {
            $sql .= " AND DATE_FORMAT(i.fecha_hora, '%Y-%m') = '$mes'";
        } elseif (!empty($anio)) {
            $sql .= " AND DATE_FORMAT(i.fecha_hora, '%Y') = '$anio'";
        } elseif (!empty($desde) && !empty($hasta)) {
            $sql .= " AND DATE(i.fecha_hora) BETWEEN '$desde' AND '$hasta'";
        }

        return ejecutarConsulta($sql);
    }

    // public function listare($id_usuario, $id_cargo)
    // {
    //     if ($id_cargo == 1 or $id_cargo == 2) {
    //         $sql = "SELECT
    //         egreso.id_egreso,
    //         usuario.nombre as usuario,
    //         egreso.nombre,
    //         egreso.fecha,
    //         egreso.monto_egreso,
    //         egreso.estado,
    //         tienda.nombre AS nombre_tienda
    //         FROM egreso
    //         INNER JOIN usuario ON egreso.id_usuario = usuario.id_usuario
    //         INNER JOIN tienda ON egreso.id_tienda = tienda.id_tienda
    //         WHERE egreso.estado = 'activo'";
    //         return ejecutarConsulta($sql);
    //     } else {
    //         $sql = "SELECT
    //         egreso.id_egreso,
    //         usuario.nombre as usuario,
    //         egreso.nombre,
    //         egreso.fecha,
    //         egreso.monto_egreso,
    //         egreso.estado,
    //         tienda.nombre AS nombre_tienda
    //         FROM egreso
    //         INNER JOIN usuario ON egreso.id_usuario = usuario.id_usuario
    //         INNER JOIN tienda ON egreso.id_tienda = tienda.id_tienda
    //         WHERE egreso.estado = 'activo' 
    //         AND usuario.id_usuario= '$id_usuario'";
    //         return ejecutarConsulta($sql);
    //     }
    // }

    public function listare($id_usuario, $id_cargo, $dia = "", $mes = "", $anio = "", $desde = "", $hasta = "", $tienda = 0)
    {
        $sql = "SELECT e.*, u.nombre as usuario, t.nombre as nombre_tienda
            FROM egreso e
            INNER JOIN usuario u ON e.id_usuario=u.id_usuario
            INNER JOIN tienda t ON e.id_tienda=t.id_tienda
            WHERE e.estado='activo'";

        if ($id_cargo != 1 && $id_cargo != 2) {
            $sql .= " AND e.id_usuario='$id_usuario'";
        }

        if ($tienda > 0) {
            $sql .= " AND e.id_tienda = $tienda";
        }
        if (!empty($dia)) {
            $sql .= " AND DATE(e.fecha) = '$dia'";
        } elseif (!empty($mes)) {
            $sql .= " AND DATE_FORMAT(e.fecha, '%Y-%m') = '$mes'";
        } elseif (!empty($anio)) {
            $sql .= " AND DATE_FORMAT(e.fecha, '%Y') = '$anio'";
        } elseif (!empty($desde) && !empty($hasta)) {
            $sql .= " AND DATE(e.fecha) BETWEEN '$desde' AND '$hasta'";
        }

        return ejecutarConsulta($sql);
    }


    public function ingresocabecera($id_ingreso)
    {
        $sql = "SELECT v.id_ingreso, v.id_cliente, p.nombre AS cliente, p.direccion, p.id_documento, p.numero_documento, p.email, p.telefono, v.id_usuario, u.nombre AS usuario, v.id_comprobante, v.numero_comprobante, DATE(v.fecha_hora) AS fecha, v.impuesto, v.total_ingreso FROM ingreso v INNER JOIN cliente p ON v.id_cliente=p.id_cliente INNER JOIN usuario u ON v.id_usuario=u.id_usuario WHERE v.id_ingreso='$id_ingreso'";
        return ejecutarConsulta($sql);
    }

    public function ingresodetalles($id_ingreso)
    {
        $sql = "SELECT a.nombre AS articulo, a.modelo, d.cantidad, d.precio_ingreso, d.descuento, (d.cantidad*d.precio_ingreso-d.descuento) AS subtotal FROM detalle_ingreso d INNER JOIN articulo a ON d.id_articulo=a.id_articulo WHERE d.id_ingreso='$id_ingreso'";
        return ejecutarConsulta($sql);
    }
}
