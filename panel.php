<?php session_start();
if ($_SESSION['nombre'] && $_SESSION['tipo_acceso']) {
?>
  <!DOCTYPE html>
  <html lang="en">

  <head>
    <?php include('head.php'); ?>
    <link rel="stylesheet" href="css/css.css?<?php echo time(); ?>">
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  </head>

  <body class="container-fluid">
    <style>
      .card-impactos-ambientales {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06) !important;
      }

      .table-impactos-ambientales thead th {
        background-color: #f9fafb !important;
        color: #6b7280;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        font-weight: 600;
        border-bottom: 1px solid #e5e7eb;
        padding: 1rem 0.5rem
      }

      .table-impactos-ambientales tbody td {
        vertical-align: middle;
        border-bottom: 1px solid #f3f4f6;
        padding: 0.75rem 0.5rem;
      }

      .input-impactos-ambientales {
        background-color: transparent;
        border: 1px solid transparent;
        border-radius: 0.375rem;
        transition: all 0.2s;
        box-shadow: none !important;
      }

      .input-impactos-ambientales:hover {
        background-color: #ffffff;
        border-color: #10b981;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.15) !important;
      }

      .input-disabled-impactos-ambientales {
        background-color: #ecfdf5 !important;
        color: #045857;
        font-weight: 600;
      }
    </style>
    <header>
      <div id="header-app"></div>
    </header>
    <div id="app" class="col-12" style="min-height: 80vh;" v-cloak>

      <teleport to="body">
        <div
          v-if="notificacion_toast.visible"
          class="notificacion-flotante-contenedor"
          :class="'tipo-' + notificacion_toast.tipo">
          <div class="notificacion-flotante-icono">
            <i v-if="notificacion_toast.tipo === 'success'" class="bi bi-check-lg"></i>
            <i v-else-if="notificacion_toast.tipo === 'warning'" class="bi bi-exclamation-triangle-fill"></i>
            <i v-else class="bi bi-x-circle-fill"></i>
          </div>
          <div class="notificacion-flotante-contenido">
            <h6 class="notificacion-flotante-titulo">{{ notificacion_toast.titulo }}</h6>
            <p class="notificacion-flotante-texto">{{ notificacion_toast.mensaje }}</p>
          </div>
          <button type="button" class="notificacion-flotante-cerrar" @click="cerrarNotificacionToast()">
            <i class="bi bi-x-lg"></i>
          </button>
          <div class="notificacion-flotante-progreso"></div>
        </div>
      </teleport>
      <img v-if="loading==true" src="img/loading.gif">
      <nav class="nav-barra-principal">
        <div class="nav-bloque-izquierdo">
          <?php
          if (isset($_SESSION['tipo_acceso']) && $_SESSION['tipo_acceso'] != 'Evaluador') {
          ?>
            <div v-show="verMenu=='Si' && !(tipo_usuario == 'ColaboradorLider' && (ventana == 'Graficas' || ventana == 'ScoreCard'))" class="nav-menu-wrapper">
              <button type="button" class="nav-btn-menu" @click="toggleMenu()">
                <i class="bi bi-list"></i>
                <span>Menú</span>
              </button>

              <div class="nav-menu-desplegable" id="menuEAD">
                <?php
                if (isset($_SESSION['tipo_acceso'])) {

                  if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador')) {
                ?>
                    <div class="nav-menu-categoria">
                      <i class="bi bi-gear-fill"></i> Configuración
                    </div>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Departamentos' }" @click="ventanas('Departamentos'), toggleMenu()">
                      Departamentos
                    </button>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Usuarios' }" @click="ventanas('Usuarios'), toggleMenu()">
                      Usuarios
                    </button>
                  <?php }

                  if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador') || isset($_SESSION['tipo_acceso']) && $_SESSION['tipo_acceso'] == 'Consultor') { ?>
                    <div class="nav-menu-categoria">
                      <i class="bi bi-diagram-3-fill"></i> Equipos alto desempeño
                    </div>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Crear EAD' }" @click="ventanas('Crear EAD'), toggleMenu(), consultarColaboradores(),consultarEAD()">
                      Crear EAD
                    </button>

                    <div class="nav-menu-categoria">
                      <i class="bi bi-people-fill"></i> Gestión
                    </div>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Gestion Sesiones' }" @click="ventanas('Gestion Sesiones'),consultarEADXID(),consultarEAD(),tomarDiaActual(),consultarCantidadFaseXEtapas(),tomarAnioActual(),semanasAnio(), toggleMenu()">
                      Gestión de Sesiones
                    </button>
                  <?php }

                  if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador')) {
                  ?>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Capacitaciones' }" @click="ventanas('Capacitaciones'), consultarCapacitacion(), toggleMenu()">
                      Capacitaciones
                    </button>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Documentos Equipos' }" @click="ventanas('Documentos Equipos'), consultarEAD(), toggleMenu()">
                      Documentos Equipos
                    </button>
                  <?php
                  }

                  if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'Admin') {
                  ?>
                    <div class="nav-menu-categoria">
                      <i class="bi bi-question-circle-fill"></i> Preguntas
                    </div>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Preguntas' }" @click="ventanas('Preguntas'),consultarPreguntas(), toggleMenu()">
                      Preguntas
                    </button>

                    <div class="nav-menu-categoria">
                      <i class="bi bi-trophy-fill"></i> Competencias
                    </div>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Crear Competencia' }" @click="ventanas('Crear Competencia'),cosultarEADxPlantaxArea(),consultarPlantasEADs(),consultarEvaludores(),consultarForos(), toggleMenu()">
                      Foros
                    </button>
                  <?php }

                  if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador')) {
                  ?>
                    <div class="nav-menu-categoria">
                      <i class="bi bi-bar-chart-line-fill"></i> Gráficos
                    </div>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Ponderación' }" @click="ventanas('Ponderación'),consultarCriterio(),consultarPonderaciones(),consultarEAD(), toggleMenu()">
                      Ponderación
                    </button>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Graficas' }" @click="ventanas('Graficas'),consultarEAD(),consultarCriterios(), toggleMenu()">
                      Gráficas
                    </button>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'ScoreCard' }" @click="ventanas('ScoreCard'),consultarEAD(),consultarSeguimientoAsistencia(),consultarScoreCard(), toggleMenu()">
                      Scorecard
                    </button>
                    <button type="button" class="nav-menu-item" :class="{ 'activo': ventana == 'Puntos' }" @click="ventanas('Puntos'), consultarCumplimientoScorecard(), toggleMenu()">
                      Puntos
                    </button>
                <?php }
                }
                ?>
              </div>
            </div>
          <?php
          }
          ?>

          <div class="nav-indicador-ventana">
            <span>Ventana:</span>
            <strong>{{ ventana }}</strong>
          </div>
        </div>

        <div class="nav-bloque-derecho">
          <div class="nav-usuario-chip">
            <i class="bi bi-person-circle"></i>
            <span class="nav-usuario-nombre"><?php echo $_SESSION['nombre']; ?></span>
            <span class="nav-usuario-rol"><?php echo $_SESSION['tipo_acceso']; ?></span>
          </div>

          <?php if ($_SESSION['tipo_acceso'] != 'ColaboradorLider') { ?>
            <a href="index.php" class="nav-btn-salir">
              <i class="bi bi-door-closed"></i>
              <span>Salir</span>
            </a>
          <?php } ?>
        </div>
      </nav>
      <!---->
      <!-- <div class="col-12 col-sm-3  col-lg-2 col-xl-2 col-xxl-2 ">
                                        <button class="btn_menu" @click="ventanas('usuarios')"><b>Usuarios</b></button>
                                    </div>
                                    <div class="col-12 col-sm-3   col-lg-2  col-xl-2 col-xxl-2">
                                        <button class="btn_menu" @click="ventanas('Departamentos')"><b>Departamentos</b></button>
                                    </div>
                                    <div class="col-12 col-sm-3 col-lg-2  col-xl-2 col-xxl-2">
                                        <button class="btn_menu"  @click="ventanas('score'), consultarScoreCard(),consultarObjetivos()" ><b>Scorecard</b></button>
                                    </div>
                                    <div class="col-12 col-sm-3 col-lg-2  col-xl-2 col-xxl-2">
                                        <button class="btn_menu"  @click="ventanas('crearEAD'), consultarColaboradores()" ><b>Crear EAD</b></button>
                                    </div>
                                    <div class="col-12 col-sm-3 col-lg-2  col-xl-2 col-xxl-2">
                                        <button class="btn_menu"  @click="ventanas('equiposEAD')" ><b>Equipos EAD</b></button>
                                    </div>
                                    <div class="col-12 col-sm-3 col-lg-2  col-xl-2 col-xxl-2">
                                        <button class="btn_menu"  @click="ventanas('Graficas')" ><b>Graficas</b></button>
                                    </div>
                                    <div class="col-12 col-sm-3 col-lg-2  col-xl-2 col-xxl-2 mt-sm-0 mt-lg-2">
                                        <button class="btn_menu"  @click="ventanas('Competencias')" ><b>Competencia de area</b></button>
                                    </div>
                                    <div class="col-12 col-sm-3 col-lg-2  col-xl-2 col-xxl-2 mt-sm-0 mt-lg-2">
                                        <button class="btn_menu"  @click="ventanas('CompetenciaPlanta')" ><b>Competencia de planta</b></button>
                                    </div> -->
      <div v-if="ventana=='Usuarios'" class="ui-vista">
        <div class="usr-grid">
          <div class="ui-card">
            <div class="ui-card-header">
              <h6 class="ui-card-titulo">
                <i class="bi bi-person-plus-fill"></i>
                {{titulo_formulario_usuarios }}
              </h6>
            </div>

            <div class="ui-card-body">
              <form @submit.prevent="nuevoActualizarUsuario" method="POST">
                <div class="ui-campo">
                  <label class="ui-label">Nombre</label>
                  <input
                    type="text"
                    class="ui-input"
                    v-model="nombre"
                    @input="buscarSugerencias"
                    autocomplete="off"
                    placeholder="Buscar colaborador..."
                    required>

                  <ul v-if="sugerencias_colaboradores.length > 0" class="usr-sugerencias">
                    <li
                      v-for="sugerencia in sugerencias_colaboradores"
                      :key="sugerencia.id"
                      class="usr-sugerencia-item"
                      @click="seleccionarColaborador(sugerencia)">
                      <strong>{{ sugerencia.colaborador }}</strong>
                      <span class="usr-sugerencia-nomina">Nómina: {{ sugerencia.numero_nomina }}</span>
                    </li>
                  </ul>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Nómina (Usuario)</label>
                  <input type="text" class="ui-input" v-model="nomina" required disabled>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Contraseña</label>
                  <input type="text" class="ui-input" v-model="contrasena" required>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Planta</label>
                  <select v-model="selector_planta" class="ui-select">
                    <option disabled default value="">Seleccione Planta..</option>
                    <option v-for="planta in plantas" :value="planta.nombre">{{ planta.nombre }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Área</label>
                  <select v-model="selector_area" class="ui-select">
                    <option disabled default value="">Seleccione Área..</option>
                    <option v-for="area in areas" :value="area.nombre">{{ area.nombre }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Procesos</label>
                  <select v-model="selector_subarea" class="ui-select">
                    <option disabled default value="">Seleccione Proceso..</option>
                    <option v-for="subarea in subareas" :value="subarea.nombre">{{ subarea.nombre }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <div class="ui-label-row">
                    <label class="ui-label">Tipo usuario</label>
                    <button type="button" class="usr-btn-mas-tipo" @click="datosModalTipoUsuario()">
                      <i class="bi bi-plus-circle-fill"></i> Gestionar
                    </button>
                  </div>
                  <select v-model="selector_tipo_usuario" class="ui-select">
                    <option disabled default value="">Seleccione Tipo..</option>
                    <option v-for="tipo in tipos" :value="tipo">{{ tipo }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Accesos</label>
                  <select v-model="selector_tipo_acceso" class="ui-select">
                    <option disabled default value="">Seleccione Acceso..</option>
                    <option v-for="acceso in tipo_accesos" :value="acceso">{{ acceso }}</option>
                  </select>
                </div>

                <div class="usr-form-acciones">
                  <button
                    class="ui-btn"
                    :class="bandera_alta_o_actualizar == 1 ? 'ui-btn-primario' : 'ui-btn-editar'"
                    type="submit">
                    <i class="bi" :class="bandera_alta_o_actualizar == 1 ? 'bi-floppy-fill' : 'bi-arrow-clockwise'"></i>
                    {{ texto_btn_submit }}
                  </button>
                  <button
                    v-if="bandera_alta_o_actualizar == 2"
                    class="ui-btn ui-btn-secundario"
                    type="button"
                    @click="actualizarUsuario('insertar')">
                    Cancelar
                  </button>
                </div>
              </form>
            </div>
          </div>

          <div class="ui-card ui-card-neutra">
            <div class="ui-card-header">
              <h6 class="ui-card-titulo">
                <i class="bi bi-people-fill"></i>
                Usuarios Registrados
              </h6>
              <span class="ui-card-subtitulo">{{ usuarios.length }}</span>
            </div>

            <div class="ui-tabla-scroll">
              <table class="ui-tabla">
                <thead>
                  <th class="centrado" style="width: 48px;">#</th>
                  <th>Nombre</th>
                  <th class="centrado">Nómina</th>
                  <th class="centrado">Contraseña</th>
                  <th class="centrado">Planta</th>
                  <th>Área</th>
                  <th>Proceso</th>
                  <th>Tipo</th>
                  <th class="centrado">Accesos</th>
                  <th class="centrado" style="width: 190px;">Acciones</th>
                </thead>
                <tbody>
                  <tr v-for="(usuario, index) in usuarios" :key="usuario.id || index">
                    <th data-label="#" class="ui-tabla-destacado">{{ index + 1 }}</th>
                    <td data-label="Nombre" class="ui-tabla-destacado">{{ usuario.nombre }}</td>
                    <td data-label="Nómina" class="centrado">
                      <span class="ui-badge ui-badge-neutro">{{ usuario.nomina }}</span>
                    </td>
                    <td data-label="Contraseña" class="centrado">{{ usuario.contrasena }}</td>
                    <td data-label="Planta" class="centrado">{{ usuario.planta }}</td>
                    <td data-label="Área">{{ usuario.area }}</td>
                    <td data-label="Proceso">{{ usuario.subarea }}</td>
                    <td data-label="Tipo">{{ usuario.tipo_usuario }}</td>
                    <td data-label="Accesos" class="centrado">
                      <span
                        class="ui-badge"
                        :class="usuario.tipo_acceso === 'Admin' ? 'ui-badge-rojo' : 'ui-badge-azul'">
                        {{ usuario.tipo_acceso }}
                      </span>
                    </td>
                    <td data-label="Acciones" class="centrado">
                      <div v-if="bandera_alta_o_actualizar == 1" class="ui-acciones">
                        <button
                          type="button"
                          class="ui-btn-tabla editar"
                          @click="actualizarUsuario('actualizar', usuario.id)">
                          <i class="bi bi-pencil-fill"></i> Editar
                        </button>
                        <button
                          v-if="usuario.tipo_acceso == 'Usuario'"
                          type="button"
                          class="ui-btn-tabla eliminar"
                          @click="eliminarUsuario(usuario.id)">
                          <i class="bi bi-trash3-fill"></i> Eliminar
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="!usuarios || usuarios.length === 0">
                    <td colspan="10" class="ui-tabla-vacia">
                      No hay usuarios registrados en este momento.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="modalUsuarios" class="modal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Tipo de Usuario</h5>
                <button type="button" class="btn-close" @click="$event.target.blur(); cerrarModal()" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div style="display: flex; gap: 0.65rem; align-items: center; margin-bottom: 1rem;">
                  <input class="ui-input" type="text" v-model="nuevo_tipo_usuario" placeholder="Nuevo tipo de usuario...">
                  <button type="button" class="ui-btn ui-btn-exito" @click="tipoUsuariosCRUD('insertar')">
                    <i class="bi bi-plus-lg"></i> Agregar
                  </button>
                </div>

                <div class="ui-tabla-scroll" style="max-height: 280px; border: 1px solid #e2e8f0; border-radius: 10px;">
                  <table class="ui-tabla">
                    <thead>
                      <tr>
                        <th>Tipo Usuarios</th>
                        <th class="centrado" style="width: 110px;">Eliminar</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(tipo, index) in tipos" :key="index">
                        <td data-label="Tipo Usuario" class="ui-tabla-destacado">{{ tipo }}</td>
                        <td data-label="Eliminar" class="centrado">
                          <button type="button" class="ui-btn-tabla eliminar" @click="tipoUsuariosCRUD('eliminar', tipo)">
                            <i class="bi bi-trash3-fill"></i> Eliminar
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="ui-btn ui-btn-secundario" @click="cerrarModal()">Salir</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="ventana=='Departamentos'" class="ui-vista">
        <div class="depto-grid">
          <div class="ui-card">
            <div class="ui-card-header">
              <div class="depto-header-izq">
                <h6 class="ui-card-titulo">
                  <i class="bi bi-building"></i>
                  Plantas
                </h6>
                <span class="ui-card-subtitulo">{{ plantas.length }}</span>
              </div>

              <button
                type="button"
                class="ui-btn ui-btn-primario"
                @click="datosModal('Planta','Nueva')">
                <i class="bi bi-plus-lg"></i> Nueva Planta
              </button>
            </div>

            <div class="ui-tabla-scroll">
              <table class="ui-tabla">
                <thead>
                  <tr>
                    <th class="centrado" style="width: 48px;">#</th>
                    <th>Planta</th>
                    <th class="centrado" style="width: 185px;">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(planta, index) in plantas" :key="planta.id || index">
                    <th data-label="#" class="ui-tabla-num">{{ index + 1 }}</th>
                    <td data-label="Planta" class="ui-tabla-destacado">{{ planta.nombre }}</td>
                    <td data-label="Acciones" class="centrado">
                      <div class="ui-acciones">
                        <button
                          type="button"
                          class="ui-btn-tabla editar"
                          @click="datosModal('Planta','Actualizar',planta.id,planta.nombre)">
                          <i class="bi bi-pencil-fill"></i> Editar
                        </button>
                        <button
                          type="button"
                          class="ui-btn-tabla eliminar"
                          @click="eliminarDepartamento('Planta',planta.id)">
                          <i class="bi bi-trash3-fill"></i> Eliminar
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="!plantas || plantas.length === 0">
                    <td colspan="3" class="ui-tabla-vacia">
                      No hay plantas registradas
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="ui-card ui-card-neutra">
            <div class="ui-card-header">
              <div class="depto-header-izq">
                <h6 class="ui-card-titulo">
                  <i class="bi bi-diagram-3-fill"></i>
                  Áreas
                </h6>
                <span class="ui-card-subtitulo">{{ areas.length }}</span>
              </div>

              <button
                type="button"
                class="ui-btn ui-btn-primario"
                @click="datosModal('Área','Nueva')">
                <i class="bi bi-plus-lg"></i> Nueva Área
              </button>
            </div>

            <div class="ui-tabla-scroll">
              <table class="ui-tabla">
                <thead>
                  <tr>
                    <th class="centrado" style="width: 48px;">#</th>
                    <th>Área</th>
                    <th class="centrado" style="width: 185px;">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(area, index) in areas" :key="area.id || index">
                    <th data-label="#" class="ui-tabla-num">{{ index + 1 }}</th>
                    <td data-label="Área" class="ui-tabla-destacado">{{ area.nombre }}</td>
                    <td data-label="Acciones" class="centrado">
                      <div class="ui-acciones">
                        <button
                          type="button"
                          class="ui-btn-tabla editar"
                          @click="datosModal('Área','Actualizar',area.id,area.nombre)">
                          <i class="bi bi-pencil-fill"></i> Editar
                        </button>
                        <button
                          type="button"
                          class="ui-btn-tabla eliminar"
                          @click="eliminarDepartamento('Area',area.id)">
                          <i class="bi bi-trash3-fill"></i> Eliminar
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="!areas || areas.length === 0">
                    <td colspan="3" class="ui-tabla-vacia">
                      No hay áreas registradas
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="ui-card">
            <div class="ui-card-header">
              <div class="depto-header-izq">
                <h6 class="ui-card-titulo">
                  <i class="bi bi-layers-fill"></i>
                  Procesos
                </h6>
                <span class="ui-card-subtitulo">{{ subareas.length }}</span>
              </div>
              <button
                type="button"
                class="ui-btn ui-btn-primario"
                @click="datosModal('Subárea','Nueva')">
                <i class="bi bi-plus-lg"></i> Nuevo Proceso
              </button>
            </div>

            <div class="ui-tabla-scroll">
              <table class="ui-tabla">
                <thead>
                  <tr>
                    <th class="centrado" style="width: 48px;">#</th>
                    <th>Subárea</th>
                    <th class="centrado" style="width: 185px;">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(subarea, index) in subareas" :key="subarea.id || index">
                    <th data-label="#" class="ui-tabla-num">{{ index + 1 }}</th>
                    <td data-label="Subárea" class="ui-tabla-destacado">{{ subarea.nombre }}</td>
                    <td data-label="Acciones" class="centrado">
                      <div class="ui-acciones">
                        <button
                          type="button"
                          class="ui-btn-tabla editar"
                          @click="datosModal('Subárea','Actualizar',subarea.id,subarea.nombre)">
                          <i class="bi bi-pencil-fill"></i> Editar
                        </button>
                        <button
                          type="button"
                          class="ui-btn-tabla eliminar"
                          @click="eliminarDepartamento('Subarea',subarea.id)">
                          <i class="bi bi-trash3-fill"></i> Eliminar
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="!subareas || subareas.length === 0">
                    <td colspan="3" class="ui-tabla-vacia">
                      No hay procesos registrados.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div id="modal" class="modal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">{{ accion_departamento }} {{ departamento }}</h5>
                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="depto-modal-campo">
                  <label class="ui-label">Nombre</label>
                  <input
                    class="ui-input"
                    type="text"
                    v-model="nuevo_departamento"
                    :placeholder="'Escribe el nombre de ' + departamento + '...'">
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="ui-btn ui-btn-secundario" @click="cerrarModal()">Salir</button>
                <button
                  v-if="accion_departamento=='Actualizar'"
                  type="button"
                  class="ui-btn ui-btn-editar"
                  @click="actualizarDepartamento()">
                  <i class="bi bi-arrow-clockwise"></i> Actualizar
                </button>
                <button
                  v-else
                  type="button"
                  class="ui-btn ui-btn-primario"
                  @click="nuevoDepartamento()">
                  <i class="bi bi-floppy-fill"></i> Guardar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="ventana=='Crear EAD'" class="ui-vista">
        <div class="ead-grid">
          <div class="ui-card">
            <div class="ui-card-header">
              <h6 class="ui-card-titulo">
                <i class="bi bi-diagram-3-fill"></i>
                {{ var_actualizarEAD ? 'Actualizar Equipo EAD' : 'Nuevo Equipo EAD' }}
              </h6>
              <span v-if="select_tipo_ead" class="ui-badge ui-badge-rojo">{{ select_tipo_ead }}</span>
            </div>

            <div class="ui-card-body">
              <div class="ui-campo">
                <label class="ui-label">Nombre del equipo</label>
                <input
                  v-model="nombre_ead"
                  type="text"
                  class="ui-input"
                  placeholder="Ej. Maquina del mal">
              </div>

              <div class="ead-form-doble">
                <div class="ui-campo">
                  <label class="ui-label">Planta</label>
                  <select v-model="select_planta" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="planta in plantas" :value="planta.nombre">{{ planta.nombre }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Área</label>
                  <select v-model="select_area" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="area in areas" :value="area.nombre">{{ area.nombre }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Proceso</label>
                  <select v-model="select_proceso" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="subarea in subareas" :value="subarea.nombre">{{ subarea.nombre }}</option>
                    <option value="No aplica">No aplica</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Tipo de Equipo</label>
                  <select v-model="select_tipo_ead" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option value="EAD">EAD</option>
                    <option value="EAD Consultor">EAD Consultor</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Coordinador</label>
                  <select v-model="select_coordinador" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="usuario in filtraCordinador()" :value="usuario.nombre">{{ usuario.nombre }}</option>
                    <option value="No aplica">No aplica</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Jefe de Área</label>
                  <select v-model="select_jefe_area" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="usuario in filtraJefeArea()" :value="usuario.nombre">{{ usuario.nombre }}</option>
                    <option value="No aplica">No aplica</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Ing. de Proceso</label>
                  <select v-model="select_ing_proceso" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="usuario in filtraIngenieroProceso()" :value="usuario.nombre">{{ usuario.nombre }}</option>
                    <option value="No aplica">No aplica</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Ing. de Calidad</label>
                  <select v-model="select_ing_calidad" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="usuario in filtraIngenieroCalidad()" :value="usuario.nombre">{{ usuario.nombre }}</option>
                    <option value="No aplica">No aplica</option>
                  </select>
                </div>

                <div class="ui-campo" style="grid-column: 1 / -1;">
                  <label class="ui-label">Supervisor</label>
                  <select v-model="select_supervisor" class="ui-select">
                    <option disabled default value="">Seleccione...</option>
                    <option v-for="usuario in filtraSupervisor()" :value="usuario.nombre">{{ usuario.nombre }}</option>
                    <option value="No aplica">No aplica</option>
                  </select>
                </div>
              </div>

              <div v-if="checkIntegrantes.length > 0" class="ead-integrantes-box">
                <div class="ead-integrantes-header">
                  <span class="ui-label">Integrantes Seleccionados</span>
                  <span class="ui-card-subtitulo">{{ checkIntegrantes.length }}</span>
                </div>

                <ul class="ead-integrantes-lista">
                  <li
                    class="ead-integrante-item"
                    :class="{ 'es-lider': select_lider_equipo === integrantes }"
                    v-for="(integrantes, index) in checkIntegrantes"
                    :key="integrantes"
                    @mouseover="mostrar(index)"
                    @mouseleave="ocultar(index)"
                    @click="asignarLiderEquipo(index)">
                    <span><strong>{{ index + 1 }}.</strong>{{ integrantes.split("<->")[1] }}</span>
                    <i style="display:none" :id="'estrella'+index" class="estrella bi bi-star-fill"></i>
                  </li>
                </ul>

                <div v-if="select_lider_equipo == ''" class="ead-alerta-lider">
                  <i class="bi bi-hand-index-thumb-fill"></i>
                  <span>Haz clic sobre un integrante para asignarlo como Líder.</span>
                </div>

                <div v-else class="ead-lider-badge">
                  <i class="bi bi-star-fill text-warning"></i>
                  <span>Líder: <strong>{{ select_lider_equipo.split("<->")[1] }}</strong></span>
                </div>
              </div>

              <div class="ead-form-acciones">
                <button
                  v-if="var_actualizarEAD"
                  type="button"
                  class="ui-btn ui-btn-editar"
                  @click="crearEAD('actualizar')">
                  <i class="bi bi-arrow-clockwise"></i> Actualizar EAD
                </button>
                <button
                  v-if="!var_actualizarEAD"
                  type="button"
                  class="ui-btn ui-btn-exito"
                  @click="crearEAD('insertar')">
                  <i class="bi bi-floppy-fill"></i> Crear EAD
                </button>
                <button
                  v-if="var_actualizarEAD"
                  type="button"
                  class="ui-btn ui-btn-secundario"
                  @click="cancelarActualizar()">
                  Cancelar
                </button>
              </div>
            </div>
          </div>

          <div class="ui-card ui-card-neutra">
            <div class="ui-card-header">
              <h6 class="ui-card-titulo">
                <i class="bi bi-person-lines-fill"></i>
                Colaboradores
              </h6>
              <span class="ui-card-subtitulo">{{ colaboradores.length }}</span>
            </div>

            <div class="ui-card-body">
              <div class="ead-colab-acciones">
                <button type="button" class="ui-btn ui-btn-exito" @click="modalAltaColaborador()">
                  <i class="bi bi-person-plus-fill"></i> Alta
                </button>
                <button type="button" class="ui-btn ead-btn-peligro" @click="modalBajaColaborador()">
                  <i class="bi bi-person-x-fill"></i> Baja
                </button>
              </div>

              <div class="ead-buscador">
                <i class="bi bi-search"></i>
                <input
                  type="text"
                  class="ui-input"
                  placeholder="Buscar por nombre o nómina..."
                  v-model="buscar_colaborador"
                  @keyup="consultarColaboradores()">
              </div>

              <div class="ead-colab-lista">
                <label
                  v-for="colaborador in colaboradores"
                  :key="colaborador.id"
                  class="ead-colab-item">
                  <input
                    type="checkbox"
                    :value="colaborador.id+'<->'+colaborador.colaborador"
                    v-model="checkIntegrantes"
                    @change="seleccionadosIntegrantes(), colaboradorDesmarcado($event, colaborador.id)">
                  <div>
                    <strong>{{ colaborador.colaborador }}</strong>
                    <span class="ead-colab-nomina">Nómina: {{ colaborador.numero_nomina }}</span>
                  </div>
                </label>

                <div v-if="!colaboradores || colaboradores.length === 0" class="ui-tabla-vacia">
                  No se encontraron colaboradores
                </div>
              </div>
            </div>
          </div>

          <div class="ui-card ead-col-equipos">
            <div class="ui-card-header">
              <h6 class="ui-card-titulo">
                <i class="bi bi-people-fill"></i>
                Equipos Registrados
              </h6>
              <span class="ui-card-subtitulo">{{ consultaEAD.length }}</span>
            </div>

            <div class="ui-card-body">
              <div class="ead-equipos-scroll">
                <div class="ead-equipos-card" v-for="(equipos, index) in consultaEAD" :key="equipos[0].id || index">
                  <div class="ead-equipo-header">
                    <h6 class="ead-equipo-nombre">{{ equipos[0].nombre_ead }}</h6>
                    <div class="ead-equipo-meta">
                      <span class="ui-badge ui-badge-neutro">{{ equipos[0].planta }}</span>
                      <span class="ui-badge ui-badge-rojo">{{ equipos[0].area }}</span>
                    </div>
                  </div>

                  <div class="ead-equipo-body">
                    <div>
                      <span class="ead-equipo-lider">
                        <i class="bi bi-start-fill"></i>
                        Líder: {{ equipos[0].lider_equipo.split('<->')[1] }}
                      </span>
                    </div>

                    <ul class="ead-equipo-miembros">
                      <li v-for="(integrante, posicion) in integrantesEAD[equipos[0].id]" :key="integrante.id || posicion">
                        <strong>{{ posicion + 1 }}.</strong> {{ integrante.colaborador }}
                      </li>
                    </ul>
                  </div>

                  <div class="ead-equipo-footer">
                    <button type="button" class="ui-btn-tabla acceso" @click="modalAsignarTabla(equipos[0].id)">
                      <i class="bi bi-table"></i> Acceso
                    </button>
                    <button type="button" class="ui-btn-tabla editar" @click="datosParaEditarEAD(equipos[0].id, index)">
                      <i class="bi bi-pencil-fill"></i> Editar
                    </button>
                    <button type="button" class="ui-btn-tabla eliminar" @click="eliminarEquipo(equipos[0].id, equipos[0].nombre_ead)">
                      <i class="bi bi-trash3-fill"></i> Eliminar
                    </button>
                  </div>
                </div>
              </div>

              <div v-if="!consultaEAD || consultaEAD.length === 0" class="ui-tabla-vacia">
                No hay equipos EAD registrados todavía
              </div>
            </div>
          </div>
        </div>

        <div id="modal_asignar_tabla" class="modal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Asignar Acceso a Gráfica</h5>
                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <ul v-if="equipoAsignarTabla.length > 0" class="ead-modal-lista">
                  <li v-for="(integrante, posicion) in equipoAsignarTabla" :key="integrante.id" class="ead-modal-fila">
                    <div>
                      <strong>{{ posicion + 1 }}.</strong> {{ integrante.colaborador }}
                    </div>
                    <div style="min-width: 220px;" v-if="criterioAsignar.length > 0">
                      <select class="ui-select" v-model="seleccionarAcceso[posicion]" @change="asignarAccesoGrafica(integrante.id, posicion)">
                        <option value="">Sin Acceso</option>
                        <option v-for="criterio in criterioAsignar" :key="criterio.id" :value="criterio.id">{{ criterio.nombre }}</option>
                      </select>
                    </div>
                    <div v-else>
                      <span class="ui-badge ui-badge-rojo">Asigne una ponderación al equipo</span>
                    </div>
                  </li>
                </ul>
              </div>
              <div class="modal-footer">
                <button type="button" class="ui-btn ui-btn-secundario">Salir</button>
              </div>
            </div>
          </div>
        </div>

        <div id="modal_alta_colaborador" class="modal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Alta de Colaborador</h5>
                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="ui-campo">
                  <label class="ui-label">Nombre Completo</label>
                  <input type="text" id="nombre_colaborador" v-model="nombre_colaborador" class="ui-input" @keyup="todasMayusculas()" placeholder="Nombre Completo" />
                </div>
                <div class="ui-campo">
                  <label class="ui-label">Número de Nómina</label>
                  <input type="text" v-model="nomina_colaborador" class="ui-input" placeholder="Coloque nómina">
                </div>
                <div class="ui-campo">
                  <label class="ui-label">Planta</label>
                  <select class="ui-select" v-model="planta_colaborador">
                    <option value="" disabled>Seleccione planta</option>
                    <option value="ENERYA">Enerya</option>
                    <option value="RIASA">Riasa</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="ui-btn ui-btn-secundario" @click="cerrarModal()">Salir</button>
                <button type="button" class="ui-btn ui-btn-primario" @click="guardarNuevoColaborador()">
                  <i class="bi bi-floppy-fill"></i> Guardar
                </button>
              </div>
            </div>
          </div>
        </div>

        <div id="modal_baja_colaborador" class="modal fade" tabindex="-1">
          <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Baja de Colaboradores</h5>
                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
              </div>
              <div class="modal-body" style="text-align: center;">
                <p style="font-weight: 700; color: #1e293b; margin-bottom: 0.75rem;">
                  ¿Seguro que deseas dar de baja al siguiente colaborador?
                </p>
                <ul style="list-style: none; padding: 0; margin: 0 0 0.85rem;">
                  <li style="color: #dc2626; font-weight: 700; text-transform: capitalize;" v-for="(integrantes, index) in checkIntegrantes" :key="index">
                    {{ integrantes.split("<->")[1].toLowerCase() }}
                  </li>
                </ul>
                <p style="font-size: 0.78rem; color: #64748b; margin: 0;">
                  Al dar de baja, el colaborador perderá el acceso a la aplicación y se eliminarán sus permisos.
                </p>
              </div>
              <div class="modal-footer">
                <button type="button" class="ui-btn ui-btn-secundario" @click="cerrarModal()">Cancelar</button>
                <button type="button" class="ui-btn ead-btn-peligro" @click="bajaColaborador()">
                  <i class="bi bi-person-x-fill"></i> Sí, dar de baja
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="gs-contenedor" v-if="ventana == 'Gestion Sesiones'">
        <div class="gs-cabecera-panel">
          <div class="gs-barra-filtros">
            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'Admin') { ?>
              <button type="button"
                class="gs-btn-doc"
                :class="{'con-archivos': documento_definicion.length > 0}"
                @click="modalDocumentoDefinicionDeProyectos()"
                :disabled="!seleccion_eds_areas.length">
                <i class="bi bi-folder-plus"></i>
                Definición Proyectos ({{documento_definicion.length}})
              </button>

              <div class="gs-grupo-control">
                <label class="gs-grupo-etiqueta">Área</label>
                <select class="gs-control-select"
                  v-model="seleccion_eds_areas"
                  @change="filtrandoEADsGestion()">
                  <option value="">Todas las áreas..</option>
                  <option v-for="area in uniqueAreas()" :value="area">{{area}}</option>
                </select>
              </div>
            <?php } ?>

            <button type="button"
              class="gs-btn-doc"
              :class="{'con-archivos': documento_session.length > 0}"
              @click="modalDocumentoGestionSession()"
              :disabled="!select_session_equipo.length">
              <i class="bi bi-folder-plus"></i>
              Documento ({{documento_session.length}})
            </button>

            <div class="gs-grupo-control">
              <label class="gs-grupo-etiqueta">Fecha</label>
              <input v-model="fecha_session"
                type="date"
                class="gs-control-input"
                @change="buscarDocumentos('Presentacion')">
            </div>
          </div>

          <div class="gs-ciclo-wrapper">
            <div v-if="metodologia=='PDCA'" class="gs-ciclo-lista">
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">P</span>
                  <canvas id="pdcaP"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaP}}%</span>
              </div>
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">D</span>
                  <canvas id="pdcaD"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaD}}%</span>
              </div>
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">C</span>
                  <canvas id="pdcaC"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaC}}%</span>
              </div>
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">A</span>
                  <canvas id="pdcaA"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaA}}%</span>
              </div>
            </div>

            <div v-if="metodologia=='DMAIC'" class="gs-ciclo-lista">
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">D</span>
                  <canvas id="dmaicD"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaMD}}%</span>
              </div>
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">M</span>
                  <canvas id="dmaicM"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaMM}}%</span>
              </div>
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">A</span>
                  <canvas id="dmaicA"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaMA}}%</span>
              </div>
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">I</span>
                  <canvas id="dmaicI"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaMI}}%</span>
              </div>
              <div class="gs-ciclo-item">
                <div class="gs-ciclo-dona">
                  <span class="gs-ciclo-letra">C</span>
                  <canvas id="dmaicC"></canvas>
                </div>
                <span class="gs-ciclo-porcentaje">{{llevaMC}}%</span>
              </div>
            </div>
            <div v-if="metodologia=='GONHER'" class="d-flex justify-content-center">
              <div class="col-3 col-sm-3 d-flex justify-content-center">
                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                  <label class="mt-1">G</label>
                </div>
                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherG"></canvas><br>
                <label style="margin-top:30px;font-size:0.7em">{{llevaG}}%</label>
              </div>
              <div class="col-3 col-sm-3 d-flex justify-content-center">
                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                  <label class="mt-1">O</label>
                </div>
                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherO"></canvas>
                <label style="margin-top:30px;font-size:0.7em">{{llevaO}}%</label>
              </div>
              <div class="col-3 col-sm-3 d-flex justify-content-center">
                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                  <label class="mt-1">N</label>
                </div>
                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherN"></canvas>
                <label style="margin-top:30px;font-size:0.7em">{{llevaN}}%</label>
              </div>
              <div class="col-3 col-sm-3 d-flex justify-content-center">
                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                  <label class="mt-1">H</label>
                </div>
                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherH"></canvas>
                <label style="margin-top:30px;font-size:0.7em">{{llevaH}}%</label>
              </div>
              <div class="col-3 col-sm-3 d-flex justify-content-center">
                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                  <label class="mt-1">E</label>
                </div>
                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherE"></canvas>
                <label style="margin-top:30px;font-size:0.7em">{{llevaE}}%</label>
              </div>
              <div class="col-3 col-sm-3 d-flex justify-content-center">
                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                  <label class="mt-1">R</label>
                </div>
                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherR"></canvas>
                <label style="margin-top:30px;font-size:0.7em">{{llevaR}}%</label>
              </div>
            </div>
          </div>
        </div>

        <div class="gs-grid-principal">
          <div class="gs-tarjeta" :class="{'estado-actualizar':actualizar_session,'estado-completado':seguimiento_completado>=100}">
            <div class="gs-bloque-paso">
              <h6 class="gs-paso-titulo">
                <span class="gs-paso-numero">1</span>
                Proyecto
              </h6>
              <div class="gs-campo-inline">
                <label class="gs-campo-inline-label">Nombre</label>
                <input
                  type="text"
                  v-model="nombre_proyecto_sesion"
                  placeholder="Nombre del proyecto"
                  :disabled="bloquear_nombre_proyecto && !editando_nombre_proyecto_sesion"
                  @keyup.enter="
                    editando_nombre_proyecto_sesion
                      ? guardarNombreProyectoSesion()
                      : (seguimiento_session.length > 0 && !bloquear_nombre_proyecto && select_session_equipo !== '' ? registrarNombreProyectoSesion() : null)
                  ">

                <button
                  v-if="seguimiento_session.length > 0 && !bloquear_nombre_proyecto && select_session_equipo !== ''"
                  class="gs-btn-icono guardar"
                  type="button"
                  @click="registrarNombreProyectoSesion()"
                  title="Registrar nombre del proyecto">
                  <i class="bi bi-floppy"></i>
                </button>

                <button
                  v-if="seguimiento_session.length > 0 && bloquear_nombre_proyecto && !editando_nombre_proyecto_sesion"
                  class="gs-btn-icono editar"
                  type="button"
                  @click="habilitarEdicionNombreProyecto()"
                  title="Actualizar nombre del proyecto">
                  <i class="bi bi-pencil"></i>
                </button>

                <template v-if="editando_nombre_proyecto_sesion">
                  <button
                    class="gs-btn-icono guardar"
                    type="button"
                    @click="guardarNombreProyectoSesion()"
                    title="Guardar nuevo nombre">
                    <i class="bi bi-check-lg"></i>
                  </button>
                  <button
                    class="gs-btn-icono cancelar"
                    type="button"
                    @click="cancelarEdicionNombreProyecto()"
                    title="Cancelar">
                    <i class="bi bi-x-lg"></i>
                  </button>
                </template>
              </div>
            </div>

            <div class="gs-bloque-paso" style="flex: 1;">
              <h6 class="gs-paso-titulo">
                <span class="gs-paso-numero">2</span>
                Asistencia
              </h6>
              <div class="gs-campo-inline">
                <label class="gs-campo-inline-label">Equipo</label>
                <select v-model="select_session_equipo" @change="consultarEADXID(),consultarCompromisos(), consultarPilares()">
                  <option value="">Seleccione..</option>
                  <option v-for="equipos in consultaEAD" :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area">
                    {{ equipos[0].nombre_ead }}
                  </option>
                </select>
              </div>

              <template v-if="EADIntegrantes.length>0">
                <div class="gs-ficha-equipo">
                  <span class="gs-ficha-dato"><strong>Planta:</strong> {{planta_ead}}</span>
                  <span>•</span>
                  <span class="gs-ficha-dato"><strong>Área:</strong> {{area_ead}}</span>
                  <span>•</span>
                  <span class="gs-ficha-dato"><strong>Tipo:</strong> {{tipo_equipo}}</span>
                </div>

                <ul class="gs-lista-checks">
                  <li v-for="(integrantes,index) in EADIntegrantes" :key="integrantes.id">
                    <label class="gs-check-fila">
                      <input v-model="asistieron" :value="integrantes.id" type="checkbox" />
                      <span><strong>{{index+1}}.</strong> {{integrantes.colaborador}}</span>
                    </label>
                  </li>
                </ul>
              </template>
              <div v-else class="gs-estado-vacio-tarjeta">
                Seleccione EAD para visualizar integrantes
              </div>
            </div>
          </div>

          <div class="gs-tarjeta" :class="{'estado-actualizar':actualizar_session,'estado-completado':seguimiento_completado>=100}">
            <div class="gs-bloque-paso">
              <h6 class="gs-paso-titulo">
                <span class="gs-paso-numero">3</span>
                Metodología
              </h6>
              <div class="gs-campo-inline">
                <label class="gs-campo-inline-label">Metodología</label>
                <select
                  :disabled="tipo_equipo=='EAD' || existenDatosSesion==true ||seguimiento_session.some(item => ['PDCA', 'DMAIC', 'GONHER'].includes(item.metodologia))"
                  v-model="metodologia"
                  @change="consultarAvanceEtapas()">
                  <option value="">Seleccione...</option>
                  <option value="PDCA">PDCA</option>
                  <option value="DMAIC">DMAIC</option>
                  <option value="GONHER">GONHER</option>
                </select>
              </div>
            </div>

            <div class="gs-bloque-paso" style="flex: 1;">
              <h6 class="gs-paso-titulo">
                <span class="gs-paso-numero">4</span>
                Etapa y fases
              </h6>
              <div class="gs-campo-inline">
                <label class="gs-campo-inline-label">Etapa</label>
                <select
                  :disabled="metodologia==''"
                  v-model="select_etapa"
                  @change="consultarFaseXetapaSeleccionada(),fasesUtilizadas()">
                  <option value="">Seleccione..</option>
                  <option v-for="etapa in etapas" :value="etapa.id+'<->'+etapa.etapa">{{etapa.etapa}}</option>
                </select>
              </div>

              <template v-if="fases_etapa.length>0">
                <div class="gs-ficha-equipo">
                  <span class="gs-ficha-dato"><strong>Fases disponibles</strong></span>
                </div>
                <ul class="gs-lista-checks">
                  <li v-for="fase in fases_etapa" :key="fase.fase">
                    <label class="gs-check-fila">
                      <input v-model="fases_seleccionadas" :value="fase.fase" type="checkbox" :disabled="faseUsada(fase.fase)" />
                      <span>{{fase.fase}}</span>
                    </label>
                  </li>
                </ul>
              </template>
              <div v-else class="gs-estado-vacio-tarjeta">
                Seleccione Etapa para visualizar las Fases
              </div>
            </div>
          </div>

          <div class="gs-tarjeta-historial gs-col-historial">
            <h6 class="gs-historial-titulo">Historial asistencia, etapas y fases</h6>

            <div class="gs-progreso-contenedor">
              <span class="gs-progreso-etiqueta">Avance Proyecto</span>
              <div class="gs-progreso-track">
                <div class="gs-progreso-barra" :style="'width:' + porcetajeTotal() + '!important;'" v-cloak>
                  <span class="gs-progreso-texto">{{porcetajeTotal()}}</span>
                </div>
              </div>
            </div>

            <div class="gs-tabla-scroll">
              <table class="gs-tabla" :class="{'tabla-completada': seguimiento_completado>=100}">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th style="width: 105px;">Fecha</th>
                    <th style="width: 120px;">Etapa</th>
                    <th>Fase</th>
                    <th style="width: 110px; text-align: center;">% Asistencia</th>
                    <th style="width: 115px; text-align: center;">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(seguimiento,index) in seguimiento_session"
                    :key="index"
                    :class="{'fila-actualizando': index_session_actualizar==index && actualizar_session}">
                    <th style="text-align: center;">{{index+1}}</th>
                    <td style="white-space: nowrap;">{{cambiarformato(seguimiento.fecha)}}</td>
                    <td>
                      <span class="gs-badge-etapa">{{tomandoEtapa(seguimiento.etapa)}}</span>
                    </td>
                    <td>
                      <ul class="gs-lista-fases-celda">
                        <li v-for="(fase, faseIndex) in convertirArregloFase(seguimiento.fase)" :key="faseIndex">
                          {{fase}}
                        </li>
                      </ul>
                    </td>
                    <td style="text-align: center;">
                      <span class="gs-badge-asistencia">{{seguimiento.porcentaje_asistencia}} %</span>
                    </td>
                    <td style="text-align: center;">
                      <div v-if="!actualizar_compromiso && !actualizar_session" class="gs-acciones-tabla">
                        <button type="button" class="gs-btn-tabla editar" @click="actualizarSession(index,seguimiento.id)">
                          <i class="bi bi-arrow-clockwise"></i> Actualizar
                        </button>
                        <button type="button" class="gs-btn-tabla eliminar" @click="eliminarGestionSession(seguimiento.id)">
                          <i class="bi bi-trash-fill"></i> Eliminar
                        </button>
                      </div>
                      <div v-if="!actualizar_compromiso && actualizar_session" class="gs-acciones-tabla">
                        <button v-if="index_session_actualizar===index" type="button" class="gs-btn-tabla cancelar" @click="reseteandoDatos()">
                          <i class="bi bi-x-lg"></i> Cancelar
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="seguimiento_session.length<=0">
                    <td colspan="6" style="text-align: center; color: #94a3b8; padding: 2rem;">
                      Sin seguimiento registrado
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div v-if="!agregar_compromiso && !actualizar_compromiso" class="gs-barra-guardado">
          <span v-if="seguimiento_completado>=100 && !actualizar_session" class="gs-aviso-cierre">
            <i class="bi bi-info-circle-fill me-1"></i>
            Listo para cerrarse, no olvide cargar la presentación.
          </span>

          <button v-if="seguimiento_completado>=100 && !actualizar_session" type="button" class="gs-btn-principal finalizar" @click="cerrarProyecto()">
            <i class="bi bi-floppy"></i> Cerrar proyecto
          </button>
          <button v-else-if="actualizar_session" type="button" class="gs-btn-principal actualizar" @click="guardarActualizarSession('Actualizar')">
            <i class="bi bi-floppy"></i> Actualizar
          </button>
          <button v-else type="button" class="gs-btn-principal guardar" @click="guardarActualizarSession('Guardar')">
            <i class="bi bi-floppy-fill"></i> Guardar
          </button>
        </div>

        <!-- COMPROMISOS Y JUNTAS DE ARRANQUE -->
        <div class="gs-grid-secundario" v-if="select_session_equipo.length>0">
          <!-- COMPROMISOS -->
          <div class="gs-panel-seccion">
            <div class="gs-panel-header">
              <h6 class="gs-panel-titulo">
                Compromisos
                <span class="gs-panel-subtitulo" v-show="select_session_equipo.split('<->')[1]">
                  ({{select_session_equipo.split('<->')[1]}})
                </span>
              </h6>
              <button type="button" class="gs-btn-nuevo-compromiso" @click="agregarCompromiso()">
                <i class="bi bi-plus-circle"></i> Nuevo Compromiso
              </button>
            </div>

            <div class="gs-tabla-sub-scroll">
              <table class="gs-tabla-sub">
                <thead>
                  <tr>
                    <th style="width: 170px;">#</th>
                    <th>Compromiso</th>
                    <th>Responsable</th>
                    <th style="width: 130px;">Fecha</th>
                    <th style="width: 95px;">Estatus</th>
                    <th style="width: 95px; text-align: center;">Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="agregar_compromiso" class="fila-nueva">
                    <td>
                      <div class="gs-acciones-inline">
                        <button type="button" class="gs-btn-mini cancelar" @click="cancelarCompromiso()">
                          <i class="bi bi-x-lg"></i> Cancelar
                        </button>
                        <button type="button" class="gs-btn-mini guardar" @click="guardarCompromiso()">
                          <i class="bi bi-floppy-fill"></i> Guardar
                        </button>
                      </div>
                    </td>
                    <td>
                      <input v-model="compromiso" type="text" class="gs-input-celda" placeholder="Descripción..." />
                    </td>
                    <td>
                      <select v-model="responsable_compromiso" class="gs-select-celda">
                        <option value="" disabled>Seleccione responsable</option>
                        <option v-for="integrante in EADIntegrantes" :value="integrante.id">{{integrante.colaborador}}</option>
                      </select>
                    </td>
                    <td>
                      <input v-model="fecha_compromiso" type="date" class="gs-input-celda" />
                    </td>
                    <td>0%</td>
                    <td></td>
                  </tr>

                  <tr v-if="compromisos.length>0"
                    v-for="(commitment,index) in compromisos"
                    :key="index"
                    :class="{'fila-editando': actualizar_compromiso && input_actualizar==(index+1)}">
                    <th>
                      <div class="gs-acciones-inline" style="align-items: center;">
                        <span>{{index+1}}</span>
                        <button v-if="!actualizar_compromiso" type="button" class="gs-btn-mini editar" @click="actualizarCompromiso(index+1)">
                          <i class="bi bi-arrow-clockwise"></i> Actualizar
                        </button>
                        <button v-if="actualizar_compromiso===true && input_actualizar==(index+1)" type="button" class="gs-btn-mini cancelar" @click="cancelarActualizarCompromiso()">
                          <i class="bi bi-x-lg"></i> Cancelar
                        </button>
                        <button v-if="actualizar_compromiso===true && input_actualizar==(index+1)" type="button" class="gs-btn-mini guardar" @click="actualizandoCompromiso(commitment.id)">
                          <i class="bi bi-floppy-fill"></i> Guardar
                        </button>
                      </div>
                    </th>
                    <td>
                      <input v-if="actualizar_compromiso && input_actualizar==(index+1)" v-model="compromiso" type="text" class="gs-input-celda" />
                      <span v-else>{{commitment.compromiso}}</span>
                    </td>
                    <td>
                      <select v-model="responsable_compromiso" v-if="actualizar_compromiso && input_actualizar==(index+1)" class="gs-select-celda">
                        <option value="" disabled>Seleccione responsable</option>
                        <option v-for="integrante in EADIntegrantes" :value="integrante.id">{{integrante.colaborador}}</option>
                      </select>
                      <span v-else>{{commitment.nombre_responsable}}</span>
                    </td>
                    <td style="white-space: nowrap;">
                      <input v-if="actualizar_compromiso && input_actualizar==(index+1)" v-model="fecha_compromiso" type="date" class="gs-input-celda" />
                      <span v-else>{{cambiarformato(commitment.fecha)}}</span>
                    </td>
                    <td>
                      <span v-if="actualizar_compromiso && input_actualizar==(index+1)">{{commitment.estatus}} %</span>
                      <select :id="'selectPorcentaje'+commitment.id" class="gs-select-celda" @change="actualizarPorcentajeCompromiso(commitment.id)" :key="commitment.id" v-else>
                        <option value="0" disabled>0 %</option>
                        <option v-for="valor in porcentaje" :value="valor" :selected="valor == commitment.estatus">{{valor}} %</option>
                      </select>
                    </td>
                    <td style="text-align: center;">
                      <button v-if="!actualizar_compromiso" type="button" class="gs-btn-mini eliminar" @click="eliminarCompromiso(commitment.id)">
                        <i class="bi bi-trash-fill"></i> Eliminar
                      </button>
                    </td>
                  </tr>

                  <tr v-else>
                    <td colspan="6" class="gs-celda-vacia">
                      Equipo <strong>{{select_session_equipo.split('<->')[1]}}</strong> no cuenta con compromisos
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- JUNTAS DE ARRANQUE -->
          <div class="gs-panel-seccion">
            <div class="gs-panel-header">
              <h6 class="gs-panel-titulo">
                Juntas de Arranque
                <span class="gs-panel-subtitulo" v-show="select_session_equipo.split('<->')[1]">
                  ({{select_session_equipo.split('<->')[1]}})
                </span>
              </h6>
            </div>

            <div class="gs-tabla-sub-scroll">
              <table class="gs-tabla-sub" style="text-align: center;">
                <thead>
                  <tr>
                    <th style="width: 50px; text-align: center;">#</th>
                    <th style="text-align: center;">Asistencia</th>
                    <th style="text-align: center;">Hora Inicial</th>
                    <th style="text-align: center;">Hora Final</th>
                    <th style="text-align: center;">Tiempo</th>
                    <th style="text-align: center;">Fotografía</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="justasArranque.length>0" v-for="(juntas,index) in justasArranque" :key="index" class="fila-junta">
                    <td>{{index+1}}</td>
                    <td>{{juntas.asistencia}}</td>
                    <td>{{juntas.hora_inicial}}</td>
                    <td>{{juntas.hora_final}}</td>
                    <td>{{juntas.total_tiempo}}</td>
                    <td>{{juntas.fotografia}}</td>
                  </tr>
                  <tr v-else>
                    <td colspan="6" class="gs-celda-vacia">
                      Equipo <strong>{{select_session_equipo.split('<->')[1]}}</strong> no cuenta con juntas de arranque
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="row" v-if="select_session_equipo.length>0">
          <div class="col-12">
            <div class="row barra-gris d-flex align-content-center mb-2">
              <h6 class="text-center pasos mt-2">Impactos Ambientales <label v-show="select_session_equipo.split('<->')[1]">({{select_session_equipo.split('<->')[1]}})</label></h6>
            </div>
            <div class="col-12">
              <div class="col-12" style="font-size:0.8em">
                <?php include("templateImpactosAmbientales.php") ?>
              </div>
            </div>
          </div>
        </div>

        <!--KPI Inicio-->
        <div class="col-12 text-center" v-if="select_session_equipo.length>0">
          <div class="row barra-gris d-flex align-content-center mb-2" style="height:40px;">
            <h6 class="text-center pasos mt-2"> Gráfica KPI <label v-show="select_session_equipo.split('<->')[1]">({{select_session_equipo.split('<->')[1]}})</label></h6>
            <!--<div style="display: flex justify-content: center gap: 25px">
                                <label><input type="checkbox" name="pilaresEstrategicos" value="Cliente (CL)">Cliente (CL)</label>
                                <label><input type="checkbox" name="pilaresEstrategicos" value="Excelencia Operativa (EO)">Excelencia Operativa (EO)</label>
                                <label><input type="checkbox" name="pilaresEstrategicos" value="Capital Humano (CH)">Capital Humano (CH)</label>
                                <label><input type="checkbox" name="pilaresEstrategicos" value="Investigación y Desarrollo (I+D)">Investigación y Desarrollo (I+D)</label>
                            </div>
                            <div style="display: flex justify-content: center gap: 25px" hidden>
                                <label><input type="checkbox" name="objetivosEstrategicos" value="Experiencia del Cliente (EC)">Experiencia del Cliente (EC)</label>
                                <label><input type="checkbox" name="objetivosEstrategicos" value="Crecimiento de Ventas Nac. y Exp. (CV)">Crecimiento de Ventas Nac. y Exp. (CV)</label>
                            </div>-->
          </div>
          <!--Serena, te quedaste aquí. ^^^ Agregar el checkbox con v-for y verificar que la consulta si te traiga los pilares.-->
          <div class="offset-4 col-4 rounded-bottom  py-2" style="background: #e7f0e0;">

            <!-- Botón centrado -->
            <div class="text-center">
              <button
                class="btn btn-success btn-boton px-2 py-0"
                @click="abriModalKPI()"
                style="font-size:0.7em">
                <i class="bi bi-plus-circle"></i>
                Agregar/Actualizar Datos KPI
              </button>
            </div>

            <!-- Información alineada a la derecha -->
            <div class="text-start pb-0 bt-2">
              <span
                class="badge bg-primary"
                style="font-size:0.5em;">
                {{ pilaresGuardadosString }}
              </span>

              <span
                class="badge bg-dark ms-3"
                style="font-size:0.5em;">
                {{ tGrafica }}
              </span>
            </div>

          </div>
          <div class="col-1">
            <button class="btn btn-primary" @click="abriModalGraficaFullKPI()" title="Grafica en toda la pantalla"><i class="bi bi-arrows-angle-expand"></i></button>
          </div>
          <canvas style="width:100%" id="canvaKPI"></canvas>
        </div>
        <!--KPI Final-->

        <!--MODAL DOCUMENTO--->
        <!-- Modal Eliminar/Actualizar Documento del Proyecto-->
        <div class="modal fade" id="modal" tabindex="-1"
          aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content modal-documentos">

              <div class="modal-header modal-documentos-header">
                <div>
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="modal-icon">
                      <i class="bi bi-folder2-open"></i>
                    </span>
                    <span class="text-uppercase small fw-semibold opacity-75">
                      Gestión documental
                    </span>
                  </div>

                  <h5 class="modal-title fw-bold mb-0" id="exampleModalLabel">
                    Documentos
                  </h5>

                  <small class="opacity-75">
                    Equipo: {{select_session_equipo.split('<->')[1]}}
                  </small>
                </div>

                <button type="button" class="btn-close btn-close-white"
                  data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body modal-documentos-body">
                <form @submit.prevent="uploadFile('Presentacion')">
                  <div class="seccion-carga-documento mb-4">
                    <div class="seccion-titulo mb-3">
                      <div>
                        <h6 class="fw-bold mb-1">
                          <i class="bi bi-cloud-arrow-up me-2"></i>
                          Agregar documento
                        </h6>
                        <small class="text-secondary">
                          Selecciona el proyecto, periodo y archivo que deseas adjuntar.
                        </small>
                      </div>
                    </div>

                    <div class="row g-3 align-items-end">
                      <div class="col-12 col-lg-5">
                        <label class="form-label">
                          Nombre del proyecto
                        </label>

                        <select class="form-select"
                          v-model="doc_nombre_proyecto"
                          required
                          :disabled="bloquear_nombre_proyecto">

                          <option value="" disabled>
                            Seleccione proyecto...
                          </option>

                          <option v-for="proyecto in proyectos_equipo_modal"
                            :key="proyecto.nombre"
                            :value="proyecto.nombre">
                            {{ proyecto.nombre }}
                          </option>
                        </select>
                      </div>

                      <div class="col-12 col-md-6 col-lg-3">
                        <label class="form-label">
                          Año y periodo
                        </label>

                        <select class="form-select"
                          v-model="doc_anio_periodo" required>

                          <option value="" disabled>
                            Seleccione periodo...
                          </option>

                          <option v-for="opcion in opciones_periodos"
                            :key="opcion" :value="opcion">
                            {{ opcion }}
                          </option>
                        </select>
                      </div>

                      <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label">
                          Archivo adjunto
                        </label>

                        <input type="file"
                          id="input_file_seguimiento"
                          @change="varificandoSelecionSeguimiento()"
                          ref="ref_imagen_presentacion"
                          multiple
                          accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.rar,.zip"
                          class="form-control"
                          required />
                      </div>

                    </div>

                    <div class="d-flex justify-content-end mt-3">
                      <button
                        v-if="existeImagenSeleccionada && login!=true"
                        type="submit"
                        class="btn btn-primary px-4 fw-semibold">

                        <i class="bi bi-upload me-2"></i>
                        Subir documento
                      </button>
                    </div>

                    <div v-if="login==true"
                      class="estado-subida mt-3">

                      <img src="img/loading.gif" width="35" />
                      <span class="fw-semibold">Subiendo documento...</span>
                    </div>

                  </div>

                  <div v-if="documento_session.length > 0">
                    <div class="d-flex justify-content-between
                                            align-items-center mb-3">

                      <div>
                        <h6 class="fw-bold mb-1">
                          <i class="bi bi-files me-2"></i>
                          Documentos registrados
                        </h6>

                        <small class="text-secondary">
                          Consulta y administra los archivos del equipo.
                        </small>
                      </div>

                      <span class="contador-documentos">
                        {{ documento_session.length }} archivos
                      </span>

                    </div>

                    <div class="documento-card mb-3"
                      v-for="(archivos,index) in documento_session"
                      :key="index">

                      <div class="documento-card-header">
                        <div class="d-flex align-items-center gap-2">
                          <span class="documento-icon">
                            <i class="bi bi-file-earmark-text"></i>
                          </span>

                          <div>
                            <span class="fw-bold">
                              Documento {{ index+1 }}
                            </span>
                            <small class="d-block text-secondary">
                              Información del archivo
                            </small>
                          </div>
                        </div>

                        <div class="d-flex gap-2">

                          <button
                            v-if="index_documento_editar !== index"
                            type="button"
                            class="btn btn-outline-primary btn-sm"
                            @click="habilitarEdicionDocumento(index)"
                            title="Editar información">

                            <i class="bi bi-pencil-square me-1"></i>
                            Editar
                          </button>

                          <template v-else>
                            <button
                              type="button"
                              class="btn btn-success btn-sm"
                              @click="actualizarDocumento(archivos, index)"
                              title="Guardar cambios">

                              <i class="bi bi-check-lg me-1"></i>
                              Guardar
                            </button>

                            <button
                              type="button"
                              class="btn btn-outline-secondary btn-sm"
                              @click="cancelarEdicionDocumento()"
                              title="Cancelar edición">
                              <i class="bi bi-x-lg me-1"></i>
                              Cancelar
                            </button>
                          </template>

                          <button
                            type="button"
                            class="btn btn-outline-danger btn-sm"
                            @click="eliminarDocumento(archivos.ruta || archivos, 'Presentacion')"
                            title="Eliminar documento">

                            <i class="bi bi-trash3"></i>
                          </button>

                        </div>
                      </div>

                      <div class="row g-3 p-3 align-items-end ">

                        <div class="col-12 col-lg-5">
                          <label class="form-label">
                            Nombre del proyecto
                          </label>

                          <div v-if="index_documento_editar !== index" class="small text-secondary fw-medium py-1">
                            {{ archivos?.proyecto || "Sin proyecto asignado" }}
                          </div>

                          <div v-else class="input-group input-group-sm">
                            <select
                              v-if="!modo_nuevo_proyecto_edicion || index_documento_editar !== index"
                              class="form-select"
                              v-model="archivos.proyecto"
                              :disabled="index_documento_editar !== index">

                              <option value="" disabled>
                                Seleccione...
                              </option>

                              <option value="Sin Proyecto">
                                Sin Proyecto
                              </option>

                              <option
                                v-for="proyecto in proyectos_equipo_modal"
                                :key="proyecto.nombre"
                                :value="proyecto.nombre">
                                {{ proyecto.nombre }}
                              </option>
                            </select>

                            <input
                              v-else
                              type="text"
                              class="form-control"
                              v-model="archivos.proyecto"
                              placeholder="Nuevo proyecto...">

                            <button
                              type="button"
                              class="btn btn-outline-secondary"
                              @click="modo_nuevo_proyecto_edicion = !modo_nuevo_proyecto_edicion"
                              :title="modo_nuevo_proyecto_edicion ? 'Elegir proyecto existente' : 'Nuevo nombre proyecto'">
                              <i class="bi" :class="modo_nuevo_proyecto_edicion ? 'bi-list-ul' : 'bi-plus-lg'"></i>
                            </button>
                          </div>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-3">
                          <label class="form-label">
                            Año y periodo
                          </label>

                          <div v-if="index_documento_editar !== index" class="small text-secondary fw-medium py-1">
                            {{ archivos?.anio_periodo || "Sin periodo" }}
                          </div>

                          <select
                            v-else
                            class="form-select"
                            v-model="archivos.anio_periodo"
                            :disabled="index_documento_editar !== index">

                            <option value="" disabled>
                              Seleccione...
                            </option>

                            <option
                              v-for="opcion in opciones_periodos"
                              :key="opcion"
                              :value="opcion">
                              {{ opcion }}
                            </option>
                          </select>
                        </div>

                        <div class="col-12 col-sm-6 col-lg-4" v-if="fechas_cierre_equipo.length>0">
                          <label class="form-label">
                            Fecha de cierre
                          </label>

                          <div v-if="index_documento_editar !== index" class="small text-secondary fw-medium py-1">
                            {{ archivos?.fecha_cierre || "Sin fecha de cierre" }}
                          </div>

                          <select
                            v-else
                            class="form-select"
                            v-model="archivos.fecha_cierre"
                            :disabled="index_documento_editar !== index">

                            <option value="" disabled>
                              Seleccione fecha...
                            </option>

                            <option
                              v-for="fecha in fechas_cierre_equipo"
                              :key="fecha"
                              :value="fecha">
                              {{ fecha }}
                            </option>
                          </select>
                        </div>

                      </div>

                      <!-- VISTA PREVIA -->
                      <div class="documento-preview">

                        <div class="documento-preview-title">
                          <i class="bi bi-eye me-2"></i>
                          Vista previa del archivo
                        </div>

                        <!-- JPG / PNG -->
                        <div
                          v-if="['png','jpg','jpeg'].includes(archivos.ruta.slice(archivos.ruta.lastIndexOf('.') + 1).toLowerCase())"
                          class="text-center">

                          <img
                            :src="archivos.ruta"
                            class="preview-imagen">
                        </div>

                        <!-- PDF -->
                        <div
                          v-else-if="archivos.ruta.slice(archivos.ruta.lastIndexOf('.') + 1).toLowerCase() == 'pdf'">

                          <iframe
                            :src="archivos.ruta"
                            class="preview-pdf">
                          </iframe>
                        </div>

                        <!-- WORD -->
                        <div
                          v-else-if="['doc','docx'].includes(archivos.ruta.slice(archivos.ruta.lastIndexOf('.') + 1).toLowerCase())"
                          class="preview-archivo">

                          <i class="bi bi-file-earmark-word text-primary"></i>
                          <a :href="archivos.ruta"
                            :download="archivos.ruta.slice(archivos.ruta.lastIndexOf('/')+1)">
                            Descargar documento Word
                          </a>
                        </div>

                        <!-- EXCEL -->
                        <div
                          v-else-if="['xls','xlsx'].includes(archivos.ruta.slice(archivos.ruta.lastIndexOf('.') + 1).toLowerCase())"
                          class="preview-archivo">

                          <i class="bi bi-file-earmark-excel text-success"></i>
                          <a :href="archivos.ruta"
                            :download="archivos.ruta.slice(archivos.ruta.lastIndexOf('/')+1)">
                            Descargar archivo Excel
                          </a>
                        </div>

                        <!-- POWERPOINT -->
                        <div
                          v-else-if="['ppt','pptx'].includes(archivos.ruta.slice(archivos.ruta.lastIndexOf('.') + 1).toLowerCase())"
                          class="preview-archivo">

                          <i class="bi bi-file-earmark-ppt text-danger"></i>
                          <a :href="archivos.ruta"
                            :download="archivos.ruta.slice(archivos.ruta.lastIndexOf('/')+1)">
                            Descargar presentación
                          </a>
                        </div>

                        <!-- RAR / ZIP -->
                        <div
                          v-else-if="['rar','zip'].includes(archivos.ruta.slice(archivos.ruta.lastIndexOf('.') + 1).toLowerCase())"
                          class="preview-archivo">

                          <i class="bi bi-file-earmark-zip text-warning"></i>
                          <a :href="archivos.ruta"
                            :download="archivos.ruta.slice(archivos.ruta.lastIndexOf('/')+1)">
                            Descargar archivo comprimido
                          </a>
                        </div>

                        <div class="text-center mt-3">
                          <small class="text-secondary">
                            {{ archivos.ruta.slice(archivos.ruta.lastIndexOf('/')+1) }}
                          </small>
                        </div>

                      </div>

                    </div>
                  </div>

                  <!-- SIN DOCUMENTOS -->
                  <div v-else class="estado-vacio">
                    <i class="bi bi-folder2-open"></i>
                    <h6>No hay documentos registrados</h6>
                    <small>Los archivos que agregues aparecerán aquí.</small>
                  </div>

                </form>
              </div>

              <!-- PIE -->
              <div class="modal-footer modal-documentos-footer">
                <button type="button"
                  class="btn btn-light border px-4"
                  data-bs-dismiss="modal">
                  <i class="bi bi-x-lg me-1"></i>
                  Cerrar
                </button>
              </div>

            </div>
          </div>
        </div>

        <!--Fin Modal subir seguimiento-->

        <!--MODAL DEFINICION DE PROYECTOS--->
        <!-- Modal Eliminar/Actualizar Documento del Definición de Proyectos-->
        <div class="modal fade" id="modalDefinicionProyectos" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Definición de proyectos {{seleccion_eds_areas}} Documento/s <b>{{select_session_equipo.split('<->')[1]}}</b></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div class="text-center">
                  <form @submit.prevent="uploadFile('DefinicionProyectos')">
                    <div class="col-12">
                      <div class="custom-file mt-2 mb-3">
                        <input type="file" id="input_file_def_proyectos" @change="varificandoSelecionDefinicionProyectos()" ref="ref_documentos_definicion_proyectos" multiple accept="*.jpg/*.png/*.pdf/*.doc/*.docx/*.ppt/*.pptx/*.xls/*.xlsx" class="btn btn-secondary  ms-2 p-0" required />
                      </div>
                    </div>
                    <div class="col-12" v-if="existeDocumentoSeleccionadaDefinicionProyectos && login!=true">
                      <button type="submit" name="upload" class="btn btn-primary">Subir Archivos </button>
                    </div>
                    <div v-if="login==true" class="d-flex justify-content-center">
                      <div>
                        <img class="mx-auto" style="width:50px;" src="img/loading.gif" /><label>Subiendo...</label>
                      </div>
                    </div>

                    <!-- Mostrando los archivos cargados SEGUIMIENTO-->
                    <div v-if="documento_definicion.length>0">
                      <hr>
                      <div class="col-12" v-for="(archivos,index) in documento_definicion">
                        <div class="row">
                          <span class="badge bg-secondary">Documento {{index+1}}</span><br>
                          <div class="mt-1">
                            <button type="button" class="btn btn-danger" @click="eliminarDocumento(archivos,'DefinicionProyectos')" style="font-size:14px;">Eliminar</button>
                          </div>
                        </div>
                        <!--Mostar los JPG y PNG-->
                        <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='png' || archivos.slice(archivos.lastIndexOf('.') + 1)=='jpg'" class="col-12 text-center">
                          {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br>
                          <img :src="documento_definicion[index]" style="width:50%" class="mb-5"></img>
                        </div>
                        <!--Mostrar PDF-->
                        <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='pdf'" class="col-12 text-center">
                          {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br>
                          <iframe :src="documento_definicion[index]" style="width:100%;height:500px;" class="mb-5"></iframe>
                        </div>
                        <!--Mostrar Word-->
                        <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='doc' || archivos.slice(archivos.lastIndexOf('.') + 1)=='docx'" class="col-12 text-center">
                          {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br><!--obtengo el nombre del documento con extension-->
                          <a :href="archivos" :download="nombre_de_descarga">
                            <img src="img/word.png" style="width:200px" class="mb-5"></img>
                          </a>
                        </div>
                        <!--Mostrar Excel-->
                        <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='xls' || archivos.slice(archivos.lastIndexOf('.') + 1)=='xlsx'" class="col-12 text-center">
                          {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br><!--obtengo el nombre del documento con extension-->
                          <a :href="archivos" :download="nombre_de_descarga">
                            <img src="img/excel.png" style="width:200px" class="mb-5"></img>
                          </a>
                        </div>
                        <!--Mostrar Power Point -->
                        <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase()=='ppt' || archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase()=='pptx'" class="col-12 text-center">
                          {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br> <!--obtengo el nombre del documento con extension-->
                          <a :href="archivos" :download="nombre_de_descarga">
                            <img src="img/powerpoint.png" style="width:200px" class="mb-5"></img>
                          </a>
                        </div>
                        <!--Mostrar .RAR-->
                        <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='rar'" class="col-12 text-center">
                          {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br> <!--obtengo el nombre del documento con extension-->
                          <a :href="archivos" :download="nombre_de_descarga">
                            <img src="img/rar.png" style="width:200px" class="mb-5"></img>
                          </a>
                        </div>
                        <!--Mostrar .RAR-->
                        <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='zip'" class="col-12 text-center">
                          {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br> <!--obtengo el nombre del documento con extension-->
                          <a :href="archivos" :download="nombre_de_descarga">
                            <img src="img/zip.png" style="width:200px" class="mb-5"></img>
                          </a>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
        <!--Fin Modal subir seguimiento-->


        <!-- Inicio Modal KPIS-->
        <div class="modal fade" id="modalKPI" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
          <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Seguimiento KPI's</b></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" @click="comparaPilares()" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div v-if="select_session_equipo.length>0">
                  <div class="row">
                    <div class="col-12 d-flex flex-column  justify-content-center align-items-center p-4">
                      <!-- TARJETA KPIS -->
                      <div class="tarjeta_kpis col-12  text-center m-2">
                        <div class="input-group mb-3" style="min-width:270px;">
                          <label class="input-group-text w-25" style="font-size:0.8em">Nom. Indicador</label>
                          <input type="text" class="form-control" v-model="nombre_indicador" style="font-size:0.8em" :disabled="seguimientoKPIs.length>0  && actualizar_kpi!='nombre_indicador'" />
                          <div>
                            <button class="btn-up" title="Actualizar" v-if="seguimientoKPIs.length>0 && actualizar_kpi==false" @click="updateBanderaKpi('nombre_indicador')"><i class="bi bi-arrow-up-circle"></i></button>
                            <button class="btn-save" v-if="actualizar_kpi=='nombre_indicador'" @click="updateKpi()"><i class="bi bi-floppy"></i></button>
                            <button class="btn-cancelar" v-if="actualizar_kpi=='nombre_indicador'" @click="cancelarKpi()"><i class="bi bi-x-circle"></i></button>
                          </div>
                        </div>
                        <div class="input-group mb-3" style="min-width:270px">
                          <label class="input-group-text w-25" style="font-size:0.8em">Tipo Gráfica</label>
                          <select class="form-select" v-model="tGrafica" style="font-size:0.8em" :disabled="seguimientoKPIs.length>0  && actualizar_kpi!='tipo'">
                            <option value="" disabled>Seleccione..</option>
                            <option value="Decremento">Decremento (Por debajo de la Meta Retadora)</option>
                            <option value="Incremento">Incremento (Por encima de la Meta Retadora)</option>
                          </select>
                          <div>
                            <button class="btn-up" title="Actualizar" v-if="seguimientoKPIs.length>0 && actualizar_kpi==false" @click="updateBanderaKpi('tipo')"><i class="bi bi-arrow-up-circle"></i></button>
                            <button class="btn-save" v-if="actualizar_kpi=='tipo'" @click="updateKpi()"><i class="bi bi-floppy"></i></button>
                            <button class="btn-cancelar" v-if="actualizar_kpi=='tipo'" @click="cancelarKpi()"><i class="bi bi-x-circle"></i></button>
                          </div>
                        </div>
                        <div class="input-group mb-3" style="min-width:270px">
                          <label class="input-group-text w-25" style="font-size:0.8em">Tipo Unidad</label>
                          <input type="text" class="form-control" v-model="tipo_unidad" style="font-size:0.8em" :disabled="seguimientoKPIs.length>0 && actualizar_kpi!='unidad'" />
                          <div>
                            <button class="btn-up" title="Actualizar" v-if="seguimientoKPIs.length>0 && actualizar_kpi==false" @click="updateBanderaKpi('unidad')"><i class="bi bi-arrow-up-circle"></i></button>
                            <button class="btn-save" v-if="actualizar_kpi=='unidad'" @click="updateKpi()"><i class="bi bi-floppy"></i></button>
                            <button class="btn-cancelar" v-if="actualizar_kpi=='unidad'" @click="cancelarKpi()"><i class="bi bi-x-circle"></i></button>
                          </div>
                        </div>
                        <div class="input-group mb-3" style="min-width:270px">
                          <label class="input-group-text w-25" style="font-size:0.8em">Línea B.</label>
                          <input type="text" class="form-control" v-model="linea_base" @blur="convertirDecimal('linea_base')" style="font-size:0.8em" :disabled="seguimientoKPIs.length>0 && actualizar_kpi!='linea_base'" />
                          <div>
                            <button class="btn-up" title="Actualizar" v-if="seguimientoKPIs.length>0 && actualizar_kpi==false" @click="updateBanderaKpi('linea_base')"><i class="bi bi-arrow-up-circle"></i></button>
                            <button class="btn-save" v-if="actualizar_kpi=='linea_base'" @click="updateKpi()"><i class="bi bi-floppy"></i></button>
                            <button class="btn-cancelar" v-if="actualizar_kpi=='linea_base'" @click="cancelarKpi()"><i class="bi bi-x-circle"></i></button>
                          </div>
                        </div>
                        <div class="input-group mb-3" style="min-width:270px">
                          <label class="input-group-text w-25" style="font-size:0.8em">Entitlement </label>
                          <input type="text" class="form-control" v-model="entitlement" @blur="convertirDecimal('entitlement')" style="font-size:0.8em" :disabled="seguimientoKPIs.length>0 && actualizar_kpi!='entitlement'" />
                          <div>
                            <button class="btn-up" title="Actualizar" v-if="seguimientoKPIs.length>0 && actualizar_kpi==false" @click="updateBanderaKpi('entitlement')"><i class="bi bi-arrow-up-circle"></i></button>
                            <button class="btn-save" v-if="actualizar_kpi=='entitlement'" @click="updateKpi()"><i class="bi bi-floppy"></i></button>
                            <button class="btn-cancelar" v-if="actualizar_kpi=='entitlement'" @click="cancelarKpi()"><i class="bi bi-x-circle"></i></button>
                          </div>
                        </div>
                        <div class="input-group mb-3" style="min-width:270px">
                          <label class="input-group-text w-25" style="font-size:0.8em">Mta. Calc.</label>
                          <input type="text" class="form-control" v-model="meta_calculada" @blur="convertirDecimal('meta_calculada')" style="font-size:0.8em" :disabled="seguimientoKPIs.length>0 && actualizar_kpi!='meta_calculada'" />
                          <div>
                            <button class="btn-up" title="Actualizar" v-if="seguimientoKPIs.length>0 && actualizar_kpi==false" @click="updateBanderaKpi('meta_calculada')"><i class="bi bi-arrow-up-circle"></i></button>
                            <button class="btn-save" v-if="actualizar_kpi=='meta_calculada'" @click="updateKpi()"><i class="bi bi-floppy"></i></button>
                            <button class="btn-cancelar" v-if="actualizar_kpi=='meta_calculada'" @click="cancelarKpi()"><i class="bi bi-x-circle"></i></button>
                          </div>
                        </div>
                        <div class="input-group mb-3" style="min-width:270px">
                          <label class="input-group-text w-25" style="font-size:0.8em">Mta. Ret.</label>
                          <input type="text" class="form-control" v-model="meta_retadora" @blur="convertirDecimal('meta_retadora')" style="font-size:0.8em" :disabled="seguimientoKPIs.length>0 && actualizar_kpi!='meta_retadora'" />
                          <button class="btn-up" title="Actualizar" v-if="seguimientoKPIs.length>0 && actualizar_kpi==false" @click="updateBanderaKpi('meta_retadora')"><i class="bi bi-arrow-up-circle"></i></button>
                          <button class="btn-save" v-if="actualizar_kpi=='meta_retadora'" @click="updateKpi()"><i class="bi bi-floppy"></i></button>
                          <button class="btn-cancelar" v-if="actualizar_kpi=='meta_retadora'" @click="cancelarKpi()"><i class="bi bi-x-circle"></i></button>
                        </div>
                        <div :class="{ 'seccion_actulizar': !actualizar_kpi && actualizar_datoKPI}">
                          <div class="input-group mb-3" style="min-width:270px">
                            <label class="input-group-text w-25" style="font-size:0.8em">Año</label>
                            <select class="form-select" v-model="anio_kpi" style="font-size:0.8em" @change="semanasAnio()" :disabled="actualizar_kpi!=false">
                              <option v-for="anio in anios" :value="anio">{{anio}}</option>
                            </select>
                          </div>
                          <div class="input-group mb-3" style="min-width:270px">
                            <label class="input-group-text w-25" style="font-size:0.8em">Cerrar Mes</label>
                            <input type="checkbox" class="mx-2" v-model="checkMes" :disabled="actualizar_kpi!=false" />
                            <select class="form-select w-50" style="font-size:0.8em" v-model="mes_cierre" :disabled="!checkMes">
                              <option value="" disabled>Seleccione mes</option>
                              <option v-show="actualizar_datoKPI" value="">Deshacer Cierre</option>
                              <option v-for="mes in meses" :value="mes">{{mes}}</option>
                            </select>
                            <!--<label class="input-group-text w-15" style="font-size:0.8em">Dato Cierre</label>
                                                                                <input type="text" class="form-control" style="font-size:0.8em" :disabled="!checkMes"/>-->
                          </div>
                          <div class="input-group mb-3" style="min-width:270px">
                            <label class="input-group-text w-25" style="font-size:0.8em">Semana</label>
                            <select class="form-select" v-model="semana_kpi" style="font-size:0.8em" :disabled="actualizar_kpi!=false">
                              <option value="">Seleccione la semana</option>
                              <option v-for="semana in semanas_anio" :value="semana">{{semana}} Semana</option>
                            </select>
                          </div>

                          <div class="input-group mb-3" style="min-width:270px">
                            <label class="input-group-text w-25" style="font-size:0.8em">Dato</label>
                            <input type="text" class="form-control" v-model="dato_semanal" @blur="convertirDecimal('dato_semanal')" style="font-size:0.8em" :disabled="actualizar_kpi!=false" />
                          </div>
                        </div>
                        <button v-if="actualizar_kpi==false && actualizar_datoKPI==false" class="btn btn-success btn-boton py-0" style="font-size: 0.9em;" @click="guardarSeguimientoKPI()"><i class="bi bi-floppy-fill"></i> Guardar</button>
                        <button v-if="actualizar_kpi==false && actualizar_datoKPI==true" class="btn btn-warning btn-boton py-0 mt-3" style="font-size: 0.9em;" @click="guardarActualizacionDatoKPI()"><i class="bi bi-floppy-fill"></i> Actualizar</button>
                        <button v-if="actualizar_kpi==false && actualizar_datoKPI==true" class="btn btn-danger btn-boton py-0 ms-2 mt-3" style="font-size: 0.9em;" @click="cancelarDatosKPI()"><i class="bi bi-x-circle-fill"></i> Cancelar</button>
                      </div>
                      <!-- PILARES-->
                      <div class="tarjeta_kpisPilaresImpactos col-12 text-center m-2">
                        <div class=" text-center">
                          <span v-for="(pilar,index) in pilar_estrategico" :key="index">
                            <input type="checkbox" :id="pilar.pilarID" :value="pilar.pilarID" v-model="pilarSeleccionado" @change="buscarObjetivosDePilar($event, pilar.pilarID, pilar.pilarNombre)" /><label>{{ pilar.pilarNombre }}</label>
                          </span>
                          <span>
                            <ul class="text-start">
                              <li style="list-style: none; background-color: white" v-for="objetivo in objetivosEncontrados">
                                <input type="checkbox" :id="objetivo.objetivoID" :value="objetivo.objetivoID" v-model="objetivoSeleccionado" @change="guardarSeleccionados()" /><label>{{objetivo.objetivoNombre}}</label>
                              </li>
                            </ul>
                          </span>
                          <span v-if="banderaObjetivoGuardado" class="badge bg-success">Se guardaron los objetivo/s</span>
                        </div>
                      </div>
                    </div>
                    <!--Tabla registro KPIs-->
                    <div class="scroll2">
                      <table class="table table-bordered mt-2" style="font-size:0.7em">
                        <thead class="table-active">
                          <tr class="text-center">
                            <th scope="col">#</th>
                            <th scope="col">Año</th>
                            <th scope="col">Mes Cierre</th>
                            <th scope="col">Semana</th>
                            <th scope="col">Dato</th>
                            <th scope="col">Actualizar</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr class="align-middle" v-for="(seguimientokpi,index) in seguimientoKPIs.slice().reverse()">
                            <th scope="row" class="text-center">{{index+1}}</th>
                            <td class="text-center">{{seguimientokpi.anio}}</td>
                            <td class="text-center">{{seguimientokpi.mes_cierre}}</td>
                            <td class="text-center">{{seguimientokpi.semana}}</td>
                            <td>{{formatoNumero(seguimientokpi.dato_semanal)}}</td>
                            <td class="text-center">
                              <button v-if="actualizar_datoKPI==false && actualizar_kpi==false" class="btn btn-warning botones-actualizar me-5" v-if="actualizar_kpi==false" @click="asignarDatosKPI(index)">Actualizar</button>
                              <button v-if="actualizar_datoKPI==false && actualizar_kpi==false" class="btn btn-danger botones-eliminar me-5" v-if="actualizar_kpi==false" @click="eliminarDatoKPI(seguimientokpi.id,seguimientokpi.semana,parseFloat(seguimientokpi.dato_semanal).toFixed(2))">Eliminar</button>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <!--Tabla registro KPIs-->
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" @click="comparaPilares()" data-bs-dismiss="modal">Cerrar</button>
                </div>
              </div>
            </div>
          </div>
          <!--Fin Modal KPIS-->
          <!-- Inicio Modal GRAFICA KPIS VISTA FULL-->

        </div>
        <div class="modal fade" id="modalGraficaKPI" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-fullscreen p-5">
            <div class="modal-content">
              <div class="modal-header">
                <h6 class="modal-title" id="exampleModalLabel">Seguimiento KPI's</b></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
              <div class="modal-body">
                <div id="contenedorGraficaKPI"
                  style="position: relative; width: 100%; height: 70vh;">
                  <canvas id="canvaKPIFull"></canvas>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="ventana=='Capacitaciones'" class="ui-vista">
        <div class="cap-layout">
          <div class="ui-card">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-mortarboard-fill"></i>
                  Control de Capacitaciones
                </h6>
                <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                  <span style="font-size: 0.78rem; color: #64748b;">
                    Selecciona un área para consultar sus registros o crea una nueva capacitación.
                  </span>
                <?php } else { ?>
                  <span style="font-size: 0.78rem; color: #64748b;">
                    Área asignada: <strong><?php echo $_SESSION['area']; ?></strong>
                  </span>
                <?php } ?>
              </div>

              <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                  <span class="ui-badge ui-badge-neutro">
                    Área: {{ areaSeleccionada }}
                  </span>
                <?php } ?>
                <span class="ui-badge ui-badge-rojo">
                  {{ capacitacionesFiltradas.length }} registros
                </span>
                <button
                  type="button"
                  class="ui-btn ui-btn-exito"
                  @click="nuevaCapacitaciones()">
                  <i class="bi bi-plus-circle-fill"></i> Nueva Capacitación
                </button>
              </div>
            </div>

            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
              <div class="ui-card-body">
                <div class="cap-filtros-areas">
                  <button
                    type="button"
                    class="cap-pill-area"
                    :class="{ 'activo': areaSeleccionada === 'Todas' }"
                    @click="areaSeleccionada = 'Todas'">
                    <i class="bi bi-grid-fill"></i>
                    Todas
                  </button>

                  <button
                    v-for="area in areasCapacitaciones"
                    :key="area"
                    type="button"
                    class="cap-pill-area"
                    :class="{ 'activo': areaSeleccionada === area }"
                    @click="areaSeleccionada = area">
                    {{ area }}
                  </button>
                </div>
              </div>
            <?php } ?>
          </div>

          <div class="ui-card ui-card-neutra">
            <div class="ui-tabla-scroll">
              <table class="ui-tabla">
                <thead>
                  <tr>
                    <th class="centrado" style="width: 190px;">Acciones</th>
                    <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                      <th>Área</th>
                    <?php } ?>
                    <th class="centrado" style="width: 165px;">Fecha de capacitación</th>
                    <th>Nuevo ingresos</th>
                    <th class="centrado" style="width: 165px;">Evidencia</th>
                    <th class="centrado" style="width: 150px;">Fotografía</th>
                    <th class="centrado" style="width: 135px;">¿Se impartió?</th>
                    <th>Comentarios</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-show="nueva_capacitacion == true" class="cap-fila-nueva">
                    <td data-label="Acciones" class="centrado">
                      <div class="ui-acciones">
                        <button
                          type="button"
                          class="ui-btn-tabla editar"
                          style="background-color: #dcfce7; color: #166534; border-color: #86efac;"
                          @click="guardarCapacitacion('Nuevo')">
                          <i class="bi bi-floppy-fill"></i> Guardar
                        </button>
                        <button
                          type="button"
                          class="ui-btn-tabla eliminar"
                          @click="cancelarCapacitacion()">
                          <i class="bi bi-x-lg"></i> Cancelar
                        </button>
                      </div>
                    </td>

                    <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                      <td data-label="Área" class="ui-tabla-destacado">
                        <?php echo $_SESSION['area']; ?>
                      </td>
                    <?php } ?>

                    <td data-label="Fecha" class="centrado">
                      <input
                        v-model="fecha_capacitacion"
                        type="date"
                        class="ui-input cap-input-tabla"
                        @change="buscarDocumentos('Por Fecha',fecha_capacitacion), buscarDocumentos('EvidenciaFoto',fecha_capacitacion)" />
                    </td>

                    <td data-label="Nuevos ingresos">
                      <input
                        v-model="nuevos_ingresos"
                        type="text"
                        class="ui-input cap-input-tabla"
                        placeholder="Cantidad o nombres..." />
                    </td>

                    <td data-label="Evidencia" class="centrado">
                      <button
                        type="button"
                        class="cap-btn-archivo"
                        :class="{ 'con-archivos': cantNewDoc > 0 }"
                        @click="modalDocumentoCapacitacion(fecha_capacitacion)">
                        <i class="bi bi-file-earmark-arrow-up-fill"></i>
                        Documento/s ({{ cantNewDoc }})
                      </button>
                    </td>

                    <td data-label="Fotografía" class="centrado">
                      <button
                        type="button"
                        class="cap-btn-archivo"
                        :class="{ 'con-archivos': cantNewFoto > 0 }"
                        @click="modalEvFoto(fecha_capacitacion)">
                        <i class="bi bi-camera-fill"></i>
                        Foto/s ({{ cantNewFoto }})
                      </button>
                    </td>

                    <td data-label="¿Se impartió?" class="centrado">
                      <input
                        v-model="capacitacion_impartida"
                        type="text"
                        class="ui-input cap-input-tabla"
                        style="text-align: center;"
                        disabled />
                    </td>

                    <td data-label="Comentarios">
                      <input
                        v-model="comentarios_capacitacion"
                        type="text"
                        class="ui-input cap-input-tabla"
                        placeholder="Observaciones..." />
                    </td>
                  </tr>

                  <tr
                    v-for="capacitacion in capacitacionesFiltradas"
                    :key="capacitacion.id"
                    :class="{ 'cap-fila-editando': editarCapacitacion === capacitacion.id }">
                    <td data-label="Acciones" class="centrado">
                      <div class="ui-acciones">
                        <button
                          v-if="editarCapacitacion !== capacitacion.id"
                          type="button"
                          class="ui-btn-tabla editar"
                          @click="editCap(capacitacion)">
                          <i class="bi bi-pencil-fill"></i> Editar
                        </button>

                        <template v-if="editarCapacitacion === capacitacion.id">
                          <button
                            type="button"
                            class="ui-btn-tabla editar"
                            style="background-color: #dcfce7; color: #166534; border-color: #86efac;"
                            @click="guardarCapacitacion('Actualizar', capacitacion.id)">
                            <i class="bi bi-floppy-fill"></i> Guardar
                          </button>
                          <button
                            type="button"
                            class="ui-btn-tabla eliminar"
                            @click="cancelarEditar()">
                            <i class="bi bi-x-lg"></i> Cancelar
                          </button>
                        </template>
                      </div>
                    </td>

                    <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                      <td data-label="Área">
                        <span class="ui-badge ui-badge-neutro">{{ capacitacion.area }}</span>
                      </td>
                    <?php } ?>

                    <td data-label="Fecha de capacitacion" class="centrado">
                      <input
                        v-if="editarCapacitacion === capacitacion.id"
                        :id="'capacitacionFecha' + capacitacion.id"
                        :value="capacitacion.fecha"
                        type="date"
                        class="ui-input cap-input-tabla">
                      <span v-else class="ui-tabla-destacado">{{ capacitacion.fecha }}</span>
                    </td>

                    <td data-label="Nuevos ingresos">
                      <input
                        v-if="editarCapacitacion === capacitacion.id"
                        :id="'capacitacionIngreso' + capacitacion.id"
                        :value="capacitacion.ingresos"
                        type="text"
                        class="ui-input cap-input-tabla">
                      <span v-else class="ui-tabla-destacado">{{ capacitacion.ingresos }}</span>
                    </td>

                    <td data-label="Evidencia" class="centrado">
                      <button
                        type="button"
                        class="cap-btn-archivo"
                        :class="{ 'con-archivos': cantidadDocumentos[capacitacion.id] > 0 }"
                        @click="modalDocumentoCapacitacion(capacitacion.fecha, capacitacion.id, capacitacion.area)">
                        <i class="bi bi-file-earmark-arrow-up-fill"></i>
                        Documento/s ({{ cantidadDocumentos[capacitacion.id] ?? 0 }})
                      </button>
                    </td>

                    <td data-label="Fotografía" class="centrado">
                      <button
                        type="button"
                        class="cap-btn-archivo"
                        title="Foto evidencia de capacitación."
                        :class="{ 'con-archivos': cantidadFotos[capacitacion.id] > 0 }"
                        @click="modalEvFoto(capacitacion.fecha, capacitacion.id, capacitacion.area)">
                        <i class="bi bi-camera-fill"></i>
                        Foto/s ({{ cantidadFotos[capacitacion.id] ?? 0 }})
                      </button>
                    </td>

                    <td data-label="¿Se impartío?" class="centrado">
                      <span
                        v-if="cantidadDocumentos[capacitacion.id] > 0 || cantidadFotos[capacitacion.id] > 0"
                        class="ui-badge ui-badge-verde">
                        Sí
                      </span>
                      <span v-else class="ui-badge ui-badge-rojo">
                        No
                      </span>
                    </td>

                    <td data-label="Comentarios" class="cap-comentario-texto">
                      <input
                        v-if="editarCapacitacion === capacitacion.id"
                        :id="'capacitacionComentario' + capacitacion.id"
                        :value="capacitacion.comentario"
                        class="ui-input cap-input-tabla"
                        type="text">
                    </td>
                  </tr>

                  <tr v-if="!nueva_capacitacion && (!capacitacionesFiltradas || capacitacionesFiltradas.length === 0)">
                    <td colspan="8" class="ui-tabla-vacia">
                      No hay capacitaciones registradas para el filtro seleccionado
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modalEvFoto" tabindex="-1" aria-labelledby="modalEvFoto" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content modal-documentos">
              <div class="modal-header modal-documentos-header">
                <div>
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="modal-icon">
                      <i class="bi bi-camera-fill"></i>
                    </span>
                    <span class="text-uppercase small fw-semibold opacity-75">
                      Evidencia de capacitación
                    </span>
                  </div>
                  <h5 class="modal-title fw-bold mb-0" id="miModalLabel">
                    Evidencia Fotográfica
                  </h5>
                </div>
                <button
                  type="button"
                  class="btn-close btn-close-white"
                  data-bs-dismiss="modal"
                  aria-label="Cerrar"></button>
              </div>

              <div class="modal-body modal-documentos-body">
                <form @submit.prevent="uploadFile('EvidenciaFoto')" enctype="multipart/form-data">
                  <div class="cap-modal-upload-box">
                    <input
                      type="file"
                      id="fileInput"
                      class="form-control"
                      style="max-width: 420px;"
                      accept=".png, .jpg, .jpeg"
                      ref="ref_imagen_EvidenciaFoto" />
                    <button id="uploadBtn" class="ui-btn ui-btn-primario" type="submit">
                      <i class="bi bi-cloud-arrow-up-fill"></i> Subir Imagen
                    </button>
                  </div>

                  <div v-if="foto_capacitacion.length > 0" class="cap-modal-archivos-grid">
                    <div class="cap-archivo-item" v-for="(archivos, index) in foto_capacitacion" :key="index">
                      <div class="cap-archivo-header">
                        <span class="ui-badge ui-badge-neutro">Fotografía {{ index + 1 }}</span>
                        <button
                          type="button"
                          class="ui-btn-tabla eliminar"
                          @click="eliminarDocumento(archivos, 'EvidenciaFoto')">
                          <i class="bi bi-trash3-fill"></i> Eliminar
                        </button>
                      </div>

                      <div
                        v-if="['png', 'jpg', 'jpeg'].includes(archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase())"
                        class="cap-archivo-body">
                        <small class="d-block text-secondary mb-2">
                          {{ nombre_de_descarga = archivos.slice(archivos.lastIndexOf('/') + 1) }}
                        </small>
                        <img :src="foto_capacitacion[index]" class="preview-imagen" />
                      </div>
                    </div>
                  </div>

                  <div v-else class="estado-vacio">
                    <i class="bi bi-images"></i>
                    <h6>Sin fotografías registradas</h6>
                    <small>Las imágenes que subas aparecerán aquí.</small>
                  </div>
                </form>
              </div>

              <div class="modal-footer modal-documentos-footer">
                <button type="button" class="ui-btn ui-btn-secundario" data-bs-dismiss="modal">
                  Cerrar
                </button>
              </div>
            </div>
          </div>
        </div>

        <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content modal-documentos">
              <div class="modal-header modal-documentos-header">
                <div>
                  <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="modal-icon">
                      <i class="bi bi-folder2-open"></i>
                    </span>
                    <span class="text-uppercase small fw-semibold opacity-75">
                      Evidencia documental
                    </span>
                  </div>
                  <h5 class="modal-title fw-bold mb-0" id="exampleModalLabel">
                    Documento/s {{ fecha_ruta }}
                  </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>

              <div class="modal-body modal-documentos-body">
                <form @submit.prevent="uploadFile('Capacitacion')">
                  <div class="cap-modal-upload-box">
                    <input
                      type="file"
                      id="input_file_capacitacion"
                      @change="varificandoSelecionCapacitacion()"
                      ref="ref_imagen_capacitacion"
                      accept=".pdf, .doc, .docx, .ppt, .pptx, .xls, .xlsx"
                      multiple
                      class="form-control"
                      style="max-width: 460px;"
                      required />

                    <button
                      v-if="existeImagenSeleccionadaCapacitacion && login != true"
                      type="submit"
                      name="upload"
                      class="ui-btn ui-btn-primario">
                      <i class="bi bi-cloud-arrow-up-fill"></i> Subir Archivos
                    </button>

                    <div v-if="login == true" class="estado-subida">
                      <img src="img/loading.gif" width="32" />
                      <span class="fw-semibold">Subiendo archivos...</span>
                    </div>
                  </div>

                  <div v-if="documento_capacitacion.length > 0" class="cap-modal-archivos-grid">
                    <div class="cap-archivo-item" v-for="(archivos, index) in documento_capacitacion" :key="index">
                      <div class="cap-archivo-header">
                        <span class="ui-badge ui-badge-neutro">Documento {{ index + 1 }}</span>
                        <button
                          type="button"
                          class="ui-btn-tabla eliminar"
                          @click="eliminarDocumento(archivos, 'Capacitacion')">
                          <i class="bi bi-trash3-fill"></i> Eliminar
                        </button>
                      </div>

                      <div class="cap-archivo-body">
                        <small class="d-block text-secondary mb-2">
                          {{ nombre_de_descarga = archivos.slice(archivos.lastIndexOf('/') + 1) }}
                        </small>

                        <div v-if="['png', 'jpg', 'jpeg'].includes(archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase())">
                          <img :src="documento_capacitacion[index]" class="preview-imagen" />
                        </div>

                        <div v-else-if="archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase() == 'pdf'">
                          <iframe :src="documento_capacitacion[index]" class="preview-pdf"></iframe>
                        </div>

                        <div v-else-if="['doc', 'docx'].includes(archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase())" class="preview-archivo">
                          <i class="bi bi-file-earmark-word text-primary"></i>
                          <a :href="archivos" :download="nombre_de_descarga">Descargar documento Word</a>
                        </div>

                        <div v-else-if="['xls', 'xlsx'].includes(archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase())" class="preview-archivo">
                          <i class="bi bi-file-earmark-excel text-success"></i>
                          <a :href="archivos" :download="nombre_de_descarga">Descargar archivo Excel</a>
                        </div>

                        <div v-else-if="['ppt', 'pptx'].includes(archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase())" class="preview-archivo">
                          <i class="bi bi-file-earmark-ppt text-danger"></i>
                          <a :href="archivos" :download="nombre_de_descarga">Descargar presentación</a>
                        </div>

                        <div v-else-if="['rar', 'zip'].includes(archivos.slice(archivos.lastIndexOf('.') + 1).toLowerCase())" class="preview-archivo">
                          <i class="bi bi-file-earmark-zip text-warning"></i>
                          <a :href="archivos" :download="nombre_de_descarga">Descargar archivo comprimido</a>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div v-else class="estado-vacio">
                    <i class="bi bi-folder2-open"></i>
                    <h6>No hay documentos registrados</h6>
                    <small>Los archivos que agregues aparecerán aquí.</small>
                  </div>
                </form>
              </div>

              <div class="modal-footer modal-documentos-footer">
                <button type="button" class="ui-btn ui-btn-secundario" data-bs-dismiss="modal">Cerrar</button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- DOCUMENTOS EQUIPOS -->
      <div v-if="ventana=='Documentos Equipos'" class="docs-main-container">

        <div v-if="cargando_docs" class="position-fixed top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center align-items-center" style="background-color: rgba(255, 255, 255, 0.9); z-index: 9999;">
          <div class="spinner-border text-success mb-3" style="width: 4rem; height: 4rem;" role="status"></div>
          <h4 class="text-dark fw-bold">Procesando registros...</h4>
          <div class="progress w-50 mt-2" style="height: 25px;">
            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" :style="{ width: porcentaje_carga_docs + '%' }" :aria-valuenow="porcentaje_carga_docs" aria-valuemin="0" aria-valuemax="100">
              <span class="fw-bold text-white" style="font-size: 1rem;">{{ porcentaje_carga_docs }}%</span>
            </div>
          </div>
        </div>

        <div class="docs-topbar">
          <div class="docs-filter-group">
            <select class="docs-input-field" v-model="filtro_planta_area_doc" @change="filtro_equipo_doc = ''">
              <option value="">Seleccione Planta y Área</option>
              <option value="Todas - Todas">Todas las Plantas y Áreas</option>
              <option v-for="item in opcionesPlantaAreaDoc" :value="item">{{ item }}</option>
            </select>

            <select class="docs-input-field" v-model="filtro_equipo_doc" :disabled="!filtro_planta_area_doc">
              <option value="">Seleccione Equipo</option>
              <option value="Todos">Todos los Equipos</option>
              <option v-for="equipo in opcionesEquiposDoc" :value="equipo.nombre_ead">{{ equipo.nombre_ead }}</option>
            </select>

            <select class="docs-input-field" v-model="filtro_anio_doc">
              <option value="">Seleccione Año</option>
              <option v-for="anio in anios" :value="anio">{{ anio }}</option>
            </select>

            <button class="docs-btn-action" style="background-color: #10b981; padding: 0.6rem 1.2rem;" @click="aplicarFiltrosDoc()">
              <svg viewBox="0 0 24 24" width="16" height="16">
                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z" />
              </svg>
              Filtrar
            </button>
            <button class="docs-btn-action" style="background-color: #596863; padding: 0.6rem 1.2rem;" @click="limpiarFiltrosDoc()">
              <svg viewBox="0 0 24 24" width="16" height="16">
                <path d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z" />
              </svg>
              Limpiar Filtros
            </button>
            <button class="docs-btn-action" style="background-color: #0ea5e9; padding: 0.6rem 1.2rem;" @click="descargarImagenTablaDocs()" title="Descargar tabla como imagen">
              <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                <path d="M4 4h3l2-2h6l2 2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm8 3a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2a3 3 0 1 1 0 6 3 3 0 0 1 0-6z" />
              </svg>
              Descargar Tabla
            </button>
          </div>
        </div>

        <div class="docs-table-responsive" v-show="mostrar_tabla_docs">
          <table id="tablaDocumentosEquipos" class="docs-data-table">
            <thead>
              <tr>
                <th>Planta</th>
                <th>Área</th>
                <th>Año</th>
                <th>Periodo</th>
                <th>EAD</th>
                <th>Proyecto</th>
                <th>L.B</th>
                <th>Entidad</th>
                <th>M.C</th>
                <th>MR</th>
                <th>Documentos</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(doc, index) in lista_documentos_equipos" :key="index">
                <td>{{ doc.planta }}</td>
                <td>{{ doc.area }}</td>
                <td>{{ doc.anio }}</td>
                <td><span class="docs-badge-time">{{ doc.periodo }}</span></td>
                <td class="docs-fw-bold">{{ doc.equipo }}</td>
                <td>{{ doc.proyecto }}</td>
                <td>{{ doc.lb }}</td>
                <td>{{ doc.entidad }}</td>
                <td>{{ doc.mc }}</td>
                <td>{{ doc.mr }}</td>
                <td>
                  <button class="docs-btn-action" @click="descargarDocumentos(doc.id)" title="Descargar archivos">
                    <svg viewBox="0 0 24 24">
                      <path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z" />
                    </svg>
                    Descargar
                  </button>
                </td>
              </tr>
              <tr v-if="!lista_documentos_equipos || lista_documentos_equipos.length === 0">
                <td colspan="11" class="text-center text-muted py-4">No se encontraron registros con los filtros aplicados.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="ventana=='Preguntas'" class="preg-contenedor">
        <div class="preg-selector-wrapper">
          <div class="preg-tabs">
            <button
              type="button"
              class="preg-tab-btn"
              :class="{ 'activo': tabla_preguntas_activa === 'preguntas' }"
              @click="cambiarPreguntas('preguntas')">
              <i class="bi bi-list-check"></i>
              Evaluación Estándar
            </button>
            <button
              type="button"
              class="preg-tab-btn"
              :class="{ 'activo': tabla_preguntas_activa === 'preguntas_gonher' }"
              @click="cambiarPreguntas('preguntas_gonher')">
              <i class="bi bi-award"></i>
              Evaluación Gonher
            </button>
          </div>

          <div class="preg-filtros">
            <select class="preg-select" v-model="filtro_etapa_pregunta">
              <option value="">Todas las etapas</option>
              <option v-for="item in resumenEtapasPreguntas" :key="item.etapa" :value="item.etapa">
                {{ item.etapa }} ({{ item.peso }}%)
              </option>
            </select>

            <input
              type="text"
              class="preg-input preg-input-busqueda"
              v-model="filtro_texto_pregunta"
              placeholder="Buscar pregunta...">

            <button
              type="button"
              class="preg-btn preg-btn-primary"
              @click="abrirFormularioPregunta()">
              <i class="bi bi-plus-lg"></i> Nueva Pregunta
            </button>
          </div>
        </div>

        <div class="preg-grid">
          <div class="preg-card">
            <div class="preg-card-header">
              <h6 class="preg-card-titulo">
                <i class="bi bi-pie-chart-fill text-danger"></i>
                Etapas y Ponderación
              </h6>
              <!-- <span 
                                class="preg-badge-total" 
                                :class="sumaPesosEtapas === 100 ? 'preg-total-ok' : 'preg-total-warn'">
                                Total: {{ sumaPesosEtapas }}%
                            </span> -->
            </div>

            <div class="preg-table-scroll">
              <table class="preg-table">
                <thead>
                  <tr>
                    <th style="width: 45px; text-align: center;">#</th>
                    <th>Etapa</th>
                    <th style="width: 80px; text-align: center;">Peso</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="(item, index) in resumenEtapasPreguntas"
                    :key="item.etapa"
                    style="cursor: pointer;"
                    @click="filtro_etapa_pregunta = (filtro_etapa_pregunta === item.etapa ? '' : item.etapa)">
                    <td style="text-align: center; font-weight: 600;">{{ index + 1 }}</td>
                    <td style="font-weight: 500;">{{ item.etapa }}</td>
                    <td style="text-align: center;">
                      <span class="preg-badge-peso">{{ item.peso }}</span>
                    </td>
                  </tr>
                  <tr v-if="resumenEtapasPreguntas.length === 0">
                    <td colspan="3" style="text-align: center; color: #94a3b8; padding: 2rem;">
                      Sin etapas registradas
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div class="preg-card">
            <div class="preg-card-header">
              <h6 class="preg-card-titulo">
                <i class="bi bi-question-circle-fill text-danger"></i>
                Cuestionario ({{ tabla_preguntas_activa === 'preguntas' ? 'Estándar' : 'Gonher' }})
              </h6>
              <span style="font-size: 0.8rem; color: #64748b;">
                Mostrando {{ preguntasFiltradas.length }} preguntas
              </span>
            </div>

            <div v-if="mostrar_form_pregunta" class="preg-form-box">
              <div class="preg-field-group">
                <label class="preg-field-label">Etapa</label>
                <input
                  type="text"
                  class="preg-input"
                  list="lista-etapas-sugeridas"
                  v-model="form_pregunta.etapa"
                  @change="autocompletarPesoEtapa()"
                  placeholder="Ej. Planeación del Proyecto">
                <datalist id="lista-etapas-sugeridas">
                  <option v-for="item in resumenEtapasPreguntas" :key="item.etapa" :value="item.etapa"></option>
                </datalist>
              </div>

              <div class="preg-field-group">
                <label class="preg-field-label">Peso</label>
                <input
                  type="number"
                  class="preg-input"
                  v-model.number="form_pregunta.peso"
                  min="1">
              </div>

              <div class="preg-field-group">
                <label class="preg-field-label">Pregunta</label>
                <input
                  type="text"
                  class="preg-input"
                  v-model="form_pregunta.pregunta"
                  placeholder="Escribe la pregunta de evaluación...">
              </div>

              <div style="display: flex; gap: 0.5rem;">
                <button type="button" class="preg-btn preg-btn-primary" @click="guardarPregunta()">
                  <i class="bi bi-floppy-fill"></i>
                  {{ form_pregunta.id ? 'Actualizar' : 'Guardar' }}
                </button>
                <button type="button" class="preg-btn preg-btn-secondary" @click="cerrarFormularioPregunta()">
                  Cancelar
                </button>
              </div>
            </div>

            <div class="preg-table-scroll">
              <table class="preg-table">
                <thead>
                  <tr>
                    <th style="width: 50px; text-align: center;">#</th>
                    <th style="width: 210px;">Etapa</th>
                    <th style="width: 80px; text-align: center;">Peso</th>
                    <th>Pregunta</th>
                    <th style="width: 110px; text-align: center;">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="(preg, index) in preguntasFiltradas"
                    :key="preg.id"
                    :class="{ 'preg-fila-editando': form_pregunta.id === preg.id }">
                    <td style="text-align: center; font-weight: 600; color: #64748b;">
                      {{ index + 1 }}
                    </td>
                    <td>
                      <span class="preg-badge-etapa">{{ preg.etapa }}</span>
                    </td>
                    <td style="text-align: center;">
                      <span class="preg-badge-peso">{{ preg.peso }}</span>
                    </td>
                    <td style="line-height: 1.4;">
                      {{ preg.pregunta }}
                    </td>
                    <td style="text-align: center;">
                      <div class="preg-acciones-grupo">
                        <button
                          type="button"
                          class="preg-btn-icon preg-btn-edit"
                          @click="editarPregunta(preg)"
                          title="Editar pregunta">
                          <i class="bi bi-pencil-fill"></i>
                        </button>
                        <button
                          type="button"
                          class="preg-btn-icon preg-btn-delete"
                          @click="eliminarPregunta(preg)"
                          title="Eliminar pregunta">
                          <i class="bi bi-trash3-fill"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="preguntasFiltradas.length === 0">
                    <td colspan="5" style="text-align: center; color: #94a3b8; padding: 2.5rem;">
                      No se encontraron preguntas con los filtros actuales.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <div v-if="ventana == 'Ponderación'" class="ui-vista">
        <div class="pond-layout">
          <div class="ui-card">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-sliders"></i>
                  Ponderaciones
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Administra los rangos de evaluación por criterio y asígnalos a los equipos EAD.
                </span>
              </div>

              <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
                <span class="ui-badge ui-badge-neutro">
                  {{ tablasPonderaciones.length }} registradas
                </span>
                <button
                  type="button"
                  class="ui-btn ui-btn-exito"
                  @click="refrescarNuevaPonderaciones()">
                  <i class="bi bi-plus-circle-fill"></i> Nueva Ponderación
                </button>
              </div>
            </div>
          </div>

          <div v-if="nueva_ponderacion == true" class="pond-nueva-card">
            <div class="pond-nueva-header">
              <div class="pond-nombre-box">
                <label class="ui-label" style="white-space: nowrap; margin: 0;">Nombre:</label>
                <input
                  type="text"
                  class="ui-input"
                  v-model="nombre_ponderacion"
                  placeholder="Ej. PLACAS PERIODO SEP 26 - FEB 27" />
              </div>

              <div style="display: flex; align-items: center; gap: 0.5rem;">
                <button
                  type="button"
                  class="ui-btn ui-btn-secundario"
                  @click="modalNuevoCriterio()"
                  title="Agregar nuevo criterio al catálogo">
                  <i class="bi bi-plus-lg"></i> Nuevo Criterio
                </button>
                <button
                  type="button"
                  class="ui-btn ui-btn-secundario"
                  @click="consultarCriterio()"
                  title="Restaurar todos los criterios">
                  <i class="bi bi-arrow-clockwise"></i> Restaurar Criterios
                </button>
              </div>
            </div>

            <div class="pond-tabla-scroll">
              <table class="pond-tabla">
                <thead>
                  <tr>
                    <th class="th-criterio">Criterios ({{ filasSC.length }})</th>
                    <th class="nivel-retadora">Meta Retadora</th>
                    <th class="nivel-entitlement">Entitlement</th>
                    <th class="nivel-calculada">Meta Calculada</th>
                    <th class="nivel-base">Línea Base</th>
                    <th class="nivel-reprobatoria">Reprobatoria</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(elemento, index) in filasSC" :key="elemento.id || index">
                    <td>
                      <div class="pond-criterio-celda">
                        <button
                          type="button"
                          class="pond-btn-mini quitar"
                          @click="quitarCriterioNuevaPonderacion(index)"
                          title="Quitar este criterio de mi nueva ponderación">
                          <i class="bi bi-trash3-fill"></i>
                        </button>
                        <span>{{ elemento.nombre }}</span>
                      </div>
                    </td>

                    <td>
                      <div class="pond-rango-grupo">
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">De</span>
                          <input :id="'DeFila'+index+'Columna0'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">A</span>
                          <input :id="'HastaFila'+index+'Columna0'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">Pts</span>
                          <input :id="'PuntosFila'+index+'Columna0'" type="text" class="pond-rango-input pts">
                        </div>
                      </div>
                    </td>

                    <td>
                      <div class="pond-rango-grupo">
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">De</span>
                          <input :id="'DeFila'+index+'Columna1'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">A</span>
                          <input :id="'HastaFila'+index+'Columna1'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">Pts</span>
                          <input :id="'PuntosFila'+index+'Columna1'" type="text" class="pond-rango-input pts">
                        </div>
                      </div>
                    </td>

                    <td>
                      <div class="pond-rango-grupo">
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">De</span>
                          <input :id="'DeFila'+index+'Columna2'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">A</span>
                          <input :id="'HastaFila'+index+'Columna2'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">Pts</span>
                          <input :id="'PuntosFila'+index+'Columna2'" type="text" class="pond-rango-input pts">
                        </div>
                      </div>
                    </td>

                    <td>
                      <div class="pond-rango-grupo">
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">De</span>
                          <input :id="'DeFila'+index+'Columna3'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">A</span>
                          <input :id="'HastaFila'+index+'Columna3'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">Pts</span>
                          <input :id="'PuntosFila'+index+'Columna3'" type="text" class="pond-rango-input pts">
                        </div>
                      </div>
                    </td>

                    <td>
                      <div class="pond-rango-grupo">
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">De</span>
                          <input :id="'DeFila'+index+'Columna4'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">A</span>
                          <input :id="'HastaFila'+index+'Columna4'" type="text" class="pond-rango-input">
                        </div>
                        <div class="pond-rango-item">
                          <span class="pond-rango-tag">Pts</span>
                          <input :id="'PuntosFila'+index+'Columna4'" type="text" class="pond-rango-input pts">
                        </div>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="pond-nueva-footer">
              <button type="button" class="ui-btn ui-btn-exito" @click="guardarPonderacion()">
                <i class="bi bi-floppy-fill"></i> Guardar Ponderación
              </button>
              <button type="button" class="ui-btn ui-btn-secundario" @click="cancelarPonderacion()">
                Cancelar
              </button>
            </div>
          </div>

          <div v-if="ponderaciones.length > 0" class="pond-lista" :class="{ 'atenuada': nueva_ponderacion }">
            <div
              v-for="(tablaPonderacion, indexTablaPonderacion) in tablasPonderaciones"
              :key="tablaPonderacion.id_ponderacion"
              class="pond-card"
              :class="{ 'abierta': mostrar_ponderacion_id == tablaPonderacion.id_ponderacion }">

              <div class="pond-card-header">
                <div class="pond-info-grupo">
                  <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                    <span class="ui-badge ui-badge-azul">
                      {{ tablaPonderacion.nombreArea || 'Sin Área' }}
                    </span>
                  <?php } ?>

                  <div
                    v-if="inputNewName !== tablaPonderacion.id_ponderacion"
                    class="pond-titulo-editable"
                    @click="inputNuevoNombre(tablaPonderacion.id_ponderacion)"
                    title="Clic para editar el nombre">
                    <span>{{ tablaPonderacion.ponderacion }}</span>
                    <i class="bi bi-pencil-fill"></i>
                  </div>

                  <div v-else class="pond-edit-nombre-inline">
                    <input
                      :id="'inputNombre'+indexTablaPonderacion"
                      class="ui-input"
                      type="text"
                      :value="tablaPonderacion.ponderacion"
                      @keyup.enter="actualizarNombrePonderacion(indexTablaPonderacion, tablaPonderacion.id_ponderacion)" />
                    <button
                      type="button"
                      class="ui-btn-tabla editar"
                      @click="actualizarNombrePonderacion(indexTablaPonderacion, tablaPonderacion.id_ponderacion)"
                      title="Guardar nombre">
                      <i class="bi bi-check-lg"></i>
                    </button>
                    <button
                      type="button"
                      class="ui-btn-tabla eliminar"
                      @click="inputNuevoNombre(tablaPonderacion.id_ponderacion)"
                      title="Cancelar">
                      <i class="bi bi-x-lg"></i>
                    </button>
                  </div>

                  <div v-if="tablaPonderacion.area == 0" class="pond-area-alerta">
                    <select
                      v-model="selector_area"
                      @change="insertarArea(tablaPonderacion.id_ponderacion)"
                      class="ui-select">
                      <option disabled default value="">Seleccione Área</option>
                      <option><?php echo isset($_SESSION['area']) ? $_SESSION['area'] : ''; ?></option>
                    </select>
                    <span>
                      <i class="bi bi-exclamation-circle-fill"></i>
                      Selecciona tu área si esta ponderación te pertenece.
                    </span>
                  </div>
                </div>

                <div class="pond-acciones-header">
                  <button
                    v-if="mostrar_ponderacion_id != tablaPonderacion.id_ponderacion"
                    type="button"
                    class="ui-btn-tabla acceso"
                    @click="MostrarOcultarPonderacion('Mostrar', tablaPonderacion.id_ponderacion)">
                    <i class="bi bi-eye-fill"></i> Mostrar
                  </button>
                  <button
                    v-else
                    type="button"
                    class="ui-btn-tabla"
                    style="background-color: #1e293b; color: #ffffff;"
                    @click="MostrarOcultarPonderacion('Ocultar', tablaPonderacion.id_ponderacion)">
                    <i class="bi bi-eye-slash-fill"></i> Ocultar
                  </button>

                  <button
                    type="button"
                    class="ui-btn-tabla editar"
                    @click="copiarPonderacion(tablaPonderacion.id_ponderacion, tablaPonderacion.ponderacion)"
                    title="Copiar y cargar en Nueva Ponderación">
                    <i class="bi bi-copy"></i> Copiar
                  </button>

                  <button
                    v-if="inputNewName !== tablaPonderacion.id_ponderacion"
                    type="button"
                    class="ui-btn-tabla eliminar"
                    @click="eliminarPonderacion(tablaPonderacion.id_ponderacion, tablaPonderacion.ponderacion)"
                    title="Eliminar ponderación">
                    <i class="bi bi-trash3-fill"></i> Eliminar
                  </button>
                </div>
              </div>

              <div v-if="mostrar_ponderacion_id == tablaPonderacion.id_ponderacion" class="pond-card-body">
                <div class="pond-equipos-box">
                  <div class="pond-equipos-titulo">
                    <i class="bi bi-people-fill"></i>
                    Equipos EAD asignados a esta ponderación
                  </div>

                  <div class="pond-equipos-grid">
                    <label
                      v-for="equipo in consultaEAD"
                      :key="equipo[0].id"
                      class="pond-equipo-check"
                      :class="{ 'asignado': equipo[0].id_ponderacion == tablaPonderacion.id_ponderacion }">
                      <input
                        type="checkbox"
                        name="equipo"
                        @click="asignarDesignarPonderacion(equipo[0].id, tablaPonderacion.id_ponderacion, $event)"
                        :checked="equipo[0].id_ponderacion == tablaPonderacion.id_ponderacion" />
                      <span>{{ equipo[0].nombre_ead }}</span>
                    </label>
                  </div>
                </div>

                <div class="pond-ayuda-edicion">
                  <i class="bi bi-info-circle-fill text-primary"></i>
                  <span>Haz clic sobre las etiquetas <strong>De</strong>, <strong>A</strong> o <strong>Pts</strong> para habilitar el campo y presiona <strong>Enter</strong> para guardar el cambio.</span>
                </div>

                <div class="pond-tabla-scroll">
                  <table class="pond-tabla">
                    <thead>
                      <tr>
                        <th class="th-criterio">Criterios</th>
                        <th class="nivel-retadora">Meta Retadora</th>
                        <th class="nivel-entitlement">Entitlement</th>
                        <th class="nivel-calculada">Meta Calculada</th>
                        <th class="nivel-base">Línea Base</th>
                        <th class="nivel-reprobatoria">Reprobatoria</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(valoresPon, criterio, index) in datosTablaPonderacion[tablaPonderacion.id_ponderacion]" :key="criterio">
                        <td>
                          <div class="pond-criterio-celda">{{ criterio }}</div>
                        </td>

                        <td>
                          <div class="pond-rango-grupo">
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 0))" title="Clic para editar">De</span>
                              <input
                                :id="indexTablaPonderacion+'DeFila'+index+'Columna0'"
                                :value="valoresPon[0].desde"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[0].id, indexTablaPonderacion+'DeFila'+index+'Columna0', 'desde')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'de'+(index * 5 + 0)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 0))" title="Clic para editar">A</span>
                              <input
                                :id="indexTablaPonderacion+'HastaFila'+index+'Columna0'"
                                :value="valoresPon[0].hasta"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[0].id, indexTablaPonderacion+'HastaFila'+index+'Columna0', 'hasta')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'hasta'+(index * 5 + 0)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 0))" title="Clic para editar">Pts</span>
                              <input
                                :id="indexTablaPonderacion+'PuntosFila'+index+'Columna0'"
                                :value="valoresPon[0].puntos"
                                type="text"
                                class="pond-rango-input pts"
                                @keyup.enter="saveDate(valoresPon[0].id, indexTablaPonderacion+'PuntosFila'+index+'Columna0', 'puntos')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'puntos'+(index * 5 + 0)">
                            </div>
                          </div>
                        </td>

                        <td>
                          <div class="pond-rango-grupo">
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 1))" title="Clic para editar">De</span>
                              <input
                                :id="indexTablaPonderacion+'DeFila'+index+'Columna1'"
                                :value="valoresPon[1].desde"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[1].id, indexTablaPonderacion+'DeFila'+index+'Columna1', 'desde')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'de'+(index * 5 + 1)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 1))" title="Clic para editar">A</span>
                              <input
                                :id="indexTablaPonderacion+'HastaFila'+index+'Columna1'"
                                :value="valoresPon[1].hasta"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[1].id, indexTablaPonderacion+'HastaFila'+index+'Columna1', 'hasta')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'hasta'+(index * 5 + 1)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 1))" title="Clic para editar">Pts</span>
                              <input
                                :id="indexTablaPonderacion+'PuntosFila'+index+'Columna1'"
                                :value="valoresPon[1].puntos"
                                type="text"
                                class="pond-rango-input pts"
                                @keyup.enter="saveDate(valoresPon[1].id, indexTablaPonderacion+'PuntosFila'+index+'Columna1', 'puntos')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'puntos'+(index * 5 + 1)">
                            </div>
                          </div>
                        </td>

                        <td>
                          <div class="pond-rango-grupo">
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 2))" title="Clic para editar">De</span>
                              <input
                                :id="indexTablaPonderacion+'DeFila'+index+'Columna2'"
                                :value="valoresPon[2].desde"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[2].id, indexTablaPonderacion+'DeFila'+index+'Columna2', 'desde')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'de'+(index * 5 + 2)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 2))" title="Clic para editar">A</span>
                              <input
                                :id="indexTablaPonderacion+'HastaFila'+index+'Columna2'"
                                :value="valoresPon[2].hasta"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[2].id, indexTablaPonderacion+'HastaFila'+index+'Columna2', 'hasta')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'hasta'+(index * 5 + 2)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 2))" title="Clic para editar">Pts</span>
                              <input
                                :id="indexTablaPonderacion+'PuntosFila'+index+'Columna2'"
                                :value="valoresPon[2].puntos"
                                type="text"
                                class="pond-rango-input pts"
                                @keyup.enter="saveDate(valoresPon[2].id, indexTablaPonderacion+'PuntosFila'+index+'Columna2', 'puntos')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'puntos'+(index * 5 + 2)">
                            </div>
                          </div>
                        </td>

                        <td>
                          <div class="pond-rango-grupo">
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 3))" title="Clic para editar">De</span>
                              <input
                                :id="indexTablaPonderacion+'DeFila'+index+'Columna3'"
                                :value="valoresPon[3].desde"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[3].id, indexTablaPonderacion+'DeFila'+index+'Columna3', 'desde')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'de'+(index * 5 + 3)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 3))" title="Clic para editar">A</span>
                              <input
                                :id="indexTablaPonderacion+'HastaFila'+index+'Columna3'"
                                :value="valoresPon[3].hasta"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[3].id, indexTablaPonderacion+'HastaFila'+index+'Columna3', 'hasta')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'hasta'+(index * 5 + 3)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 3))" title="Clic para editar">Pts</span>
                              <input
                                :id="indexTablaPonderacion+'PuntosFila'+index+'Columna3'"
                                :value="valoresPon[3].puntos"
                                type="text"
                                class="pond-rango-input pts"
                                @keyup.enter="saveDate(valoresPon[3].id, indexTablaPonderacion+'PuntosFila'+index+'Columna3', 'puntos')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'puntos'+(index * 5 + 3)">
                            </div>
                          </div>
                        </td>

                        <td>
                          <div class="pond-rango-grupo">
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 4))" title="Clic para editar">De</span>
                              <input
                                :id="indexTablaPonderacion+'DeFila'+index+'Columna4'"
                                :value="valoresPon[4].desde"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[4].id, indexTablaPonderacion+'DeFila'+index+'Columna4', 'desde')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'de'+(index * 5 + 4)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 4))" title="Clic para editar">A</span>
                              <input
                                :id="indexTablaPonderacion+'HastaFila'+index+'Columna4'"
                                :value="valoresPon[4].hasta"
                                type="text"
                                class="pond-rango-input"
                                @keyup.enter="saveDate(valoresPon[4].id, indexTablaPonderacion+'HastaFila'+index+'Columna4', 'hasta')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'hasta'+(index * 5 + 4)">
                            </div>
                            <div class="pond-rango-item">
                              <span class="pond-rango-tag editable" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 4))" title="Clic para editar">Pts</span>
                              <input
                                :id="indexTablaPonderacion+'PuntosFila'+index+'Columna4'"
                                :value="valoresPon[4].puntos"
                                type="text"
                                class="pond-rango-input pts"
                                @keyup.enter="saveDate(valoresPon[4].id, indexTablaPonderacion+'PuntosFila'+index+'Columna4', 'puntos')"
                                :disabled="inputDesactivado !== indexTablaPonderacion+'puntos'+(index * 5 + 4)">
                            </div>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div v-show="ponderaciones.length <= 0" class="estado-vacio">
            <i class="bi bi-sliders"></i>
            <h6>No existen ponderaciones creadas</h6>
            <small>Haz clic en "Nueva Ponderación" para crear la primera.</small>
          </div>
        </div>

        <div class="modal fade" id="modalNuevoCriterio" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="staticBackdropLabel">Nuevo Criterio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="cerrarModalNuevoCriterio()"></button>
              </div>
              <div class="modal-body">
                <div class="ui-campo">
                  <label class="ui-label">Nombre del Criterio</label>
                  <input type="text" v-model="nombre_nuevo_criterio" class="ui-input" placeholder="Ej. Eficiencia">
                </div>
                <div class="ui-campo" style="margin-bottom: 0;">
                  <label class="ui-label">Tipo de Criterio</label>
                  <select class="ui-select" v-model="tipo_criterio">
                    <option value="" disabled>Seleccione tipo de criterio...</option>
                    <option value="Gráfica">Gráfica (Ejemplo: "Rechazos", "Merma")</option>
                    <option value="Input">Input (Ejemplo: "Plomo en Sangre", "Sugerencias")</option>
                  </select>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="ui-btn ui-btn-secundario" data-bs-dismiss="modal" @click="cerrarModalNuevoCriterio()">Cancelar</button>
                <button type="button" class="ui-btn ui-btn-primario" @click="guardarNuevoCriterio()">
                  <i class="bi bi-floppy-fill"></i> Guardar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!--///////////////////////////////////////-->
      <div v-if="ventana == 'Graficas'" class="ui-vista">
        <div class="graf-layout">
          <div class="ui-card">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-graph-up-arrow"></i>
                  Seguimiento de Indicadores y Gráficas
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Selecciona el equipo, criterio, año y mes para capturar o visualizar el comportamiento diario.
                </span>
              </div>

              <div v-if="equipo_grafica" style="display: flex; align-items: center; gap: 0.45rem; flex-wrap: wrap;">
                <span class="ui-badge ui-badge-neutro">{{ equipo_grafica.split('<->')[2] }}</span>
                <span class="ui-badge ui-badge-rojo">{{ equipo_grafica.split('<->')[3] }}</span>
              </div>
            </div>

            <div class="ui-card-body">
              <div class="graf-filtros-grid">
                <div class="ui-campo">
                  <label class="ui-label">Equipo EAD</label>
                  <select class="ui-select" v-model="equipo_grafica" @change="consultarCriterios(), consultadoValoresGrafica()">
                    <?php if (isset($_SESSION['tipo_acceso']) && $_SESSION['tipo_acceso'] == 'ColaboradorLider') { ?>
                      <option v-for="equipos in consultaEAD" :key="equipos.id" :value="equipos.id+'<->'+equipos.nombre_ead+'<->'+equipos.planta+'<->'+equipos.area">
                        {{ equipos.nombre_ead }}
                      </option>
                    <?php } else { ?>
                      <option value="" disabled>Seleccione equipo...</option>
                      <option v-for="equipos in consultaEAD" :key="equipos[0].id" :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area">
                        {{ equipos[0].nombre_ead }}
                      </option>
                    <?php } ?>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Tabla / Criterio</label>
                  <select
                    v-if="equipo_grafica=='' || criterioGrafica.length>0"
                    class="ui-select"
                    v-model="idCriterioGrafica"
                    @change="consultadoValoresGrafica()">
                    <option value="" disabled>Seleccione criterio...</option>
                    <option v-for="grafica in criterioGrafica" :key="grafica.id" :value="grafica.id">
                      {{ grafica.nombre }}
                    </option>
                  </select>
                  <div v-else class="graf-alerta-sin-pond">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>Sin ponderación asignada (asígnala en Menú Ponderación)</span>
                  </div>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Año</label>
                  <select class="ui-select" v-model="anio_grafica" @change="consultadoValoresGrafica()">
                    <option value="" disabled>Seleccione año...</option>
                    <option v-for="anio in anios" :key="anio" :value="anio">{{ anio }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Mes</label>
                  <select class="ui-select" v-model="mes_grafica" @change="consultadoValoresGrafica()">
                    <option value="" disabled>Seleccione mes...</option>
                    <option v-for="mes in meses" :key="mes" :value="mes">{{ mes }}</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <template v-if="idCriterioGrafica!='' && equipo_grafica!='' && anio_grafica!='' && mes_grafica!='' && criterioGrafica.length>0">
            <div class="ui-card ui-card-neutra">
              <div class="ui-card-header">
                <h6 class="ui-card-titulo">
                  <i class="bi bi-calendar3"></i>
                  Registro Diario — {{ nombreDelCriterio }}
                </h6>
                <span class="ui-card-subtitulo">{{ mes_grafica }} {{ anio_grafica }}</span>
              </div>

              <div class="graf-dias-scroll">
                <table class="graf-tabla-dias">
                  <thead>
                    <tr>
                      <th class="graf-col-fija">Día</th>
                      <th v-for="(i, index) in diasDelMesAnio()" :key="'h-'+index" class="graf-dia-header">
                        {{ i }}
                      </th>
                      <th class="graf-total-header">
                        {{ idCriterioGrafica == 2 ? 'Promedio' : 'Suma' }}
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr class="fila-valores">
                      <th class="graf-col-fija">{{ nombreDelCriterio }}</th>
                      <td v-for="(i, index) in diasDelMesAnio()" :key="'d-'+index" class="graf-celda-dia">
                        <input
                          :id="'grafica'+index"
                          :value="datosGrafica[index]"
                          :disabled="comprobando(index+1)"
                          :class="{'disabled-class': comprobando(index+1)}"
                          @change="insertandoValores(index)"
                          @keyup.enter="insertandoValores(index)"
                          class="graf-input-dia"
                          type="number">
                      </td>
                      <td v-if="idCriterioGrafica == 2" class="graf-celda-total es-promedio">
                        {{ promMermayDesperdicio }}
                      </td>
                      <td v-else class="graf-celda-total">
                        {{ sumaTabla }}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <div class="ui-card">
              <div class="graf-chart-header">
                <div>
                  <h6 class="ui-card-titulo">
                    <i class="bi bi-bar-chart-line-fill"></i>
                    Comportamiento Mensual: {{ nombreDelCriterio }}
                  </h6>
                  <span style="font-size: 0.78rem; color: #64748b;">
                    Equipo: <strong>{{ equipo_grafica.split('<->')[1] }}</strong> • Periodo: {{ mes_grafica }} {{ anio_grafica }}
                  </span>
                </div>

                <div class="graf-chart-meta">
                  <span class="ui-badge ui-badge-neutro">
                    {{ idCriterioGrafica == 2 ? 'Promedio:' : 'Acumulado:' }}
                    <strong style="margin-left: 4px;">{{ idCriterioGrafica == 2 ? promMermayDesperdicio : sumaTabla }}</strong>
                  </span>
                </div>
              </div>

              <div class="graf-canvas-wrapper">
                <canvas id="myChart"></canvas>
              </div>
            </div>

            <div class="ui-card ui-card-neutra">
              <div class="ui-card-body">
                <?php include("tabla_compromisos.php") ?>
              </div>
            </div>
          </template>

          <div v-else class="estado-vacio">
            <i class="bi bi-bar-chart-steps"></i>
            <h6>Selecciona los filtros superiores para visualizar la gráfica</h6>
            <small>Elige un Equipo EAD, una Tabla/Criterio, el Año y el Mes.</small>
          </div>

          <div v-if="seguimiento==false" class="graf-footer-atras">
            <div
              @click="redireccionar('Atras')"
              class="btn_principal_coloborador d-flex align-items-center justify-content-center"
              style="cursor: pointer"
              title="Regresar">
              <img src="img/app_atras.png" class="img-fluid" alt="Atrás" style="width: 50px;">
            </div>
          </div>
        </div>
      </div>

      <!--////////////////////////////////////////////////////////////////-->
      <div v-if="ventana=='ScoreCard'" class="ui-vista">
        <div class="sc-layout">
          <div class="ui-card">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-clipboard-data-fill"></i>
                  Evaluación ScoreCard
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Selecciona el equipo, año y mes para consultar o capturar el puntuaje mensual
                </span>
              </div>

              <div v-if="equipo_score != ''" class="sc-meta-badges">
                <span class="ui-badge ui-badge-neutro">{{ equipo_score.split('<->')[2] }}</span>
                <span class="ui-badge ui-badge-rojo">{{ equipo_score.split('<->')[3] }}</span>
                <template v-if="anio_score != '' && mes_score != ''">
                  <span v-if="nombrePonderacionAsignada != ''" class="ui-badge ui-badge-verde">
                    <i class="bi bi-sliders me-1"></i> {{ nombrePonderacionAsignada }}
                  </span>
                  <span v-else class="ui-badge ui-badge-rojo">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> Sin ponderación asignada
                  </span>
                </template>
              </div>
            </div>

            <div class="ui-card-body">
              <div class="sc-filtros-grid">
                <div class="ui-campo">
                  <label class="ui-label">Equipo EAD</label>
                  <select class="ui-select" v-model="equipo_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                    <?php if ($_SESSION['tipo_acceso'] == 'ColaboradorLider' || $_SESSION['tipo_acceso'] == 'Supervisor') { ?>
                      <option v-for="equipos in consultaEAD" :key="equipos.id" :value="equipos.id+'<->'+equipos.nombre_ead+'<->'+equipos.planta+'<->'+equipos.area+'<->'+equipos.id_ponderacion">
                        {{ equipos.nombre_ead }}
                      </option>
                    <?php } else { ?>
                      <option value="" disabled>Seleccione equipo...</option>
                      <option v-for="equipos in consultaEAD" :key="equipos[0].id" :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area+'<->'+equipos[0].id_ponderacion">
                        {{ equipos[0].nombre_ead }}
                      </option>
                    <?php } ?>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Año</label>
                  <select class="ui-select" v-model="anio_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                    <option disabled default value="">Seleccione año...</option>
                    <option v-for="anio in anios" :key="anio" :value="anio">{{ anio }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Mes</label>
                  <select class="ui-select" v-model="mes_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                    <option disabled default value="">Seleccione mes...</option>
                    <option v-for="mes in meses" :key="mes" :value="mes">{{ mes }}</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div v-if="equipo_score != '' && equipo_score.split('<->')[4] == ''" class="sc-alerta-banner warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Este equipo no cuenta con una ponderación asignada actualmente.</span>
          </div>

          <div
            v-if="equipo_score != '' && anio_score != '' && mes_score != '' && criteriosDinamicasSC.length > 0"
            class="ui-card ui-card-neutra">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-table"></i>
                  Matriz de Criterios - {{ equipo_score.split('<->')[1] }}
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Periodo: <strong>{{ mes_score }} {{ anio_score }}</strong>
                </span>
              </div>

              <div class="sc-meta-badges">
                <span
                  class="sc-total-pill"
                  :class="{ 'meta-lograda': !isNaN(totalSC) && Number(totalSC) >= 850 }">
                  {{ isNaN(totalSC) || totalSC == 0 ? 'TOTAL: 0' : 'TOTAL: ' + totalSC }}
                </span>
              </div>
            </div>

            <div class="sc-ayuda-bar">
              <span>
                <i class="bi bi-info-circle-fill text-primary me-1"></i>
                En los campos editables escribe el valor y presiona <strong>Enter</strong> para guardar.
              </span>
              <span v-if="nombrePonderacionAsignada != ''">
                Ponderación aplicada : <strong>{{ nombrePonderacionAsignada }}</strong>
              </span>
            </div>

            <div class="ui-tabla-scroll">
              <table class="ui-tabla sc-tabla">
                <thead>
                  <tr>
                    <th>Criterio</th>
                    <th class="centrado" style="width: 190px;">Valor actual</th>
                    <th class="centrado" style="width: 210px;">Puntos obtenidos</th>
                    <th class="centrado" style="width: 170px;">Ponderación</th>
                    <th class="centrado" style="width: 175px;">Puntos evaluados</th>
                  </tr>
                </thead>
                <tbody v-cloak>
                  <tr
                    v-for="(criterio, fila) in criteriosDinamicasSC"
                    :key="criterio.id_criterios || fila"
                    v-show="equipo_score"
                    :class="{ 'sc-fila-evaluada': puntosEvaluacion[criterio.id_criterios] || puntosEvaluacion[criterio.id_criterios] === 0 }">

                    <td data-label="Criterio" class="ui-tabla-destacado">
                      {{ criterio.nombre }}
                    </td>

                    <td data-label="Valor actual" class="centrado">
                      <span
                        v-if="criterio.tipo != 'Input' && sumasDinamicasSC.some(elemento => elemento.id_criterios == criterio.id_criterios && elemento.suma != 'NaN')"
                        class="sc-valor-pill">
                        {{ sumasDinamicasSC.filter(elemento => elemento.id_criterios == criterio.id_criterios).map(elemento => elemento.suma)[0] }}
                      </span>

                      <span
                        v-else-if="criterio.tipo != 'Input' && criterio.id_criterios != 10"
                        class="ui-badge ui-badge-rojo">
                        Sin valores en gráfica
                      </span>

                      <input
                        v-show="criterio.tipo == 'Input'"
                        v-model="inputValorActual[criterio.id_criterios]"
                        @keyup.enter="guardarDatoScoreCard(criterio.id_criterios, $event)"
                        :disabled="(esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable"
                        :class="['sc-input', ((esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable) ? 'sc-input-disabled color-disabled' : '']"
                        placeholder="0" />

                      <span v-if="criterio.id_criterios == 10" class="sc-valor-pill asistencia">
                        {{ asistenciaSC }}%
                      </span>
                    </td>

                    <td data-label="Puntos obtenidos" class="centrado">
                      <template v-if="puntosCriterios.some(elemento => elemento.id_criterios == criterio.id_criterios)">
                        <span
                          v-if="puntosCriterios.some(elemento => elemento.id_criterios == criterio.id_criterios && elemento.puntos !== null && elemento.puntos !== undefined)"
                          class="sc-puntos-obtenidos">
                          {{ puntosCriterios.filter(elemento => elemento.id_criterios == criterio.id_criterios).map(elemento => elemento.puntos)[0] }}
                        </span>
                        <span v-else class="sc-badge-warn">
                          Sin rango en ponderación
                        </span>
                      </template>

                      <template v-if="criterio.tipo == 'Input' && inputValorActual[criterio.id_criterios] != null && puntosObtenidos.some(elemento => elemento.id_criterios == criterio.id_criterios)">
                        <span
                          v-if="puntosObtenidos.filter(elementos => elementos.id_criterios == criterio.id_criterios).map(puntos => puntos.puntos)[0] || puntosObtenidos.filter(elementos => elementos.id_criterios == criterio.id_criterios).map(puntos => puntos.puntos)[0] === 0"
                          class="sc-puntos-obtenidos">
                          {{ puntosObtenidos.filter(elementos => elementos.id_criterios == criterio.id_criterios).map(puntos => puntos.puntos)[0] }}
                        </span>
                        <span v-else class="sc-badge-warn">
                          Sin rango en ponderación
                        </span>
                      </template>

                      <span
                        v-if="criterio.tipo == 'Input' && inputValorActual[criterio.id_criterios] == null"
                        class="sc-badge-dark">
                        Coloque valor actual
                      </span>

                      <template v-if="criterio.id_criterios == 10">
                        <span v-if="asistenciaPuntosCumplimiento !== undefined" class="sc-puntos-obtenidos">
                          {{ asistenciaPuntosCumplimiento }}
                        </span>
                        <span v-else class="sc-badge-warn">
                          Sin rango en ponderación
                        </span>
                      </template>
                    </td>

                    <td data-label="Ponderación" class="centrado">
                      <input
                        v-show="fila == (criteriosDinamicasSC.length - 1) - ((criteriosDinamicasSC.length - 1) - fila)"
                        @keyup.enter="guardarDatoScoreCard(criterio.id_criterios, $event)"
                        v-model="inputColumnaPonderacion[criterio.id_criterios]"
                        :disabled="(esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable"
                        :class="['sc-input', ((esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable) ? 'sc-input-disabled color-disabled' : '']"
                        placeholder="0" />
                    </td>

                    <td data-label="Puntos evaluados" class="centrado">
                      <span
                        v-if="puntosEvaluacion[criterio.id_criterios] >= 0"
                        class="sc-puntos-evaluados">
                        {{ puntosEvaluacion[criterio.id_criterios] }}
                      </span>
                      <span v-else style="color: #94a3b8; font-weight: 600;">—</span>
                    </td>
                  </tr>

                  <tr class="sc-fila-total">
                    <td colspan="4" class="sc-total-vacio sc-total-label">
                      Puntaje Total ScoreCard
                    </td>
                    <td data-label="Puntaje Total" class="centrado">
                      <span
                        class="sc-total-pill"
                        :class="{ 'meta-lograda': !isNaN(totalSC) && Number(totalSC) >= 850 }">
                        {{ isNaN(totalSC) || totalSC == 0 ? 'TOTAL' : totalSC }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div
            v-else-if="equipo_score != '' && anio_score != '' && mes_score != ''"
            class="estado-vacio">
            <i class="bi bi-clipboard-x"></i>
            <h6>No hay criterios de ScoreCard para este periodo</h6>
            <small>Verifica que el equipo tenga una ponderación asignada o registros guardados en {{ mes_score }} {{ anio_score }}.</small>
          </div>

          <div v-else class="estado-vacio">
            <i class="bi bi-clipboard-data"></i>
            <h6>Selecciona los filtros superiores para consultar el ScoreCard</h6>
            <small>Elige un Equipo EAD, el Año y el Mes correspondiente.</small>
          </div>

          <?php if ($_SESSION['tipo_acceso'] == 'ColaboradorLider') { ?>
            <div v-if="seguimiento == false" class="sc-footer-atras">
              <div
                @click="redireccionar('Atras')"
                class="btn_principal_coloborador d-flex align-items-center justify-content-center"
                style="cursor: pointer"
                title="Regresar">
                <img src="img/app_atras.png" class="img-fluid" alt="Atrás" style="width: 50px;">
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
      <!--////////////////////////////////////////////////////////////////-->
      <div v-if="ventana=='Puntos'" class="ui-vista">
        <div class="pts-layout">
          <div class="ui-card">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-trophy-fill"></i>
                  Cumplimiento y Puntos (Bateo)
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Consulta el puntaje mensual de los equipos EAD, el porcentaje de bateo y el cumplimiento por proyecto.
                </span>
              </div>

              <div v-if="select_area != '' && anio_bateo != ''" class="pts-meta-badges">
                <span class="ui-badge ui-badge-neutro">Año: {{ anio_bateo }}</span>
                <span class="ui-badge ui-badge-rojo">
                  {{ Object.keys(cumplimiento_scorecard).length }} equipos
                </span>
              </div>
            </div>

            <div class="ui-card-body">
              <div class="pts-filtros-grid">
                <div class="ui-campo">
                  <label class="ui-label">Área</label>
                  <select class="ui-select" v-model="select_area" @change="consultarCumplimientoScorecard()">
                    <option disabled default value="">Seleccione área...</option>
                    <option v-for="area in areas" :key="area.id" :value="area.id">{{ area.nombre }}</option>
                  </select>
                </div>

                <div style="display: none;">
                  <label class="ui-label">Mes</label>
                  <select class="ui-select" v-model="mes_bateo" @change="consultarCumplimientoScorecard()">
                    <option default value="">Todos...</option>
                    <option v-for="mes in meses" :key="mes" :value="mes">{{ mes }}</option>
                  </select>
                </div>

                <div class="ui-campo">
                  <label class="ui-label">Año</label>
                  <select class="ui-select" v-model="anio_bateo" @change="consultarCumplimientoScorecard()">
                    <option disabled default value="">Seleccione año...</option>
                    <option v-for="anio in anios" :key="anio" :value="anio">{{ anio }}</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <div v-if="Object.keys(cumplimiento_scorecard).length > 0" class="ui-card ui-card-neutra">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-table"></i>
                  Matriz de Cumplimiento ScoreCard — {{ anio_bateo }}
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Los equipos que alcanzan <strong>850 puntos o más</strong> cuentan como ganadores del mes.
                </span>
              </div>

              <div class="pts-meta-badges">
                <span class="ui-badge ui-badge-verde">Meta: ≥ 850 pts</span>
              </div>
            </div>

            <div class="pts-tabla-scroll">
              <table class="pts-tabla">
                <thead>
                  <tr>
                    <th class="pts-col-num">#</th>
                    <th class="pts-col-ead">EAD</th>
                    <th>Enero</th>
                    <th>Febrero</th>
                    <th>Marzo</th>
                    <th>Abril</th>
                    <th>Mayo</th>
                    <th>Junio</th>
                    <th>Julio</th>
                    <th>Agosto</th>
                    <th>Septiembre</th>
                    <th>Octubre</th>
                    <th>Noviembre</th>
                    <th>Diciembre</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(cumplimiento, indexNombre, index) in cumplimiento_scorecard" :key="indexNombre">
                    <td class="pts-col-num ui-tabla-num">{{ index + 1 }}</td>
                    <td class="pts-col-ead">{{ indexNombre }}</td>
                    <td v-for="i in 12" :key="i">
                      <span
                        v-if="getPuntosPorMes(cumplimiento, i) !== '' && getPuntosPorMes(cumplimiento, i) >= 850"
                        class="pts-score-pill meta">
                        {{ getPuntosPorMes(cumplimiento, i) }}
                      </span>
                      <span
                        v-else-if="getPuntosPorMes(cumplimiento, i) !== ''"
                        class="pts-score-pill normal">
                        {{ getPuntosPorMes(cumplimiento, i) }}
                      </span>
                      <span v-else class="pts-vacio-guion">—</span>
                    </td>
                  </tr>

                  <tr class="pts-fila-resumen">
                    <td class="pts-col-num"></td>
                    <td class="pts-col-ead">Resumen Mensual</td>
                    <td v-for="i in 12" :key="'res-' + i">
                      <div v-if="porcentajeArribaDe850[i] !== undefined" class="pts-resumen-box">
                        <div class="pts-resumen-linea">
                          <span>Equipos:</span>
                          <strong>{{ equiposPorMes[i] || 0 }}</strong>
                        </div>
                        <div class="pts-resumen-linea">
                          <span>Ganadores:</span>
                          <strong>{{ equiposConMasDe850[i] ?? 0 }}</strong>
                        </div>
                        <span
                          class="pts-bateo-pill"
                          :class="{
                            'alto': Number(porcentajeArribaDe850[i]) > 50,
                            'medio': Number(porcentajeArribaDe850[i]) === 50,
                            'bajo': Number(porcentajeArribaDe850[i]) < 50
                          }">
                          {{ porcentajeArribaDe850[i] }}%
                        </span>
                      </div>
                      <span v-else class="pts-vacio-guion">—</span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <div v-else class="estado-vacio">
            <i class="bi bi-trophy"></i>
            <h6 v-if="select_area == '' || anio_bateo == ''">
              Selecciona un Área y un Año para consultar el cumplimiento
            </h6>
            <h6 v-else>
              No se encontraron registros de ScoreCard para esta selección
            </h6>
            <small>Elige los filtros superiores para visualizar la tabla y las gráficas de bateo.</small>
          </div>

          <div v-show="Object.keys(cumplimiento_scorecard).length > 0" class="ui-card">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-bar-chart-fill"></i>
                  Indicador de Éxito ScoreCard
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Porcentaje mensual de equipos que alcanzaron o superaron los 850 puntos.
                </span>
              </div>
              <span class="ui-badge ui-badge-neutro">{{ anio_bateo }}</span>
            </div>

            <div class="pts-canvas-wrapper">
              <canvas id="canvaBateo"></canvas>
            </div>
          </div>

          <div v-show="select_area != '' && anio_bateo != ''" class="ui-card ui-card-neutra">
            <div class="ui-card-header">
              <div>
                <h6 class="ui-card-titulo">
                  <i class="bi bi-graph-up"></i>
                  Porcentaje de Bateo por Proyecto
                </h6>
                <span style="font-size: 0.78rem; color: #64748b;">
                  Cumplimiento global por meses cerrados y semanas activas.
                </span>
              </div>

              <div class="pts-control-minimo">
                <label for="minimo">Nivel mínimo:</label>
                <select
                  v-model.number="minimoCumplimiento"
                  @change="consultarAlFondo()"
                  class="ui-select"
                  name="minimo"
                  id="minimo">
                  <option value="70">70%</option>
                  <option value="75">75%</option>
                  <option value="80">80%</option>
                  <option value="85">85%</option>
                  <option value="90">90%</option>
                </select>
              </div>
            </div>

            <div class="pts-canvas-wrapper">
              <canvas id="canvaCumplimientoProyectos"></canvas>
            </div>
          </div>
        </div>
      </div> <!--FIN PUNTOS-->
      <!--/////////////////////////////////////////////////COMPETENCIA AREA ////////////////////////////////////////////////////////////////////-->
      <div v-if="ventana=='Competencias'">
        <div class=" row col-12 text-center d-flex justify-content-center mt-2 ">
          <div class="col-4">
            <span class="mx-2">Seleccione Foro: </span>
            <select>
              <option disabled default value="">Seleccione...</option>
              <option>Foro1</option>
              <option>Foro2</option>
              <option>Foro3</option>
            </select>
          </div>
        </div>
        <div class="col-12 mt-3">
          <div class="col-4 offset-4">
            <div class="imagenEngrane"></div>
            <div class="border text-center">Ganador: </div>
            <div class="border border-top-0 text-center">The Winner</div>
          </div>
          <div class="d-flex offset-4">
            <div class="col-2 me-3">
              <div class="imagenEngrane"></div>
              <div class="border  text-center">Equipo 1 </div>
              <div class=" border border-top-0 text-center">Nombre del Equipo</div>
            </div>
            <div class="col-2">
              <div class="imagenEngrane"></div>
              <div class="border text-center">Equipo 2 </div>
              <div class="border border-top-0 text-center">Nombre del Equipo</div>
            </div>
            <div class="col-2">
              <div class="imagenEngrane"></div>
              <div class="border text-center">Equipo 2 </div>
              <div class="border border-top-0 text-center">Nombre del Equipo</div>
            </div>
          </div>
        </div>
        <div class="col-12 mt-3">
          <div class="d-flex ">
            <div v-for="i in 11" class="col-1 me-2">
              <div class="imagenEngrane"></div>
              <div class="border  text-center">Equipo</div>
              <div class=" border border-top-0 text-center">Nombre {{i}}</div>
            </div>
          </div>
        </div>
      </div>
      <!--/////////////////////////////////COMPETENCIA DE PLANTA////////////////////////////////////////////////////////////////////////////////////////-->
      <div v-if="ventana == 'Evaluar'" class="eval-contenedor">
        <div class="eval-tarjeta">
          <div class="eval-tabla-scroll">
            <table class="eval-tabla">
              <thead>
                <tr>
                  <th style="width: 70px;">Orden</th>
                  <th>Planta</th>
                  <th>Área</th>
                  <th>Nombre</th>
                  <th>Proyecto</th>
                  <th>Mi comentario</th>
                  <th style="width: 150px;">Evaluar</th>
                  <th style="width: 140px;">Calificación Final</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(equipoEvaluador, index) in equiposEvaluador" :key="equipoEvaluador.id_ead_foro || index">
                  <td data-label="Orden">
                    <span class="eval-orden-badge">
                      {{ index + 1 }}
                    </span>
                  </td>
                  <td data-label="Planta">
                    <span class="eval-planta-badge">
                      {{ equipoEvaluador.planta }}
                    </span>
                  </td>
                  <td data-label="Área">
                    {{ equipoEvaluador.area }}
                  </td>
                  <td data-label="Nombre EAD" class="eval-nombre-ead">
                    {{ equipoEvaluador.nombre_ead }}
                  </td>
                  <td data-label="Proyecto" class="eval-text-izquierdo">
                    {{ equipoEvaluador.proyecto || "Sin proyecto asignado" }}
                  </td>
                  <td data-label="Mi comentario" class="eval-texto-izquierda eval-comentario">
                    {{ equipoEvaluador.comentario  }}
                  </td>
                  <td data-label="Acción">
                    <button
                      v-if="!isNaN(parseInt(equipoEvaluador.calificacion)) && parseInt(equipoEvaluador.calificacion) > 0"
                      type="button"
                      class="eval-btn eval-btn-reevaluar"
                      @click="modalPreguntas(equipoEvaluador.nombre_ead), consultarPreguntasEvaluador(equipoEvaluador.id_ead_foro), IDCalifiacion(equipoEvaluador.id_calificacion, equipoEvaluador.id_ead_foro, equipoEvaluador.comentario)">
                      <i class="bi bi-arrow-repeat"></i> Reevaluar
                    </button>
                    <button
                      v-else
                      type="button"
                      class="eval-btn eval-btn-evaluar"
                      @click="modalPreguntas(equipoEvaluador.nombre_ead), consultarPreguntasEvaluador(equipoEvaluador.id_ead_foro), IDCalifiacion(equipoEvaluador.id_calificacion, equipoEvaluador.id_ead_foro)">
                      <i class="bi bi-clipboard-check"></i> Evaluar
                    </button>
                  </td>
                  <td data-label="Calificacion Final">
                    <span
                      class="eval-calificacion-badge"
                      :class="{ 'calificado': !isNaN(parseFloat(equipo)) }">
                      {{ equipoEvaluador.calificacion }}
                    </span>
                  </td>
                </tr>

                <tr v-if="!equiposEvaluador || equiposEvaluador.length === 0">
                  <td colspan="8" class="eval-vacio">
                    No hay equipos asignados para evaluar en este momentos.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- FIN DE COMPETENCIA PLANTA -->
        <!--Modal Preguntas Evaluacion-->
        <div id="modalEvaluacion" class="modal" tabindex="-1" style="font-size: 0.9em; z-index: 2050;" data-bs-keyboard="false">
          <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content eval-modal-contenedor">

              <div class="eval-modal-header">
                <div class="eval-modal-titulo-grupo">
                  <span class="eval-modal-subtitulo">Formulario de Evaluación</span>
                  <h5 class="eval-modal-titulo">
                    <span>{{ tituloModal }}</span>
                    <span v-if="mensaje" class="eval-modal-mensaje">{{ mensaje }}</span>
                  </h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" @click="cerrarModalHistorial()"></button>
              </div>

              <div class="modal-body eval-modal-body">
                <div v-for="(preguntas, etapas, bloques) in preguntas_evaluar" :key="etapas" class="eval-etapa-card">
                  <div class="eval-etapa-header">
                    <span class="eval-etapa-nombre">{{ bloques + 1 }} - {{ etapas }}</span>
                    <div class="eval-etapa-meta">
                      <span class="eval-etapa-peso">{{ preguntas_evaluar[etapas][0].peso }}%</span>
                      <span
                        v-show="!contestado[etapas].includes('No') && !contestado[etapas].includes('Sin Contestar')"
                        class="eval-estado-pill completada">
                        <i class="bi bi-check-circle-fill me-1"></i>Completada
                      </span>
                      <span
                        v-show="contestado[etapas].includes('Sin Contestar')"
                        class="eval-estado-pill incompleta">
                        <i class="bi bi-exclamation-circle-fill me-1"></i>Sin completar
                      </span>
                    </div>
                  </div>

                  <table class="eval-preguntas-tabla">
                    <tbody>
                      <tr v-for="(pregunta, index) in preguntas_evaluar[etapas]" :key="pregunta.id">
                        <th class="eval-preg-num" scope="row">{{ bloques + 1 }}.{{ index + 1 }}</th>
                        <td class="eval-preg-texto">{{ pregunta.pregunta }}</td>
                        <td class="eval-preg-opciones" :class="{ 'sin-contestar': contestado[etapas][index] === 'Sin Contestar' }">
                          <div class="eval-opciones-grupo">
                            <label v-for="n in [0, 1, 2, 3, 4, 5]" :key="n" class="eval-opcion-item">
                              <input
                                type="radio"
                                class="eval-radio"
                                :value="n"
                                v-model="pregunta.valor"
                                :name="'contact' + pregunta.id"
                                :checked="parseInt(pregunta.valor) === n"
                                @click="guardarValor(pregunta.id, pregunta.id_ead_foro, n)">
                              <span class="eval-opcion-numero">{{ n }}</span>
                            </label>
                          </div>
                        </td>
                        <td class="eval-preg-check">
                          <i v-if="pregunta.valor != null" class="bi bi-check-circle-fill"></i>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <div class="eval-resumen-card">
                  <div style="overflow-x: auto;">
                    <table class="eval-resumen-tabla">
                      <thead>
                        <tr>
                          <th scope="col" style="width: 50px;">#</th>
                          <th scope="col" style="text-align: left;">Etapas</th>
                          <th scope="col">Puntos Máximos</th>
                          <th scope="col">Puntos Reales</th>
                          <th scope="col">Ponderación</th>
                          <th scope="col">Calificación</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(preguntas, etapas, bloques) in preguntas_evaluar" :key="'res-' + etapas">
                          <th scope="row">{{ bloques + 1 }}.</th>
                          <td style="text-align: left; font-weight: 500;">{{ etapas }}</td>
                          <td>{{ datosEvaluar[etapas].puntos_maximos }}</td>
                          <td>{{ datosEvaluar[etapas].puntos_reales }}</td>
                          <td>{{ datosEvaluar[etapas].ponderacion }}%</td>
                          <td style="font-weight: 600;">
                            {{ (((datosEvaluar[etapas].puntos_reales / datosEvaluar[etapas].puntos_maximos) * (datosEvaluar[etapas].ponderacion / 100)) * 100).toFixed(2) }}
                          </td>
                        </tr>
                        <tr class="eval-resumen-total">
                          <td></td>
                          <td style="text-align: left;">Total</td>
                          <td>{{ sumaPuntosMaximos }}</td>
                          <td>{{ sumaPuntosReales }}</td>
                          <td>{{ sumaPonderacion }}%</td>
                          <td>
                            <span class="eval-calificacion-final-pill">{{ calificacionEAD }}</span>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>

              <div class="eval-modal-footer">
                <div class="eval-footer-controles">
                  <input
                    type="text"
                    class="eval-input-comentario"
                    v-model="comentario"
                    placeholder="Comentario (Opcional)..." />

                  <button
                    v-if="examenFinalizado == 'Finalizado'"
                    type="button"
                    class="eval-btn-enviar listo"
                    @click="enviarCalificacion()">
                    <i class="bi bi-send-fill"></i> Enviar Calificación
                  </button>
                  <button
                    v-else
                    type="button"
                    class="eval-btn-enviar pendiente"
                    @click="contestarEvaluacion()">
                    <i class="bi bi-send-fill"></i> Enviar Calificación
                  </button>
                </div>

                <button
                  type="button"
                  class="eval-btn-cerrar"
                  data-bs-dismiss="modal"
                  @click="cerrarModalHistorial()">
                  Cerrar
                </button>
              </div>
            </div>
          </div>
        </div>
        <!--Fin modal-->
      </div>

      <!--/////////////////////////////////FOROS////////////////////////////////////////////////////////////////////////////////////////-->
      <div v-if="ventana == 'Crear Competencia'" class="foro-contenedor">
        <div class="foro-layout">
          <div class="foro-card">
            <div class="foro-card-header">
              <h5 class="foro-card-titulo">
                <i class="bi bi-trophy-fill"></i>
                Configurar Competencia
              </h5>
              <span class="foro-card-subtitulo">Nuevo Foro</span>
            </div>

            <div class="foro-card-body">
              <div class="foro-campo-grupo">
                <label class="foro-label">Nombre del foro</label>
                <input
                  type="text"
                  class="foro-input"
                  v-model="nombre_foro"
                  placeholder="Ej. Foro Regional Q4 2026">
              </div>

              <div class="foro-grid-2">
                <div class="foro-campo-grupo">
                  <label class="foro-label">¿Foro Global?</label>
                  <div class="foro-segmento">
                    <label class="foro-segmento-item">
                      <input
                        type="radio"
                        name="btnradio"
                        id="btnradio1"
                        value="true"
                        v-model="foroGlobal"
                        @change="resetearVariablesForo(), consultarEADxPlanta()">
                      <span class="foro-segmento-texto">Sí</span>
                    </label>
                    <label class="foro-segmento-item">
                      <input
                        type="radio"
                        name="btnradio"
                        id="btnradio2"
                        value="false"
                        v-model="foroGlobal"
                        @change="resetearVariablesForo()">
                      <span class="foro-segmento-texto">No</span>
                    </label>
                  </div>
                </div>

                <div class="foro-campo-grupo">
                  <label class="foro-label">Tipo de evaluación</label>
                  <div class="foro-segmento">
                    <label class="foro-segmento-item">
                      <input
                        type="radio"
                        name="tipoEvaluacion"
                        id="estandar"
                        value="estandar"
                        v-model="tipoEvaluacion">
                      <span class="foro-segmento-texto">
                        <i v-if="tipoEvaluacion === 'estandar'" class="bi bi-check-circle-fill text-success"></i>
                        Estándar
                      </span>
                    </label>
                    <label class="foro-segmento-item">
                      <input
                        type="radio"
                        name="tipoEvaluacion"
                        id="gonher"
                        value="gonher"
                        v-model="tipoEvaluacion">
                      <span class="foro-segmento-texto">
                        <i v-if="tipoEvaluacion === 'gonher'" class="bi bi-check-circle-fill text-success"></i>
                        Gonher
                      </span>
                    </label>
                  </div>
                </div>
              </div>

              <div class="foro-alcance-box">
                <div v-if="foroGlobal == 'true'" class="foro-grid-2">
                  <div class="foro-campo-grupo">
                    <label class="foro-label">Planta</label>
                    <select class="foro-select" v-model="select_planta_foro" @change="consultarEADxPlanta()">
                      <option value="">Multiplanta</option>
                      <option v-for="planta in plantasEADs" :key="planta" :value="planta">{{ planta }}</option>
                    </select>
                  </div>
                  <div class="foro-campo-grupo">
                    <label class="foro-label">Fecha del evento</label>
                    <input type="date" class="foro-input" v-model="fecha_foro">
                  </div>
                </div>

                <div v-if="foroGlobal == 'false'" class="foro-grid-3">
                  <div class="foro-campo-grupo">
                    <label class="foro-label">Planta</label>
                    <select class="foro-select" v-model="select_planta_foro" @change="cosultarEADxArea()">
                      <option value="" disabled>Seleccione...</option>
                      <option v-for="planta in plantasEADs" :key="planta" :value="planta">{{ planta }}</option>
                    </select>
                  </div>
                  <div class="foro-campo-grupo">
                    <label class="foro-label">Área</label>
                    <select class="foro-select" v-model="select_area_foro" @change="cosultarEADxPlantaxArea()">
                      <option value="" disabled>Seleccione...</option>
                      <option v-for="area in areasEADs" :key="area" :value="area">{{ area }}</option>
                    </select>
                  </div>
                  <div class="foro-campo-grupo">
                    <label class="foro-label">Fecha</label>
                    <input type="date" class="foro-input" v-model="fecha_foro">
                  </div>
                </div>
              </div>

              <div class="foro-listas-grid">
                <div class="foro-lista-panel">
                  <div class="foro-lista-header">
                    <span>Equipos EAD ({{ ckeckEADForo.length }})</span>
                  </div>
                  <div class="foro-lista-scroll">
                    <label
                      v-for="equipo in EADFiltrado"
                      :key="equipo.id"
                      class="foro-check-item">
                      <input type="checkbox" v-model="ckeckEADForo" :value="equipo.id">
                      <span>{{ equipo.nombre_ead }}</span>
                    </label>
                    <div v-show="EADFiltrado.length <= 0" class="foro-lista-vacia">
                      No hay EAD's disponibles con los filtros actuales.
                    </div>
                  </div>
                </div>

                <div class="foro-lista-panel">
                  <div class="foro-lista-header">
                    <span>Evaluadores ({{ ckeckEvaluadores.length }})</span>
                    <div class="foro-lista-acciones">
                      <button type="button" class="foro-btn-mini crear" @click="modalEvaluadores('Crear')" title="Nuevo evaluador">
                        <i class="bi bi-plus-lg"></i>
                      </button>
                      <button type="button" class="foro-btn-mini editar" @click="modalEvaluadores('Actualizar')" title="Editar evaluador seleccionado">
                        <i class="bi bi-pencil-fill"></i>
                      </button>
                      <button type="button" class="foro-btn-mini eliminar" @click="eliminarEvaluador()" title="Eliminar evaluador seleccionado">
                        <i class="bi bi-trash3-fill"></i>
                      </button>
                    </div>
                  </div>
                  <div class="foro-lista-scroll">
                    <label
                      v-for="evaluador in evaluadores"
                      :key="evaluador.id"
                      class="foro-check-item">
                      <input type="checkbox" v-model="ckeckEvaluadores" :value="evaluador.id">
                      <span>{{ evaluador.nombre }}</span>
                    </label>
                    <div v-if="!evaluadores || evaluadores.length === 0" class="foro-lista-vacia">
                      Sin evaluadores registrados.
                    </div>
                  </div>
                </div>
              </div>

              <button type="button" class="foro-btn-submit" @click="crearForo()">
                <i class="bi bi-plus-circle-fill"></i>
                Crear Foro
              </button>
            </div>
          </div>

          <div class="foro-card">
            <div class="foro-card-header">
              <h5 class="foro-card-titulo">
                <i class="bi bi-calendar2-check-fill"></i>
                Foros Creados
              </h5>
              <span class="foro-card-subtitulo">{{ foros.length }} registrados</span>
            </div>

            <div class="foro-tabla-scroll">
              <table class="foro-tabla">
                <thead>
                  <tr>
                    <th>Detalles</th>
                    <th style="text-align: left;">Nombre</th>
                    <th>Planta</th>
                    <th>Área</th>
                    <th>Fecha</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="foro in foros" :key="foro.id">
                    <td data-label="Detalles">
                      <button
                        type="button"
                        class="foro-btn-tabla foro-btn-ver"
                        @click="modalForosDetalles(foro.nombre_foro), consultarDetallesForo(foro.id)"
                        title="Ver resultados y posiciones">
                        <i class="bi bi-eye-fill"></i> Ver
                      </button>
                    </td>
                    <td data-label="Nombre" class="foro-nombre-celda">
                      {{ foro.nombre_foro }}
                    </td>
                    <td data-label="Planta">
                      <span class="foro-badge-planta">{{ foro.planta }}</span>
                    </td>
                    <td data-label="Área">
                      {{ foro.area }}
                    </td>
                    <td data-label="Fecha" style="white-space: nowrap;">
                      {{ foro.fecha }}
                    </td>
                    <td data-label="Estatus">
                      <button
                        v-if="foro.estatus == 'Cerrado'"
                        type="button"
                        class="foro-btn-tabla foro-btn-cerrado"
                        @click="estatusForo(foro.id, foro.nombre_foro, foro.estatus)">
                        <i class="bi bi-lock-fill"></i> Cerrado
                      </button>
                      <button
                        v-if="foro.estatus == 'Abierto'"
                        type="button"
                        class="foro-btn-tabla foro-btn-abierto"
                        @click="estatusForo(foro.id, foro.nombre_foro, foro.estatus)">
                        <i class="bi bi-unlock-fill"></i> Abierto
                      </button>
                    </td>
                    <td data-label="Acciones">
                      <button
                        type="button"
                        class="foro-btn-tabla foro-btn-editar"
                        @click="modalForoActualizar(foro.nombre_foro, foro.id)">
                        <i class="bi bi-pencil-square"></i> Actualizar
                      </button>
                    </td>
                  </tr>
                  <tr v-if="!foros || foros.length === 0">
                    <td colspan="7" class="foro-lista-vacia">
                      No hay foros creados todavía.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!--ModalUsuarios-->
        <div id="modal_evaluadores" class="modal" tabindex="-1" role="dialog">
          <div class="modal-dialog modal-dialog-centered modal-md" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <label style="font-size:1em" class="modal-title">{{accion_evaluador}} evaluador</label>
                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
              </div>
              <div class="modal-body text-center d-flex justify-content-center">
                <div class="row" v-if="accion_evaluador=='Crear'">
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Nombre</span>
                    <input type="text" class="w-75" v-model="nombre_evaluador">
                  </div>
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Usuario</span>
                    <input type="text" class="w-75" v-model="nomina_evaluador">
                  </div>
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Password</span>
                    <input type="text" class="w-75" v-model="contrasena_evaluador">
                  </div>
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Correo</span>
                    <input type="text" class="w-75" v-model="correo_evaluador">
                  </div>
                </div>
                <div class="row" v-if="accion_evaluador=='Actualizar'">
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Nombre</span>
                    <input type="text" class="w-75" v-model="nombre_evaluador">
                  </div>
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Usuario</span>
                    <input type="text" class="w-75" v-model="nomina_evaluador">
                  </div>
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Password</span>
                    <input type="text" class="w-75" v-model="contrasena_evaluador">
                  </div>
                  <div class="input-group mb-3">
                    <span class="input-group-text w-25" style="font-size: 0.8em;">Correo</span>
                    <input type="text" class="w-75" v-model="correo_evaluador">
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button v-if="accion_evaluador=='Crear'" type="button" class="btn btn-primary py-1" @click="guardarEvaluador('insertar')">Guardar</button>
                <button v-if="accion_evaluador=='Actualizar'" type="button" class="btn btn-warning py-1" @click="guardarEvaluador('actualizar')">Actualizar</button>
                <button type="button" class="btn btn-secondary py-1" @click="cerrarModal()">Salir</button>
              </div>
            </div>
          </div>
        </div>
        <!--FinModalDeDepartamento-->

        <!-- modal para actualizar foro -->
        <div id="modal_foros_actualizar" class="modal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
          <div class="modal-dialog modal-dialog-centered modal-fullscreen-lg-down modal-xl p-5">
            <div class="modal-content">
              <div class="modal-header">
                <label style="font-size: 1em" class="modal-title">Editar {{tituloModal}}</label>
                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
              </div>

              <div class="modal-body" style="font-size: 1em">
                <!-- Alert de mensaje de éxito o no -->
                <div v-if="alert" :class="'alert alert-' + alert.type + ' alert-dismissible fade show'" role="alert">
                  {{ alert.message }}

                  <button type="button" class="btn-close" @click="alert = null"></button>
                </div>
                <!-- CONTENIDO DEL FORO, TABLAS COMO EDITAR  -->
                <div class="scroll6">
                  <!-- CRUD EQUIPOS -->
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                      <thead style="background-color: #343a40 !important">
                        <tr class="text-center align-middle">
                          <th style=" background-color: #343a40 !important; color: white !important; width: 15%; ">
                            Ordenar
                          </th>
                          <th style="background-color: #343a40 !important; color: white !important; width: 45%; ">
                            EAD'S

                            <button v-if="actualizarEquipoEAD != true" class="btn btn-success btn-sm px-3 fw-semibold shadow-sm ms-4"
                              @click="modalForoAgregarEquipoEAD(), consultarEquiposEnAgregar()">
                              <i class="bi bi-plus-lg me-1"></i> Agregar Equipo
                            </button>
                          </th>
                          <th style="background-color: #343a40 !important; color: white !important;width: 40%;">
                            Opciones
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                        <!-- Fila para Agregar o Actualizar Equipo -->
                        <tr v-if="agregarEquipo || actualizarEquipoEAD" class="table-warning align-middle">
                          <td class="text-center text-muted fw-bold">#</td>
                          <td>
                            <select class="form-select form-select-sm" v-model="equipoEADSeleccionado">
                              <option v-if="agregarEquipo" :value="null">
                                Seleccione...
                              </option>
                              <option v-if="actualizarEquipoEAD && equipoActual" :value="equipoActual.id">
                                {{ equipoActual.nombre_ead }}
                              </option>
                              <option v-for="equiposEADS in eadsEquiposAdd" :key="equiposEADS.id"
                                :value="Number(equiposEADS.id)">
                                {{ equiposEADS.nombre_ead }}
                              </option>
                            </select>
                          </td>
                          <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                              <button class="btn btn-outline-secondary btn-sm px-2 py-1" @click="modalForoAddCancelar()">
                                <i class="bi bi-x-lg"></i> Cancelar
                              </button>
                              <button v-if="agregarEquipo" class="btn btn-success btn-sm px-2 py-1"
                                @click="guardarNuevoEquipoForo()">
                                <i class="bi bi-floppy-fill me-1"></i> Guardar
                              </button>
                              <button v-if="actualizarEquipoEAD" class="btn btn-primary btn-sm px-2 py-1"
                                @click="actualizarEquipoEnForo()">
                                <i class="bi bi-floppy-fill me-1"></i> Actualizar
                              </button>
                            </div>
                          </td>
                        </tr>

                        <!-- Filas de EADs Ordenadas -->
                        <tr v-for="(foroEAD, index) in eadsForoOrdenados" :key="foroEAD.ead_foro_id">
                          <td class="text-center">
                            <select :id="'forosEAD'+index" class="form-select form-select-sm text-center mx-auto"
                              style="width: 70px" @change="reordenarEquipoEAD(foroEAD.ead_foro_id, $event.target.value)"
                              title="Cambiar el orden">
                              <option v-for="numero in metodoFiltrar(foroEAD.id_foro)" :value="numero"
                                :selected="numero == foroEAD.orden">
                                {{ numero }}
                              </option>
                            </select>
                          </td>
                          <td class="fw-medium text-dark">{{ foroEAD.nombre_ead }}</td>
                          <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                              <button v-if="agregarEquipo != true && foroEAD.suma == 0 || foroEAD.suma == 'null'"
                                class="btn btn-outline-warning btn-sm px-2 py-1" @click="actualizarEquipoForo(foroEAD.id)">
                                <i class="bi bi-pencil-square me-1"></i> Actualizar
                              </button>
                              <button v-if="foroEAD.suma == 0 || foroEAD.suma == 'null'"
                                class="btn btn-outline-danger btn-sm px-2 py-1"
                                @click="eliminarEquipoEADForo(foroEAD.ead_foro_id, foroEAD.id_foro, foroEAD.orden)">
                                <i class="bi bi-trash-fill me-1"></i> Eliminar
                              </button>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- EVALUADORES -->
                  <div class="col-12 col-md-8 mx-auto mt-4">
                    <div class="text-white p-2 text-center fw-bold" style="background-color: #b80e0e; border-top-left-radius: 10px; border-top-right-radius: 10px; font-size: 0.85em">
                      Asignación de Evaluadores
                    </div>

                    <div class="bg-warning-subtle px-2 py-2 border-start border-end border-bottom text-dark text-center d-flex align-items-center justify-content-center gap-2" style="font-size: 0.75rem;">
                      <i class="bi bi-info-circle text-warning fs-5"></i>
                      <span>Marque o desmarque los evaluadores. Los que tienen calificación no se pueden modificar.</span>
                    </div>

                    <!-- Contenido -->
                    <div class="scroll3 border border-top-0 p-2 bg-light" style="border-bottom-left-radius: 10px; border-bottom-right-radius: 10px; max-height: 200px; overflow-y: auto">
                      <div class="input-group mb-1" v-for="(evaluador, index) in evaluadores" :key="evaluador.id">
                        <div class="input-group-text bg-white">
                          <input class="form-check-input mt-0" type="checkbox" v-model="EvaSeleccionadosForoC"
                            :value="evaluador.id" :id="'evaluador-' + evaluador.id"
                            :disabled="datosEvaluadoresCargados && evaluadorTieneCalificacion(evaluador.id)" />
                        </div>
                        <label class="form-control text-start bg-white text-dark"
                          :for="'evaluador-' + evaluador.id" style="font-size: 0.8em; cursor: pointer">
                          {{ evaluador.nombre }}
                          <span v-if="datosEvaluadoresCargados && evaluadorTieneCalificacion(evaluador.id)"
                            class="text-muted">(Ya hay calificación)</span>
                        </label>
                      </div>
                    </div>

                    <!-- BOTONES -->
                    <div class="d-flex justify-content-center gap-2 mt-3">
                      <button class="btn btn-outline-secondary btn-sm px-2 py-1" @click="modalCambiarEva()">
                        <i class="bi bi-x-lg"></i> Cancelar
                      </button>
                      <button class="btn btn-success btn-sm px-2 py-1" @click="cambiarEvaInForo()">
                        <i class="bi bi-floppy-fill me-1"></i> Guardar
                      </button>
                    </div>
                  </div>

                  <!-- Cambiar evaluador -->
                  <div v-if="EvaluadoresEvaluaron == true" class="card shadow-sm p-3 border-0 bg-light mx-auto mt-5"
                    style="max-width: 500px">

                    <!-- Sección de selección para ordenar -->
                    <div class="mb-3">
                      <label class="form-label small text-muted fw-bold d-block text-center mb-2">
                        Reemplazar evaluador (con evaluación previa)
                      </label>

                      <div class="row g-2 align-items-center">
                        <!-- Primer Selector: Evaluador actual -->
                        <div class="col-md-5">
                          <label :for="'forosEAD_1_'+index" class="form-label text-center text-muted d-block mb-1" style="font-size: 0.75rem;">
                            Evaluador actual:
                          </label>
                          <select :id="'forosEAD_1_'+index" class="form-select form-select-sm text-center"
                            v-model="evaluadorACambiar">
                            <option disabled hidden :value="null">Seleccione...</option>
                            <option v-for="calificacionEva in evaluadorConCalificacion"
                              :key="calificacionEva.id_evaluador" :value="calificacionEva.id_evaluador"
                              :id="'calificacionEva-' + calificacionEva.id_evaluador">
                              {{calificacionEva.nombre}}
                            </option>
                          </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-center justify-content-center pt-3">
                          <i class="bi bi-arrow-left-right text-muted fs-5"></i>
                        </div>

                        <!-- Segundo Selector: Nuevo evaluador -->
                        <div class="col-md-5">
                          <label :for="'forosEAD_2_'+index" class="form-label text-center text-muted d-block mb-1" style="font-size: 0.75rem;">
                            Nuevo evaluador:
                          </label>
                          <select :id="'forosEAD_2_'+index" class="form-select form-select-sm text-center"
                            v-model="nuevoEvaluadorCambio">
                            <option disabled hidden :value="null">Seleccione...</option>
                            <option v-for="evaluador in evaluadoresDisponibles" :key="evaluador.id"
                              :value="evaluador.id" :id="'evaluador-' + evaluador.id">
                              {{evaluador.nombre}}
                            </option>
                          </select>
                        </div>
                      </div>
                    </div>

                    <hr class="text-muted opacity-25 my-2" />

                    <!-- Botones -->
                    <div class="d-flex justify-content-center gap-2">
                      <button type="button" class="btn btn-outline-warning btn-sm px-3 shadow-none"
                        @click="cambiarEvaluadores()">
                        <i class="bi bi-pencil-square me-1"></i> Cambiar
                      </button>
                      <button type="button" class="btn btn-outline-danger btn-sm px-3 shadow-none" @click="cancelarActualizacionEvaluador()">
                        <i class="bi bi-x-circle me-1"></i> Cancelar
                      </button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="cerrarModal()">
                  Salir
                </button>
              </div>
            </div>
          </div>
        </div>
        <!-- Fin modal para actualizar foro -->

        <!--/////////////////////////////////////////////// MODAL VISUALIZAR FORO //////////////////// -->
        <div id="modal_foros_detalles" class="modal fade" id="exampleModal" tabindex="-1" data-bs-keyboard="false">
          <div class="modal-dialog modal-dialog-centered modal-fullscreen p-lg-4">
            <div class="modal-content border-0 shadow-lg">
              <!-- Header moderno -->
              <div class="modal-header border-bottom px-4 py-3" style="background-color: #b80e0e">
                <h5 class="modal-title fw-bold text-white" id="exampleModalLabel" style="font-size: 1.1em">
                  <i class="bi bi-trophy-fill text-white me-2"></i> Detalles:
                  {{tituloModal}}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                  @click="verMenu = 'Si'"></button>
              </div>

              <!-- Cuerpo del Modal -->
              <div class="modal-body p-4 bg-white" style="font-size: 0.95em">
                <div class="table-responsive scroll6">
                  <table class="table table-hover align-middle mb-0">
                    <thead class="table-light text-uppercase fs-7 text-muted border-bottom">
                      <tr>
                        <th class="py-3 text-center" style="width: 60px">#</th>
                        <th class="py-3">EAD's</th>
                        <th class="py-3">Proyecto</th>
                        <th class="py-3">Planta</th>
                        <th class="py-3">Área</th>
                        <th class="py-3 text-center" v-for="(evaluador, index) in evaluadoresForo">
                          <span class="d-block text-dark fw-semibold"
                            style="font-size: 0.9em">{{evaluador.nombre}}</span>
                          <span class="badge bg-light text-primary border mt-1">Evaluador {{index+1}}</span>
                        </th>
                        <th class="py-3 text-center text-black fw-bold">
                          Calificación
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(foroEAD, index) in eadsForo" :class="{
                                                                                        'table-success bg-opacity-10 fw-semibold': index === 0, 
                                                                                        'table-warning bg-opacity-10': index === 1, 
                                                                                        'table-active': index === 2}">

                        <!-- Columna de Puesto con Iconos para el Podio -->
                        <td class="text-center fw-bold">
                          <span v-if="index === 0" class="fs-6" title="Primer Lugar">👑 1 </span>
                          <span v-else-if="index === 1" class="fs-6" title="Segundo Lugar">🥈 2</span>
                          <span v-else-if="index === 2" class="fs-6" title="Tercer Lugar">🥉 3</span>
                          <span v-else class="text-muted">{{index+1}}</span>
                          <span v-else class="text-muted">{{index+1}}</span>
                        </td>

                        <td class="fw-medium text-dark">{{foroEAD.nombre_ead}}</td>

                        <td style="min-width: 250px">
                          <div class="row g-1 align-items-center">
                            <div class="col-10">
                              <input :id="'input'+index" v-if="editar_nombre_proyecto===index" type="text"
                                class="form-control form-control-sm" :value="foroEAD.proyecto" />
                              <span v-else class="text-dark">{{foroEAD.proyecto}}</span>
                            </div>
                            <div class="col-2">
                              <button type="button" class="btn btn-sm btn-outline-secondary border-0"
                                v-if="editar_nombre_proyecto===index"
                                @click="guardarNombreProyecto(foroEAD.ead_foro_id,index)"
                                title="Guardar">
                                <i class="bi bi-floppy-fill text-success"></i>
                              </button>
                              <button type="button" class="btn btn-sm btn-outline-secondary border-0"
                                v-else @click="editarNombreProyecto(index)" title="Editar">
                                <i class="bi bi-pencil"></i>
                              </button>
                            </div>
                          </div>
                        </td>

                        <td class="text-muted">{{foroEAD.planta}}</td>
                        <td class="text-muted">{{foroEAD.area}}</td>

                        <td class="text-center" v-for="evaluador in evaluadoresForo">
                          <span class="badge bg-light text-dark border px-2 py-1"
                            v-if="calificacionEvaluadorForo[foroEAD.ead_foro_id]">
                            {{calificacionEvaluadorForo[foroEAD.ead_foro_id][evaluador.id].calificacion}}
                          </span>
                        </td>

                        <!-- Calificación Promedio Final -->
                        <td class="text-center">
                          <span class="badge rounded-pill fs-6 px-3 py-2"
                            :class="index === 0 || index === 1 || index === 2 ? 'bg-success text-white border border-success' : 'bg-warning-subtle text-dark border border-warning'">
                            {{ (foroEAD.suma / (evaluadoresForo.length)).toFixed(3) }}
                          </span>
                        </td>
                      </tr>

                      <!-- Fila de Promedio General -->
                      <tr class="table-active fw-bold border-top border-2">
                        <td colspan="5" class="text-end text-muted uppercase">
                          Promedio General del Foro:
                        </td>
                        <td :colspan="evaluadoresForo.length"></td>
                        <td class="text-center text-success fs-5">
                          {{promedioCalificaciones}}
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Footer -->
              <div class="modal-footer bg-light px-4 py-3">
                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal"
                  @click="verMenu = 'Si'">
                  Cerrar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
    </div>




    <!-- ////////////////////////////////////////////////////////////////CREAR COMPETENCIA ÁREA ///////////////////////////////////////////// -->
    <!--<div v-if="ventana == 'CrearCompetenciaPlanta'">
                    <div class="col-12 col-sm-8 offset-sm-2 col-lg-6 offset-lg-3 col-xxl-4 offset-xxl-4 px-4 shadow-lg mt-3 border border-white rounded-3">
                        <div class="col-12">
                            <div class=" text-center" style="background-color: rgb(184, 14, 14);border-radius: 10px; margin-top: 20px; color: white; height: 41px;">
                                <div class=" d-flex" style="padding:2px 2px;">
                                    <span class="input-group-text" style="border-radius: 10px 0px 0px 10px; border-color: #b80e0e;">Nombre del foro: </span>
                                    <input class="form-control select" style="border-radius: 0px 10px 10px 0px; border-color: #b80e0e;">
                                    </input>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="  text-center" style="background-color: rgb(184, 14, 14); border-radius: 10px; margin-top: 20px; color: white; height: 41px;">
                                <div class="input-group" style="padding:2px 2px;">
                                    <span class="input-group-text " style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);">Planta: </span>
                                    <select class="form-control select" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);">
                                        <option v-for="i in 3">Planta {{i}}
                                        <option>
                                    </select>
                                    <span class="input-group-text" style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);">Fecha: </span>
                                    <input type="date" class="form-control select" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);">
                                    </input>
                                </div>
                            </div>
                            <div class=" text-center mt-3 ">
                                <div class="d-flex">
                                    <div class="col-6">
                                        <div class="text-center" style="border-radius: 10px; color: white; background-color: #b80e0e;font-size:14px;">
                                            Equipos EAD
                                        </div>
                                        <div class="scroll2">
                                            <div class="input-group mb-1" v-for="i in 10">
                                                <div class="input-group-text" style="border-radius: 0px;">
                                                    <input class="form-check-input" type="checkbox" value="" aria-label="Checkbox for following text input">
                                                </div>
                                                <label class="form-control" aria-label="Text input with checkbox" style="border-radius: 0px;">Equipo nombre</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 ms-2">
                                        <div class="text-center" style="border-radius: 10px; color: white; background-color: #b80e0e; font-size:14px;">
                                            Evaluadores
                                        </div>
                                        <div class="scroll3">
                                            <div class="input-group mb-1" v-for="i in 10">
                                                <div class="input-group-text" style="border-radius: 0px;">
                                                    <input class="form-check-input" type="checkbox" value="" aria-label="Checkbox for following text input">
                                                </div>
                                                <label class="form-control" aria-label="Text input with checkbox" style="border-radius: 0px;">Evaluador</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <button class="botones-crear rounded-pill mt-2 border-0">Crear foro</button>
                                </div>
                            </div>
                        </div>
                        <div class="">
                            <div class="text-center " style="border-radius: 10px; margin-top: 20px; color: white; background-color: #b80e0e;font-size:14px;">
                                Foros creados
                            </div>
                            <div class="scroll4">
                                <table class=" table table-bordered text-center  mt-3">
                                    <thead class="sticky-top">
                                        <tr>
                                            <th>
                                                Nombre de equipo
                                            </th>
                                            <th>
                                                Visualizar
                                            </th>
                                            <th>
                                                Actualizar
                                            </th>
                                            <th>
                                                Eliminar
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="i in 10">
                                            <td>
                                                nombre1
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                                    <i class="bi bi-eye"></i>
                                                </button>
                                            </td>
                                            <td>
                                                <button class="btn btn-warning btn-boton">
                                                    Actualizar
                                                </button>
                                            </td>
                                            <td>
                                                <button class="btn btn-danger btn-boton">
                                                    Eliminar
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>-->
    <!--/////////////////////////////////////////////// MODAL VSUALIZAR FORO //////////////////// -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/panel.js?<?php echo time(); ?>"></script>
    <script src="js/header.js?<?php echo time(); ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
  </body>

  </html>

<?php
} else {
  session_destroy();
  header("Location:index.php");
} ?>