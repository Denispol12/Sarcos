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
                    ? '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="editarStock(' . $reg->id_articulo . ', ' . $reg->stock . ')"><i class="fa fa-pencil"></i></button></div>'
                    : (($reg->id_condicion_producto == 3)
                        ? '' // No mostrar nada si está descontinuado
                        : '<div class="text-center"><button class="btn btn-warning btn-xs" onclick="editarStock(' . $reg->id_articulo . ', ' . $reg->stock . ')"><i class="fa fa-pencil"></i></button></div>'),

                "1" => $reg->nombre,
                "2" => $reg->marca,
                "3" => $reg->categoria,
                "4" => $reg->modelo,
                "5" => '<div style="text-align:center;">' . $reg->stock . '</div>',
                "6" => "<img src='../files/articulos/" . $reg->imagen . "' height='50px' width='50px'>",
                "7" => ($reg->id_condicion_producto == 1)
            ? '<span class="label bg-green">En stock</span>'
            : (($reg->id_condicion_producto == 3)
                ? '<span class="label bg-gray">Descontinuado</span>'
                : '<span class="label bg-red">Sin stock</span>')
            ];
        }
        echo json_encode([
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        ]);
        break;


    case 'aumentarStock':
        $id_articulo = isset($_POST['id_articulo']) ? intval($_POST['id_articulo']) : 0;
        $cantidad   = isset($_POST['cantidad'])   ? intval($_POST['cantidad'])   : 0;
        $disp       = isset($_POST['stock'])      ? intval($_POST['stock'])      : 0;

        if ($id_articulo > 0 && $cantidad >= 1) {
            if ($disp == 0) {
                $sql = "UPDATE articulo SET stock = stock + $cantidad, id_condicion_producto = '1' WHERE id_articulo = $id_articulo";
                $result = ejecutarConsulta($sql);
                echo $result ? "Stock actualizado correctamente" : "Error al actualizar el stock";
            } else {
                // Actualiza el stock sumando la cantidad
                $sql = "UPDATE articulo SET stock = stock + $cantidad WHERE id_articulo = $id_articulo";
                $result = ejecutarConsulta($sql);
                echo $result ? "Stock actualizado correctamente" : "Error al actualizar el stock";
            }
        } else {
            echo "Datos inválidos";
        }


        break;

    case 'listarStockTiendas':
        $id_articulo = intval($_POST['id_articulo'] ?? 0);

        // 1. Asegurarse de que exista una entrada para cada tienda en articulo_tienda
        $sql_tiendas = "SELECT id_tienda FROM tienda";
        $rspta_tiendas = ejecutarConsulta($sql_tiendas);
        while ($tienda = $rspta_tiendas->fetch_assoc()) {
            $id_tienda = intval($tienda['id_tienda']);

            // Verificar si ya existe el registro en articulo_tienda
            $sql_check = "SELECT COUNT(*) AS existe FROM articulo_tienda 
                      WHERE id_articulo = $id_articulo AND id_tienda = $id_tienda";
            $rspta_check = ejecutarConsultaSimpleFila($sql_check);

            if (intval($rspta_check['existe']) === 0) {
                // Si no existe, lo creamos con cantidad = 0
                $sql_insert = "INSERT INTO articulo_tienda (id_articulo, id_tienda, cantidad) 
                           VALUES ($id_articulo, $id_tienda, 0)";
                ejecutarConsulta($sql_insert);
            }
        }

        // 2. Ahora sí, listar normalmente
        $sql = "SELECT at.id_tienda, t.nombre AS tienda, at.cantidad
            FROM articulo_tienda at
            JOIN tienda t ON t.id_tienda = at.id_tienda
            WHERE at.id_articulo = $id_articulo AND t.condicion = '1'";
        $rspta = ejecutarConsulta($sql);
        $data = [];
        while ($reg = $rspta->fetch_object()) {
            $data[] = [
                'id_tienda'      => $reg->id_tienda,
                'tienda'         => $reg->tienda,
                'cantidad_actual' => $reg->cantidad
            ];
        }
        echo json_encode($data);
        break;

    case 'ajustarStockTiendas':
        // recibimos un JSON con un array de ajustes
        $ajustes = json_decode(file_get_contents('php://input'), true);
        $mensajes = [];
        $articulosActualizados = [];

        foreach ($ajustes as $a) {
            $id_articulo = intval($a['id_articulo']);
            $id_tienda   = intval($a['id_tienda']);
            $ajuste      = intval($a['ajuste']);

            if ($ajuste !== 0) {
                // 1) Ajuste en articulo_tienda
                $sql = "UPDATE articulo_tienda
                    SET cantidad = cantidad + ($ajuste)
                    WHERE id_articulo = $id_articulo
                      AND id_tienda   = $id_tienda";
                $ok = ejecutarConsulta($sql);
                $mensajes[] = $ok
                    ? "Tienda {$id_tienda}: OK"
                    : "Tienda {$id_tienda}: ERROR";

                $articulosActualizados[$id_articulo] = true;
            }
        }

        // 2) Para cada artículo que cambiamos, recalcular y actualizar stock + condición
        foreach (array_keys($articulosActualizados) as $id_articulo) {
            // 2a. Sumar cantidades en todas las tiendas
            $sql_sum = "SELECT COALESCE(SUM(cantidad),0) AS total
                    FROM articulo_tienda
                    WHERE id_articulo = $id_articulo";
            $res_sum = ejecutarConsultaSimpleFila($sql_sum);
            $total   = $res_sum ? intval($res_sum['total']) : 0;

            // 2b. Actualizar stock en tabla articulo
            $sql_up_stock = "UPDATE articulo
                         SET stock = $total
                         WHERE id_articulo = $id_articulo";
            $ok1 = ejecutarConsulta($sql_up_stock);
            $mensajes[] = $ok1
                ? "Artículo {$id_articulo} stock total: {$total}"
                : "Artículo {$id_articulo} stock ERROR";

            // 2c. Si antes estaba sin stock (2) y ahora tiene algo, cambiar condición a 1
            if ($total > 0) {
                $sql_up_cond = "UPDATE articulo
                            SET id_condicion_producto = 1
                            WHERE id_articulo = $id_articulo
                              AND id_condicion_producto = 2";
                $ok2 = ejecutarConsulta($sql_up_cond);
                if ($ok2) {
                    $mensajes[] = "Artículo {$id_articulo} condición a CON STOCK";
                }
            }else{
                $sql_up_cond = "UPDATE articulo
                            SET id_condicion_producto = 2
                            WHERE id_articulo = $id_articulo
                              AND id_condicion_producto = 1";
                $ok2 = ejecutarConsulta($sql_up_cond);
            }
        }

        echo json_encode($mensajes);
        break;
}
