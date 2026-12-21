<?php
require_once "global.php";

$conexion = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);

mysqli_query($conexion, 'SET NAMES "' . DB_ENCODE . '"');



//muestra posible error en la conexion
if (mysqli_connect_errno()) {
	printf("Falló en la conexion con la base de datos: %s\n", mysqli_connect_error());
	exit();
}

if (!function_exists('ejecutarConsulta')) {
	function ejecutarConsulta($sql)
	{
		global $conexion;
		$query = $conexion->query($sql);
		return $query;
	}

	function ejecutarConsultaSimpleFila($sql)
	{
		global $conexion;
		$query = $conexion->query($sql);
		$row = $query->fetch_assoc();
		return $row;
	}
	function ejecutarConsulta_retornarID($sql)
	{
		global $conexion;
		$query = $conexion->query($sql);
		return $conexion->insert_id;
	}

	function limpiarCadena($str)
	{
		global $conexion;
		$str = mysqli_real_escape_string($conexion, trim($str));
		return htmlspecialchars($str);
	}

	// function limpiarCadena($str)
	// {
	// 	global $conexion;

	// 	if (is_array($str)) {
	// 		// Si es un array, aplica la función recursivamente a cada elemento
	// 		return array_map('limpiarCadena', $str);
	// 	} else {
	// 		// Si es un string, realiza la limpieza
	// 		$str = mysqli_real_escape_string($conexion, trim($str));
	// 		return htmlspecialchars($str);
	// 	}
	// }

	function ejecutarConsultaPreparada($sql, $paramTypes, $params)
	{
		global $conexion;
		$stmt = $conexion->prepare($sql);
		if ($stmt === false) {
			return false;
		}
		$stmt->bind_param($paramTypes, ...$params);
		$stmt->execute();
		return $stmt->affected_rows > 0; // Devuelve true si afectó filas
	}

	function ejecutarConsultaSimpleFilaPreparada($sql, $paramTypes, $params)
	{
		global $conexion;
		$stmt = $conexion->prepare($sql);
		if ($stmt === false) {
			return false;
		}
		$stmt->bind_param($paramTypes, ...$params);
		$stmt->execute();
		$result = $stmt->get_result();
		return $result->fetch_assoc();
	}

	function ejecutarConsultaPreparadaRetornarID($sql, $paramTypes, $params)
	{
		global $conexion;
		$stmt = $conexion->prepare($sql);
		if ($stmt === false) {
			return false;
		}
		$stmt->bind_param($paramTypes, ...$params);
		$stmt->execute();
		return $stmt->insert_id; // Devuelve el último ID insertado
	}



	class Conexion
	{
		private static $conexion;

		public static function conectar()
		{
			if (!isset(self::$conexion)) {
				self::$conexion = new mysqli(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME);
				mysqli_query(self::$conexion, 'SET NAMES "' . DB_ENCODE . '"');
				if (mysqli_connect_errno()) {
					printf("Falló en la conexion con la base de datos: %s\n", mysqli_connect_error());
					exit();
				}
			}
			return self::$conexion;
		}
	}
}
