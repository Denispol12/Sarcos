// archivo: scripts/catalogo.js

let globalItems = []; // variable para guardar los artículos

function init() {
  listar();

  //cargamos los items al celect categoria
  $.post("../ajax/catalogo.php?op=selectCategoria", function (r) {
    $("#id_categoria").html(r);
    $("#id_categoria").selectpicker('refresh');
  });

  //cargamos los items al celect marca
  $.post("../ajax/catalogo.php?op=selectMarca", function (r) {
    $("#id_marca").html(r);
    $("#id_marca").selectpicker('refresh');
  });

  $("#id_categoria").on('change', function () {
    listar(); // llama a listar con la categoría seleccionada
  });
  $("#id_marca").on('change', function () {
    listar(); // llama a listar con la marca seleccionada
  });

  $("#btnLimpiarFiltros").on('click', function () {
    // Ponemos ambos select en 0 (o en vacío)
    $("#id_categoria").val('0');
    $("#id_marca").val('0');
    $("#id_categoria").selectpicker('refresh');
    $("#id_marca").selectpicker('refresh');

    // Llamamos a listar sin filtros
    listar();
  });

  $("#searchInput").on('input', function () {
    filtrarProductos();
  });


  $("#imagenmuestra").hide();
}

// Función para filtrar los productos
function filtrarProductos() {
  const searchTerm = $("#searchInput").val().toLowerCase();
  const productos = $("#catalogo-container").find('.product-col');

  productos.each(function () {
    const nombreProducto = $(this).find('.product-title').text().toLowerCase();
    if (nombreProducto.includes(searchTerm)) {
      $(this).show();
    } else {
      $(this).hide();
    }
  });
}

$(window).scroll(function () {
  if ($(window).scrollTop() > 50) { // Puedes ajustar el valor según tus necesidades
    $('.skin-blue .main-header .navbar .sidebar-toggle').addClass('scrolled');
  } else {
    $('.skin-blue .main-header .navbar .sidebar-toggle').removeClass('scrolled');
  }
});
function listar() {

  let cat = $("#id_categoria").val() || 0;  // 0 => todas
  let mar = $("#id_marca").val() || 0;      // 0 => todas

  $.ajax({
    url: '../ajax/catalogo.php?op=listarFiltros',
    type: 'POST',
    data: { id_categoria: cat, id_marca: mar },
    dataType: 'json',
    success: function (data) {
      // data.aaData es el array con tus artículos
      globalItems = data.aaData || [];

      globalItems.sort(function (a, b) {
        return a[1].toLowerCase().localeCompare(b[1].toLowerCase());
      });

      let html = '';

      // Recorremos cada artículo
      globalItems.forEach(function (item, index) {

        /////////////////////////////////////
        // //item[9] = precio del producto (precio_venta)
        // let price = parseFloat(item[9]);
        // // Item[12] = porcentaje de descuento
        // let increasePercentage = parseFloat(item[12])/100;

        // console.log("descuento",increasePercentage);
        // // Calculamos el precio original
        // let originalPrice = price * (1 + increasePercentage);
        // // Calculamos el porcentaje de descuento necesario para bajar desde el precio original hasta el precio actual
        // let discountPercent = Math.round(((originalPrice - price) / originalPrice) * 100);

        ////////////////////////////////////


        ////////////////////////////////////////////////7
        // item[9] = precio del producto (precio_venta)
        let price = parseFloat(item[9]);
        // Item[12] = porcentaje de descuento
        let increasePercentage = parseFloat(item[12]) / 100;
        // 0.15

        //console.log("descuento", increasePercentage);
        // Calculamos el precio original
        let originalPrice = (price * (1)) / (1 - increasePercentage);
        //60 * (1)/1-0.15 = 60 * 1/0.85 = 60/0.85 = 70.58 = 71

        // Calculamos el porcentaje de descuento necesario para bajar desde el precio original hasta el precio actual
        let discountPercent = Math.round(((originalPrice - price) / originalPrice) * 100);
        ////////////////////////////////////////////////////

        // Si tu backend devuelve la etiqueta <img>, la usamos directamente:
        const imagenHTML = item[6];

        // Si el descuento es mayor a 0, agregamos el span
        let discountHTML = discountPercent > 0
          ? `<span class="product-discount">-${discountPercent}%</span>`
          : `<span class="product-discount" style="visibility: hidden;">-0%</span>`;

        // Definir el color del texto según el stock
        let stockText = item[13].trim();
        let stockColor = stockText.toLowerCase() === "en stock" ? "blue" : "red";

        html += `
          <div class="col-12 col-sm-6 col-md-6 col-lg-3 product-col">
              <div class="product-card">
                  ${discountHTML}
                  <div class="product-card-image">
                      ${imagenHTML}
                  </div>
                  <div class="product-card-body">
                      <div class="product-info-wrapper">
                          <p class="product-brand">${item[2]}</p>
                          <h5 class="product-title">${item[1]}</h5>
                          <p class="product-price">S/ ${price.toFixed(2)}</p>
                          ${discountPercent > 0 ? `<p class="product-price-original">S/ ${originalPrice.toFixed(0)}</p>` : ''}
                          <p class="product-info">Llévatelo ahora</p>
                          <p class="product-info">En cuotas hasta 6 meses!</p>
                          <p class="product-stock" style="color: ${stockColor}; font-weight: bold;">${stockText}</p>
                      </div>
                      <div class="product-buttons">
                          <button class="btn btn-catalogo" onclick="mostrarDetalles(${index})">Mostrar detalles</button>
                      </div>
                      <p class="product-sponsored">Patrocinado</p>
                  </div>
              </div>
          </div>`;
      });
      // <div class="col-12 col-sm-6 col-md-6 col-lg-3 product-col">
      //             <div class="product-card">
      //             <span class="product-discount">-${discountPercent}%</span>
      //               <div class="product-card-image">
      //                 ${imagenHTML}
      //               </div>
      //               <div class="product-card-body">
      //                 <div class="product-info-wrapper">
      //                   <p class="product-brand">${item[2]}</p>
      //                   <h5 class="product-title">${item[1]}</h5>
      //                   <p class="product-price">S/ ${price.toFixed(2)}</p>
      //                   <p class="product-price-original">S/ ${originalPrice.toFixed(0)}</p>
      //                   <p class="product-info">Llevatelo ahora</p>
      //                   <p class="product-info">En cuotas hasta 6 meses!</p>
      //                   <p class="product-stock">${item[12]}</p>
      //                 </div>
      //                 <div class="product-buttons">
      //                   <button class="btn btn-success">Agregar al Carro</button>
      //                   <button class="btn btn-primary" onclick="mostrarDetalles(${index})">Mostrar detalles</button>
      //                 </div>
      //                 <p class="product-sponsored">Patrocinado</p>
      //               </div>

      //             </div>
      //           </div>`;

      // Inyectamos el HTML en el contenedor
      $('#catalogo-container').html(html);
    },
    error: function (err) {
      console.error('Error en listar()', err);
    }
  });
}

