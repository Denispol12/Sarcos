$(document).ready(function () {
  const $tipo = $("#tipo_consulta");
  const $numero = $("#numero");
  const $ayuda = $("#ayuda-numero");

  // Configurar longitud y placeholder según tipo
  function applyTipoConfig() {
    const t = $tipo.val();
    if (t === "dni") {
      $numero.attr("maxlength", 8);
      $numero.attr("placeholder", "Ingrese DNI (8 dígitos)");
      $ayuda.text("Debe tener 8 dígitos para DNI.");
    } else {
      $numero.attr("maxlength", 11);
      $numero.attr("placeholder", "Ingrese RUC (11 dígitos)");
      $ayuda.text("Debe tener 11 dígitos para RUC.");
    }
    // Limpiar y enfocar
    $numero.val("");
    $numero.focus();
  }

  // Al cambiar tipo, reconfigurar
  $tipo.on("change", applyTipoConfig);
  applyTipoConfig();

  // Solo permitir números y respetar maxlength
  $numero.on("input", function () {
    const max = parseInt($(this).attr("maxlength"), 10) || 11;
    let v = $(this).val().replace(/\D+/g, ""); // solo dígitos
    if (v.length > max) v = v.slice(0, max);
    $(this).val(v);
  });

  // ---- Envío del formulario de consulta ----
  $("#consultaForm").on("submit", function (e) {
    e.preventDefault();

    var tipo = $tipo.val();
    var numero = $numero.val().trim();
    var errorMsg = "";

    // Validación antes de enviar
    if (tipo === "dni") {
      if (numero.length !== 8 || !/^\d+$/.test(numero)) {
        errorMsg = "El DNI debe tener exactamente 8 dígitos numéricos.";
      }
    } else if (tipo === "ruc") {
      if (numero.length !== 11 || !/^\d+$/.test(numero)) {
        errorMsg = "El RUC debe tener exactamente 11 dígitos numéricos.";
      }
    }

    if (errorMsg !== "") {
      Swal.fire({
        icon: "error",
        title: "Validación",
        text: errorMsg,
      });
      return; // No enviamos la consulta
    }

    // Mostrar alerta de carga
    Swal.fire({
      title: "Consultando...",
      text: "Por favor, espere...",
      allowOutsideClick: false,
      showConfirmButton: false,
      didOpen: () => {
        Swal.showLoading();
      },
    });

    $.ajax({
      url: "../ajax/consulta_api.php?op=query",
      type: "POST",
      data: { tipo: tipo, numero: numero },
      dataType: "json",
      success: function (response) {
        Swal.close(); // Cerramos el loader al recibir la respuesta

        var html = "<h3>Resultados:</h3>";

        if (tipo === "dni") {
          if (response.document_number) {
            html += "<p><strong>Número:</strong> " + response.document_number + "</p>";
            html += "<p><strong>Nombre Completo:</strong> " + response.full_name + "</p>";
            html += "<p><strong>Nombre:</strong> " + response.first_name + "</p>";
            html += "<p><strong>Apellido Paterno:</strong> " + response.first_last_name + "</p>";
            html += "<p><strong>Apellido Materno:</strong> " + response.second_last_name + "</p>";
          } else {
            html += "<p>Error en la respuesta del API para DNI.</p>";
          }
        } else if (tipo === "ruc") {
          if (response.numero_documento) {
            html += "<p><strong>RUC:</strong> " + response.numero_documento + "</p>";
            html += "<p><strong>Razón Social:</strong> " + response.razon_social + "</p>";
            html += "<p><strong>Estado:</strong> " + response.estado + "</p>";
            html += "<p><strong>Condición:</strong> " + response.condicion + "</p>";
            html += "<p><strong>Dirección:</strong> " + response.direccion + "</p>";
            html += "<p><strong>Distrito:</strong> " + response.distrito + "</p>";
            html += "<p><strong>Provincia:</strong> " + response.provincia + "</p>";
            html += "<p><strong>Departamento:</strong> " + response.departamento + "</p>";
            html += "<p><strong>Tipo:</strong> " + response.tipo + "</p>";
            html += "<p><strong>Actividad Económica:</strong> " + response.actividad_economica + "</p>";
          } else {
            html += "<p>Error en la respuesta del API para RUC.</p>";
          }
        }

        $("#resultado").html(html);

        // Mostrar botón de guardar si hay datos válidos
        const ok =
          (tipo === "dni" && !!response.document_number) ||
          (tipo === "ruc" && !!response.numero_documento);
        $("#btnGuardarClienteContainer").toggle(ok);

        // Rellenar modal al abrir (se hace al click)
        // Guardamos datos en data-* por si quieres usarlos luego
        $("#btnAbrirModalCliente")
          .data("tipo", tipo)
          .data("response", response);
      },
      error: function (xhr, status, error) {
        Swal.close();
        Swal.fire({
          icon: "error",
          title: "Error",
          text: "Error en la consulta: " + error,
        });
      },
    });
  });

  // ---- Abrir modal y precargar datos de la consulta ----
  $(document).on("click", "#btnAbrirModalCliente", function () {
    const tipo = $(this).data("tipo");
    const response = $(this).data("response");

    // Limpiar formulario modal
    $("#formularioModalCliente")[0].reset();
    $("#modal_id_cliente").val("");
    // Cargar select de documentos (reutiliza tu endpoint que ya usabas)
    // Mostrar el botón para abrir modal
    $("#btnGuardarClienteContainer").show();

    $.post("../ajax/cliente.php?op=selectDocumento", function (r) {
      $("#modal_id_documento").html(r);
      $('#modal_id_documento').selectpicker('refresh');

      // Asignamos valores al modal
      if (tipo === "dni" && response && response.document_number) {
        $("#modal_nombre").val(response.full_name || "");
        $("#modal_id_documento").val("2"); // DNI
        $("#modal_numero_documento").val(response.document_number || "");
        $("#modal_direccion").val("");
        $("#modal_direccion_dni").val("");
      } else if (tipo === "ruc" && response && response.numero_documento) {
        $("#modal_nombre").val(response.razon_social || "");
        $("#modal_id_documento").val("2"); // RUC
        $("#modal_numero_documento").val(response.numero_documento || "");
        $("#modal_direccion").val(response.direccion || "");
        $("#modal_direccion_dni").val(response.direccion || "");
      }

      $('#modal_id_documento').selectpicker('refresh'); // Refrescamos después de asignar valor
    });


    $("#modalCliente").modal("show");
  });

  // ---- Guardar cliente desde modal ----
  $("#formularioModalCliente").on("submit", function (e) {
    e.preventDefault();

    Swal.fire({
      title: "Guardando...",
      text: "Por favor, espere...",
      allowOutsideClick: false,
      showConfirmButton: false,
      didOpen: () => {
        Swal.showLoading();
      },
    });

    $.ajax({
      url: "../ajax/cliente.php?op=guardaryeditar",
      type: "POST",
      data: $(this).serialize(),
      success: function (response) {
        Swal.close();
        Swal.fire("Éxito", response, "success");
        $("#modalCliente").modal("hide");
        $("#btnGuardarClienteContainer").hide();
        $("#resultado").html("");
        $("#consultaForm")[0].reset();
        applyTipoConfig();
      },
      error: function (xhr, status, error) {
        Swal.close();
        Swal.fire("Error", "No se pudo guardar el cliente: " + error, "error");
      },
    });
  });
});

