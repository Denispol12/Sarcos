<?php
require "../config/Conexion.php";

class PagoCredito
{

    // Insertar un nuevo pago en la tabla pago_credito
    public function insertar($id_plan_pago, $fecha_pago, $monto_pago, $id_usuario, $id_tienda1, $id_metodo_pago, $num_comprobante, $deuda_restante)
    {
        $sql = "INSERT INTO pago_credito (id_plan_pago, fecha_pago, monto_pago, id_usuario, id_tienda, id_metodo_pago, num_comprobante, deuda_restante)
                VALUES ('$id_plan_pago', '$fecha_pago', '$monto_pago', '$id_usuario', '$id_tienda1', '$id_metodo_pago', '$num_comprobante', '$deuda_restante')";
        $id_pago_new = ejecutarConsulta_retornarID($sql);

        $sql_ingreso = "INSERT INTO ingreso (id_usuario, id_tienda, tipo_ingreso, monto_ingreso, id_metodo_pago, fecha_hora, numero_comprobante, estado) VALUES ('$id_usuario', '$id_tienda1', 'Credito', '$monto_pago', '$id_metodo_pago', '$fecha_pago', '$id_pago_new', 'Activado')";
        ejecutarConsulta($sql_ingreso);
        return $id_pago_new;
    }

    public function insertarTicket($id_usuario, $id_credito, $id_metodo_pago, $fecha_pago, $monto_pago, $num_comprobante, $monto_ticket, $id_tienda1)
    {
        $sql = "INSERT INTO ticket_credito (id_usuario, id_tienda, id_credito, id_metodo_pago, fecha_pago, monto_pago, num_comprobante, deuda_restante)
                VALUES ('$id_usuario', '$id_tienda1', '$id_credito', '$id_metodo_pago', '$fecha_pago', '$monto_pago', '$num_comprobante', '$monto_ticket')";
        $id_ticket_new = ejecutarConsulta_retornarID($sql);

        // $sql_ingreso = "INSERT INTO ingreso (id_usuario, id_tienda, tipo_ingreso, monto_ingreso, id_metodo_pago, fecha_hora, numero_comprobante, estado) VALUES ('$id_usuario', '$id_tienda1', 'Credito', '$monto_pago', '$id_metodo_pago', '$fecha_pago', '$id_ticket_new', 'Activado')";
        // ejecutarConsulta($sql_ingreso);

        return $id_ticket_new;
    }

    // Listar todos los pagos (DataTable principal)
    public function listar()
    {
        $sql = "SELECT 
                p.id_pago_credito, 
                p.id_plan_pago,  
                u.nombre AS personal, 
                cl.nombre AS cliente,
                cl.numero_documento,
                p.fecha_pago,
                p.monto_pago, 
                mp.nombre AS metodo_pago,
                c.id_credito AS id_credito,
                p.num_comprobante,
                t.nombre AS nombre_tienda
                FROM pago_credito p
                INNER JOIN usuario u ON p.id_usuario = u.id_usuario
                INNER JOIN metodo_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                INNER JOIN plan_pago pg ON p.id_plan_pago = pg.id_plan_pago
                INNER JOIN credito c ON pg.id_credito = c.id_credito
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                INNER JOIN tienda t ON p.id_tienda = t.id_tienda
                ORDER BY p.id_pago_credito DESC";
        return ejecutarConsulta($sql);
    }

    public function listart()
    {
        $sql = "SELECT DISTINCT
				tc.id_ticket_credito,
                u.nombre AS personal, 
                cl.nombre AS cliente,
                cl.numero_documento, 
                mp.nombre AS metodo_pago,
                c.id_credito AS id_credito,
                u.nombre AS personal, 
                cl.nombre AS cliente,
                cl.numero_documento,
                tc.monto_pago,
                tc.fecha_pago,
                tc.num_comprobante,
                t.nombre AS nombre_tienda
                FROM pago_credito p
                INNER JOIN plan_pago pg ON p.id_plan_pago = pg.id_plan_pago
                INNER JOIN credito c ON pg.id_credito = c.id_credito
                INNER JOIN ticket_credito tc ON c.id_credito = tc.id_credito
                INNER JOIN usuario u ON tc.id_usuario = u.id_usuario
                INNER JOIN metodo_pago mp ON tc.id_metodo_pago = mp.id_metodo_pago
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                INNER JOIN tienda t ON tc.id_tienda = t.id_tienda
                ORDER BY tc.id_ticket_credito DESC
                ";
        return ejecutarConsulta($sql);
    }

    // public function mostrar($id_pago_credito){
    //     $sql="SELECT * FROM pago_credito WHERE id_pago_credito='$id_pago_credito'";
    //     return ejecutarConsultaSimpleFila($sql);
    // }