function imprimirPromociones() {
  // Usamos la lista global de artículos que ya se mostraron
  const items = globalItems || [];
  if (!items.length) {
    alert("No hay productos para imprimir.");
    return;
  }

  // Construimos tarjetas para la hoja de impresión
  let tarjetasHTML = items.map((item) => {
    // Ajusta los índices según tu respuesta
    let nombre = item[1];         // Nombre
    let marca = item[2];          // Marca
    let precio = parseFloat(item[9]);
    let descripcion = item[7];    // Descripción
    let imagenHTML = item[6];     // Si es <img src="...">

    // Si item[6] es solo la ruta, construye la etiqueta <img>:
    // let imagenHTML = `<img src="${item[6]}" alt="${nombre}">`;

    return `
      <div class="promo-card">
        <div class="promo-image">
          ${imagenHTML}
        </div>
        <div class="promo-content">
          <h3>${nombre}</h3>
          <p class="promo-brand">${marca}</p>
          <p class="promo-price">S/ ${precio.toFixed(2)}</p>
          <p class="promo-desc">${descripcion}</p>
        </div>
      </div>
    `;
  }).join("");

  // Creamos el HTML completo para la ventana de impresión
  let html = `
    <html>
    <head>
      <meta charset="UTF-8"/>
      <title>Promociones</title>
      <style>
        /* Márgenes globales: deja espacio en la parte superior e inferior */
        body {
          margin: 20px;
          padding: 0;
          font-family: Arial, sans-serif;
          background-color: #fff;
          color: #333;
        }

        /* Encabezado con degradado rojo-naranja */
        .promo-header {
          background: linear-gradient(90deg, #f11b1b 60%, #ffa500 40%);
          color: #fff;
          text-align: center;
          padding: 20px 10px;
          position: relative;
          border-radius: 8px;
          margin-bottom: 20px;
        }

        .promo-header h1 {
          margin: 0;
          font-size: 32px;
          text-transform: uppercase;
          letter-spacing: 1px;
        }

        /* Contenedor de todas las tarjetas */
        .promo-container {
          display: flex;
          flex-wrap: wrap;
          justify-content: center;
          gap: 20px;
          /* un fondo clarito, si deseas */
          /* background-color: #fef9f5; */
        }

        /* Tarjeta individual */
        .promo-card {
          width: 280px;
          border: 2px dashed #ffa500;
          border-radius: 8px;
          background-color: #fff;
          padding: 15px;
          position: relative; /* para ubicar la etiqueta de descuento */
          box-shadow: 0 2px 8px rgba(0,0,0,0.1); /* sombra sutil */
        }

        /* Etiqueta de descuento (ej: 25%) en la esquina superior izquierda */
        .promo-discount {
          position: absolute;
          top: 10px;
          left: 10px;
          background-color: #ffa500;
          color: #fff;
          padding: 5px 8px;
          border-radius: 4px;
          font-weight: bold;
          font-size: 14px;
        }

        /* Imagen del producto */
        .promo-image {
          text-align: center;
          margin-bottom: 10px;
          margin-top: 30px; /* deja espacio para la etiqueta de descuento */
        }
        .promo-image img {
          width: 250px;
          height: 300px;
          object-fit: contain;
          border-radius: 4px;
        }

        /* Contenido de la tarjeta */
        .promo-content h3 {
          font-size: 18px;
          margin: 5px 0;
          color: #f11b1b; /* rojo para resaltar */
        }
        .promo-brand {
          font-size: 14px;
          color: #444;
          margin-bottom: 5px;
        }
        .promo-price {
          font-size: 16px;
          font-weight: bold;
          color: #e91e63; /* rosa fuerte */
          margin-bottom: 5px;
        }
        .promo-desc {
          font-size: 13px;
          color: #555;
          margin-bottom: 8px;
        }

        /* Pie de página */
        .promo-footer {
          background: linear-gradient(90deg, #ffa500 60%, #f11b1b 40%);
          color: #fff;
          text-align: center;
          padding: 10px;
          border-radius: 8px;
          margin-top: 20px;
        }
        .promo-footer p {
          margin: 5px 0;
          font-size: 14px;
          font-weight: 500;
        }

        /* Evitar cortes de página en mitad de la tarjeta al imprimir */
        @media print {
          .promo-card {
            page-break-inside: avoid;
          }
        }

      </style>
    </head>
    <body>

      <!-- Sección de tarjetas -->
      <div class="promo-container">
        ${tarjetasHTML}
      </div>

      <!-- Pie de página -->
      <div class="promo-footer">
        <p>Pedidos Online @sarcos</p>
        <p>www.sarcos.pe</p>
      </div>
    </body>
    </html>
  `;

  // Abrir la ventana para imprimir
  let ventanaImpresion = window.open('', '', 'width=1000,height=800');
  ventanaImpresion.document.write(html);
  ventanaImpresion.document.close();
  ventanaImpresion.focus();

  // Imprimir
  ventanaImpresion.print();
  ventanaImpresion.close();
}


