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
                    :class="'tipo-' + notificacion_toast.tipo"
                    >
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
            <div class="row d-flex text-center">
                <?php
                if (isset($_SESSION['tipo_acceso']) && $_SESSION['tipo_acceso'] != 'Evaluador') {
                ?>
                    <div v-show="verMenu=='Si' && !(tipo_usuario == 'ColaboradorLider' && (ventana == 'Graficas' || ventana == 'ScoreCard'))" class="col-1 dropdown" style="width:180px;  z-index: 2000; ">
                        <button class="dropbtn text-white" style="max-height:10px;" @click="toggleMenu()">
                            <i class="bi bi-list me-5">Menú</i>
                        </button>
                        <div class="dropdown-content" id="menuEAD"><!-- class="dropdown-content"  :class="{ 'show': menuAbierto }" -->
                            <?php
                            if (isset($_SESSION['tipo_acceso'])) {

                                if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador')) {
                            ?>
                                    <a><i class="bi bi-gear-fill">Configuracion</i></a>
                                    <a><button class="btn_menu" @click="ventanas('Departamentos'), toggleMenu()"><b>Departamentos</b></button></a>
                                    <a><button class="btn_menu" @click="ventanas('Usuarios'), toggleMenu()"><b>Usuarios</b></button></a>
                                <?php }

                                if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador') || isset($_SESSION['tipo_acceso']) && $_SESSION['tipo_acceso'] == 'Consultor') { ?>
                                    <a><i class="bi bi-diagram-3-fill"> Equipos alto desempeño</i></a>
                                    <a> <button class="btn_menu" @click="ventanas('Crear EAD'), toggleMenu(), consultarColaboradores(),consultarEAD()"><b>Crear EAD</b></button></a>
                                    <a><i class="bi bi-people-fill"></i>Gestión</a>
                                    <a> <button class="btn_menu" @click="ventanas('Gestion Sesiones'),consultarEADXID(),consultarEAD(),tomarDiaActual(),consultarCantidadFaseXEtapas(),tomarAnioActual(),semanasAnio(), toggleMenu()"><b> Gestion de Sesiones</b></button></a>
                                <?php }

                                if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador')) {
                                ?>
                                    <a><button class="btn_menu" @click="ventanas('Capacitaciones'), consultarCapacitacion(), toggleMenu()"><b>Capacitaciones</b></button></a>
                                    <a><button class="btn_menu" @click="ventanas('Documentos Equipos'), consultarEAD(), toggleMenu()"><b>Documentos Equipos</b></button></a>
                                <?php
                                }
                                ?>
                                <?php
                                if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'Admin') {
                                ?>

                                    <a><i class="bi bi-question-circle-fill">Preguntas</i></a>
                                    <a><button class="btn_menu" @click="ventanas('Preguntas'),consultarPreguntas(), toggleMenu()"><b> Preguntas</b></button></a>
                                    <a><i class="bi bi-trophy-fill"> Competencias</i></a>
                                    <a><button class="btn_menu" @click="ventanas('Crear Competencia'),cosultarEADxPlantaxArea(),consultarPlantasEADs(),consultarEvaludores(),consultarForos(), toggleMenu()"><b>Foros</b></button></a>
                                    <!--<a><button class="btn_menu" @click="ventanas('CrearCompetenciaPlanta')"><b>Crear comp. planta </b></button></a>-->
                                    <!--<a><button class="btn_menu" @click="ventanas('Competencias')"><b>Competencia</b></button></a>-->
                                    <!--<a><button class="btn_menu" @click="ventanas('CompetenciaPlanta')"><b>Competencia de planta</b></button></a>-->
                                    <!--<a><button class="btn_menu" @click="ventanas('Evaluar')"><b>Evaluar</b></button></a>-->

                                <?php }
                                if (isset($_SESSION['tipo_usuario']) && ($_SESSION['tipo_usuario'] == 'Admin' || $_SESSION['tipo_usuario'] == 'Coordinador')) {
                                ?>
                                    <a><i class="bi bi-bar-chart-line-fill"> Graficos</i></a>
                                    <a><button class="btn_menu" @click="ventanas('Ponderación'),consultarCriterio(),consultarPonderaciones(),consultarEAD(), toggleMenu()"><b>Ponderación</b></button></a>
                                    <a><button class="btn_menu" @click="ventanas('Graficas'),consultarEAD(),consultarCriterios(), toggleMenu()"><b>Graficas</b></button></a>
                                    <a><button class="btn_menu" @click="ventanas('ScoreCard'),consultarEAD(),consultarSeguimientoAsistencia(),consultarScoreCard(), toggleMenu()"><b>Scorecard</b></button></a>
                                    <a><button class="btn_menu" @click="ventanas('Puntos'), consultarCumplimientoScorecard(), toggleMenu()"><b>Puntos</b></button></a>
                            <?php }
                            }
                            ?>
                        </div>
                    </div>
                <?php
                }
                ?>
                <div class="row container-fluid divLineaMenu d-flex text-center align-items-center text-light" style="font-size:14px; min-height:30px ">
                    <div class="offset-2 col-4 offset-lg-2 col-lg-2 d-flex justify-content-center align-items-center">
                        <label class="text-center" style="font-size: 0.7em"> Ventana: {{ventana}} </label>
                    </div>
                    <div class="col-6 col-lg-8">
                        <div class="row">
                            <div class="col-6">
                                <label style="font-size: 0.7em"> <?php echo $_SESSION['nombre']; ?> (<?php echo $_SESSION['tipo_acceso']; ?>) </label>
                            </div>
                            <!-- holichi -->

                            <?php if ($_SESSION['tipo_acceso'] == 'ColaboradorLider') { ?>
                                <!-- <div class="col-6">
                                        <a href="index.php"><button class="btn btn-danger btn-salir  rounded-pill border-0 mt-0 py-0"><i class="bi bi-door-closed"></i> Salir</button></a>
                                    </div> -->
                            <?php } else { ?>
                                <div class="col-6">
                                    <a href="index.php"><button class="btn btn-danger btn-salir  rounded-pill border-0 mt-0 py-0"><i class="bi bi-door-closed"></i> Salir</button></a>
                                </div>
                            <?php } ?>

                        </div>
                    </div>
                </div>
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
            </div>
            <div v-if="ventana=='Usuarios'" class="row"> <!--bloque USUARIO-->

                <div class="seccion1 col-12  col-lg-4 mt-2">

                    <div class="formulario col-12 mx-auto col-sm-112 col-lg-10  col-xl-8 col-xxl-6  pt-4 ps-2 pe-2 ps-lg-3  pe-lg-3  rounded shadow-sm">
                        <h6 class="text-center label-session "><b>{{titulo_formulario_usuarios}}</b></h6>
                        <form @submit.prevent="nuevoActualizarUsuario" method="POST">
                            <div class="mb-2 position-relative">
                                <label class="label-session">Nombre</label>
                                <input type="text" class="form-control" v-model="nombre" @input="buscarSugerencias" autocomplete="off" required>

                                <ul v-if="sugerencias_colaboradores.length > 0" class="list-group position-absolute w-100 shadow-sm bg-white" style="z-index: 1000;">
                                    <li
                                        v-for="sugerencia in sugerencias_colaboradores"
                                        :key="sugerencia.id"
                                        class="list-group-item list-group-item-action"
                                        style="cursor: pointer"
                                        @click="seleccionarColaborador(sugerencia)">
                                        {{ sugerencia.colaborador }} - <small class="text-muted">Nómina: {{ sugerencia.numero_nomina }}</small>
                                    </li>
                                </ul>
                            </div>

                            <div class="mb-2">
                                <label class=" label-session ">Nómina (Usuario)</label>
                                <input type="text" class="form-control" v-model="nomina" required disabled>
                            </div>
                            <div class="mb-2">
                                <label class=" label-session ">Contraseña:</label>
                                <input type="text" class="form-control" v-model="contrasena" required>
                            </div>
                            <div class="mb-2">
                                <label class="label-session">Planta</label>
                                <select v-model="selector_planta" class="form-control select">
                                    <option disabled default value="">Seleccione Planta..</option>
                                    <option v-for="planta in plantas" :value="planta.nombre">{{planta.nombre}}</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="label-session ">Área</label>
                                <select v-model="selector_area" class="form-control select">
                                    <option disabled default value="">Seleccione Área..</option>
                                    <option v-for="area in areas" :value="area.nombre">{{area.nombre}}</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class=" label-session ">Procesos</label>
                                <select v-model="selector_subarea" class="form-control select">
                                    <option disabled default value="">Seleccione Proceso.</option>
                                    <option v-for="subarea in subareas" :value="subarea.nombre">{{subarea.nombre}}</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class=" label-session ">Tipo usuario</label> <label @click="datosModalTipoUsuario()"><i class="icono-mas bi bi-plus-circle p-1"></i></label>
                                <select v-model="selector_tipo_usuario" class="form-control select">
                                    <option disabled default value="">Seleccione Tipo..</option>
                                    <option v-for="tipo in tipos" :value="tipo">{{tipo}}</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class=" label-session ">Accesos</label>
                                <select v-model="selector_tipo_acceso" class="form-control select">
                                    <option disabled default value="">Seleccione Acceso..</option>
                                    <option v-for="acceso in tipo_accesos" :value="acceso">{{acceso}}</option>
                                </select>
                            </div>

                            <div class="text-center mt-3 mb-3 d-flex justify-content-evenly">
                                <button class="btn" :class="bandera_alta_o_actualizar== 1 ? 'btn-danger':'btn-warning'" type="submit">{{texto_btn_submit}}</button>
                                <button v-if="bandera_alta_o_actualizar== 2" class="btn btn-secondary" type="button" @click="actualizarUsuario('insertar')">Cancelar</button>
                            </div>

                        </form>
                    </div>
                </div>
                <div class="seccion2 col-12 col-lg-8 mt-2">
                    <div class="scroll">
                        <table class="table table-striped table-bordered border-dark ">
                            <thead class=" border-dark">
                                <tr class="text-center ">
                                    <th scope="col">#</th>
                                    <th scope="col">Nombre</th>
                                    <th scope="col">Nómina</th>
                                    <th scope="col">Contraseña</th>
                                    <th scope="col">Planta</th>
                                    <th scope="col">Área</th>
                                    <th scope="col">Proceso</th>
                                    <th scope="col">Tipo</th>
                                    <th scope="col">Accesos</th>
                                    <th scope="col">Actualizar</th>
                                    <th scope="col">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(usuario, index) in usuarios">
                                    <th scope="row">{{index+1}}</th>
                                    <td>{{usuario.nombre}}</td>
                                    <td class="text-center">{{usuario.nomina}}</td>
                                    <td class="text-center">{{usuario.contrasena}}</td>
                                    <td class="text-center">{{usuario.planta}}</td>
                                    <td>{{usuario.area}}</td>
                                    <td>{{usuario.subarea}}</td>
                                    <td>{{usuario.tipo_usuario}}</td>
                                    <td>{{usuario.tipo_acceso}}</td>
                                    <td class="text-center"><button v-if="bandera_alta_o_actualizar == 1" class="btn btn-warning btn-boton px-2 py-0" @click="actualizarUsuario('actualizar',usuario.id)">Actualizar</button></td>
                                    <td class="text-center"><button v-if="usuario.tipo_acceso=='Usuario' && bandera_alta_o_actualizar == 1" class="btn btn-danger btn-boton px-2 py-0" @click="eliminarUsuario(usuario.id)">Eliminar</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!--ModalUsuarios-->
                <div id="modalUsuarios" class="modal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Tipo de Usuario</h5>
                                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center d-flex justify-content-center">
                                <label class="me-1 my-auto">Nuevo: </label><input class="form-control w-50" type="text" v-model="nuevo_tipo_usuario"></input>
                                <button class="btn btn-success btn-guardar ms-3 px-2 py-0 my-1" @click="tipoUsuariosCRUD('insertar')">Agregar</button>

                            </div>
                            <div class="p-2">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Tipo Usuarios</th>
                                            <!--<th scope="col">Actualizar</th>-->
                                            <th scope="col">Eliminar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(tipo, index) in tipos" :key="index">
                                            <td>{{tipo}}</td>
                                            <!--<td><button class="btn btn-warning btn-boton px-2 py-0">Actualizar</button></td>-->
                                            <td><button class="btn btn-danger btn-boton px-2 py-0" @click="tipoUsuariosCRUD('eliminar',tipo)">Eliminar</button></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary py-1" @click="cerrarModal()">Salir</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--FinModalDeDepartamento-->
            </div><!--FIN BLOQUE USUARIOS-->
            <div v-if="ventana=='Departamentos'" class="row"> <!--bloque DEPARTAMENTO-->

                <div class="col-12 col-lg-4 flex-colum  align-items-center text-center">
                    <div class="cinta-tablas px-2 rounded-top ">
                        <button class="botones-crear  rounded-pill border-0 my-1 px-2 mb-2" @click="datosModal('Planta','Nueva')">Crear Planta</button>
                    </div>
                    <div class="scroll w-100 ">
                        <table class="table  table-bordered border-dark ">
                            <thead class=" border-dark">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Planta</th>
                                    <th scope="col">Actualizar</th>
                                    <th scope="col">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody class=" border-dark text-start">
                                <tr v-for="(planta, index) in plantas">
                                    <th scope="row">{{index+1}}</th>
                                    <td>{{planta.nombre}}</td>
                                    <td><button class="btn btn-warning btn-boton px-2 py-0" @click="datosModal('Planta','Actualizar',planta.id,planta.nombre)">Actualizar</button></td>
                                    <td><button class="btn btn-danger btn-boton px-2 py-0 " @click="eliminarDepartamento('Planta',planta.id)">Eliminar</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12 col-lg-4 flex-colum  align-items-center text-center">
                    <div class="cinta-tablas  px-2 rounded-top">
                        <button class="botones-crear  rounded-pill border-0 my-1 px-2 mb-2" @click="datosModal('Área','Nueva')">Crear Área</button>
                    </div>
                    <div class="scroll w-100">
                        <table class="table table-bordered border-dark  ">
                            <thead class=" border-dark rounded-top">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Área</th>
                                    <th scope="col">Actualizar</th>
                                    <th scope="col">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody class=" border-dark text-start">
                                <tr v-for="(area, index) in areas">
                                    <th scope="row">{{index+1}}</th>
                                    <td>{{area.nombre}}</td>
                                    <td><button class="btn btn-warning btn-boton px-2 py-0" @click="datosModal('Área','Actualizar',area.id,area.nombre)">Actualizar</button></td>
                                    <td><button class="btn btn-danger btn-boton px-2 py-0" @click="eliminarDepartamento('Area',area.id)">Eliminar</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-12 col-lg-4 flex-colum  align-items-center text-center">
                    <div class="cinta-tablas  px-2 rounded-top">
                        <button class="botones-crear  rounded-pill border-0 my-1 px-2 mb-2" @click="datosModal('Subárea','Nueva')">Crear Proceso</button>
                    </div>
                    <div class="scroll w-100">
                        <table class=" table table-bordered border-dark  ">
                            <thead class="border-dark ">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Subárea</th>
                                    <th scope="col">Actualizar</th>
                                    <th scope="col">Eliminar</th>
                                </tr>
                            </thead>
                            <tbody class=" border-dark text-start">
                                <tr v-for="(subarea, index) in subareas">
                                    <th scope="row">{{index+1}}</th>
                                    <td>{{subarea.nombre}}</td>
                                    <td><button class="btn btn-warning btn-boton px-2 py-0" @click="datosModal('Subárea','Actualizar',subarea.id,subarea.nombre)">Actualizar</button></td>
                                    <td><button class="btn btn-danger btn-boton px-2 py-0" @click="eliminarDepartamento('Subarea',subarea.id)">Eliminar</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--ModalDepartamento-->
                <div id="modal" class="modal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{accion_departamento}} {{departamento}}</h5>
                                <button type="button" class="btn-close" @click="cerrarModal()" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center d-flex justify-content-center">
                                <label class="me-1 my-auto">Nombre: </label><input class="form-control w-50" type="text" v-model="nuevo_departamento"></input>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary py-1" @click="cerrarModal()">Salir</button>
                                <button v-if="accion_departamento=='Actualizar'" type="button" class="btn btn-warning py-1" @click="actualizarDepartamento()">Actualizar</button>
                                <button v-else type="button" class="btn btn-primary py-1" @click="nuevoDepartamento()">Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--FinModalDeDepartamento-->
            </div><!--FIN BLOQUE USUARIOS-->


            <div v-if="ventana=='Crear EAD'" class="row"> <!--bloque CREAR EAD-->
                <div class="col-12 col-lg-6  col-xl-5 contenido d-flex justify-content-center align-items-center">
                    <div class="row contenido-form  border border-5 shadow-lg text-center">
                        <div><!--agrupando todos los campos-->
                            <div class="col-12 mt-3"> <!--nombre del equipo-->
                                <div>
                                    <span>Nombre del equipo</span>
                                </div>
                                <div>
                                    <input v-model="nombre_ead" type="text" class="input-nombreEAD w-75 text-center"></input>
                                </div>
                            </div>
                            <div class="col-12"><!--Planta-->
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text ">Planta</span>
                                    <select v-model="select_planta" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="planta in plantas">
                                            {{planta.nombre}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12"><!--Area-->
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Area</span>
                                    <select v-model="select_area" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="area in areas">
                                            {{area.nombre}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12"><!--Proceso-->
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Proceso</span>
                                    <select v-model="select_proceso" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="subarea in subareas">
                                            {{subarea.nombre}}
                                        </option>
                                        <option value="No aplica">No aplica</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12"><!--Lider del Equipo-->

                            </div>
                            <div class="col-12"><!---->
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Coordinador</span>
                                    <select v-model="select_coordinador" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="usuario in filtraCordinador()">
                                            {{usuario.nombre}}
                                        </option>
                                        <option value="No aplica">No aplica</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Jefe de Área</span>
                                    <select v-model="select_jefe_area" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="usuario in filtraJefeArea()">
                                            {{usuario.nombre}}
                                        </option>
                                        <option value="No aplica">No aplica</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Ing. de Proceso</span>
                                    <select v-model="select_ing_proceso" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="usuario in filtraIngenieroProceso()">
                                            {{usuario.nombre}}
                                        </option>
                                        <option value="No aplica">No aplica</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Ing. de Cálidad</span>
                                    <select v-model="select_ing_calidad" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="usuario in filtraIngenieroCalidad()">
                                            {{usuario.nombre}}
                                        </option>
                                        <option value="No aplica">No aplica</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Supervisor</span>
                                    <select v-model="select_supervisor" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option v-for="usuario in filtraSupervisor()">
                                            {{usuario.nombre}}
                                        </option>
                                        <option value="No aplica">No aplica</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="input-group mt-3">
                                    <span class="text-ezquierdo-form input-group-text">Tipo de Equipo</span>
                                    <select v-model="select_tipo_ead" class="form-control select" aria-label="With textarea">
                                        <option disabled default value="">Seleccione...</option>
                                        <option value="EAD">EAD</option>
                                        <option value="EAD Consultor">EAD Consultor</option>
                                        <!--<option value="Consultor PDCA">EAD Consultor (PDCA)</option>
                                        <option value="Consultor DMAIC">EAD Consultor (DMAIC)</option>-->
                                    </select>
                                </div>
                            </div>
                            <div v-if="checkIntegrantes.length>0" class="col-12 text-center " style="font-size:10px">
                                <label class="mt-2"> Integrantes:</label>
                                <ul class="text-start">
                                    <li class="listaIntegrantes d-flex d-block" v-for="(integrantes,index) in checkIntegrantes" @mouseover="mostrar(index)" @mouseleave="ocultar(index)" @click="asignarLiderEquipo(index)"> {{index+1}}.- {{integrantes.split("<->")[1]}} <i style="display:none" :id="'estrella'+index" class="estrella bi-star-fill"></i></li>
                                </ul>
                                <label v-if="select_lider_equipo==''" class="alert alert-warning p-2">De los integrantes seleccionados, de click para identificar el Líder</label>
                                <label v-if="select_lider_equipo!=''">Líder el Equipo:</label><b>{{select_lider_equipo.split("<->")[1]}}</b>
                            </div>
                            <div class="col-12 text-center mt-4 mb-2">
                                <button v-if="var_actualizarEAD" class="botones-actualizar rounded-pill border-0 my-1 px-2 mb-2" @click="crearEAD('actualizar')">Actualizar EAD</button>
                                <button v-if="!var_actualizarEAD" class="botones-crear  rounded-pill border-0 my-1 px-2 mb-2" @click="crearEAD('insertar')">Crear EAD</button>
                                <button v-if="var_actualizarEAD" class="botones-cancelar rounded-pill border-0 my-1 px-2 mb-2 ms-2" @click="cancelarActualizar()">Cancelar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-3 col-xl-2"><!--Colaboradores-->
                    <div class="d-flex justify-content-around mt-2 mb-1">
                        <button class="btn btn-success btn-boton px-2 py-0 me-2" @click="modalAltaColaborador()"><i class="bi bi-person-plus-fill"></i> Dar de alta colaborador</button>
                        <button class="btn btn-danger btn-boton px-2 py-0 ms-2" @click=" modalBajaColaborador()"><i class="bi bi-person-x-fill"></i> Dar de baja colaborador</button>
                    </div>
                    <span class=" badge text-light bg-secondary mb-2 w-100">Selecciona los colaboradores</span>
                    <div class="input-group mb-3">
                        <span class="input-group-text" id="basic-addon1"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Buscar por nombre o nómina" v-model="buscar_colaborador" @keyup="consultarColaboradores()" aria-label="Username" aria-describedby="basic-addon1">
                    </div>
                    <div class="scroll w-100">
                        <div class="form-check" v-for="colaborador in colaboradores" style="font-size:0.7em;">
                            <input class="form-check-input" type="checkbox" :value="colaborador.id+'<->'+colaborador.colaborador" v-model="checkIntegrantes" @change="seleccionadosIntegrantes(), colaboradorDesmarcado($event,colaborador.id)" id="flexCheckDefault">
                            <label class="form-check-label" for="flexCheckDefault">
                                {{colaborador.colaborador}} ({{colaborador.numero_nomina}})
                            </label>
                        </div>
                    </div>
                </div>
                <div class=" col-xl-5 scroll6">
                    <div class="row">
                        <div class="col-6 d-flex justify-content-center" v-for="(equipos, index) in consultaEAD" :key="index">
                            <div class="tarjeta my-2">
                                <div class="container text-center">
                                    <label class="letrasCard text-center mb-2">
                                        {{ equipos[0].nombre_ead }}
                                    </label>
                                    <br>
                                    <b class="letrasCard">Planta:</b> {{ equipos[0].planta }}
                                    <b class="letrasCard">Area:</b> {{ equipos[0].area }}<br>
                                    <span class="badge bg-dark" style="font-size: 0.7em">Lider: {{equipos[0].lider_equipo.split('<->')[1]}} <i class="bi-star-fill text-warning"></i></span>
                                    <ul class="text-start">
                                        <li v-for="(integrante, posicion) in integrantesEAD[equipos[0].id]" style="margin-bottom: 2px; font-size: 12px;">
                                            {{ posicion+1 }}.- {{ integrante.colaborador }}
                                        </li>
                                    </ul>
                                </div>
                                <div class="d-flex justify-content-center">
                                    <div>
                                        <button class="btn btn-primary btn-boton px-2 py-0 ms-3" @click="modalAsignarTabla(equipos[0].id)">
                                            <i class="bi bi-table"></i> Asignar Acceso
                                        </button>
                                    </div>
                                    <div>
                                        <button class="btn btn-warning btn-boton px-2 py-0 ms-3" @click="datosParaEditarEAD(equipos[0].id,index)">
                                            <i class="bi bi-pencil"></i> Actualizar
                                        </button>
                                    </div>
                                    <div>
                                        <button class="btn btn-danger btn-boton px-2 py-0 ms-3" @click="eliminarEquipo(equipos[0].id,equipos[0].nombre_ead)">
                                            <i class="bi bi-pencil"></i> Eliminar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Asignar Tabla a colaborador-->
                <div id="modal_asignar_tabla" class="modal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="mx-auto">Asignar Tabla</h6>
                                <button type="button" class="badge rounded-pill bg-secondary border border-0" @click="cerrarModal()">X</button>
                            </div>
                            <div class="row modal-body  text-start text-sm-center d-flex justify-content-around">
                                <div class="tarjeta2 my-2" v-if="equipoAsignarTabla.length>0">
                                    <div class="container text-center">
                                        <ul class="text-start">
                                            <li v-for="(integrante, posicion) in equipoAsignarTabla" style="margin-bottom: 50px; font-size: 12px;">
                                                <div class="col-12 d-flex">
                                                    <div class="col-6">
                                                        {{ posicion+1 }}.- {{ integrante.colaborador }}
                                                    </div>
                                                    <div class="col-6" v-if="criterioAsignar.length>0">
                                                        <select class="form-select me-5" style="font-size:0.9em" v-model="seleccionarAcceso[posicion]" @change="asignarAccesoGrafica(integrante.id,posicion)">
                                                            <option value="">Sin Acceso</option>
                                                            <option v-for="criterio in criterioAsignar" :value="criterio.id">{{criterio.nombre}}</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-6" v-else>
                                                        <span class="badge bg-warning text-dark">Asigne una ponderación al equipo. </span>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary py-1" @click="cerrarModal()">Salir</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Fin Modal Alta-->

                <!--Modal Alta-->
                <div id="modal_alta_colaborador" class="modal" tabindex="-1" role="dialog">
                    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="mx-auto">Alta de Colaborador</h6>
                                <button type="button" class="badge rounded-pill bg-secondary border border-0" @click="cerrarModal()">X</button>
                            </div>
                            <div class="row modal-body  text-start text-sm-center d-flex justify-content-around">
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text">Nombre</span>
                                    <input type="text" id="nombre_colaborador" v-model="nombre_colaborador" class="form-control" @keyup="todasMayusculas()" placeholder="Nombre Completo">
                                </div>
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text">Número</span>
                                    <input type="text" v-model="nomina_colaborador" class="form-control" placeholder="Coloque nómina">
                                </div>
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text">Planta</span>
                                    <select class="form-select" v-model="planta_colaborador">
                                        <option value="" disabled>Seleccione planta</option>
                                        <option value="ENERYA">Enerya</option>
                                        <option value="RIASA">Riasa</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary py-1" @click="cerrarModal()">Salir</button>
                                <button type="button" class="btn btn-primary py-1" @click="guardarNuevoColaborador()">Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Fin Modal Alta-->

                <!--Modal Baja colaborador-->
                <div id="modal_baja_colaborador" class="modal fade" tabindex="-1">
                    <div class="modal-dialog modal-md">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6>Baja de Colaborador</h6>
                                <button type="button" class="badge rounded-pill bg-secondary border border-0" @click="cerrarModal()">X</button>
                            </div>
                            <div class="modal-body text-start text-md-center">
                                <p class="fw-bold">¿Seguro que deseas dar de baja al siguiente colaborador? </p>
                                <ul class="list-unstyled text-center text-decoration-underline">
                                    <li class="text-capitalize text-danger" v-for="(integrantes,index) in checkIntegrantes"> {{integrantes.split("<->")[1].toLowerCase()}}
                                </ul>
                                <label style="font-size: 0.7rem;" class="text-center text-muted">Al dar de baja, el colaborador perderá el acceso a la aplicación y se eliminarán sus permisos.</label>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary py-1 btn-sm" @click="cerrarModal()">Cancelar</button>
                                <button type="button" class="btn btn-danger py-1 btn-sm" @click="bajaColaborador()">Si, dar de baja</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- FIN Modal Baja colaborador-->
            </div>
            <div class="container-fluid" v-if="ventana == 'Gestion Sesiones'">
                <div class="row barra-gris">
                    <div class="col-12 ">
                        <div class="row g-2 mt-2 mb-2 align-items-center justify-content-center">

                            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == 'Admin') { ?>

                                <div class="col-12 col-md-6 col-xl-3 d-flex justify-content-center">
                                    <button class="btn py-1 w-100"
                                        style="font-size:12px; max-width:200px;"
                                        :class="{'btn-success': documento_definicion.length > 0, 'btn-primary': documento_definicion.length <= 0}"
                                        @click="modalDocumentoDefinicionDeProyectos()"
                                        :disabled="!seleccion_eds_areas.length">
                                        <i class="bi bi-folder-plus"></i>
                                        Definición Proyectos ({{documento_definicion.length}})
                                    </button>
                                </div>

                                <div class="col-12 col-md-6 col-xl-2">
                                    <div class="input-group  d-flex justify-content-center">
                                        <label class="input-group-text" style="font-size:0.8em">Área</label>
                                        <select class="form-select"
                                            style="font-size:12px; max-width:200px;"
                                            v-model="seleccion_eds_areas"
                                            @change="filtrandoEADsGestion()"
                                            style="font-size:0.8em">
                                            <option value="">Todas las áreas..</option>
                                            <option v-for="area in uniqueAreas()" :value="area">{{area}}</option>
                                        </select>
                                    </div>
                                </div>

                            <?php } ?>

                            <div class="col-12 col-md-6 col-xl-2 d-flex justify-content-center">
                                <button class="btn py-1 w-100"
                                    style="font-size:12px; max-width:200px;"
                                    :class="{'btn-success': documento_session.length > 0, 'btn-primary': documento_session.length <= 0}"
                                    @click="modalDocumentoGestionSession()"
                                    :disabled="!select_session_equipo.length">
                                    <i class="bi bi-folder-plus"></i>
                                    Documento ({{documento_session.length}})
                                </button>
                            </div>

                            <div class="col-12 col-md-6 col-xl-2">
                                <div class="input-group d-flex justify-content-center">
                                    <label class="input-group-text" style="font-size:0.7em">Fecha</label>
                                    <input v-model="fecha_session"
                                        style="font-size:12px; max-width:200px;"
                                        type="date"
                                        class="form-control"
                                        style="font-size:0.7em"
                                        @change="buscarDocumentos('Presentacion')">
                                </div>
                            </div>

                            <!--<div class="col-12 col-md-6 col-xl-3">
                                    <div class="input-group d-flex justify-content-center">
                                        <label class="input-group-text" style="font-size:0.8em">Metodología</label>
                                        <select class="form-select"
                                            :disabled="tipo_equipo=='EAD'"
                                            style="font-size:12px; max-width:200px;"
                                            v-model="metodologia"
                                            @change="consultarFaseXetapaSeleccionada(),fasesUtilizadas()"
                                            style="font-size:0.8em">
                                            <option value="">Seleccione...</option>
                                            <option value="PDCA">PDCA</option>
                                            <option value="DMAIC">DMAIC</option>
                                        </select>
                                    </div>
                                </div>-->

                        </div>
                    </div>
                    <div class="col-12  d-flex justify-content-center align-items-center">
                        <div v-if="metodologia=='PDCA'" class="d-flex justify-content-center">
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">P</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="pdcaP"></canvas><br>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaP}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">D</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="pdcaD"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaD}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">C</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="pdcaC"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaC}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">A</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="pdcaA"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaA}}%</label>
                            </div>
                        </div>
                        <div v-if="metodologia=='DMAIC'" class="d-flex justify-content-center">
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">D</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="dmaicD"></canvas><br>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaMD}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">M</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="dmaicM"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaMM}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">A</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="dmaicA"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaMA}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">I</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="dmaicI"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaMI}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1"><label class="mt-1">C</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="dmaicC"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaMC}}%</label>
                            </div>
                        </div>
                          <div v-if="metodologia=='GONHER'" class="d-flex justify-content-center">
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                                    <label class="mt-1">G</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherG"></canvas><br>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaG}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                                    <label class="mt-1">O</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherO"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaO}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                                    <label class="mt-1">N</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherN"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaN}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                                    <label class="mt-1">H</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherH"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaH}}%</label>
                            </div>
                            <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                                    <label class="mt-1">E</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherE"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaE}}%</label>
                            </div>
                              <div class="col-3 col-sm-3 d-flex justify-content-center">
                                <div class="text-center" style="border-radius:50%; background:white; position: relative; top: 25px; left: 55px; min-height: 30px; min-width: 30px; max-height: 30px; max-width: 30px; z-index:1">
                                    <label class="mt-1">R</label></div>
                                <canvas style="min-height:80px; min-width:80px; max-height:80px; max-width:80px; z-index:30" id="gonherR"></canvas>
                                <label style="margin-top:30px;font-size:0.7em">{{llevaR}}%</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Tarjeta Integrantes-->
                <div class="row">
                    <div class="col-12 col-xl-3 d-flex justify-content-center">
                        <div class="tarjeta my-2" :class="{'color-actualizar':actualizar_session,'color-completado':seguimiento_completado>=100}">
                            <h6 class="text-center pasos">1. Proyecto</h6>
                            <div class="input-group mb-3" style="min-width: 270px;">
                                <label class="input-group-text" style="font-size: 0.8em;">Nombre</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    style="font-size: 0.8em;" 
                                    v-model="nombre_proyecto_sesion" 
                                    placeholder="Nombre del proyecto" 
                                    :disabled="bloquear_nombre_proyecto && !editando_nombre_proyecto_sesion"
                                    @keyup.enter="
                                        editando_nombre_proyecto_sesion 
                                            ? guardarNombreProyectoSesion() 
                                            : (!bloquear_nombre_proyecto && select_session_equipo !== '' ? registrarNombreProyectoSesion() : null)
                                    "
                                >

                                <button
                                    v-if="!bloquear_nombre_proyecto && select_session_equipo !== ''"
                                    class="btn btn-success btn-sm px-2 py-0"
                                    type="button"
                                    @click="registrarNombreProyectoSesion()"
                                    title="Registrar nombre del proyecto"
                                >
                                    <i class="bi bi-floppy" style="font-size: 0.85em;"></i>
                                </button>
                                
                                <button
                                    v-if="bloquear_nombre_proyecto && !editando_nombre_proyecto_sesion"
                                    class="btn btn-warning btn-sm px-2 py-0 text-white"
                                    type="button"
                                    @click="habilitarEdicionNombreProyecto()"
                                    title="Actualizar nombre del proyecto"                                    
                                >
                                    <i class="bi bi-pencil" style="font-size: 0.85em;"></i>
                                </button>

                                <template v-if="editando_nombre_proyecto_sesion">
                                    <button
                                        class="btn btn-success btn-sm px-2 py-0"
                                        type="button"
                                        @click="guardarNombreProyectoSesion()"
                                        title="Guardar nuevo nombre"
                                    >
                                        <i class="bi bi-check-lg" style="font-size: 0.85em;"></i>
                                    </button>

                                    <button
                                        class="btn btn-danger btn-sm px-2 py-0"
                                        type="button"
                                        @click="cancelarEdicionNombreProyecto()"
                                        title="Cancelar"
                                    >
                                        <i class="bi bi-x-lg" style="font-size: 0.85em;"></i>
                                    </button>
                                </template>
                            </div>

                            <h6 class="text-center pasos">2. Asistencia</h6>
                            <div class="input-group" style="min-width: 270px;">
                                <label class="input-group-text" style="font-size: 0.8em;">Equipo</label>
                                <select class="form-select" v-model="select_session_equipo" @change="consultarEADXID(),consultarCompromisos(), consultarPilares()" style="font-size:0.8em">
                                    <option value="">Seleccione..</option>
                                    <option v-for="equipos in consultaEAD" :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area">
                                        {{ equipos[0].nombre_ead }}
                                    </option>
                                </select>
                            </div>

                            <div v-if="EADIntegrantes.length>0" class="container text-center mt-2">
                                <b class="letrasCard">Planta:</b> {{planta_ead}}
                                <b class="letrasCard">Area:</b> {{area_ead}}
                                <b class="letrasCard">Tipo:</b> {{tipo_equipo}}<br>
                                <div class="row">
                                    <div class="col-12">
                                        <ul class="text-start">
                                            <li v-for="(integrantes,index) in EADIntegrantes" style="margin-bottom: 2px; font-size: 12px;">
                                                <input class="me-2" v-model="asistieron" :value="integrantes.id" type="checkbox" />
                                                {{index+1}}.- {{integrantes.colaborador}}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center d-flex justify-content-center align-items-center h-50">
                                "Seleccione EAD para visualizar integrantes"
                            </div>
                        </div>
                    </div>              

                    <!--Tarjeta Fases-->
                    <div class="col-12 col-xl-3 d-flex justify-content-center">
                        <div class="tarjeta my-2" :class="{'color-actualizar':actualizar_session,'color-completado':seguimiento_completado>=100}">
                            <h6 class="text-center pasos">3. Metodología</h6>
                            <div class="input-group" style="min-width:270px">
                                <label class="input-group-text" style="font-size:0.8em">Metodología</label>
                                <select class="form-select"
                                    :disabled="tipo_equipo=='EAD' || existenDatosSesion==true ||seguimiento_session.some(item => ['PDCA', 'DMAIC', 'GONHER'].includes(item.metodologia))"
                                    v-model="metodologia"
                                    @change="consultarAvanceEtapas()"
                                    style="font-size:0.8em">
                                    <option value="">Seleccione...</option>
                                    <option value="PDCA">PDCA</option>
                                    <option value="DMAIC">DMAIC</option>
                                    <option value="GONHER">GONHER</option>
                                </select>
                            </div>
                            <h6 class="text-center pasos mt-2">4. Etapa y fases</h6>
                            <div class="input-group" style="min-width:270px">
                                <label class="input-group-text" style="font-size:0.8em">Etapa </label>
                                <select
                                    :disabled="metodologia==''"
                                    class="form-select" v-model="select_etapa" @change="consultarFaseXetapaSeleccionada(),fasesUtilizadas()" style="font-size:0.8em">
                                    <option value="">Seleccione..</option>
                                    <option v-for="etapa in etapas" :value="etapa.id+'<->'+etapa.etapa">{{etapa.etapa}}</option>
                                </select>
                            </div>
                            <div v-if="fases_etapa.length>0" class="container text-center">
                                <label class="letrasCard text-center">
                                </label>
                                <br>
                                <b class="letrasCard">Fases</b>
                                <div class="row">
                                    <div class="col-12">
                                        <ul class="text-start">
                                            <li v-for="fase in fases_etapa" style="margin-bottom: 2px; font-size: 12px;">
                                                <input v-model="fases_seleccionadas" :value="fase.fase" type="checkbox" :disabled="faseUsada(fase.fase)" />.-{{fase.fase}}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center d-flex justify-content-center align-items-center h-50">
                                <label>"Seleccione Etapa para visualizar las Fases."</label>
                            </div>
                        </div>
                    </div>
                    <!--tabla seguimiento session-->
                    <div class="col-12 col-xl-6">
                        <h6 class="text-center pasos mt-2"> Historial asistencia, etapas y fases.</h6>
                        <div class="progress " style="height: 20px;"><!--Porcentaje Total-->
                            <div class="text-bg-secondary rounded-start ps-2 d-flex align-items-center" style="font-size:0.7em; width: 100px;"><span>Avance Proyecto:</span></div>
                            <div class="progress-bar" role="progressbar" :style="'width:'+porcetajeTotal()+'!important;'" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100" v-cloak><label style="font-size:10px">{{porcetajeTotal()}}</label></div>
                        </div>
                        <div class="scroll5">
                            <table class="table table-bordered mt-2" :class="{'table-success': seguimiento_completado>=100}" style="font-size:0.7em">
                                <thead class="table-active">
                                    <tr class="text-center">
                                        <th scope="col">#</th>
                                        <th scope="col">Fecha</th>
                                        <th scope="col">Etapa</th>
                                        <th scope="col">Fase</th>
                                        <th scope="col">% Asistencia</th>
                                        <th scope="col"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="align-middle" v-for="(seguimiento,index) in seguimiento_session" :key="index" :class="{'table-warning': index_session_actualizar==index && actualizar_session}">
                                        <th scope="row" class="text-center">{{index+1}}</th>
                                        <td>{{cambiarformato(seguimiento.fecha)}}</td>
                                        <td>{{tomandoEtapa(seguimiento.etapa)}}</td>
                                        <td>
                                            <ul>
                                                <li v-for="(fase, faseIndex) in convertirArregloFase(seguimiento.fase)">
                                                    {{fase}}
                                                </li>
                                            </ul>
                                        </td>
                                        <td class="text-center">{{seguimiento.porcentaje_asistencia}} %</td>
                                        <td class="text-center">
                                            <div v-if="!actualizar_compromiso && !actualizar_session">
                                                <button class="btn btn-warning btn-boton px-2 py-0 ms-2 text-white" style="font-size: 0.9em; min-width:80px;" @click="actualizarSession(index,seguimiento.id)"> <i class="bi bi-arrow-clockwise"><br></i> Actualizar</button><br>
                                                <button class="btn btn-danger btn-boton px-2 py-0 ms-2 mt-2" style="font-size: 0.9em; min-width:80px;" @click="eliminarGestionSession(seguimiento.id)"> <i class="bi bi-trash-fill"><br></i> Eliminar</button>
                                            </div>
                                            <div v-if="!actualizar_compromiso && actualizar_session">
                                                <button v-if="index_session_actualizar===index" class="btn btn-danger btn-boton px-2 py-0 ms-2" style="font-size: 0.9em; min-width:80px;" @click="reseteandoDatos()"> <i class="bi bi-x-lg"><br></i> Cancelar</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr v-if="seguimiento_session.length<=0">
                                        <th colspan="6" class="text-center">Sin seguimiento</th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div v-if="!agregar_compromiso && !actualizar_compromiso" class="text-center">
                    <span v-if="seguimiento_completado>=100 && !actualizar_session" class="badge bg-warning text-dark" style="font-size: 0.6em">Listo para cerrarse, no olvide cargar la presentación.</span><br>
                    <button v-if="seguimiento_completado>=100 && !actualizar_session" class="botones-finalizar rounded-pill border-0 my-1 px-2 mb-2 mt-3" @click="cerrarProyecto()"><i class="bi bi-floppy me-2"></i></i>Cerrar proyecto</button>
                    <button v-else-if="actualizar_session" class="botones-actualizar rounded-pill border-0 my-1 px-2 mb-2 mt-3" @click="guardarActualizarSession('Actualizar')"><i class="bi bi-floppy"></i></i> Actualizar</button>
                    <button v-else class="botones-crear rounded-pill border-0 my-1 px-2 mb-2 mt-3" @click="guardarActualizarSession('Guardar')"><i class="bi bi-floppy-fill"></i> Guardar</button>
                </div>
                <div class="row" v-if="select_session_equipo.length>0"><!--contenido compromiso, solo se mostrar cuando exista un equipo seleccionado--->
                    <div class="col-12 col-lg-6"><!--Inicio Scroll-->
                        <div class="row barra-gris d-flex align-content-center " style="height:40px;">
                            <h6 class="text-center pasos mt-2"> Compromisos <label v-show="select_session_equipo.split('<->')[1]">({{select_session_equipo.split('<->')[1]}})</label></h6>
                        </div>
                        <div class="col-12">
                            <div class="scroll5 col-12" style="font-size:0.8em">
                                <table class="table mt-2">
                                    <thead>
                                        <tr class="table-secondary">
                                            <th scope="col"># <button class="btn btn-success btn-boton px-2 py-0 ms-2" @click="agregarCompromiso()" style="font-size:0.9em"><i class="bi bi-plus-circle"></i> Nuevo Compromiso</button></th>
                                            <th scope="col" class="text-center">Compromiso</th>
                                            <th scope="col" class="text-center">Responsable</th>
                                            <th scope="col">Fecha</th>
                                            <th scope="col">Estatus</th>
                                            <th scope="col"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="agregar_compromiso" class="table-success"><!--Nueva Competencia-->
                                            <td class="text-center" style="width: 200px;">
                                                <button class="btn btn-danger btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="cancelarCompromiso()"> <i class="bi bi-x-lg"></i> Cancelar</button>
                                                <button class="btn btn-success btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="guardarCompromiso()"> <i class="bi bi-floppy-fill"></i> Guardar</button>
                                            </td>
                                            <td>
                                                <input v-model="compromiso" type="text" class="form-control" />
                                            </td>
                                            <td>
                                                <select v-model="responsable_compromiso">
                                                    <option value="" disabled>Seleccione responsable</option>
                                                    <option v-for="integrante in EADIntegrantes" :value="integrante.id">{{integrante.colaborador}}</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input v-model="fecha_compromiso" type="date" class="form-control" />
                                            </td>
                                            <td>
                                                <label>0%</label>
                                            </td>
                                            <td>

                                            </td>
                                        </tr>
                                        <tr v-if="compromisos.length>0" v-for="(commitment,index) in compromisos" :key="index" :class="{'table-warning':actualizar_compromiso && input_actualizar==(index+1)}">
                                            <th scope="row" style="width: 200px;">{{index+1}}
                                                <button v-if="!actualizar_compromiso" class="btn btn-warning btn-boton px-2 py-0 ms-2 text-white" style="font-size: 0.9em;" @click="actualizarCompromiso(index+1)"> <i class="bi bi-arrow-clockwise"></i> Actualizar</button>
                                                <button v-if="actualizar_compromiso===true && input_actualizar==(index+1)" class="btn btn-danger btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="cancelarActualizarCompromiso()"> <i class="bi bi-x-lg"></i> Cancelar</button>
                                                <button v-if="actualizar_compromiso===true && input_actualizar==(index+1)" class="btn btn-success btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="actualizandoCompromiso(commitment.id)"> <i class="bi bi-floppy-fill"></i> Guardar</button>
                                            </th>
                                            <td>
                                                <input v-if="actualizar_compromiso && input_actualizar==(index+1)" v-model="compromiso" type="text" class="form-control" />
                                                <label v-else> {{commitment.compromiso}}</label>
                                            </td>
                                            <td>
                                                <select v-model="responsable_compromiso" v-if="actualizar_compromiso && input_actualizar==(index+1)">
                                                    <option value="" disabled>Seleccione responsable</option>
                                                    <option v-for="integrante in EADIntegrantes" :value="integrante.id">{{integrante.colaborador}}</option>
                                                </select>
                                                <label v-else>{{commitment.nombre_responsable}}</label>
                                            </td>
                                            <td style="width:200px">
                                                <input v-if="actualizar_compromiso && input_actualizar==(index+1)" v-model="fecha_compromiso" type="date" class="form-control" />
                                                <label v-else>{{cambiarformato(commitment.fecha)}}</label>
                                            </td>
                                            <td>
                                                <label v-if="actualizar_compromiso && input_actualizar==(index+1)">{{commitment.estatus}} %</label>
                                                <select :id="'selectPorcentaje'+commitment.id" @change="actualizarPorcentajeCompromiso(commitment.id)" :key="commitment.id" v-else>
                                                    <option value="0" disabled>0 %</option>
                                                    <option v-for="valor in porcentaje" :value="valor" :selected="valor == commitment.estatus">{{valor}} %</option>
                                                </select>
                                            </td>
                                            <td>
                                                <button v-if="!actualizar_compromiso" class="btn btn-danger btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="eliminarCompromiso(commitment.id)"> <i class="bi bi-trash-fill"></i> Eliminar</button>
                                            </td>
                                        </tr>
                                        <tr v-else>
                                            <td colspan="6" class="text-center" style="background:#FBF7C7">
                                                Equipo <b>{{select_session_equipo.split('<->')[1]}}</b> no cuenta con compromisos
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div><!--Fin scroll-->
                    <div class="col-12 col-lg-6">
                        <div class="row barra-gris d-flex align-content-center" style="height:40px;">
                            <h6 class="text-center pasos mt-2">Juntas de Arranque <label v-show="select_session_equipo.split('<->')[1]">({{select_session_equipo.split('<->')[1]}})</label></h6>
                        </div>
                        <div class="col-12"><!--Inicio Scroll-->
                            <div class="scroll5 col-12" style="font-size:0.8em">
                                <table class="table mt-2">
                                    <thead>
                                        <tr class="table-secondary">
                                            <th scope="col" class="text-center">#</th>
                                            <th scope="col" class="text-center">Asistencia</th>
                                            <th scope="col" class="text-center">Hora Inicial</th>
                                            <th scope="col" class="text-center">Hora Final</th>
                                            <th scope="col" class="text-center">Tiempo</th>
                                            <th scope="col" class="text-center">Fotografía</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-if="justasArranque.length>0" v-for="(juntas,index) in justasArranque" class="table-success">
                                            <td class="text-center" style="width: 200px;">
                                                {{index+1}}
                                            </td>
                                            <td class="text-center">
                                                {{juntas.asistencia}}
                                            </td>
                                            <td class="text-center">
                                                {{juntas.hora_inicial}}
                                            </td>
                                            <td class="text-center">
                                                {{juntas.hora_final}}
                                            </td>
                                            <td class="text-center">
                                                {{juntas.total_tiempo}}
                                            </td>
                                            <td class="text-center">
                                                {{juntas.fotografia}}
                                            </td>
                                        </tr>
                                        <tr v-else>
                                            <td colspan="6" class="text-center" style="background:#FBF7C7">
                                                Equipo <b>{{select_session_equipo.split('<->')[1]}}</b> no cuenta con juntas de arranque
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div><!--Fin scroll-->
                        </div>
                    </div>

                    <!-- IMPACTOS AMBIENTALES -->
                    <div class="col-12">
                        <div class="row barra-gris d-flex align-content-center mb-2">
                            <h6 class="text-center pasos mt-2">Impactos Ambientales <label v-show="select_session_equipo.split('<->')[1]">({{select_session_equipo.split('<->')[1]}})</label></h6>
                        </div>
                        <div class="col-12"><!--Inicio Scroll-->
                            <div class="col-12" style="font-size:0.8em">
                                <?php include("templateImpactosAmbientales.php") ?>
                            </div>
                        </div>
                    </div>
                    <!-- FIN TABLA IMPACTOS AMBIENTALES -->
                    <!---->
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
                                                            title="Cancelar edición"
                                                        >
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

            <div v-if="ventana=='Capacitaciones'">
                <!--<div class="col-12 text-center">
                        <button class="btn btn-success btn-boton px-2 py-0 me-2 " @click="nuevaCapacitaciones()"><i class="bi bi-plus-circle-fill"></i>Nueva Capacitación</button>
                    </div>-->
                 <?php 
                    if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") {
                    ?>
                    <div class="card shadow-sm mb-3">
                            <div class="card-body">
                                <div class="d-flex flex-column flex-lg-row
                                            justify-content-between align-items-lg-center gap-3">
                                    <div>
                                        <p class="text-body-secondary small mb-0">
                                            Selecciona un área para consultar sus capacitaciones.
                                        </p>
                                          <div class="d-flex flex-wrap gap-2">

                                        <button
                                            type="button"
                                            class="btn btn-sm"
                                            :class="areaSeleccionada === 'Todas'
                                                ? 'btn-danger'
                                                : 'btn-outline-danger'"
                                            @click="areaSeleccionada = 'Todas'">

                                            <i class="bi bi-grid me-1"></i>
                                            Todas
                                        </button>

                                        <button
                                            v-for="area in areasCapacitaciones"
                                            :key="area"
                                            type="button"
                                            class="btn btn-sm"
                                            :class="areaSeleccionada === area
                                                ? 'btn-danger'
                                                : 'btn-outline-danger'"
                                            @click="areaSeleccionada = area">

                                            {{ area }}
                                        </button>
                                    </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-start align-items-center">
                                    <span class="text-body-secondary small">
                                        Área seleccionada:
                                        <strong>{{ areaSeleccionada }}</strong>
                                    </span>

                                    <span class="badge text-bg-primary ms-2">
                                        {{ capacitacionesFiltradas.length }} registros
                                    </span>
                                </div>
                            </div>
                    </div>
                     <?php }else{?>
                     <div class="card shadow-sm my-1">
                            <div class="card-body">
                            <div class="d-flex justify-content-start align-items-center">
                                    <span class="text-body-secondary small">
                                        Área:
                                        <strong><?php echo $_SESSION['area']; ?></strong>
                                    </span>

                                    <span class="badge text-bg-primary ms-2">
                                        {{ capacitacionesFiltradas.length }} registros
                                    </span>
                                    </div>
                                </div>
                            </div>
                        <?php
                     } ?>
                <div class="row">
                    <div class="col-12">
                        <div class="scroll6 col-12" style="font-size:0.8em">
                          <table class="table table-bordered table-striped table-sm align-middle mt-2">
                                <thead>
                                    <tr class="table-secondary sticky-top">
                                        <th scope="col" class="text-center">
                                            <button
                                                class="btn btn-success btn-boton px-2 py-0 ms-2"
                                                @click="nuevaCapacitaciones()"
                                                style="font-size: 0.9em;">
                                                <i class="bi bi-plus-circle"></i> Nueva Capacitación
                                            </button>
                                        </th>

                                        <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                                            <th scope="col" class="text-center">Área</th>
                                           
                                        <?php } ?>
                                        <th scope="col" class="text-center">Fecha de capacitación</th>
                                        <th scope="col" class="text-center">Nuevos ingresos</th>
                                        <th scope="col" class="text-center">Evidencia</th>
                                        <th scope="col" class="text-center">Fotografía</th>
                                        <th scope="col" class="text-center">¿Se impartió? (Sí/No)</th>
                                        <th scope="col" class="text-center">Comentarios</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-show="nueva_capacitacion == true" class="table-success">

                                        <td class="text-center" style="width: 200px;">
                                            <button class="btn btn-danger btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="cancelarCapacitacion()"> <i class="bi bi-x-lg"></i> Cancelar</button>
                                            <button class="btn btn-success btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="guardarCapacitacion('Nuevo')"> <i class="bi bi-floppy-fill"></i> Guardar</button>
                                        </td>
                                        <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") {
                                        ?>
                                            <td><?php echo $_SESSION['area'];?></td>
                                        <?php
                                        }
                                        ?>
                                        <td>
                                            <input v-model="fecha_capacitacion" type="date" class="form-control" @change="buscarDocumentos('Por Fecha',fecha_capacitacion), buscarDocumentos('EvidenciaFoto',fecha_capacitacion)" />
                                        </td>
                                        <td>
                                            <input v-model="nuevos_ingresos" type="text" class="form-control" />
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-primary btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="modalDocumentoCapacitacion(fecha_capacitacion)" :class="cantNewDoc>0 ? 'bg-success': ''"> <i class="bi bi-file-earmark-arrow-up"></i> Documento/s ({{cantNewDoc}})</button>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-primary btn-boton px-2 py-0 ms-2" style="font-size: 0.9em;" @click="modalEvFoto(fecha_capacitacion)" :class="cantNewFoto>0 ? 'bg-success': ''"> <i class="bi bi-file-earmark-arrow-up"></i> Foto/s ({{cantNewFoto}})</button>
                                        </td>
                                        <td>
                                            <input v-model="capacitacion_impartida" type="text" class="form-control" disabled />
                                        </td>
                                        <td>
                                            <input v-model="comentarios_capacitacion" type="text" class="form-control" />
                                        </td>
                                    </tr>
                                    <tr v-for="capacitacion in capacitacionesFiltradas"
                                        :key="capacitacion.id"
                                        :class="editarCapacitacion === capacitacion.id ? 'table-warning' : ''">
                                            <td class="text-center">
                                                <button
                                                    v-if="editarCapacitacion !== capacitacion.id"
                                                    @click="editCap(capacitacion)"
                                                    class="btn btn-warning btn-boton px-2 py-0 ms-2"
                                                    style="font-size: 0.9em;">
                                                    <i class="bi bi-pencil-fill"></i> Editar
                                                </button>

                                                <button
                                                    v-if="editarCapacitacion === capacitacion.id"
                                                    @click="cancelarEditar()"
                                                    class="btn btn-danger btn-boton px-2 py-0 ms-2"
                                                    style="font-size: 0.9em;">
                                                    <i class="bi bi-x-lg"></i> Cancelar
                                                </button>

                                                <button
                                                    v-if="editarCapacitacion === capacitacion.id"
                                                    @click="guardarCapacitacion('Actualizar', capacitacion.id)"
                                                    class="btn btn-success btn-boton px-2 py-0 ms-2"
                                                    style="font-size: 0.9em;">
                                                    <i class="bi bi-floppy-fill"></i> Guardar
                                                </button>
                                            </td>

                                            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                                                <td>
                                                    <label>{{ capacitacion.area }}</label>
                                                </td>
                                            <?php } ?>

                                            <td class="text-center">
                                                <input
                                                    v-if="editarCapacitacion === capacitacion.id"
                                                    :id="'capacitacionFecha' + capacitacion.id"
                                                    :value="capacitacion.fecha"
                                                    type="date"
                                                    class="form-control w-50 mx-auto">

                                                <label v-else>{{ capacitacion.fecha }}</label>
                                            </td>

                                            <td class="text-start">
                                                <input
                                                    v-if="editarCapacitacion === capacitacion.id"
                                                    :id="'capacitacionIngreso' + capacitacion.id"
                                                    :value="capacitacion.ingresos"
                                                    type="text"
                                                    class="form-control w-50 mx-auto">

                                                <label v-else>{{ capacitacion.ingresos }}</label>
                                            </td>

                                            <td class="text-center">
                                                <button
                                                    class="btn btn-primary btn-boton px-2 py-0 ms-2"
                                                    :class="cantidadDocumentos[capacitacion.id] > 0 ? 'bg-success' : ''"
                                                    style="font-size: 0.9em;"
                                                    @click="modalDocumentoCapacitacion(capacitacion.fecha, capacitacion.id, capacitacion.area)">
                                                    <i class="bi bi-file-earmark-arrow-up"></i>
                                                    Documento/s ({{ cantidadDocumentos[capacitacion.id] ?? 0 }})
                                                </button>
                                            </td>

                                            <td class="text-center">
                                                <button
                                                    class="btn btn-primary btn-boton px-2 py-0 ms-2"
                                                    title="Foto evidencia de capacitacion."
                                                    :class="cantidadFotos[capacitacion.id] > 0 ? 'bg-success' : ''"
                                                    style="font-size: 0.9em;"
                                                    @click="modalEvFoto(capacitacion.fecha, capacitacion.id, capacitacion.area)">
                                                    <i class="bi bi-upload"></i>
                                                    Foto/s ({{ cantidadFotos[capacitacion.id] ?? 0 }})
                                                </button>
                                            </td>

                                            <td class="text-center">
                                                <label
                                                    v-if="cantidadDocumentos[capacitacion.id] > 0 || cantidadFotos[capacitacion.id] > 0"
                                                    class="text-success">
                                                    Sí
                                                </label>

                                                <label v-else class="text-danger">
                                                    No
                                                </label>
                                            </td>

                                            <td>
                                                <input
                                                    v-if="editarCapacitacion === capacitacion.id"
                                                    :id="'capacitacionComentario' + capacitacion.id"
                                                    :value="capacitacion.comentario"
                                                    type="text"
                                                    class="form-control">
                                                <label v-else>{{ capacitacion.comentario }}</label>
                                            </td>
                                        </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- MODAL PARA SUBIR FOTOGRAFIA -->
                <div class="modal fade" id="modalEvFoto" tabindex="-1" aria-labelledby="modalEvFoto" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <!-- CABECERA -->
                            <div class="modal-header">
                                <h5 class="modal-title" id="miModalLabel">Subir evidencia Fotográfica</h5>
                                <button
                                    type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Cerrar"></button>
                            </div>

                            <!-- CUERPO -->
                            <div class="modal-body">
                                <form @submit.prevent="uploadFile('EvidenciaFoto')" class="d-flex flex-column align-items-center" enctype="multipart/form-data">
                                    <input type="file" id="fileInput" accept=".png, .jpg, .jpeg" ref="ref_imagen_EvidenciaFoto" />
                                    <br><br>
                                    <button id="uploadBtn" class="btn btn-primary btn-sm" style="border-radius: 10px" type="submit">Subir Imagen</button>

                                    <div v-if="foto_capacitacion.length>0">

                                        <div class="col-12" v-for="(archivos,index) in foto_capacitacion">
                                            <div class="row">
                                                <span class="badge bg-secondary">Documento {{index+1}}</span><br>
                                                <div class="mt-1 d-flex justify-content-center">
                                                    <button type="button" class="btn btn-danger" style="font-size:14px;" @click="eliminarDocumento(archivos, 'EvidenciaFoto')">Eliminar</button>
                                                </div>
                                            </div>
                                            <!--Mostar los JPG y PNG-->
                                            <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='png' || archivos.slice(archivos.lastIndexOf('.') + 1)=='jpg' || archivos.slice(archivos.lastIndexOf('.') + 1)=='jpeg'" class="col-12 text-center">
                                                {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br>
                                                <img :src="foto_capacitacion[index]" style="width:50%" class="mb-5"></img>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- PIE -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    Cerrar
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- FIN MODAL PARA SUBIR FOTOGRAFIA -->

                <!--//////////////////////////////////////////AGREGAR AQUI MODAL DOCUMENTO////////////////////////////////////////////////////////////////////////-->


                <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title" id="exampleModalLabel">Documento/s {{fecha_ruta}}<!--<b>{{select_session_equipo.split('<->')[1]}}</b>--></h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="text-center">

                                    <form @submit.prevent="uploadFile('Capacitacion')">
                                        Subir Documento
                                        <div class="col-12">
                                            <div class="custom-file mt-2 mb-3">
                                                <input type="file" id="input_file_capacitacion" @change="varificandoSelecionCapacitacion()" ref="ref_imagen_capacitacion" accept=".pdf, .doc, .docx, .ppt, .pptx, .xls, .xlsx" multiple class="btn btn-secondary  ms-2 p-0" required />
                                            </div>
                                        </div>
                                        <div class="col-12" v-if="existeImagenSeleccionadaCapacitacion && login!=true">
                                            <button type="submit" name="upload" class="btn btn-primary">Subir Archivos </button>
                                        </div>
                                        <div v-if="login==true" class="d-flex justify-content-center">
                                            <div>
                                                <img class="mx-auto" style="width:50px;" src="img/loading.gif" /><label>Subiendo...</label>
                                            </div>
                                        </div>

                                        <!-- Mostrando los archivos cargados -->
                                        <div v-if="documento_capacitacion.length>0">
                                            <hr>
                                            <div class="col-12" v-for="(archivos,index) in documento_capacitacion">
                                                <div class="row">
                                                    <span class="badge bg-secondary">Documento {{index+1}}</span><br>
                                                    <div class="mt-1">
                                                        <button type="button" class="btn btn-danger" @click="eliminarDocumento(archivos, 'Capacitacion')" style="font-size:14px;">Eliminar</button>
                                                    </div>
                                                </div>
                                                <!--Mostar los JPG y PNG-->
                                                <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='png' || archivos.slice(archivos.lastIndexOf('.') + 1)=='jpg'" class="col-12 text-center">
                                                    {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br>
                                                    <img :src="documento_capacitacion[index]" style="width:50%" class="mb-5"></img>
                                                </div>
                                                <!--Mostrar PDF-->
                                                <div v-if="archivos.slice(archivos.lastIndexOf('.') + 1)=='pdf'" class="col-12 text-center">
                                                    {{nombre_de_descarga=archivos.slice(archivos.lastIndexOf('/')+1)}}<br>
                                                    <iframe :src="documento_capacitacion[index]" style="width:100%;height:500px;" class="mb-5"></iframe>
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
                                <path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                            </svg>
                            Filtrar
                        </button>
                        <button class="docs-btn-action" style="background-color: #596863; padding: 0.6rem 1.2rem;" @click="limpiarFiltrosDoc()">
                            <svg viewBox="0 0 24 24" width="16" height="16">
                                <path d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
                            </svg>
                            Limpiar Filtros
                        </button>
                        <button class="docs-btn-action" style="background-color: #0ea5e9; padding: 0.6rem 1.2rem;" @click="descargarImagenTablaDocs()" title="Descargar tabla como imagen">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor">
                                <path d="M4 4h3l2-2h6l2 2h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2zm8 3a5 5 0 1 0 0 10 5 5 0 0 0 0-10zm0 2a3 3 0 1 1 0 6 3 3 0 0 1 0-6z"/>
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
                                        <svg viewBox="0 0 24 24"><path d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"/></svg>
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

            <div v-if="ventana == 'Ponderación'">
                <div class="row d-flex barra-gris justify-content-center align-items-center" style="font-size: 0.9em; height:80px;">
                    <h6 class="text-center pasos mt-2"> Ponderaciones</label></h6>
                </div>
                <div class="col-12 text-center">
                    <button class="btn btn-success btn-boton px-2 py-0 me-2 " @click="refrescarNuevaPonderaciones()"><i class="bi bi-plus-circle-fill"></i>Nueva Ponderación</button>

                </div>
                <div v-if="nueva_ponderacion==true" class="row"><!--scroll Nueva Ponderacion-->
                    <div class="col-12 p-1 mt-2 scroll-w shadow" style="background-color: #f0f8e5;">
                        <div class="text-center mb-3 mt-2" style="min-width: 1500px;">
                            <input type="text" class="border border-1 rounded-1 p-1 text-center" v-model="nombre_ponderacion" style="width:300px" />
                        </div>
                        <table class="table table-striped mx-auto w-75 mt-2" style="font-size:0.8em; min-width: 1500px;">
                            <thead>
                                <tr class="table-active text-center">
                                    <th style="min-width:200px;">
                                        <button class="ms-1 btn px-1 py-0" style="background: #35832D;color:white;" title="Agregar nuevo criterio" @click="modalNuevoCriterio()"><i class="bi bi-plus"></i></button>
                                        <button class="ms-1 btn px-1 py-0" style="background: #35832D;color:white;" @click="consultarCriterio()" title="Mostrar todos los criterios">
                                            <i class="bi bi-arrow-clockwise"></i>
                                        </button> Criterios
                                    </th>
                                    <th>Meta Retadora</th>
                                    <th>Entitlement</th>
                                    <th>Meta Calculada</th>
                                    <th>Línea Base</th>
                                    <th>Reprobatoria</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="middle-center" v-for="(elemento,index) in filasSC">
                                    <td class="border">
                                        <button class="ms-1 btn px-1 py-0" style="background: rgb(176, 70, 47);" @click="quitarCriterioNuevaPonderacion(index)" title="Quitar este criterio de mi nueva ponderación"><i class="bi bi-trash3-fill text-light"></i></button> {{elemento.nombre}}
                                    </td>
                                    <td class="border text-center" style="background: #35832D;">
                                        <div class="input-group">
                                            <span class="input-group-text" style="font-size:0.8em">De:</span>
                                            <input :id="'DeFila'+index+'Columna0'" type="text" class="form-control p-1 w-15 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Hasta:</span>
                                            <input :id="'HastaFila'+index+'Columna0'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Pts:</span>
                                            <input :id="'PuntosFila'+index+'Columna0'" type="text" class="form-control p-1 fw-semibold text-primary">
                                        </div>
                                    </td>
                                    <td class="border text-center" style="background: #5EC271;">
                                        <div class="input-group">
                                            <span class="input-group-text" style="font-size:0.8em">De:</span>
                                            <input :id="'DeFila'+index+'Columna1'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Hasta:</span>
                                            <input :id="'HastaFila'+index+'Columna1'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Pts:</span>
                                            <input :id="'PuntosFila'+index+'Columna1'" type="text" class="form-control p-1 fw-semibold text-primary">
                                        </div>
                                    </td>
                                    <td class="border text-center " style="background: #66FF33;">
                                        <div class="input-group">
                                            <span class="input-group-text" style="font-size:0.8em">De:</span>
                                            <input :id="'DeFila'+index+'Columna2'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Hasta:</span>
                                            <input :id="'HastaFila'+index+'Columna2'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Pts:</span>
                                            <input :id="'PuntosFila'+index+'Columna2'" type="text" class="form-control p-1 fw-semibold text-primary">
                                        </div>
                                    </td>
                                    <td class="border text-center bg-warning">
                                        <div class="input-group">
                                            <span class="input-group-text" style="font-size:0.8em">De:</span>
                                            <input :id="'DeFila'+index+'Columna3'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Hasta:</span>
                                            <input :id="'HastaFila'+index+'Columna3'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Pts:</span>
                                            <input :id="'PuntosFila'+index+'Columna3'" type="text" class="form-control p-1 fw-semibold text-primary">
                                        </div>
                                    </td>
                                    <td class="border text-center bg-danger">
                                        <div class="input-group">
                                            <span class="input-group-text" style="font-size:0.8em">De:</span>
                                            <input :id="'DeFila'+index+'Columna4'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Hasta:</span>
                                            <input :id="'HastaFila'+index+'Columna4'" type="text" class="form-control p-1 fw-semibold">
                                            <span class="input-group-text" style="font-size:0.8em">Pts:</span>
                                            <input :id="'PuntosFila'+index+'Columna4'" type="text" class="form-control p-1 fw-semibold text-primary">
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="text-center mx-auto mb-3" style="min-width: 1500px;">
                            <button class="botones-crear rounded-pill mt-2 border-0 me-2" @click="guardarPonderacion()">Guardar</button>
                            <button class="botones-cancelar rounded-pill mt-2 border-0 ms-2" @click="cancelarPonderacion()">Cancelar</button>
                        </div>
                    </div>
                </div> <!--Fin scroll Fin Nueva Ponderacion-->

                <div v-if="ponderaciones.length>0" class="row scroll"><!--scroll Consulta Ponderaciones-->

                    <!--///////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
                    <div :class="nueva_ponderacion ? 'opacity-25' : 'opacity-100'" class="col-12 p-1 mt-2" v-for="(tablaPonderacion,indexTablaPonderacion) in tablasPonderaciones">

                        <div class="mx-auto p-2" style="font-size:0.8em; width: 80%; min-width: 1500px;">
                            <div class="card border-dark shadow">
                                <div class="card-header" style="background-color: #7fb3d5">
                                    <div class="d-flex flex-row align-items-center"><!--AQUI-->
                                        <div class="col-1 w-auto p-2"><button v-if="inputNewName==tablaPonderacion.id_ponderacion" class="me-1 mt-1 btn btn-secondary px-1 py-0" @click="inputNuevoNombre(tablaPonderacion.id_ponderacion)"><i class="bi bi-x-square"></i></button></div>
                                        <div class="col-2 w-auto p-2"><input :id="'inputNombre'+indexTablaPonderacion" v-if="inputNewName==tablaPonderacion.id_ponderacion" class="form-control" type="text" :value="tablaPonderacion.ponderacion" @keyup.enter="actualizarNombrePonderacion(indexTablaPonderacion,tablaPonderacion.id_ponderacion)" /></div>
                                        <div class="col-2 p-2">
                                            <?php if (isset($_SESSION['tipo_usuario']) && $_SESSION['tipo_usuario'] == "Admin") { ?>
                                                <span class="badge bg-primary  text-bold"> ({{tablaPonderacion.nombreArea}}) </span><br>
                                            <?php } ?>
                                            <span v-if="inputNewName!==tablaPonderacion.id_ponderacion" class="badge bg-light text-dark ms-2" @click="inputNuevoNombre(tablaPonderacion.id_ponderacion)">{{tablaPonderacion.ponderacion}} </span>
                                        </div>
                                        <div class="col-3 w-auto p-2">
                                            <button class="bg-secondary border border-dark-subtle rounded rounded-sm text-white me-2" v-if="mostrar_ponderacion_id!=tablaPonderacion.id_ponderacion" type="button" @click="MostrarOcultarPonderacion('Mostrar',tablaPonderacion.id_ponderacion)">Mostrar</button>
                                            <button class="bg-secondary border border-dark-subtle rounded rounded-sm text-white me-2" v-if="mostrar_ponderacion_id==tablaPonderacion.id_ponderacion" type="button" @click="MostrarOcultarPonderacion('Ocultar',tablaPonderacion.id_ponderacion)">Ocultar</button>
                                            <button class="btn btn-primary btn-sm py-0 px-2 text-white border-0" type="button" @click="copiarPonderacion(tablaPonderacion.id_ponderacion, tablaPonderacion.ponderacion)" title="Copiar y cargar en Nueva Ponderación">
                                                <i class="bi bi-copy"></i> Copiar
                                            </button>
                                        </div>
                                        <div v-if="tablaPonderacion.area == 0">
                                            <select v-model="selector_area" @change="insertarArea(tablaPonderacion.id_ponderacion)" style="width:150px;" class=" d-inline form-control select ms-3">
                                                <option disabled default value="">Seleccione Área</option>
                                                <option> <?php echo isset($_SESSION['area']); ?> </option>
                                            </select>
                                            <span class="d-inline badge bg-danger mt-2 ms-1">Dar clic y seleccionar su área en caso de que esta ponderación le pertenezca.</span>
                                        </div>
                                        <div class="col text-end">
                                            <button v-if="inputNewName!==tablaPonderacion.id_ponderacion" class="ms-1 btn px-1 py-0" style="background: #b0462f" @click="eliminarPonderacion(tablaPonderacion.id_ponderacion,tablaPonderacion.ponderacion)"><i class="bi bi-trash3-fill text-light"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div v-if="mostrar_ponderacion_id==tablaPonderacion.id_ponderacion" class="card-body text-dark">
                                    <div class="col-12 d-flex justify-content-center flex-wrap offset-col-12">
                                        <template v-for="equipo in consultaEAD">
                                            <div class="col-2 border-secondary mb-3 mx-2">
                                                <div class="card-header">
                                                    <input type="checkbox" name="equipo" @click="asignarDesignarPonderacion(equipo[0].id,tablaPonderacion.id_ponderacion,$event)" :checked="equipo[0].id_ponderacion==tablaPonderacion.id_ponderacion" />
                                                    <label class="ms-1 me-2">{{equipo[0].nombre_ead}}</label>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                    <table class="table table-striped mt-2 mx-auto" style="font-size:0.9em; max-width: 1500px;">
                                        <thead>
                                            <tr class="table-active text-center">
                                                <th style="min-width:200px;">Criterios</th>
                                                <th style="background: #35832D;" class="text-white shadow">Meta Retadora</th>
                                                <th style="background: #5EC271;">Entitlement</th>
                                                <th style="background: #66FF33;" class="shadow">Meta Calculada</th>
                                                <th class="bg-warning">Línea Base</th>
                                                <th class="bg-danger text-white shadow">Reprobatoria</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <tr class="middle-center" v-for="(valoresPon,criterio,index) in datosTablaPonderacion[tablaPonderacion.id_ponderacion]">
                                                <td class="border">{{criterio}}</td>
                                                <td class="border text-center table-active">
                                                    <div class="input-group">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 0))">De:</span>
                                                        <input :id="indexTablaPonderacion+'DeFila'+index+'Columna0'" :value="valoresPon[0].desde" type="text" class="form-control p-1 w-15 fw-semibold" @keyup.enter="saveDate(valoresPon[0].id,indexTablaPonderacion+'DeFila'+index+'Columna0','desde')" :disabled="inputDesactivado!==indexTablaPonderacion+'de'+(index * 5 + 0)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 0))">Hasta:</span>
                                                        <input :id="indexTablaPonderacion+'HastaFila'+index+'Columna0'" :value="valoresPon[0].hasta" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[0].id,indexTablaPonderacion+'HastaFila'+index+'Columna0','hasta')" :disabled="inputDesactivado!==indexTablaPonderacion+'hasta'+(index * 5 + 0)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 0))">Pts:</span>
                                                        <input :id="indexTablaPonderacion+'PuntosFila'+index+'Columna0'" :value="valoresPon[0].puntos" type="text" class="form-control p-1 fw-semibold text-primary" @keyup.enter="saveDate(valoresPon[0].id,indexTablaPonderacion+'PuntosFila'+index+'Columna0','puntos')" :disabled="inputDesactivado!==indexTablaPonderacion+'puntos'+(index * 5 + 0)">
                                                    </div>
                                                </td>
                                                <td class="border text-center">
                                                    <div class="input-group">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 1))">De:</span>
                                                        <input :id="indexTablaPonderacion+'DeFila'+index+'Columna1'" :value="valoresPon[1].desde" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[1].id,indexTablaPonderacion+'DeFila'+index+'Columna1','desde')" :disabled="inputDesactivado!==indexTablaPonderacion+'de'+(index * 5 + 1)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 1))">Hasta:</span>
                                                        <input :id="indexTablaPonderacion+'HastaFila'+index+'Columna1'" :value="valoresPon[1].hasta" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[1].id,indexTablaPonderacion+'HastaFila'+index+'Columna1','hasta')" :disabled="inputDesactivado!==indexTablaPonderacion+'hasta'+(index * 5 + 1)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 1))">Pts:</span>
                                                        <input :id="indexTablaPonderacion+'PuntosFila'+index+'Columna1'" :value="valoresPon[1].puntos" type="text" class="form-control p-1 fw-semibold text-primary" @keyup.enter="saveDate(valoresPon[1].id,indexTablaPonderacion+'PuntosFila'+index+'Columna1','puntos')" :disabled="inputDesactivado!==indexTablaPonderacion+'puntos'+(index * 5 + 1)">
                                                    </div>
                                                </td>
                                                <td class="border text-center table-active ">
                                                    <div class="input-group">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 2))">De:</span>
                                                        <input :id="indexTablaPonderacion+'DeFila'+index+'Columna2'" :value="valoresPon[2].desde" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[2].id,indexTablaPonderacion+'DeFila'+index+'Columna2','desde')" :disabled="inputDesactivado!==indexTablaPonderacion+'de'+(index * 5 + 2)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 2))">Hasta:</span>
                                                        <input :id="indexTablaPonderacion+'HastaFila'+index+'Columna2'" :value="valoresPon[2].hasta" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[2].id,indexTablaPonderacion+'HastaFila'+index+'Columna2','hasta')" :disabled="inputDesactivado!==indexTablaPonderacion+'hasta'+(index * 5 + 2)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 2))">Pts:</span>
                                                        <input :id="indexTablaPonderacion+'PuntosFila'+index+'Columna2'" :value="valoresPon[2].puntos" type="text" class="form-control p-1 fw-semibold text-primary" @keyup.enter="saveDate(valoresPon[2].id,indexTablaPonderacion+'PuntosFila'+index+'Columna2','puntos')" :disabled="inputDesactivado!==indexTablaPonderacion+'puntos'+(index * 5 + 2)">
                                                    </div>
                                                </td>
                                                <td class="border text-center">
                                                    <div class="input-group">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 3))">De:</span>
                                                        <input :id="indexTablaPonderacion+'DeFila'+index+'Columna3'" :value="valoresPon[3].desde" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[3].id,indexTablaPonderacion+'DeFila'+index+'Columna3','desde')" :disabled="inputDesactivado!==indexTablaPonderacion+'de'+(index * 5 + 3)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 3))">Hasta:</span>
                                                        <input :id="indexTablaPonderacion+'HastaFila'+index+'Columna3'" :value="valoresPon[3].hasta" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[3].id,indexTablaPonderacion+'HastaFila'+index+'Columna3','hasta')" :disabled="inputDesactivado!==indexTablaPonderacion+'hasta'+(index * 5 + 3)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 3))">Pts:</span>
                                                        <input :id="indexTablaPonderacion+'PuntosFila'+index+'Columna3'" :value="valoresPon[3].puntos" type="text" class="form-control p-1 fw-semibold text-primary" @keyup.enter="saveDate(valoresPon[3].id,indexTablaPonderacion+'PuntosFila'+index+'Columna3','puntos')" :disabled="inputDesactivado!==indexTablaPonderacion+'puntos'+(index * 5 + 3)">
                                                    </div>
                                                </td>
                                                <td class="border text-center table-active">
                                                    <div class="input-group">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'de'+(index * 5 + 4))">De:</span>
                                                        <input :id="indexTablaPonderacion+'DeFila'+index+'Columna4'" :value="valoresPon[4].desde" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[4].id,indexTablaPonderacion+'DeFila'+index+'Columna4','desde')" :disabled="inputDesactivado!==indexTablaPonderacion+'de'+(index * 5 + 4)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'hasta'+(index * 5 + 4))">Hasta:</span>
                                                        <input :id="indexTablaPonderacion+'HastaFila'+index+'Columna4'" :value="valoresPon[4].hasta" type="text" class="form-control p-1 fw-semibold" @keyup.enter="saveDate(valoresPon[4].id,indexTablaPonderacion+'HastaFila'+index+'Columna4','hasta')" :disabled="inputDesactivado!==indexTablaPonderacion+'hasta'+(index * 5 + 4)">
                                                        <span class="input-group-text" style="font-size:0.8em; cursor:pointer" @click="inputEditar(indexTablaPonderacion+'puntos'+(index * 5 + 4))">Pts:</span>
                                                        <input :id="indexTablaPonderacion+'PuntosFila'+index+'Columna4'" :value="valoresPon[4].puntos" type="text" class="form-control p-1 fw-semibold text-primary" @keyup.enter="saveDate(valoresPon[4].id,indexTablaPonderacion+'PuntosFila'+index+'Columna4','puntos')" :disabled="inputDesactivado!==indexTablaPonderacion+'puntos'+(index * 5 + 4)">
                                                    </div>
                                                </td>
                                            </tr>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
                </div> <!--Fin scroll Fin Consulta Ponderaciones-->
                <div v-show="ponderaciones.length<=0" class="col-12 text-center">
                    <span class="badge bg-secondary text-bg-primary">No existen ponderaciones creadas</span>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="modalNuevoCriterio" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title fs-5" id="staticBackdropLabel">Nuevo Criterio</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="cerrarModalNuevoCriterio()"></button>
                            </div>
                            <div class="modal-body">
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text w-25" style="font-size:0.8em">Nombre</span>
                                    <input type="text" v-model="nombre_nuevo_criterio" class="form-control" placeholder="Eficiencia">
                                </div>
                                <div class="input-group mb-3 w-75">
                                    <span class="input-group-text  w-25" style="font-size:0.8em">Tipo de criterio</span>
                                    <select class="form-select" v-model="tipo_criterio" style="font-size: 0.7em;">
                                        <option value="" disabled>Seleccione tipo criterio..</option>
                                        <option value="Gráfica">Gráfica (Ejemplo: "Rechazos","Merma").</option>
                                        <option value="Input">Input (Ejemplo: "Plomo en Sangre","Sugerencias").</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" @click="cerrarModalNuevoCriterio()">Cancelar</button>
                                <button type="button" class="btn btn-primary" @click="guardarNuevoCriterio()">Guardar</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!--FIN MODAL-->

            </div>
            <!--///////////////////////////////////////-->
            <div v-if="ventana == 'Graficas'">
                <div class="row d-flex barra-gris justify-content-center" style="font-size: 0.9em;">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="input-group my-3">
                            <span class="input-group-text w-25" style="font-size: 0.9em;" style="width:100px">Equipo</span>
                            <select class="w-50" v-model="equipo_grafica" @change="consultarCriterios(),consultadoValoresGrafica()">
                                <?php if (isset($_SESSION['tipo_acceso']) && $_SESSION['tipo_acceso'] == 'ColaboradorLider') { ?>
                                    <option v-for="equipos in consultaEAD" :value="equipos.id+'<->'+equipos.nombre_ead+'<->'+equipos.planta+'<->'+equipos.area">{{equipos.nombre_ead}}</option>
                                <?php } else { ?>
                                    <option value="" disabled>Seleccione...</option>
                                    <option v-for="equipos in consultaEAD" :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area">{{equipos[0].nombre_ead}}</option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="input-group my-3 ">
                            <span class="input-group-text w-25" style="font-size: 0.9em;" style="width:100px">Tabla</span>
                            <select v-if="equipo_grafica=='' || criterioGrafica.length>0" class="w-50" v-model="idCriterioGrafica" @change="consultadoValoresGrafica()">
                                <option value="" disabled>Seleccione...</option>
                                <option v-for="grafica in criterioGrafica" :value="grafica.id">{{ grafica.nombre }}</option>
                            </select>
                            <span v-if="criterioGrafica.length<=0 && equipo_grafica!=''" class="w-50 badge bg-danger my-auto pt-1 pb-1" style="white-space: normal;">Sin ponderación asignada, seleccione ponderación en Menú Ponderación</span>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="input-group my-3">
                            <span class="input-group-text w-25" style="font-size: 0.9em;" style="width:100px">Año</span>
                            <select class="w-50" v-model="anio_grafica" @change="consultadoValoresGrafica()">
                                <option value="" disabled>Seleccione...</option>
                                <option v-for="anio in anios" :value="anio">{{anio}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="input-group my-3">
                            <span class="input-group-text w-25" style="font-size: 0.9em;" style="width:100px">Mes</span>
                            <select class="w-50" v-model="mes_grafica" @change="consultadoValoresGrafica()">
                                <option value="" disabled>Seleccione...</option>
                                <option v-for="mes in meses" :value="mes">{{mes}}</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!--/////////////////////////////////////////////////////////////////GRAFICA -->
                <div class="row d-flex" v-if="idCriterioGrafica!='' && equipo_grafica!='' && anio_grafica!='' && mes_grafica!='' && criterioGrafica.length>0">
                    <div class="col-12">
                        <div class="scroll-w col-12"><!--dias-->
                            <table class="text-center mx-auto my-2">
                                <thead class="sticky-top">
                                    <tr>

                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <th class="border border-dark text-white bg-secondary" style="font-size: 13px;">
                                            Día
                                        </th>
                                        <td v-for="(i,index) in diasDelMesAnio()" class="border border-dark" style="height: 20px; width: 40px; font-size: 13px;">
                                            {{i}}
                                        </td>
                                        <td v-if="idCriterioGrafica == 2" class="border border-dark text-white bg-secondary" style="font-size: 13px;">
                                            Promedio
                                        </td>
                                        <td v-else class="border border-dark text-white bg-secondary" style="font-size: 13px;">
                                            Suma
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="border border-dark text-white bg-secondary" style="font-size: 13px;">
                                            {{nombreDelCriterio}}
                                        </th>
                                        <td v-for="(i,index) in diasDelMesAnio()" class="border border-dark" style="height: 20px; width: 40px;">
                                            <input :id="'grafica'+index" :value="datosGrafica[index]"
                                                :disabled="comprobando(index+1)" :class="{'disabled-class': comprobando(index+1)}" @change="insertandoValores(index)" @keyup.enter="insertandoValores(index)" class="inpus-number-graficas text-center" type="number"> <!--  :class="{'bg-warning':habilitar || ((index+1) < diaActual),'bg-success':habilitar || ((index+1) < diaActual)} --><!--@blur="insertandoValores(index)"-->
                                        </td>
                                        <td v-if="idCriterioGrafica == 2" class="border border-dark text-white bg-secondary" style="font-size: 13px;">
                                            {{promMermayDesperdicio}}
                                        </td>
                                        <td v-else class=" border border-dark" style="background-color: #FFFF00; font-size: 13px; height: 20px; width: 60px;">
                                            {{sumaTabla}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-12 ">
                        <div class="d-flex col-12 col-lg-10 col-xl-8 mx-auto bg-warning text-center" style="height:55vh">
                            <table class="text-center table table-bordered">
                                <thead>

                                </thead>
                                <tbody>
                                    <tr class="tabla-encabezado">
                                        <th class=" text-center  border border-dark" style="background-color: #002060; color: white; font-size: 14px;">Gráfica </th>
                                    </tr>
                                    <tr>
                                        <th class=" text-center  border border-dark" style="background-color: #B7DEE8; font-size: 12px;">Meta</th>
                                    </tr>
                                    <tr>
                                        <th class=" text-center  border border-dark" style="background-color: #DDD9C4; font-size: 12px;">NOMBRE DE EQUIPO EAD</th>
                                    </tr>
                                    <td class="border border-dark">
                                        <div id="divCanvas" class="d-flex col-12 col-lg-10 col-xl-8 mx-auto">
                                            <canvas id="myChart" class="w-100"></canvas>
                                        </div>
                                    </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="scroll2 col-12 col-lg-10 col-xl-8  mx-auto">
                            <!--Tabla compromisos-->
                            <?php include("tabla_compromisos.php") ?>
                            <!---->
                        </div>
                    </div>
                </div>
                <div id="opciones" style="min-height:5vh; max-height:5vh;" class=" d-flex align-items-center justify-content-center ">
                    <div class="row text-center mb-2 d-flex justify-content-center align-items-center">
                        <div v-if="seguimiento==false" @click="redireccionar('Atras')" class="btn_principal_coloborador text-center col-12 d-flex align-items-center justify-content-center" style="cursor: pointer">
                            <div> <img src="img/app_atras.png" class="img-fluid" alt="..." style=" width: 50px;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!--////////////////////////////////////////////////////////////////-->
            <div v-if="ventana=='ScoreCard'" class="row" style="font-size:0.9em"> <!--bloque SCORECARD-->
                <div class="d-flex justify-content-center pt-3 text-center">
                    <div>
                        <span class="mx-2">Equipo: </span>
                        <select v-model="equipo_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">


                            <?php if ($_SESSION['tipo_acceso'] == 'ColaboradorLider' || $_SESSION['tipo_acceso'] == 'Supervisor') { ?>
                                <option v-for="equipos in consultaEAD" :value="equipos.id+'<->'+equipos.nombre_ead+'<->'+equipos.planta+'<->'+equipos.area+'<->'+equipos.id_ponderacion">{{equipos.nombre_ead}}</option><!-- :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area+'<->'+equipos[0].id_ponderacion" --><!-- {{equipos[0].nombre_ead}} -->
                            <?php } else { ?>
                                <option value="" disabled>Seleccione...</option>
                                <option v-for="equipos in consultaEAD" :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area+'<->'+equipos[0].id_ponderacion">{{equipos[0].nombre_ead}}</option><!-- :value="equipos[0].id+'<->'+equipos[0].nombre_ead+'<->'+equipos[0].planta+'<->'+equipos[0].area+'<->'+equipos[0].id_ponderacion" --><!-- {{equipos[0].nombre_ead}} -->
                            <?php } ?>
                            <!-- VERIFICA CMO AGREGAR CONDICION DE TIPO DE CCESO EN LAS OPCIONES DE ESTE SELECT -->
                        </select>
                    </div>
                    <div>
                        <span class="mx-2">Año: </span>
                        <select v-model="anio_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                            <option disabled default value="">Seleccione...</option>
                            <option v-for="anio in anios" :value="anio">{{anio}}</option>
                        </select>
                    </div>
                    <div>
                        <span class="mx-2">Mes: </span>
                        <select v-model="mes_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                            <option disabled default value="">Seleccione...</option>
                            <option v-for="mes in meses" :value="mes">{{mes}}</option>
                        </select>
                    </div>
                    <!-- <div>
                        <span class="mx-2">Ponderacion: </span>
                        <select v-model="ponderacion_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                            <option disabled default value="">Seleccione...</option>
                            <option v-for="ponderacion in ponderacionesFiltradas" :value="ponderacion.id">{{ponderacion.ponderacion}}</option>
                        </select>
                    </div> -->
                </div>
                <div class="col-12  d-flex justify-content-center mt-2">
                    <span v-show="equipo_score.split('<->')[4]==''" class="badge rounded-pill bg-warning text-dark">Equipo sin ponderacion asignada</span>
                </div>
                <div class="col-12 d-flex justify-content-center mx-auto">
                    <div class="scroll-w">
                        <div v-if="equipo_score != '' && anio_score != '' && mes_score != ''" class="col-12 d-flex justify-content-center" style="min-width:1200px">
                            <label v-if="nombrePonderacionAsignada!=''" style="font-size:0.8em"> Ponderacion: <span class="badge bg-success"> {{ nombrePonderacionAsignada }}</span></label>
                            <span v-else class="badge bg-danger">Sin Ponderacion Asignada</span>
                        </div>
                        <table style="max-width:1400px; min-width:1200px" class="mt-2 table table-bordered  mb-5 table  table-bordered border-dark text-center">
                            <thead>
                                <tr>
                                    <!--<th class="bg-dark"></th>-->
                                    <th class="columna-color-criterios"></th>
                                    <!--<th scope="row" class="bg-dark text-light">Unidades</th>-->
                                    <th scope="row" class="columna-color-criterios">Valor actual</th>
                                    <th scope="row" class="columna-color-criterios">Puntos obtenidos</th>
                                    <th scope="row" class="columna-color-criterios">Ponderación</th>
                                    <th scope="row" class="columna-color-criterios">Puntos evaluados</th>
                                </tr>
                            <tbody v-cloak>
                                <tr v-for="(criterio,fila) in criteriosDinamicasSC" v-show="equipo_score">
                                    <!--<td v-show="fila===0" rowspan="3" class="text-center align-middle" style="background:#e9ecef; font-size:0.8em; max-width:45px;"> <label class="rotando" style="min-width:200px;height:10px">Valor y Sustentable</label></td>
                                        <td v-show="fila==3" rowspan="4" class="text-center align-middle" style=" background:#e9ecef;font-size:0.8em; max-width:45px;"> <label class="rotando " style="min-width:200px;height:10px"> Social</label></td>
                                        <td v-show="fila==7" rowspan="3" class="text-center align-middle" style="background:#e9ecef;font-size:0.8em; max-width:45px;"><label class="rotando" style="min-width:200px; height:10px">Mejora Continua</label></td>-->
                                    <td scope="col" class="text-start ps-2" :class="puntosEvaluacion[criterio.id_criterios] ||  puntosEvaluacion[criterio.id_criterios]===0 ? 'columna-color-criterios':''">{{criterio.nombre}}</td>
                                    <!--<td>
                                        <label v-show="fila==0">#</label>
                                            <label v-show="fila==1">Kg.</label>
                                            <label v-show="fila==2">%</label>
                                            <label v-show="fila==3">#</label>
                                            <label v-show="fila==4">#</label>
                                            <label v-show="fila==5">#</label>
                                            <label v-show="fila==6">#</label>
                                            <label v-show="fila==7">%</label>
                                            <label v-show="fila==8">#</label>
                                            <label v-show="fila==9">%</label>
                                        </td>-->
                                    <!--Columna Valor Actual-->
                                    <td class="middle-center" :class="puntosEvaluacion[criterio.id_criterios] || puntosEvaluacion[criterio.id_criterios]===0 ? 'columna-color-una':''">

                                        <label v-if="criterio.tipo!='Input' && sumasDinamicasSC.some(elemento=>elemento.id_criterios==criterio.id_criterios && elemento.suma!='NaN')">
                                            {{sumasDinamicasSC.filter(elemento=>elemento.id_criterios==criterio.id_criterios).map(elemento=>elemento.suma)[0]}}
                                        </label>
                                        <label v-else-if="criterio.tipo!='Input' && criterio.id_criterios!=10 ">
                                            <span class="badge bg-danger text-white">Sin valores en gráfica</span>
                                        </label>
                                        <input
                                            class="text-center"
                                            v-show="criterio.tipo=='Input'"
                                            v-model="inputValorActual[criterio.id_criterios]"
                                            @keyup.enter="guardarDatoScoreCard(criterio.id_criterios, $event)"
                                            :disabled="(esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable"
                                            :class="(esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable ? 'color-disabled' : ''">
                                        </input>
                                        <label v-if="criterio.id_criterios==10">{{asistenciaSC}}</label><!--10 es el id cumplimiento de proyecto en la tabla de la BD-->
                                    </td>
                                    <!--Columna Puntos Obtenidos-->
                                    <td :class="puntosEvaluacion[criterio.id_criterios] ||  puntosEvaluacion[criterio.id_criterios]===0 ? 'columna-color-una':''">
                                        <label v-if="puntosCriterios.some(elemento=>elemento.id_criterios==criterio.id_criterios)">
                                            <label v-if="puntosCriterios.some(elemento=>elemento.id_criterios==criterio.id_criterios && elemento.puntos !== null && elemento.puntos !== undefined)">
                                                {{puntosCriterios.filter(elemento=>elemento.id_criterios==criterio.id_criterios).map(elemento=>elemento.puntos)[0]}}
                                            </label>
                                            <label v-else>
                                                <span class="badge bg-warning text-dark">Sin rango en ponderacion</span>
                                            </label>
                                        </label>
                                        <label v-if="criterio.tipo=='Input' && inputValorActual[criterio.id_criterios]!=null && puntosObtenidos.some(elemento => elemento.id_criterios == criterio.id_criterios)">
                                            <label>
                                                {{puntosObtenidos.filter(elementos=>elementos.id_criterios==criterio.id_criterios).map(puntos=>puntos.puntos)[0]}}
                                            </label>
                                        </label>
                                        <label v-if="criterio.tipo=='Input' && inputValorActual[criterio.id_criterios]!=null && puntosObtenidos.filter(elementos=>elementos.id_criterios==criterio.id_criterios)">
                                            <label v-cloak v-if="!puntosObtenidos.filter(elementos=>elementos.id_criterios==criterio.id_criterios).map(puntos=>puntos.puntos)[0] && puntosObtenidos.filter(elementos=>elementos.id_criterios==criterio.id_criterios).map(puntos=>puntos.puntos)[0]!=0">
                                                <span class="badge bg-warning text-dark">Sin rango en ponderacion</span>
                                            </label>
                                        </label>
                                        <label v-if=" criterio.tipo=='Input' && inputValorActual[criterio.id_criterios]==null">
                                            <span class="badge bg-dark">Coloque valor actual</span>
                                        </label>

                                        <div v-if="criterio.id_criterios==10">{{asistenciaPuntosCumplimiento}}</div>
                                        <div v-if="criterio.id_criterios==10 && asistenciaPuntosCumplimiento===undefined">
                                            <span class="badge bg-warning text-bg-warning">Sin rango en ponderación</span>
                                        </div>
                                    </td>
                                    <!--Columna Ponderacion-->
                                    <td :class="puntosEvaluacion[criterio.id_criterios] || puntosEvaluacion[criterio.id_criterios]===0 ? 'columna-color-una':''">
                                        <label v-show="fila==(criteriosDinamicasSC.length-1)-((criteriosDinamicasSC.length-1)-fila)" class="text-primary">
                                            <!--<button v-show="inputPonderacionSC!==(criteriosDinamicasSC.length-1)-((criteriosDinamicasSC.length-1)-fila)" @click="activarInput(fila)" class="btn-input" :disabled = "esLider == 'ColaboradorLider'" :class = "esLider == 'ColaboradorLider' ? 'color-disabled':'' ">{{inputColumnaPonderacion[criterio.id_criterios]}}</button>-->
                                            <input
                                                @keyup.enter="guardarDatoScoreCard(criterio.id_criterios, $event)"
                                                v-model="inputColumnaPonderacion[criterio.id_criterios]"
                                                class="text-center"
                                                :disabled="(esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable"
                                                :class="(esLider == 'ColaboradorLider' || hayPonderacion) && !esMesAnteriorEditable ? 'color-disabled' : ''">
                                            </input>
                                        </label>
                                    </td>
                                    <td :class="puntosEvaluacion[criterio.id_criterios]>=0 ? 'columna-color-cuatro':''"><!--Puntos Evaluados-->
                                        {{puntosEvaluacion[criterio.id_criterios]}}
                                    </td>
                                </tr>
                                <tr>
                                    <td class="border border-end-0 border-top-0 border-white" colspan="4"></td>
                                    <td :class="{ 'fw-bold columna-color-criterios': puntosEvaluacion.length>0}">
                                        {{isNaN(totalSC) || totalSC==0  ? "TOTAL" : totalSC}}
                                    </td>
                                    <!--1904371-->
                                </tr>
                            </tbody>
                        </table>
                        <?php if ($_SESSION['tipo_acceso'] == 'ColaboradorLider') { ?>


                            <div id="opciones" style="min-height:5vh; max-height:5vh;" class=" d-flex align-items-center justify-content-center ">
                                <div class="row text-center mb-2 d-flex justify-content-center align-items-center">
                                    <div v-if="seguimiento==false" @click="redireccionar('Atras')" class="btn_principal_coloborador text-center col-12 d-flex align-items-center justify-content-center" style="cursor: pointer">
                                        <div> <img src="img/app_atras.png" class="img-fluid" alt="..." style=" width: 50px;"></div>
                                    </div>
                                    <!-- <div v-else @click="seguimiento=false" class="btn_principal_coloborador text-center col-12 d-flex align-items-center justify-content-center" style="cursor: pointer">
                                            <div> <img src="img/app_atras.png" class="img-fluid" alt="..." style=" width: 50px;"></div>
                                        </div> -->
                                </div>
                            </div>


                        <?php } else { ?>

                        <?php } ?>
                    </div>
                </div>
            </div> <!--FIN SCORECARD-->
            <!--////////////////////////////////////////////////////////////////-->

            <!--/// VENTANA PUNTOS ///////////////////////////////////////-->
            <!--73491-->
            <div v-if="ventana=='Puntos'" class="row" style="font-size:0.9em"> <!--bloque PUNTOS-->
                <div class="d-flex justify-content-center pt-3 text-center">
                    <div>
                        <span class="mx-2">Área: </span>
                        <select v-model="select_area" @change="consultarCumplimientoScorecard()">
                            <option disabled default value="">Seleccione</option>
                            <option v-for="area in areas" :value="area.id">{{area.nombre}}</option>
                        </select>
                    </div>
                    <div style="display:none">
                        <span class="mx-2">Mes: </span>
                        <select v-model="mes_bateo" @change="consultarCumplimientoScorecard()">
                            <option default value="">Todos...</option>
                            <option v-for="mes in meses" :value="mes">{{mes}}</option>
                        </select>
                    </div>
                    <div>
                        <span class="mx-2">Año: </span>
                        <select v-model="anio_bateo" @change="consultarCumplimientoScorecard()">
                            <option disabled default value="">Seleccione...</option>
                            <option v-for="anio in anios" :value="anio">{{anio}}</option>
                        </select>
                    </div>
                    <!--     <div>
                            <span class="mx-2">Mes: </span>
                            <select v-model="mes_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                                <option disabled default value="">Seleccione...</option>
                                <option v-for="mes in meses" :value="mes">{{mes}}</option>
                            </select>
                        </div>-->
                    <!--<div>
                            <span class="mx-2">Ponderacion: </span>
                            <select v-model="ponderacion_score" @change="consultarSeguimientoAsistencia(), consultarScoreCard()">
                                <option disabled default value="">Seleccione...</option>
                                <option v-for="ponderacion in listaPonderaciones" :value="ponderacion.id">{{ponderacion.ponderacion}}</option>
                            </select>
                        </div>-->
                </div>
                <div class="col-12 d-flex">
                    <div class="col-12 d-flex flex-column justify-content-center align-items-center">
                        <div class="scroll-w">
                            <table style="max-width:1400px; min-width:1200px" class="mt-2 table table-bordered border-dark table-striped table-hover text-center">
                                <thead>
                                    <tr>
                                        <th scope="row" style="color:white; background:lightslategrey">#</th>
                                        <th scope="row" style="color:white; background:lightslategrey">EAD</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Enero</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Febrero</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Marzo</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Abril</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Mayo</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Junio</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Julio</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Agosto</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Septiembre</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Octubre</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Noviembre</th>
                                        <th scope="row" style="color:white; background:lightslategrey">Diciembre</th>
                                    </tr>
                                <tbody>

                                    <tr v-for="(cumplimiento,indexNombre,index) in cumplimiento_scorecard">
                                        <td>{{index+1}}</td>
                                        <td class="text-start">{{indexNombre}}</td>
                                        <td v-for="i in 12" :key="i">
                                            <span v-if="getPuntosPorMes(cumplimiento, i) >= 850" class="badge bg-success w-100">
                                                {{ getPuntosPorMes(cumplimiento, i) }}
                                            </span>
                                            <span v-else>
                                                {{ getPuntosPorMes(cumplimiento, i) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="Object.keys(cumplimiento_scorecard).length > 0">
                                        <td></td>
                                        <td></td>
                                        <td class="text-start" v-for="i in 12" :key="i">
                                            <!--<span class="badge bg-success w-100" v-if="cumplimiento[indexNombre][i-1] && cumplimiento[indexNombre][i-1].puntos>850 && cumplimiento[indexNombre][i-1].mes===i">{{cumplimiento[i-1].puntos}}</span>-->
                                            <label v-if="porcentajeArribaDe850[i] !== undefined">
                                                Total Equipos: <label v-if="equiposPorMes[i]"><b>{{equiposPorMes[i]}}</b></label><br>
                                                Ganadores (Mes {{ i }}): <b>{{ equiposConMasDe850[i] ?? 0 }}</b><br>
                                                % de bateo (Mes {{ i }}):
                                                <b>
                                                    <label
                                                        :class="{
                                                                    'text-success': porcentajeArribaDe850[i] > 50,
                                                                    'text-warning': porcentajeArribaDe850[i] === 50,
                                                                    'text-danger': porcentajeArribaDe850[i] < 50
                                                                }">
                                                        {{ porcentajeArribaDe850[i] }}
                                                    </label>
                                                </b>
                                            </label>
                                        </td>
                                    </tr>
                                </tbody>
                                </thead>
                            </table>
                        </div>
                        <div class="flex-column col-12 justify-content-center align-items-center">
                            <hr style="border: none; border-top: 2px solid #ccc; margin: 10px 0;">
                            <canvas class="p-5" id="canvaBateo"></canvas>
                        </div>

                        <div class="flex-column col-12 justify-content-center align-items-center">
                            <div v-if="select_area != '' && anio_bateo != ''">
                                <hr style="border: none; border-top: 2px solid #ccc; margin: 10px 0;">
                                <label style="margin-top: 30px" for="minimo">Nivel mínimo de cumplimiento: </label>
                                <select v-model.number="minimoCumplimiento" @change="consultarAlFondo()" class="custom-select" name="minimo" id="minimo">
                                    <option value="70">70%</option>
                                    <option value="75">75%</option>
                                    <option value="80">80%</option>
                                    <option value="85">85%</option>
                                    <option value="90">90%</option>
                                </select>
                            </div>
                            <canvas class="p-5" id="canvaCumplimientoProyectos"></canvas>
                        </div>
                        <!-- <div class="flex-column col-12 justify-content-center align-items-center">
                                
                            </div>   -->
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
            <div v-if="ventana == 'Evaluar'">
                <div class="scroll">
                    <div class="col-12 d-flex justify-content-center">
                        <table class="table table-bordered table-striped mt-5">
                            <thead class="thead-dark bg-secondary">
                                <tr class="table-active text-center">
                                    <th>Orden</th>
                                    <th>Planta</th>
                                    <th>Área</th>
                                    <th>Nombre EAD</th>
                                    <th>Proyecto</th>
                                    <th>Mi comentario</th>
                                    <th>Evaluar</th>
                                    <th>Calificación Final</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center" v-for="(equipoEvaluador, index) in equiposEvaluador">
                                    <th><b>{{index+1}}</b></th>
                                    <td>{{equipoEvaluador.planta}}</td>
                                    <td>{{equipoEvaluador.area}}</td>
                                    <td>{{equipoEvaluador.nombre_ead}}</td>
                                    <td class="text-start">{{equipoEvaluador.proyecto}}</td>
                                    <td class="text-start"> {{equipoEvaluador.comentario}}</td>
                                    <td>
                                        <button v-if="!isNaN(parseInt(equipoEvaluador.calificacion)) && parseInt(equipoEvaluador.calificacion) > 0" class="botones-actualizar  rounded-pill border-0 my-1 px-2 mb-2" @click="modalPreguntas(equipoEvaluador.nombre_ead),consultarPreguntasEvaluador(equipoEvaluador.id_ead_foro),IDCalifiacion(equipoEvaluador.id_calificacion,equipoEvaluador.id_ead_foro,equipoEvaluador.comentario)">Reevaluar</button>

                                        <button v-else class="botones-crear  rounded-pill border-0 my-1 px-2 mb-2" @click="modalPreguntas(equipoEvaluador.nombre_ead),consultarPreguntasEvaluador(equipoEvaluador.id_ead_foro),IDCalifiacion(equipoEvaluador.id_calificacion,equipoEvaluador.id_ead_foro)">Evaluar</button>
                                    </td>
                                    <td> {{equipoEvaluador.calificacion}}</td>
                                </tr>
                                <!-- Repite las filas para EAD 2 al 14 según sea necesario  -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- FIN DE COMPETENCIA PLANTA -->
                <!--Modal Preguntas Evaluacion-->
                <div id="modalEvaluacion" class="modal" tabindex="-1" style="font-size: 0.9em;" data-bs-keyboard="false">
                    <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-xl-down modal-xl">
                        <div class="modal-content">
                            <div class="modal-header">
                                <label class="modal-title">Evaluación: {{tituloModal}} <span class="text-primary ms-2"><b>{{mensaje}}</b></span></label>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" @click="cerrarModalHistorial()"></button>
                            </div>
                            <div class="modal-body">
                                <div v-for="(preguntas,etapas,bloques) in preguntas_evaluar"><!--No estoy necesitando la variable preguntas solo etapas y bloques es index un simple numero--->
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th class="bg-dark text-light" colspan="2" scope="col">{{bloques+1}} - {{etapas}}</th>
                                                <th scope="col">
                                                    <label class="w-25" style="display: inline-block">{{preguntas_evaluar[etapas][0].peso}}%</label>
                                                    <label class="w-75" style="font-size:0.8em; display: inline-block" v-show="!contestado[etapas].includes('No') && !contestado[etapas].includes('Sin Contestar')"><span class="badge bg-primary mx-auto"><b>Completada</b></span></label>
                                                    <label class="w-75" style="font-size:0.8em; display: inline-block" v-show="contestado[etapas].includes('Sin Contestar')"><span class="badge bg-danger mx-auto"><b>Sin completar</b></span></label>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(pregunta,index) in preguntas_evaluar[etapas]"><!--Aqui tomo las preguntas-->
                                                <th tyle="width: 5%;" scope="row">{{bloques+1}}.{{index+1}}</th>
                                                <td tyle="width: 60%">{{pregunta.pregunta}}</td>
                                                <td style="width: 30%;" class="text-center" :style="{ background: contestado[etapas][index] === 'Si' ? '' : contestado[etapas][index] === 'Sin Contestar'  ? '#ffeeed' : ''}">
                                                    <input type="radio" class="opcion-radio" :value="0" v-model="pregunta.valor" :name="'contact'+pregunta.id" :checked="parseInt(pregunta.valor) === 0" @click="guardarValor(pregunta.id,pregunta.id_ead_foro,0)">
                                                    <label class="label-radios ms-1">0</label>
                                                    <input type="radio" class="opcion-radio" :value="1" v-model="pregunta.valor" :name="'contact'+pregunta.id" :checked="parseInt(pregunta.valor) === 1" @click="guardarValor(pregunta.id,pregunta.id_ead_foro,1)">
                                                    <label class="label-radios ms-1">1</label>
                                                    <input type="radio" class="opcion-radio" :value="2" v-model="pregunta.valor" :name="'contact'+pregunta.id" :checked="parseInt(pregunta.valor) === 2" @click="guardarValor(pregunta.id,pregunta.id_ead_foro,2)">
                                                    <label class="label-radios ms-1">2</label>
                                                    <input type="radio" class="opcion-radio" :value="3" v-model="pregunta.valor" :name="'contact'+pregunta.id" :checked="parseInt(pregunta.valor) === 3" @click="guardarValor(pregunta.id,pregunta.id_ead_foro,3)">
                                                    <label class="label-radios ms-1">3</label>
                                                    <input type="radio" class="opcion-radio" :value="4" v-model="pregunta.valor" :name="'contact'+pregunta.id" :checked="parseInt(pregunta.valor) === 4" @click="guardarValor(pregunta.id,pregunta.id_ead_foro,4)">
                                                    <label class="label-radios ms-1">4</label>
                                                    <input type="radio" class="opcion-radio" :value="5" v-model="pregunta.valor" :name="'contact'+pregunta.id" :checked="parseInt(pregunta.valor) === 5" @click="guardarValor(pregunta.id,pregunta.id_ead_foro,5)">
                                                    <label class="label-radios ms-1">5</label>
                                                </td>
                                                <td style="width: 5%;">
                                                    <i v-if="pregunta.valor!=null" class="text-success bi bi-check2"></i>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-5">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th scope="col" class="bg-dark text-light">#</th>
                                                <th scope="col" class="bg-dark text-light">Etapas</th>
                                                <th scope="col" class="bg-dark text-light">Puntos Maximos</th>
                                                <th scope="col" class="bg-dark text-light">Puntos Reales</th>
                                                <th scope="col" class="bg-dark text-light">Ponderación</th>
                                                <th scope="col" class="bg-dark text-light">Calificación</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template v-for="(preguntas,etapas,bloques) in preguntas_evaluar">
                                                <tr><!--Aqui tomo las preguntas-->
                                                    <th scope="row">{{bloques+1}}.</th>
                                                    <td>{{etapas}}</td>
                                                    <td>{{datosEvaluar[etapas].puntos_maximos}}</td>
                                                    <td>{{datosEvaluar[etapas].puntos_reales}}</td>
                                                    <td>{{datosEvaluar[etapas].ponderacion}}%</td>
                                                    <td>{{(((datosEvaluar[etapas].puntos_reales / datosEvaluar[etapas].puntos_maximos) * (datosEvaluar[etapas].ponderacion / 100)) * 100).toFixed(2)}}</td>
                                                </tr>
                                            </template>
                                            <tr>
                                                <td></td>
                                                <td>Total</td>
                                                <td>{{sumaPuntosMaximos}}</td>
                                                <td>{{sumaPuntosReales}}</td>
                                                <td>{{sumaPonderacion}}</td>
                                                <td>{{calificacionEAD}}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="modal-footer justify-content-evelyn align-items-center">
                                <div class="d-flex col-12 justify-content-center">
                                    <div class="d-flex col-8 col-lg-7 text-end">
                                        <div class="w-50 my-auto">
                                            <input type="text" class="form-control border border-info ms-lg-5" v-model="comentario" placeholder="Comentario (Opcional)" />
                                        </div>
                                        <div class="w-50">
                                            <button v-if="examenFinalizado=='Finalizado'" type="button" class="btn btn-primary" @click="enviarCalificacion()"><i class="bi bi-send-fill me-1"></i>Enviar Calificación</button>
                                            <button v-else type="button" class="btn btn-secondary" @click="contestarEvaluacion()"><i class="bi bi-send-fill me-1"></i>Enviar Calificación</button>
                                        </div>
                                    </div>
                                    <div class="d-flex col-2 col-lg-5 justify-content-end">
                                        <button type="button" class="btn btn-secondary p-1" data-bs-dismiss="modal" style="font-size: 1em;" @click="cerrarModalHistorial()">Cerrar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--Fin modal-->
            </div>

            <!--/////////////////////////////////FOROS////////////////////////////////////////////////////////////////////////////////////////-->
            <div v-if="ventana == 'Crear Competencia'">
                <div class="col-12 col-sm-10 offset-sm-1 col-lg-8 offset-lg-2  offset-xl-2 col-xl-8  col-xxl-6 offset-xxl-3 px-4 shadow-lg mt-3 border border-white rounded-3 mx-auto" style="max-width: 900px;">
                    <div class="col-12">
                        <div class=" text-center  mx-auto" style="background-color: rgb(184, 14, 14);border-radius: 10px; margin-top: 20px; color: white; height: 41px;">
                            <div class=" d-flex" style="padding:2px 2px;">
                                <span class="input-group-text" style="border-radius: 10px 0px 0px 10px; border-color: #b80e0e; font-size: 0.8em">Nombre del foro: </span>
                                <input class="form-control select" v-model="nombre_foro" style="border-radius: 0px 10px 10px 0px; border-color: #b80e0e;">
                                </input>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="text-center" style="background-color: rgb(184, 14, 14); border-radius: 10px; margin-top: 20px; color: white; height: 41px;">
                            <div class="input-group" style="padding:2px 2px;">
                                <span class="input-group-text " style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);font-size: 0.8em">Foro Global: </span>
                                <input type="radio" class="btn-check" name="btnradio" id="btnradio1" v-model="foroGlobal" autocomplete="off" value="true" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);" @change="resetearVariablesForo(),consultarEADxPlanta()" />
                                <label class="btn btn-light border border-1 border-danger" for="btnradio1" style="font-size: 0.8em">Si</label>
                                <input type="radio" class="btn-check" name="btnradio" id="btnradio2" v-model="foroGlobal" value="false" autocomplete="off" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);" @change="resetearVariablesForo()" />
                                <label class="btn btn-light me-2 border border-1 border-danger rounded-end" for="btnradio2" style="font-size: 0.8em">No</label>
                                <span v-if="foroGlobal=='true'" class="input-group-text " style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);font-size: 0.8em">Planta: </span>
                                <select v-if="foroGlobal=='true'" class="form-control select me-2" v-model="select_planta_foro" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);" @change="consultarEADxPlanta()">
                                    <option value="">Multiplanta</option>
                                    <option v-for="planta in plantasEADs">{{planta}}
                                </select>
                                <span v-if="foroGlobal=='true'" class="input-group-text" style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);font-size: 0.8em">Fecha: </span>
                                <input v-if="foroGlobal=='true'" type="date" class="form-control select" v-model="fecha_foro" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);" />
                            </div>
                        </div>
                        <div v-if="foroGlobal=='false'" class="text-center" style="background-color: rgb(184, 14, 14); border-radius: 10px; margin-top: 20px; color: white; height: 41px;">
                            <div class="input-group" style="padding:2px 2px;">
                                <span class="input-group-text " style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);font-size: 0.8em">Planta: </span>
                                <select class="form-control select me-2" v-model="select_planta_foro" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);" @change="cosultarEADxArea()">
                                    <option value="" disabled>Seleccione..</option>
                                    <option v-for="planta in plantasEADs">{{planta}}

                                </select>
                                <span class="input-group-text" style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);font-size: 0.8em">Área: </span>
                                <select class="form-control select  me-2" v-model="select_area_foro" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);" @change="cosultarEADxPlantaxArea()">
                                    <option value="" disabled>Seleccione..</option>
                                    <option v-for="area in areasEADs">{{area}}</option>
                                </select>
                                <span class="input-group-text" style="border-radius: 10px 0px 0px 10px; border-color: rgb(184, 14, 14);font-size: 0.8em">Fecha: </span>
                                <input type="date" class="form-control select" v-model="fecha_foro" style="border-radius: 0px 10px 10px 0px; border-color: rgb(184, 14, 14);">
                                </input>
                            </div>
                        </div>
                    <div class="d-flex flex-column align-items-center justify-content-center mt-2" style="background-color: rgb(184,14,14); border-radius: 10px; height: 60px; font-size: 0.8em;">
                        <label class="fw-bold text-white mb-1">Tipo de evaluación:</label>
                        <div class="d-flex gap-2">
                            <input type="radio" class="btn-check" name="tipoEvaluacion" id="estandar" value="estandar" v-model="tipoEvaluacion">
                            <label class="btn btn-sm rounded-pill py-0 px-3" for="estandar" :class="tipoEvaluacion === 'estandar' ? 'bg-white text-success border-white' : 'btn-outline-light'">
                               <i v-if="tipoEvaluacion === 'estandar'" class="bi bi-check-circle-fill text-success me-1"></i>
                                Estándar
                            </label>

                            <input type="radio" class="btn-check" name="tipoEvaluacion" id="gonher" value="gonher" v-model="tipoEvaluacion">
                            <label class="btn btn-sm rounded-pill py-0 px-3" for="gonher" :class="tipoEvaluacion === 'gonher' ? 'bg-white text-success border-white' : 'btn-outline-light'">
                                <i v-if="tipoEvaluacion === 'gonher'" class="bi bi-check-circle-fill text-success me-1"></i>
                                Gonher
                            </label>
                        </div>
                    </div>
                        <div class=" text-center mt-3 ">
                            <div class="d-flex">
                                <div class="col-6">
                                    <div class="text-center" style="border-radius: 10px; color: white; background-color: #b80e0e; font-size:0.8em;">
                                        Elija los EAD
                                    </div>
                                    <div class="scroll2">
                                        <div class="input-group mb-1" v-for="equipo in EADFiltrado">
                                            <div class="input-group-text" style="border-radius: 0px; ">
                                                <input class="form-check-input" type="checkbox" v-model="ckeckEADForo" :value="equipo.id" value="" aria-label="Checkbox for following text input">
                                            </div>
                                            <label class="form-control text-start" aria-label="Text input with checkbox" style="border-radius: 0px; font-size:0.8em">{{equipo.nombre_ead}}</label>
                                        </div>
                                        <div v-show="EADFiltrado.length<=0">
                                            <label class="form-control text-start text-secondary" aria-label="Text input with checkbox" style="border-radius: 0px; font-size:0.8em">No existen EAD's con planta y área seleccionada.</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6 ms-2">
                                    <div class="text-center" style="border-radius: 10px; color: white; background-color: #b80e0e; font-size:0.8em; display: flex; justify-content: space-between; align-items: center;  justify-content: center;">
                                        <div class="container text-center">
                                            <div class="row">
                                                <div class="col-5">
                                                    Evaluadores
                                                </div>
                                                <div class="col-7">
                                                    <button class="btn-circle-agregar rounded-pill px-2 border-0" @click="modalEvaluadores('Crear')"><i class="bi bi-plus-circle"></i></button>
                                                    <button class="btn-circle-actualizar rounded-pill px-2 border-0 ms-1" @click="modalEvaluadores('Actualizar')"><i class="bi bi-arrow-up-circle"></i></button>
                                                    <button class="btn-circle-eliminar rounded-pill px-2 border-0 ms-1" @click="eliminarEvaluador()"><i class="bi bi-x-circle"></i></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="scroll3">
                                        <div class="input-group mb-1" v-for="(evaluador,index) in evaluadores">
                                            <div class="input-group-text" style="border-radius: 0px;">
                                                <input class="form-check-input" type="checkbox" v-model="ckeckEvaluadores" :value="evaluador.id" aria-label="Checkbox for following text input">
                                            </div>
                                            <label class="form-control text-start" aria-label="Text input with checkbox" style="border-radius: 0px; font-size:0.8em">{{evaluador.nombre}}</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <button class="botones-crear rounded-pill mt-2 border-0" @click="crearForo()">Crear foro</button>
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="text-center " style="border-radius: 10px; margin-top: 20px; color: white; background-color: #b80e0e;font-size:0.8em;">
                            Foros creados
                        </div>
                        <div class="scroll4">
                            <table class=" table table-bordered text-center ">
                                <thead class="sticky-top">
                                    <tr class="table-active" style="font-size:0.8em !important">
                                        <th>
                                            Detalles
                                        </th>
                                        <th>
                                            Nombre
                                        </th>
                                        <th>
                                            Planta
                                        </th>
                                        <th>
                                            Área
                                        </th>
                                        <th style="min-width: 80px;">
                                            Fecha
                                        </th>
                                        <th>
                                            Estatus
                                        </th>
                                        <th>
                                            Actualizar
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="middle-center" v-for="foro in foros" style="font-size:0.8em">
                                        <td>
                                            <button class="btn btn-success btn-boton" @click="modalForosDetalles(foro.nombre_foro),consultarDetallesForo(foro.id)">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>
                                        </td>
                                        <td>
                                            {{foro.nombre_foro}}
                                        </td>
                                        <td>
                                            {{foro.planta}}
                                        </td>
                                        <td>
                                            {{foro.area}}
                                        </td>
                                        <td style="min-width: 80px;">
                                            {{foro.fecha}}
                                        </td>
                                        <td>
                                            <button v-if="foro.estatus=='Cerrado'" class="btn btn-danger btn-cerrar-foro " @click="estatusForo(foro.id,foro.nombre_foro,foro.estatus)"><i class="bi bi-door-open-fill"></i> Cerrado</button>
                                            <button v-if="foro.estatus=='Abierto'" class="btn btn-success btn-cerrar-foro" @click="estatusForo(foro.id,foro.nombre_foro,foro.estatus)"><i class="bi bi-door-closed-fill"></i> Abierto</button>
                                        </td>
                                        <td>
                                            <button class="btn btn-warning btn-boton" @click='modalForoActualizar(foro.nombre_foro, foro.id)'>Actualizar</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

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