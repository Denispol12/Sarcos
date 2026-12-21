<?php
// Incluir la conexión de base de datos
require "../config/Conexion.php";

class Usuario
{

    // Implementamos nuestro constructor
    public function __construct() {}

    // Método insertar registro
    public function insertar($nombre, $id_documento, $numero_documento, $direccion, $telefono, $email, $id_cargo, $login, $clave, $imagen,$fondo, $permisos, $id_tienda)
    {
        $sql = "INSERT INTO usuario (nombre, id_documento, numero_documento, direccion, telefono, email, id_cargo, login, clave, imagen, fondo, condicion, id_tienda) 
                VALUES ('$nombre', '$id_documento', '$numero_documento', '$direccion', '$telefono', '$email', '$id_cargo', '$login', '$clave', '$imagen', '$fondo', '1', '$id_tienda')";

        $id_usuarionew = ejecutarConsulta_retornarID($sql);
        $sw = true;

        // Verificar si $permisos es un array antes de usarlo
        if (is_array($permisos) && count($permisos) > 0) {
            foreach ($permisos as $permiso) {
                $sql_detalle = "INSERT INTO usuario_permiso (id_usuario, id_permiso) VALUES ('$id_usuarionew', '$permiso')";
                if (!ejecutarConsulta($sql_detalle)) {
                    $sw = false;
                }
            }
        }

        return $sw;
    }

    public function editar($id_usuario, $nombre, $id_documento, $numero_documento, $direccion, $telefono, $email, $id_cargo, $login, $clave, $imagen,$fondo, $permisos, $id_tienda)
    {
        $sql = "UPDATE usuario SET 
                nombre='$nombre', 
                id_documento='$id_documento', 
                numero_documento='$numero_documento', 
                direccion='$direccion', 
                telefono='$telefono', 
                email='$email', 
                id_cargo='$id_cargo',  
                login='$login', 
                clave='$clave', 
                imagen='$imagen',
                fondo='$fondo',
                id_tienda = '$id_tienda' 
                WHERE id_usuario='$id_usuario'";
        ejecutarConsulta($sql);

        // Eliminar permisos asignados
        $sqldel = "DELETE FROM usuario_permiso WHERE id_usuario='$id_usuario'";
        ejecutarConsulta($sqldel);

        $sw = true;

        // Verificar si $permisos es un array antes de usarlo
        if (is_array($permisos) && count($permisos) > 0) {

            foreach ($permisos as $permiso) {
                $sql_detalle = "INSERT INTO usuario_permiso (id_usuario, id_permiso) VALUES ('$id_usuario', '$permiso')";
                if (!ejecutarConsulta($sql_detalle)) {
                    $sw = false;
                }
            }
        }

        return $sw;
    }

    public function editarSinClave($id_usuario, $nombre, $id_documento, $numero_documento, $direccion, $telefono, $email, $id_cargo, $login, $imagen,$fondo, $permisos, $id_tienda)
    {
        // Actualizamos los datos del usuario sin modificar la contraseña
        $sql = "UPDATE usuario SET 
                    nombre='$nombre', 
                    id_documento='$id_documento', 
                    numero_documento='$numero_documento', 
                    direccion='$direccion', 
                    telefono='$telefono', 
                    email='$email', 
                    id_cargo='$id_cargo',
                    login='$login', 
                    imagen='$imagen',
                    fondo='$fondo',
                    id_tienda = '$id_tienda' 
                WHERE id_usuario='$id_usuario'";
        ejecutarConsulta($sql);

        // Eliminar permisos asignados actualmente
        $sqldel = "DELETE FROM usuario_permiso WHERE id_usuario='$id_usuario'";
        ejecutarConsulta($sqldel);

        $sw = true;

        // Verificar si $permisos es un array y contiene elementos antes de insertarlos
        if (is_array($permisos) && count($permisos) > 0) {
            foreach ($permisos as $permiso) {
                $sql_detalle = "INSERT INTO usuario_permiso (id_usuario, id_permiso) VALUES ('$id_usuario', '$permiso')";
                if (!ejecutarConsulta($sql_detalle)) {
                    $sw = false;
                }
            }
        }

        return $sw;
    }



    public function desactivar($id_usuario)
    {
        $sql = "UPDATE usuario SET condicion='0' WHERE id_usuario='$id_usuario'";
        return ejecutarConsulta($sql);
    }

    public function activar($id_usuario)
    {
        $sql = "UPDATE usuario SET condicion='1' WHERE id_usuario='$id_usuario'";
        return ejecutarConsulta($sql);
    }

    // Método para mostrar registros
    public function mostrar($id_usuario)
    {
        $sql = "SELECT * FROM usuario WHERE id_usuario='$id_usuario'";
        return ejecutarConsultaSimpleFila($sql);
    }

    public function mostrartienda($id_usuario)
    {
        $sql = "SELECT
                    tienda.nombre
                FROM
                    usuario
                INNER JOIN tienda ON usuario.id_tienda = tienda.id_tienda
                WHERE usuario.id_usuario = '$id_usuario'";
        return ejecutarConsultaSimpleFila($sql);
    }

    // Listar registros
    public function listar()
    {
        $sql = "SELECT 
            u.id_usuario,
            u.nombre,
            c.nombre as documento,
            u.numero_documento,
            u.telefono,
            u.email,
            u.condicion,
            g.nombre as cargo,
            u.imagen
            FROM usuario u
            INNER JOIN documento c ON u.id_documento = c.id_documento
            INNER JOIN cargo g ON u.id_cargo = g.id_cargo;";
        return ejecutarConsulta($sql);
    }

    // Método para listar permisos marcados de un usuario específico
    public function listarmarcados($id_usuario)
    {
        $sql = "SELECT * FROM usuario_permiso WHERE id_usuario='$id_usuario'";
        return ejecutarConsulta($sql);
    }

    // Función que verifica el acceso al sistema
    public function verificar($login, $clave)
    {
        $sql = "SELECT id_usuario, nombre, id_documento, numero_documento, id_cargo,direccion, telefono, email, imagen, login 
                FROM usuario 
                WHERE login='$login' AND clave='$clave' AND condicion='1'";
        return ejecutarConsulta($sql);
    }

    // public function verificar($login, $clave) {
    //     $sql = "SELECT * FROM usuario WHERE login = '$login'  AND clave = '$clave' AND condicion = '1'";

    //     return ejecutarConsulta(array($login, $clave), $sql);
    // }

}
