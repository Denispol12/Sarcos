<?php
// Activamos almacenamiento en el buffer y sesión
ob_start();
session_start();

if (!isset($_SESSION['nombre'])) {
    header("Location: ");
    exit;
} else {
    require 'header.php';
    // Verifica permiso para el módulo Agenda
    if ($_SESSION['escritorio'] == 1) {
?>

        <!-- Contenido -->
        <div class="content-wrapper">
            <!-- Main content -->
            <section class="content">
                <!-- Encabezado -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="box">
                            <div class="box-header with-border">
                                <h1 class="box-title">
                                    Agenda Personal
                                    <button class="btn btn-success" id="btnagregar" onclick="mostrarform(true)">
                                        <i class="fa fa-plus-circle"></i> Nueva Tarea
                                    </button>
                                </h1>

                                <!-- Contenedor derecho con los botones; los botones existentes reciben IDs -->
                                <div class="pull-right" id="acciones-agenda" style="margin-top: 5px;">
                                    <button class="btn btn-info" id="btnVerCalendario" onclick="mostrarCalendario()">
                                        <i class="fa fa-calendar"></i> Ver Calendario
                                    </button>

                                    <div class="btn-group" id="btnFiltrarEstado" style="margin-right: 10px;">
                                        <button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                            <i class="fa fa-filter"></i> Filtrar Estado <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu" role="menu">
                                            <li><a href="#" onclick="filtrarEstado('todos')">Todos</a></li>
                                            <li><a href="#" onclick="filtrarEstado('activos')">Solo Activos</a></li>
                                            <li><a href="#" onclick="filtrarEstado('inactivos')">Solo Inactivos</a></li>
                                        </ul>
                                    </div>

                                    <!-- Botón volver (oculto por defecto). Aparecerá en la misma posición derecha -->
                                    <button class="btn btn-default" id="btnVolverLista" style="display: none;" onclick="volverLista()">
                                        <i class="fa fa-arrow-left"></i> Volver a la Lista
                                    </button>
                                </div>
                                <div class="box-tools pull-right"></div>
                            </div>

                            <!-- Estadísticas -->
                            <div class="box-body">
                                <div class="row" id="estadisticas">
                                    <div class="col-lg-3 col-xs-6">
                                        <div class="small-box bg-aqua">
                                            <div class="inner">
                                                <h3 id="total_eventos">0</h3>
                                                <p>Total Eventos</p>
                                            </div>
                                            <div class="icon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-xs-6">
                                        <div class="small-box bg-green">
                                            <div class="inner">
                                                <h3 id="eventos_hoy">0</h3>
                                                <p>Eventos Hoy</p>
                                            </div>
                                            <div class="icon">
                                                <i class="fa fa-calendar-check"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-xs-6">
                                        <div class="small-box bg-yellow">
                                            <div class="inner">
                                                <h3 id="eventos_semana">0</h3>
                                                <p>Esta Semana</p>
                                            </div>
                                            <div class="icon">
                                                <i class="fa fa-calendar-week"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3 col-xs-6">
                                        <div class="small-box bg-red">
                                            <div class="inner">
                                                <h3 id="eventos_mes">0</h3>
                                                <p>Este Mes</p>
                                            </div>
                                            <div class="icon">
                                                <i class="fa fa-calendar-alt"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Lista y Formulario -->
                                <div class="panel-body table-responsive" id="listadoregistros">
                                    <!-- Tabla de eventos -->
                                    <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
                                        <thead>
                                            <th>Opciones</th>
                                            <th>Personal</th>
                                            <th>Título</th>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Tipo</th>
                                            <th>Descripción</th>
                                            <th>Estado</th>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <th>Opciones</th>
                                            <th>Personal</th>
                                            <th>Título</th>
                                            <th>Fecha</th>
                                            <th>Hora</th>
                                            <th>Tipo</th>
                                            <th>Descripción</th>
                                            <th>Estado</th>
                                        </tfoot>
                                    </table>
                                </div>

                                <!-- Formulario -->
                                <div class="panel-body" id="formularioregistros" style="display: none;">
                                    <form name="formulario" id="formulario" method="POST">
                                        <div class="row">
                                            <div class="col-lg-6 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Título (*):</label>
                                                    <input type="hidden" name="id" id="id">
                                                    <input type="text" class="form-control" name="titulo" id="titulo" maxlength="255" placeholder="Título del evento" required>
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Fecha (*):</label>
                                                    <input type="date" class="form-control" name="fecha" id="fecha" required>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Hora (*):</label>
                                                    <input type="time" class="form-control" name="hora" id="hora" required>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Tipo de Tarea (*):</label>
                                                    <select class="form-control selectpicker" name="tipo_tarea" id="tipo_tarea" required>
                                                        <option value="">Seleccione...</option>
                                                        <option value="Reunión">Reunión</option>
                                                        <option value="Tarea">Tarea</option>
                                                        <option value="Cita">Cita</option>
                                                        <option value="Llamada">Llamada</option>
                                                        <option value="Evento">Evento</option>
                                                        <option value="Recordatorio">Recordatorio</option>
                                                        <option value="Otro">Otro</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-lg-6 col-md-6 col-sm-12">
                                                <div class="form-group">
                                                    <label>Color:</label>
                                                    <input type="color" class="form-control" name="color" id="color" value="#007bff">
                                                </div>
                                            </div>
                                            <div class="col-lg-6 col-md-6 col-sm-12">

                                                <div class="form-group">
                                                    <label>Descripción:</label>
                                                    <textarea class="form-control" name="descripcion" id="descripcion" rows="4" placeholder="Descripción del evento"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                            <button class="btn btn-primary" type="submit" id="btnGuardar">
                                                <i class="fa fa-save"></i> Guardar
                                            </button>
                                            <button class="btn btn-danger" onclick="cancelarform()" type="button">
                                                <i class="fa fa-arrow-circle-left"></i> Cancelar
                                            </button>
                                        </div>
                                    </form>
                                </div>

                                <!-- Vista Calendario -->
                                <div class="panel-body" id="vistaCalendario" style="display: none;">
                                    <div id="calendario" style="margin-top: 20px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- Modal (clean & centered) -->
        <div class="modal fade custom-modal" id="modalEvento" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <!-- Botón cerrar (Bootstrap 4) -->
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>

                        <h4 class="modal-title" id="modalEventoTitulo" style="font-size: 16px;"></h4>
                    </div>

                    <div class="modal-body">
                        <p><strong>Fecha:</strong> <span id="modalEventoFecha"></span></p>
                        <p><strong>Hora:</strong> <span id="modalEventoHora"></span></p>
                        <p><strong>Tipo:</strong> <span id="modalEventoTipo"></span></p>

                        <p><strong>Descripción:</strong></p>
                        <p id="modalEventoDescripcion"></p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-warning" onclick="editarEvento()">
                            <i class="fa fa-edit"></i> Editar
                        </button>
                        <button type="button" class="btn btn-danger" onclick="cancelarEvento()">
                            <i class="fa fa-trash"></i> Cancelar
                        </button>
                        <button type="button" class="btn btn-danger" onclick="anularEvento()">
                            <i class="fa fa-trash"></i> Anular
                        </button>
                        <button type="button" class="btn btn-success" onclick="terminarEvento()">
                            <i class="fa fa-trash"></i> Terminar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal para ver detalles del evento -->

        <!-- FullCalendar CSS -->
        <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' />
        <!-- FullCalendar JS -->
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
        <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/es.js'></script>
    <?php
    } else {
        require 'noacceso.php';
    }
    require 'footer.php';
    ?>
    <script type="text/javascript" src="scripts/agenda.js"></script>
    <style>
        /* Estilos del modal - limpia y segura */
        /* === Centrado absoluto perfecto (X + Y) con animación suave === */
        .custom-modal {
            /* valores variables si los usas */
            --red-1: #e53935;
            --red-2: #ff7961;
        }

        /* Diálogo absolutamente centrado en la ventana */
        .custom-modal .modal-dialog {
            position: fixed !important;
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) scale(1);
            margin: 0 !important;
            max-width: 560px;
            width: calc(100% - 2rem);
            z-index: 1065;
            transition: transform 220ms cubic-bezier(.22, .9, .3, 1), opacity 180ms ease;
            opacity: 1;
            pointer-events: auto;
            /* para que no se corte en móviles */
            box-sizing: border-box;
        }

        /* Estado inicial para animación (antes de .show) */
        .custom-modal.fade .modal-dialog {
            transform: translate(-50%, -48%) scale(.985);
            opacity: 0.96;
        }

        /* Cuando se muestra, efecto final (ya centrado y con escala 1) */
        .custom-modal.show .modal-dialog,
        .custom-modal.in .modal-dialog {
            transform: translate(-50%, -50%) scale(1);
            opacity: 1;
        }

        /* Aseguramos que el contenido esté por encima del backdrop */
        .modal-backdrop {
            z-index: 1060 !important;
        }

        .custom-modal {
            z-index: 1065 !important;
        }

        .custom-modal .modal-content {
            z-index: 1066;
        }

        /* MOBILE: en pantallas muy pequeñas dejamos algo de margen superior */
        @media (max-width: 420px) {
            .custom-modal .modal-dialog {
                top: 46% !important;
                /* un poquito más arriba para que se vea el header */
                width: calc(100% - 1.25rem);
            }
        }


        /* Card */
        .custom-modal .modal-content {
            border-radius: 14px;
            overflow: hidden;
            border: none;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.18);
            transition: transform 180ms ease, box-shadow 180ms ease;
            background-clip: padding-box;
        }

        /* Header */
        .custom-modal .modal-header {
            background: linear-gradient(135deg, var(--red-1), var(--red-2));
            color: #fff;
            border-bottom: none;
            padding: 1rem 1.25rem;
            align-items: center;
        }

        /* Close circular button */
        .custom-modal .modal-header .close,
        .custom-modal .modal-header .btn-close {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            opacity: 0.95;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }

        /* Title/body/footer */
        .custom-modal .modal-title {
            font-weight: 700;
            margin: 0;
            font-size: 1.05rem;
        }

        .custom-modal .modal-body {
            background: linear-gradient(180deg, var(--bg-soft), #fff);
            padding: 1.25rem;
            color: #333;
            line-height: 1.45;
        }

        #modalEventoDescripcion {
            background: rgba(255, 239, 239, 0.6);
            border-radius: 10px;
            padding: .75rem;
            border: 1px solid var(--accent);
            margin-top: .25rem;
            white-space: pre-wrap;
        }

        .custom-modal .modal-footer {
            background: transparent;
            border-top: none;
            padding: 1rem;
            display: flex;
            gap: .5rem;
            justify-content: flex-end;
        }

        /* Botones */
        .custom-modal .btn-warning {
            background: linear-gradient(90deg, #ffb74d, #ff9800);
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: .52rem .9rem;
            box-shadow: 0 8px 22px rgba(255, 152, 0, 0.12);
        }

        .custom-modal .btn-danger {
            background: linear-gradient(90deg, #ef5350, #d32f2f);
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: .52rem .9rem;
            box-shadow: 0 8px 22px rgba(211, 47, 47, 0.12);
        }

        .custom-modal .btn-default {
            background: #f8f9fa;
            color: #333;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            padding: .45rem .85rem;
        }

        /* Z-index/backdrop: no forzamos pointer-events. Solo aseguramos orden */
        .modal-backdrop {
            z-index: 1040 !important;
        }

        .modal {
            z-index: 1050;
        }

        .custom-modal .modal-content {
            z-index: 1060;
        }

        /* Responsive */
        @media (max-width:576px) {
            .custom-modal .modal-dialog {
                max-width: 92%;
                margin: .5rem auto;
            }

            .custom-modal .modal-header {
                padding: .6rem;
            }

            .custom-modal .modal-body {
                padding: .75rem;
            }

            .custom-modal .modal-footer {
                padding: .6rem;
            }
        }
    </style>
<?php
}
ob_end_flush();
?>