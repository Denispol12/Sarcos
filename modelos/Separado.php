<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class Separado
{

    // Constructor: se puede inicializar variables o configuraciones si es necesario
    public function __construct() {}


    public function insertar($id_usuario, $id_cliente, $id_comprobante, $id_metodo_pago, $fecha_inicio, $deuda_total, $deuda_pagada, $deuda_restante, $descripcion, $registrar, $id_articulo, $cantidad, $serie, $monto_total, $descuento, $id_tienda, $id_tienda1)
    {
        // Insertar la cabecera del crédito
        $sql = "INSERT INTO separado (id_usuario, id_cliente, id_metodo_pago, fecha_inicio, deuda_total, deuda_pagada, deuda_restante, estado, descripcion, id_comprobante, registrar, id_tienda) 
        VALUES ('$id_usuario', '$id_cliente','$id_metodo_pago','$fecha_inicio', '$deuda_total', '$deuda_pagada', '$deuda_restante', '1', '$descripcion', '$id_comprobante','$registrar', '$id_tienda1')";
        // Ejecutar la consulta y obtener el ID del nuevo crédito
        $id_separado_new = ejecutarConsulta_retornarID($sql);

        $sql_separado = "INSERT INTO pago_separado (id_separado, fecha, monto_pago, id_usuario, id_metodo_pago, id_tienda)
                VALUES ('$id_separado_new', '$fecha_inicio', '$deuda_pagada', '$id_usuario', '$id_metodo_pago', '$id_tienda1')";
        ejecutarConsulta($sql_separado) or $sw = false;

        $sql_ingreso = "INSERT INTO ingreso (id_usuario,id_tienda,tipo_ingreso,monto_ingreso,id_metodo_pago,fecha_hora,numero_comprobante,estado) VALUES ('$id_usuario','$id_tienda1','Separado','$deuda_pagada','$id_metodo_pago','$fecha_inicio','$id_separado_new','Activado')";
        ejecutarConsulta($sql_ingreso) or $sw = false;




        $num_elementos = 0;
        $sw = true;
        while ($num_elementos < count($id_articulo)) {

            $sql_detalle = "INSERT INTO detalle_separado (id_separado, id_articulo, cantidad, serie, descuento, monto_total,despachado) VALUES('$id_separado_new','$id_articulo[$num_elementos]','$cantidad[$num_elementos]','$serie[$num_elementos]','$descuento[$num_elementos]','$monto_total[$num_elementos]','0')";

            ejecutarConsulta($sql_detalle) or $sw = false;

            // $sql_actualizar_stock = "UPDATE articulo 
            //                      SET stock = stock - {$cantidad[$num_elementos]} 
            //                      WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            // ejecutarConsulta($sql_actualizar_stock) or $sw = false;

            // Verificar el stock actualizado y cambiar el estado si es 0 o menor
            $sql_verificar = "SELECT stock FROM articulo WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            $res_verificar = ejecutarConsultaSimpleFila($sql_verificar);
            if ($res_verificar && $res_verificar['stock'] <= 0) {
                $sql_estado = "UPDATE articulo SET id_condicion_producto='2' WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
                ejecutarConsulta($sql_estado) or $sw = false;
            }


            $num_elementos = $num_elementos + 1;
        }
        return $sw;
    }



    public function anular($id_separado)
    {
        $sql = "UPDATE separado SET estado='4' WHERE id_separado='$id_separado'";
        $result1 = ejecutarConsulta($sql);

        $sql_anular_ingreso = "UPDATE ingreso SET estado='Anulado' WHERE numero_comprobante='$id_separado' AND tipo_ingreso='Separado'";
        $result2 = ejecutarConsulta($sql_anular_ingreso);

        return $result1 && $result2;
        //return $result1;
    }

    public function registrar($id_separado)
    {
        $sql = "UPDATE separado SET registrar='2' WHERE id_separado='$id_separado'";
        $result1 = ejecutarConsulta($sql);

        return $result1;
    }

    public function listarDetalle($id_separado)
    {
        $sql = "SELECT 
        ds.id_detalle_separado,
        ds.id_separado,
        ds.id_articulo,
        a.nombre,
        ds.serie,
        ds.cantidad,
        ds.monto_total,
        ds.descuento,
        a.modelo as modelo,
        m.nombre AS marca,
        (ds.cantidad*ds.monto_total-ds.descuento) as subtotal 
        FROM detalle_separado ds 
        INNER JOIN articulo a ON ds.id_articulo=a.id_articulo
        INNER JOIN marca m ON a.id_marca=m.id_marca
        WHERE ds.id_separado='$id_separado'";
        return ejecutarConsulta($sql);
    }

    public function activar($id_separado)
    {
        $sql = "UPDATE separado SET estado='1' WHERE id_separado='$id_separado'";
        return ejecutarConsulta($sql);
    }


    public function mostrar($id_separado)
    {
        $sql = "SELECT 
                s.id_separado,
                c.nombre AS cliente,
                c.id_cliente,
                s.id_metodo_pago,
                s.deuda_total,
                s.deuda_pagada,
                DATE(s.fecha_inicio) AS fecha_inicio,
                s.deuda_restante,
                s.estado,
                s.descripcion,
                s.registrar,
                s.id_comprobante,
                s.id_tienda as id_tienda1,
                t.direccion as nombre_tienda
                FROM separado s
                INNER JOIN cliente c ON s.id_cliente=c.id_cliente
                INNER JOIN tienda t ON s.id_tienda=t.id_tienda
                WHERE s.id_separado='$id_separado'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listar($id_usuario, $id_cargo)
    {
        if ($id_cargo == 3) {
            $sql = "SELECT
                    separado.id_separado,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    separado.fecha_inicio,
                    separado.deuda_total,
                    separado.deuda_pagada,
                    separado.deuda_restante,
                    separado.estado,
                    tienda.nombre as nombre_tienda
                FROM separado
                INNER JOIN cliente ON separado.id_cliente = cliente.id_cliente
                INNER JOIN usuario ON separado.id_usuario = usuario.id_usuario
                INNER JOIN tienda ON separado.id_tienda = tienda.id_tienda
                WHERE separado.estado != '4'
                ORDER BY separado.id_separado DESC";
            return ejecutarConsulta($sql);
        } else {
            $sql = "SELECT
                    separado.id_separado,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    separado.fecha_inicio,
                    separado.deuda_total,
                    separado.deuda_pagada,
                    separado.deuda_restante,
                    separado.estado,
                    tienda.nombre as nombre_tienda
                FROM separado
                INNER JOIN cliente ON separado.id_cliente = cliente.id_cliente
                INNER JOIN usuario ON separado.id_usuario = usuario.id_usuario
                INNER JOIN tienda ON separado.id_tienda = tienda.id_tienda
                ORDER BY separado.id_separado DESC";
            return ejecutarConsulta($sql);
        }
    }

    public function listarregistrar()
    {

        $sql = "SELECT
                    separado.id_separado,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    separado.fecha_inicio,
                    separado.deuda_total,
                    separado.deuda_pagada,
                    separado.deuda_restante,
                    separado.estado,
                    separado.registrar
                FROM separado
                INNER JOIN cliente ON separado.id_cliente = cliente.id_cliente
                INNER JOIN usuario ON separado.id_usuario = usuario.id_usuario
                WHERE (separado.registrar = '1' OR separado.registrar = '2') AND separado.estado != '4'
                ORDER BY separado.id_separado DESC";
        return ejecutarConsulta($sql);
    }


    public function listarStock()
    {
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
                articulo.monto_total,
                articulo.fecha_ingreso,
                articulo.garantia_fabrica,
                articulo.id_condicion_producto,
                condicion_producto.nombre as condicion
                FROM
                articulo
                INNER JOIN categoria ON articulo.id_categoria = categoria.id_categoria
                INNER JOIN marca ON articulo.id_marca = marca.id_marca
                INNER JOIN condicion_producto ON articulo.id_condicion_producto = condicion_producto.id_condicion_producto
                WHERE articulo.id_condicion_producto='1'";
        return ejecutarConsulta($sql);
    }


    public function listarActivos()
    {
        $sql = "SELECT c.id_separado, 
                       cl.nombre as cliente, 
                       cg.nombre as cliente_garante, 
                       pp.nombre as periodo_pago, 
                       c.num_cuotas, 
                       c.fecha_inicio, 
                       c.fecha_final, 
                       ec.nombre as estado_separado, 
                       c.garantia_extendida_separado, 
                       c.garantia_tienda, 
                       GROUP_CONCAT(a.nombre SEPARATOR ', ') as articulos
                FROM separado c
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                LEFT JOIN cliente cg ON  = cg.id_cliente
                INNER JOIN periodo_pago pp ON  = p
                INNER JOIN estado_separado ec ON c.estado = ec.estado
                LEFT JOIN detalle_separado ds ON c.id_separado = ds.id_separado
                LEFT JOIN articulo a ON ds.id_articulo = a.id_articulo
                WHERE c.estado='1'
                GROUP BY c.id_separado";
        return ejecutarConsulta($sql);
    }

    public function mostrarPorNumeroComprobante($numero_comprobante)
    {
        $sql = "SELECT * FROM separado WHERE id_separado='$numero_comprobante'";
        return ejecutarConsultaSimpleFila($sql);
    }
    public function listarDetallePorNumeroComprobante($numero_comprobante)
    {
        $sql = "SELECT 
                ds.id_separado,
                ds.id_articulo,
                a.nombre,
                ds.serie,
                ds.cantidad,
                ds.monto_total,
                ds.descuento,
                (ds.cantidad*ds.monto_total-ds.descuento) as subtotal FROM detalle_separado ds INNER JOIN articulo a ON ds.id_articulo=a.id_articulo 
                WHERE ds.id_separado IN (SELECT id_separado FROM separado WHERE id_separado = '$numero_comprobante')";
        return ejecutarConsulta($sql);
    }

    public function terminarVenta($id_separado)
    {
        $sql = "UPDATE separado 
            SET estado = 3
            WHERE id_separado = '$id_separado'";
        return ejecutarConsulta($sql);
    }

    public function actualizarSerieDetalle($id_detalle, $serie)
    {
        $sql = "UPDATE detalle_separado SET serie = '$serie' WHERE id_detalle_separado = '$id_detalle'";
        return ejecutarConsulta($sql);
    }

    public function actualizarStock($id_articulo, $cantidad, $id_tienda1)
    {
        $sw = true;

        // 1) Ajustar articulo_tienda
        $sql1 = "UPDATE articulo_tienda
             SET cantidad = cantidad - $cantidad
             WHERE id_articulo = '$id_articulo'
               AND id_tienda   = '$id_tienda1'";
        if (!ejecutarConsulta($sql1)) {
            $sw = false;
        }

        // 2) Recalcular stock total en articulo
        $res = ejecutarConsultaSimpleFila(
            "SELECT COALESCE(SUM(cantidad),0) AS total
         FROM articulo_tienda
         WHERE id_articulo = '$id_articulo'"
        );
        $total = intval($res['total'] ?? 0);

        $sql2 = "UPDATE articulo
             SET stock = $total
             WHERE id_articulo = '$id_articulo'";
        if (!ejecutarConsulta($sql2)) {
            $sw = false;
        }

        // 3) Actualizar condición
        $cond = $total > 0 ? 1 : 2;
        $sql3 = "UPDATE articulo
             SET id_condicion_producto = $cond
             WHERE id_articulo = '$id_articulo'";
        if (!ejecutarConsulta($sql3)) {
            $sw = false;
        }

        return $sw;
    }


    public function actualizarDetalleDespacho($id_separado)
    {
        // Actualiza la columna 'despachado' a 1 para todos los registros de detalle_separado asociados a este id_separado
        $sql = "UPDATE detalle_separado 
            SET despachado = 1
            WHERE id_separado = '$id_separado'";
        return ejecutarConsulta($sql);
    }
}
