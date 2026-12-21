<?php
require_once "../modelos/Articulo.php";

// Iniciamos la sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificamos si el usuario está autenticado
if (!isset($_SESSION['nombre']) || empty($_SESSION['nombre'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Acceso no autorizado']);
    exit;
}

$articulo = new Articulo();

switch ($_GET["op"]) {

    case 'listar':
        $rspta = $articulo->listar();
        $data = [];

        while ($reg = $rspta->fetch_object()) {
            $data[] = [
                "0" => ($reg->id_condicion_producto == 1)
                    ? '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="editarDescuento(' . $reg->id_articulo . ', ' . $reg->descuento . ')"><i class="fa fa-pencil"></i></button></div>'
                    : '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="editarDescuento(' . $reg->id_articulo . ' , ' . $reg->descuento . ')"><i class="fa fa-pencil"></i></button></div>',
                "1" => $reg->nombre,
                "2" => $reg->marca,
                "3" => $reg->categoria,
                "4" => $reg->descuento,
                "5" => '<div style="text-align:center;">' . $reg->precio_venta . '</div>',
                "6" => '<div style="text-align:center;">' . "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px'></div>",
                "7" => ($reg->id_condicion_producto == 1)
                    ? '<div style="text-align:center;">' . '<span class="label bg-green">En estock</span>' . '</div>'
                    : '<div style="text-align:center;">' . '<span class="label bg-red">Sin stock</span>' . '</div>'
            ];
        }
        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;
        

        case 'editarDescuento':
            $id_articulo    = isset($_POST['id_articulo']) ? intval($_POST['id_articulo']) : 0;
            $nuevo_descuento = isset($_POST['nuevo_descuento']) ? intval($_POST['nuevo_descuento']) : 0;
                $sql = "UPDATE articulo SET descuento = $nuevo_descuento WHERE id_articulo = $id_articulo";
                $result = ejecutarConsulta($sql);
                echo $result ? "Descuento actualizado correctamente" : "Error al actualizar el descuento";
           
        
}
