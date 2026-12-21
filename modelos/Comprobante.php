<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Comprobante{ 


	//implementamos nuestro constructor
public function __construct(){

}



//listar registros
public function listar(){
	$sql="SELECT * FROM comprobante";
	return ejecutarConsulta($sql);
}
}

?>
