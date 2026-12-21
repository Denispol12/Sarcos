function init() {
    // Cuando el usuario escriba en el buscador de cliente
    $("#busquedaCliente").on("keyup", function () {
        var termino = $(this).val().trim();
        if (termino.length >= 2) {
            // Llamar por AJAX a buscarCliente
            $.ajax({
                url: "../ajax/pago_credito.php?op=buscarCliente",
                type: "POST",
                data: { termino: termino },
                success: function (data) {
                    try {
                        var clientes = JSON.parse(data);
                        // Corregido: se muestra sugerencias para cliente
                        mostrarSugerencias(clientes);
                    } catch (e) {
                        console.error("No se pudo parsear la respuesta como JSON:", e);
                    }
                },
                error: function (err) {
                    console.error("Error en AJAX:", err);
                }
            });
        } else {
            $("#suggestions").hide();
        }
    });

    // Cuando el usuario escriba en el buscador de garante
    $("#busquedaGarante").on("keyup", function () {
        var termino = $(this).val().trim();
        if (termino.length >= 2) {
            // Llamar por AJAX a buscarCliente (se asume que la misma función busca tanto clientes como garantes)
            $.ajax({
                url: "../ajax/pago_credito.php?op=buscarCliente",
                type: "POST",
                data: { termino: termino },
                success: function (data) {
                    try {
                        var clientes = JSON.parse(data);
                        // Corregido: se muestran sugerencias para garante
                        mostrarSugerenciasGarante(clientes);
                    } catch (e) {
                        console.error("No se pudo parsear la respuesta como JSON:", e);
                    }
                },
                error: function (err) {
                    console.error("Error en AJAX:", err);
                }
            });
        } else {
            $("#suggestionsg").hide();
        }
    });
}

function mostrarSugerencias(clientes) {
    // Asegura que #suggestions tenga el mismo ancho que #busquedaCliente
    $("#suggestions").css({
        "width": $("#busquedaCliente").outerWidth() + "px",
        "box-sizing": "border-box"
    });

    let html = "<ul class='list-group' style='margin:0;'>";
    clientes.forEach((cli) => {
        html += `
        <li class='list-group-item' style='cursor:pointer;' 
            onclick='seleccionarCliente("${cli.id_cliente}", "${cli.nombre}")'>
          ${cli.numero_documento} - ${cli.nombre}
        </li>`;
    });
    html += "</ul>";

    $("#suggestions").html(html).show();
}

function mostrarSugerenciasGarante(clientes) {
    // Asegura que #suggestionsg tenga el mismo ancho que #busquedaGarante
    $("#suggestionsg").css({
        "width": $("#busquedaGarante").outerWidth() + "px",
        "box-sizing": "border-box"
    });

    let html = "<ul class='list-group' style='margin:0;'>";
    clientes.forEach((cli) => {
        html += `
        <li class='list-group-item' style='cursor:pointer;' 
            onclick='seleccionarGarante("${cli.id_cliente}", "${cli.nombre}")'>
          ${cli.numero_documento} - ${cli.nombre}
        </li>`;
    });
    html += "</ul>";

    $("#suggestionsg").html(html).show();
}

function seleccionarCliente(id_cliente, nombre) {
    // Completa el input con el nombre del cliente
    $("#busquedaCliente").val(nombre);
    $("#id_cliente").val(id_cliente);
    $("#suggestions").hide();
}

function seleccionarGarante(id_cliente, nombre) {
    // Completa el input con el nombre del garante
    $("#busquedaGarante").val(nombre);
    $("#id_cliente_garante").val(id_cliente);
    $("#suggestionsg").hide();
}

init();