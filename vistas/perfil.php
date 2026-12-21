    <?php
    //activamos almacenamiento en el buffer
    ob_start();
    session_start();
    if (!isset($_SESSION['nombre'])) {
        header("Location: login.php");
    } else {

        require 'header.php';
        if ($_SESSION['escritorio'] == 1) {
            $id_usuario = $_SESSION['id_usuario'];
            // $imagen = $_SESSION['imagen'];
            // $nombre = $_SESSION['nombre'];
            $cargo = $_SESSION['cargo'] ?? 'Usuario';

            $sql = "SELECT id_cargo, imagen, fondo, nombre FROM usuario WHERE id_usuario = '$id_usuario' LIMIT 1";
            $result = $conexion->query($sql);

            // Asignar valores de la sesión
            // $nombre_usuario = isset($_SESSION['nombre']) ? $_SESSION['nombre'] : "Usuario Desconocido";
            // $imagen_usuario = (isset($_SESSION['imagen']) && !empty($_SESSION['imagen'])) ? $_SESSION['imagen'] : "default.png";
            if ($result && $row = $result->fetch_assoc()) {
                $nombre = $row['nombre'];
                $imagen = $row['imagen'];
                $fondo = $row['fondo'];
            }

    ?>
            <!DOCTYPE html>
            <html lang="es">

            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <style>
                    * {
                        box-sizing: border-box;
                    }

                    .content-wrapper {
                        font-family: 'Nunito', sans-serif;
                        background-color: #f4f6f9;
                        min-height: 100vh;
                        padding: 0;
                    }

                    .profile-container {
                        max-width: 1200px;
                        margin: 0 auto;
                        background: white;
                        border-radius: 15px;
                        overflow: hidden;
                        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
                    }

                    .profile-header {
                        /* background: url('../files/fondo/fondo_login.jpg') no-repeat center center; */
                        background-size: cover;
                        /* Ajusta la imagen al tamaño del contenedor */
                        padding: 40px;
                        position: relative;
                        height: 280px;
                        border-radius: 15px;
                    }


                    .profile-header::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: 0;
                        right: 0;
                        bottom: 0;
                        background: url('data:image/svg+xml,%3Csvg width="40" height="40" viewBox="0 0 40 40" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Cpath d="M0 40L40 0H20L0 20M40 40V20L20 40"/%3E%3C/g%3E%3C/svg%3E');
                    }

                    .profile-info-container {
                        display: flex;
                        align-items: center;
                        gap: 30px;
                        position: relative;
                        z-index: 1;
                        margin-top: 30px;
                    }

                    .profile-image-wrapper {
                        position: relative;
                        flex-shrink: 0;
                    }

                    .profile-image-container {
                        position: relative;
                        width: 180px;
                        height: 180px;
                        background: white;
                        border-radius: 50%;
                        padding: 8px;
                        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
                    }

                    .profile-image {
                        width: 100%;
                        height: 100%;
                        border-radius: 50%;
                        object-fit: cover;
                        background: #f0f0f0;
                    }

                    .edit-image-btn {
                        position: absolute;
                        bottom: 10px;
                        right: 10px;
                        background: #0ee3ffff;
                        border: none;
                        border-radius: 50%;
                        width: 45px;
                        height: 45px;
                        color: white;
                        cursor: pointer;
                        box-shadow: 0 4px 15px rgba(255, 107, 107, 0.4);
                        transition: all 0.3s ease;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-size: 18px;
                    }

                    .edit-image-btn:hover {
                        transform: scale(1.1);
                        box-shadow: 0 6px 20px rgba(255, 107, 107, 0.5);
                    }

                    .profile-details {
                        background: #0000007e;
                        border-radius: 15px;
                        flex-grow: 1;
                        color: white;
                        padding: 10px;
                    }

                    .profile-name {
                        font-size: 32px;
                        font-weight: 700;
                        margin: 0 0 5px 0;
                        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
                    }

                    .profile-role {
                        font-size: 18px;
                        opacity: 0.9;
                        font-weight: 400;
                    }

                    .profile-stats {
                        display: flex;
                        gap: 40px;
                        margin-top: 20px;
                    }

                    .stat-item {
                        text-align: center;
                    }

                    .stat-value {
                        font-size: 24px;
                        font-weight: 700;
                    }

                    .stat-label {
                        font-size: 14px;
                        opacity: 0.8;
                    }

                    .profile-body {
                        padding: 40px;
                    }

                    .section-title {
                        font-size: 24px;
                        font-weight: 600;
                        color: #333;
                        margin-bottom: 30px;
                        position: relative;
                        padding-bottom: 10px;
                    }

                    .section-title::after {
                        content: '';
                        position: absolute;
                        bottom: 0;
                        left: 0;
                        width: 60px;
                        height: 3px;
                        background: linear-gradient(135deg, #E74C3C 0%, #f39c12 100%);
                        border-radius: 2px;
                    }

                    .form-grid {
                        display: grid;
                        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                        gap: 25px;
                        margin-bottom: 30px;
                    }

                    .form-group {
                        position: relative;
                    }

                    .form-group label {
                        display: block;
                        font-weight: 600;
                        color: #555;
                        margin-bottom: 8px;
                        font-size: 14px;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                    }

                    .form-control {
                        width: 100%;
                        padding: 12px 15px;
                        border: 2px solid #e0e0e0;
                        border-radius: 8px;
                        font-size: 16px;
                        font-family: 'Nunito', sans-serif;
                        transition: all 0.3s ease;
                        background: #fafafa;
                    }

                    .form-control:focus {
                        outline: none;
                        border-color: #667eea;
                        background: white;
                        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
                    }

                    .form-control[type="file"] {
                        padding: 10px;
                        background: white;
                    }

                    .image-preview {
                        margin-top: 15px;
                        border-radius: 8px;
                        overflow: hidden;
                        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
                        max-width: 200px;
                        display: none;
                    }

                    .image-preview img {
                        width: 100%;
                        height: auto;
                        display: block;
                    }

                    .button-group {
                        display: flex;
                        gap: 15px;
                        margin-top: 40px;
                        padding-top: 30px;
                        border-top: 1px solid #e0e0e0;
                    }

                    .btn {
                        padding: 12px 30px;
                        border: none;
                        border-radius: 8px;
                        font-size: 16px;
                        font-weight: 600;
                        cursor: pointer;
                        transition: all 0.3s ease;
                        font-family: 'Nunito', sans-serif;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                        text-decoration: none;
                    }

                    .btn-primary {
                        background: linear-gradient(135deg, #E74C3C 0%, #f39c12 100%);
                        color: white;
                        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
                    }

                    .btn-primary:hover {
                        transform: translateY(-2px);
                        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
                    }

                    .btn-secondary {
                        background: #f0f0f0;
                        color: #666;
                    }

                    .btn-secondary:hover {
                        background: #e0e0e0;
                        color: #333;
                    }

                    .form-section {
                        background: #f8f9fa;
                        padding: 30px;
                        border-radius: 12px;
                        margin-bottom: 30px;
                    }

                    .info-badge {
                        display: inline-block;
                        padding: 5px 15px;
                        background: rgba(102, 126, 234, 0.1);
                        color: #667eea;
                        border-radius: 20px;
                        font-size: 14px;
                        font-weight: 600;
                        margin-left: 10px;
                    }

                    /* ----- FIX RESPONSIVE PROFILE (mobile first) ----- */
                    @media (max-width: 768px) {

                        /* header: altura automática y padding reducido para que no cubra contenido */
                        .profile-header {
                            height: auto !important;
                            padding: 18px 12px !important;
                            border-radius: 12px;
                            margin-bottom: 12px;
                            /* separa el header del body */
                        }

                        /* apilar y centrar la info dentro del header */
                        .profile-info-container {
                            display: flex !important;
                            flex-direction: column !important;
                            align-items: center !important;
                            justify-content: flex-start;
                            gap: 12px;
                            margin-top: 8px;
                            text-align: center;
                            padding-bottom: 8px;
                        }

                        /* foto: más pequeña y sin overflow que pueda cortar la sombra */
                        .profile-image-container {
                            width: 120px !important;
                            height: 120px !important;
                            padding: 6px !important;
                            background: white;
                        }

                        .profile-image {
                            width: 100%;
                            height: 100%;
                            object-fit: cover;
                        }

                        /* el bloque de detalles pasa a ocupar todo el ancho dentro del header,
     pero sin superponer el contenido del body */
                        .profile-details {
                            width: calc(100% - 24px) !important;
                            /* dejar un pequeño margen */
                            margin: 0 auto;
                            padding: 12px 14px;
                            border-radius: 10px;
                            background: rgba(0, 0, 0, 0.6);
                            color: #fff;
                            box-sizing: border-box;
                            position: relative;
                            z-index: 2;
                        }

                        /* estadísticas: intentar en una fila con wrap; si no alcanza, se apilan */
                        .profile-stats {
                            display: flex !important;
                            flex-direction: row !important;
                            flex-wrap: wrap !important;
                            gap: 10px !important;
                            justify-content: center !important;
                            margin-top: 12px !important;
                        }

                        .stat-item {
                            min-width: 80px;
                            max-width: 120px;
                            flex: 1 1 80px;
                            text-align: center;
                            background: transparent;
                        }

                        .stat-value {
                            font-size: 20px;
                        }

                        .stat-label {
                            font-size: 12px;
                            opacity: .9;
                        }

                        /* botones (foto/fondo) no se enciman ni salen del contenedor */
                        .profile-image-wrapper {
                            position: relative;
                            display: inline-block;
                        }

                        .profile-image-wrapper .edit-image-btn {
                            bottom: 6px !important;
                            right: 6px !important;
                            width: 38px !important;
                            height: 38px !important;
                            font-size: 14px !important;
                        }

                        /* botón cambiar fondo: lo ponemos en esquina superior derecha del header y visible */
                        #btnEditarFondo {
                            position: absolute !important;
                            top: 10px !important;
                            right: 10px !important;
                            bottom: auto !important;
                            transform: none !important;
                            z-index: 3 !important;
                            width: 38px !important;
                            height: 38px !important;
                        }

                        /* body: que quede digestible debajo del header */
                        .profile-body {
                            padding: 20px !important;
                            margin-top: 0;
                        }

                        /* formularios y botones: ocupen 100% ancho y no se escondan por el header */
                        .form-grid {
                            grid-template-columns: 1fr !important;
                            gap: 16px !important;
                        }

                        .btn {
                            width: 100%;
                        }

                        /* evitar que el contenedor principal oculte sombras con overflow */
                        .profile-container {
                            overflow: visible;
                        }

                        /* pequeño ajuste tipográfico */
                        .profile-name {
                            font-size: 22px !important;
                            margin-bottom: 4px;
                        }

                        .profile-role {
                            font-size: 14px !important;
                            margin-bottom: 8px;
                        }
                    }
                </style>
            </head>

            <body>
                <div class="content-wrapper">
                    <div class="content-header">
                        <h1 class="page-header">
                    </div>
                    <div class="profile-container">
                        <section class="content-header">
                            <!-- Header del perfil -->
                            <div id="fondo-img" class="profile-header" style="background: url('../files/fondo/<?php echo htmlspecialchars($fondo ?: 'fondo_login.jpg', ENT_QUOTES); ?>'), url('../files/fondo/fondo_login.jpg') no-repeat center center; 
                            background-position: center center; background-size: cover;  padding: 40px; position: relative; height: 280px; border-radius: 15px;">
                                <div class="profile-info-container">
                                    <div class="profile-image-wrapper">
                                        <div class="profile-image-container" style="position: relative; display: inline-block;">
                                            <img id="preview-img"
                                                src="<?php echo $imagen ? '../files/usuarios/' . $imagen : '../files/usuarios/default.png'; ?>"
                                                class="profile-image"
                                                alt="Foto de perfil">

                                            <!-- Botón de cámara superpuesto -->
                                            <button class="edit-image-btn" id="btnEditarImagen" title="Cambiar foto"
                                                style="position: absolute;
                                                        bottom: 10px;
                                                        right: 10px;
                                                        background-color: rgba(0, 0, 0, 0.98);
                                                        border: none;
                                                        border-radius: 50%;
                                                        width: 40px;
                                                        height: 40px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        cursor: pointer;">
                                                <i class="fas fa-camera" style="color: white; font-size: 18px;"></i>
                                            </button>
                                        </div>

                                        <!-- Input oculto para seleccionar imagen -->
                                        <!-- <input type="file" id="file-input" name="imagen" accept="image/*" style="display:none;"> -->
                                    </div>



                                    <div class="profile-details">
                                        <h1 class="profile-name"><?php echo $nombre; ?></h1>
                                        <p class="profile-role"><?php echo $cargo; ?></p>

                                        <div class="profile-stats">
                                            <div class="stat-item">
                                                <div class="stat-value">28</div>
                                                <div class="stat-label">Proyectos</div>
                                            </div>
                                            <div class="stat-item">
                                                <div class="stat-value">142</div>
                                                <div class="stat-label">Tareas</div>
                                            </div>
                                            <div class="stat-item">
                                                <div class="stat-value">4.8</div>
                                                <div class="stat-label">Calificación</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="edit-image-btn" id="btnEditarFondo" title="Cambiar fondo"
                                    style="position: absolute;
                                                        bottom: 10px;
                                                        right: 10px;
                                                        background-color: rgba(0, 0, 0, 0.98);
                                                        border: none;
                                                        border-radius: 50%;
                                                        width: 40px;
                                                        height: 40px;
                                                        display: flex;
                                                        align-items: center;
                                                        justify-content: center;
                                                        cursor: pointer;">
                                    <i class="fas fa-camera" style="color: white; font-size: 18px;"></i>
                                </button>
                            </div>

                            <!-- Cuerpo del perfil -->
                            <div class="profile-body">
                                <form action="" name="formulario" id="formulario" method="POST" enctype="multipart/form-data">
                                    <input type="hidden" name="id_usuario" id="id_usuario" value="<?php echo $id_usuario; ?>">
                                    <input type="file" id="file-input" name="imagen" accept="image/*" style="display:none;">
                                    <input type="file" id="file-fondo" name="fondo" accept="image/*" style="display:none;">


                                    <h2 class="section-title">Información Personal</h2>

                                    <div class="form-section">
                                        <div class="form-grid">
                                            <div class="form-group">
                                                <label for="nombre">Nombre Completo <span style="color: #ff6b6b;">*</span></label>
                                                <input class="form-control"
                                                    type="text"
                                                    name="nombre"
                                                    id="nombre"
                                                    maxlength="100"
                                                    placeholder="Ingrese su nombre completo"
                                                    required>
                                            </div>

                                            <div class="form-group">
                                                <label for="email">Correo Electrónico</label>
                                                <input class="form-control"
                                                    type="email"
                                                    name="email"
                                                    id="email"
                                                    maxlength="70"
                                                    placeholder="correo@ejemplo.com">
                                            </div>

                                            <div class="form-group">
                                                <label for="telefono">Teléfono</label>
                                                <input class="form-control"
                                                    type="tel"
                                                    name="telefono"
                                                    id="telefono"
                                                    maxlength="20"
                                                    placeholder="+51 999 999 999">
                                            </div>

                                            <div class="form-group">
                                                <label for="direccion">Dirección</label>
                                                <input class="form-control"
                                                    type="text"
                                                    name="direccion"
                                                    id="direccion"
                                                    maxlength="70"
                                                    placeholder="Av. Principal 123">
                                            </div>
                                        </div>
                                    </div>

                                    <h2 class="section-title">Información de la Cuenta</h2>

                                    <div class="form-section">
                                        <div class="form-grid">
                                            <div class="form-group">
                                                <label for="login">Usuario <span style="color: #ff6b6b;">*</span></label>
                                                <input type="hidden" name="imagenactual" id="imagenactual">
                                                <input type="hidden" name="fondoactual" id="fondoactual">
                                                <input class="form-control"
                                                    type="text"
                                                    name="login"
                                                    id="login"
                                                    maxlength="20"
                                                    placeholder="Nombre de usuario"
                                                    required>
                                            </div>

                                            <div class="form-group">
                                                <label for="">Nueva Contraseña *</label>
                                                <input class="form-control" type="password" name="clave" id="clave" maxlength="64" placeholder="Clave">
                                            </div>

                                            <!-- <div class="form-group">
                                                <label for="imagen">Foto de Perfil</label>
                                                <input class="form-control"
                                                    type="file"
                                                    name="imagen"
                                                    id="imagen"
                                                    accept="image/*">

                                                <div class="image-preview" id="imagePreview">
                                                    <img src="" alt="Vista previa" id="imagenmuestra">
                                                </div>
                                            </div> -->
                                        </div>
                                    </div>

                                    <div class="button-group">
                                        <button class="btn btn-primary" type="submit" id="btnGuardar">
                                            <i class="fas fa-save"></i>
                                            Guardar
                                        </button>

                                        <button class="btn btn-secondary" type="button" onclick="window.location.href='escritorio.php'">
                                            <i class="fas fa-times"></i>
                                            Cancelar
                                        </button>
                                    </div>
                                </form>
                            </div>
                    </div>
                    <div class="content-header">
                        <h2 class="page-header">
                    </div>
                </div>

                <script>
                    // Convertir a mayúsculas ciertos campos
                    const upperCaseInputs = ['nombre', 'direccion'];
                    upperCaseInputs.forEach(id => {
                        const input = document.getElementById(id);
                        if (input) {
                            input.addEventListener('input', function() {
                                this.value = this.value.toUpperCase();
                            });
                        }
                    });
                </script>
            </body>

            </html>

        <?php
        } else {
            require 'noacceso.php';
        }
        require 'footer.php';
        ?>
        <script src="scripts/perfil.js"></script>
        <script>
            // Cargar datos del perfil actual
            var id_usuario = "<?php echo $_SESSION['id_usuario']; ?>";
            if (id_usuario) {
                mostrar(id_usuario);
            }
        </script>
    <?php
    }
    ob_end_flush();
    ?>