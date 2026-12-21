<?php
require "../config/Conexion.php";

class Personalizacion {

    public function __construct() {}

    public function mostrar() {
        $sql = "SELECT nombre_atributo, valor FROM personalizacion";
        $result = ejecutarConsulta($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[$row["nombre_atributo"]] = $row["valor"];
        }
        return $data;
    }

    public function guardar($atributo, $valor) {
        $atributo = limpiarCadena($atributo);
        $valor = limpiarCadena($valor);
        $sql = "UPDATE personalizacion SET valor='$valor' WHERE nombre_atributo='$atributo'";
        return ejecutarConsulta($sql);
    }
}
?>
