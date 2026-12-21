<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <title>SARCOS | Catálogo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap 3 + Font Awesome (ya usabas) -->
  <link rel="stylesheet" href="../public/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" />

  <!-- Mantener estilos de tu proyecto -->
  <link rel="stylesheet" href="../public/css/AdminLTE.min.css" />
  <link rel="stylesheet" href="../public/css/_all-skins.min.css" />
  <link rel="stylesheet" href="../public/css/bootstrap-select.min.css" />
  <link rel="stylesheet" href="../public/css/catalogo.css" />
  <link rel="stylesheet" href="../public/css/catalogo_publico.css" />

  <style>
    :root {
      --yellow: #ffd400;
      --yellow-dark: #f0bd00;
      --black: #111;
      --container-max: 1180px;
      --accent: #e74c3c;
      /* color principal (rojizo) */
      --accent-2: #f39c12;
      /* color secundario (anaranjado) */
    }

    /* --- Ajuste para header fijo: evita que tape el contenido --- */
    body {
      background: #f3f5f9;
      font-family: "Nunito", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      padding-top: 60px;
      /* ajusta si quieres más/menos espacio entre header y contenido */
    }

    .content-wrapper {
      margin-left: 0 !important;
      padding: 0;
    }

    /* Top promo banner (carrusel) */
    .top-promo {
      background: #0b0b0b;
      /* un negro más profundo para contraste */
      color: #fff;
      padding: 6px 0;
      font-weight: 600;
      font-size: 14px;
    }

    .promo-carousel {
      text-align: center;
      margin: 0 auto;
      padding: 0 14px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* El carrusel debe ocupar todo el ancho del contenedor */
    #promoCarousel {
      width: 100%;
      margin: 0 auto;
      overflow: hidden;
      /* Evita línea blanca en móvil */
    }

    /* Cada slide se centra sin usar flex en .item */
    #promoCarousel .item {
      text-align: center;
    }

    /* Texto dentro del slide */
    .promo-item {
      padding: 10px 15px;
      font-size: 16px;
      color: #000000ff;
      background: transparent;
      font-weight: 600;
      white-space: normal;
      /* Ajusta en móvil */
      max-width: 100%;
    }


    /* === HEADER principal (ahora FIJO y con gradiente rojizo/anaranjado) === */
    /* REEMPLAZAR .site-header existente por esta */
    .site-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1050;
      height: 60px;
      /* ajusta si quieres más alto */
      background: linear-gradient(135deg, #e74c3c 0%, #f39c12 100%);
      border-bottom: 1px solid rgba(0, 0, 0, 0.06);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12), 0 1px 2px rgba(0, 0, 0, 0.24);
      padding: 0 15px;
    }

    .site-header .inner {
      max-width: var(--container-max);
      width: 100%;
      display: flex;
      align-items: center;
      gap: 12px;
      justify-content: space-between;
      padding: 0 8px;
    }


    .site-header .inner {
      max-width: var(--container-max);
      margin: 0 auto;
      padding: 12px 14px;
      display: flex;
      align-items: center;
      gap: 12px;
      justify-content: space-between;
    }

    /* left (burger + logo) */
    .left-block {
      display: flex;
      align-items: center;
      gap: 12px;
      min-width: 0;
    }

    .burger-btn {
      background: rgba(255, 255, 255, 0.12);
      border-radius: 8px;
      border: none;
      padding: 8px 10px;
      display: flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
      color: #fff;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: inherit;
    }

    .logo-mini img {
      width: 44px;
      height: 44px;
      display: block;
    }

    .logo-lg img {
      height: 54px;
      display: block;
    }

    /* center (search) */
    .center-block {
      flex: 1;
      display: flex;
      justify-content: center;
    }

    .search-box {
      width: 60%;
      max-width: 780px;
      min-width: 240px;
      position: relative;
    }

    .search-input {
      width: 100%;
      padding: 12px 52px 12px 16px;
      border-radius: 40px;
      border: none;
      font-size: 15px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .search-btn {
      position: absolute;
      right: 6px;
      top: 50%;
      transform: translateY(-50%);
      width: 44px;
      height: 44px;
      border-radius: 50%;
      border: none;
      background: rgba(255, 255, 255, 0.94);
      color: var(--accent);
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
    }

    /* right icons */
    .right-block {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .icon-link {
      color: #fff;
      text-decoration: none;
      display: flex;
      gap: 8px;
      align-items: center;
      font-size: 14px;
    }

    .icon-label {
      display: none;
    }

    .cart-badge {
      position: relative;
    }

    .cart-badge .badge {
      position: absolute;
      top: -8px;
      right: -12px;
      background: #111;
      color: #fff;
      border-radius: 50%;
      padding: 3px 7px;
      font-size: 12px;
    }

    /* mega menu (desktop) */
    .mega-menu {
      position: absolute;
      left: 0;
      right: 0;
      top: 100%;
      display: none;
      background: #fff;
      padding: 20px 0;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
      border-top: 6px solid var(--yellow);
      z-index: 1049;
    }

    .mega-menu .container {
      max-width: var(--container-max);
      margin: 0 auto;
      display: flex;
      gap: 20px;
      padding: 0 14px;
    }

    .mega-col {
      flex: 1 1 220px;
    }

    .mega-col h4 {
      margin: 0 0 10px;
      font-weight: 700;
      font-size: 15px;
    }

    .mega-col ul {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .mega-col li {
      padding: 10px 0;
      border-bottom: 1px dashed rgba(0, 0, 0, 0.04);
      cursor: pointer;
      color: #333;
    }

    /* Offcanvas / Filters panel (mobile & desktop) */
    .offcanvas {
      position: fixed;
      top: 0;
      left: -320px;
      width: 320px;
      height: 100vh;
      background: #fff;
      box-shadow: 6px 0 30px rgba(0, 0, 0, 0.24);
      z-index: 1060;
      transition: left .28s ease;
      overflow-y: auto;
      padding: 18px;
    }

    .offcanvas.show {
      left: 0;
    }

    .offcanvas .close-off {
      position: absolute;
      right: 10px;
      top: 10px;
      border: none;
      background: transparent;
      font-size: 18px;
    }

    /* small helpers */
    .filter-section {
      margin-bottom: 16px;
    }

    .filter-section h5 {
      margin: 4px 0 10px;
      font-size: 14px;
      font-weight: 700;
    }

    .btn-ghost {
      background: transparent;
      border: 1px solid rgba(0, 0, 0, 0.06);
      padding: 8px 12px;
      border-radius: 8px;
    }

    /* banner black under header: small promo */
    .promo-strip {
      background: #0b0b0b;
      color: #fff;
      padding: 8px 0;
      font-weight: 600;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
    }

    .promo-inner {
      max-width: var(--container-max);
      margin: 0 auto;
      padding: 0 14px;
      display: flex;
      align-items: center;
      gap: 12px;
      justify-content: center;
    }

    /* container cards area */
    .catalog-area {
      max-width: var(--container-max);
      margin: 18px auto;
      padding: 0 14px;
    }

    /* modal tweaks */
    .custom-modal .modal-content {
      border-radius: 12px;
      box-shadow: 0 18px 60px rgba(0, 0, 0, 0.28);
    }

    html,
    body {
      overflow-x: hidden;
    }

    /* Carrusel sin desbordamiento */
    #promoCarousel,
    #promoCarousel .carousel-inner {
      max-width: 100%;
      overflow: hidden;
    }

    /* Cada slide ocupa el 100% y no más */
    #promoCarousel .carousel-inner>.item {
      float: left;
      /* Mantiene comportamiento de Bootstrap */
      width: 100%;
      /* Evita que el texto expanda el ancho */
      margin: 0;
      padding: 0;
    }

    /* Contenido centrado dentro del slide */
    .promo-item {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
      text-align: center;
      padding: 10px;
      box-sizing: border-box;
      font-size: 14px;
      white-space: normal;
      /* Permite que el texto se divida */
    }

    /* Ajuste responsive */
    @media (max-width: 480px) {
      .promo-item {
        font-size: 13px;
        padding: 8px;
      }
    }


    /* responsive tweaks */
    @media (max-width: 992px) {
      .search-box {
        width: 72%;
      }

      .logo .logo-lg {
        display: none;
      }

      .logo .logo-mini {
        display: block;
      }

      .icon-label {
        display: none;
      }
    }

    @media (max-width: 768px) {
      .inner {
        padding: 10px 12px;
      }

      .search-box {
        width: 100%;
      }

      .center-block {
        order: 3;
        width: 100%;
        /* margin-top: 10px; */
      }

      .right-block {
        order: 2;
      }

      .left-block {
        order: 1;
      }

      .offcanvas {
        width: 90%;
        left: -100%;
      }

      /* compensa el header fijo en móviles (si el header crece) */
      body {
        padding-top: 60px;
      }
    }
  </style>
</head>

<body>

  <!-- Top promo carousel -->
  
  <div id="promoCarousel" class="carousel slide" data-ride="carousel">
    <div class="carousel-inner" role="listbox">
      <div class="item active">
        <div class="promo-item"><i class="fa fa-truck" style="color:red;"></i> Retiro gratis en todo el Perú</div>
      </div>
      <div class="item">
        <div class="promo-item"><i class="fa fa-credit-card" style="color:red;"></i> Hasta 12 meses sin intereses con tarjetas seleccionadas</div>
      </div>
      <div class="item">
        <div class="promo-item"><i class="fa fa-tag" style="color:red;"></i> Descuentos exclusivos online</div>
      </div>
    </div>
  </div>

  <!-- Header -->
  <header class="site-header" role="banner">
    <div class="inner">
      <div class="left-block">
        <!-- Botón burger (abre offcanvas filtros / categorías) -->
        <button id="btnBurger" class="burger-btn" aria-label="Abrir filtros">
          <i class="fa fa-bars" style="font-size:18px;color:#fff;"></i>
        </button>

        <!-- Logo -->
        <a href="escritorio.php" class="logo" aria-label="Sarcos - Inicio">
          <span class="logo-mini"><img src="../../files/logo/logo.png" alt="Sarcos mini"></span>
          <span class="logo-lg"><img src="../../files/logo/sarcos.png" alt="Sarcos"></span>
        </a>
      </div>

      <div class="center-block">
        <div class="catalog-filters">

          <input type="text" id="searchInput" class="form-control" placeholder="Buscar productos...">

          <!-- <select id="id_categoria" class="form-control selectpicker" data-live-search="true" title="Categoría"></select>
          <select id="id_marca" class="form-control selectpicker" data-live-search="true" title="Marca"></select>
          <button class="btn-clear-filters" id="btnLimpiarFiltros">Limpiar Filtros</button> -->

        </div>
      </div>

      <div class="right-block">
        <a class="icon-link" href="#" title="Sigue tu pedido"><i class="fa fa-truck"></i><span class="icon-label">Sigue tu pedido</span></a>
        <a class="icon-link" href="#" title="Mi cuenta"><i class="fa fa-user"></i><span class="icon-label">Mi cuenta</span></a>
        <a class="icon-link cart-badge" href="#" title="Carrito"><i class="fa fa-shopping-cart"></i><span class="badge">2</span></a>
      </div>
    </div>



    <!-- Mega menu (desktop) -->
    <div id="megaMenu" class="mega-menu" aria-hidden="true">
      <div class="container">
        <div class="mega-col">
          <h4>Categorías</h4>
          <ul>
            <li>Electrónica</li>
            <li>Celulares</li>
            <li>Televisores</li>
            <li>Audio</li>
            <li>Computo</li>
          </ul>
        </div>
        <div class="mega-col">
          <h4>Hogar</h4>
          <ul>
            <li>Electrodomésticos</li>
            <li>Muebles</li>
            <li>Decoración</li>
          </ul>
        </div>
        <div class="mega-col promo">
          <h4>Promoción</h4>
          <div class="promo-card">
            <img src="../../files/fondo/fondo_login.jpg" alt="Promo" style="width:140px;height:90px;object-fit:cover;border-radius:6px">
            <div style="padding-left:8px"><strong>Hasta 12 cuotas</strong><br><small>En productos seleccionados</small></div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Offcanvas filters (sidebar) -->
  <aside id="offcanvasFilters" class="offcanvas" aria-hidden="true">
    <button class="close-off" id="closeOff"><i class="fa fa-times"></i></button>
    <h4>Filtros</h4>

    <div class="filter-section">
      <h5>Categorías</h5>
      <select id="id_categoria" class="form-control selectpicker" data-live-search="true" title="Selecciona categoría"></select>
    </div>

    <div class="filter-section">
      <h5>Marca</h5>
      <select id="id_marca" class="form-control selectpicker" data-live-search="true" title="Selecciona marca"></select>
    </div>

    <div class="filter-section">
      <h5>Precio</h5>
      <input type="number" id="precio_min" class="form-control" placeholder="Mín" />
      <input type="number" id="precio_max" class="form-control" placeholder="Máx" style="margin-top:8px;" />
    </div>

    <div class="filter-section">
      <h5>Opciones</h5>
      <div><label><input type="checkbox" id="only_stock"> Solo con stock</label></div>
      <div><label><input type="checkbox" id="solo_oferta"> Solo ofertas</label></div>
    </div>

    <div style="display:flex; gap:8px; margin-top:14px;">
      <button id="applyFilters" class="btn btn-primary" style="flex:1">Aplicar</button>
      <button id="clearFilters" class="btn btn-ghost" style="flex:1">Limpiar</button>
    </div>
  </aside>

  <section>
    <!-- Main products area -->
    <div class="box-body">
      <div class="row" id="catalogo-container">
        <!-- Las tarjetas se inyectarán por JavaScript -->
      </div>
    </div>
  </section>



  <div class="modal fade custom-modal" id="modalDetalles" tabindex="-1" aria-labelledby="modalDetallesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"><!-- modal-lg para mayor tamaño -->
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modal-product-title">Detalles del Producto</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <!-- Estructura en 2 columnas: izquierda la imagen, derecha los datos -->
        <div class="modal-body">
          <div class="row align-items-center">
            <!-- Columna Izquierda: Imagen -->
            <div class="col-md-5 d-flex align-items-center justify-content-center" id="modal-product-image-container">
              <!-- Aquí inyectamos la imagen con JS -->
            </div>

            <!-- Columna Derecha: Detalles -->
            <div class="col-md-7">
              <p><strong>Marca:</strong> <span id="modal-product-brand"></span></p>
              <p><strong>Categoría:</strong> <span id="modal-product-category"></span></p>
              <p><strong>Modelo:</strong> <span id="modal-product-model"></span></p>
              <p><strong>Precio:</strong> S/ <span id="modal-product-price"></span></p>
              <p><strong>Stock:</strong> <span id="modal-product-stock"></span></p>
              <p><strong>Descripción:</strong> <span id="modal-product-desc"></span></p>
              <p><strong>Fecha de ingreso:</strong> <span id="modal-product-date"></span></p>
              <p><strong>Garantía de fábrica:</strong> <span id="modal-product-warranty"></span></p>
            </div>
          </div>
        </div>
        <!-- Botón Cerrar -->
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery + Bootstrap JS (mantener si ya están incluidos por footer, pero para prueba incluimos CDN) -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="../public/js/bootstrap.min.js"></script>
  <script src="../public/js/bootstrap-select.min.js"></script>

  <!-- Scripts: búsqueda, offcanvas y mega menu -->
  <script>
    // debounce
    function debounce(fn, wait) {
      let t;
      return function() {
        clearTimeout(t);
        t = setTimeout(() => fn.apply(this, arguments), wait);
      };
    }

    $(function() {
      // init selectpicker if available
      if ($.fn.selectpicker) {
        $('#id_categoria').selectpicker();
        $('#id_marca').selectpicker();
      }

      // promo carousel (Bootstrap)
      $('#promoCarousel').carousel({
        interval: 4500
      });

      // Mega menu toggle (desktop: hover opens, click toggles)
      const $mega = $('#megaMenu');
      $('.center-block').hover(function() {
        // don't auto open - keep manual; uncomment to open on hover:
        // $mega.slideDown(180);
      });

      // Search handlers
      const onSearch = debounce(function() {
        const q = $('#catalogSearch').val().trim();
        // Llama a tu función para filtrar las tarjetas, por ejemplo:
        // cargarProductos({ search: q, categoria: $('#id_categoria').val(), marca: $('#id_marca').val() });
        console.log('Buscar', q);
      }, 400);

      $('#catalogSearch').on('input', onSearch);
      $('#searchBtn').on('click', onSearch);

      // Offcanvas filters
      const $off = $('#offcanvasFilters');
      $('#btnBurger').on('click', function() {
        $off.addClass('show').attr('aria-hidden', 'false');
      });
      $('#closeOff, #clearFilters').on('click', function() {
        $off.removeClass('show').attr('aria-hidden', 'true');
        // clear inputs if clearFilters
        if (this.id === 'clearFilters') {
          $('#id_categoria').val('').selectpicker && $('#id_categoria').selectpicker('refresh');
          $('#id_marca').val('').selectpicker && $('#id_marca').selectpicker('refresh');
          $('#precio_min,#precio_max').val('');
          $('#only_stock,#solo_oferta').prop('checked', false);
        }
      });

      // apply filters
      $('#applyFilters').on('click', function() {
        // leer filtros y ejecutar recarga
        const filtro = {
          categoria: $('#id_categoria').val(),
          marca: $('#id_marca').val(),
          min: $('#precio_min').val(),
          max: $('#precio_max').val(),
          stock: $('#only_stock').is(':checked'),
          oferta: $('#solo_oferta').is(':checked')
        };
        console.log('Aplicar filtros', filtro);
        $off.removeClass('show');
        // cargarProductos(filtro);
      });

      // Click fuera offcanvas lo cierra
      $(document).on('click', function(e) {
        if (!$(e.target).closest('#offcanvasFilters, #btnBurger').length) {
          $off.removeClass('show');
        }
      });
    });
  </script>

  <!-- Tu script de carga de productos -->
  <script src="scripts/catalogo_publico.js"></script>
</body>

</html>