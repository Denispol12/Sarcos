<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
require_once "../simplexlsx-master/src/SimpleXLSX.php";

use Shuchkin\SimpleXLSX;


class Articulo
{

	//implementamos nuestro constructor
	public function __construct() {}

	//metodo insertar registro
	public function insertarSinStock($id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica)
	{
		$sql = "INSERT INTO articulo (id_categoria,id_marca,modelo,nombre,descripcion,imagen,precio_compra,precio_venta,id_condicion_producto,fecha_ingreso,garantia_fabrica, stock)
	 	VALUES ('$id_categoria','$id_marca','$modelo','$nombre','$descripcion','$imagen','$precio_compra','$precio_venta','2','$fecha_ingreso','$garantia_fabrica', '0')";
		//return ejecutarConsulta($sql);

		$id_articulo = ejecutarConsulta_retornarID($sql); // Esta función debe retornar el ID insertado

		// Si no se insertó correctamente, retornar false
		if (!$id_articulo) {
			return false;
		}

		// 2. Obtener todas las tiendas
		$sql_tiendas = "SELECT id_tienda FROM tienda";
		$tiendas = ejecutarConsulta($sql_tiendas);

		// 3. Insertar en articulo_tienda cantidad = 0 para cada tienda
		while ($row = $tiendas->fetch_assoc()) {
			$id_tienda = $row['id_tienda'];
			$sql_insert = "INSERT INTO articulo_tienda (id_articulo, id_tienda, cantidad)
                       VALUES ('$id_articulo', '$id_tienda', 0)";
			ejecutarConsulta($sql_insert); // Puedes validar si falla, según necesites
		}

		return true;
	}

	public function insertarConStock($id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica, $stock, $id_tienda_stock)
	{
		$sql = "INSERT INTO articulo (id_categoria,id_marca,modelo,nombre,descripcion,imagen,precio_compra,precio_venta,id_condicion_producto, fecha_ingreso, garantia_fabrica)
	 	VALUES ('$id_categoria','$id_marca','$modelo','$nombre','$descripcion','$imagen','$precio_compra','$precio_venta','1','$fecha_ingreso','$garantia_fabrica')";
		//return ejecutarConsulta($sql);

		$id_articulo = ejecutarConsulta_retornarID($sql); // Esta función debe retornar el ID insertado

		// Si no se insertó correctamente, retornar false
		if (!$id_articulo) {
			return false;
		}

		// 2. Obtener todas las tiendas
		$sql_tiendas = "SELECT id_tienda FROM tienda";
		$tiendas = ejecutarConsulta($sql_tiendas);

		if (!$tiendas) {
			// si falla al leer tiendas, puedes eliminar el artículo creado o regresar false
			return false;
		}

		while ($row = $tiendas->fetch_assoc()) {
			$id_tienda = $row['id_tienda'];
			$cantidad = 0;
			if ($id_tienda == $id_tienda_stock) {
				$cantidad = $stock; // la tienda seleccionada recibe el stock inicial
			}
			$sql_insert = "INSERT INTO articulo_tienda (id_articulo, id_tienda, cantidad)
                       VALUES ('$id_articulo', '$id_tienda', '$cantidad')";
			ejecutarConsulta($sql_insert);
		}

		// 3) Actualizar la columna articulo.stock con la suma de todas las tiendas
		$sql_actualizar_articulo = "UPDATE articulo
                                SET stock = (
                                    SELECT COALESCE(SUM(at.cantidad),0)
                                    FROM articulo_tienda AS at
                                    WHERE at.id_articulo = '$id_articulo'
                                )
                                WHERE id_articulo = '$id_articulo'";
		ejecutarConsulta($sql_actualizar_articulo);

		// 4) Ajustar id_condicion_producto según stock total
		$sql_verif_total = "SELECT COALESCE(SUM(cantidad),0) AS total FROM articulo_tienda WHERE id_articulo = '$id_articulo'";
		$res_total = ejecutarConsultaSimpleFila($sql_verif_total);
		$total = $res_total ? intval($res_total['total']) : 0;

		if ($total <= 0) {
			$sql_estado = "UPDATE articulo SET id_condicion_producto = '2' WHERE id_articulo = '$id_articulo'";
		} else {
			$sql_estado = "UPDATE articulo SET id_condicion_producto = '1' WHERE id_articulo = '$id_articulo'";
		}
		ejecutarConsulta($sql_estado);

		return true;
	}

