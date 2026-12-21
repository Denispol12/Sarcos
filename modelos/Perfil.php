<?php
require_once "../config/Conexion.php";

class Perfil
{
    public function __construct() {}

    // public function editarPerfil($id_usuario, $nombre, $direccion, $telefono, $login, $imagen) {
    public function editarPerfil($id_usuario, $nombre, $direccion, $email, $telefono, $login, $imagen, $fondo)
    {
        $sql = "UPDATE usuario SET 
                    nombre='$nombre', 
                    direccion='$direccion', 
                    email='$email', 
                    telefono='$telefono', 
                    login='$login', 
                    imagen='$imagen', 
                    fondo='$fondo' 
                    WHERE id_usuario='$id_usuario'";
        $resultado = ejecutarConsulta($sql);

        if ($resultado) {
            // Actualiza las variables de sesión con los nuevos datos
            $_SESSION['nombre'] = $nombre;
            echo "Datos actualizados correctamente";
        } else {
            echo "No se pudieron actualizar los datos";
        }

    }

    public function editarPerfilContra($id_usuario, $nombre, $direccion, $email, $telefono, $login, $imagen, $fondo, $clavehash)
    {
        $sql = "UPDATE usuario SET 
                    nombre='$nombre', 
                    direccion='$direccion', 
                    email='$email', 
                    telefono='$telefono', 
                    login='$login', 
                    clave='$clavehash',
                    imagen='$imagen',
                    fondo='$fondo'
                    WHERE id_usuario='$id_usuario'";
        $resultado = ejecutarConsulta($sql);

        if ($resultado) {
            // Actualiza las variables de sesión con los nuevos datos
            $_SESSION['nombre'] = $nombre;
            echo "Datos actualizados correctamente";
        } else {
            echo "No se pudieron actualizar los datos";
        }
    }

    public function mostrar($id_usuario)
    {
        $sql = "SELECT * FROM usuario WHERE id_usuario='$id_usuario'";
        return ejecutarConsultaSimpleFila($sql);
    }
}
