<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Categoria{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$descripcion,$imagen){
	$sql="INSERT INTO categoria (nombre,descripcion,imagen,condicion) VALUES ('$nombre','$descripcion','$imagen','1')";
	return ejecutarConsulta($sql);
}

public function editar($id_categoria,$nombre,$descripcion,$imagen){
	$sql="UPDATE categoria SET nombre='$nombre',descripcion='$descripcion', imagen='$imagen' 
	WHERE id_categoria='$id_categoria'";
	return ejecutarConsulta($sql);
}
public function desactivar($id_categoria){
	$sql="UPDATE categoria SET condicion='0' WHERE id_categoria='$id_categoria'";
	return ejecutarConsulta($sql);
}
public function activar($id_categoria){
	$sql="UPDATE categoria SET condicion='1' WHERE id_categoria='$id_categoria'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($id_categoria){
	$sql="SELECT * FROM categoria WHERE id_categoria='$id_categoria'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM categoria";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM categoria WHERE condicion=1";
	return ejecutarConsulta($sql);
}
}

 ?>