    public function mostrar($id_pago_credito)
    {
        $sql = "SELECT 
                p.id_pago_credito,
                p.id_plan_pago,
                u.nombre AS personal,
                cl.nombre AS cliente,
                cl.numero_documento,
                p.fecha_pago,
                p.monto_pago,
                mp.nombre AS metodo_pago,
                c.id_credito AS id_credito,
                p.num_comprobante,
                p.deuda_restante,
                tienda.direccion as nombre_tienda
                FROM pago_credito p
                INNER JOIN usuario u ON p.id_usuario = u.id_usuario
                INNER JOIN metodo_pago mp ON p.id_metodo_pago = mp.id_metodo_pago
                INNER JOIN plan_pago pg ON p.id_plan_pago = pg.id_plan_pago
                INNER JOIN credito c ON pg.id_credito = c.id_credito
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                INNER JOIN tienda ON p.id_tienda = tienda.id_tienda
                WHERE id_pago_credito='$id_pago_credito'
                ORDER BY p.id_pago_credito DESC";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function mostrart($id_ticket_credito)
    {
        $sql = "SELECT 
                tc.id_ticket_credito,
                u.nombre AS personal, 
                cl.nombre AS cliente,
                cl.numero_documento, 
                tc.id_metodo_pago AS metodo_pago,
                c.id_credito AS id_credito,
                u.nombre AS personal, 
                cl.nombre AS cliente,
                cl.numero_documento,
                tc.monto_pago,
                tc.fecha_pago,
                tc.num_comprobante,
                tc.deuda_restante,
                t.direccion AS nombre_tienda

                FROM ticket_credito tc
                INNER JOIN usuario u ON tc.id_usuario = u.id_usuario
                INNER JOIN metodo_pago mp ON tc.id_metodo_pago = mp.id_metodo_pago
                INNER JOIN credito c ON tc.id_credito = c.id_credito
                INNER JOIN cliente cl ON c.id_cliente = cl.id_cliente
                INNER JOIN tienda t ON tc.id_tienda = t.id_tienda
                WHERE tc.id_ticket_credito='$id_ticket_credito'
                ORDER BY tc.id_ticket_credito DESC";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Buscar clientes por DNI o nombre (simplificado)
    public function buscarCliente($termino)
    {
        // Ajusta a tu tabla real (cliente, usuario, etc.)
        $sql = "SELECT 
                id_cliente, 
                nombre, 
                numero_documento,
                id_estado_cliente
                FROM cliente 
                WHERE id_estado_cliente != '4' 
                AND (numero_documento LIKE '%$termino%' OR nombre LIKE '%$termino%') 
                ORDER BY nombre LIMIT 10";
        return ejecutarConsulta($sql);
    }

    // Listar créditos de un cliente
    public function listarCreditosCliente($id_cliente)
    {
        // Ajusta a tu tabla 'credito' real
        $sql = "SELECT c.id_credito, CONCAT('Deuda: ', c.monto_deuda, ' - Cuota: ', c.monto_cuota) AS detalle, monto_deuda_restante, monto_deuda_base, num_cuotas, monto_cuota, id_estado_credito 
                FROM credito c
                WHERE c.id_cliente = '$id_cliente'  AND (c.id_estado_credito != '2' AND c.id_estado_credito != '4')
                ORDER BY c.id_credito DESC";
        return ejecutarConsulta($sql);
    }

    // Mostrar la próxima cuota pendiente o parcial de un crédito
    // Aquí asumimos que se recibe el id_credito.

    public function mostrarProximoPago($id_credito)
    {
        // Buscamos la cuota con estado 'pendiente' o 'parcial' más antigua
        $sql = "SELECT 
            pp.id_plan_pago, 
            pp.num_cuota,
            pp.fecha_programada, 
            pp.monto_cuota, 
            pp.estado,
            c.num_cuotas as cuotas
                FROM plan_pago pp
            INNER JOIN credito c ON pp.id_credito = c.id_credito
            WHERE pp.id_credito = '$id_credito'
                  AND pp.estado IN ('pendiente','parcial')
                ORDER BY pp.fecha_programada ASC
                LIMIT 1";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Actualizar estado de la cuota (plan_pago)
    public function actualizarEstadoCuota($id_plan_pago, $nuevoEstado)
    {
        $sql = "UPDATE plan_pago 
                SET estado = '$nuevoEstado'
                WHERE id_plan_pago = '$id_plan_pago'";
        return ejecutarConsulta($sql);
    }

    // Obtener total pagado para una cuota
    public function obtenerTotalPagado($id_plan_pago)
    {
        $sql = "SELECT IFNULL(SUM(monto_pago),0) as total_pagado
                FROM pago_credito
                WHERE id_plan_pago = '$id_plan_pago'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Obtener el monto_cuota de plan_pago
    public function obtenerMontoCuota($id_plan_pago)
    {
        $sql = "SELECT monto_cuota
                FROM plan_pago
                WHERE id_plan_pago = '$id_plan_pago'";
        return ejecutarConsultaSimpleFila($sql);
    }
    // Actualiza los campos num_cuotas_restante y monto_deuda_restante en la tabla credito
    public function actualizarCredito($id_credito, $num_cuotas_restante, $monto_deuda_restante, $nuevo_estado_credito)
    {

        $sql = "UPDATE credito 
                SET num_cuotas_restante = '$num_cuotas_restante', 
                monto_deuda_restante = '$monto_deuda_restante',
                id_estado_credito = '$nuevo_estado_credito'
                WHERE id_credito = '$id_credito'";
        return ejecutarConsulta($sql);
    }

    // Función que, dado un id_plan_pago, obtiene el id_credito y actualiza sus campos de cuotas y deuda restante
    public function actualizarCreditoPorPago($id_plan_pago)
    {
        // 1. Obtener id_credito a partir del plan_pago
        $sqlIdCredito = "SELECT id_credito FROM plan_pago WHERE id_plan_pago = '$id_plan_pago'";
        $fila = ejecutarConsultaSimpleFila($sqlIdCredito);
        if (!$fila) {
            return false;
        }
        $id_credito = $fila['id_credito'];

        // 2. Calcular número de cuotas restantes (pendiente o parcial)
        $sqlCuotas = "SELECT COUNT(*) AS num 
                      FROM plan_pago 
                      WHERE id_credito = '$id_credito' 
                        AND estado IN ('pendiente','parcial')";
        $filaCuotas = ejecutarConsultaSimpleFila($sqlCuotas);
        $num_cuotas_restante = $filaCuotas['num'];


        // 3. Calcular monto de deuda restante
        $sqlMonto = "SELECT IFNULL(
            SUM(
                pp.monto_cuota - IFNULL(
                    (SELECT SUM(monto_pago) FROM pago_credito 
                     WHERE id_plan_pago = pp.id_plan_pago), 0
                )
            ),0
            ) AS monto_restante 
            FROM plan_pago pp 
            WHERE pp.id_credito = '$id_credito' 
            AND pp.estado IN ('pendiente','parcial')";
        $filaMonto = ejecutarConsultaSimpleFila($sqlMonto);
        $monto_deuda_restante = $filaMonto['monto_restante'];

        // 4. Determinar el nuevo estado del crédito:
        //    Si no quedan cuotas pendientes o parciales, se asume que se terminó de pagar.
        $nuevo_estado_credito = ($num_cuotas_restante == 0) ? 2 : 1;  // 2 = Terminado, 1 = Activo

        // 5. Actualizar la tabla credito
        return $this->actualizarCredito($id_credito, $num_cuotas_restante, $monto_deuda_restante, $nuevo_estado_credito);
    }
    // Método para obtener id_credito a partir de id_plan_pago
    public function obtenerIdCreditoPorPlan($id_plan_pago)
    {
        $sql = "SELECT id_credito FROM plan_pago WHERE id_plan_pago = '$id_plan_pago'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para obtener el id_cliente a partir del id_plan_pago (a través del crédito)
    public function obtenerIdClientePorPlan($id_plan_pago)
    {
        $sql = "SELECT c.id_cliente 
                FROM credito c
                INNER JOIN plan_pago pp ON c.id_credito = pp.id_credito
                WHERE pp.id_plan_pago = '$id_plan_pago'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function isCreditoTerminado($id_credito)
    {
        $sql = "SELECT COUNT(*) as num 
                FROM plan_pago 
                WHERE id_credito = '$id_credito' 
                  AND estado IN ('pendiente','parcial')";
        $fila = ejecutarConsultaSimpleFila($sql);
        // Si no quedan cuotas pendientes o parciales, retorna true.
        return ($fila['num'] == 0);
    }

    public function actualizarEstadoCreditoAtrasado()
    {
        // Actualiza los créditos que están activos (1) a "atrasado" (3)
        // si tienen al menos una cuota pendiente o parcial cuya fecha_programada sea anterior a (CURDATE() - 1 día).
        // $sql = "UPDATE credito c 
        //         SET c.id_estado_credito = 3
        //         WHERE c.id_estado_credito = 1
        //           AND EXISTS (
        //               SELECT 1 
        //               FROM plan_pago pp 
        //               WHERE pp.id_credito = c.id_credito 
        //                 AND pp.estado IN ('pendiente','parcial')
        //                 AND pp.fecha_programada < CURDATE()
        //           )";
        //return ejecutarConsulta($sql);

        $sql = "UPDATE credito c
                JOIN (
                    SELECT 
                        pp.id_credito, 
                        MIN(pp.fecha_programada) AS ultima_fecha
                    FROM plan_pago pp
                    WHERE pp.estado IN ('pendiente','parcial')
                    GROUP BY pp.id_credito
                ) ult ON ult.id_credito = c.id_credito
                SET c.id_estado_credito = CASE
                    -- Si ya pasó 2 meses calendario o más, inactivo (5)
                    WHEN TIMESTAMPDIFF(MONTH, ult.ultima_fecha, CURDATE()) >= 1
                    THEN 5
                    -- Si sólo está vencido (fecha anterior a hoy), atrasado (3)
                    WHEN ult.ultima_fecha < CURDATE()
                    THEN 3
                    ELSE c.id_estado_credito
                END
                WHERE c.id_estado_credito IN (1,3)
                -- sólo nos importa procesar los que tengan alguna cuota ya vencida
                AND ult.ultima_fecha < CURDATE();";
        return ejecutarConsulta($sql);
    }

    public function aplicarCancelacionAnticipada($id_credito, $cuota_pagada)
    {
        // 1) Obtener crédito
        $sqlCredito = "SELECT * FROM credito WHERE id_credito = '$id_credito'";
        $credito = ejecutarConsultaSimpleFila($sqlCredito);
        if (!$credito) {
            return false;
        }

        $monto_deuda_base = (float)$credito['monto_deuda_base'];
        $num_cuotas       = (int)$credito['num_cuotas'];
        $interes          = (float)$credito['interes'];
        $periodo_pago     = trim(strtolower($credito['periodo_pago']));
        $monto_cuota      = (float)$credito['monto_cuota'];
        $monto_entero     = (float)$monto_cuota;

        // 2) Obtener la primera fecha_programada pendiente
        $sqlPlanPendiente = "SELECT id_plan_pago, fecha_programada
        FROM plan_pago
        WHERE id_credito = '$id_credito'
          AND estado = 'pendiente'
        ORDER BY num_cuota ASC
        LIMIT 1";

        $filaPendiente = ejecutarConsultaSimpleFila($sqlPlanPendiente);
        if (!$filaPendiente || empty($filaPendiente['fecha_programada'])) {
            return false;
        }
        $fecha_primera = $filaPendiente['fecha_programada'];

        // 3) Determinar dias por cuota según periodo (incluye diario)
        if ($periodo_pago === 'semana' || $periodo_pago === 'semanal') {
            $dias_por_cuota = 7;
        } elseif ($periodo_pago === 'quincena' || $periodo_pago === 'quincenal') {
            $dias_por_cuota = 15;
        } elseif ($periodo_pago === 'dia' || $periodo_pago === 'diario' || $periodo_pago === 'd') {
            $dias_por_cuota = 1;
        } else {
            // mensual y por defecto
            $dias_por_cuota = 31;
        }

        // 4) Cálculos base (float)
        $principal = $num_cuotas > 0 ? ($monto_deuda_base / $num_cuotas) : 0.0; // capital por cuota (float)
        $interes_por_cuota = $monto_cuota - $principal; // interés total aplicado por cuota (float)
        $interes_por_dia = $dias_por_cuota > 0 ? ($interes_por_cuota / $dias_por_cuota) : 0.0;

        // 5) Fecha desde la cual se prorratea el interés: fecha_primera - dias_por_cuota
        $fecha_inicio_periodo = date('Y-m-d', strtotime($fecha_primera . " -{$dias_por_cuota} days"));

        // 6) Días transcurridos desde fecha_inicio_periodo hasta hoy (no negativos)
        $hoy_ts = strtotime(date('Y-m-d'));
        $inicio_ts = strtotime($fecha_inicio_periodo);
        $dias_transcurridos = 0;
        if ($hoy_ts > $inicio_ts) {
            $dias_transcurridos = (int) floor(($hoy_ts - $inicio_ts) / 86400);
        }
        if ($dias_transcurridos < 0) $dias_transcurridos = 0;

        // 7) Interés acumulado (float) y entero redondeado
        $interes_acumulado = $dias_transcurridos * $interes_por_dia;
        $interes_acumulado_int = (int) round($interes_acumulado);

        // 8) Obtener todas las cuotas pendientes y actualizar (guardando enteros)
        $sqlPlan = "SELECT id_plan_pago, num_cuota FROM plan_pago
                WHERE id_credito = '$id_credito' AND estado = 'pendiente'
                ORDER BY num_cuota ASC";
        $rsptaPlan = ejecutarConsulta($sqlPlan);
        if (!$rsptaPlan) {
            return false;
        }

        $total_nuevo = 0; // suma entera de cuotas ajustadas
        $primeraProcesada = false;
        while ($row = $rsptaPlan->fetch_assoc()) {
            $id_plan_pago = $row['id_plan_pago'];

            if (!$primeraProcesada) {
                // Primera cuota pendiente -> principal + interes acumulado (luego redondeado a entero)
                $nuevo_monto = (int) round($principal + $interes_acumulado);
                $primeraProcesada = true;
            } else {
                // Siguientes cuotas -> solo principal redondeado a entero
                $nuevo_monto = (int) round($principal);
            }

            // Actualizar la cuota en plan_pago (guardamos entero)
            $sqlUpdate = "UPDATE plan_pago SET monto_cuota = '$nuevo_monto' WHERE id_plan_pago = '$id_plan_pago'";
            ejecutarConsulta($sqlUpdate);

            $total_nuevo += $nuevo_monto;
        }

        $sqlUpdatePar = "UPDATE plan_pago
                    SET monto_cuota = '$monto_entero'
                    WHERE id_credito = '$id_credito' AND  estado = 'parcial'";
        ejecutarConsulta($sqlUpdatePar);

        // 3) Obtener el total de las cuotas parciales (para sumarlas después)
        $sqlParciales = "SELECT SUM(monto_cuota) as suma_parciales
                    FROM plan_pago
                    WHERE id_credito = '$id_credito'
                        AND estado = 'parcial'";
        $rowParciales = ejecutarConsultaSimpleFila($sqlParciales);
        $total_parciales = $rowParciales && $rowParciales['suma_parciales'] ? (float)$rowParciales['suma_parciales'] : 0;

        $sqlCountPar = "SELECT id_plan_pago
                        FROM plan_pago
                        WHERE id_credito = '$id_credito'
                        AND estado = 'parcial'";
        $rowParciales = ejecutarConsulta($sqlCountPar); // devuelve un array de filas

        // Extraer los IDs en un array
        $ids_parciales = [];
        if ($rowParciales) {
            foreach ($rowParciales as $fila) {
                $ids_parciales[] = $fila['id_plan_pago'];
            }
        }

        // Convertir a cadena separada por comas para usar en SQL
        $ids_parciales_str = count($ids_parciales) > 0 ? implode(',', $ids_parciales) : '0';

        // 2) Sumar los pagos hechos sobre esas cuotas parciales
        $sqlPagado = "SELECT SUM(monto_pago) AS pagado
                    FROM pago_credito 
                    WHERE id_plan_pago IN ($ids_parciales_str)";
        $rowPagado = ejecutarConsultaSimpleFila($sqlPagado);
        $pagado = $rowPagado ? (float)$rowPagado['pagado'] : 0;


        // 4) Calcular total de parciales (sin restar pagos aún)
        $total_parciales = 0;
        foreach ($rowParciales as $fila) {
            $sqlMonto = "SELECT monto_cuota FROM plan_pago WHERE id_plan_pago = '{$fila['id_plan_pago']}'";
            $rowMonto = ejecutarConsultaSimpleFila($sqlMonto);
            $total_parciales += $rowMonto ? (float)$rowMonto['monto_cuota'] : 0;
        }

        // 5) Recalcular total nuevo restando lo que ya se pagó en parciales
        $total_nuevo = $total_nuevo + $total_parciales - $pagado;

        // 9) Calcular cuántas cuotas quedan (estado pendiente)
        $sqlCount = "SELECT COUNT(*) as count
                 FROM plan_pago
                 WHERE id_credito = '$id_credito'
                   AND estado = 'pendiente'";
        $rowCount = ejecutarConsultaSimpleFila($sqlCount);
        $num_cuotas_restante = $rowCount ? (int)$rowCount['count'] : 0;

        // 10) Actualizar credito con totales enteros
        $sqlUpdateCredito = "UPDATE credito
                         SET monto_deuda_restante = '$total_nuevo',
                             num_cuotas_restante  = '$num_cuotas_restante',
                             id_estado_credito    = '6'
                         WHERE id_credito = '$id_credito'";
        ejecutarConsulta($sqlUpdateCredito);

        return true;
    }

    public function cancelarPagoAdelantado($id_credito, $cuota_pagada)
    {
        // 1) Obtener datos del crédito
        $sqlCredito = "SELECT num_cuotas, monto_cuota FROM credito WHERE id_credito = '$id_credito'";
        $credito = ejecutarConsultaSimpleFila($sqlCredito);
        if (!$credito) {
            return false;
        }

        $monto_cuota = (float)$credito['monto_cuota'];

        // 2) Contar cuántas cuotas pendientes hay
        $sqlCountPend = "SELECT COUNT(*) as count
                    FROM plan_pago
                    WHERE id_credito = '$id_credito'
                    AND estado = 'pendiente'";
        $rowCountPend = ejecutarConsultaSimpleFila($sqlCountPend);
        $num_pendientes = $rowCountPend ? (int)$rowCountPend['count'] : 0;

        // 3) Obtener el total de las cuotas parciales (para sumarlas después)
        $sqlParciales = "SELECT SUM(monto_cuota) as suma_parciales
                    FROM plan_pago
                    WHERE id_credito = '$id_credito'
                        AND estado = 'parcial'";
        $rowParciales = ejecutarConsultaSimpleFila($sqlParciales);
        $total_parciales = $rowParciales && $rowParciales['suma_parciales'] ? (float)$rowParciales['suma_parciales'] : 0;

        // 4) Reestablecer todas las cuotas pendientes al monto original (entero si deseas)
        $monto_entero = (float)$monto_cuota;

        $sqlUpdate = "UPDATE plan_pago
                    SET monto_cuota = '$monto_entero'
                    WHERE id_credito = '$id_credito' AND (estado = 'pendiente' OR estado = 'parcial')";
        ejecutarConsulta($sqlUpdate);

        $sqlCountPar = "SELECT id_plan_pago
                        FROM plan_pago
                        WHERE id_credito = '$id_credito'
                        AND estado = 'parcial'";
        $rowParciales = ejecutarConsulta($sqlCountPar); // devuelve un array de filas

        // Extraer los IDs en un array
        $ids_parciales = [];
        if ($rowParciales) {
            while ($fila = $rowParciales->fetch_assoc()) {
                $ids_parciales[] = $fila['id_plan_pago'];
            }
        }

        // Convertir a cadena separada por comas para usar en SQL
        $ids_parciales_str = count($ids_parciales) > 0 ? implode(',', $ids_parciales) : '0';

        // 2) Sumar los pagos hechos sobre esas cuotas parciales
        $sqlPagado = "SELECT SUM(monto_pago) AS pagado
                    FROM pago_credito 
                    WHERE id_plan_pago IN ($ids_parciales_str)";
        $rowPagado = ejecutarConsultaSimpleFila($sqlPagado);
        $pagado = $rowPagado ? (float)$rowPagado['pagado'] : 0;

        // 3) Calcular total de pendientes
        $total_pendientes = $num_pendientes * $monto_entero;

        // 4) Calcular total de parciales (sin restar pagos aún)
        $total_parciales = 0;
        foreach ($rowParciales as $fila) {
            $sqlMonto = "SELECT monto_cuota FROM plan_pago WHERE id_plan_pago = '{$fila['id_plan_pago']}'";
            $rowMonto = ejecutarConsultaSimpleFila($sqlMonto);
            $total_parciales += $rowMonto ? (float)$rowMonto['monto_cuota'] : 0;
        }

        // 5) Recalcular total nuevo restando lo que ya se pagó en parciales
        $total_nuevo = $total_pendientes + $total_parciales - $pagado;

        // 6) Actualizar crédito
        $sqlUpdateCredito = "UPDATE credito
                            SET monto_deuda_restante = '$total_nuevo',
                                num_cuotas_restante  = '$num_pendientes',
                                id_estado_credito    = '1' -- activo
                            WHERE id_credito = '$id_credito'";
        ejecutarConsulta($sqlUpdateCredito);

        return true;
    }


    public function anularInteres($id_credito)
    {
        // 1) Obtener crédito
        $sqlCredito = "SELECT monto_deuda_base, num_cuotas FROM credito WHERE id_credito = '$id_credito'";
        $credito = ejecutarConsultaSimpleFila($sqlCredito);
        if (!$credito) {
            return false;
        }

        $monto_deuda_base = (float)$credito['monto_deuda_base'];
        $num_cuotas       = (int)$credito['num_cuotas'];

        // 2) Calcular principal por cuota (float) y entero según tu convención
        $principal = $num_cuotas > 0 ? ($monto_deuda_base / $num_cuotas) : 0.0;
        $principal_entero = (float) round($principal);

        // 3) Seleccionar cuotas pendientes o parciales
        $sqlPlan = "SELECT id_plan_pago FROM plan_pago
                WHERE id_credito = '$id_credito' AND (estado = 'pendiente' OR estado = 'parcial')
                ORDER BY num_cuota ASC";
        $rsptaPlan = ejecutarConsulta($sqlPlan);
        if (!$rsptaPlan) {
            return false;
        }

        // 4) Actualizar cada cuota: quitar interes y dejar solo principal (entero)
        $total_nuevo = 0;
        $count = 0;
        while ($row = $rsptaPlan->fetch_assoc()) {
            $id_plan_pago = $row['id_plan_pago'];

            $sqlUpdate = "UPDATE plan_pago
                      SET monto_cuota = '$principal_entero'
                      WHERE id_plan_pago = '$id_plan_pago'";
            ejecutarConsulta($sqlUpdate);

            $total_nuevo += $principal_entero;
            $count++;
        }

        // 5) Actualizar crédito con los nuevos totales
        $sqlUpdateCredito = "UPDATE credito
                         SET monto_deuda_restante = '$total_nuevo',
                             num_cuotas_restante  = '$count'
                         WHERE id_credito = '$id_credito'";
        ejecutarConsulta($sqlUpdateCredito);
        return true;
    }


    public function obtenerCuotasPendientes($id_credito)
    {
        // Consulta: obtiene las cuotas que están pendientes o parciales, ordenadas por fecha de vencimiento ascendente.
        $sql = "SELECT id_plan_pago, monto_cuota, estado, fecha_programada
                FROM plan_pago
                WHERE id_credito = '$id_credito'
                AND (estado = 'pendiente' OR estado = 'parcial')
                ORDER BY fecha_programada ASC";
        $rspta = ejecutarConsulta($sql);

        // Convertir el resultado en un arreglo asociativo
        $data = array();
        while ($reg = $rspta->fetch_assoc()) {
            $data[] = $reg;
        }
        return $data;
    }

    public function justificarAtraso($id_credito, $justificacion)
    {
        $sql = "UPDATE credito 
                SET 
                justificacion = '$justificacion',
                id_estado_credito = 7
                WHERE id_credito = '$id_credito'";
        return ejecutarConsulta($sql);
    }

    public function justificarAtrasoAnular($id_credito)
    {
        $sql = "UPDATE credito 
                SET
                justificacion = '', 
                id_estado_credito = 1
                WHERE id_credito = '$id_credito'";
        return ejecutarConsulta($sql);
    }

    // public function anular($id_pago_credito)
    // {
    //     // 1) Obtener id_plan_pago y monto_pago del pago
    //     $resPago = ejecutarConsultaSimpleFila("SELECT id_plan_pago, monto_pago 
    //                                         FROM pago_credito 
    //                                         WHERE id_pago_credito = '$id_pago_credito'");
    //     if (!$resPago) return false;

    //     $id_plan_pago = $resPago['id_plan_pago'];
    //     $monto_pagado = floatval($resPago['monto_pago']);

    //     // 2) Obtener id_credito desde plan_pago
    //     $resPlan = ejecutarConsultaSimpleFila("SELECT id_credito, monto_cuota, estado 
    //                                         FROM plan_pago 
    //                                         WHERE id_plan_pago = '$id_plan_pago'");
    //     if (!$resPlan) return false;

    //     $id_credito = $resPlan['id_credito'];

    //     // 3) Revertir el pago en la cuota específica
    //     //    Aquí asumimos que "monto_cuota" guarda lo que resta por pagar
    //     $nuevoMonto = $resPlan['monto_cuota'] + $monto_pagado;
    //     $nuevoEstado = "pendiente";

    //     if ($nuevoMonto > 0 && $nuevoMonto < $resPlan['monto_cuota']) {
    //         $nuevoEstado = "parcial";
    //     }

    //     ejecutarConsulta("UPDATE plan_pago 
    //                     SET monto_cuota = $nuevoMonto, estado = '$nuevoEstado'
    //                     WHERE id_plan_pago = '$id_plan_pago'");

    //     // 4) Actualizar deuda y cuotas restantes del crédito
    //     ejecutarConsulta("UPDATE credito 
    //                     SET monto_deuda_restante = monto_deuda_restante + $monto_pagado,
    //                         num_cuotas_restantes = (
    //                             SELECT COUNT(*) 
    //                             FROM plan_pago 
    //                             WHERE id_credito = '$id_credito'
    //                                 AND estado IN ('pendiente','parcial')
    //                         )
    //                     WHERE id_credito = '$id_credito'");

    //     // 5) Eliminar o marcar el pago como anulado en pago_credito
    //     ejecutarConsulta("DELETE FROM pago_credito WHERE id_pago_credito = '$id_pago_credito'");

    //     return true;
    // }

    public function anular($id_pago_credito)
    {
        // 1) Obtener el pago a eliminar
        $resPago = ejecutarConsultaSimpleFila("SELECT id_plan_pago, monto_pago, deuda_restante
                                            FROM pago_credito 
                                            WHERE id_pago_credito = '$id_pago_credito'");
        if (!$resPago) return false;

        $id_plan_pago = $resPago['id_plan_pago'];
        $pago = $resPago['monto_pago'];

        // 2) Obtener el crédito al que pertenece
        $resPlan = ejecutarConsultaSimpleFila("SELECT id_credito 
                                            FROM plan_pago 
                                            WHERE id_plan_pago = '$id_plan_pago'");
        if (!$resPlan) return false;

        $id_credito = $resPlan['id_credito'];

        // 3) Borrar el pago
        ejecutarConsulta("DELETE FROM pago_credito WHERE id_pago_credito = '$id_pago_credito'");

        // 4) Resetear cuotas
        ejecutarConsulta("UPDATE plan_pago 
                        SET estado = 'pendiente'
                        WHERE id_credito = '$id_credito'");

        // 5) Volver a aplicar pagos válidos en orden
        $pagos = ejecutarConsulta("SELECT monto_pago 
                                FROM pago_credito 
                                WHERE id_plan_pago IN (SELECT id_plan_pago FROM plan_pago WHERE id_credito='$id_credito')
                                ORDER BY fecha_pago ASC, id_pago_credito ASC");

        // todas las cuotas de este crédito
        $cuotas = ejecutarConsulta("SELECT id_plan_pago, monto_cuota 
                                    FROM plan_pago 
                                    WHERE id_credito='$id_credito' 
                                    ORDER BY num_cuota ASC");

        $pagosList = [];
        while ($row = $pagos->fetch_assoc()) {
            $pagosList[] = floatval($row['monto_pago']);
        }

        $cuotasList = [];
        while ($row = $cuotas->fetch_assoc()) {
            $cuotasList[] = [
                'id_plan_pago' => $row['id_plan_pago'],
                'monto_cuota' => floatval($row['monto_cuota']),
                'restante' => floatval($row['monto_cuota']),
                'estado' => 'pendiente'
            ];
        }

        // distribuir los pagos nuevamente
        foreach ($pagosList as $monto) {
            foreach ($cuotasList as &$cuota) {
                if ($monto <= 0) break;
                if ($cuota['restante'] > 0) {
                    if ($monto >= $cuota['restante']) {
                        // se cubre toda la cuota
                        $monto -= $cuota['restante'];
                        $cuota['restante'] = 0;
                        $cuota['estado'] = 'pagado';
                    } else {
                        // se paga parcialmente
                        $cuota['restante'] -= $monto;
                        $monto = 0;
                        $cuota['estado'] = 'parcial';
                    }
                }
            }
        }

        // actualizar las cuotas en la BD
        foreach ($cuotasList as $c) {
            ejecutarConsulta("UPDATE plan_pago 
                            SET estado = '{$c['estado']}' 
                            WHERE id_plan_pago = '{$c['id_plan_pago']}'");
        }

        // 6) actualizar credito
        $resCredito = ejecutarConsultaSimpleFila("SELECT SUM(restante) as deuda 
                                                FROM (
                                                    SELECT 
                                                    (CASE 
                                                        WHEN estado='pagado' THEN 0
                                                        WHEN estado='pendiente' THEN monto_cuota
                                                        WHEN estado='parcial' THEN monto_cuota
                                                    END) as restante
                                                    FROM plan_pago
                                                    WHERE id_credito = '$id_credito'
                                                ) t");

        $monto_restante = $resCredito ? floatval($resCredito['deuda']) : 0;

        $resCuotas = ejecutarConsultaSimpleFila("SELECT COUNT(*) as restantes 
                                                FROM plan_pago 
                                                WHERE id_credito = '$id_credito' 
                                                AND estado IN ('pendiente','parcial')");

        $num_restantes = $resCuotas ? intval($resCuotas['restantes']) : 0;

        ejecutarConsulta("UPDATE credito 
                        SET monto_deuda_restante = $monto_restante,
                            num_cuotas_restante = $num_restantes
                        WHERE id_credito = '$id_credito'");
        
        // 7) Anular los ingresos
        ejecutarConsulta("UPDATE ingreso 
                            SET estado = 'Anulado'
                            WHERE numero_comprobante = '$id_pago_credito' AND tipo_ingreso = 'Credito'");

        return true;
    }

    public function anulart($id_ticket_credito, $num_comprobante)
    {
        // 1) Obtener todos los pagos a eliminar (pueden ser varias filas)
        $resPagos = ejecutarConsulta("SELECT id_pago_credito, id_plan_pago, monto_pago, deuda_restante
                                    FROM pago_credito 
                                    WHERE num_comprobante = '$num_comprobante'
                                    ORDER BY id_plan_pago DESC");

        if (!$resPagos) return false;

        // recorrer cada fila encontrada
        while ($resPago = $resPagos->fetch_assoc()) {

            $id_pago_credito = $resPago['id_pago_credito'];
            $id_plan_pago = $resPago['id_plan_pago'];
            $pago = $resPago['monto_pago'];

            // 2) Obtener el crédito al que pertenece
            $resPlan = ejecutarConsultaSimpleFila("SELECT id_credito, monto_cuota 
                                                FROM plan_pago 
                                                WHERE id_plan_pago = '$id_plan_pago'");
            if (!$resPlan) continue;

            $id_credito = $resPlan['id_credito'];
            $cuota_pago = $resPlan['monto_cuota'];

            // 3) Borrar el pago
            ejecutarConsulta("DELETE FROM pago_credito WHERE id_pago_credito = '$id_pago_credito'");

            // 4) Resetear cuotas
            ejecutarConsulta("UPDATE plan_pago 
                            SET estado = 'pendiente'
                            WHERE id_credito = '$id_credito'");

            // 5) Volver a aplicar pagos válidos en orden
            $pagos = ejecutarConsulta("SELECT monto_pago 
                                    FROM pago_credito 
                                    WHERE id_plan_pago IN (SELECT id_plan_pago FROM plan_pago WHERE id_credito='$id_credito')
                                    ORDER BY fecha_pago ASC, id_pago_credito ASC");

            $cuotas = ejecutarConsulta("SELECT id_plan_pago, monto_cuota 
                                        FROM plan_pago 
                                        WHERE id_credito='$id_credito' 
                                        ORDER BY num_cuota ASC");

            $pagosList = [];
            while ($row = $pagos->fetch_assoc()) {
                $pagosList[] = floatval($row['monto_pago']);
            }

            $cuotasList = [];
            while ($row = $cuotas->fetch_assoc()) {
                $cuotasList[] = [
                    'id_plan_pago' => $row['id_plan_pago'],
                    'monto_cuota'  => floatval($row['monto_cuota']),
                    'restante'     => floatval($row['monto_cuota']),
                    'estado'       => 'pendiente'
                ];
            }

            // distribuir pagos otra vez
            foreach ($pagosList as $monto) {
                foreach ($cuotasList as &$cuota) {
                    if ($monto <= 0) break;
                    if ($cuota['restante'] > 0) {
                        if ($monto >= $cuota['restante']) {
                            $monto -= $cuota['restante'];
                            $cuota['restante'] = 0;
                            $cuota['estado'] = 'pagado';
                        } else {
                            $cuota['restante'] -= $monto;
                            $monto = 0;
                            $cuota['estado'] = 'parcial';
                        }
                    }
                }
            }

            // actualizar cuotas
            foreach ($cuotasList as $c) {
                ejecutarConsulta("UPDATE plan_pago 
                                SET estado = '{$c['estado']}' 
                                WHERE id_plan_pago = '{$c['id_plan_pago']}'");
            }

            // 6) actualizar crédito
            $resCredito = ejecutarConsultaSimpleFila("SELECT SUM(restante) as deuda 
                                                    FROM (
                                                        SELECT 
                                                        (CASE 
                                                            WHEN estado='pagado' THEN 0
                                                            WHEN estado='pendiente' THEN monto_cuota
                                                            WHEN estado='parcial' THEN monto_cuota
                                                        END) as restante
                                                        FROM plan_pago
                                                        WHERE id_credito = '$id_credito'
                                                    ) t");

            $monto_restante = $resCredito ? floatval($resCredito['deuda']) : 0;

            $resCuotas = ejecutarConsultaSimpleFila("SELECT COUNT(*) as restantes 
                                                    FROM plan_pago 
                                                    WHERE id_credito = '$id_credito' 
                                                    AND estado IN ('pendiente')");

            $num_restantes = $resCuotas ? intval($resCuotas['restantes']) : 0;

            ejecutarConsulta("UPDATE credito 
                            SET monto_deuda_restante = $monto_restante -($cuota_pago - $pago),
                                num_cuotas_restante = $num_restantes,
                                id_estado_credito = 1
                            WHERE id_credito = '$id_credito'");

            // 7) Anular los ingresos relacionados a este pago
            ejecutarConsulta("UPDATE ingreso 
                            SET estado = 'Anulado'
                            WHERE numero_comprobante = '$id_pago_credito' 
                            AND tipo_ingreso = 'Credito'");
        }

        ejecutarConsulta("DELETE FROM ticket_credito WHERE id_ticket_credito = '$id_ticket_credito' AND num_comprobante = '$num_comprobante'");

        return true;
    }

}
