function init() {
    cargarPersonalizacion();

    $("#formPersonalizacion").on("submit", function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        // Unimos color1, color2 y dirección en un solo campo antes de enviar
        var gradient = `linear-gradient(${$("#header_direction").val()}, ${$("#header_color1").val()} 0%, ${$("#header_color2").val()} 100%)`;
        formData.append("header_background", gradient);

        $.ajax({
            url: "../ajax/personalizacion.php?op=guardar",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (resp) {
                Swal.fire("Éxito", "Personalización guardada", "success");
            }
        });
    });

    $("#header_color1, #header_color2, #header_direction, #sidebar_hover_background, #sidebar_hover_color, #table_header_background, #table_header_color, #table_text_color").on("input", actualizarPreview);

    $("#logo").on("change", function (e) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $("#logoPreview").attr("src", e.target.result);
        };
        reader.readAsDataURL(this.files[0]);
    });
}

function cargarPersonalizacion() {
    $.post("../ajax/personalizacion.php?op=mostrar", function (data) {
        data = JSON.parse(data);

        $("#header_background").val(data.header_background);

            // Extraer direction y colores del linear-gradient
            if (data.header_background.includes("linear-gradient")) {
                var regex = /linear-gradient\(([^,]+),\s*(#[0-9a-fA-F]{3,6})\s*\d*%?,\s*(#[0-9a-fA-F]{3,6})/i;
                var match = data.header_background.match(regex);

                if (match) {
                    $("#header_direction").val(match[1].trim());
                    $("#header_color1").val(match[2].trim());
                    $("#header_color2").val(match[3].trim());
                }
            }



        $("#sidebar_hover_background").val(data.sidebar_hover_background);
        $("#sidebar_hover_color").val(data.sidebar_hover_color);
        $("#sidebar_border_radius").val(data.sidebar_border_radius);
        $("#table_header_background").val(data.table_header_background);
        $("#table_header_color").val(data.table_header_color);
        $("#table_text_color").val(data.table_text_color);
        $("#logoPreview").attr("src", "../../files/logo/" + data.logo_normal);
        $("#logoMiniPreview").attr("src", "../../files/logo/" + data.logo_mini);


        actualizarPreview();
    });
}

function actualizarPreview() {
    var gradient = `linear-gradient(${$("#header_direction").val()}, ${$("#header_color1").val()} 0%, ${$("#header_color2").val()} 100%)`;
    $("#headerPreview").css("background", gradient);
    $("#sidebarColorBox").css("background", $("#sidebar_hover_background").val());
    $("#tableHeaderPreview, #tableHeaderPreview2").css({
        "background": $("#table_header_background").val(),
        "color": $("#table_header_color").val()
    });
    $("#tableCellPreview, #tableCellPreview2").css("color", $("#table_text_color").val());
}

$("#logo_normal").on("change", function (e) {
    var reader = new FileReader();
    reader.onload = function (e) {
        $("#logoPreview").attr("src", e.target.result);
    };
    reader.readAsDataURL(this.files[0]);
});

$("#logo_mini").on("change", function (e) {
    var reader = new FileReader();
    reader.onload = function (e) {
        $("#logoMiniPreview").attr("src", e.target.result);
    };
    reader.readAsDataURL(this.files[0]);
});

init();
