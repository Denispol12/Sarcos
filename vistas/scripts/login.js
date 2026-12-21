$("#frmAcceso").on('submit', function (e) {
  e.preventDefault();
  var logina = $("#logina").val().trim();
  var clavea = $("#clavea").val().trim();

  $.post("../ajax/usuario.php?op=verificar", { logina: logina, clavea: clavea }, function (data) {
    if (data != "null") {
      window.location.href = "escritorio.php";
    } else {
      // Muestra el mensaje de error en línea y limpia los campos
      $("#errorMessage").removeClass("d-none").html("Usuario o contraseña incorrectos. Por favor, inténtalo de nuevo.").slideDown();
      $("#logina, #clavea").val("");
      $("#logina").focus();
      // Oculta el mensaje después de 3 segundos
      setTimeout(function () {
        $("#errorMessage").slideUp();
      }, 3000);
    }
  });
});