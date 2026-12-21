<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class PagoPenalidades
{

    // Constructor: se puede inicializar variables o configuraciones si es necesario
    public function __construct() {}

    public function insertar($id_credito, $fecha, $penalidad, $descuento, $id_usuario, $monto_total, $id_metodo_pago)
    {
        $sql = "INSERT INTO penalidades(id_credito, fecha, monto, descuento)
        VALUES ('$id_credito', '$fecha', '$penalidad', '$descuento')";
        $id_penalidad_new = ejecutarConsulta_retornarID($sql);

        $sql_ingreso = "INSERT INTO ingreso (id_usuario,tipo_ingreso,monto_ingreso,id_metodo_pago,fecha_hora,numero_comprobante,estado) VALUES ('$id_usuario','Penalidad','$monto_total','$id_metodo_pago','$fecha','$id_penalidad_new','Activado')";
        ejecutarConsulta($sql_ingreso);

        $sqlUpdate = "UPDATE credito SET id_estado_credito = 3 WHERE id_credito = '$id_credito'";
        ejecutarConsulta($sqlUpdate);


        return $id_penalidad_new;
    }

    public function listarPlanPago($id_credito)
    {
        // $sql = "SELECT 
        //         num_cuota,
        //         fecha_programada, 
        //         monto_cuota, 
        //         estado
        //         FROM plan_pago
        //         WHERE id_credito = '$id_credito'";
        // return ejecutarConsulta($sql);

        $sql = "SELECT
                pp.num_cuota,
                pp.fecha_programada,
                pp.monto_cuota,
                pp.estado,                                          -- aquí termina el campo pp.estado
                COALESCE(
                    (
                    SELECT SUM(pc.monto_pago)
                    FROM pago_credito AS pc
                    WHERE pc.id_plan_pago = pp.id_plan_pago
                    ),
                    0
                ) AS monto_pago                                      -- ¡alias correcto!
                FROM plan_pago AS pp
                WHERE pp.id_credito = '$id_credito'
                ORDER BY pp.num_cuota";
        return ejecutarConsulta($sql);

    }

    public function atrasados($id_credito)
    {
        $sql = "SELECT COUNT(*) AS total_pagos_atrasados
                FROM plan_pago
                WHERE (estado = 'pendiente' OR estado = 'parcial') AND id_credito='$id_credito'
                AND fecha_programada < CURDATE();";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function deudaAtrasada($id_credito)
    {
        $sql = "SELECT SUM(monto_cuota) AS deuda_atrasada
                FROM plan_pago
                WHERE (estado = 'pendiente' OR estado = 'parcial')
                AND id_credito = '$id_credito'
                AND fecha_programada < CURDATE();";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function calcularPenalidad($id_credito)
    {
        // Consulta para obtener los meses transcurridos y el monto de la cuota de cada pago vencido
        $sql = "SELECT TIMESTAMPDIFF(MONTH, fecha_programada, CURDATE()) AS meses_transcurridos, monto_cuota
                FROM plan_pago
                WHERE (estado = 'pendiente' OR estado = 'parcial')
                  AND id_credito = '$id_credito'
                  AND fecha_programada < CURDATE()";

        $result = ejecutarConsulta($sql); // Ejecuta la consulta y retorna el resultado
        $total_penalidad = 0;

        // Recorre cada registro y acumula la penalidad
        while ($row = $result->fetch_assoc()) {
            // Para cada registro: penalidad = meses_transcurridos * monto_cuota * 0.05
            $total_penalidad += $row["meses_transcurridos"] * $row["monto_cuota"] * 0.05;
        }

        // Retorna el total de la penalidad calculada
        return $total_penalidad;
    }

    // public function mesesTranscurridos($id_credito)
    // {
    //     $sql = "SELECT TIMESTAMPDIFF(MONTH, fecha_programada, CURDATE()) AS meses_transcurridos
    //             FROM plan_pago
    //             WHERE (estado = 'pendiente' OR estado = 'parcial')
    //             AND id_credito = '$id_credito'
    //             AND fecha_programada < CURDATE()
    //             ORDER BY fecha_programada DESC 
    //             LIMIT 1";
    //     return ejecutarConsultaSimpleFila($sql);
    // }

    public function mesesTranscurridos($id_credito)
    {
        $sql = "SELECT IF(TIMESTAMPDIFF(MONTH, fecha_programada, CURDATE()) = 0, 
                      1, 
                      TIMESTAMPDIFF(MONTH, fecha_programada, CURDATE())) AS meses_transcurridos
            FROM plan_pago
            WHERE (estado = 'pendiente' OR estado = 'parcial')
              AND id_credito = '$id_credito'
              AND fecha_programada < CURDATE()
            ORDER BY fecha_programada DESC 
            LIMIT 1";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function listar()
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
                    tienda.nombre AS nombre_tienda
                FROM credito
                INNER JOIN cliente ON credito.id_cliente = cliente.id_cliente
                INNER JOIN usuario ON credito.id_usuario = usuario.id_usuario
                INNER JOIN tienda ON credito.id_tienda = tienda.id_tienda
                INNER JOIN estado_credito ON credito.id_estado_credito = estado_credito.id_estado_credito
                WHERE credito.id_estado_credito = '3' OR credito.id_estado_credito = '5'
                ORDER BY credito.id_credito DESC";
        return ejecutarConsulta($sql);
    }
}
