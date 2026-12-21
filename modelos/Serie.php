<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Serie{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($id_articulo,$nombre){
	$sql="INSERT INTO serie (nombre) VALUES ('$id_articulo','$nombre','activo')";
	return ejecutarConsulta($sql);
}

public function desactivar($id_serie){
	$sql="UPDATE serie SET condicion='inactivo' WHERE id_serie='$id_serie'";
	return ejecutarConsulta($sql);
}
public function activar($id_serie){
	$sql="UPDATE serie SET condicion='1' WHERE id_serie='$id_serie'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($id_serie){
	$sql="SELECT * FROM serie WHERE id_serie='$id_serie'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM serie";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM serie WHERE condicion=1";
	return ejecutarConsulta($sql);
}
}

 ?>