// // ---- Buscar DNI desde el modal ----
// $(document).on("click", "#btnBuscarDniModal", function () {
//   const numero = $("#modal_numero_documento").val().trim();
//   const tipoDoc = $("#modal_id_documento").val(); // Valor del select (1 = DNI, 2 = RUC, según tu backend)

//   // Validamos que sea DNI
//   if (tipoDoc !== "1") {
//     Swal.fire("Atención", "La búsqueda automática solo está disponible para DNI.", "warning");
//     return;
//   }

//   // Validamos longitud de DNI
//   if (numero.length !== 8 || !/^\d+$/.test(numero)) {
//     Swal.fire("Error", "El DNI debe tener exactamente 8 dígitos numéricos.", "error");
//     return;
//   }

//   // Mostrar loader
//   Swal.fire({
//     title: "Consultando...",
//     text: "Por favor, espere...",
//     allowOutsideClick: false,
//     showConfirmButton: false,
//     didOpen: () => {
//       Swal.showLoading();
//     },
//   });

//   // Llamamos a la API
//   $.ajax({
//     url: "../ajax/consulta_api.php?op=query",
//     type: "POST",
//     data: { tipo: "dni", numero: numero },
//     dataType: "json",
//     success: function (response) {
//       Swal.close();
//       $.post("../ajax/cliente.php?op=selectDocumento", function (r) {
//         $("#modal_id_documento").html(r);
//         $('#modal_id_documento').selectpicker('refresh');

//         // Asignamos valores al modal
//         if (response && response.document_number) {
//           $("#modal_nombre").val(response.full_name || "");
//           $("#modal_id_documento").val("2"); // DNI
//           $("#modal_numero_documento").val(response.document_number || "");
//           $("#modal_direccion").val("");
//           $("#modal_direccion_dni").val("");
//         } else {
//           Swal.fire("Error", "No se encontró información para este DNI.", "error");
//         }
//         $('#modal_id_documento').selectpicker('refresh'); // Refrescamos después de asignar valor
//       });
//     },
//     error: function (xhr, status, error) {
//       Swal.close();
//       Swal.fire("Error", "Error en la consulta: " + error, "error");
//     },
//   });
// });
