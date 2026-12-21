var tabla;

function init() {
    listar();
}

// Función para listar pagos en el DataTable
function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true,
        "aServerSide": true,
        dom: 'Bfrtip',
        buttons: ['copyHtml5', 'excelHtml5', 'csvHtml5', 'pdf'],
        "ajax": {
            //Para cambiar entre pago por cuptas de los creditos y ver por cuotas cambiar a listar
            //Para cambiar entre pago general de los creditos y ver en un solo pago cambiar a listart
            url: '../ajax/pago_credito.php?op=listart',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 100,
        "order": [[6, "desc"]]
    }).DataTable();
}

function anulart(id_ticket_credito, num_comprobante ) {
    console.log("comp: ", num_comprobante)
    console.log("id: ", id_ticket_credito)
    Swal.fire({
        title: "¿Está seguro?",
        text: "¿Desea anular este pago de crédito?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Sí, anular",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("../ajax/pago_credito.php?op=anulart", { id_ticket_credito: id_ticket_credito, num_comprobante: num_comprobante }, function (e) {
                Swal.fire("Anulado", "El crédito ha sido anulado correctamente.", "success");
                tabla.ajax.reload();
            });
        }
    });
}
init();