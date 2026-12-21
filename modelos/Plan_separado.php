<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class PlanSeparado
{

    // Constructor: se puede inicializar variables o configuraciones si es necesario
    public function __construct() {}

    public function listarPlanPago($id_separado) {
        $sql = "SELECT 
                fecha, 
                monto_pago
                FROM pago_separado
                WHERE id_separado = '$id_separado'
                ORDER BY fecha ASC";
        return ejecutarConsulta($sql);
    }
}

