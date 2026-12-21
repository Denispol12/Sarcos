<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class Credito
{

    // Constructor: se puede inicializar variables o configuraciones si es necesario
    public function __construct() {}


    public function insertar($id_usuario, $id_cliente_garante, $id_cliente, $id_metodo_pago, $num_cuotas, $num_cuotas_restante, $fecha_inicio, $fecha_final, $garantia_extendida_credito, $garantia_tienda, $periodo_pago, $interes, $inicial, $monto_cuota, $monto_deuda, $monto_deuda_base, $monto_deuda_restante, $id_articulo, $cantidad, $serie, $monto_total, $descuento, $id_comprobante, $registrar, $id_tienda, $id_tienda1)
    {
        // Insertar la cabecera del crédito
        $sql = "INSERT INTO credito (id_usuario, id_cliente_garante, id_cliente, id_metodo_pago, num_cuotas, num_cuotas_restante, fecha_inicio, fecha_final, id_estado_credito, garantia_extendida_credito, garantia_tienda, periodo_pago, interes, inicial, monto_cuota, monto_deuda, monto_deuda_base, monto_deuda_restante, id_comprobante, registrar, id_tienda) 
        VALUES ('$id_usuario', '$id_cliente_garante', '$id_cliente','$id_metodo_pago', '$num_cuotas', '$num_cuotas_restante','$fecha_inicio', '$fecha_final', '1', '$garantia_extendida_credito','$garantia_tienda', '$periodo_pago', '$interes', '$inicial', '$monto_cuota', '$monto_deuda', '$monto_deuda_base' ,'$monto_deuda_restante', '$id_comprobante', '$registrar', '$id_tienda1')";
        // Ejecutar la consulta y obtener el ID del nuevo crédito
        $id_credito_new = ejecutarConsulta_retornarID($sql);

        $sql_ingreso = "INSERT INTO ingreso (id_usuario, id_tienda, tipo_ingreso, monto_ingreso, id_metodo_pago, fecha_hora, numero_comprobante, estado) VALUES ('$id_usuario','$id_tienda1','Inicial','$inicial','$id_metodo_pago','$fecha_inicio','$id_credito_new','Activado')";
        ejecutarConsulta($sql_ingreso) or $sw = false;

        $sql_cliente = "UPDATE cliente SET id_estado_cliente='2' WHERE id_cliente='$id_cliente'";
        ejecutarConsulta($sql_cliente) or $sw = false;

        $num_elementos = 0;
        $sw = true;
        while ($num_elementos < count($id_articulo)) {

            $sql_detalle = "INSERT INTO detalle_credito (id_credito, id_articulo, cantidad, serie, descuento, monto_total) VALUES('$id_credito_new','$id_articulo[$num_elementos]','$cantidad[$num_elementos]','$serie[$num_elementos]','$descuento[$num_elementos]','$monto_total[$num_elementos]')";

            ejecutarConsulta($sql_detalle) or $sw = false;

            // $sql_actualizar_stock = "UPDATE articulo 
            //                      SET stock = stock - {$cantidad[$num_elementos]} 
            //                      WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            // ejecutarConsulta($sql_actualizar_stock) or $sw = false;

            // Verificar el stock actualizado y cambiar el estado si es 0 o menor
            // $sql_verificar = "SELECT stock FROM articulo WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            // $res_verificar = ejecutarConsultaSimpleFila($sql_verificar);
            // if ($res_verificar && $res_verificar['stock'] <= 0) {
            //     $sql_estado = "UPDATE articulo SET id_condicion_producto='2' WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            //     ejecutarConsulta($sql_estado) or $sw = false;
            // }

            // Actualizar stock en articulo_tienda
            $sql_actualizar_stock = "UPDATE articulo_tienda 
            SET cantidad = cantidad - {$cantidad[$num_elementos]} 
            WHERE id_articulo = '{$id_articulo[$num_elementos]}' 
            AND id_tienda   = '{$id_tienda[$num_elementos]}'";
            ejecutarConsulta($sql_actualizar_stock) or $sw = false;

            // Verificar stock restante en todas las tiendas (suma)
            $sql_verif_total = "SELECT SUM(cantidad) AS total
            FROM articulo_tienda
            WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            $res_total = ejecutarConsultaSimpleFila($sql_verif_total);

            //Actualizar el stock del artículo en la tabla articulo
            // Después de haber descontado en articulo_tienda…

            // 1. Actualizar articulo.stock igual al total de stock en tiendas
            $sql_actualizar_articulo = "UPDATE articulo
                SET stock = (
                    SELECT COALESCE(SUM(at.cantidad),0)
                    FROM articulo_tienda AS at
                    WHERE at.id_articulo = '{$id_articulo[$num_elementos]}'
                )
                WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
            ejecutarConsulta($sql_actualizar_articulo) or $sw = false;


            if ($res_total && intval($res_total['total']) <= 0) {
                // Si en ninguna tienda queda stock, marcamos el artículo como sin stock
                $sql_estado = "UPDATE articulo 
                SET id_condicion_producto = '2'
                WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
                ejecutarConsulta($sql_estado) or $sw = false;
            } else {
                // Si queda stock en alguna tienda, lo marcamos como activo
                $sql_estado = "UPDATE articulo 
                SET id_condicion_producto = '1'
                WHERE id_articulo = '{$id_articulo[$num_elementos]}'";
                ejecutarConsulta($sql_estado) or $sw = false;
            }

            $num_elementos = $num_elementos + 1;
        }

        // Generar el plan de pagos (plan_pago) según el periodo definido
        for ($i = 0; $i < $num_cuotas; $i++) {
            if (strtolower($periodo_pago) == 'diario') {
                // Primera cuota: mañana (i+1 días)
                $fecha_programada = date("Y-m-d", strtotime($fecha_inicio . " + " . ($i + 1) . " day"));
            } elseif (strtolower($periodo_pago) == 'semana') {
                // Primera cuota: dentro de 7 días (i+1 * 7 días)
                $dias = ($i + 1) * 7;
                $fecha_programada = date("Y-m-d", strtotime($fecha_inicio . " + " . $dias . " day"));
            } elseif (strtolower($periodo_pago) == 'quincenal') {
                // Primera cuota: dentro de 15 días (i+1 * 15 días)
                $dias = ($i + 1) * 15;
                $fecha_programada = date("Y-m-d", strtotime($fecha_inicio . " + " . $dias . " day"));
            } elseif (strtolower($periodo_pago) == 'mensual') {
                // Primera cuota: el próximo mes (i+1 meses)
                $fecha_programada = date("Y-m-d", strtotime($fecha_inicio . " + " . ($i + 1) . " month"));
            } else {
                // Por defecto, usar cuotas diarias
                $fecha_programada = date("Y-m-d", strtotime($fecha_inicio . " + " . ($i + 1) . " day"));
            }

            $sql_plan = "INSERT INTO plan_pago (id_credito, fecha_programada, num_cuota, monto_cuota, estado) 
                 VALUES ('$id_credito_new', '$fecha_programada', '" . ($i + 1) . "','$monto_cuota', 'pendiente')";
            ejecutarConsulta($sql_plan) or $sw = false;
        }

        return $sw;
    }


    // public function anular($id_credito)
    // {
    //     $sql = "UPDATE credito SET id_estado_credito='4' WHERE id_credito='$id_credito'";
    //     $result1 = ejecutarConsulta($sql);

    //     $sql_anular_ingreso = "UPDATE ingreso SET estado='Anulado' WHERE numero_comprobante='$id_credito' AND tipo_ingreso='Inicial'";
    //     $result2 = ejecutarConsulta($sql_anular_ingreso);

    //     $sql_anular_plan = "UPDATE plan_pago SET 
    //     monto_cuota = '0',
    //     estado='pagado' 
    //     WHERE id_credito='$id_credito' AND estado = 'pendiente'";
    //     $result3 = ejecutarConsulta($sql_anular_plan);

    //     return $result1 && $result2 && $result3;
    // }

    public function anular($id_credito)
    {
        // 1) Anular crédito, ingreso y plan_pago (igual que antes)…
        $ok1 = ejecutarConsulta("UPDATE credito SET id_estado_credito='4' WHERE id_credito='$id_credito'");
        $ok2 = ejecutarConsulta("UPDATE ingreso SET estado='Anulado' WHERE numero_comprobante='$id_credito' AND tipo_ingreso='Inicial'");
        $ok3 = ejecutarConsulta("UPDATE plan_pago 
                              SET monto_cuota='0', estado='pagado' 
                              WHERE id_credito='$id_credito' AND estado='pendiente'");

        if (!($ok1 && $ok2 && $ok3)) {
            return false;
        }

        // 2) Obtener la tienda del crédito
        $res = ejecutarConsultaSimpleFila("SELECT id_tienda FROM credito WHERE id_credito = '$id_credito'");
        $id_tienda = $res ? intval($res['id_tienda']) : 0;
        if ($id_tienda <= 0) {
            return true; // nada que devolver
        }

        // 3) Agrupar devoluciones por artículo
        $sql_agg = "SELECT 
        id_articulo, 
        SUM(cantidad) AS total_devolver 
        FROM detalle_credito 
        WHERE id_credito = '$id_credito'
        GROUP BY id_articulo";
        $agg = ejecutarConsulta($sql_agg);

        // 4) Para cada artículo, devolver TODO de una vez
        while ($row = $agg->fetch_assoc()) {
            $id_art = intval($row['id_articulo']);
            $devol  = intval($row['total_devolver']);

            // un solo UPDATE por artículo
            ejecutarConsulta("UPDATE articulo_tienda
            SET cantidad = cantidad + $devol
            WHERE id_articulo = $id_art
            AND id_tienda   = $id_tienda
        ");
        }

        // 5) (Opcional) Recalcular stock global
        ejecutarConsulta("UPDATE articulo AS a
                JOIN (
                    SELECT id_articulo, COALESCE(SUM(cantidad),0) AS total
                    FROM articulo_tienda
                    GROUP BY id_articulo
                ) AS s USING(id_articulo)
                SET 
                    a.stock = s.total,
                    a.id_condicion_producto = CASE 
                        WHEN s.total > 0 THEN 1  -- En stock
                        ELSE 2                   -- Sin stock
                    END");

        return true;
    }


    public function listarDetalle($id_credito)
    {
        $sql = "SELECT 
        dc.id_credito,
        dc.id_articulo,
        a.nombre,
        m.nombre AS marca,
        a.modelo,
        dc.serie,
        dc.cantidad,
        dc.monto_total,
        dc.descuento,
        (dc.cantidad*dc.monto_total-dc.descuento) as subtotal 
		FROM detalle_credito dc 
	    INNER JOIN articulo a ON dc.id_articulo=a.id_articulo 
        INNER JOIN marca m ON a.id_marca=m.id_marca
        WHERE dc.id_credito='$id_credito'";
        return ejecutarConsulta($sql);
    }

    public function activar($id_credito)
    {
        $sql = "UPDATE credito SET id_estado_credito='1' WHERE id_credito='$id_credito'";
        return ejecutarConsulta($sql);
    }


    public function mostrar($id_credito)
    {
        $sql = "SELECT 
                c.id_credito,
                cg.nombre AS garante,
                cl.nombre AS cliente,
                c.id_cliente,
                c.id_metodo_pago,
                c.num_cuotas,
                c.num_cuotas_restante,
                c.fecha_inicio,
                c.fecha_final,
                c.garantia_extendida_credito,
                c.garantia_tienda,
                c.periodo_pago,
                c.interes,
                c.inicial,
                c.monto_cuota,
                c.monto_deuda,
                c.monto_deuda_base,
                c.monto_deuda_restante,
                c.id_comprobante,
                c.registrar,
                cl.telefono,
                c.id_tienda as id_tienda1,
                t.direccion AS nombre_tienda,
                c.justificacion,
                c.id_cliente_garante as id_garante
                FROM credito c
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                LEFT JOIN cliente cg ON c.id_cliente_garante = cg.id_cliente
                INNER JOIN tienda t ON c.id_tienda = t.id_tienda
                WHERE id_credito='$id_credito'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listar($id_usuario, $id_cargo)
    {
        if ($id_cargo == 3) {
            $sql = "SELECT
                    credito.id_credito,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    credito.fecha_inicio,
                    credito.periodo_pago,
                    credito.inicial,
                    credito.monto_deuda_restante,
                    estado_credito.id_estado_credito,
                    tienda.nombre AS nombre_tienda
                FROM credito
                INNER JOIN cliente ON credito.id_cliente = cliente.id_cliente
                INNER JOIN usuario ON credito.id_usuario = usuario.id_usuario
                INNER JOIN estado_credito ON credito.id_estado_credito = estado_credito.id_estado_credito
                INNER JOIN tienda ON credito.id_tienda = tienda.id_tienda
                WHERE credito.id_estado_credito != '4'
                ORDER BY credito.id_credito DESC";
            return ejecutarConsulta($sql);
        } else {
            $sql = "SELECT
                    credito.id_credito,
                    cliente.nombre AS cliente,
                    cliente.numero_documento AS documento,
                    usuario.nombre AS usuario,
                    credito.fecha_inicio,
                    credito.periodo_pago,
                    credito.inicial,
                    credito.monto_deuda_restante,
                    estado_credito.id_estado_credito,
                    tienda.nombre AS nombre_tienda,
                    GROUP_CONCAT(DISTINCT a.nombre SEPARATOR ', ') AS productos
                FROM credito
                INNER JOIN cliente ON credito.id_cliente = cliente.id_cliente
                INNER JOIN usuario ON credito.id_usuario = usuario.id_usuario
                INNER JOIN estado_credito ON credito.id_estado_credito = estado_credito.id_estado_credito
                INNER JOIN tienda ON credito.id_tienda = tienda.id_tienda
                INNER JOIN detalle_credito dt ON credito.id_credito = dt.id_credito
                INNER JOIN articulo a ON dt.id_articulo = a.id_articulo
                GROUP BY
                    credito.id_credito,
                    cliente.nombre,
                    cliente.numero_documento,
                    usuario.nombre,
                    credito.fecha_inicio,
                    credito.periodo_pago,
                    credito.inicial,
                    credito.monto_deuda_restante,
                    estado_credito.id_estado_credito,
                    tienda.nombre
                ORDER BY credito.id_credito DESC;";
            return ejecutarConsulta($sql);
        }
    }

    public function registrar($id_credito)
    {
        $sql = "UPDATE credito SET registrar='2' WHERE id_credito='$id_credito'";
        $result1 = ejecutarConsulta($sql);

        return $result1;
    }


    public function listarregistrar()
    {

        $sql = "SELECT
                    credito.id_credito,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    credito.fecha_inicio,
                    credito.periodo_pago,
                    credito.inicial,
                    credito.monto_deuda_restante,
                    estado_credito.id_estado_credito,
                    credito.registrar
                FROM credito
                INNER JOIN cliente ON credito.id_cliente = cliente.id_cliente
                INNER JOIN usuario ON credito.id_usuario = usuario.id_usuario
                INNER JOIN estado_credito ON credito.id_estado_credito = estado_credito.id_estado_credito
                WHERE (credito.registrar = '1' OR credito.registrar = '2') AND credito.id_estado_credito != '4'
                ORDER BY credito.id_credito DESC";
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
        $sql = "SELECT c.id_credito, 
                       cl.nombre as cliente, 
                       cg.nombre as cliente_garante, 
                       pp.nombre as periodo_pago, 
                       c.num_cuotas, 
                       c.fecha_inicio, 
                       c.fecha_final, 
                       ec.nombre as estado_credito, 
                       c.garantia_extendida_credito, 
                       c.garantia_tienda, 
                       GROUP_CONCAT(a.nombre SEPARATOR ', ') as articulos
                FROM credito c
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                LEFT JOIN cliente cg ON c.id_cliente_garante = cg.id_cliente
                INNER JOIN periodo_pago pp ON  = p
                INNER JOIN estado_credito ec ON c.id_estado_credito = ec.id_estado_credito
                LEFT JOIN detalle_credito dc ON c.id_credito = dc.id_credito
                LEFT JOIN articulo a ON dc.id_articulo = a.id_articulo
                WHERE c.id_estado_credito='1'
                GROUP BY c.id_credito";
        return ejecutarConsulta($sql);
    }

    public function mostrarPorNumeroComprobante($numero_comprobante)
    {
        $sql = "SELECT 
                c.id_credito,
                cg.nombre AS garante,
                cl.nombre AS cliente,
                c.id_cliente,
                c.id_metodo_pago,
                c.num_cuotas,
                c.num_cuotas_restante,
                c.fecha_inicio,
                c.fecha_final,
                c.garantia_extendida_credito,
                c.garantia_tienda,
                c.periodo_pago,
                c.interes,
                c.inicial,
                c.monto_cuota,
                c.monto_deuda,
                c.monto_deuda_base,
                c.monto_deuda_restante,
                c.id_comprobante,
                c.registrar,
                cl.telefono,
                c.id_tienda as id_tienda1
                FROM credito c
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                LEFT JOIN cliente cg ON c.id_cliente_garante = cg.id_cliente
        WHERE id_credito='$numero_comprobante'";
        return ejecutarConsultaSimpleFila($sql);
    }
    public function listarDetallePorNumeroComprobante($numero_comprobante)
    {
        $sql = "SELECT 
                dc.id_credito,
                dc.id_articulo,
                a.nombre,
                m.nombre AS marca,
                a.modelo,
                dc.serie,
                dc.cantidad,
                dc.monto_total,
                dc.descuento,
                (dc.cantidad*dc.monto_total-dc.descuento) as subtotal 
                FROM detalle_credito dc 
                INNER JOIN articulo a ON dc.id_articulo=a.id_articulo 
                INNER JOIN marca m ON a.id_marca=m.id_marca
                WHERE dc.id_credito IN (SELECT id_credito FROM credito WHERE id_credito = '$numero_comprobante')";
        return ejecutarConsulta($sql);
    }

    public function mostrarContrato($id_credito)
    {
        $sql = "SELECT id_cliente FROM credito WHERE id_credito='$id_credito'";
        return ejecutarConsultaSimpleFila($sql);
    }
}
