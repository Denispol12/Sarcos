<?php 
//incluir la conexion de base de datos
require "../config/Conexion.php";
class MetodoPago{ 


	//implementamos nuestro constructor
public function __construct(){

}



//listar registros
public function listar(){
	$sql="SELECT * FROM metodo_pago";
	return ejecutarConsulta($sql);
}
}

?>
