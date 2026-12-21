<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class PlanPago
{

    // Constructor: se puede inicializar variables o configuraciones si es necesario
    public function __construct() {}

    public function listarPlanPago($id_credito) {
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
                    pp.estado,

                    -- última fecha en que se pagó esa cuota
                    MAX(pc.fecha_pago) AS fecha_pago,

                    -- suma de pagos por cuota
                    COALESCE(SUM(pc.monto_pago), 0) AS monto_pago

                FROM plan_pago AS pp
                LEFT JOIN pago_credito pc 
                    ON pp.id_plan_pago = pc.id_plan_pago

                WHERE pp.id_credito = '$id_credito'
                GROUP BY 
                    pp.id_plan_pago, 
                    pp.num_cuota, 
                    pp.fecha_programada, 
                    pp.monto_cuota, 
                    pp.estado

                ORDER BY pp.num_cuota;";
                
        return ejecutarConsulta($sql);
    }
}
