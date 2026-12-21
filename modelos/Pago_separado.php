<?php
require "../config/Conexion.php";

class PagoSeparado
{

    // Insertar un nuevo pago en la tabla pago_separado
    public function insertar($id_separado, $fecha, $monto_pago, $id_usuario, $id_tienda1,$id_metodo_pago, $num_comprobante)
    {
        $sql = "INSERT INTO pago_separado (id_separado, fecha, monto_pago, id_usuario, id_tienda, id_metodo_pago, num_comprobante)
                VALUES ('$id_separado', '$fecha', '$monto_pago', '$id_usuario', '$id_tienda1', '$id_metodo_pago', '$num_comprobante')";
        $id_pago_new = ejecutarConsulta_retornarID($sql);

        $sql_ingreso = "INSERT INTO ingreso (id_usuario, id_tienda, tipo_ingreso, monto_ingreso, id_metodo_pago, fecha_hora, numero_comprobante, estado) VALUES ('$id_usuario', '$id_tienda1', 'Separado', '$monto_pago', '$id_metodo_pago', '$fecha', '$id_pago_new', 'Activado')";
        ejecutarConsulta($sql_ingreso);

        return $id_pago_new;
    }

    public function actualizarSeparadoPorPago($id_separado, $monto_pago)
    {
        $sql = "UPDATE separado 
            SET deuda_pagada = deuda_pagada + $monto_pago,
                deuda_restante = deuda_restante - $monto_pago
            WHERE id_separado = '$id_separado'";
        return ejecutarConsulta($sql);
    }

    public function actualizarEstadoSeparado($id_separado)
    {
        // Actualiza el estado a 2 (terminado) si el registro está en estado 1 y:
        // la deuda_restante es 0 o la deuda_pagada es mayor o igual al monto_total.
        $sql = "UPDATE separado 
                SET estado = 2
                WHERE id_separado = '$id_separado'
                  AND estado = 1
                  AND (deuda_restante = 0 OR deuda_pagada >= deuda_total)";
        return ejecutarConsulta($sql);
    }
    

    // Listar todos los pagos (DataTable principal)
    public function listar()
    {
        $sql = "SELECT 
                p.id_separado, 
                u.nombre AS personal, 
                cl.nombre AS cliente,
                cl.numero_documento as documento,
                cl.numero_documento,
                p.fecha,
                p.monto_pago, 
                mp.nombre AS metodo_pago,
                t.nombre AS nombre_tienda,
                p.id_pago_separado
                FROM pago_separado p
                INNER JOIN usuario u ON p.id_usuario = u.id_usuario
                INNER JOIN metodo_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                INNER JOIN separado s ON p.id_separado =s.id_separado
                INNER JOIN cliente cl ON s.id_cliente = cl.id_cliente
                INNER JOIN tienda t ON p.id_tienda = t.id_tienda
                ORDER BY p.id_pago_separado DESC";
        return ejecutarConsulta($sql);
    }

    public function mostrar($id_pago_separado)
    {
        $sql = "SELECT 
                p.id_separado, 
                u.nombre AS personal, 
                cl.nombre AS cliente,
                cl.numero_documento as documento,
                cl.numero_documento,
                p.fecha,
                p.monto_pago, 
                mp.nombre AS metodo_pago,
                cl.id_cliente,
                p.id_pago_separado,
                p.num_comprobante
                FROM pago_separado p
                INNER JOIN usuario u ON p.id_usuario = u.id_usuario
                INNER JOIN metodo_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                INNER JOIN separado s ON p.id_separado =s.id_separado
                INNER JOIN cliente cl ON s.id_cliente = cl.id_cliente
                WHERE p.id_pago_separado='$id_pago_separado'
                ORDER BY p.id_pago_separado DESC";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Buscar clientes por DNI o nombre (simplificado)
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

    // Listar créditos de un cliente
    public function listarSeparadoCliente($id_cliente)
    {
        // Ajusta a tu tabla 'credito' real
        $sql = "SELECT s.id_separado, CONCAT('Deuda: ', s.deuda_restante) as detalle
                FROM separado s
                WHERE s.id_cliente = '$id_cliente' AND s.estado = '1'
                ORDER BY s.id_separado DESC";
        return ejecutarConsulta($sql);
    }

    // Mostrar la próxima cuota pendiente o parcial de un crédito
    // Aquí asumimos que se recibe el id_separado.

    public function mostrarDeudaRestante($id_separado)
    {
        // Buscamos la cuota con estado 'pendiente' o 'parcial' más antigua
        $sql = "SELECT 
                deuda_restante
                FROM separado 
                WHERE id_separado = '$id_separado'
                LIMIT 1";
        return ejecutarConsultaSimpleFila($sql);
    }
}
