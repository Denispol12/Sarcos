<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class Cliente {

    // Implementamos nuestro constructor
    public function __construct() {

    }

	//metodo insertar regiustro
	public function insertar($nombre, $id_documento, $numero_documento, $direccion, $referencia, $direccion_dni, $telefono)
	{
		$sql = "INSERT INTO cliente (nombre,id_documento,numero_documento,direccion,referencia,direccion_dni,telefono,id_estado_cliente) VALUES ('$nombre','$id_documento','$numero_documento','$direccion','$referencia','$direccion_dni','$telefono','1')";
		return ejecutarConsulta($sql);
	}


	public function editar($id_cliente, $nombre, $id_documento, $numero_documento, $direccion, $referencia, $direccion_dni,$telefono)
	{
		$sql = "UPDATE cliente SET  nombre='$nombre',id_documento='$id_documento',numero_documento='$numero_documento',direccion='$direccion',referencia='$referencia',direccion_dni='$direccion_dni',telefono='$telefono' 
	WHERE id_cliente='$id_cliente'";
		return ejecutarConsulta($sql);
	}
	//funcion para eliminar datos
	public function eliminar($id_cliente)
	{
		$sql = "UPDATE cliente 
                SET id_estado_cliente = '4'
                WHERE id_cliente='$id_cliente'";
		return ejecutarConsulta($sql);
	}

    public function activar($id_cliente)
	{
		$sql = "UPDATE cliente 
                SET id_estado_cliente = '1'
                WHERE id_cliente='$id_cliente'";
		return ejecutarConsulta($sql);
	}

    // Método para mostrar registros
    public function mostrar($id_cliente) {
        $sql = "SELECT * FROM cliente WHERE id_cliente='$id_cliente'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para listar registros
    public function listar() {
        $sql = "SELECT
                    cliente.id_cliente,
                    cliente.id_estado_cliente as id_estado_cliente,
                    cliente.nombre,
                    documento.nombre as documento,
                    cliente.numero_documento,
                    cliente.telefono,
                    estado_cliente.nombre as estado
                FROM
                    cliente
                INNER JOIN documento ON cliente.id_documento = documento.id_documento
                INNER JOIN estado_cliente ON cliente.id_estado_cliente = estado_cliente.id_estado";
        return ejecutarConsulta($sql);
    }

    public function listarMorosos() {
        $sql = "SELECT
                    cliente.id_cliente,
                    cliente.id_estado_cliente as id_estado_cliente,
                    cliente.nombre,
                    documento.nombre as documento,
                    cliente.numero_documento,
                    cliente.telefono,
                    estado_cliente.nombre as estado
                FROM
                    cliente
                INNER JOIN documento ON cliente.id_documento = documento.id_documento
                INNER JOIN estado_cliente ON cliente.id_estado_cliente = estado_cliente.id_estado
                WHERE cliente.id_estado_cliente='3'";
        return ejecutarConsulta($sql);
    }

    public function listarAtrasos() {
        $sql = "SELECT 
                    cr.id_credito,
                    c.nombre,
                    c.direccion,
                    c.referencia,
                    c.telefono,
                    cr.monto_deuda_restante,
                    e.nombre AS estado_credito,
                    pp.fecha_programada,
                    pp.monto_cuota,
                    cr.id_estado_credito,
                    COALESCE(NULLIF(cr.justificacion, ''), '-') AS justificacion,
                    GROUP_CONCAT(DISTINCT a.nombre SEPARATOR ', ') AS productos
                FROM credito cr
                INNER JOIN cliente c ON cr.id_cliente = c.id_cliente
                INNER JOIN estado_credito e ON cr.id_estado_credito = e.id_estado_credito
                INNER JOIN detalle_credito dt ON cr.id_credito = dt.id_credito
                INNER JOIN articulo a ON dt.id_articulo = a.id_articulo
                INNER JOIN (
                    SELECT 
                        id_credito,
                        fecha_programada,
                        monto_cuota,
                        estado
                    FROM plan_pago pp1
                    WHERE pp1.estado IN ('pendiente', 'parcial')
                    AND pp1.fecha_programada = (
                        SELECT MIN(pp2.fecha_programada)
                        FROM plan_pago pp2
                        WHERE pp2.id_credito = pp1.id_credito
                            AND pp2.estado IN ('pendiente', 'parcial')
                    )
                ) AS pp ON pp.id_credito = cr.id_credito
                WHERE 
                    c.id_estado_cliente = 3 
                    AND cr.id_estado_credito IN (3, 5, 7)
                GROUP BY 
                    cr.id_credito,
                    c.nombre,
                    c.direccion,
                    c.referencia,
                    c.telefono,
                    cr.monto_deuda_restante,
                    e.nombre,
                    pp.fecha_programada,
                    pp.monto_cuota,
                    cr.justificacion,
                    cr.id_estado_credito
                ORDER BY pp.fecha_programada DESC;";
        return ejecutarConsulta($sql);
    }

    // Método para seleccionar todos los clientes
    public function select() {
        $sql = "SELECT * FROM cliente";
        return ejecutarConsulta($sql);
    }


    // Actualiza el estado a Deudor cuando se registra un crédito (si estaba Regular)
    public function actualizarEstadoPorCredito($id_cliente) {
        $sql = "UPDATE cliente 
                SET id_estado_cliente = 2 
                WHERE id_cliente = '$id_cliente' 
                  AND id_estado_cliente = 1";
        return ejecutarConsulta($sql);
    }

    // Actualiza el estado a Moroso cuando se detecta un pago atrasado (si era Deudor)
    public function actualizarEstadoPorPagoAtrasado($id_cliente) {
        $sql = "UPDATE cliente 
                SET id_estado_cliente = 3 
                WHERE id_cliente = '$id_cliente' 
                  AND id_estado_cliente = 2";
        return ejecutarConsulta($sql);
    }

    // Actualiza el estado a Deudor cuando se registra el pago de una cuota atrasada (si era Moroso)
    public function actualizarEstadoPorPagoRecibido($id_cliente) {
        $sql = "UPDATE cliente 
                SET id_estado_cliente = 2 
                WHERE id_cliente = '$id_cliente' 
                  AND id_estado_cliente = 3";
        return ejecutarConsulta($sql);
    }
    public function actualizarEstadoACreditoTerminado($id_cliente) {
        $sql = "UPDATE cliente 
                SET id_estado_cliente = 1 
                WHERE id_cliente = '$id_cliente'";
        return ejecutarConsulta($sql);
    }

    // Método para actualizar de forma masiva el estado de los clientes, basado en las cuotas vencidas
    public function actualizarEstadosClientes() {
        // Buscar clientes que tengan al menos una cuota pendiente o parcial vencida.
        // Suponemos que 'pendiente' o 'parcial' y que la fecha_programada sea menor a la fecha actual.
        $sql = "SELECT DISTINCT c.id_cliente
                FROM cliente c
                INNER JOIN credito cr ON c.id_cliente = cr.id_cliente
                INNER JOIN plan_pago pp ON cr.id_credito = pp.id_credito
                WHERE pp.estado IN ('pendiente','parcial')
                  AND pp.fecha_programada < CURDATE()";
        $rspta = ejecutarConsulta($sql);
        if ($rspta) {
            while ($row = $rspta->fetch_assoc()) {
                $id_cliente = $row['id_cliente'];
                // Si el cliente está en estado Deudor (2), lo actualizamos a Moroso (3)
                $sqlUpdate = "UPDATE cliente 
                              SET id_estado_cliente = 3
                              WHERE id_cliente = '$id_cliente'";
                ejecutarConsulta($sqlUpdate);
            }
        }
    }
}
?>