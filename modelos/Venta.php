<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Venta
{


    //implementamos nuestro constructor
    public function __construct() {}

    //metodo insertar registro
    public function insertar($id_cliente, $id_usuario, $id_comprobante, $id_metodo_pago, $numero_comprobante, $fecha_hora, $impuesto, $total_venta, $descripcion, $registrar, $id_articulo, $cantidad, $serie, $precio_venta, $descuento, $id_tienda, $id_tienda1)
    {
        $sql = "INSERT INTO venta (id_cliente,id_usuario,id_comprobante,id_metodo_pago,numero_comprobante,fecha_hora,impuesto,total_venta,descripcion,id_estado_venta,registrar, id_tienda) VALUES ('$id_cliente','$id_usuario','$id_comprobante','$id_metodo_pago','$numero_comprobante','$fecha_hora','$impuesto','$total_venta','$descripcion','1','$registrar', '$id_tienda1')";
        //return ejecutarConsulta($sql);
        $id_ventanew = ejecutarConsulta_retornarID($sql);

        $sql_ingreso = "INSERT INTO ingreso (id_usuario,id_tienda,tipo_ingreso,monto_ingreso,id_metodo_pago,fecha_hora,numero_comprobante,estado) VALUES ('$id_usuario','$id_tienda1','Venta','$total_venta','$id_metodo_pago','$fecha_hora','$id_ventanew','Activado')";
        ejecutarConsulta($sql_ingreso) or $sw = false;

        $num_elementos = 0;
        $sw = true;
        while ($num_elementos < count($id_articulo)) {

            $sql_detalle = "INSERT INTO detalle_venta (id_venta,id_articulo,cantidad,serie,precio_venta,descuento) VALUES('$id_ventanew','$id_articulo[$num_elementos]','$cantidad[$num_elementos]','$serie[$num_elementos]','$precio_venta[$num_elementos]','$descuento[$num_elementos]')";

            ejecutarConsulta($sql_detalle) or $sw = false;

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
        return $sw;
    }


    public function editar($id_venta, $id_cliente, $id_usuario, $id_comprobante, $id_metodo_pago, $numero_comprobante, $fecha_hora, $impuesto, $total_venta, $descripcion, $registrar, $id_tienda1, $id_detalle_venta, $cantidad, $serie, $precio_venta, $descuento)
    {
        $sql_comprobante = "SELECT numero_comprobante FROM venta WHERE id_venta='$id_venta'";
        $comprobante_row = ejecutarConsultaSimpleFila($sql_comprobante); // Usa un método que devuelva una sola fila asociativa
        $numero_comprobante_anterior = $comprobante_row['numero_comprobante'];

        // 1. Actualizar tabla venta
        $sql_venta = "UPDATE venta SET 
                        id_cliente='$id_cliente', 
                        id_usuario='$id_usuario', 
                        id_comprobante='$id_comprobante', 
                        id_metodo_pago='$id_metodo_pago', 
                        numero_comprobante='$numero_comprobante', 
                        fecha_hora='$fecha_hora', 
                        impuesto='$impuesto', 
                        descripcion='$descripcion', 
                        total_venta='$total_venta', 
                        registrar='$registrar', 
                        id_tienda='$id_tienda1' 
                    WHERE id_venta='$id_venta'";
        ejecutarConsulta($sql_venta);



        // 2. Actualizar tabla detalle_venta
        // Aquí iteramos en base al índice para mantener cada campo en su posición correcta
        for ($i = 0; $i < count($id_detalle_venta); $i++) {
            // Guardar debug temporal (opcional)
            //file_put_contents(__DIR__ . '/debug_venta_post_aniadir.txt', print_r($_POST, true));

            $id_det = $id_detalle_venta[$i];
            $cant = $cantidad[$i];
            $ser = $serie[$i];
            $precio = $precio_venta[$i];
            $desc = $descuento[$i];

            // Calcular subtotal
            //$subtotal = ($cant * $precio) - $desc;

            $sql_detalle = "UPDATE detalle_venta SET 
            cantidad='$cant',
            serie='$ser',
            precio_venta='$precio',
            descuento='$desc'
        WHERE id_detalle_venta='$id_det' AND id_venta='$id_venta'";

            ejecutarConsulta($sql_detalle);
        }

        $sql_ingreso = "UPDATE ingreso SET  
                        monto_ingreso='$total_venta', 
                        id_metodo_pago='$id_metodo_pago', 
                        fecha_hora='$fecha_hora',
                        id_tienda='$id_tienda1'
                    WHERE numero_comprobante='$id_venta' AND tipo_ingreso = 'Venta'";
        ejecutarConsulta($sql_ingreso);

        return true;
    }

    public function mostrarPorNumeroComprobante($numero_comprobante)
    {
        $sql = "SELECT 
                v.id_venta,fecha_hora as fecha,
                v.id_cliente,p.nombre as cliente,
                u.id_usuario,u.nombre as usuario, 
                v.id_comprobante,
                v.numero_comprobante,
                v.total_venta,
                v.impuesto,
                v.id_estado_venta,
                v.descripcion,
                v.id_metodo_pago,
                v.registrar,
                t.id_tienda as id_tienda1,
                t.direccion as nombre_tienda
                FROM venta v INNER JOIN cliente p ON v.id_cliente=p.id_cliente 
                INNER JOIN usuario u ON v.id_usuario=u.id_usuario
                INNER JOIN tienda t ON v.id_tienda = t.id_tienda
        WHERE v.id_venta='$numero_comprobante'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listarDetallePorNumeroComprobante($numero_comprobante)
    {
        $sql = "SELECT 
                    dv.id_venta,
                    dv.id_articulo,
                    a.nombre,
                    dv.cantidad,
                    dv.serie,
                    dv.precio_venta,
                    dv.descuento,
                    (dv.cantidad * dv.precio_venta - dv.descuento) AS subtotal 
                FROM detalle_venta dv 
                INNER JOIN articulo a ON dv.id_articulo = a.id_articulo 
                WHERE dv.id_venta IN (SELECT id_venta FROM venta WHERE id_venta = '$numero_comprobante')";
        return ejecutarConsulta($sql);
    }

    public function anular($id_venta, $numero_comprobante)
    {
        $sql = "UPDATE venta SET id_estado_venta='2' WHERE id_venta='$id_venta'";
        $result1 = ejecutarConsulta($sql);

        $sql_anular_ingreso = "UPDATE ingreso SET estado='Anulado' WHERE numero_comprobante='$id_venta' AND tipo_ingreso='Venta'";
        $result2 = ejecutarConsulta($sql_anular_ingreso);

        if (!($result1 && $result2)) {
            return false;
        }

        // 2) Obtener la tienda de la venta
        $res = ejecutarConsultaSimpleFila("SELECT id_tienda FROM venta WHERE id_venta = '$id_venta'");
        $id_tienda = $res ? intval($res['id_tienda']) : 0;
        if ($id_tienda <= 0) {
            return true; // nada que devolver
        }

        // 3) Agrupar devoluciones por artículo
        $sql_agg = "SELECT 
        id_articulo, 
        SUM(cantidad) AS total_devolver 
        FROM detalle_venta 
        WHERE id_venta = '$id_venta'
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

    public function registrar($id_venta)
    {
        $sql = "UPDATE venta SET registrar='2' WHERE id_venta='$id_venta'";
        $result1 = ejecutarConsulta($sql);

        return $result1;
    }

    //implementar un metodopara mostrar los datos de unregistro a modificar
    public function mostrar($id_venta)
    {
        //     $sql="SELECT * FROM venta WHERE id_venta='$id_venta'";
        // return ejecutarConsultaSimpleFila($sql);
        $sql = "SELECT 
        v.id_venta,fecha_hora as fecha,
        v.id_cliente,p.nombre as cliente,
        u.id_usuario,u.nombre as usuario, 
        v.id_comprobante,
        v.numero_comprobante,
        v.total_venta,
        v.impuesto,
        v.id_estado_venta,
        v.descripcion,
        v.id_metodo_pago,
        v.registrar,
        t.id_tienda as id_tienda1,
        t.direccion as nombre_tienda
		FROM venta v INNER JOIN cliente p ON v.id_cliente=p.id_cliente 
        INNER JOIN usuario u ON v.id_usuario=u.id_usuario
        INNER JOIN tienda t ON v.id_tienda = t.id_tienda
        WHERE id_venta='$id_venta'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function mostrarNumero($numero_comprobante)
    {
        $sql = "SELECT 
        v.id_venta,DATE(v.fecha_hora) as fecha,
        v.id_cliente,p.nombre as cliente,
        u.id_usuario,u.nombre as usuario, 
        v.id_comprobante,
        v.numero_comprobante,
        v.total_venta,
        v.impuesto,
        v.id_estado_venta,
        v.descripcion 
		FROM venta v INNER JOIN cliente p ON v.id_cliente=p.id_cliente 
        INNER JOIN usuario u ON v.id_usuario=u.id_usuario WHERE numero_comprobante='$numero_comprobante'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listarDetalle($id_venta)
    {
        $sql = "SELECT dv.id_venta,dv.id_articulo,
        a.nombre as articulo,
        m.nombre AS marca,
        a.modelo,
        dv.serie,dv.cantidad,
        dv.precio_venta,
        dv.descuento,
        (dv.cantidad*dv.precio_venta-dv.descuento) as subtotal,
        dv.id_detalle_venta 
        FROM detalle_venta dv 
        INNER JOIN articulo a ON dv.id_articulo=a.id_articulo
        INNER JOIN marca m ON a.id_marca=m.id_marca
        WHERE dv.id_venta='$id_venta'";
        return ejecutarConsulta($sql);
    }

    //listar registros
    public function listar($id_usuario, $id_cargo)
    {
        if ($id_cargo == 3) {
            // Si es administrador o gerente, se listan todas las ventas.
            $sql = "SELECT
                    venta.id_venta,
                    venta.fecha_hora,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    comprobante.id_comprobante,
                    comprobante.nombre as comprobante,
                    venta.numero_comprobante,
                    venta.total_venta,
                    estado_venta.nombre as estado_venta,
                    estado_venta.id_estado_venta,
                    metodo_pago.nombre as metodo_pago,
                    tienda.nombre as nombre_tienda
                    FROM
                    venta
                    INNER JOIN cliente ON venta.id_cliente = cliente.id_cliente
                    INNER JOIN usuario ON venta.id_usuario = usuario.id_usuario
                    INNER JOIN estado_venta ON venta.id_estado_venta = estado_venta.id_estado_venta
                    INNER JOIN metodo_pago ON venta.id_metodo_pago = metodo_pago.id_metodo_pago
                    INNER JOIN comprobante ON venta.id_comprobante = comprobante.id_comprobante
                    INNER JOIN tienda ON venta.id_tienda = tienda.id_tienda
                    WHERE venta.id_estado_venta = '1'
                    ORDER BY venta.id_venta DESC";
        } else {
            $sql = "SELECT
                    venta.id_venta,
                    venta.fecha_hora,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    comprobante.id_comprobante,
                    comprobante.nombre as comprobante,
                    venta.numero_comprobante,
                    venta.total_venta,
                    estado_venta.nombre as estado_venta,
                    estado_venta.id_estado_venta,
                    metodo_pago.nombre as metodo_pago,
                    tienda.nombre as nombre_tienda
                    FROM
                    venta
                    INNER JOIN cliente ON venta.id_cliente = cliente.id_cliente
                    INNER JOIN usuario ON venta.id_usuario = usuario.id_usuario
                    INNER JOIN estado_venta ON venta.id_estado_venta = estado_venta.id_estado_venta
                    INNER JOIN metodo_pago ON venta.id_metodo_pago = metodo_pago.id_metodo_pago
                    INNER JOIN comprobante ON venta.id_comprobante = comprobante.id_comprobante
                    INNER JOIN tienda ON venta.id_tienda = tienda.id_tienda
                    ORDER BY venta.id_venta DESC";
        }
        return ejecutarConsulta($sql);
    }

    public function listarregistrar()
    {
        $sql = "SELECT
                    venta.id_venta,
                    venta.fecha_hora,
                    cliente.nombre as cliente,
                    cliente.numero_documento as documento,
                    usuario.nombre as usuario,
                    comprobante.id_comprobante,
                    comprobante.nombre as comprobante,
                    venta.numero_comprobante,
                    venta.total_venta,
                    estado_venta.nombre as estado_venta,
                    estado_venta.id_estado_venta,
                    metodo_pago.nombre as metodo_pago,
                    venta.registrar
                    FROM
                    venta
                    INNER JOIN cliente ON venta.id_cliente = cliente.id_cliente
                    INNER JOIN usuario ON venta.id_usuario = usuario.id_usuario
                    INNER JOIN estado_venta ON venta.id_estado_venta = estado_venta.id_estado_venta
                    INNER JOIN metodo_pago ON venta.id_metodo_pago = metodo_pago.id_metodo_pago
                    INNER JOIN comprobante ON venta.id_comprobante = comprobante.id_comprobante
                    WHERE (venta.registrar = '1' OR venta.registrar = '2') AND venta.id_estado_venta = '1'
                    ORDER BY venta.id_venta DESC";
        return ejecutarConsulta($sql);
    }

    public function ventacabecera($id_venta)
    {
        $sql = "SELECT v.id_venta, v.id_cliente, p.nombre AS cliente, p.direccion, p.id_documento, p.numero_documento, p.email, p.telefono, v.id_usuario, u.nombre AS usuario, v.id_comprobante, v.numero_comprobante, DATE(v.fecha_hora) AS fecha, v.impuesto, v.total_venta FROM venta v INNER JOIN cliente p ON v.id_cliente=p.id_cliente INNER JOIN usuario u ON v.id_usuario=u.id_usuario WHERE v.id_venta='$id_venta'";
        return ejecutarConsulta($sql);
    }

    public function ventadetalles($id_venta)
    {
        $sql = "SELECT a.nombre AS articulo, a.modelo, d.cantidad, d.serie, d.precio_venta, d.descuento, (d.cantidad*d.precio_venta-d.descuento) AS subtotal FROM detalle_venta d INNER JOIN articulo a ON d.id_articulo=a.id_articulo WHERE d.id_venta='$id_venta'";
        return ejecutarConsulta($sql);
    }
    public function generarNumeroComprobante($fecha_pago_fecha)
    {
        // --- Normalizar la fecha recibida a timestamp
        $fecha_formato = ""; // ddmmyy para el resultado
        $ts = false;

        // Si viene en formato ddmmyy, lo manejamos explícitamente (ej: 180825)
        if (preg_match('/^\d{6}$/', $fecha_pago_fecha)) {
            $d = substr($fecha_pago_fecha, 0, 2);
            $m = substr($fecha_pago_fecha, 2, 2);
            $y = '20' . substr($fecha_pago_fecha, 4, 2); // asumimos siglo 2000
            if (checkdate((int)$m, (int)$d, (int)$y)) {
                $ts = strtotime("$y-$m-$d");
            }
        } else {
            // intentar parsear con strtotime (soporta "YYYY-MM-DD", "DD/MM/YYYY", "2025-08-18 10:00", etc.)
            if (!empty($fecha_pago_fecha)) {
                $ts = strtotime($fecha_pago_fecha);
            }
        }

        // si todo falla, usamos hoy
        if ($ts === false || $ts === null) {
            $ts = time();
        }

        // formato para la consulta MySQL y para el comprobante
        $fecha_sql = date('Y-m-d', $ts);   // para WHERE DATE(fecha_hora) = 'YYYY-MM-DD'
        $fecha_formato = date('dmy', $ts); // para prefijo del comprobante ddmmyy

        // --- Contar ventas en esa fecha (por fecha, independientemente de la hora)
        $sql = "SELECT COUNT(*) as cantidad FROM venta WHERE DATE(fecha_hora) = '$fecha_sql'";
        $result = ejecutarConsultaSimpleFila($sql);
        $cantidad = isset($result["cantidad"]) ? (int)$result["cantidad"] : 0;

        // --- Generar secuencial y devolver (ddmmyy + 4 dígitos)
        $nuevoNumero = $cantidad + 1;
        $numeroVenta = str_pad($nuevoNumero, 4, "0", STR_PAD_LEFT);

        return $fecha_formato . $numeroVenta;
    }


    public function buscarCliente($termino)
    {
        // Ajusta a tu tabla real (cliente, usuario, etc.)
        $sql = "SELECT 
                id_cliente, 
                nombre, 
                numero_documento 
                FROM cliente 
                WHERE numero_documento LIKE '%$termino%' OR nombre LIKE '%$termino%' 
                ORDER BY nombre LIMIT 10";
        return ejecutarConsulta($sql);
    }
}