	public function editarConStock($id_articulo, $id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica)
	{
		$sql = "UPDATE articulo SET id_categoria='$id_categoria',id_marca='$id_marca',modelo='$modelo', nombre='$nombre',descripcion='$descripcion',imagen='$imagen', precio_compra='$precio_compra', precio_venta='$precio_venta' , id_condicion_producto='1', fecha_ingreso='$fecha_ingreso',garantia_fabrica='$garantia_fabrica'
	WHERE id_articulo='$id_articulo'";
		return ejecutarConsulta($sql);
	}

	public function editarSinStock($id_articulo, $id_categoria, $id_marca, $modelo, $nombre, $descripcion, $imagen, $precio_compra, $precio_venta, $fecha_ingreso, $garantia_fabrica)
	{
		$sql = "UPDATE articulo SET id_categoria='$id_categoria',id_marca='$id_marca',modelo='$modelo', nombre='$nombre',descripcion='$descripcion',imagen='$imagen', precio_compra='$precio_compra', precio_venta='$precio_venta', fecha_ingreso='$fecha_ingreso',garantia_fabrica='$garantia_fabrica'
	WHERE id_articulo='$id_articulo'";
		return ejecutarConsulta($sql);
	}

	public function desactivar($id_articulo)
	{
		$sql = "UPDATE articulo SET id_condicion_producto='3' WHERE id_articulo='$id_articulo'";
		return ejecutarConsulta($sql);
	}
	public function activar($id_articulo)
{
    // Obtener el stock actual del artículo
    $sql = "SELECT stock FROM articulo WHERE id_articulo='$id_articulo'";
    $res = ejecutarConsultaSimpleFila($sql);

    if (!$res) {
        return false; // Artículo no encontrado
    }

    $stock = (int)$res['stock'];
    $condicion = ($stock > 0) ? 1 : 2; // 1 = En stock, 2 = Sin stock

    // Actualizar la condición acorde al stock
    $sqlUpdate = "UPDATE articulo SET id_condicion_producto='$condicion' WHERE id_articulo='$id_articulo'";
    return ejecutarConsulta($sqlUpdate);
}


	//metodo para mostrar registros
	public function mostrar($id_articulo)
	{
		$sql = "SELECT * FROM articulo WHERE id_articulo='$id_articulo'";
		return ejecutarConsultaSimpleFila($sql);
	}


	public function listar()
	{
		$sql = "SELECT
			articulo.id_articulo,
			articulo.nombre,
			marca.nombre as marca,
			categoria.nombre as categoria,
			articulo.modelo,
			articulo.stock,
			articulo.imagen,
			articulo.descripcion,
			articulo.precio_compra,
			articulo.precio_venta,
			articulo.fecha_ingreso,
			articulo.garantia_fabrica,
			articulo.id_condicion_producto,
			condicion_producto.nombre as condicion,
			articulo.descuento
			FROM
			articulo
			INNER JOIN categoria ON articulo.id_categoria = categoria.id_categoria
			INNER JOIN marca ON articulo.id_marca = marca.id_marca
			INNER JOIN condicion_producto ON articulo.id_condicion_producto = condicion_producto.id_condicion_producto";
		return ejecutarConsulta($sql);
	}


	public function listarStock($id_tienda)
	{
		$sql = "SELECT
			articulo.id_articulo,
			articulo.nombre,
			marca.nombre as marca,
			categoria.nombre as categoria,
			articulo.modelo,
			articulo_tienda.cantidad AS stock,
			articulo.imagen,
			articulo.descripcion,
			articulo.precio_compra,
			articulo.precio_venta,
			articulo.fecha_ingreso,
			articulo.garantia_fabrica,
			articulo.id_condicion_producto,
			condicion_producto.nombre as condicion,
			articulo_tienda.id_tienda as id_tienda
			FROM
			articulo
			INNER JOIN categoria ON articulo.id_categoria = categoria.id_categoria
			INNER JOIN marca ON articulo.id_marca = marca.id_marca
			INNER JOIN condicion_producto ON articulo.id_condicion_producto = condicion_producto.id_condicion_producto
			INNER JOIN articulo_tienda ON articulo.id_articulo = articulo_tienda.id_articulo
			INNER JOIN tienda ON articulo_tienda.id_tienda = tienda.id_tienda
			WHERE articulo_tienda.cantidad>0 AND articulo_tienda.id_tienda = '$id_tienda'";
		return ejecutarConsulta($sql);

		// $sql = "SELECT
		// 	articulo.id_articulo,
		// 	articulo.nombre,
		// 	marca.nombre as marca,
		// 	categoria.nombre as categoria,
		// 	articulo.modelo,
		// 	articulo.stock,
		// 	articulo.imagen,
		// 	articulo.descripcion,
		// 	articulo.precio_compra,
		// 	articulo.precio_venta,
		// 	articulo.fecha_ingreso,
		// 	articulo.garantia_fabrica,
		// 	articulo.id_condicion_producto,
		// 	condicion_producto.nombre as condicion
		// 	FROM
		// 	articulo
		// 	INNER JOIN categoria ON articulo.id_categoria = categoria.id_categoria
		// 	INNER JOIN marca ON articulo.id_marca = marca.id_marca
		// 	INNER JOIN condicion_producto ON articulo.id_condicion_producto = condicion_producto.id_condicion_producto
		// 	WHERE articulo.id_condicion_producto='1' AND articulo.stock>0";
		// return ejecutarConsulta($sql);
	}


