<?php
require "../config/Conexion.php";

class Servicio
{
    // Implementamos nuestro constructor
    public function __construct() {}

    // Método insertar registro
    public function insertar($id_usuario, $id_cliente, $nombre, $descripcion, $fecha, $id_comprobante, $id_metodo_pago, $precio, $numero_comprobante)
    {
        // Si $id_cliente llega vacío, se puede asignar NULL (si la columna lo permite)
        $sql = "INSERT INTO servicio (id_usuario, id_cliente, nombre, descripcion, fecha, id_comprobante, id_metodo_pago, precio, estado, numero_comprobante) VALUES ('$id_usuario', '$id_cliente', '$nombre', '$descripcion', '$fecha', '$id_comprobante', '$id_metodo_pago', '$precio', '1', '$numero_comprobante')";
        $id_servicio_new = ejecutarConsulta_retornarID($sql);

        // Insertar en la tabla ingreso
        $sql_ingreso = "INSERT INTO ingreso (id_usuario, tipo_ingreso, monto_ingreso, id_metodo_pago, fecha_hora, numero_comprobante, estado, id_tienda) VALUES ('$id_usuario', 'Servicio', '$precio', '$id_metodo_pago', '$fecha', '$numero_comprobante', 'Activado', '1')";
        ejecutarConsulta($sql_ingreso);

        return $id_servicio_new;
    }

    // Función para eliminar datos
    public function eliminar($id_servicio)
    {
        $sql = "DELETE FROM servicio WHERE id_servicio='$id_servicio'";
        return ejecutarConsulta($sql);
    }

    // Función para anular un servicio
    public function anular($id_servicio, $numero_comprobante)
    {
        $sql = "UPDATE servicio SET estado='0' WHERE id_servicio='$id_servicio'";
        $result1 = ejecutarConsulta($sql);

        $sql_anular_ingreso = "UPDATE ingreso SET estado='Anulado' WHERE numero_comprobante='$numero_comprobante' AND tipo_ingreso='Servicio'";
        $result2 = ejecutarConsulta($sql_anular_ingreso);

        return $result1 && $result2;
    }
    public function mostrarPorNumeroComprobante($numero_comprobante)
    {
        $sql = "SELECT 
                s.nombre,
                s.id_servicio,
                s.estado,
                s.fecha,
                s.id_metodo_pago,
                s.id_comprobante,
                s.precio,
                s.numero_comprobante,
                c.nombre AS cliente,
                s.descripcion
                FROM servicio s
                INNER JOIN cliente c ON s.id_cliente=c.id_cliente
                WHERE numero_comprobante='$numero_comprobante'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Método para mostrar registros
    public function mostrar($id_servicio)
    {
        $sql = "SELECT 
                s.nombre,
                s.id_servicio,
                s.estado,
                s.fecha,
                s.id_metodo_pago,
                s.id_comprobante,
                s.precio,
                s.numero_comprobante,
                c.nombre AS cliente,
                s.descripcion
                FROM servicio s
                INNER JOIN cliente c ON s.id_cliente=c.id_cliente
                WHERE id_servicio='$id_servicio'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Listar registros
    public function listar($id_usuario, $id_cargo)
    {
        if ($id_cargo == 1 or $id_cargo == 2) {
            $sql = "SELECT
            s.id_servicio,
            u.nombre as usuario,
            c.nombre as cliente,
            s.nombre,
            comp.nombre as comprobante,
            s.numero_comprobante,
            s.fecha,
            mp.nombre as metodo_pago,
            s.precio,
            s.estado
            FROM servicio s
            INNER JOIN usuario u ON s.id_usuario = u.id_usuario
            INNER JOIN cliente c ON s.id_cliente = c.id_cliente
            INNER JOIN comprobante comp ON s.id_comprobante = comp.id_comprobante
            INNER JOIN metodo_pago mp ON s.id_metodo_pago = mp.id_metodo_pago";
            return ejecutarConsulta($sql);
        }else {
            $sql = "SELECT
            s.id_servicio,
            u.nombre as usuario,
            c.nombre as cliente,
            s.nombre,
            comp.nombre as comprobante,
            s.numero_comprobante,
            s.fecha,
            mp.nombre as metodo_pago,
            s.precio,
            s.estado
            FROM servicio s
            INNER JOIN usuario u ON s.id_usuario = u.id_usuario
            INNER JOIN cliente c ON s.id_cliente = c.id_cliente
            INNER JOIN comprobante comp ON s.id_comprobante = comp.id_comprobante
            INNER JOIN metodo_pago mp ON s.id_metodo_pago = mp.id_metodo_pago
            WHERE s.id_usuario = '$id_usuario'";
            
            return ejecutarConsulta($sql);
        }
    }

    public function generarNumeroComprobante()
    {
        // Fecha en formato ddmmyy
        $fecha = date('dmy');

        // Consulta para contar ventas del día actual
        $sql = "SELECT COUNT(*) as cantidad FROM servicio WHERE DATE(fecha) = CURDATE()";
        $result = ejecutarConsultaSimpleFila($sql); // Asume que esta función devuelve un array asociativo
        $cantidad = isset($result["cantidad"]) ? $result["cantidad"] : 0;

        // Número secuencial: suma 1 y rellena a 4 dígitos
        $nuevoNumero = $cantidad + 1;
        $numeroVenta = str_pad($nuevoNumero, 4, "0", STR_PAD_LEFT);

        // Retorna la concatenación: fecha + número secuencial
        return $fecha . $numeroVenta;
    }
}
