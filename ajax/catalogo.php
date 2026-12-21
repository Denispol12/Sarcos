<?php
require_once "../modelos/Articulo.php";

$articulo = new Articulo();

switch ($_GET["op"]) {

    case 'listarFiltros':
        $id_categoria = isset($_POST["id_categoria"]) ? limpiarCadena($_POST["id_categoria"]) : '0';
        $id_marca = isset($_POST["id_marca"]) ? limpiarCadena($_POST["id_marca"]) : '0';

        // Consulta base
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
                articulo.descuento,
                articulo.id_condicion_producto,
                condicion_producto.nombre as condicion
                FROM articulo
                INNER JOIN categoria ON articulo.id_categoria = categoria.id_categoria
                INNER JOIN marca ON articulo.id_marca = marca.id_marca
                INNER JOIN condicion_producto ON articulo.id_condicion_producto = condicion_producto.id_condicion_producto
                WHERE 1=1
            ";

        // Filtramos si $id_categoria != 0
        if ($id_categoria != '0') {
            $sql .= " AND articulo.id_categoria = '$id_categoria' ";
        }

        // Filtramos si $id_marca != 0
        if ($id_marca != '0') {
            $sql .= " AND articulo.id_marca = '$id_marca' ";
        }

        $rspta = ejecutarConsulta($sql);
        $data = [];

        while ($reg = $rspta->fetch_object()) {
            $data[] = [
                "0" => ($reg->id_condicion_producto == 1)
                    ? '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_articulo . ')"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-danger btn-xs" onclick="desactivar(' . $reg->id_articulo . ')"><i class="fa fa-close"></i></button></div>'
                    : '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="mostrar(' . $reg->id_articulo . ')"><i class="fa fa-pencil"></i></button>
                        <button class="btn btn-primary btn-xs" onclick="activar(' . $reg->id_articulo . ')"><i class="fa fa-check"></i></button></div>',
                "1" => $reg->nombre,
                "2" => $reg->marca,
                "3" => $reg->categoria,
                "4" => $reg->modelo,
                "5" => $reg->stock,
                "6" => "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px'>",
                "7" => $reg->descripcion,
                "8" => $reg->precio_compra,
                "9" => $reg->precio_venta,
                "10" => $reg->fecha_ingreso,
                "11" => $reg->garantia_fabrica,
                "12" => $reg->descuento,
                "13" => ($reg->id_condicion_producto == 1) ? 'En stock' : 'Sin stock'

            ];
        }

        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;

    case 'selectMarca':
        require_once "../modelos/Marca.php";
        $marca = new Marca();
        $rspta = $marca->select();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_marca . '>' . $reg->nombre . '</option>';
        }
        break;

    case 'selectCategoria':
        require_once "../modelos/Categoria.php";
        $categoria = new Categoria();
        $rspta = $categoria->select();
        while ($reg = $rspta->fetch_object()) {
            echo '<option value=' . $reg->id_categoria . '>' . $reg->nombre . '</option>';
        }
        break;
}