	//listar registros activos
	public function listarActivos()
	{
		$sql = "SELECT a.id_articulo,a.id_categoria,c.nombre as categoria,a.modelo, a.nombre,a.stock,a.descripcion,a.imagen,a.precio_compra,a.precio_venta,a.condicion FROM articulo a INNER JOIN Categoria c ON a.id_categoria=c.id_categoria WHERE a.condicion='1'";
		return ejecutarConsulta($sql);
	}
	//##############################################################################################################
	//SOLO PARA IMPORTAR
	public function importarExcel($archivo)
	{
		// Obtenemos la conexión usando nuestra clase Conexion (mysqli)
		$conexion = Conexion::conectar();

		if ($xlsx = SimpleXLSX::parse($archivo)) {
			$rows = $xlsx->rows();

			// Recorrer cada fila (se asume que la primera fila es el encabezado)
			foreach ($rows as $index => $row) {
				if ($index == 0) continue; // Saltar encabezado

				// Orden esperado de columnas:
				// 0: categoria, 1: marca, 2: modelo, 3: nombre, 4: stock, 5: descripcion, 
				// 6: imagen, 7: precio_compra, 8: precio_venta, 9: fecha_ingreso, 10: garantia_fabrica

				$categoria        = strtoupper(trim($row[0]));
				$marca            = strtoupper(trim($row[1]));
				$modelo           = trim($row[2]);
				$nombre           = trim($row[3]);
				$stock            = intval($row[4]);
				$descripcion      = trim($row[5]);
				$imagen           = trim($row[6]);
				$precio_compra    = floatval($row[7]);
				$precio_venta     = floatval($row[8]);
				$fecha_ingreso    = trim($row[9]);
				$garantia_fabrica = trim($row[10]);

				// --- Buscar o insertar la categoría ---
				$stmt = $conexion->prepare("SELECT id_categoria FROM categoria WHERE nombre = ?");
				$stmt->bind_param("s", $categoria);
				$stmt->execute();
				$result = $stmt->get_result();
				if ($rowCategoria = $result->fetch_assoc()) {
					$id_categoria = $rowCategoria['id_categoria'];
					$stmt->close();
				} else {
					$stmt->close(); // Cerramos el statement de SELECT
					$stmtInsert = $conexion->prepare("INSERT INTO categoria (nombre) VALUES (?)");
					$stmtInsert->bind_param("s", $categoria);
					$stmtInsert->execute();
					$id_categoria = $conexion->insert_id;
					$stmtInsert->close();
				}

				// --- Buscar o insertar la marca ---
				$stmt = $conexion->prepare("SELECT id_marca FROM marca WHERE nombre = ?");
				$stmt->bind_param("s", $marca);
				$stmt->execute();
				$result = $stmt->get_result();
				if ($rowMarca = $result->fetch_assoc()) {
					$id_marca = $rowMarca['id_marca'];
					$stmt->close();
				} else {
					$stmt->close();
					$stmtInsert = $conexion->prepare("INSERT INTO marca (nombre) VALUES (?)");
					$stmtInsert->bind_param("s", $marca);
					$stmtInsert->execute();
					$id_marca = $conexion->insert_id;
					$stmtInsert->close();
				}

				// --- Insertar el artículo ---
				$stmtInsertArticulo = $conexion->prepare(
					"INSERT INTO articulo (
                        id_categoria, id_marca, modelo, nombre, stock, descripcion, imagen, 
                        precio_compra, precio_venta, id_condicion_producto, fecha_ingreso, garantia_fabrica
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?, ?)"
				);
				// Bind: i = integer, s = string, d = double (float)
				$stmtInsertArticulo->bind_param(
					"iississddss",
					$id_categoria,
					$id_marca,
					$modelo,
					$nombre,
					$stock,
					$descripcion,
					$imagen,
					$precio_compra,
					$precio_venta,
					$fecha_ingreso,
					$garantia_fabrica
				);
				$stmtInsertArticulo->execute();
				$stmtInsertArticulo->close();
			}
			return ["mensaje" => "Importación exitosa"];
		} else {
			return ["error" => "Error al parsear el archivo: " . SimpleXLSX::parseError()];
		}
	}
}
