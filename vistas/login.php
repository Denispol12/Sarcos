<?php
session_start();

if (isset($_SESSION['nombre'])) {
  header("Location: escritorio.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sistema SARCO | Login</title>
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
  <link rel="icon" href="../files/logo/logo.ico" type="image/x-icon">

  <style>
    body {
      font-family: 'Roboto', sans-serif;
      margin: 0;
      padding: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      /* Fondo degradado en tonos rojos */
      background: url('../../public/img/fondo_login.jpg') no-repeat center center fixed;
      position: relative;
      background-size: cover;


    }
    .login-box {
      background: rgba(255, 255, 255, 0.6);
      padding: 60px 50px;
      border-radius: 15px;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
      width: 100%;
      max-width: 400px;
      position: relative;
      animation: fadeIn 0.8s ease-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .login-logo img {
      max-width: 200px;
      margin-bottom: 20px;
      object-fit: contain;
    }
    .welcome-text {
      font-size: 1rem;
      color: #777;
      margin-bottom: 25px;
    }
    .input-group-text {
      background-color: #e74c3c;
      color: #fff;
      border: none;
    }
    .form-control {
      border: 1px solid #ccc;
      transition: all 0.3s ease;
    }
    .form-control:focus {
      border-color: #f39c12;
      box-shadow: 0 0 5px rgba(243, 156, 18, 0.5);
    }
    .btn-primary {
      background-color: #e74c3c;
      border: none;
      transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #f39c12;
    }
    /* Mensaje de error en línea */
    .alert-inline {
      display: none;
      margin-bottom: 15px;
      background: #e74c3c;
      color: #fff;
    }
    /* Media Query para dispositivos móviles: cambia la imagen de fondo */
    @media (max-width: 768px) {
      body {
        background: url('../../public/img/fondo-mobile.jpg') no-repeat center center fixed;
        background-size: cover;
      }
      body::before {
        background: inherit;
      }
    }
    @media (max-width: 576px) {
      .login-box {
        padding: 40px 30px;
        margin: 20px;
      }
      .login-logo img {
        max-width: 200px;
      }
    }

  </style>
</head>
<body>
  <div class="login-box text-center">
    <div class="login-logo">
      <img src="../files/logo/sarcos.png" alt="Sistema SARCO">
    </div>
    <p class="welcome-text">Bienvenido a SARCO'S</p>
    <!-- Mensaje de error en línea -->
    <div id="errorMessage" class="alert alert-danger alert-inline"></div>
    <form id="frmAcceso" method="post">
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="fa fa-user"></i></span>
          <input type="text" id="logina" name="logina" class="form-control" placeholder="Usuario" required>
        </div>
      </div>
      <div class="mb-3">
        <div class="input-group">
          <span class="input-group-text"><i class="fa fa-key"></i></span>
          <input type="password" id="clavea" name="clavea" class="form-control" placeholder="Contraseña" required>
        </div>
      </div>
      <div class="d-grid">
        <button type="submit" class="btn btn-primary btn-block">Ingresar</button>
      </div>
    </form>
  </div>
  <!-- jQuery -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <!-- Bootstrap 5 JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="scripts/login.js"></script>
</body>
</html>
