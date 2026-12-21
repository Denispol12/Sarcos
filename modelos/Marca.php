<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Marca{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$imagen){
	$sql="INSERT INTO marca (nombre,imagen,condicion) VALUES ('$nombre','$imagen','1')";
	return ejecutarConsulta($sql);
}

public function editar($id_marca,$nombre,$imagen){
	$sql="UPDATE marca SET nombre='$nombre', imagen='$imagen' 
	WHERE id_marca='$id_marca'";
	return ejecutarConsulta($sql);
}
public function desactivar($id_marca){
	$sql="UPDATE marca SET condicion='0' WHERE id_marca='$id_marca'";
	return ejecutarConsulta($sql);
}
public function activar($id_marca){
	$sql="UPDATE marca SET condicion='1' WHERE id_marca='$id_marca'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($id_marca){
	$sql="SELECT * FROM marca WHERE id_marca='$id_marca'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM marca";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM marca WHERE condicion=1";
	return ejecutarConsulta($sql);
}
}

 ?>
