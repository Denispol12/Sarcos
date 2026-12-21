<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Tienda{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($nombre,$direccion){
	$sql="INSERT INTO tienda (nombre,direccion,condicion) VALUES ('$nombre','$direccion','1')";
	return ejecutarConsulta($sql);
}

public function editar($id_tienda,$nombre,$direccion){
	$sql="UPDATE tienda SET nombre='$nombre', direccion='$direccion' 
	WHERE id_tienda='$id_tienda'";
	return ejecutarConsulta($sql);
}
public function desactivar($id_tienda){
	$sql="UPDATE tienda SET condicion='0' WHERE id_tienda='$id_tienda'";
	return ejecutarConsulta($sql);
}
public function activar($id_tienda){
	$sql="UPDATE tienda SET condicion='1' WHERE id_tienda='$id_tienda'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($id_tienda){
	$sql="SELECT * FROM tienda WHERE id_tienda='$id_tienda'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listarTiendas(){
	$sql="SELECT * FROM tienda";
	return ejecutarConsulta($sql);
}


//listar registros
public function listar(){
	$sql="SELECT * FROM tienda
	WHERE condicion = '1'";
	return ejecutarConsulta($sql);
}
//listar y mostrar en selct
public function select(){
	$sql="SELECT * FROM tienda WHERE condicion=1";
	return ejecutarConsulta($sql);
}
}

 ?>