// Vinculamos el evento al botón de imprimir
$(document).ready(function () {
  // ... (otras inicializaciones)
  $("#btnImprimirProductos").on("click", function () {
    imprimirProductos();
  });
});


// Función para mostrar el modal con detalles
function mostrarDetalles(index) {
  const item = globalItems[index];
  if (!item) return;


  // Llenamos los campos del modal
  $('#modal-product-title').text(item[1]);           // Nombre
  $('#modal-product-brand').text(item[2]);           // Marca
  $('#modal-product-category').text(item[3]);        // Categoría
  $('#modal-product-model').text(item[4]);           // Modelo
  $('#modal-product-price').text(item[9]);           // Precio venta
  $('#modal-product-stock').text(item[5] + ' unidades'); // Stock numérico
  // $('#modal-product-desc').text(item[7]);            // Descripción
  $('#modal-product-desc').html(item[7].replace(/\n/g, '<br>'));

  $('#modal-product-date').text(item[10]);           // Fecha ingreso
  $('#modal-product-warranty').text(item[11]);       // Garantía

  // Imagen más grande en el modal: inyectamos el mismo HTML <img> que recibimos
  $('#modal-product-image-container').html(item[6]);


  // Mostramos el modal
  $('#modalDetalles').modal('show');
}

// Al cargar el DOM, inicializamos
$(document).ready(function () {
  init();
});
