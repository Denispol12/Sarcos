var tabla;

// Función que se ejecuta al inicio
function init(){
    listar();

    $("#formulario").on("submit", function(e){
        guardaryeditar(e);
    });
}

// Función para mostrar u ocultar el formulario
function mostrarform(flag){
    limpiar();
    if(flag){
        $("#listadoregistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

// Función para limpiar los campos del formulario
function limpiar(){
    $("#modelo").val("");
    $("#nombre").val("");
    $("#descripcion").val("");
    $("#stock").val("");
    $("#imagenmuestra").attr("src", "");
    $("#imagenactual").val("");
    $("#precio_compra").val("");
    $("#precio_venta").val("");
    $("#print").hide();
    $("#id_articulo").val("");
}

// Función listar: configura y carga el DataTable
function listar(){
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true, // Activamos el procedimiento del DataTable
        "aServerSide": true, // Paginación y filtrado realizados por el servidor
        dom: 'frtip', // Elementos de control de la tabla
        "ajax": {
            url: '../ajax/stock.php?op=listar',
            type: "get",
            dataType: "json",
            error: function(e){
                console.log(e.responseText);
            }
        },
        "bDestroy": false,
        "iDisplayLength": 7, // Registros por página
        "order": [[1, "asc"]] // Ordenar (columna, orden)
    }).DataTable();
}

// Función para mostrar el modal de edición de stock
// Función para mostrar el modal con la tabla de stock por tienda
// function editarStock(id_articulo) {
//   $("#modal-editar-stock").data("id_articulo", id_articulo);
//   $("#tabla-stock-tiendas tbody").empty();

//   $.post("../ajax/stock.php?op=listarStockTiendas", { id_articulo }, function(data) {
//     data.forEach(function(row) {
//       // calculamos el mínimo (ajuste negativo máximo)
//       const minAjuste = -row.cantidad_actual;
//       const tr = `<tr data-id_tienda="${row.id_tienda}">
//         <td>${row.tienda}</td>
//         <td class="text-center current-stock">${row.cantidad_actual}</td>
//         <td>
//           <input type="number"
//                  class="form-control ajuste-stock"
//                  value="0"
//                  step="1"
//                  min="${minAjuste}"
//                  title="Puedes disminuir hasta ${-minAjuste}" />
//         </td>
//       </tr>`;
//       $("#tabla-stock-tiendas tbody").append(tr);
//     });
//     $("#modal-editar-stock").modal("show");
//   }, 'json').fail(function(){
//     Swal.fire("Error", "No se pudo cargar el stock por tienda.", "error");
//   });
// }

function editarStock(id_articulo) {
  $("#modal-editar-stock").data("id_articulo", id_articulo);
  $("#tabla-stock-tiendas tbody").empty();

  $.post("../ajax/stock.php?op=listarStockTiendas", { id_articulo }, function(data) {
    data.forEach(function(row) {
      const minAjuste = -row.cantidad_actual;
      const tr = `
        <tr data-id_tienda="${row.id_tienda}">
          <td class="align-middle">${row.tienda}</td>
          <td class="align-middle text-center current-stock">${row.cantidad_actual}</td>
          <td class="align-middle">
            <div class="stock-control">
              <button type="button" class="btn btn-outline-danger btn-decrement">−</button>
              <input type="number"
                     class="ajuste-stock"
                     value="0"
                     step="1"
                     min="${minAjuste}"
                     data-min="${minAjuste}"
                     title="Máximo disminución ${-minAjuste}" />
              <button type="button" class="btn btn-outline-success btn-increment">+</button>
            </div>
          </td>
        </tr>`;
      $("#tabla-stock-tiendas tbody").append(tr);
    });
    $("#modal-editar-stock").modal("show");
  }, 'json').fail(function(){
    Swal.fire("Error", "No se pudo cargar el stock por tienda.", "error");
  });
}

// Delegamos evento de los botones + / −
$(document).on('click', '.btn-decrement, .btn-increment', function () {
  const input = $(this).siblings('input.ajuste-stock');
  const current = parseInt(input.val()) || 0;
  const step    = 1;
  const min     = parseInt(input.attr('data-min')) || 0;

  if ($(this).hasClass('btn-decrement')) {
    if (current > min) input.val(current - step);
  } else {
    input.val(current + step);
  }
});


// Evento al hacer clic en "Guardar Cambios"
$("#btnGuardarStock").click(function(){
  const id_articulo = $("#modal-editar-stock").data("id_articulo");
  const ajustes = [];
  let error = false;

  $("#tabla-stock-tiendas tbody tr").each(function(){
    const id_tienda      = $(this).data("id_tienda");
    const current        = parseInt($(this).find(".current-stock").text(), 10);
    const ajuste         = parseInt($(this).find(".ajuste-stock").val(), 10) || 0;
    const nuevoCantidad  = current + ajuste;

    // Validación para que no baje de cero
    if (nuevoCantidad < 0) {
      Swal.fire(
        "Error",
        `En la tienda "${$(this).find('td:first').text()}", no puedes disminuir más de ${current}.`,
        "error"
      );
      error = true;
      return false; // rompe el each
    }

    if (ajuste !== 0) {
      ajustes.push({ id_articulo, id_tienda, ajuste });
    }
  });

  if (error) return;
  if (ajustes.length === 0) {
    Swal.fire("Info", "No hay ajustes para guardar.", "info");
    return;
  }

  Swal.fire({
    title: "Actualizando stock por tienda…",
    allowOutsideClick: false,
    didOpen: () => Swal.showLoading()
  });

  $.ajax({
    url: "../ajax/stock.php?op=ajustarStockTiendas",
    method: "POST",
    contentType: "application/json",
    data: JSON.stringify(ajustes),
    success: function(response) {
      Swal.fire("Éxito", "Stock actualizado correctamente.", "success")
        .then(() => {
          tabla.ajax.reload();
          $("#modal-editar-stock").modal("hide");
        });
    },
    error: function() {
      Swal.fire("Error", "No se pudo actualizar el stock.", "error");
    }
  });
});


// Función para mostrar los datos del artículo (por ejemplo, para pre-cargar el modal o el formulario)
function mostrar(id_articulo){
    $.post("../ajax/stock.php?op=mostrar", { id_articulo: id_articulo }, function(data, status){
        data = JSON.parse(data);
        mostrarform(true);

        $("#id_categoria").val(data.id_categoria);
        $("#id_categoria").selectpicker('refresh');
        $("#id_marca").val(data.id_marca);
        $("#id_marca").selectpicker('refresh');
        $("#modelo").val(data.modelo);
        $("#nombre").val(data.nombre);
        $("#stock").val(data.stock);
        $("#descripcion").val(data.descripcion);
        $("#imagenmuestra").show();
        $("#imagenmuestra").attr("src", "../files/articulos/" + data.imagen);
        $("#imagenactual").val(data.imagen);
        $("#id_articulo").val(data.id_articulo);
        $("#precio_compra").val(data.precio_compra);
        $("#precio_venta").val(data.precio_venta);
        generarbarcode();
    });
}

init();
