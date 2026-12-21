<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class EstadoCredito {

    // Implementamos nuestro constructor
    public function __construct() {

    }

    // Método para seleccionar todos los estados de crédito
    public function select() {
        $sql = "SELECT * FROM estado_credito";
        return ejecutarConsulta($sql);
    }
}
?>
