var arreglo = [];
const app = {
  data() {
    return {
      alert: null,
      notificacion_toast: {
        visible: false,
        titulo: "",
        mensaje: "",
        tipo: "success",
      },
      toastTimeout: null,
      verMenu: "Si",
      menuAbierto: false,
      /*/////////////////////////////////////////////////////////////////////////////////VARIBLES USUARIOS Y DEPARTAMENTOS INICIO*/
      var_actualizarEAD: false,
      tipo_usuario: "",
      ventana: "Usuarios",
      accion: "insertar",
      loading: true,
      accion_departamento: "",
      titulo_formulario_usuarios: "ALTA USUARIOS",
      texto_btn_submit: "Aceptar",
      bandera_alta_o_actualizar: 1,
      nombre: "",
      nomina: "",
      contrasena: "",
      selector_planta: "",
      selector_area: "",
      selector_subarea: "",
      selector_tipo_usuario: "",
      selector_tipo_acceso: "",
      tipo_accesos: ["Admin", "Usuario"],
      plantas: [],
      areas: [],
      subareas: [],
      tipos: [],
      usuarios: [],
      myModal: "",
      id_actualizar: 0,
      departamento: "",
      nuevo_departamento: "",
      nuevo_tipo_usuario: "",
      arreglo: [],
      evaluadores: [],
      ////////////////////////////////////////////////////////////////////////////////////*CREAR EAD */
      colaboradores: [],
      nombre_ead: "",
      select_planta: "",
      select_area: "",
      select_proceso: "",
      select_lider_equipo: "",
      select_coordinador: "",
      select_jefe_area: "",
      select_ing_proceso: "",
      select_ing_calidad: "",
      select_supervisor: "",
      select_tipo_ead: "",
      checkIntegrantes: [],
      nombresIntegrantes: [],
      idsIntegrantes: [],
      consultaEAD: [],
      integrantesEAD: [],
      idEquipo: [],
      buscar_colaborador: "",
      ocultar_mostar_estrella: "none",
      lider_anterior: "",
      equipoAsignarTabla: [],
      criterioAsignar: [],
      seleccionarAcceso: [],
      id_equipo_tabla: "",
      ////////////////////////////////////////////////////////////////////////////////////*GESTION DE SESSION*/
      myModal: "",
      login: false,
      agregar_compromiso: false,
      actualizar_compromiso: false,
      existeImagenSeleccionada: false,
      existeDocumentoSeleccionadaDefinicionProyectos: false,
      documento_session: [],
      documento_definicion: [],
      random: "",
      compromisos: [],
      compromiso: "",
      fecha_compromiso: "",
      select_session_equipo: "",
      select_etapa: "",
      select_fase: "",
      fases_etapa: "",
      fecha_session: "",
      integrantes_EADXid: [],
      EADIntegrantes: [],
      IDsIntegrantes: [],
      planta: "",
      area: "",
      asistieron: [],
      seguimiento_session: [],
      fases_seleccionadas: [],
      fases_usadas: [],
      porcentaje: [10, 20, 30, 40, 50, 60, 80, 90, 100],
      faseUsadaEnOtroSeguimiento: [],
      input_actualizar: "",
      nombre_proyecto_sesion: "",
      bloquear_nombre_proyecto: false,
      editando_nombre_proyecto_sesion: false,
      nombre_proyecto_respaldo: "",
      actualizar_session: false,
      opciones_periodos: [],
      doc_nombre_proyecto: "",
      doc_anio_periodo: "",
      anio_sesion_activa: null,
      periodo_sesion_activa: null,
      proyectos_equipo_modal: [],
      modo_nuevo_proyecto_edicion: false,
      index_documento_editar: null,
      fechas_cierre_equipo: [],
      index_session_actualizar: "",
      id_gestion_session: "",
      existenDatosSesion: false,
      //PDCA
      cantidadFasesP: "",
      cantidadFasesD: "",
      cantidadFasesC: "",
      cantidadFasesA: "",
      sumaFasesP: "",
      sumaFasesD: "",
      sumaFasesC: "",
      sumaFasesA: "",
      llevaP: 0,
      faltaP: 100,
      llevaD: 0,
      faltaD: 100,
      llevaC: 0,
      faltaC: 100,
      llevaA: 0,
      faltaA: 100,

      //DMAIC
      cantidadFasesMD: "",
      cantidadFasesMI: "",
      cantidadFasesMM: "",
      cantidadFasesMA: "",
      cantidadFasesMI: "",
      sumaFasesMD: "",
      sumaFasesMM: "",
      sumaFasesMA: "",
      sumaFasesMI: "",
      sumaFaseMC: "",
      llevaMD: 0,
      faltaMD: 100,
      llevaMM: 0,
      faltaMM: 100,
      llevaMA: 0,
      faltaMA: 100,
      llevaMI: 0,
      faltaMI: 100,
      llevaMC: 0,
      faltaMC: 100,

      //GONHER

      cantidadFasesG: "",
      cantidadFasesO: "",
      cantidadFasesN: "",
      cantidadFasesH: "",
      cantidadFasesE: "",
      cantidadFasesR: "",
      sumaFasesG: "",
      sumaFasesO: "",
      sumaFasesN: "",
      sumaFasesH: "",
      sumaFasesE: "",
      sumaFasesR: "",
      llevaG: 0,
      faltaG: 100,
      llevaO: 0,
      faltaO: 100,
      llevaN: 0,
      faltaN: 100,
      llevaH: 0,
      faltaH: 100,
      llevaE: 0,
      faltaE: 100,
      llevaR: 0,
      faltaR: 100,

      nombre_colaborador: "",
      nomina_colaborador: "",
      planta_colaborador: "",
      nueva_causa: false,
      actualizar_causa: "",
      nombre_indicador: "",
      tipo_unidad: "",
      linea_base: "",
      entitlement: "",
      meta_calculada: "",
      meta_retadora: "",
      anio_kpi: "",
      semana_kpi: "",
      semanas_anio: "",
      dato_semanal: "",
      seguimientoKPIs: [],
      datoGrafica_LineaBase: 0,
      datoGrafica_Entitlement: 0,
      datoGrafica_MetaCalculada: 0,
      datoGrafica_MetaRetadora: 0,
      datoGrafica_dato: 0,
      datoGrafica_semana_mes: "Semana",
      datoGrafica_semana: "",
      checkMes: false,
      mes_cierre: "",
      mes_cierre_anterior: "",
      leyedasGafica: [],
      datosGrafica: [],
      actualizar_kpi: false,
      actualizar_datoKPI: false,
      idUpdateDatoKPI: "",
      justasArranque: [],
      seguimiento_completado: 0,
      seleccion_eds_areas: "",
      pilar_estrategico: [],
      objetivosYpilares: [],
      pilarSeleccionado: [],
      objetivoSeleccionado: [],
      objetivosEncontrados: [],
      isPilarChecked: false,
      banderaObjetivoGuardado: false,

      pilaresGuardadosString: "",
      extrajeIDSPilares: [],
      metodologia: "",
      tipo_equipo: "",

      emisiones_aspectos_ambientales_proyecto_ead: [
        {
          id: null,
          diagrama: "",
          tipo: "",
          concepto: "",
          alcance: "",
          cantidad: 0,
          um: "",
          co2: 0,
          referencia: "",
        },
      ],
      nombresPilaresEncontrados: "",
      ///////////////////////////////////IMPACTOS AMBIENTALES
      banderaImpactoGuardado: false,
      catalogoImpactosAmbientalesEAD: [],
      catalogoImpactosAmbientalesOTS: [],
      calculadoraFeCombustibles: [],
      factoresConversion: [],
      catalogoUnidadesOTS: [],
      catalogoImpactosAmbientalesOTSCompleto: [],
      alcanceAyudaVisible: false,
      textoAyudaAlcance: "",
      mostrarColumnaCo2: false,
      aplicarNA: false,
      ////////////////////////////////////////////////////////////////////////////////////**CAPACITACIONES */
      cantidadDocumentos: {},
      cantidadFotos: {},
      areaSeleccionada: "Todas",
      nueva_capacitacion: false,
      fecha_capacitacion: "",
      nuevos_ingresos: "",
      evidencia_capacitacion: "",
      capacitacion_impartida: "",
      comentarios_capacitacion: "",
      capacitaciones: "",
      fecha_ruta: "",
      documento_capacitacion: [],
      foto_capacitacion: [],
      pdf_capacitacion: [],
      existeImagenSeleccionadaCapacitacion: false,
      editarCapacitacion: null,
      posicion_canti_doc: "",
      posicion_inicial: 0,
      cantNewDoc: 0,
      cantNewFoto: 0,
      areaDocumento: "",
      /*  fechaFoto: '', */
      posicion: "",
      llenado: "",
      ////////////////////////////////////////////////////////////////////////////////////**DOCUMENTOS EQUIPOS */
      lista_documentos_equipos: [],
      filtro_equipo_doc: "",
      filtro_planta_doc: "",
      filtro_area_doc: "",
      filtro_planta_area_doc: "",
      filtro_anio_doc: "",
      mostrar_tabla_docs: false,
      cargando_docs: false,
      porcentaje_carga_docs: 0,
      //////////////////////////////////////////////////////////////////////////////////////**PREGUNTAS*/
      tabla_preguntas_activa: "preguntas",
      lista_preguntas_crud: [],
      filtro_etapa_pregunta: "",
      filtro_texto_pregunta: "",
      mostrar_form_pregunta: false,
      form_pregunta: {
        id: null,
        etapa: "",
        peso: "",
        pregunta: "",
      },
      //////////////////////////////////////////////////////////////////////////////////////**CREAR COMPENTENCIAS */
      foros: [],
      EADFiltrado: [],
      areasEADs: [],
      plantasEADs: [],
      nombre_foro: "",
      select_planta_foro: "",
      select_area_foro: "",
      fecha_foro: "",
      ckeckEADForo: [],
      ckeckEvaluadores: [],
      accion_evaluador: "",
      nombre_evaluador: "",
      nomina_evaluador: "",
      contrasena_evaluador: "",
      correo_evaluador: "",
      id_evaluador: "",
      posicion_evaluador: "",
      tituloModal: "",
      eadsForo: [],
      evaluadoresForo: [],
      calificacionEvaluadorForo: [],
      sum: 0,
      promedioCalificaciones: 0,
      input_nombre_proyecto: [],
      editar_nombre_proyecto: "",
      id_foro: "",
      responsable_compromiso: "",
      compromiso_status: 0,
      foroGlobal: "false",
      agregarEquipo: false,
      eadsEquiposAdd: [],
      equipoEADSeleccionado: null,
      actualizarEquipoEAD: false,
      equipoEADSelectEdit: null,
      evaluadoresAnteriores: null,
      evaluadoresNuevos: null,
      EvaSeleccionadosForoC: [],
      EvaSelectForoCalificacion: [],
      datosEvaluadoresCargados: false,
      evaluadorConCalificacion: [],
      evaluadorACambiar: null,
      nuevoEvaluadorCambio: null,
      EvaluadoresEvaluaron: false,
      equipoActual: null,
      //////////////////////////////////////////////////////////////////////////////////////*EVALUAR*/
      equiposEvaluador: [],
      etapas_preguntas: "",
      preguntas_evaluar: "",
      selectedOption: null,
      datosEvaluar: [],
      total_maximos: 0,
      sumaPuntosMaximos: 0,
      sumaPuntosReales: 0,
      sumaPonderacion: 0,
      calificacionEAD: 0,
      id_ead_foro: "",
      id_calificacion: "",
      mensaje: "",
      examenFinalizado: "",
      etapas: "",
      comentario: "",
      contestado: [],
      tipoEvaluacion: "estandar",
      //////////////////////////////////////////////////////////////////////////////////////*EVALUAR*/
      equipo_score: "",
      ////////////////////////////////////////////////////////////////////////////////////*GRAFICAS*/
      anio_grafica: "",
      mes_grafica: "",
      grafica: "Rechazos",
      anios: [
        2024, 2025, 2026, 2027, 2028, 2029, 2030, 2031, 2032, 2033, 2034, 2035,
      ],
      equipo_grafica: "",
      numerosTablas: [
        15,
        14,
        13,
        12,
        11,
        10,
        9,
        8,
        7,
        6,
        5,
        4,
        3,
        2,
        1,
        0,
        "DIA",
      ],
      numerosTablas2: [1, 2],
      numerosTablas3: [
        150,
        145,
        140,
        135,
        130,
        125,
        120,
        115,
        110,
        105,
        100,
        95,
        90,
        85,
        80,
        "DIA",
      ],
      nuneroTablasEficiencia: [
        "130%",
        "120%",
        "110%",
        "100%",
        "90%",
        "80%",
        "70%",
        "60%",
        "50%",
        "40%",
        "30%",
        "20%",
        "10%",
        "0%",
        "DIA",
      ],
      numeroTablasAccidentes: [5, 4, 3, 2, 1, "DIA"],
      numeroTablasActosInseguros: [10, 9, 8, 7, 6, 5, 4, 3, 2, 1, "DIA"],
      numeroTablasProyectos: [
        100,
        90,
        80,
        70,
        60,
        50,
        40,
        30,
        20,
        10,
        0,
        "DIA",
      ],
      criterioGrafica: [],
      idCriterioGrafica: "",
      clasificaciones: ["ITEM", "CAUSA", "CANTIDAD"],
      datosDiasMerma: [
        "20",
        2,
        3,
        4,
        5,
        6,
        7,
        8,
        9,
        10,
        11,
        12,
        13,
        14,
        15,
        16,
        17,
        18,
        19,
        20,
        21,
        22,
        23,
        24,
        25,
        26,
        27,
        28,
        29,
        30,
        31,
      ],
      sumaTabla: 0,
      sumasDinamicasSC: [],
      sumaTablaRechazo: 0,
      sumaTablaMerma: 0,
      sumaTablaEficiencia: 0,
      sumaTablaAccidentes: 0,
      sumaTablaActosInseguros: 0,
      sumaTablaActosAusentismo: 0,

      datosGrafica: [],
      datosGraficaMerma: [],
      datosGraficaEficiencia: [],
      datosGraficaAccidentes: [],
      datosGraficaActosInseguros: [],
      datosGraficaAusentismo: [],
      datosGraficaCumplimientoProyecto: [],
      responsable_causa: "",
      causa: "",
      dia_grafica: 1,
      causas: [],
      tGrafica: "",
      nombreDelCriterio: "",
      diaActual: 0,
      mesActual: "",
      anioActual: 0,
      habilitar: false,
      fechaHoy: "",
      mesEntero: 0,
      ////////////////////////////////////////////////////////////////////////////////////*COMPETENCIA PLACAS*/
      filasCP: [
        "UP",
        "Planta",
        "Posicion",
        "EADs",
        "Proyecto",
        "Evaluador",
        "Calificacion final",
        "Posicion final",
      ],
      ////////////////////////////////////////////////////////////////////////////////////*PONDERACION*/
      //filasSC: ['Rechazos', 'Merma y desperdicio', 'Eficiencia', 'Accidentes', 'Actos inseguros', 'PB de sangre', 'Ausentismo', '5´s', 'Sugerencias de mejora', 'Cumplimiento de proyecto'],//filas ScoreCard y Ponderación
      filasSC: [],
      nueva_ponderacion: false,
      nombre_ponderacion: "",
      newRechazo: false,
      newMerma: false,
      newEficiencia: false,
      newAccidentes: false,
      newActosInseguros: false,
      newPB: false,
      newAusentismo: false,
      new5s: false,
      newSugerencias: false,
      newCumplimiento: false,
      ponderaciones: [],
      tablasPonderaciones: [],
      valoresPon: "",
      inputDesactivado: "",
      inputNewName: "",
      tablasPonderacionesIDs: [],
      equipoPonderacion: false,
      criterios: [],
      datosTablaPonderacion: [],
      inputValorActual: [],
      puntosObtenidosInput: [],
      puntosObtenidos: [],
      tipo_criterio: "Gráfica",
      nombre_nuevo_criterio: "",
      mostrar_ponderacion_id: "",
      /*///////////////////////////////////////////////////////////////////////////////////////VARIBLES SCORECARD*/
      tipoPlantillas: ["Placas", "Formacion", "Etiquetado", "Ensamble"],
      ver_plantillas: "",
      objetivos: [],
      scorecard: [],
      plantilla: "",
      ugb: "",
      meses: [
        "Enero",
        "Febrero",
        "Marzo",
        "Abril",
        "Mayo",
        "Junio",
        "Julio",
        "Agosto",
        "Septiembre",
        "Octubre",
        "Noviembre",
        "Diciembre",
      ],
      mes_seleccionado: "Enero",
      anio_seleccionado: 2023,
      select_plantillas: "Placas",
      plantillas: ["Placas", "Formación", "Etiquetado", "Ensamble"],
      columnasSC: [
        "Unidades",
        "Valor actual",
        "Puntos obtenidos",
        "Ponderación",
        "Puntos evaluados",
      ],
      asistenciaSC: 0,
      asistenciaPuntosCumplimiento: "",
      mes_score: "",
      anio_score: "",
      ponderacion_score: "",
      rechazosSC: 0,
      mermaSC: 0,
      eficienciaSC: 0,
      accidentesSC: 0,
      actosInsegurosSC: 0,
      ausentismoSC: 0,
      cumplimientoSC: 0,
      listaPonderaciones: [],
      puntosRechazo: 0,
      puntosMerma: 0,
      puntosEficiencia: 0,
      puntosAccidentes: 0,
      puntosActosInseguros: 0,
      puntosAusentismo: 0,
      puntosAsistencia: 0,
      inputPonderacionSC: "",
      inputColumnaPonderacion: [],
      inputPuntoEvaluados: [],
      criteriosDinamicasSC: [],
      puntosCriterios: [],
      puntosEvaluacion: [],
      totalSC: "",
      nombrePonderacionAsignada: "",
      scoreCardCompletado: "",
      consultaEADparaFiltrar: [],
      id_actual: "",
      promMermayDesperdicio: "",
      tamArregloMermaYDesp: "",
      totalGuardar: "",
      guardarptsOBT: [],
      datoNuevo: "",
      valorB: "",
      cumplimiento_scorecard: [],
      anioConsultar: "",
      areaConsultar: "",
      guardoNuevoDato: false,
      esLider: "",
      seguimiento: false,
      //PUNTAJES POR MES Y ANIO DE BATEO
      mes_bateo: "",
      anio_bateo: "",
      equiposConMasDe850: "",
      porcentajeArribaDe850: "",
      equiposPorMes: "",

      idsEquipo: [],
      totalCumplieron: [],
      porcentajePorMes: [],
      etiquetasCumplimientoProyectos: [],
      minimoCumplimiento: 70,
      arraywhitDate: [],

      sugerencias_colaboradores: [],
      busquedaTimeout: null,
      hayPonderacion: false,

      filaAyudaActiva: null,
    };
  },
  watch: {
    equipoEADSeleccionado(valor) {
      console.log("Seleccionado ead:", valor);
    },
    evaluadorACambiar(viejo) {
      console.log("Evaluador antiguo");
      console.log("id viejo: ", viejo);
      console.log();
    },
    nuevoEvaluadorCambio(nuevo) {
      console.log("Evaluador nuevo");
      console.log("id nuevo: ", nuevo);
      console.log();
    },
    emisiones_aspectos_ambientales_proyecto_ead: {
      deep: true,

      handler(impactos) {
        if (!Array.isArray(impactos)) return;

        try {
          impactos.forEach((impacto) => {
            if (!impacto) return;

            const concepto = impacto.concepto;

            if (
              concepto === "" ||
              concepto === null ||
              concepto === undefined
            ) {
              if (impacto.um !== "") impacto.um = "";
              if (impacto.referencia !== "") impacto.referencia = "";

              return;
            }
            const existeEnFe =
              this.umConceptoFe &&
              Object.prototype.hasOwnProperty.call(this.umConceptoFe, concepto);

            if (existeEnFe) {
              const datos = this.umConceptoFe[concepto];
              const um = datos?.da_um ?? "";
              const referencia = datos?.fuente_oficial ?? "";

              if (impacto.um !== um) {
                impacto.um = um;
              }

              if (impacto.referencia !== referencia) {
                impacto.referencia = referencia;
              }

              const tco2e = this.calculartco2(impacto);

              if (
                tco2e !== null &&
                tco2e !== undefined &&
                impacto.co2 !== tco2e
              ) {
                impacto.co2 = tco2e;
              }
            } else if (
              this.umConceptoImpactoAmbiental &&
              Object.prototype.hasOwnProperty.call(
                this.umConceptoImpactoAmbiental,
                concepto,
              )
            ) {
              const um = this.umConceptoImpactoAmbiental[concepto];
              if (impacto.um !== um) {
                impacto.um = um;
              }
            }
          });
        } catch (error) {
          console.error("Error en el watcher de impactos:", error);
        }
      },
    },
  },
  computed: {
    resumenEtapasPreguntas() {
      const mapa = new Map();

      (this.lista_preguntas_crud || []).forEach((item) => {
        if (item && item.etapa && !mapa.has(item.etapa)) {
          mapa.set(item.etapa, Number(item.peso) || 0);
        }
      });

      return Array.from(mapa, ([etapa, peso]) => ({ etapa, peso }));
    },
    sumaPesosEtapas() {
      return this.resumenEtapasPreguntas.reduce(
        (acc, item) => acc + item.peso,
        0,
      );
    },
    preguntasFiltradas() {
      return (this.lista_preguntas_crud || []).filter((preg) => {
        if (!preg) return false;
        const coincideEtapa =
          !this.filtro_etapa_pregunta ||
          preg.etapa === this.filtro_etapa_pregunta;

        const coincideTexto =
          !this.filtro_texto_pregunta ||
          (preg.pregunta &&
            preg.pregunta
              .toLowerCase()
              .includes(this.filtro_texto_pregunta.toLowerCase()));
        return coincideEtapa && coincideTexto;
      });
    },
    opcionesPlantaAreaDoc() {
      if (!this.consultaEADparaFiltrar) return [];

      const combinaciones = this.consultaEADparaFiltrar.map((equipo) => {
        const e = equipo[0] ? equipo[0] : equipo;

        return `${e.planta} - ${e.area}`;
      });

      return [...new Set(combinaciones)].sort();
    },
    opcionesEquiposDoc() {
      if (!this.filtro_planta_area_doc || !this.consultaEADparaFiltrar)
        return [];

      if (this.filtro_planta_area_doc === "Todas - Todas") {
        return this.consultaEADparaFiltrar.map((equipo) =>
          equipo[0] ? equipo[0] : equipo,
        );
      }

      const [plantaSeleccionada, areaSeleccionada] =
        this.filtro_planta_area_doc.split(" - ");

      return this.consultaEADparaFiltrar
        .map((equipo) => (equipo[0] ? equipo[0] : equipo))
        .filter(
          (e) => e.planta === plantaSeleccionada && e.area === areaSeleccionada,
        );
    },
    documentosEquiposFiltrados() {
      if (
        this.filtro_equipo_doc === "" &&
        this.filtro_planta_doc === "" &&
        this.filtro_area_doc === ""
      ) {
        return [];
      }

      return this.lista_documentos_equipos.filter((doc) => {
        const matchEquipo = doc.equipo
          .toLowerCase()
          .includes(this.filtro_equipo_doc.toLowerCase());
        const matchPlanta =
          this.filtro_planta_doc === "" ||
          doc.planta === this.filtro_planta_doc;
        const matchArea =
          this.filtro_area_doc === "" || doc.area === this.filtro_area_doc;

        return matchEquipo && matchPlanta && matchArea;
      });
    },
    umConceptoFe() {
      return this.calculadoraFeCombustibles.reduce((resultado, item) => {
        resultado[item.combustible_energetico] = {
          da_um: item.da_um,
          fuente_oficial: item.fuente_oficial,
        };

        return resultado;
      }, {});
    },
    umConceptoImpactoAmbiental() {
      return this.catalogoImpactosAmbientalesOTS.reduce((resultado, item) => {
        const conceptoEncontrado =
          this.catalogoImpactosAmbientalesOTSCompleto.find((itemCompleto) =>
            itemCompleto.nombre.toLowerCase().startsWith(item.toLowerCase()),
          );

        if (conceptoEncontrado) {
          resultado[item] = conceptoEncontrado.unidad;
        }

        return resultado;
      }, {});
    },
    eadsForoOrdenados() {
      return [...this.eadsForo].sort(
        (a, b) => Number(a.orden) - Number(b.orden),
      );
    },

    evaluadoresDisponibles() {
      const idsConCalificacion = new Set(
        this.evaluadorConCalificacion.map((e) => Number(e.id_evaluador)),
      );

      return this.evaluadores.filter(
        (e) => !idsConCalificacion.has(Number(e.id)),
      );
    },

    totalCo2Sumar() {
      return this.emisiones_aspectos_ambientales_proyecto_ead.reduce(
        (total, impacto) => {
          return total + (parseFloat(impacto.co2) || 0);
        },
        0,
      );
    },
    ponderacionesFiltradas() {
      if (!this.equipo_score) {
        return this.listaPonderaciones;
      }

      const areaEquipo = this.equipo_score.split("<->")[3];

      if (!areaEquipo) {
        return this.listaPonderaciones;
      }

      const filtradas = this.listaPonderaciones.filter((p) => {
        return p.nombreArea === areaEquipo || p.area === 0 || !p.nombreArea;
      });

      return filtradas.length > 0 ? filtradas : this.listaPonderaciones;
    },
    //CAPACITACIONES
    areasCapacitaciones() {
      if (!Array.isArray(this.capacitaciones)) return [];
      const areas = this.capacitaciones
        .map((c) => c.area)
        .filter((area) => area && area.trim() !== "");
      return [...new Set(areas)].sort();
    },

    capacitacionesFiltradas() {
      if (!Array.isArray(this.capacitaciones)) return [];
      if (this.areaSeleccionada === "Todas") {
        return this.capacitaciones;
      }
      return this.capacitaciones.filter(
        (c) => c.area === this.areaSeleccionada,
      );
    },
  },
  mounted() {
    this.consultarUsuarios();
    this.ventanaSegunTipoUsuario(); //tomo datos de session
    window.addEventListener("popstate", () => {
      window.history.forward();
      this.cerrarModalHistorial();
    });
    this.obtenerFecha();
    this.consultarNombrePonderaciones();

    this.generarPeriodos();
  },
  methods: {
    cambiarPreguntas(tabla) {
      this.tabla_preguntas_activa = tabla;
      this.filtro_etapa_pregunta = "";
      this.filtro_texto_pregunta = "";
      this.cerrarFormularioPregunta();
      this.consultarPreguntas();
    },
    consultarPreguntas() {
      axios
        .get("preguntasGonherController.php", {
          params: {
            accion: "Consultar",
            tabla: this.tabla_preguntas_activa,
          },
        })
        .then((response) => {
          if (response.data && response.data[0] === true) {
            this.lista_preguntas_crud = response.data[1];
          } else {
            this.lista_preguntas_crud = [];
            console.log("Error al consultar preguntas: ", response.data);
          }
        })
        .catch((error) => {
          console.error("Error en axios (consultarPreguntas): ", error);
          this.mostrarNotificacionToast(
            "Error de conexion",
            "No se pudieron cargar las preguntas",
            "error",
          );
        });
    },
    abrirFormularioPregunta() {
      this.form_pregunta = {
        id: null,
        etapa: this.filtro_etapa_pregunta || "",
        peso: "",
        pregunta: "",
      };
      this.autocompletarPesoEtapa();
      this.mostrar_form_pregunta = true;
    },
    editarPregunta(preg) {
      this.form_pregunta = {
        id: preg.id,
        etapa: preg.etapa,
        peso: Number(preg.peso),
        pregunta: preg.pregunta,
      };
      this.mostrar_form_pregunta = true;
    },
    cerrarFormularioPregunta() {
      this.mostrar_form_pregunta = false;
      this.form_pregunta = {
        id: null,
        etapa: "",
        peso: "",
        pregunta: "",
      };
    },
    autocompletarPesoEtapa() {
      if (!this.form_pregunta.etapa) return;

      const encontrada = this.resumenEtapasPreguntas.find(
        (e) =>
          e.etapa.toLowerCase() ===
          this.form_pregunta.etapa.trim().toLowerCase(),
      );

      if (encontrada) {
        this.form_pregunta.peso = encontrada.peso;
      }
    },
    guardarPregunta() {
      const etapa = (this.form_pregunta.etapa || "").trim();
      const pregunta = (this.form_pregunta.pregunta || "").trim();
      const peso = Number(this.form_pregunta.peso);

      if (!etapa || !pregunta || !peso || peso <= 0) {
        return this.mostrarNotificacionToast(
          "Campos incompletos",
          "Completa la etapa, un peso válido y el texto de la pregunta",
          "warning",
        );
      }

      const esEdicion = Boolean(this.form_pregunta.id);

      const peticion = esEdicion
        ? axios.put("preguntasGonherController.php", {
            accion: "Actualizar",
            tabla: this.tabla_preguntas_activa,
            id: this.form_pregunta.id,
            etapa: etapa,
            peso: peso,
            pregunta: pregunta,
          })
        : axios.post("preguntasGonherController.php", {
            accion: "Insertar",
            tabla: this.tabla_preguntas_activa,
            etapa: etapa,
            peso: peso,
            pregunta: pregunta,
          });

      peticion
        .then((response) => {
          if (
            response.data === true ||
            (response.data && response.data[0] === true)
          ) {
            this.mostrarNotificacionToast(
              esEdicion ? "¡Actualizada!" : "¡Guardada!",
              esEdicion
                ? "La pregunta se actualizó correctamente"
                : "La pregunta se registro correctamente",
              "success",
            );

            this.cerrarFormularioPregunta();
            this.consultarPreguntas();
          } else {
            console.error("Error backend: ", response.data);
            this.mostrarNotificacionToast(
              "Error",
              "No se pudo guardar la pregunta",
              "error",
            );
          }
        })
        .catch((error) => {
          console.error("Error en axios (guardarPregunta): ", error);
          this.mostrarNotificacionToast(
            "Error de conexión",
            "Hubo un problema al conectar con el servidor",
            "error",
          );
        });
    },
    eliminarPregunta(preg) {
      Swal.fire({
        title: "¿Eliminar pregunta?",
        html: `<p class="mb-1">Se eliminará la siguiente pregunta:</p><small class="text-muted">"${preg.pregunta}"</small>`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#b80e0e",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
      }).then((result) => {
        if (!result.isConfirmed) return;

        axios
          .delete("preguntasGonherController.php", {
            params: {
              tabla: this.tabla_preguntas_activa,
              id: preg.id,
            },
          })
          .then((response) => {
            if (
              response.data === true ||
              (response.data && response.data[0] === true)
            ) {
              if (this.form_pregunta.id === preg.id) {
                this.cerrarFormularioPregunta();
              }

              this.mostrarNotificacionToast(
                "¡Eliminada!",
                "La pregunta fue eliminada correctamente",
                "success",
              );

              this.consultarPreguntas();
            } else {
              console.error("Error backend: ", response.data);
              this.mostrarNotificacionToast(
                "Error",
                "No se pudo eliminar la pregunta",
                "error",
              );
            }
          })
          .catch((error) => {
            console.error("Error en axios (eliminarPregunta: )", error);
            this.mostrarNotificacionToast(
              "Error de conexión",
              "Hubo un problema al conectar con el servidor",
              "error",
            );
          });
      });
    },
    registrarNombreProyectoSesion() {
      if (!this.select_session_equipo || this.select_session_equipo === "") {
        return this.mostrarNotificacionToast(
          "Equipo no seleccionado",
          "Primero debes seleccionar un equipo en el paso 2",
          "warning",
        );
      }

      if (!this.seguimiento_session || this.seguimiento_session.length === 0) {
        return this.mostrarNotificacionToast(
          "Sin registro",
          "Debe existir al menos un registro de sesion para guardar el nombre del proyecto",
          "warning",
        );
      }

      if (
        !this.nombre_proyecto_sesion ||
        this.nombre_proyecto_sesion.trim() === ""
      ) {
        return this.mostrarNotificacionToast(
          "Campo vacío",
          "Escribe el nombre del proyecto antes de registrar",
          "warning",
        );
      }

      let id_equipo = this.select_session_equipo.split("<->")[0];

      axios
        .put("gestionSesionesController.php", {
          accion: "ActualizarNombreProyectoActivo",
          id_equipo: id_equipo,
          nombre_proyecto: this.nombre_proyecto_sesion.trim(),
        })
        .then((response) => {
          if (response.data == true) {
            this.bloquear_nombre_proyecto = true;
            this.consultarSeguimientoSession();
            this.mostrarNotificacionToast(
              "¡Registrado!",
              "El nombre del proyecto se registró correctamente",
              "success",
            );
          } else {
            this.mostrarNotificacionToast(
              "Error",
              "No se pudo registrar el nombre del proyecto",
              "error",
            );
          }
        })
        .catch((error) => {
          console.error("Error en axios: ", error);
          this.mostrarNotificacionToast(
            "Error de conexión",
            "Hubo un problema al conectar con el servidor",
            "error",
          );
        });
    },
    habilitarEdicionNombreProyecto() {
      this.nombre_proyecto_respaldo = this.nombre_proyecto_sesion;
      this.editando_nombre_proyecto_sesion = true;
    },
    cancelarEdicionNombreProyecto() {
      this.nombre_proyecto_sesion = this.nombre_proyecto_respaldo;
      this.editando_nombre_proyecto_sesion = false;
    },
    guardarNombreProyectoSesion() {
      if (
        !this.nombre_proyecto_sesion ||
        this.nombre_proyecto_sesion.trim() === ""
      ) {
        return this.mostrarNotificacionToast(
          "Campo vació",
          "El nombre del proyecto no puede quedar vacio",
          "warning",
        );
      }

      let id_equipo = this.select_session_equipo.split("<->")[0];

      axios
        .put("gestionSesionesController.php", {
          accion: "ActualizarNombreProyectoActivo",
          id_equipo: id_equipo,
          nombre_proyecto: this.nombre_proyecto_sesion.trim(),
        })
        .then((response) => {
          if (response.data == true) {
            this.editando_nombre_proyecto_sesion = false;
            this.consultarSeguimientoSession();
            this.mostrarNotificacionToast(
              "¡Actualizado!",
              "El nombre del proyecto se actualizó correctamente",
              "success",
            );
          }
        })
        .catch((error) => {
          console.error("Error en axios: ", error);
          this.mostrarNotificacionToast(
            "Error de conexion",
            "Hubo un problema al conectar con el servidor",
            "error",
          );
        });
    },
    mostrarNotificacionToast(titulo, mensaje, tipo = "success") {
      if (this.toastTimeout) {
        clearTimeout(this.toastTimeout);
      }

      this.notificacion_toast = {
        visible: false,
        titulo: "",
        mensaje: "",
        tipo: tipo,
      };

      this.$nextTick(() => {
        this.notificacion_toast = {
          visible: true,
          titulo: titulo,
          mensaje: mensaje,
          tipo: tipo,
        };

        this.toastTimeout = setTimeout(() => {
          this.notificacion_toast.visible = false;
        }, 3200);
      });
    },
    cerrarNotificacionToast() {
      this.notificacion_toast.visible = false;

      if (this.toastTimeout) {
        clearTimeout(this.toastTimeout);
      }
    },
    toggleMenu() {
      const menu = document.getElementById("menuEAD");
      if (!menu) return;
      menu.classList.toggle("show");
    },
    generarPeriodos() {
      let periodos = [];
      for (let anio = 2023; anio <= 2030; anio++) {
        for (let periodo = 1; periodo <= 4; periodo++) {
          periodos.push(`${anio} - Periodo ${periodo}`);
        }
      }
      this.opciones_periodos = periodos;
    },
    limpiarFiltrosDoc() {
      this.filtro_planta_area_doc = "";
      this.filtro_equipo_doc = "";
      this.filtro_anio_doc = "";
      this.lista_documentos_equipos = [];
      this.mostrar_tabla_docs = false;
    },
    async consultarDocumentosEquipos() {
      this.lista_documentos_equipos = [];
      this.cargando_docs = true;
      this.porcentaje_carga_docs = 0;

      const [plantaSeleccionada, areaSeleccionada] =
        this.filtro_planta_area_doc.split(" - ");

      try {
        const response = await axios.post("documentosEquiposController.php", {
          accion: "ConsultarDocumentos",
          planta: plantaSeleccionada,
          area: areaSeleccionada,
          equipo: this.filtro_equipo_doc,
          anio: this.filtro_anio_doc,
        });

        if (response.data[0] === true) {
          const registros = response.data[1];
          const totalRegistros = registros.length;

          if (totalRegistros === 0) {
            this.cargando_docs = false;
            return;
          }

          for (let i = 0; i < totalRegistros; i++) {
            const obj = registros[i];
            try {
              const docResponse = await axios.post("buscar_documentos.php", {
                tipo_archivo: "Presentacion",
                id_equipo: obj.id,
                fecha_ruta: this.filtro_anio_doc,
                area: obj.area,
              });

              const archivos = docResponse.data;

              if (archivos && archivos.length > 0) {
                this.lista_documentos_equipos.push({
                  id: obj.id,
                  equipo: obj.equipo,
                  planta: obj.planta,
                  area: obj.area,
                  proyecto: obj.proyecto,
                  lb: obj.lb,
                  entidad: obj.entidad,
                  mc: obj.mc,
                  mr: obj.mr,
                  anio: this.filtro_anio_doc,
                  periodo: "Anual",
                });
              }
            } catch (docError) {
              console.error(
                `Error al buscar documentos para el equipo ${obj.id}: `,
                docError,
              );
            }

            this.porcentaje_carga_docs = Math.round(
              ((i + 1) / totalRegistros) * 100,
            );
          }
        } else {
          console.log("Error al consultar documentos: ", response.data);
        }
      } catch (error) {
        console.error("Error en axios: ", error);
      } finally {
        setTimeout(() => {
          this.cargando_docs = false;
          this.porcentaje_carga_docs = 0;
        }, 600);
      }
    },
    async descargarDocumentos(id_equipo) {
      try {
        const response = await axios.post("buscar_documentos.php", {
          tipo_archivo: "Presentacion",
          id_equipo: id_equipo,
          fecha_ruta: "",
          area: "",
        });

        const archivos = response.data;

        if (archivos && archivos.length > 0) {
          archivos.forEach((ruta) => {
            let enlace = document.createElement("a");
            enlace.href = ruta;
            enlace.download = ruta.split("/").pop();
            enlace.target = "_blank";
            document.body.appendChild(enlace);
            enlace.click();
            document.body.removeChild(enlace);
          });
        } else {
          Swal.fire(
            "Sin documentos",
            "Este equipo no cuenta con documentos en su repositorio",
            "info",
          );
        }
      } catch (error) {
        console.error("Error al buscar documentos: ", error);
        Swal.fire(
          "Error",
          "Hubo un problema al buscar los documentos",
          "error",
        );
      }
    },
    aplicarFiltrosDoc() {
      if (
        !this.filtro_planta_area_doc ||
        !this.filtro_equipo_doc ||
        !this.filtro_anio_doc
      ) {
        Swal.fire({
          icon: "warining",
          title: "Filtros incompletos",
          text: "Seleccione Planta/Area, Equipo y Año antes de filtrar",
        });

        return;
      }

      this.mostrar_tabla_docs = true;

      this.consultarDocumentosEquipos();
    },
    descargarImagenTablaDocs() {
      const elementoTabla = document.getElementById("tablaDocumentosEquipos");

      if (!elementoTabla) {
        return Swal.fire(
          "Error",
          "No se encontró la tabla en la vista",
          "error",
        );
      }

      Swal.fire({
        title: "Generando imagen...",
        text: "Por favor espere un momento",
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        },
      });

      html2canvas(elementoTabla, {
        scale: 2,
        useCORS: true,
        backgroundColor: "#ffffff",
      })
        .then((canvas) => {
          let enlaceTemporal = document.createElement("a");

          let nombreBase = "General";

          if (
            this.filtro_planta_area_doc &&
            this.filtro_planta_area_doc !== "Todas - Todas"
          ) {
            nombreBase = this.filtro_planta_area_doc.replace(/\s+/g, "_");
          }

          if (this.filtro_equipo_doc && this.filtro_equipo_doc !== "Todos") {
            nombreBase += `_${this.filtro_equipo_doc.replace(/\s+/g, "_")}`;
          }

          enlaceTemporal.download = `Documentos_Equipos_${nombreBase}.png`;
          enlaceTemporal.href = canvas.toDataURL("image/png");
          enlaceTemporal.click();
          Swal.close();
        })
        .catch((error) => {
          console.error("Error al generar la imagen: ", error);
          Swal.fire("Error", "Hubo un problema al generar la captura", "error");
        });
    },
    descargarImagenTabla() {
      const elementoTabla = document.getElementById("tablaImpactosAmbientales");

      if (!elementoTabla) {
        return Swal.fire(
          "Error",
          "No se encontró la tabla en la vista",
          "error",
        );
      }

      const inputsOriginales = elementoTabla.querySelectorAll("input, select");
      const valoresOriginales = Array.from(inputsOriginales).map((el) => {
        if (el.tagName === "SELECT") {
          return el.options[el.selectedIndex]
            ? el.options[el.selectedIndex].text
            : "";
        }

        return el.value || "";
      });

      Swal.fire({
        title: "Generando imagen...",
        text: "Por favor espere un momento",
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        },
      });

      html2canvas(elementoTabla, {
        scale: 2,
        useCORS: true,
        backgroundColor: "#ffffff",
        onclone: (documentoClonado) => {
          const tablaClonada = documentoClonado.getElementById(
            "tablaImpactosAmbientales",
          );
          const inputsClonados = tablaClonada.querySelectorAll("input, select");

          inputsClonados.forEach((input, index) => {
            const divTexto = documentoClonado.createElement("div");

            divTexto.innerText = valoresOriginales[index];

            divTexto.className = input.className;

            divTexto.style.border = "1px solid #dee2e6";
            divTexto.style.borderRadius = "0.375rem";
            divTexto.style.padding = "0.25rem 0.5rem";
            divTexto.style.display = "flex";
            divTexto.style.alignItems = "center";
            divTexto.style.justifyContent = "center";
            divTexto.style.minHeight = "31px";
            divTexto.style.width = "100%";
            divTexto.style.whiteSpace = "normal";
            divTexto.style.wordBreak = "break-word";

            divTexto.style.backgroundColor =
              input.style.backgroundColor ||
              (input.disabled ? "#e9ecef" : "#ffffff");

            input.parentNode.replaceChild(divTexto, input);
          });
        },
      })
        .then((canvas) => {
          let enlaceTemporal = document.createElement("a");
          let nombreArchivo = this.nombre_indicador
            ? this.nombre_indicador.replace(/\s+/g, "_")
            : "EAD";

          enlaceTemporal.download = `Impactos_Ambientales_${nombreArchivo}.png`;
          enlaceTemporal.href = canvas.toDataURL("image/png");
          enlaceTemporal.click();
          Swal.close();
        })
        .catch((error) => {
          console.error("Error al generar la imagen: ", error);
          Swal.fire("Error", "Hubo un problema al generar la captura", "error");
        });
    },
    verificarSesion() {
      axios
        .get("verificarSesion.php", {})
        .then((response) => {
          if (response.data.success === true) {
            console.log("Sesión activa");
          }
        })
        .catch((error) => {
          console.log("Error :-(" + error);
          window.location.href = "index.php?cerrar=1";
        });
    },

    cerrarModalHistorial() {
      this.myModal.hide();
    },
    editCap(capacitacion) {
      this.editarCapacitacion = capacitacion.id;
    },

    cancelarEditar() {
      this.editarCapacitacion = null;
    },
    guardarEditar(index) {
      let comentario = document.getElementById(
        "capacitacionComentario" + index,
      ).value;
      let fecha = document.getElementById("capacitacionFecha" + index).value;
      let ingresos = document.getElementById(
        "capacitacionIngreso" + index,
      ).value;

      console.log(
        "comentario",
        comentario,
        "fecha",
        fecha,
        "ingreso",
        ingresos,
      );

      axios
        .put("capacitacionesController.php", {
          accion: "Actualizar Capacitacion",
          comentario: comentario,
          fecha: fecha,
          ingresos: ingresos,
        })
        .then((response) => {
          console.log("Respuesta:", response.data);
          if (response.data == true) {
            alert(" Actualizado con Éxito.");
            this.editarCapacitacion = false;
          } else {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios:" + error);
        });
    },
    buscarSugerencias() {
      if (this.nombre.length === 0) {
        this.sugerencias_colaboradores = [];

        return;
      }

      clearTimeout(this.busquedaTimeout);

      this.busquedaTimeout = setTimeout(() => {
        fetch(`buscar_colaboradores.php?q=${encodeURIComponent(this.nombre)}`)
          .then((response) => response.json())
          .then((data) => {
            this.sugerencias_colaboradores = data;
          })
          .catch((error) => {
            console.log("Error buscando colaboradores: ", error);
          });
      }, 300);
    },
    seleccionarColaborador(colaboradorSeleccionado) {
      this.nombre = colaboradorSeleccionado.colaborador;
      this.nomina = colaboradorSeleccionado.numero_nomina;

      this.sugerencias_colaboradores = [];
    },

    /*/////////////////////////////////////////////////////////////////////////////////TIPOS ACCESO*/
    ventanaSegunTipoUsuario() {
      document.getElementById("app").style = "display:none;";
      axios
        .post("datos_user.php", {})
        .then((response) => {
          document.getElementById("app").style = "display:block;";
          this.tipo_usuario = response.data[0];

          const urlParams = new URLSearchParams(window.location.search);
          const vista = urlParams.get("vista");

          if (vista === "graficas") {
            this.ventanas("Graficas");
            this.consultarCriterios();

            if (
              response.data[0] == "ColaboradorLider" ||
              response.data[0] == "Supervisor"
            ) {
              this.esLider = "ColaboradorLider";
              this.consultarEADLider();
            } else {
              this.consultarEAD();
            }
          } else {
            if (response.data[0] == "Evaluador") {
              this.ventanas("Evaluar");
              this.consultarCompetenciaIDevaluador();
            } else if (response.data[0] == "Coordinador") {
              this.ventanas("Gestion Sesiones");
              this.consultarEAD();
              this.tomarDiaActual();
              this.consultarCantidadFaseXEtapas();
            } else if (response.data[0] == "Colaborador") {
              this.ventanas("Graficas");
              this.consultarEADColaborador();
            } else if (
              response.data[0] == "ColaboradorLider" ||
              response.data[0] == "Supervisor"
            ) {
              this.ventanas("ScoreCard");
              this.consultarEADLider();
              this.esLider = "ColaboradorLider";
              this.consultarSeguimientoAsistencia();
              this.consultarScoreCard();
            } else if (response.data[0] == "Consultor") {
              this.ventanas("Gestion Sesiones");
              this.consultarEAD();
              this.tomarDiaActual();
              this.consultarCantidadFaseXEtapas();
            } else {
              //Admin
            }
          }
        })
        .catch((error) => {
          console.log("Error en  axios tipoUser " + error);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    /*/////////////////////////////////////////////////////////////////////////////////USUARIOS*/
    consultarUsuarios() {
      axios
        .post("consulta_PlantasAreasSubareasUsuarios.php", {})
        .then((response) => {
          //console.log(response.data)
          this.plantas = response.data.Plantas;
          this.areas = response.data.Areas;
          this.subareas = response.data.Subareas;
          this.tipos = response.data.TiposUsuario;
          this.usuarios = response.data.Usuarios;

          //this.evaluadores = this.usuarios.filter(usuario => usuario.tipo_usuario === "Evaluador")//filtra
        })
        .catch((error) => {
          //console.log('Erro :-(' + error)
        });
    },
    ventanas(ventana) {
      this.selector_area = "";
      this.ventana = ventana;
      this.consultarUsuarios();
    },

    /*/////////////////////////////////////////////////////////////////////////////////CONSULTA COLABORADORS*/
    consultarColaboradores() {
      axios
        .post("consulta_Colaboradores.php", {
          buscar_colaborador: this.buscar_colaborador,
        })
        .then((response) => {
          //console.log(response.data)
          this.colaboradores = response.data.Colaboradores;
        })
        .catch((error) => {
          //console.log('Erro :-(' + error)
        });
    },
    graficas(grafica) {
      this.grafica = grafica;
    },
    nuevoActualizarUsuario() {
      axios
        .put("insertar_actualizar_eliminar_usuario.php", {
          accion: this.accion,
          nombre: this.nombre,
          nomina: this.nomina,
          contrasena: this.contrasena,
          planta: this.selector_planta,
          area: this.selector_area,
          subarea: this.selector_subarea,
          usuario: this.selector_tipo_usuario,
          acceso: this.selector_tipo_acceso,
          id: this.id_actualizar,
        })
        .then((response) => {
          //console.log(response.data)
          if (response.data == true) {
            this.bandera_alta_o_actualizar = 1;
            this.accion = "insertar";
            this.texto_btn_submit = "Aceptar";
            this.titulo_formulario_usuarios = "ALTA USUARIO";
            this.consultarUsuarios();
            this.nombre = "";
            this.nomina = "";
            this.contrasena = "";
            this.selector_planta = "";
            this.selector_area = "";
            this.selector_subarea = "";
            this.selector_tipo_usuario = "";
            this.selector_tipo_acceso = "";
          } else {
            alert("Algo salio mal al insertar :-(");
          }
        })
        .catch((error) => {
          //console.log('Axios Erro :-(' + error)
        });
    },
    copiarPonderacion(id_ponderacion, nombre_ponderacion) {
      try {
        this.nombre_ponderacion =
          "Copia de " + (nombre_ponderacion ? nombre_ponderacion.trim() : "");

        const criteriosMap = new Map();
        if (this.ponderaciones && Array.isArray(this.ponderaciones)) {
          this.ponderaciones.forEach((item) => {
            if (
              item.id_ponderacion == id_ponderacion &&
              !criteriosMap.has(item.criterio)
            ) {
              criteriosMap.set(item.criterio, {
                id: item.id_criterios,
                nombre: item.criterio,
              });
            }
          });
        }

        let criteriosAUsar = Array.from(criteriosMap.values());
        if (
          criteriosAUsar.length === 0 &&
          this.datosTablaPonderacion &&
          this.datosTablaPonderacion[id_ponderacion]
        ) {
          const nombres = Object.keys(
            this.datosTablaPonderacion[id_ponderacion],
          );
          criteriosAUsar = nombres.map((nom, idx) => ({
            id: idx + 1,
            nombre: nom,
          }));
        }

        if (criteriosAUsar.length === 0) {
          return Swal.fire({
            title: "Aviso",
            text: "No se encontraron criterios para esta ponderación.",
            icon: "warning",
          });
        }

        this.filasSC = criteriosAUsar;
        this.nueva_ponderacion = true;

        this.$nextTick(() => {
          setTimeout(() => {
            window.scrollTo({ top: 0, behavior: "smooth" });

            const tablaPond = this.datosTablaPonderacion
              ? this.datosTablaPonderacion[id_ponderacion]
              : null;

            for (let i = 0; i < this.filasSC.length; i++) {
              const criterioNombre = this.filasSC[i].nombre;
              const datosCriterio = tablaPond
                ? tablaPond[criterioNombre]
                : null;

              if (datosCriterio && Array.isArray(datosCriterio)) {
                for (let j = 0; j <= 4; j++) {
                  if (datosCriterio[j]) {
                    const deInput = document.getElementById(
                      "DeFila" + i + "Columna" + j,
                    );
                    const hastaInput = document.getElementById(
                      "HastaFila" + i + "Columna" + j,
                    );
                    const puntosInput = document.getElementById(
                      "PuntosFila" + i + "Columna" + j,
                    );

                    if (deInput) {
                      deInput.value =
                        datosCriterio[j].desde !== null &&
                        datosCriterio[j].desde !== undefined &&
                        datosCriterio[j].desde !== ""
                          ? datosCriterio[j].desde
                          : "";
                    }
                    if (hastaInput) {
                      hastaInput.value =
                        datosCriterio[j].hasta !== null &&
                        datosCriterio[j].hasta !== undefined &&
                        datosCriterio[j].hasta !== ""
                          ? datosCriterio[j].hasta
                          : "";
                    }
                    if (puntosInput) {
                      puntosInput.value =
                        datosCriterio[j].puntos !== null &&
                        datosCriterio[j].puntos !== undefined &&
                        datosCriterio[j].puntos !== ""
                          ? datosCriterio[j].puntos
                          : "";
                    }
                  }
                }
              }
            }

            Swal.fire({
              title: "¡Ponderación Copiada!",
              text: "Se cargaron los criterios y valores. Escribe el nuevo nombre y presiona Guardar.",
              icon: "success",
              timer: 2000,
              showConfirmButton: false,
            });
          }, 100);
        });
      } catch (error) {
        console.error("Error al copiar ponderación:", error);
        Swal.fire({
          title: "Error",
          text: "Ocurrió un error al cargar los datos.",
          icon: "error",
        });
      }
    },

    insertarArea(id_actual) {
      //para las ponderaciones anteriores que no se les insertaba automaticamente el area
      console.log("mi id es:", id_actual, this.selector_area);

      if (
        !confirm(
          "¿Está seguro de que esta ponderación le corresponde?. Una vez que la seleccione, solo usted podrá ver esta ponderación.",
        )
      ) {
        this.selector_area = "";
        return;
      }
      axios
        .put("ponderacionesController.php", {
          accion: "insertarArea",
          area: this.selector_area,
          id: id_actual,
        })
        .then((response) => {
          if (response.data == true) {
            this.consultarPonderaciones();
            this.selector_area = "";
          } else {
            alert("No se logró insertar el area");
          }
        });
      //console.log('El area es:',this.selector_area)
    },

    /*      if (!confirm("¿Esta seguro que desea eliminar el usuario?")) return

      axios.post("insertar_actualizar_eliminar_usuario.php", {
        accion: 'eliminar',
        id: id
      }).then(response => {
        //console.log(response.data)
        if (response.data == true) {
          this.consultarUsuarios();
        } else {
          alert("No se elimino correctamente :-(")
        }
      }).catch(error => {
        alert("Axios error :-(" + error)
      })*/

    eliminarUsuario(id) {
      if (!confirm("¿Esta seguro que desea eliminar el usuario?")) return;

      axios
        .post("insertar_actualizar_eliminar_usuario.php", {
          accion: "eliminar",
          id: id,
        })
        .then((response) => {
          //console.log(response.data)
          if (response.data == true) {
            this.consultarUsuarios();
          } else {
            alert("No se elimino correctamente :-(");
          }
        })
        .catch((error) => {
          alert("Axios error :-(" + error);
        });
    },
    actualizarUsuario(accion, id) {
      this.accion = accion;
      this.id_actualizar = id;
      if (this.accion == "insertar") {
        this.bandera_alta_o_actualizar = 1;
        this.texto_btn_submit = "Aceptar";
        this.titulo_formulario_usuarios = "ALTA USUARIO";
        this.nombre = "";
        this.nomina = "";
        this.contrasena = "";
        this.selector_planta = "";
        this.selector_area = "";
        this.selector_subarea = "";
        this.selector_tipo_usuario = "";
        this.selector_tipo_acceso = "";
      } else if (this.accion == "actualizar") {
        this.bandera_alta_o_actualizar = 2;
        this.texto_btn_submit = "Actualizar";
        this.titulo_formulario_usuarios = "ACTUALIZAR USUARIO";
        axios
          .post("consultar_datos_usuario.php", {
            id: id,
          })
          .then((response) => {
            //console.log(response.data)
            if (Object.keys(response.data).length > 0) {
              this.nombre = response.data.nombre;
              this.nomina = response.data.nomina;
              this.contrasena = response.data.contrasena;
              this.selector_planta = response.data.planta;
              this.selector_area = response.data.area;
              this.selector_subarea = response.data.subarea;
              this.selector_tipo_usuario = response.data.tipo_usuario;
              this.selector_tipo_acceso = response.data.tipo_acceso;
            } else {
              //console.log("El objeto está vacío.");
            }
          })
          .catch((error) => {
            alert("Axios error :-(" + error);
          });
      }
    },
    datosModalTipoUsuario() {
      this.myModal = new bootstrap.Modal(
        document.getElementById("modalUsuarios"),
      );
      this.myModal.show();
    },
    tipoUsuariosCRUD(accion, usuario) {
      if (accion == "eliminar") {
        if (!confirm("¿Esta seguro que desea eliminar este tipo de usuario?"))
          return;
      }
      axios
        .post("crud_tipo_usuarios.php", {
          accion: accion,
          nuevo_tipo: this.nuevo_tipo_usuario,
          usuario: usuario,
        })
        .then((response) => {
          //console.log(response.data)
          if (response.data == true) {
            this.nuevo_tipo_usuario = "";
            this.consultarUsuarios();
          } else {
            //console.log("no se guardo correctamente")
          }
        });
    },
    /*/////////////////////////////////////////////////////////////////////////////////DEPARTAMENTOS*/
    datosModal(departamento, accion, id, nombre) {
      this.departamento = departamento;
      this.accion_departamento = accion;
      this.id = id;
      this.nuevo_departamento = nombre;
      this.myModal = new bootstrap.Modal(document.getElementById("modal"));
      this.myModal.show();
    },
    cerrarModal() {
      if (
        document.activeElement &&
        document.activeElement instanceof HTMLElement
      ) {
        document.activeElement.blur();
      }
      this.verMenu = "Si";
      this.myModal.hide();
      this.datosEvaluadoresCargados = false;
      this.agregarEquipo = false;
      this.actualizarEquipoEAD = false;
    },
    nuevoDepartamento() {
      axios
        .post("nuevo_departamento.php", {
          departamento: this.departamento,
          nuevo_departamento: this.nuevo_departamento,
        })
        .then((response) => {
          //console.log(response.data)
          if (response.data == true) {
            this.nuevo_departamento = "";
            this.myModal.hide();
            this.consultarUsuarios();
          } else {
            alert("No se agrego correctamente :-(");
          }
        })
        .catch((error) => {
          alert("Axios error :-(" + error);
        });
    },
    actualizarDepartamento() {
      axios
        .post("actualizar_departamento.php", {
          departamento: this.departamento, //bien al cliquear modal.
          id: this.id, //bien al cliquear modal.
          nombre: this.nuevo_departamento,
        })
        .then((response) => {
          console.log(response.data);
          if (response.data == true) {
            this.myModal.hide();
            this.consultarUsuarios();
          } else {
            alert("No se actualizó correctamente :-(");
          }
        })
        .catch((error) => {
          alert("Axios error :-(" + error);
        });
    },
    eliminarDepartamento(departamento, id) {
      if (
        !confirm("¿Esta seguro/a que desea Eliminar la " + departamento + "?")
      )
        return;
      axios
        .post("eliminar_departamento.php", {
          departamento: departamento,
          id: id,
        })
        .then((response) => {
          console.log("Respuesta la eliminar", response.data);
          if (response.data == true) {
            this.consultarUsuarios();
          } else {
            alert("No se elimino correctamente :-(");
          }
        })
        .catch((error) => {
          alert("Axios error :-(" + error);
        });
    },
    /*/////////////////////////////////////////////////////////////////////////////////PREGUNTAS*/
    // consultarPreguntas() {
    //   axios
    //     .get("preguntasController.php", {})
    //     .then((response) => {
    //       console.log("Preguntas", response.data);
    //     })
    //     .catch((error) => {
    //       console.log("Error en axios :-(" + error);
    //     })
    //     .finally({});
    // },
    /*/////////////////////////////////////////////////////////////////////////////////SCORECARD*/
    consultarObjetivos() {
      axios
        .post("objetivos.php", {
          accion: "Consultar",
        })
        .then((response) => {
          //console.log(response.data)
          this.objetivos = response.data;
        })
        .catch((error) => {
          alert("Axios error :-(" + error);
        });
    },

    redireccionar(opciones) {
      //btn para ir al menu principal

      if (opciones == "Atras") {
        console.log("Atras");
        window.location.href = "../Sugerencia/principalColaborador.php";
      }
    },

    /*/////////////////////////////////////////////////////////////////////////////////CREACIÓN DE EQUIPOS DE ALTO DESEMPEÑO */
    consultarEAD() {
      axios
        .post("crud_ead.php", {
          accion: "consultar",
        })
        .then((response) => {
          //console.log("Consulta EAD",response.data)
          if (response.data[0][0] == true) {
            //this.consultaEAD =response.data[1]
            var numeros = Object.keys(response.data[1]).map(Number); //tomando los indices del objeto
            const comparar = (a, b) => b - a; // b es mayo que a positivo contrario negativo y si son iguales el resultado es 0
            const ordenando = numeros.sort(comparar); //metodo que me pemite hacer la comparacion de dos variables sort
            //console.log('Ordenando', ordenando); // [1, 2, 3, 4, 5]
            const nuevoOrden = ordenando.map(
              (num) => response.data[1][num.toString()],
            );
            //console.log('Nuevo Orden', nuevoOrden); // [1, 2, 3, 4, 5]
            this.consultaEAD = nuevoOrden;
            this.consultaEADparaFiltrar = nuevoOrden;
            if (response.data[0][1] == true) {
              this.integrantesEAD = response.data[3];
              //console.log("Integrantes EAD",this.integrantesEAD)
            } else {
              console.log("no se logro consultar los Integrantes EAD");
            }
          }
        })
        .catch((error) => {
          console.log("Error en la consulta :-( " + error);
        })
        .finally(() => {});
    },
    consultarEADLider() {
      axios
        .post("crud_ead.php", {
          accion: "consultarRegistroLider",
        })
        .then((response) => {
          console.log("Consulta EAD Supervisor/Lider", response.data);
          if (
            response.data[0][0] == true &&
            response.data[1] &&
            response.data[1].length > 0
          ) {
            this.consultaEAD = response.data[1];
            const equipo = this.consultaEAD[0];

            this.equipo_score = `${equipo.id}<->${equipo.nombre_ead}<->${equipo.planta}<->${equipo.area}<->${equipo.id_ponderacion}`;
            this.equipo_grafica = `${equipo.id}<->${equipo.nombre_ead}<->${equipo.planta}<->${equipo.area}`;

            if (this.ventana === "Graficas") {
              this.consultarCriterios();
              this.consultadoValoresGrafica();
            } else if (this.ventana === "ScoreCard") {
              this.consultarSeguimientoAsistencia();
              this.consultarScoreCard();
            }
          } else {
            this.consultaEAD = [];
            this.equipo_score = "";
            this.equipo_grafica = "";
            console.warn(
              "No se encontraron equipos en la BD para este supervisor.",
            );
          }
        })
        .catch((error) => {
          console.log("Error en la consulta :-( " + error);
        });
    },
    filtraLiderEquipo() {
      return this.usuarios.filter(
        (usuario) => usuario.tipo_usuario === "Lider de Equipo",
      );
    },
    filtraCordinador() {
      return this.usuarios.filter(
        (usuario) => usuario.tipo_usuario === "Coordinador",
      );
    },
    filtraJefeArea() {
      return this.usuarios.filter(
        (usuario) => usuario.tipo_usuario === "Jefe de Área",
      );
    },
    filtraIngenieroProceso() {
      return this.usuarios.filter(
        (usuario) => usuario.tipo_usuario === "Ingeniero de Proceso",
      );
    },
    filtraIngenieroCalidad() {
      return this.usuarios.filter(
        (usuario) => usuario.tipo_usuario === "Ingeniero de Calidad",
      );
    },
    filtraSupervisor() {
      return this.usuarios.filter(
        (usuario) => usuario.tipo_usuario === "Supervisor",
      );
    },
    seleccionadosIntegrantes() {
      this.ids = [];
      this.idsIntegrantes = [];
      this.nombresIntegrantes = [];
      var nombres = [];
      var ids = [];
      if (this.checkIntegrantes !== null && this.checkIntegrantes.length > 0) {
        for (var i = 0; i < this.checkIntegrantes.length; i++) {
          var nombre = this.checkIntegrantes[i].split("<->")[1];
          var id = this.checkIntegrantes[i].split("<->")[0];
          nombres.push(nombre);
          ids.push(id);
        }
      }
      this.nombresIntegrantes = nombres; //simplemente para mostrar los nombres seleccionados
      this.ids = ids;
    },
    crearEAD(accion) {
      if (!this.nombre_ead) {
        return alert("Favor de agregar Nombre de EAD");
      }
      if (!this.select_planta) {
        return alert("Seleccione Planta");
      }
      if (!this.select_area) {
        return alert("Seleccione Área");
      }
      if (!this.select_proceso) {
        return alert("Seleccione Proceso");
      }
      if (!this.select_coordinador) {
        return alert("Seleccione Coordinador");
      }
      if (!this.select_jefe_area) {
        return alert("Seleccione Jefe de Área");
      }
      if (!this.select_ing_proceso) {
        return alert("Seleccione Ing. de Proceso");
      }
      if (!this.select_ing_calidad) {
        return alert("Seleccione Ing. de Cálidad");
      }
      if (!this.select_supervisor) {
        return alert("Seleccione Supervisor");
      }
      if (!this.select_tipo_ead) {
        return alert("Seleccione Tipo de EAD");
      }
      if (this.checkIntegrantes.length < 5) {
        return alert("Minimo 5 Integrantes");
      }
      if (!this.select_lider_equipo) {
        return alert("Seleccione Líder de Equipo");
      }
      console.log("ID EQUIPO", this.idEquipo);
      axios
        .post("crud_ead.php", {
          accion: accion,
          nombre: this.nombre_ead,
          planta: this.select_planta,
          area: this.select_area,
          proceso: this.select_proceso,
          lider: this.select_lider_equipo,
          coordinador: this.select_coordinador,
          jefe_area: this.select_jefe_area,
          ing_proceso: this.select_ing_proceso,
          ing_calidad: this.select_ing_calidad,
          supervisor: this.select_supervisor,
          tipo_ead: this.select_tipo_ead,
          ids_integrantes: this.ids,
          idEquipo: this.idEquipo,
          lider_anterior: this.lider_anterior,
        })
        .then((response) => {
          console.log("Guardar/ActualizarEAD:", response.data);
          if (response.data[0][0] !== true) {
            alert("los datos no se guardaron correctamente");
            console.log(response.data);
            return;
          }
          if (accion == "actualizar") {
            if (response.data[0][1] !== true || response.data[0][2] !== true) {
              alert("los datos no se guardaron correctamente");
              return;
            }
          }
          alert("Se guardo con Éxito");
          this.var_actualizarEAD = false;
          this.nombre_ead = "";
          this.select_planta = "";
          this.select_area = "";
          this.select_proceso = "";
          this.select_lider_equipo = "";
          this.select_coordinador = "";
          this.select_jefe_area = "";
          this.select_ing_proceso = "";
          this.select_ing_calidad = "";
          this.select_supervisor = "";
          this.select_tipo_ead = "";
          this.idsIntegrantes = [];
          this.nombresIntegrantes = [];
          this.ids = [];
          this.checkIntegrantes = [];
          this.consultarEAD();
        })
        .catch((error) => {
          alert("Axios CrearEAD :-(" + error);
        });
    },
    modalAsignarTabla(id_equipo) {
      this.verMenu = "No";
      this.myModal = new bootstrap.Modal(
        document.getElementById("modal_asignar_tabla"),
      );
      this.myModal.show();
      this.equipoAsignarTabla = this.integrantesEAD[id_equipo];
      this.id_equipo_tabla = id_equipo; //asigno
      console.log(this.id_equipo_tabla);
      this.equipoAsignarTabla.map((elemento, index) => {
        if (
          elemento.id_grafica_acceso === null ||
          elemento.id_grafica_acceso === ""
        ) {
          this.seleccionarAcceso[index] = "";
        } else {
          this.seleccionarAcceso[index] = elemento.id_grafica_acceso;
        }
      });
      this.consultarCriteriosParaAsignarColaborador(id_equipo);
    },
    datosParaEditarEAD(id_equipo, index) {
      var estrellas = document.querySelectorAll("[id^=estrella]");
      for (var i = 0; i < estrellas.length; i++) {
        estrellas[i].style.display = "none";
      }

      this.idEquipo = id_equipo;
      this.idsIntegrantes = [];
      this.nombresIntegrantes = [];
      this.ids = [];
      this.checkIntegrantes = [];
      this.var_actualizarEAD = true;
      this.nombre_ead = this.consultaEAD[index][0].nombre_ead;
      this.select_planta = this.consultaEAD[index][0].planta;
      this.select_area = this.consultaEAD[index][0].area;
      this.select_proceso = this.consultaEAD[index][0].proceso;
      this.select_lider_equipo = this.consultaEAD[index][0].lider_equipo;
      this.lider_anterior = this.consultaEAD[index][0].lider_equipo;
      this.select_coordinador = this.consultaEAD[index][0].coordinador;
      this.select_jefe_area = this.consultaEAD[index][0].jefe_area;
      this.select_ing_proceso = this.consultaEAD[index][0].ing_procesos;
      this.select_ing_calidad = this.consultaEAD[index][0].ing_calidad;
      this.select_supervisor = this.consultaEAD[index][0].supervisor;
      this.select_tipo_ead = this.consultaEAD[index][0].tipo_ead;
      var arregloColaboradores = [];

      this.integrantesEAD[id_equipo].forEach(function (element) {
        //console.log(element.id+'<->'+element.colaborador)
        arregloColaboradores.push(element.id + "<->" + element.colaborador);
      });
      this.checkIntegrantes = arregloColaboradores; //actualizo el check con los integrantes del equipo
      this.seleccionadosIntegrantes(); //lo llamo para recuperar ids y nombres
    },
    cancelarActualizar() {
      this.var_actualizarEAD = false;
      this.nombre_ead = "";
      this.select_planta = "";
      this.select_area = "";
      this.select_proceso = "";
      this.select_lider_equipo = "";
      this.select_coordinador = "";
      this.select_jefe_area = "";
      this.select_ing_proceso = "";
      this.select_ing_calidad = "";
      this.select_supervisor = "";
      this.select_tipo_ead = "";
      this.idsIntegrantes = [];
      this.nombresIntegrantes = [];
      this.ids = [];
      this.checkIntegrantes = [];
    },
    eliminarEquipo(id_equipo, nombre) {
      console.log(id_equipo);
      if (!confirm("Desea Eliminar el EAD con nombre: " + nombre)) {
        return;
      }
      axios
        .post("crud_ead.php", {
          id_equipo: id_equipo,
          accion: "eliminar",
        })
        .then((response) => {
          console.log(response.data);
          if (response.data[0][0] != true || response.data[0][1] != true) {
            return "No se elimino correctamente el equipo";
          }
          alert("Se elimino correctamente");
          this.consultarEAD();
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    mostrar(index) {
      const estrella = document.getElementById("estrella" + index);
      if (estrella) {
        estrella.style.display = "inline-block";
      }
    },
    ocultar(index) {
      const estrella = document.getElementById("estrella" + index);
      if (
        estrella &&
        this.select_lider_equipo !== this.checkIntegrantes[index]
      ) {
        estrella.style.display = "none";
      }
    },
    asignarLiderEquipo(index) {
      this.select_lider_equipo = this.checkIntegrantes[index];

      this.checkIntegrantes.forEach((_, i) => {
        const estrella = document.getElementById("estrella" + i);
        if (estrella) {
          estrella.style.display = i === index ? "inline-block" : "none";
        }
      });
    },
    asignarAccesoGrafica(id_integrante, index) {
      let id_criterio = this.seleccionarAcceso[index];
      axios
        .put("colaboradorController.php", {
          accion: "Asignar Acceso",
          id_ead: this.id_equipo_tabla,
          id_criterio: id_criterio,
          id_integrante: id_integrante,
        })
        .then((response) => {
          if (response.data == true) {
            this.consultarEAD();
          } else {
            console.log(response.data);
            alert("No se pudo asignar el acceso");
          }
        })
        .catch((error) => {
          console.log("Error en axios :-(" + error);
        });
    },
    colaboradorDesmarcado(event, id_integrante) {
      if (this.var_actualizarEAD == true) {
        if (!event.target.checked) {
          axios
            .put("colaboradorController.php", {
              accion: "Desmarcar Acceso",
              id_ead: this.idEquipo,
              id_integrante: id_integrante,
            })
            .then((response) => {
              if (response.data == true) {
                this.consultarEAD();
              } else {
                alert("No se logro desvincular del acceso");
                console.log(response.data);
              }
            })
            .catch((error) => {
              console.log("Error en axios :-(" + error);
            });
        }
      }
    },
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////GESTION DE SESIONES////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    comparaPilares() {
      // Iterar sobre el array de pilares seleccionados
      this.pilarSeleccionado.forEach((id, index) => {
        if (!this.extrajeIDSPilares.includes(id)) {
          // Si el id no está en extrajeIDSpilares, desmarcamos el checkbox
          this.pilarSeleccionado.splice(index, 1); // Desmarcar el checkbox removiendo el id de pilarSeleccionado
          console.log(
            "Algún id de pilarSeleccionado no coincide, deseleccionamos el select.",
          );
        } else {
          console.log("Todos los ids coinciden. No se cambia el select.");
        }
      });
    },
    /* const todosCoinciden = this.pilarSeleccionado.every(id => this.extrajeIDSPilares.includes(id));
       if(todosCoinciden){
         console.log('Todos los ids coinciden. No se cambia el select.');
       }else{
         console.log('Algún id de pilarSeleccionado no coincide, deseleccionamos el select.');
       } */
    consultarPilares() {
      axios
        .get("pilaresEstrategicosController.php", {
          params: {
            accion: "Consultar",
          },
        })
        .then((response) => {
          console.log("Respuesta consulta Pilares var: ", response.data);
          /*console.log("RESCANDO TODO DE PILARES",response.data.map(items=>({
        pilarID: items.pilarID,
        pilarNombre:  items.pilarNombre})))*/
          this.objetivosYpilares = response.data;

          const pilaresUnicos = [];
          const idsVistos = new Set();

          this.objetivosYpilares.forEach((item) => {
            if (!idsVistos.has(item.pilarID)) {
              idsVistos.add(item.pilarID);
              pilaresUnicos.push({
                pilarID: item.pilarID,
                pilarNombre: item.pilarNombre,
              });
            }
          });

          this.pilar_estrategico = pilaresUnicos;
          console.log("Pilares no repetidos: ", this.pilar_estrategico);
          this.buscarObjetivosDePilarGuardados();
          //this.pilar_estrategico = response.data;
          //console.log('Respuesta consulta Pilares var: ', this.pilar_estrategico)
        })
        .catch((error) => {
          console.log("Error en axios :-(" + error);
        });
    },
    buscarObjetivosDePilarGuardados() {
      let p_cliente = this.pilarSeleccionado[0];
      let p_excelenciaOperativa = this.pilarSeleccionado[1];
      let p_capitalHumano = this.pilarSeleccionado[2];
      let p_investigacionYdesarrollo = this.pilarSeleccionado[3];

      //console.log("BUSCÓ PILARES: ",p_cliente,p_excelenciaOperativa, p_capitalHumano, p_investigacionYdesarrollo)
      this.objetivosEncontrados = this.objetivosYpilares.filter(
        (items) =>
          items.pilarID == p_cliente ||
          items.pilarID == p_excelenciaOperativa ||
          items.pilarID == p_capitalHumano ||
          items.pilarID == p_investigacionYdesarrollo,
      );
      console.log("ENCONTRADOS DESDE CONSULTA: ", this.objetivosEncontrados);

      const pilaresEncontrados = [
        ...new Map(
          this.objetivosEncontrados.map((p) => [
            p.pilarID,
            { pilarNombre: p.pilarNombre },
          ]),
        ).values(),
      ];

      console.log("PILARES ENCONTRAOS: ", pilaresEncontrados);
      this.pilaresGuardadosString = pilaresEncontrados
        .map((p) => `• ${p.pilarNombre}`)
        .join(" ");

      pilaresIDs = [
        ...new Map(
          this.objetivosEncontrados.map((p) => [
            p.pilarID,
            { pilarID: p.pilarID },
          ]),
        ).values(),
      ].map((p) => p.pilarID);
      this.extrajeIDSPilares = pilaresIDs;

      console.log("extrajeIDSPilares: ", this.extrajeIDSPilares);
      /*       this.extrajeIDSPilares
       */ /* this.nombresPilaresEncontrados = [...new Set(this.objetivosEncontrados.map(item => item.pilarNombre))].join(", ");
  console.log("nombres: ", this.nombresPilaresEncontrados) */
    },
    buscarObjetivosDePilar(event, pilarID) {
      if (event.target.checked) {
        console.log("Seleccionado");
      } else {
        console.log("Deseleccionado");
        console.log(pilarID);
        let objetivosSeleccionados = this.objetivoSeleccionado;
        let buscarParaEliminar = this.objetivosYpilares
          .filter((items) => items.pilarID == pilarID)
          .map((item) => item.objetivoID);

        for (let index = 0; index < buscarParaEliminar.length; index++) {
          const idAEliminar = buscarParaEliminar[index];
          console.log(idAEliminar);
          for (let j = 0; j < objetivosSeleccionados.length; j++) {
            if (objetivosSeleccionados[j] == idAEliminar) {
              this.objetivoSeleccionado.splice(j, 1);
              j--;
            }
          }
        }
        this.guardarSeleccionados();
      }

      //lo utilizamos para mostrar en el DOM los Objetivos segun perfil seleccionado.
      setTimeout(() => {
        let p_cliente = this.pilarSeleccionado[0];
        let p_excelenciaOperativa = this.pilarSeleccionado[1];
        let p_capitalHumano = this.pilarSeleccionado[2];
        let p_investigacionYdesarrollo = this.pilarSeleccionado[3];

        //console.log("BUSCÓ PILARES: ",p_cliente,p_excelenciaOperativa, p_capitalHumano, p_investigacionYdesarrollo)
        this.objetivosEncontrados = this.objetivosYpilares.filter(
          (items) =>
            items.pilarID == p_cliente ||
            items.pilarID == p_excelenciaOperativa ||
            items.pilarID == p_capitalHumano ||
            items.pilarID == p_investigacionYdesarrollo,
        );
        console.log("ENCONTRADOS: ", this.objetivosEncontrados);
        console.log("seGUIMIENTO kpis", this.seguimientoKPIs);
        console.log("objetivoSeleccionado", this.objetivoSeleccionado);
        console.log("pilarSeleccionado", this.pilarSeleccionado); /* 
      let pilaresEncontrados = this.objetivosEncontrados */
      }, 200);
    },

    guardarSeleccionados() {
      console.log(
        "OBJETIVO: ",
        this.objetivoSeleccionado,
        "PILAR: ",
        this.pilarSeleccionado,
      );
      axios
        .post("pilaresEstrategicosController.php", {
          objetivoSeleccionado: this.objetivoSeleccionado,
          pilarSeleccionado: this.pilarSeleccionado,
          id_equipo: this.select_session_equipo,
          nombre: this.nombre_indicador,
        })
        .then((response) => {
          if (response.data == true) {
            this.banderaObjetivoGuardado = true;

            let pilaresGuardadosString = [];
            let extrajeIDSPilares = [];
            this.pilarSeleccionado.forEach((id) => {
              const pilar = this.pilar_estrategico.find(
                (p) => p.pilarID === id,
              );
              if (pilar) {
                pilaresGuardadosString.push(pilar.pilarNombre);
                extrajeIDSPilares.push(pilar.pilarID);
              }
            });
            this.pilaresGuardadosString = pilaresGuardadosString
              .map((nombre) => `• ${nombre}`)
              .join(" ");
            this.extrajeIDSPilares = extrajeIDSPilares;
            /*             this.extrajeIDSPilares ????
             */
            console.log("saque pilares de obj", this.pilaresGuardadosString);
            console.log("saque pilares ID", this.extrajeIDSPilares);

            setTimeout(() => {
              this.banderaObjetivoGuardado = false;
            }, 3000);
          } else {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log(error);
        })
        .finally(() => {});
    },
    uniqueAreas() {
      // Usamos Set para eliminar los duplicados
      const areasYPlantas = [
        ...new Set(
          this.consultaEADparaFiltrar.flatMap((equipo) => equipo[0].area),
        ),
      ];
      // Devolver las áreas y plantas únicas
      return areasYPlantas;
    },
    filtrandoEADsGestion() {
      this.select_session_equipo = "";
      let areaSeleccionadaEAD = this.seleccion_eds_areas;
      // Filtra los equipos que coinciden con el área seleccionada
      if (areaSeleccionadaEAD == "") {
        this.consultarEAD();
      } else {
        let resultado = this.consultaEADparaFiltrar.filter(
          (equipo) => equipo[0].area === areaSeleccionadaEAD,
        );
        // Para ver los resultados en la consola
        console.log("Resultados filtrados", resultado);
        // Si necesitas actualizar una lista en el data con los resultados filtrados, puedes hacerlo aquí:
        this.consultaEAD = resultado;
        this.buscarDocumentos("DefinicionProyectos");
      }
    },

    async modalDocumentoGestionSession() {
      try {
        this.proyectos_equipo_modal = [];
        this.fechas_cierre_equipo = [];
        this.doc_nombre_proyecto = "";
        this.doc_anio_periodo = "";
        this.doc_fecha_cierre = "";
        this.index_documento_editar = null;
        this.modo_nuevo_proyecto = false;
        this.modo_nuevo_proyecto_edicion = false;

        let id_equipo_actual = null;
        if (this.select_session_equipo) {
          id_equipo_actual = this.select_session_equipo.split("<->")[0];
        }

        let historialCerrados = [];
        let proyectosUnicos = new Set();

        if (id_equipo_actual) {
          const resFechas = await axios.get("gestionSesionesController.php", {
            params: {
              accion: "ConsultarFechasCierre",
              id_equipo: id_equipo_actual,
            },
          });
          if (resFechas.data && resFechas.data[0] === true) {
            let datosBD = resFechas.data[1];
            let fechasSet = new Set();

            datosBD.forEach((item) => {
              let fechaStr =
                typeof item === "object" ? item.fecha_cierre : item;
              if (fechaStr && !fechaStr.startsWith("0000-00-00")) {
                fechasSet.add(fechaStr.split(" ")[0].trim());
              }
              if (typeof item === "object") {
                historialCerrados.push(item);
                if (
                  item.nombre_proyecto &&
                  item.nombre_proyecto.trim() !== "" &&
                  item.nombre_proyecto.trim().toLowerCase() !== "sin proyecto"
                ) {
                  proyectosUnicos.add(item.nombre_proyecto.trim());
                }
              }
            });

            this.fechas_cierre_equipo = Array.from(fechasSet).sort(
              (a, b) => new Date(b) - new Date(a),
            );
          }
        }

        let registroActivo = null;
        if (
          this.seguimiento_session &&
          Array.isArray(this.seguimiento_session)
        ) {
          this.seguimiento_session.forEach((item) => {
            if (
              item &&
              item.nombre_proyecto &&
              typeof item.nombre_proyecto === "string" &&
              item.nombre_proyecto.trim() !== "" &&
              item.nombre_proyecto.trim().toLowerCase() !== "sin proyecto"
            ) {
              proyectosUnicos.add(item.nombre_proyecto.trim());
              if (!registroActivo) registroActivo = item;
            }
          });
        }

        if (this.documento_session && Array.isArray(this.documento_session)) {
          this.documento_session.forEach((doc) => {
            if (!doc || typeof doc !== "object") return;

            const tienePeriodo =
              doc.anio_periodo &&
              String(doc.anio_periodo).trim() !== "" &&
              !String(doc.anio_periodo).includes("null");

            if (!tienePeriodo) {
              doc.proyecto = "";
              doc.anio_periodo = "";
              doc.fecha_cierre = "";
              return;
            }

            let match = historialCerrados.find(
              (h) => `${h.anio} - ${h.periodo}` === doc.anio_periodo,
            );

            if (match) {
              if (!doc.proyecto && match.nombre_proyecto) {
                doc.proyecto = match.nombre_proyecto.trim();
              }
              if (!doc.fecha_cierre && match.fecha_cierre) {
                doc.fecha_cierre = match.fecha_cierre.split(" ")[0].trim();
              }
            }

            if (
              doc.proyecto &&
              doc.proyecto.trim() !== "" &&
              doc.proyecto.trim().toLowerCase() !== "sin proyecto"
            ) {
              proyectosUnicos.add(doc.proyecto.trim());
            }
            if (
              doc.fecha_cierre &&
              doc.fecha_cierre.trim() !== "" &&
              !doc.fecha_cierre.startsWith("0000-00-00")
            ) {
              let fechaDoc = doc.fecha_cierre.split(" ")[0].trim();
              if (!this.fechas_cierre_equipo.includes(fechaDoc)) {
                this.fechas_cierre_equipo.push(fechaDoc);
              }
            }
          });
          this.fechas_cierre_equipo.sort((a, b) => new Date(b) - new Date(a));
        }

        this.proyectos_equipo_modal = Array.from(proyectosUnicos).map(
          (nombre) => ({ nombre: nombre }),
        );

        if (registroActivo) {
          this.doc_nombre_proyecto = registroActivo.nombre_proyecto.trim();
        }

        if (
          this.nombre_proyecto_sesion &&
          this.nombre_proyecto_sesion.trim() !== "" &&
          this.doc_nombre_proyecto === ""
        ) {
          this.doc_nombre_proyecto = this.nombre_proyecto_sesion.trim();
        }

        let modalElement = document.getElementById("modal");
        if (modalElement) {
          this.myModal = bootstrap.Modal.getOrCreateInstance(modalElement);
          this.myModal.show();
        }
      } catch (error) {
        console.error("Error al abrir la modal:", error);
      }
    },
    habilitarEdicionDocumento(index) {
      this.index_documento_editar = index;
      this.modo_nuevo_proyecto_edicion = false;
    },
    cancelarEdicionDocumento() {
      this.index_documento_editar = null;
      this.modo_nuevo_proyecto_edicion = false;
      this.buscarDocumentos("Presentacion");
    },
    actualizarDocumento(archivoObj, index) {
      if (!archivoObj.proyecto || archivoObj.proyecto.trim() === "") {
        return this.mostrarNotificacionToast(
          "Faltan Datos",
          "El nombre del proyecto no puede estar vacío.",
          "warning",
        );
      }
      if (!archivoObj.anio_periodo || archivoObj.anio_periodo === "") {
        return this.mostrarNotificacionToast(
          "Faltan Datos",
          "Seleccione el Año y Periodo.",
          "warning",
        );
      }
      // if (!archivoObj.fecha_cierre || archivoObj.fecha_cierre === "") {
      //   return this.mostrarNotificacionToast(
      //     "Faltan Datos",
      //     "Seleccione la Fecha de Cierre asociada.",
      //     "warning",
      //   );
      // }

      let partesPeriodo = archivoObj.anio_periodo.split(" - ");
      let anio = partesPeriodo[0];
      let periodo = partesPeriodo[1];
      let id_equipo = this.select_session_equipo.split("<->")[0];

      axios
        .put("gestionSesionesController.php", {
          accion: "ActualizarRegistrosPorFecha",
          id_equipo: id_equipo,
          nombre_proyecto: archivoObj.proyecto,
          anio: anio,
          periodo: periodo,
          fecha_cierre: archivoObj.fecha_cierre,
          ruta_vieja: archivoObj.ruta,
        })
        .then((response) => {
          if (response.data == true) {
            this.index_documento_editar = null;
            this.modo_nuevo_proyecto_edicion = false;

            this.consultarSeguimientoSession();

            this.mostrarNotificacionToast(
              "Actualizado",
              "Los registros se vincularon y actualizaron correctamente.",
              "success",
            );
          } else {
            console.error("Error backend:", response.data);
            this.mostrarNotificacionToast(
              "Error",
              "Hubo un problema al actualizar los registros.",
              "error",
            );
          }
        })
        .catch((error) => {
          console.error("Error axios:", error);
          this.mostrarNotificacionToast(
            "Error de conexión",
            "No se pudo conectar con el servidor.",
            "error",
          );
        });
    },
    modalDocumentoDefinicionDeProyectos() {
      this.myModal = new bootstrap.Modal(
        document.getElementById("modalDefinicionProyectos"),
      );
      this.myModal.show();
    },
    buscarDocumentos(
      tipo_archivo,
      fecha_por_capacitacion,
      area,
      llenado,
      index,
      idCapacitacion,
    ) {
      console.log("Tipo archivo" + tipo_archivo, "Area: " + area);
      var id_equipo = "";
      var anio_buscar = "";
      var periodo_buscar = "";
      var fecha_ruta = "";

      if (tipo_archivo === "Capacitacion") {
        fecha_ruta = this.fecha_ruta;
        area = this.areaDocumento;
      } else if (tipo_archivo === "Presentacion") {
        id_equipo = this.select_session_equipo.split("<->")[0];
        anio_buscar = this.anio_sesion_activa;
        periodo_buscar = this.periodo_sesion_activa;
      } else if (tipo_archivo === "DefinicionProyectos") {
        area = this.seleccion_eds_areas;
      } else if (tipo_archivo === "Por Fecha") {
        fecha_ruta = fecha_por_capacitacion;
      } else if (tipo_archivo === "EvidenciaFoto") {
        if (fecha_por_capacitacion != "" && area != "") {
          fecha_ruta = fecha_por_capacitacion;
          area = area;
          console.log("ENTRE A COND 1");
        } else if (this.fecha_ruta == "" && this.areaDocumento == "") {
          fecha_ruta = fecha_por_capacitacion;
          area = area;
          console.log("ENTRE A COND 2");
          //console.log("ENTRE A COND 1", fecha_ruta)
        } else if (this.fecha_ruta != "" && this.areaDocumento != "") {
          fecha_ruta = this.fecha_ruta;
          area = this.areaDocumento;
          console.log("ENTRE A COND 3");
        } else {
          return alert("Faltan datos para buscar las fotos de evidencia.");
        }
      } else {
        return "No me llego ese tipo de documento.";
      }

      axios
        .post("buscar_documentos.php", {
          tipo_archivo: tipo_archivo,
          fecha_ruta: fecha_ruta,
          id_equipo: id_equipo,
          area: area,
          anio: anio_buscar,
          periodo: periodo_buscar,
        })
        .then((response) => {
          if (tipo_archivo === "Presentacion") {
            let documentos = response.data;

            if (
              documentos &&
              Array.isArray(documentos) &&
              documentos.length > 0
            ) {
              documentos = documentos.map((doc) => {
                if (typeof doc === "string") {
                  let partes = doc.split("/");
                  let anio_periodo_doc = "";

                  if (partes.length >= 5) {
                    anio_periodo_doc = `${partes[2].trim()} - ${partes[3].trim()}`;
                  }

                  return {
                    ruta: doc,
                    proyecto: "",
                    anio_periodo: anio_periodo_doc,
                    fecha_cierre: "",
                  };
                }

                const tienePeriodo =
                  doc.anio_periodo &&
                  String(doc.anio_periodo).trim() !== "" &&
                  !String(doc.anio_periodo).includes("null");

                doc.proyecto =
                  tienePeriodo && doc.proyecto
                    ? String(doc.proyecto).trim()
                    : "";
                doc.anio_periodo = tienePeriodo
                  ? String(doc.anio_periodo)
                      .replace(/\s*-\s*/g, " - ")
                      .trim()
                  : "";
                doc.fecha_cierre =
                  tienePeriodo && doc.fecha_cierre
                    ? String(doc.fecha_cierre).split(" ")[0].trim()
                    : "";

                if (
                  doc.proyecto &&
                  doc.proyecto.trim().toLowerCase() !== "sin proyecto" &&
                  !this.proyectos_equipo_modal.some(
                    (p) => p.nombre === doc.proyecto,
                  )
                ) {
                  this.proyectos_equipo_modal.push({ nombre: doc.proyecto });
                }

                if (
                  doc.fecha_cierre &&
                  !this.fechas_cierre_equipo.includes(doc.fecha_cierre)
                ) {
                  this.fechas_cierre_equipo.push(doc.fecha_cierre);
                  this.fechas_cierre_equipo.sort(
                    (a, b) => new Date(b) - new Date(a),
                  );
                }

                return doc;
              });
            } else {
              documentos = [];
            }

            this.documento_session = documentos;

            if (this.documento_session.length > 0) {
              this.random = Math.random();
            }
          } else if (tipo_archivo === "DefinicionProyectos") {
            this.documento_definicion = response.data;
            if (this.documento_definicion.length > 0) {
              //console.log(this.documento_definicion + "Archivos encontrados.")
              this.random = Math.random();
            } else {
              //console.log(this.documento_definicion + "Sin imagen encontrada.")
            }
          } else if (tipo_archivo === "Capacitacion") {
            //////////////////////////////////////////////////  ***
            this.documento_capacitacion = response.data;
            if (this.documento_capacitacion.length > 0) {
              //console.log(this.documento_capacitacion + "Archivos encontrados.")
              this.random = Math.random();
            } else {
              //console.log(this.documento_capacitacion + "Sin imagen encontrada.")
            }

            if (
              this.posicion_canti_doc !== null &&
              this.posicion_canti_doc !== undefined
            ) {
              this.cantidadDocumentos[this.posicion_canti_doc] =
                this.documento_capacitacion.length;
            }

            if (this.nueva_capacitacion === true) {
              //buscar documentos al seleccionar una fecha en nueva capacitacion
              this.cantNewDoc = this.documento_capacitacion.length;
            }
            //////////////////////////////////////////  ***
          } else if (tipo_archivo === "Por Fecha") {
            if (this.nueva_capacitacion === true) {
              // Documentos de una capacitación nueva
              this.cantNewDoc = response.data.length;
            } else {
              if (llenado === "llenadoInicial") {
                this.pdf_capacitacion = response.data;

                if (idCapacitacion !== null && idCapacitacion !== undefined) {
                  if (typeof this.$set === "function") {
                    this.$set(
                      this.cantidadDocumentos,
                      idCapacitacion,
                      this.pdf_capacitacion.length,
                    );
                  } else {
                    this.cantidadDocumentos[idCapacitacion] =
                      this.pdf_capacitacion.length;
                  }
                }
              }
            }
          } else if (tipo_archivo === "EvidenciaFoto") {
            this.foto_capacitacion = response.data;

            if (this.foto_capacitacion.length > 0) {
              this.random = Math.random();
            }

            if (llenado === "llenadoInicial") {
              if (idCapacitacion !== null && idCapacitacion !== undefined) {
                if (typeof this.$set === "function") {
                  this.$set(
                    this.cantidadFotos,
                    idCapacitacion,
                    this.foto_capacitacion.length,
                  );
                } else {
                  this.cantidadFotos[idCapacitacion] =
                    this.foto_capacitacion.length;
                }
              }
            } else if (llenado === "ActualizaPosicion") {
              this.cantidadFotos[this.posicion] = this.foto_capacitacion.length;
            }

            if (this.nueva_capacitacion === true) {
              this.cantNewFoto = this.foto_capacitacion.length;
            }
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    uploadFile(tipo_archivo) {
      this.login = true;
      let formData = new FormData();

      if (tipo_archivo === "Presentacion") {
        var id = this.select_session_equipo.split("<->")[0];
        var id = this.select_session_equipo.split("<->")[0];

        if (!this.doc_nombre_proyecto || !this.doc_anio_periodo) {
          this.login = false;
          return this.mostrarNotificacionToast(
            "Datos incompletos",
            "Debe ingresar el nombre del proyecto y seleccionar un Año y Periodo.",
            "warning",
          );
        }

        let partesPeriodo = this.doc_anio_periodo.split(" - ");
        let anio = partesPeriodo[0];
        let periodo = partesPeriodo[1];

        axios
          .put("gestionSesionesController.php", {
            accion: "ActualizarProyectoModal",
            id_equipo: id,
            nombre_proyecto: this.doc_nombre_proyecto,
            anio: anio,
            periodo: periodo,
          })
          .then((response) => {
            if (response.data === true) {
              this.nombre_proyecto_sesion = this.doc_nombre_proyecto;
              this.consultarSeguimientoSession();
            } else {
              console.error("Error al actualizar proyecto:", response.data);
            }
          });

        formData.append("id_equipo", id);
        formData.append("tipo_archivo", tipo_archivo);

        formData.append("anio", anio);
        formData.append("periodo", periodo);
        var files = this.$refs.ref_imagen_presentacion.files;
        var totalfiles = this.$refs.ref_imagen_presentacion.files.length;
      } else if (tipo_archivo === "DefinicionProyectos") {
        formData.append("tipo_archivo", tipo_archivo);
        formData.append("area", this.seleccion_eds_areas);
        var files = this.$refs.ref_documentos_definicion_proyectos.files;
        var totalfiles =
          this.$refs.ref_documentos_definicion_proyectos.files.length;
      } else if (tipo_archivo === "Capacitacion") {
        formData.append("tipo_archivo", tipo_archivo);
        formData.append("fecha_ruta", this.fecha_ruta);
        if (this.nueva_capacitacion == false) {
          formData.append("area", this.areaDocumento);
        }
        var files = this.$refs.ref_imagen_capacitacion.files;
        var totalfiles = this.$refs.ref_imagen_capacitacion.files.length;
      } else if (tipo_archivo === "EvidenciaFoto") {
        formData.append("tipo_archivo", tipo_archivo);
        formData.append("fecha_ruta", this.fecha_ruta);
        if (this.nueva_capacitacion == false) {
          formData.append("area", this.areaDocumento);
        }
        /*formData.append("file", file); */
        var files = this.$refs.ref_imagen_EvidenciaFoto.files;
        var totalfiles = this.$refs.ref_imagen_EvidenciaFoto.files.length;

        console.log("area", this.areaDocumento);
        console.log("this.fecha_ruta", this.fecha_ruta);
      } else {
        return alert("No hay documentos");
      }

      for (var index = 0; index < totalfiles; index++) {
        formData.append("files[]", files[index]); //arreglo de documentos_seguimiento
      }

      axios
        .post("subir_documento.php", formData, {
          headers: { "Content-Type": "multipart/form-data" },
        })
        .then((response) => {
          console.log("Hola response", response.data);

          if (response.data.length > 0) {
            this.mostrarNotificacionToast(
              "¡Guardado!",
              "Archivo guardado con éxito.",
              "success",
            );

            if (tipo_archivo === "Presentacion") {
              this.$refs.ref_imagen_presentacion.value = "";
              this.buscarDocumentos("Presentacion");
            } else if (tipo_archivo === "Capacitacion") {
              this.$refs.ref_imagen_capacitacion.value = "";
              this.buscarDocumentos("Capacitacion");
            } else if (tipo_archivo === "DefinicionProyectos") {
              this.$refs.ref_documentos_definicion_proyectos.value = "";
              this.buscarDocumentos("DefinicionProyectos");
            } else if (tipo_archivo === "EvidenciaFoto") {
              this.$refs.ref_imagen_EvidenciaFoto.value = "";
              this.buscarDocumentos(
                "EvidenciaFoto",
                "",
                "",
                "ActualizaPosicion",
              );
            }
          } else {
            this.login = false;
            alert("Verifique la extension del archivo o Intente nuevamente.");
          }
        })
        .catch((error) => {
          this.login = false;
          console.log(error);
        })
        .finally(() => {
          this.login = false;
        });
    },
    eliminarDocumento(ruta, tipo_archivo) {
      var ruta = ruta;
      var partes = ruta.split("/");
      var nombreArchivo = partes[partes.length - 1];

      Swal.fire({
        //title: "Desea eliminar el registro?",
        html:
          "<label>Esta seguro de eliminar el archivo! <b>" +
          nombreArchivo +
          "</b></label>",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, Eliminar!",
      }).then((result) => {
        if (result.isConfirmed) {
          axios
            .post("eliminar_documento.php", {
              ruta_eliminar: ruta,
            })
            .then((response) => {
              console.log(response);

              if (tipo_archivo === "Presentacion") {
                console.log("presentacion");
                if (response.data == "Archivo Eliminado") {
                  alert("Archivo/Documento Eliminado con Éxito");
                  this.buscarDocumentos("Presentacion");
                } else if (response.data == "No Eliminado") {
                  alert("Algo no salio bien no se logro Eliminar.");
                } else {
                  alert("Error al eliminar el Documento.");
                }
              } else if (tipo_archivo === "DefinicionProyectos") {
                if (response.data == "Archivo Eliminado") {
                  alert("Archivo/Documento Eliminado con Éxito");
                  this.buscarDocumentos("DefinicionProyectos");
                } else if (response.data == "No Eliminado") {
                  alert("Algo no salio bien no se logro Eliminar.");
                } else {
                  alert("Error al eliminar el Documento.");
                }
              } else if (tipo_archivo === "Capacitacion") {
                console.log("capacitacion");
                if (response.data == "Archivo Eliminado") {
                  alert("Archivo/Documento Eliminado con Éxito");
                  //this.consultarCapacitacion();
                  this.buscarDocumentos("Capacitacion");
                } else if (response.data == "No Eliminado") {
                  alert("Algo no salio bien no se logro Eliminar.");
                } else {
                  alert("Error al eliminar el Documento.");
                }
              } else if (tipo_archivo === "EvidenciaFoto") {
                console.log("ruta", ruta);
                console.log(tipo_archivo, "archivo");
                console.log(response.data, "evidenciafoto");
                if (response.data == "Archivo Eliminado") {
                  alert("Fotografía Eliminada con Éxito");
                  this.buscarDocumentos(
                    "EvidenciaFoto",
                    "",
                    "",
                    "ActualizaPosicion",
                  );
                } else if (response.data == "No Eliminado") {
                  alert("Algo no salio bien no se logro Eliminar.");
                } else {
                  alert("Error al eliminar la fotografía.");
                }
              }
            })
            .catch((error) => {
              console.log("Error :-(" + error);
            });
        }
      });
    },
    varificandoSelecionCapacitacion() {
      var imagen_seleccion = document.getElementById(
        "input_file_capacitacion",
      ).value;
      if (imagen_seleccion != null) {
        this.existeImagenSeleccionadaCapacitacion = true;
      }
    },
    varificandoSelecionSeguimiento() {
      var imagen_seleccion = document.getElementById(
        "input_file_seguimiento",
      ).value;
      if (imagen_seleccion != null) {
        this.existeImagenSeleccionada = true;
      }
    },
    varificandoSelecionDefinicionProyectos() {
      var imagen_seleccion = document.getElementById(
        "input_file_def_proyectos",
      ).value;
      if (imagen_seleccion != null) {
        this.existeDocumentoSeleccionadaDefinicionProyectos = true;
      }
    },
    consultarCantidadFaseXEtapas() {
      axios
        .get("avanceFaseController.php", {
          params: {
            accion: "consultarFases",
          },
        })
        .then((response) => {
          if (!response.data[0] == true) {
            return (
              "No se logro contar la cantidad de fase por etapa" +
              console.log(response.data[0])
            );
          }
          console.log("TotalFasesXetapa", response.data);

          this.cantidadFasesP = response.data[1][0].cantidad;
          this.cantidadFasesD = response.data[1][1].cantidad;
          this.cantidadFasesC = response.data[1][2].cantidad;
          this.cantidadFasesA = response.data[1][3].cantidad;

          this.cantidadFasesMD = response.data[1][4].cantidad;
          this.cantidadFasesMM = response.data[1][5].cantidad;
          this.cantidadFasesMA = response.data[1][6].cantidad;
          this.cantidadFasesMI = response.data[1][7].cantidad;
          this.cantidadFasesMC = response.data[1][8].cantidad;

          this.cantidadFasesG = response.data[1][9].cantidad;
          this.cantidadFasesO = response.data[1][10].cantidad;
          this.cantidadFasesN = response.data[1][11].cantidad;
          this.cantidadFasesH = response.data[1][12].cantidad;
          this.cantidadFasesE = response.data[1][13].cantidad;
          this.cantidadFasesR = response.data[1][14].cantidad;
        })
        .catch((error) => {
          console.log("Error en axios :-(" + error);
        })
        .finally({});
    },
    circulosPDCA() {
      let fases = [];
      if (this.metodologia == "PDCA") {
        fases = [
          { id: "pdcaP", lleva: this.llevaP, falta: this.faltaP },
          { id: "pdcaD", lleva: this.llevaD, falta: this.faltaD },
          { id: "pdcaC", lleva: this.llevaC, falta: this.faltaC },
          { id: "pdcaA", lleva: this.llevaA, falta: this.faltaA },
        ];
      }
      if (this.metodologia == "DMAIC") {
        fases = [
          { id: "dmaicD", lleva: this.llevaMD, falta: this.faltaMD },
          { id: "dmaicM", lleva: this.llevaMM, falta: this.faltaMM },
          { id: "dmaicA", lleva: this.llevaMA, falta: this.faltaMA },
          { id: "dmaicI", lleva: this.llevaMI, falta: this.faltaMI },
          { id: "dmaicC", lleva: this.llevaMC, falta: this.faltaMC },
        ];
      }
      if (this.metodologia == "GONHER") {
        fases = [
          { id: "gonherG", lleva: this.llevaG, falta: this.faltaG },
          { id: "gonherO", lleva: this.llevaO, falta: this.faltaO },
          { id: "gonherN", lleva: this.llevaN, falta: this.faltaN },
          { id: "gonherH", lleva: this.llevaH, falta: this.faltaH },
          { id: "gonherE", lleva: this.llevaE, falta: this.faltaE },
          { id: "gonherR", lleva: this.llevaR, falta: this.faltaR },
        ];
      }

      fases.forEach((fase) => {
        const ctx = document.getElementById(fase.id);
        if (!ctx) {
          console.error(`No se obtuvo elemento ${fase.id}.`);
          return;
        }

        // destruir gráfico existente
        let existingChart = Chart.getChart(ctx);
        if (existingChart) {
          existingChart.destroy();
        }

        const data = {
          labels: [],
          datasets: [
            {
              label: [],
              data: [fase.lleva, fase.falta],
              backgroundColor: ["rgb(26, 193, 54)", "rgb(255, 255, 255)"],
              borderColor: ["rgb(26, 193, 54)"],
              borderWidth: 1,
              hoverOffset: 4,
            },
          ],
        };

        new Chart(ctx, {
          type: "doughnut",
          data: data,
          options: {
            plugins: {},
            layout: {
              padding: {
                bottom: 10,
              },
            },
          },
        });
      });
    },
    resetearAvanceProyecto() {
      this.seguimiento_completado = 0;

      // PDCA
      this.sumaFasesP = 0;
      this.sumaFasesD = 0;
      this.sumaFasesC = 0;
      this.sumaFasesA = 0;
      this.llevaP = 0;
      this.llevaD = 0;
      this.llevaC = 0;
      this.llevaA = 0;
      this.faltaP = 100;
      this.faltaD = 100;
      this.faltaC = 100;
      this.faltaA = 100;

      // DMAIC
      this.sumaFasesMD = 0;
      this.sumaFasesMM = 0;
      this.sumaFasesMA = 0;
      this.sumaFasesMI = 0;
      this.sumaFasesMC = 0;
      this.llevaMD = 0;
      this.llevaMM = 0;
      this.llevaMA = 0;
      this.llevaMI = 0;
      this.llevaMC = 0;
      this.faltaMD = 100;
      this.faltaMM = 100;
      this.faltaMA = 100;
      this.faltaMI = 100;
      this.faltaMC = 100;

      // GONHER
      this.sumaFasesG = 0;
      this.sumaFasesO = 0;
      this.sumaFasesN = 0;
      this.sumaFasesH = 0;
      this.sumaFasesE = 0;
      this.sumaFasesR = 0;
      this.llevaG = 0;
      this.llevaO = 0;
      this.llevaN = 0;
      this.llevaH = 0;
      this.llevaE = 0;
      this.llevaR = 0;
      this.faltaG = 100;
      this.faltaO = 100;
      this.faltaN = 100;
      this.faltaH = 100;
      this.faltaE = 100;
      this.faltaR = 100;
    },
    porcetajeTotal() {
      if (!this.seguimiento_session || this.seguimiento_session.length === 0) {
        this.seguimiento_completado = 0;

        return "0%";
      }

      let porcentaje = 0;
      switch (this.metodologia) {
        case "PDCA":
          porcentaje =
            (this.llevaP + this.llevaD + this.llevaC + this.llevaA) / 4;
          break;
        case "DMAIC":
          porcentaje =
            (this.llevaMD +
              this.llevaMM +
              this.llevaMA +
              this.llevaMI +
              this.llevaMC) /
            5;
          break;
        case "GONHER":
          porcentaje =
            (this.llevaG +
              this.llevaO +
              this.llevaN +
              this.llevaH +
              this.llevaE +
              this.llevaR) /
            6;
          break;
      }
      porcentaje = porcentaje.toFixed(2);
      this.seguimiento_completado = porcentaje;
      return porcentaje > 0 ? porcentaje + "%" : "0%";
    },
    tomarDiaActual() {
      var fechaActual = new Date();
      var dia = fechaActual.getDate().toString().padStart(2, "0");
      var mes = (fechaActual.getMonth() + 1).toString().padStart(2, "0"); // Se suma 1 porque los meses van de 0 a 11
      var año = fechaActual.getFullYear();
      var fechaFormateada = año + "-" + mes + "-" + dia;
      this.fecha_session = fechaFormateada;

      // if (this.select_session_equipo != "") {
      //   this.buscarDocumentos("Presentacion");
      // }

      /*setTimeout(() => {
        this.circulosPDCA()
      }, 300)*/
    },
    modalBajaColaborador() {
      if (this.checkIntegrantes.length <= 0) {
        Swal.fire(
          "¡Selecciona primero!",
          "Favor de seleccionar un colaborador",
          "info",
        );
      } else if (this.checkIntegrantes.length > 1) {
        Swal.fire(
          "Un solo colaborador",
          "Favor de seleccionar solamente un colaborador",
          "info",
        );
      } else {
        this.myModal = new bootstrap.Modal(
          document.getElementById("modal_baja_colaborador"),
        );
        this.myModal.show();
      }
    },
    bajaColaborador() {
      axios
        .put("colaboradorController.php", {
          accion: "Dar de baja",
          idColaborador: this.ids[0],
        })
        .then((response) => {
          if (response.data == true) {
            console.log("yeii");
            this.myModal.hide();
            Swal.fire(
              "¡Operación exitosa!",
              "El colaborador fue dado de baja.",
              "success",
            ); // success | error | warning | info | question
          }
        })
        .catch((error) => {
          console.log("Axios Erro :-(" + error);
        });
    },
    modalAltaColaborador() {
      this.myModal = new bootstrap.Modal(
        document.getElementById("modal_alta_colaborador"),
      );
      this.myModal.show();
    },
    guardarNuevoColaborador() {
      if (
        this.nombre_colaborador == "" ||
        this.nomina_colaborador == "" ||
        this.planta_colaborador == ""
      ) {
        return alert("Todos los campos son requeridos");
      }
      axios
        .post("colaboradorController.php", {
          nombre: this.nombre_colaborador,
          nomina: this.nomina_colaborador,
          planta: this.planta_colaborador,
        })
        .then((response) => {
          if (response.data == true) {
            this.nombre_colaborador = "";
            this.nomina_colaborador = "";
            this.planta_colaborador = "";
            this.myModal.hide();
            this.consultarColaboradores();
          } else if (response.data == "Existe") {
            alert("Ya existe ese registro");
          } else {
            console.log("Error en inserción", response.data);
          }
        })
        .catch((error) => {
          console.log("Erro en axios" + error);
        });
    },
    todasMayusculas() {
      var texto = document.getElementById("nombre_colaborador").value;
      this.nombre_colaborador = texto.toUpperCase();
    },
    consultarEADXID() {
      this.resetearAvanceProyecto();
      this.seguimiento_session = [];
      this.editando_nombre_proyecto_sesion = false;
      this.bloquear_nombre_proyecto = false;
      this.actualizar_session = false;
      this.select_etapa = "";
      this.fases_etapa = [];
      this.fases_seleccionadas = [];

      if (this.select_session_equipo != "") {
        var id = this.select_session_equipo.split("<->")[0];
        this.planta_ead = this.select_session_equipo.split("<->")[2];
        this.area_ead = this.select_session_equipo.split("<->")[3];
        axios
          .post("crud_ead.php", {
            accion: "consutarEAD",
            id_ead: id,
          })
          .then((response) => {
            console.log("Respuesta de EAD:", response.data);
            this.tipo_equipo = response.data[5];
            if (response.data[0][0] != true && response.data[0][1] != true) {
              return console.log(response.data);
            } else {
              //si en gestion de sesiones se recupera informacion hay datos entonces.
              if (
                response.data[6] == "DMAIC" ||
                response.data[6] == "PDCA" ||
                response.data[6] == "GONHER"
              ) {
                this.existenDatosSesion = true;
              } else {
                this.existenDatosSesion = false;
              }

              //Tipo de equipo, si detecata EAD en automatico es metodologia PDCA, de lo contrario es un equipo consultor, y checa que metodologia es.
              //el tipo de metodologia no es necesario si detecta que el tipo de quipo es un EAD.
              if (response.data[5] == "EAD") {
                this.metodologia = "PDCA"; //AQUI
                this.consultarAvanceEtapas();
              } else if (response.data[6] == "DMAIC") {
                this.metodologia = "DMAIC"; //AQUI
                this.consultarAvanceEtapas();
              } else if (response.data[6] == "PDCA") {
                this.metodologia = "PDCA"; //AQUI
                this.consultarAvanceEtapas();
              } else if (response.data[6] == "GONHER") {
                this.metodologia = "GONHER"; //AQUI
                this.consultarAvanceEtapas();
              }

              this.EADIntegrantes = response.data[3];
              this.IDsIntegrantes = response.data[3].map(
                (integrante) => integrante.id,
              );
              this.asistieron = response.data[3].map(
                (integrante) => integrante.id,
              );
              this.consultarSeguimientoSession();
              this.tomarDiaActual();
              this.consultarSeguimientoKPI();
              this.consultarJuntasArranque();

              //Consultas de tabla impactos ambientales
              this.consultarImpactosAmbientalesOTS();
              this.consultarCalculadorafeOTS();
              this.consultarFactoresConversionOTS();
            }
          })
          .catch((error) => {
            console.log("Erro en axios" + error);
          });
      } else {
        this.EADIntegrantes = [];
        this.nombre_proyecto_sesion = "";
        this.metodologia = "";
        this.etapas = [];
        this.existenDatosSesion = false;
      }
    },
    consultarAvanceEtapas() {
      this.etapas = [];
      this.fases_etapa = [];
      this.fases_seleccionadas = [];
      this.select_etapa = "";
      if (this.metodologia != "") {
        axios
          .get("avanceEtapasController.php", {
            params: {
              accion: "Consultar",
              metodologia: this.metodologia,
            },
          })
          .then((response) => {
            console.log("Etapas", response.data);
            if (response.data[0] == true) {
              this.etapas = response.data[1];
              this.tomarDiaActual();
            } else {
              console.log("Error en la consulta");
            }
          })
          .catch({});
      } else {
        console.log(
          "Debe existir una metodologia para localizar las etapas y fases",
        );
      }
    },
    consultarFaseXetapaSeleccionada() {
      this.fases_seleccionadas = [];
      var id = this.select_etapa.split("<->")[0];

      axios
        .get("avanceFaseController.php", {
          params: {
            accion: "ConsultarXIDEtapa",
            id_etapa: id,
          },
        })
        .then((response) => {
          if (response.data[0] != true) {
            return console.log(response.data);
          }
          this.fases_etapa = response.data[1];
          this.select_fase = "";
        })
        .catch((error) => {
          console.log("Error en axios :-(" + error);
        })
        .finally({});
    },
    fasesUtilizadas() {
      //buscado todas las fases ya usadas de esa etapa
      var tamanio = this.seguimiento_session.length;
      var arregloSeguimiento = this.seguimiento_session;
      var fasesUsadas = [];

      var id = this.select_etapa.split("<->")[0];
      for (let i = 0; i < tamanio; i++) {
        if (JSON.parse(arregloSeguimiento[i].etapa)[0] === id) {
          fasesUsadas = fasesUsadas.concat(
            JSON.parse(arregloSeguimiento[i].fase),
          );
        }
      }
      this.fases_usadas = fasesUsadas;
      //this.fases_seleccionadas = fasesUsadas;
    },
    faseUsada(fase) {
      if (this.actualizar_session) {
        return this.faseUsadaEnOtroSeguimiento.includes(fase);
      } else {
        return this.fases_usadas.includes(fase);
      }
    },
    consultarSeguimientoSession() {
      var id_equipo = this.select_session_equipo.split("<->")[0];
      axios
        .get("gestionSesionesController.php", {
          params: {
            accion: "ConsultarSeguimiento",
            id_equipo: id_equipo,
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            let registros = response.data[1];

            registros.forEach((item) => {
              if (item.nombre_proyecto === null) item.nombre_proyecto = "";
              if (item.anio === null) item.anio = "";
              if (item.periodo === null) item.periodo = "";
              if (item.fecha_cierre === null) item.fecha_cierre = "";
            });

            this.seguimiento_session = registros;
            this.resetearAvanceProyecto();

            if (this.seguimiento_session.length > 0) {
              let registroConNombre = this.seguimiento_session.find(
                (item) =>
                  item.nombre_proyecto && item.nombre_proyecto.trim() !== "",
              );

              if (registroConNombre) {
                this.nombre_proyecto_sesion = registroConNombre.nombre_proyecto;
                this.anio_sesion_activa = registroConNombre.anio || null;
                this.periodo_sesion_activa = registroConNombre.periodo || null;
                this.bloquear_nombre_proyecto = true;
              } else {
                this.nombre_proyecto_sesion = "";
                this.anio_sesion_activa = null;
                this.periodo_sesion_activa = null;
                this.bloquear_nombre_proyecto = false;
              }
            } else {
              this.nombre_proyecto_sesion = "";
              this.anio_sesion_activa = null;
              this.periodo_sesion_activa = null;
              this.bloquear_nombre_proyecto = false;
            }

            console.log("Seguimiento", this.seguimiento_session);
            var seguimiento = this.seguimiento_session;
            var suma1 = 0;
            var suma2 = 0;
            var suma3 = 0;
            var suma4 = 0;
            var suma5 = 0;
            var suma6 = 0;
            var suma7 = 0;
            var suma8 = 0;
            var suma9 = 0;
            var suma10 = 0;
            var suma11 = 0;
            var suma12 = 0;
            var suma13 = 0;
            var suma14 = 0;
            var suma15 = 0;

            for (let i = 0; i < seguimiento.length; i++) {
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 1) {
                suma1 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 2) {
                suma2 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 3) {
                suma3 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 4) {
                suma4 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 5) {
                suma5 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 6) {
                suma6 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 7) {
                suma7 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 8) {
                suma8 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 9) {
                suma9 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 10) {
                suma10 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 11) {
                suma11 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 12) {
                suma12 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 13) {
                suma13 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 14) {
                suma14 += JSON.parse(seguimiento[i].fase).length;
              }
              if (parseInt(JSON.parse(seguimiento[i].etapa)[0]) === 15) {
                suma15 += JSON.parse(seguimiento[i].fase).length;
              }
            }

            var valorMaximo = 100;

            if (this.metodologia == "PDCA") {
              this.sumaFasesP = suma1;
              this.sumaFasesD = suma2;
              this.sumaFasesC = suma3;
              this.sumaFasesA = suma4;

              this.llevaP = parseFloat(
                ((100 / this.cantidadFasesP) * this.sumaFasesP).toFixed(2),
              );
              this.llevaD = parseFloat(
                ((100 / this.cantidadFasesD) * this.sumaFasesD).toFixed(2),
              );
              this.llevaC = parseFloat(
                ((100 / this.cantidadFasesC) * this.sumaFasesC).toFixed(2),
              );
              this.llevaA = parseFloat(
                ((100 / this.cantidadFasesA) * this.sumaFasesA).toFixed(2),
              );

              this.faltaP = valorMaximo - this.llevaP;
              this.faltaD = valorMaximo - this.llevaD;
              this.faltaC = valorMaximo - this.llevaC;
              this.faltaA = valorMaximo - this.llevaA;
            } else if (this.metodologia == "DMAIC") {
              this.sumaFasesMD = suma5;
              this.sumaFasesMM = suma6;
              this.sumaFasesMA = suma7;
              this.sumaFasesMI = suma8;
              this.sumaFasesMC = suma9;

              this.llevaMD = parseFloat(
                ((100 / this.cantidadFasesMD) * this.sumaFasesMD).toFixed(2),
              );
              this.llevaMM = parseFloat(
                ((100 / this.cantidadFasesMM) * this.sumaFasesMM).toFixed(2),
              );
              this.llevaMA = parseFloat(
                ((100 / this.cantidadFasesMA) * this.sumaFasesMA).toFixed(2),
              );
              this.llevaMI = parseFloat(
                ((100 / this.cantidadFasesMI) * this.sumaFasesMI).toFixed(2),
              );
              this.llevaMC = parseFloat(
                ((100 / this.cantidadFasesMC) * this.sumaFasesMC).toFixed(2),
              );

              this.faltaMD = valorMaximo - this.llevaMD;
              this.faltaMM = valorMaximo - this.llevaMM;
              this.faltaMA = valorMaximo - this.llevaMA;
              this.faltaMI = valorMaximo - this.llevaMI;
              this.faltaMC = valorMaximo - this.llevaMC;
            } else if (this.metodologia == "GONHER") {
              this.sumaFasesG = suma10;
              this.sumaFasesO = suma11;
              this.sumaFasesN = suma12;
              this.sumaFasesH = suma13;
              this.sumaFasesE = suma14;
              this.sumaFasesR = suma15;

              this.llevaG = parseFloat(
                ((100 / this.cantidadFasesG) * this.sumaFasesG).toFixed(2),
              );
              this.llevaO = parseFloat(
                ((100 / this.cantidadFasesO) * this.sumaFasesO).toFixed(2),
              );
              this.llevaN = parseFloat(
                ((100 / this.cantidadFasesN) * this.sumaFasesN).toFixed(2),
              );
              this.llevaH = parseFloat(
                ((100 / this.cantidadFasesH) * this.sumaFasesH).toFixed(2),
              );
              this.llevaE = parseFloat(
                ((100 / this.cantidadFasesE) * this.sumaFasesE).toFixed(2),
              );
              this.llevaR = parseFloat(
                ((100 / this.cantidadFasesR) * this.sumaFasesR).toFixed(2),
              );
              this.faltaG = valorMaximo - this.llevaG;
              this.faltaO = valorMaximo - this.llevaO;
              this.faltaN = valorMaximo - this.llevaN;
              this.faltaH = valorMaximo - this.llevaH;
              this.faltaE = valorMaximo - this.llevaE;
              this.faltaR = valorMaximo - this.llevaR;
            }

            this.circulosPDCA();
            this.fasesUtilizadas();

            if (this.select_session_equipo != "") {
              this.buscarDocumentos("Presentacion");
            }
          } else {
            console.log("Error en la consulta" + response.data[0]);
          }
        })
        .catch((error) => {
          console.log("Error en axios :-( " + error);
        });
    },
    convertirArregloFase(stringFases) {
      var arreglo = JSON.parse(stringFases);
      for (var i = 0; i < arreglo.length; i++) {
        arreglo[i] = arreglo[i].trim();
      }
      return arreglo;
    },

    guardarActualizarSession(accion) {
      if (this.nombre_proyecto_sesion == "") {
        return Swal.fire({
          text: "Agregue el nombre del proyecto",
          icon: "question",
        });
      }

      if (this.select_session_equipo == "") {
        return Swal.fire({
          //title: "Guardado",
          text: "Favor de seleccionar un Equipo",
          icon: "question",
        });
      }
      if (this.select_etapa == "") {
        return Swal.fire({
          //title: "Guardado",
          text: "Seleccione una Etapa",
          icon: "question",
        });
      }
      if (this.fases_seleccionadas.length <= 0) {
        return Swal.fire({
          //title: "Guardado",
          text: "Seleccione minimo una Fase",
          icon: "question",
        });
      }
      if (this.fecha_session == "") {
        return alert("Seleccione Fecha");
      }

      var id_equipo = this.select_session_equipo.split("<->")[0];
      var porcentaje =
        (this.asistieron.length / this.IDsIntegrantes.length) * 100;
      porcentaje = porcentaje.toFixed(2);

      var arregloEtapa = [];
      arregloEtapa[0] = this.select_etapa.split("<->")[0];
      arregloEtapa[1] = this.select_etapa.split("<->")[1];
      axios
        .post("gestionSesionesController.php", {
          accion: accion,
          id_gestion_session: this.id_gestion_session,
          id_equipo: id_equipo,
          nombre_proyecto: this.nombre_proyecto_sesion,
          anio: this.anio_sesion_activa,
          periodo: this.periodo_sesion_activa,
          fecha: this.fecha_session,
          metodologia: this.metodologia,
          etapa: arregloEtapa,
          fases: this.fases_seleccionadas,
          ids_integrantes: this.IDsIntegrantes,
          asistieron: this.asistieron,
          porcentaje: porcentaje,
        })
        .then((response) => {
          if (response.data == true) {
            if (accion == "Guardar") {
              Swal.fire({
                title: "Guardado",
                text: "Registro guardado con éxito",
                icon: "success",
              });
            } else if (accion == "Actualizar") {
              Swal.fire({
                title: "Actualizado",
                text: "Registro Actualizado con éxito",
                icon: "success",
              });
            }

            this.reseteandoDatos();
            this.consultarSeguimientoSession();
          } else {
            alert("Problemas al guardar el Seguimiento");
            console.log("FALLO", response.data);
          }
        })
        .catch({});
    },

    tomandoEtapa(arregloIdEtapa) {
      var arreglo = JSON.parse(arregloIdEtapa); //tomando unicamente etapa
      return arreglo[1];
    },
    actualizarSession(index, id_seguimiento) {
      this.id_gestion_session = id_seguimiento;
      this.actualizar_session = true;
      this.index_session_actualizar = index;
      this.nombre_proyecto_sesion =
        this.seguimiento_session[index].nombre_proyecto;
      console.log(this.seguimiento_session[index]);
      this.asistieron = JSON.parse(this.seguimiento_session[index].asistencia);
      var IdEtapa = [];
      IdEtapa = JSON.parse(this.seguimiento_session[index].etapa);
      var id_etapa = IdEtapa[0];
      var etapa = IdEtapa[1];
      this.select_etapa = id_etapa + "<->" + etapa;
      console.log(this.asistieron);
      this.consultarFaseXetapaSeleccionada();
      this.fases_seleccionadas = JSON.parse(
        this.seguimiento_session[index].fase,
      );

      var tamanio = this.seguimiento_session.length;
      var arregloSeguimiento = this.seguimiento_session;
      var fasesUsadas = [];

      var id = this.select_etapa.split("<->")[0];
      for (let i = 0; i < tamanio; i++) {
        if (JSON.parse(arregloSeguimiento[i].etapa)[0] === id) {
          fasesUsadas = fasesUsadas.concat(
            JSON.parse(arregloSeguimiento[i].fase),
          );
        }
      }
      var usadas = fasesUsadas;
      var seleccionadas = this.fases_seleccionadas;
      // Filtrar this.fases_seleccionadas eliminando los elementos que están presentes en this.fases_usadas

      const fases_seleccionadas_sin_coincidencias = usadas.filter(
        (fase) => !seleccionadas.includes(fase),
      );
      this.faseUsadaEnOtroSeguimiento = fases_seleccionadas_sin_coincidencias;
    },
    reseteandoDatos() {
      this.editando_nombre_proyecto_sesion = false;
      this.actualizar_session = false;
      this.bloquear_nombre_proyecto = false;
      this.index_session_actualizar = "";
      this.nombre_proyecto_sesion = "";
      this.anio_sesion_activa = null;
      this.periodo_sesion_activa = null;
      this.select_etapa = "";
      this.fases_seleccionadas = [];
      this.fases_etapa = [];
      this.tomarDiaActual();
      this.asistieron = this.EADIntegrantes.map((integrante) => integrante.id);
    },
    consultarCompromisos() {
      this.compromiso = "";
      this.fecha_compromiso = "";
      this.actualizar_compromiso = false;
      this.agregar_compromiso = false;

      var id_equipo = this.select_session_equipo.split("<->")[0];
      axios
        .get("compromisosController.php", {
          params: {
            accion: "Consultar",
            id_equipo: id_equipo,
          },
        })
        .then((response) => {
          console.log("Compromisos", response.data);
          if (response.data[0] == true && response.data[2] == true) {
            this.compromisos = response.data[1];
          } else {
            console.log("Error en la consulta" + response.data);
          }
        })
        .catch({});
    },
    agregarCompromiso() {
      this.agregar_compromiso = true;
      this.compromiso = "";
      this.fecha_compromiso = "";
      this.responsable_compromiso = "";
      ((this.input_actualizar = ""), (this.actualizar_compromiso = false));
    },
    cancelarCompromiso() {
      this.compromiso = "";
      this.fecha_compromiso = "";
      this.responsable_compromiso = "";
      this.agregar_compromiso = false;
    },

    guardarCompromiso() {
      if (
        this.compromiso == "" ||
        this.responsable_compromiso == "" ||
        this.fecha_compromiso == ""
      ) {
        return alert("Todos los campos de compromiso son requeridos.");
      }
      var id_equipo = this.select_session_equipo.split("<->")[0];
      axios
        .post("compromisosController.php", {
          id_equipo: id_equipo,
          compromiso: this.compromiso,
          responsable: this.responsable_compromiso,
          fecha: this.fecha_compromiso,
        })
        .then((response) => {
          if (response.data == true) {
            alert("Compromiso Guardado con Éxito.");
            this.compromiso = "";
            this.fecha_compromiso = "";
            this.consultarCompromisos();
          } else {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios:" + error);
        });
    },
    actualizandoCompromiso(id_compromiso) {
      if (
        this.compromiso == "" ||
        this.responsable_compromiso == "" ||
        this.fecha_compromiso == ""
      ) {
        return alert("Todos los campos de compromiso son requeridos.");
      }
      axios
        .put("compromisosController.php", {
          accion: "Actualizar Compromiso",
          id_compromiso: id_compromiso,
          compromiso: this.compromiso,
          responsable: this.responsable_compromiso,
          fecha: this.fecha_compromiso,
        })
        .then((response) => {
          console.log("Compromisos", response.data);
          if (response.data == true) {
            alert("Compromiso Actualizado con Éxito.");
            this.compromiso = "";
            this.fecha_compromiso = "";
            this.actualizar_compromiso = false;
            this.consultarCompromisos();
          } else {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios:" + error);
        });
    },
    actualizarPorcentajeCompromiso(compromiso_id) {
      var porcentaje = document.getElementById(
        "selectPorcentaje" + compromiso_id,
      ).value;
      axios
        .put("compromisosController.php", {
          accion: "Actualizar Porcentaje",
          compromiso_id: compromiso_id,
          porcentaje: porcentaje,
        })
        .then((response) => {
          //console.log(response.data)
          if (response.data == true) {
            alert("Porcentaje actualizado con Éxito.");
            this.compromiso = "";
            this.fecha_compromiso = "";
            this.actualizar_compromiso = false;
            this.consultarCompromisos();
          } else {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios:" + error);
        });
    },
    actualizarCompromiso(index) {
      this.actualizar_compromiso = true;
      this.agregar_compromiso = false;
      this.input_actualizar = index;
      this.compromiso = this.compromisos[index - 1].compromiso;
      this.responsable_compromiso = this.compromisos[index - 1].id_responsable;
      this.fecha_compromiso = this.compromisos[index - 1].fecha;
    },
    cancelarActualizarCompromiso() {
      this.compromiso = "";
      this.fecha_compromiso = "";
      this.actualizar_compromiso = false;
    },
    cambiarformato(fecha) {
      var apart = fecha.split("-");
      return apart[2] + "/" + apart[1] + "/" + apart[0];
    },
    eliminarCompromiso(id_compromiso) {
      Swal.fire({
        //title: "Desea eliminar el registro?",
        html: "<label>Esta seguro de eliminar este compromiso</label>",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, Eliminar!",
      }).then((result) => {
        if (result.isConfirmed) {
          axios
            .delete("compromisosController.php", {
              params: {
                id_compromiso: id_compromiso,
              },
            })
            .then((response) => {
              if (response.data == true) {
                Swal.fire({
                  title: "Eliminado",
                  text: "Se elimino con éxito",
                  icon: "success",
                });
                this.consultarCompromisos();
              } else {
                console.log("No se logro eliminar" + response.data);
                Swal.fire({
                  title: "Mensaje",
                  text: "No se logro eliminar",
                  icon: "warning",
                });
              }
            })
            .catch((err) => {
              console.log("Error en axios: " + err);
            });
        }
      });
    },

    eliminarGestionSession(id_session) {
      Swal.fire({
        //title: "Desea eliminar el registro?",
        text: "Esta seguro de eliminar este registro!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, Eliminar!",
      }).then((result) => {
        if (result.isConfirmed) {
          //console.log(id_session)
          axios
            .delete("gestionSesionesController.php", {
              params: {
                id_session: id_session,
              },
            })
            .then((response) => {
              if (response.data == true) {
                Swal.fire({
                  //title: "Eliminado!",
                  text: "Registro Eliminado.",
                  icon: "success",
                });
                this.consultarSeguimientoSession();
              } else {
                alert("Problemas al Eliminar");
                console.log("Problema al eliminar", response.data);
              }
            })
            .catch((error) => {
              console.log("Error en axios" + error);
            });
        }
      });
    },

    abriModalKPI() {
      this.actualizar_kpi = "";
      this.myModal = new bootstrap.Modal(document.getElementById("modalKPI"));
      this.myModal.show();
      this.semanasAnio();
      this.consultarPilares();
      this.consultarTodosImpactosProyectosEAD(); //me ayuda a poder tener todas las emisiones y aspecctos existentes
    },
    abriModalGraficaFullKPI() {
      this.myModal = new bootstrap.Modal(
        document.getElementById("modalGraficaKPI"),
      );
      this.myModal.show();
      this.graficaKPI("canvaKPIFull");
    },
    tomarAnioActual() {
      var time = new Date();
      var year = time.getFullYear();
      this.anio_kpi = year;
    },
    semanasAnio() {
      const date = new Date(this.anio_kpi, 0, 1);
      const day = date.getDay();
      const daysInYear =
        365 +
        (this.anio_kpi % 4 === 0 ? 1 : 0) +
        (this.anio_kpi % 100 === 0 ? 0 : 1) +
        (this.anio_kpi % 400 === 0 ? 1 : 0);
      this.semanas_anio = Math.ceil((daysInYear - day + 4) / 7);
    },
    convertirDecimal(variable) {
      console.log("llego: ", variable);
      var valor = this[variable];
      if (typeof valor === "string") {
        valor = valor.replace(/[^0-9.]/g, "");
      } else {
        valor = valor.toString();
      }
      console.log("remplazo: ", valor);
      valor = this.formatoNumero(valor);
      console.log("despues del formato: ", valor);
      this[variable] = valor;
    },
    formatoNumero(value) {
      // ejemplo de formato 1,300.00
      const options2 = {
        style: "decimal",
        currency: "USD",
        minimumFractionDigits: 2,
        maximumFractionDigits: 4,
      }; //si no existe nada despues del decinal .00 y si existe maximo 4 ejemplo .1753
      const numberFormat2 = new Intl.NumberFormat("en-US", options2);
      // Obtener el valor actual del campo y eliminar caracteres no deseados
      const formattedValue = numberFormat2.format(value);
      return formattedValue;
    },
    alertaSweet(titulo, texto, icono) {
      Swal.fire({
        title: titulo,
        text: texto,
        icon: icono,
      }); //success,warning,danger
    },
    graficaKPI(idCanva) {
      console.log("grafica KPI");
      const canvas = document.getElementById(idCanva);

      if (!canvas) {
        console.error("No se pudo obtener la referencia al elemento canvas.");
        return;
      }

      // Destruye el gráfico existente si ya existe
      let existingChart = Chart.getChart(canvas);
      if (existingChart) {
        existingChart.destroy();
      }
      var datosGraficaLength = this.datosGrafica.length; //tamanio
      var datosGraficaElementos = this.datosGrafica; //arreglo de datos

      new Chart(canvas, {
        type: "bar",
        data: {
          labels: this.leyedasGafica,
          datasets: [
            {
              label: "",
              data: this.datosGrafica,
              backgroundColor: this.datosGrafica.map((valor, index) => {
                if (index == 0) {
                  return "red"; //Línea Base
                }
                if (index == 1) {
                  return "#d8aa0a"; //Entitlement
                }
                if (index == 2) {
                  return "#6bb92e"; //Meta Calculada
                }
                if (index == 3) {
                  return "green"; //Meta Retadora
                }
                if (index >= 4) {
                  let color = "black";

                  if (this.tGrafica == "Incremento") {
                    if (valor >= this.datosGrafica[3]) {
                      color = "green"; //Meta Retadora
                    } else if (valor >= this.datosGrafica[2]) {
                      color = "#6bb92e"; //Meta Calculada
                    } else if (
                      valor >= this.datosGrafica[2] &&
                      valor < this.datosGrafica[3]
                    ) {
                      color = "#6bb92e"; //Meta Calculada
                    } else if (
                      valor >= this.datosGrafica[1] &&
                      valor < this.datosGrafica[3]
                    ) {
                      color = "#d8aa0a"; //Entitlement
                    } else if (valor < this.datosGrafica[3]) {
                      color = "red";
                    }
                  } else {
                    if (valor <= this.datosGrafica[3]) {
                      color = "green";
                    } else if (
                      valor >= this.datosGrafica[0] ||
                      (valor > this.datosGrafica[1] &&
                        valor > this.datosGrafica[2] &&
                        valor > this.datosGrafica[3])
                    ) {
                      color = "red";
                      console.log("condicion 1");
                    } /*else if(valor>=this.datosGrafica[2] && valor<this.datosGrafica[0]){
                              color = '#6bb92e';
                              console.log("condicion 1")
                            }*/ else if (
                      valor > this.datosGrafica[3] &&
                      valor <= this.datosGrafica[2]
                    ) {
                      color = "#6bb92e";
                      console.log("condicion 3");
                    } else if (
                      valor <= this.datosGrafica[1] &&
                      valor > this.datosGrafica[3]
                    ) {
                      color = "#d8aa0a";
                      console.log("condicion 2");
                    } /*else if(valor>=this.datosGrafica[1] && valor<this.datosGrafica[0]){
                              color = '#d8aa0a';
                              console.log("condicion 3")
                            }*/ else if (
                      valor > this.datosGrafica[2] &&
                      valor <= this.datosGrafica[2]
                    ) {
                      color = "#6bb92e";
                      console.log("condicion 4");
                    } /*else if(valor>this.datosGrafica[2] && this.datosGrafica[2]<valor){
                              color = '#6bb92e';
                              console.log("condicion 7")
                            }*/
                  }
                  return color;
                }
              }),
              borderWidth: 1,
            },
          ],
        },
        options: {
          plugins: {
            legend: {
              //legend es para eliminar el boton que oculta y aparece las barras
              display: false,
            },
            title: {
              display: true,
              text: this.nombre_indicador,
              font: {
                size: 20,
              },
              padding: {
                //top: 20,
                bottom: 50,
              },
            },
          },
          tooltips: {
            enabled: true,
          },
          scales: {
            x2: {
              display: false,
              //position: ,
              labels: this.datosGrafica.map(
                (value) =>
                  this.formatoNumero(value) + " " + this.tipo_unidad + "",
              ),
              ticks: {
                font: {
                  size: 20,
                },
                display: true,
                beginAtZero: true,
                color: this.datosGrafica.map((label, index) => {
                  switch (index) {
                    case 0:
                      return "red";
                    case 1:
                      return "#d8aa0a";
                    case 2:
                      return "#6bb92e";
                    case 3:
                      return "green";
                    default:
                      return "black";
                  }
                }),
              },
              grid: {
                display: false,
              },
            },
            x: {
              display: true,
              position: "bottom", //inferior
              ticks: {
                display: true,
                beginAtZero: true,
                font: {
                  size: 20,
                },
              },
            },
          },
          animation: {
            duration: 0,
          },
        },
        plugins: [
          {
            afterDatasetsDraw: (chart) => {
              datosGraficaElementos.forEach((data, index) => {
                chart.ctx.fillStyle = "black";
                chart.ctx.font = "20px Arial";
                chart.ctx.textAlign = "center";
                chart.ctx.textBaseline = "top";
                chart.ctx.fillText(
                  this.formatoNumero(data),
                  chart.getDatasetMeta(0).data[index].x,
                  chart.getDatasetMeta(0).data[index].y - 40,
                );
                chart.ctx.fillText(
                  this.tipo_unidad,
                  chart.getDatasetMeta(0).data[index].x,
                  chart.getDatasetMeta(0).data[index].y - 20,
                );
              });
            },
          },
        ],
      });
    },
    consultarSeguimientoKPI() {
      axios
        .get("seguimientoKpiController.php", {
          params: {
            id_equipo: this.select_session_equipo.split("<->")[0],
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            console.log("HOLLA", response.data);
            let extrajePilares = response.data[2].map((pilar) => pilar.nombre);
            console.log("extrajePilares", extrajePilares);
            this.extrajeIDSPilares = response.data[2].map((pilar) => pilar.id);
            console.log("extrajeIDSPilares", this.extrajeIDSPilares);
            this.pilaresGuardadosString = extrajePilares
              .map((nombre) => `• ${nombre}`)
              .join(" ");
            console.log("PILARESGUARDADOS", this.pilaresGuardadosString);

            this.pilarSeleccionado = [];
            this.objetivoSeleccionado = [];
            this.seguimientoKPIs = response.data[1];
            if (this.seguimientoKPIs.length > 0) {
              //datos para la grafica
              this.nombre_indicador = this.seguimientoKPIs[0].nombre_indicador;
              this.tGrafica = this.seguimientoKPIs[0].tipo;
              this.tipo_unidad = this.seguimientoKPIs[0].unidad;
              this.datoGrafica_LineaBase = this.seguimientoKPIs[0].linea_base;
              this.datoGrafica_Entitlement =
                this.seguimientoKPIs[0].entitlement;
              this.datoGrafica_MetaCalculada =
                this.seguimientoKPIs[0].meta_calculada;
              this.datoGrafica_MetaRetadora =
                this.seguimientoKPIs[0].meta_retadora;
              this.datoGrafica_semana = this.seguimientoKPIs[0].semana;

              if (this.seguimientoKPIs[0] && this.seguimientoKPIs[0].pilares) {
                try {
                  this.pilarSeleccionado = JSON.parse(
                    this.seguimientoKPIs[0].pilares,
                  );
                } catch (error) {
                  console.log("No hay pilares seleccionados");
                }
              }

              if (
                this.seguimientoKPIs[0] &&
                this.seguimientoKPIs[0].objetivos
              ) {
                try {
                  this.objetivoSeleccionado = JSON.parse(
                    this.seguimientoKPIs[0].objetivos,
                  );
                } catch (error) {
                  console.log("No hay objetivos seleccionados");
                }
              }
              //this.pilarSeleccionado = JSON.parse(this.seguimientoKPIs[0].pilares);
              //this.objetivoSeleccionado = JSON.parse(this.seguimientoKPIs[0].objetivos);

              //this.datoGrafica_dato= this.seguimientoKPIs[0].dato_semanal
              //datos para el formulario
              this.linea_base = this.formatoNumero(
                this.seguimientoKPIs[0].linea_base,
              );
              this.entitlement = this.formatoNumero(
                this.seguimientoKPIs[0].entitlement,
              );
              this.meta_calculada = this.formatoNumero(
                this.seguimientoKPIs[0].meta_calculada,
              );
              this.meta_retadora = this.formatoNumero(
                this.seguimientoKPIs[0].meta_retadora,
              );
              var meses_semanas = [];
              var datos_meses_semanas = [];
              var datosKPIS = this.seguimientoKPIs;

              for (let i = 0; i < datosKPIS.length; i++) {
                if (datosKPIS[i].mes_cierre !== "") {
                  if (
                    i === datosKPIS.length - 1 ||
                    datosKPIS[i].mes_cierre !== datosKPIS[i + 1].mes_cierre
                  ) {
                    meses_semanas.push("Mes " + datosKPIS[i].mes_cierre);
                    datos_meses_semanas.push(datosKPIS[i].dato_semanal);
                  }
                } else {
                  meses_semanas.push("Semana " + datosKPIS[i].semana);

                  datos_meses_semanas.push(datosKPIS[i].dato_semanal);
                }
              }
              console.log(meses_semanas);
              console.log(datos_meses_semanas);
              this.leyedasGafica = [
                "Línea Base",
                "Entitlement",
                "Meta Calculada",
                "Meta Retadora",
              ].concat(meses_semanas); //concatenando leyendass
              this.datosGrafica = [
                this.datoGrafica_LineaBase,
                this.datoGrafica_Entitlement,
                this.datoGrafica_MetaCalculada,
                this.datoGrafica_MetaRetadora,
              ].concat(datos_meses_semanas);
              this.graficaKPI("canvaKPI");
            } else {
              this.nombre_indicador = "";
              this.tGrafica = "";
              this.tipo_unidad = "";
              this.linea_base = "";
              this.entitlement = "";
              this.meta_calculada = "";
              this.meta_retadora = "";
              this.datoGrafica_LineaBase = 0;
              this.datoGrafica_Entitlement = 0;
              this.datoGrafica_MetaCalculada = 0;
              this.datoGrafica_MetaRetadora = 0;
              this.datoGrafica_dato = 0;
              this.leyedasGafica = [];
              this.datosGrafica = [];
              this.graficaKPI("canvaKPI");
            }
          } else {
            console.log("Error en consulta", response.data);
          }
          //lo coloco aqui, ya que para poder verificar registro de los impacto del proyecto necesito el nombre del indicador.
          this.consultarImpactoDeProyecto();
        })
        .catch((error) => {
          console.log(error);
        });
    },
    guardarSeguimientoKPI() {
      if (this.nombre_indicador == "" || this.unidad == "") {
        return this.alertaSweet(
          "Nombre y Tipo unidad",
          "Debe de colocar nombre del indicador o tipo de unidad",
          "warning",
        );
      }
      if (this.semana_kpi == "") {
        return this.alertaSweet(
          "Seleccione Semana",
          "Seleccione la semana",
          "warning",
        );
      }
      if (this.checkMes == true && this.mes_cierre == "") {
        return this.alertaSweet(
          "Seleccione Mes",
          "Seleccione el mes de cierre",
          "warning",
        );
      }
      console.log("Semana Dato", this.dato_semanal);
      axios
        .post("seguimientoKpiController.php", {
          id_equipo: this.select_session_equipo.split("<->")[0],
          nombre_indicador: this.nombre_indicador,
          tGrafica: this.tGrafica,
          unidad: this.tipo_unidad,
          linea_base: this.linea_base,
          entitlement: this.entitlement,
          meta_calculada: this.meta_calculada,
          meta_retadora: this.meta_retadora,
          anio_kpi: this.anio_kpi,
          semana_kpi: this.semana_kpi,
          dato_semanal: this.dato_semanal,
          mes_cierre: this.mes_cierre,
        })
        .then((response) => {
          if (response.data == true) {
            this.linea_base = "";
            this.entitlement = "";
            this.meta_calculada = "";
            this.meta_retadora = "";
            this.dato_semanal = "";
            this.mes_cierre = "";
            //this.myModal.hide();
            this.consultarSeguimientoKPI();
            this.checkMes = false;
          } else {
            console.log("Problema al guardar", response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios" + error);
        });
    },
    updateBanderaKpi(input) {
      this.actualizar_kpi = input;
    },
    cancelarKpi() {
      //reasiganción de datos a los input correspondiente
      if (this.actualizar_kpi == "nombre_indicador") {
        this.nombre_indicador = this.seguimientoKPIs[0].nombre_indicador;
      }
      if (this.actualizar_kpi == "unidad") {
        this.tipo_unidad = this.seguimientoKPIs[0].unidad;
      }
      if (this.actualizar_kpi == "linea_base") {
        this.linea_base = this.seguimientoKPIs[0].linea_base;
      }
      if (this.actualizar_kpi == "entitlement") {
        this.entitlement = this.seguimientoKPIs[0].entitlement;
      }
      if (this.actualizar_kpi == "meta_calculada") {
        this.meta_calculada = this.seguimientoKPIs[0].meta_calculada;
      }
      if (this.actualizar_kpi == "meta_retadora") {
        this.meta_retadora = this.seguimientoKPIs[0].meta_retadora;
      }
      this.actualizar_kpi = false;
    },
    asignarDatosKPI(index) {
      this.actualizar_datoKPI = true;
      var arregloKPI = this.seguimientoKPIs.slice().reverse();
      this.idUpdateDatoKPI = arregloKPI[index].id;
      this.anio_kpi = arregloKPI[index].anio;
      this.mes_cierre = arregloKPI[index].mes_cierre;
      this.mes_cierre_anterior = arregloKPI[index].mes_cierre;
      this.dato_semanal = arregloKPI[index].dato_semanal;
      this.semana_kpi = arregloKPI[index].semana;
      console.log(this.idUpdateDatoKPI);
    },
    cancelarDatosKPI() {
      this.idUpdateDatoKPI = "";
      this.actualizar_datoKPI = false;
      this.mes_cierre = "";
      this.semana_kpi = "";
      this.dato_semanal = "";
      this.tomarAnioActual();
    },
    updateKpi() {
      var new_valor = "";
      if (this.actualizar_kpi == "nombre_indicador") {
        if (this.nombre_indicador == "") {
          return "Coloque el nombre del indicador";
        } else {
          new_valor = this.nombre_indicador;
        }
      }
      if (this.actualizar_kpi == "tipo") {
        if (this.tGrafica == "") {
          return "Coloque el nombre del indicador";
        } else {
          new_valor = this.tGrafica;
        }
      }
      if (this.actualizar_kpi == "unidad") {
        if (this.tipo_unidad == "") {
          return "Coloque una unidad";
        } else {
          new_valor = this.tipo_unidad;
        }
      }
      if (this.actualizar_kpi == "linea_base") {
        if (this.linea_base == "") {
          return "Coloque un valor en línea base";
        } else {
          new_valor = this.linea_base;
        }
      }
      if (this.actualizar_kpi == "entitlement") {
        if (this.entitlement == "") {
          return "Coloque un valor en entitlement";
        } else {
          new_valor = this.entitlement;
        }
      }
      if (this.actualizar_kpi == "meta_calculada") {
        if (this.meta_calculada == "") {
          return "Coloque un valor en meta calculada";
        } else {
          new_valor = this.meta_calculada;
        }
      }
      if (this.actualizar_kpi == "meta_retadora") {
        if (this.meta_retadora == "") {
          return "Coloque un valor en meta retadora";
        } else {
          new_valor = this.meta_retadora;
        }
      }
      axios
        .put("seguimientoKpiController.php", {
          accion: "Bases",
          id_equipo: this.select_session_equipo.split("<->")[0],
          actualizar: this.actualizar_kpi,
          nuevo_valor: new_valor,
        })
        .then((response) => {
          console.log("Respuesta updateKpi", response.data);
          if (response.data == true) {
            this.actualizar_kpi = "";
            //this.myModal.hide();
            this.consultarSeguimientoKPI();
          } else {
            console.log("algo salio mal");
          }
        })
        .catch((error) => {
          console.log("Error en axios ", error);
        });
    },
    guardarActualizacionDatoKPI() {
      axios
        .put("seguimientoKpiController.php", {
          accion: "Datos",
          id_equipo: this.select_session_equipo.split("<->")[0],
          id_registro: this.idUpdateDatoKPI,
          anio: this.anio_kpi,
          mes_cierre_anterior: this.mes_cierre_anterior,
          mes_cierre: this.mes_cierre,
          semana: this.semana_kpi,
          dato_semanal: this.dato_semanal,
        })
        .then((response) => {
          console.log(response.data);
          this.consultarSeguimientoKPI();
          this.cancelarDatosKPI(); //reseteo variables
        })
        .catch((error) => {
          console.log("Error en axios ", error);
        });
    },
    eliminarDatoKPI(id, semana, dato) {
      if (
        !confirm(
          "¿Desea eliminar el registro semana " +
            semana +
            " con dato " +
            dato +
            "?",
        )
      ) {
        return true;
      }
      axios
        .delete("seguimientoKpiController.php", {
          params: {
            id_dato: id,
          },
        })
        .then((response) => {
          console.log(response.data);
          if (response.data == true) {
            this.consultarSeguimientoKPI();
            this.cancelarDatosKPI(); //reseteo variables
          } else {
            alert("Algo salio mal al eliminar el registro");
          }
        })
        .catch((error) => {
          console.log("Error en axios", error);
        });
    },
    consultarJuntasArranque() {
      axios
        .get("juntasArranqueController.php", {
          params: {
            id_equipo: this.select_session_equipo.split("<->")[0],
          },
        })
        .then((response) => {
          if (response.data[0]) {
            this.justasArranque = response.data[1];
          }
        })
        .catch((error) => {
          console.log("Error en axios " + error);
        });
    },
    cerrarProyecto() {
      Swal.fire({
        title: "Limpiar y guardar datos?",
        html: "<label>¡Se limpiarán y guardarán los datos, de esta manera podrá iniciar a registrar datos de un nuevo proyecto! <br> - Cargue la presenteción (Puede tardar hasta 7 minutos en subirse por el peso)</label>",
        icon: "info",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, guardar y limpiar!",
      }).then((result) => {
        if (result.isConfirmed) {
          axios
            .put("gestionSesionesController.php", {
              accion: "cerrarProyecto",
              id_equipo: this.select_session_equipo.split("<->")[0],
            })
            .then((response) => {
              console.log("Respuesta Cerrar Proyecto", response);
              if (
                response.data[0] == true &&
                response.data[1] == true &&
                response.data[2] == true &&
                response.data[3] == true
              ) {
                this.consultarEADXID();
                this.consultarCompromisos();
              } else {
                Swal.fire("Algo salio mal al guardar y limpiar!");
              }
            });
          Swal.fire({
            title: "Se limpio correctamente!",
            text: "Ya puede iniciar a registrar los datos del nuevo proyecto",
            icon: "success",
          });
        }
      });
    },

    nuevaFilaEmision() {
      this.emisiones_aspectos_ambientales_proyecto_ead.push({
        id: null,
        diagrama: "",
        tipo: "",
        concepto: "",
        alcance: "",
        cantidad: 0,
        um: "",
        co2: 0,
        referencia: "",
      });
    },
    eliminarImpacto(index) {
      // No permitir eliminar la última fila
      if (this.emisiones_aspectos_ambientales_proyecto_ead.length === 1) {
        Swal.fire({
          icon: "warning",
          title: "No se puede eliminar",
          text: "Debe existir al menos un impacto ambiental.",
          confirmButtonText: "Aceptar",
        });

        return;
      }

      const impacto = this.emisiones_aspectos_ambientales_proyecto_ead[index];
      // Si es un registro nuevo, solamente eliminarlo de Vue
      if (!impacto.id) {
        this.emisiones_aspectos_ambientales_proyecto_ead.splice(index, 1);
        return;
      }
      const id_equipo = this.select_session_equipo?.split("<->")[0];
      if (!id_equipo) {
        Swal.fire({
          icon: "warning",
          title: "Equipo no seleccionado",
          text: "No se pudo identificar el equipo.",
          confirmButtonText: "Aceptar",
        });
        return;
      }

      Swal.fire({
        icon: "warning",
        title: "¿Eliminar impacto?",
        text: "El impacto será eliminado permanentemente.",
        showCancelButton: true,
        confirmButtonText: "Sí, eliminar",
        cancelButtonText: "Cancelar",
        confirmButtonColor: "#d33",
      }).then((result) => {
        if (!result.isConfirmed) {
          return;
        }

        const datos = {
          id: impacto.id,

          id_equipo: id_equipo,

          nombre_indicador: this.nombre_indicador,
        };

        console.log("Datos para eliminar:", datos);

        axios
          .delete("impactosAmbientalesController.php", {
            data: datos,
          })
          .then((response) => {
            console.log("Respuesta DELETE:", response.data);

            if (response.data.status === "success") {
              // Solo quitarlo de Vue si BD confirmó
              this.emisiones_aspectos_ambientales_proyecto_ead.splice(index, 1);

              Swal.fire({
                icon: "success",
                title: "Eliminado",
                text: "El impacto ambiental fue eliminado correctamente.",
                showConfirmButton: false,
                timer: 2000,
              });
            } else {
              Swal.fire({
                icon: "error",
                title: "Error",
                text:
                  response.data.message || "No se pudo eliminar el impacto.",
                confirmButtonText: "Aceptar",
              });
            }
          })
          .catch((error) => {
            console.error("Error al eliminar:", error);

            Swal.fire({
              icon: "error",
              title: "Error de conexión",
              text: "No se pudo eliminar el impacto ambiental.",
              confirmButtonText: "Aceptar",
            });
          });
      });
    },
    consultarTodosImpactosProyectosEAD() {
      axios
        .get("impactosAmbientalesController.php", {
          params: {
            accion: "consultarTodos",
          },
        })
        .then((response) => {
          console.log("Respuesta todos los impactos:", response.data);

          if (response.data.status === "success") {
            // Guardar en el catálogo, NO en la tabla de impactos
            this.catalogoImpactosAmbientalesEAD = response.data.impactos;

            console.log(
              "Catálogo de impactos cargado:",
              this.catalogoImpactosAmbientalesEAD,
            );
          } else {
            Swal.fire({
              icon: "error",
              title: "Error",
              text:
                response.data.message ||
                "No se pudieron consultar los impactos ambientales.",
              confirmButtonText: "Aceptar",
            });
          }
        })
        .catch((error) => {
          console.error("Error al consultar todos los impactos:", error);

          Swal.fire({
            icon: "error",
            title: "Error de conexión",
            text: "Ocurrió un error al consultar los impactos ambientales.",
            confirmButtonText: "Aceptar",
          });
        });
    },
    consultarImpactosAmbientalesOTS() {
      axios
        .get("impactosAmbientalesControllerOTS.php", {
          params: {
            accion: "impactosAmbientalesOTS",
          },
        })
        .then((response) => {
          console.log("response.data:", response.data);
          console.log("response.data.status:", response.data.status);
          console.log("typeof:", typeof response.data);

          if (response.data.status == "success") {
            this.catalogoImpactosAmbientalesOTSCompleto =
              response.data.impactos;

            this.catalogoImpactosAmbientalesOTS = response.data.impactos
              .map((item) => {
                const nombre = item.nombre;
                const posicion = nombre.lastIndexOf("(");
                if (posicion !== -1) {
                  return nombre.substring(0, posicion).trim();
                }
                return nombre.trim();
              })
              .filter((nombre) => nombre);

            // ==========================================
            // UNIDADES OTS
            // ==========================================
            this.catalogoUnidadesOTS = response.data.impactos
              .map((item) => item.unidad)
              .filter(
                (unidad) =>
                  unidad !== null && unidad !== undefined && unidad !== "",
              )
              .map((unidad) => String(unidad).trim());

            console.log(
              "Catálogo impactos OTS:",
              this.catalogoImpactosAmbientalesOTS,
            );

            console.log("Catálogo unidades OTS:", this.catalogoUnidadesOTS);
          }
        })
        .catch((error) => {
          console.error("Error al consultar impactos ambientales OTS:", error);
        });
    },
    consultarCalculadorafeOTS() {
      axios
        .get("impactosAmbientalesControllerOTS.php", {
          params: {
            accion: "calculadorafe",
          },
        })
        .then((response) => {
          if (response.data.status === "success") {
            this.calculadoraFeCombustibles = response.data.calcFe;
          } else {
            console.log("Ocurrió un error inesperado");
          }
        })
        .catch((error) => {
          console.log(
            "Error al consultar calculadora fe combustibles energéticos: ",
            error,
          );
        });
    },
    consultarFactoresConversionOTS() {
      axios
        .get("impactosAmbientalesControllerOTS.php", {
          params: {
            accion: "factoresConversion",
          },
        })
        .then((response) => {
          if (response.data.status === "success") {
            this.factoresConversion = response.data.factoresConversion;
          } else {
            console.log("Ocurrió un error inesperado");
          }
        })
        .catch((error) => {
          console.log("Error al consultar factores conversión ots: ", error);
        });
    },

    obtenerOpcionesConceptos() {
      const valores = [];
      this.catalogoImpactosAmbientalesEAD.forEach((item) => {
        const valor = item.concepto;
        if (valor !== null && valor !== undefined && valor !== "") {
          // EAD puede traer varios conceptos separados por coma
          const conceptos = String(valor)
            .split(",")
            .map((concepto) => concepto.trim())
            .filter((concepto) => concepto !== "");

          valores.push(...conceptos);
        }
      });

      if (Array.isArray(this.catalogoImpactosAmbientalesOTS)) {
        this.catalogoImpactosAmbientalesOTS.forEach((valor) => {
          if (valor !== null && valor !== undefined && valor !== "") {
            const texto = String(valor).trim();
            if (texto !== "") {
              valores.push(texto);
            }
          }
        });
      }

      this.calculadoraFeCombustibles.forEach((valor) => {
        if (valor !== null && valor !== undefined && valor !== "") {
          const titulo = String(valor.combustible_energetico ?? "").trim();

          if (titulo !== "") {
            valores.push(titulo);
          }
        }
      });

      // ==========================================
      // ELIMINAR DUPLICADOS
      // ==========================================
      const unicos = new Map();
      valores.forEach((valor) => {
        const texto = String(valor).trim();
        const clave = texto.toLowerCase();
        if (!unicos.has(clave)) {
          unicos.set(clave, texto);
        }
      });
      return Array.from(unicos.values());
    },

    obtenerOpcionesUM() {
      const valores = [];
      // ==========================================
      // UNIDADES DEL CATÁLOGO EAD
      // ==========================================
      this.catalogoImpactosAmbientalesEAD.forEach((item) => {
        const valor = item.um;
        if (valor !== null && valor !== undefined && valor !== "") {
          const texto = String(valor).trim();
          if (texto !== "") {
            valores.push(texto);
          }
        }
      });

      // ==========================================
      // UNIDADES DEL CATÁLOGO OTS
      // ==========================================
      if (Array.isArray(this.catalogoUnidadesOTS)) {
        this.catalogoUnidadesOTS.forEach((unidad) => {
          if (unidad !== null && unidad !== undefined && unidad !== "") {
            const texto = String(unidad).trim();
            if (texto !== "") {
              valores.push(texto);
            }
          }
        });
      }

      // ==========================================
      // ELIMINAR DUPLICADOS
      // ==========================================
      const unicos = new Map();
      valores.forEach((valor) => {
        const texto = String(valor).trim();
        const clave = texto.toLowerCase();
        if (!unicos.has(clave)) {
          unicos.set(clave, texto);
        }
      });
      return Array.from(unicos.values());
    },

    obtenerOpcionesCatalogo(campo) {
      const valores = this.catalogoImpactosAmbientalesEAD
        .map((item) => item[campo])
        .filter(
          (valor) => valor !== null && valor !== undefined && valor !== "",
        );
      // Eliminar duplicados sin importar mayúsculas/minúsculas
      const unicos = new Map();
      valores.forEach((valor) => {
        const texto = String(valor).trim();
        const clave = texto.toLowerCase();
        if (!unicos.has(clave)) {
          unicos.set(clave, texto);
        }
      });
      return Array.from(unicos.values());
    },

    consultarImpactoDeProyecto() {
      // Validar nombre del indicador
      if (!this.nombre_indicador?.trim()) {
        console.log("Sin nombre del indicador");
        return;
      }

      // Obtener ID del equipo
      const id_equipo = this.select_session_equipo?.split("<->")[0];
      const indicador = this.nombre_indicador.trim();
      // Validar equipo
      if (!id_equipo) {
        Swal.fire({
          icon: "warning",
          title: "Equipo no seleccionado",
          text: "No se pudo identificar el equipo.",
          confirmButtonText: "Aceptar",
        });

        return;
      }

      const datos = {
        nombre_indicador: indicador,
        id_equipo: id_equipo,
        accion: "consultarImpactosProyectoEAD",
      };

      console.log("Datos para consultar impactos:", datos);

      axios
        .get("impactosAmbientalesController.php", {
          params: datos,
        })
        .then((response) => {
          console.log("Respuesta de consulta:", response.data);

          if (response.data.status === "success") {
            // Recuperar nombre del indicador
            if (response.data.nombre_indicador !== undefined) {
              this.nombre_indicador = response.data.nombre_indicador;
            }

            // Verificar si existen impactos
            if (
              Array.isArray(response.data.impactos) &&
              response.data.impactos.length > 0
            ) {
              // Cargar impactos existentes
              this.emisiones_aspectos_ambientales_proyecto_ead =
                response.data.impactos.map((impacto) => ({
                  // IMPORTANTE:
                  // ID del registro de BD
                  id: impacto.id ?? null,
                  diagrama: impacto.diagrama ?? "",
                  tipo: impacto.tipo ?? "",
                  concepto: impacto.concepto ?? "",
                  alcance: impacto.alcance ?? "",
                  cantidad: impacto.cantidad ?? 0,
                  um: impacto.um ?? "",
                  co2: impacto.co2 ?? 0,
                  referencia: impacto.referencia ?? "",
                }));
              if (response.data.impactos[0].concepto === "N/A") {
                this.aplicarNA = true;
              }
            } else {
              // No existen impactos
              // Crear una fila nueva
              this.emisiones_aspectos_ambientales_proyecto_ead = [
                {
                  id: null,
                  diagrama: "",
                  tipo: "",
                  concepto: "",
                  alcance: "",
                  cantidad: 0,
                  um: "",
                  co2: 0,
                  referencia: "",
                },
              ];
            }
          } else {
            console.error("Error al consultar impactos:", response.data);
            Swal.fire({
              icon: "error",
              title: "Error",
              text:
                response.data.message ||
                "No se pudieron consultar los impactos ambientales.",
              confirmButtonText: "Aceptar",
            });
          }
        })
        .catch((error) => {
          console.error("Error al consultar los impactos:", error);
          Swal.fire({
            icon: "error",
            title: "Error de conexión",
            text: "Ocurrió un error al consultar los impactos ambientales.",
            confirmButtonText: "Aceptar",
          });
        });
    },
    calculartco2(impacto) {
      const conceptoImpacto = impacto.concepto;
      const datos = this.calculadoraFeCombustibles.find(
        (item) => item.combustible_energetico === conceptoImpacto,
      );

      if (impacto.concepto === "Electricidad") {
        const tco2e =
          ((Number(impacto.cantidad) || 0) *
            (Number(datos.factor_emision) || 0)) /
          1000;

        return Number(tco2e.toFixed(6));
      } else {
        let datoConversion;
        if (impacto.concepto === "Gasolina" || impacto.concepto === "Diésel") {
          const buscarValor = this.factoresConversion.find(
            (item) =>
              item.unidad_medida === "GJ" && item.um_poder_calorifico === "MG",
          );

          datoConversion = buscarValor ? buscarValor.valor : 0;
        } else {
          datoConversion = 1000;
        }

        let poderCalorificoConver;
        if (impacto.concepto === "Gas Natural") {
          poderCalorificoConver = (datos.poder_calorifico / 1000000).toFixed(5);
        } else {
          poderCalorificoConver = (
            datos.poder_calorifico /
            1000 /
            158.9873
          ).toFixed(9);
        }

        const co2t_gj = (
          datos.factor_emision_co2_t_mj * datoConversion
        ).toFixed(4);
        const co2_tco2e =
          impacto.cantidad *
          poderCalorificoConver *
          co2t_gj *
          datos.potencial_calentamiento_c02;
        const ch4_tco2eq =
          impacto.cantidad *
          poderCalorificoConver *
          datos.factor_emision_ch4_kg_mj *
          datos.potencial_calentamiento_ch4;
        const n20_tco2eq =
          impacto.cantidad *
          poderCalorificoConver *
          datos.factor_emision_n2o_kg_mj *
          datos.potencial_calentamiento_n2o;
        const tco2e = co2_tco2e + ch4_tco2eq + n20_tco2eq;

        return Number(tco2e.toFixed(6));
      }
    },

    // REGISTRO DE EMISIONES Y ASPECTO AMBIENTAL /////////////////////////////////////////////////
    guardarImpactoDeProyecto() {
      if (this.nombre_indicador?.trim() == "") {
        Swal.fire({
          icon: "warning",
          title: "Sin nombre de indicador?",
          text: "Agregue un nombre al indicador KPI en (Nom. Indicador) y después podría registra los impactos.",
          confirmButtonText: "Aceptar",
        });

        return;
      }

      // Verificar que exista al menos un impacto
      if (
        !Array.isArray(this.emisiones_aspectos_ambientales_proyecto_ead) ||
        this.emisiones_aspectos_ambientales_proyecto_ead.length === 0
      ) {
        Swal.fire({
          icon: "warning",
          title: "Sin impactos",
          text: "Debes agregar al menos un impacto ambiental.",
          confirmButtonText: "Aceptar",
        });

        return;
      }

      // Campos requeridos
      const camposRequeridos = {
        diagrama: "Diagrama",
        tipo: "Tipo",
        concepto: "Concepto",
        alcance: "Alcance",
        cantidad: "Cantidad",
        um: "Unidad de medida",
        co2: "CO2",
        referencia: "Referencia",
      };

      // Validar TODOS los impactos
      for (
        let index = 0;
        index < this.emisiones_aspectos_ambientales_proyecto_ead.length;
        index++
      ) {
        const impacto = this.emisiones_aspectos_ambientales_proyecto_ead[index];

        for (const campo in camposRequeridos) {
          const valor = impacto[campo];
          if (
            valor === null ||
            valor === undefined ||
            (typeof valor === "string" && valor.trim() === "")
          ) {
            Swal.fire({
              icon: "warning",
              title: "Campo requerido",
              text: `El campo "${camposRequeridos[campo]}" es requerido en el impacto #${index + 1}.`,
              confirmButtonText: "Aceptar",
            });
            return;
          }
        }
      }

      // Datos que se enviarán
      const datos = {
        // Datos generales
        nombre_indicador: this.nombre_indicador,
        id_equipo: this.select_session_equipo?.split("<->")[0],
        // Impactos ambientales
        impactos: this.emisiones_aspectos_ambientales_proyecto_ead.map(
          (impacto) => ({
            // ID del impacto
            // Si existe = actualizar
            // Si no existe = insertar
            id: impacto.id ?? null,
            diagrama: impacto.diagrama,
            tipo: impacto.tipo,
            concepto: impacto.concepto,
            alcance: impacto.alcance,
            cantidad: impacto.cantidad,
            um: impacto.um,
            co2: impacto.co2,
            referencia: impacto.referencia,
          }),
        ),
      };
      console.log("Impactos a guardar/actualizar:", datos);
      // Enviar TODOS los impactos en una sola petición
      axios
        .post("impactosAmbientalesController.php", datos)
        .then((response) => {
          console.log("Respuesta del servidor:", response.data);
          if (response.data.status === "success") {
            Swal.fire({
              icon: "success",
              title: "¡Guardado correctamente!",
              text: `${response.data.cantidad} impacto(s) ambiental(es) procesado(s) correctamente.`,
              showConfirmButton: false,
              timer: 3000,
              timerProgressBar: true,
            });
            this.banderaImpactoGuardado = true;
            setTimeout(() => {
              this.banderaImpactoGuardado = false;
            }, 3000);
            this.consultarTodosImpactosProyectosEAD();
          } else {
            console.error("Error en la base de datos:", response.data);
            Swal.fire({
              icon: "error",
              title: "Error",
              text:
                response.data.message ||
                "No se pudieron guardar los impactos ambientales.",
              confirmButtonText: "Aceptar",
            });
          }
        })
        .catch((error) => {
          console.error("Error al guardar los impactos:", error);
          Swal.fire({
            icon: "error",
            title: "Error de conexión",
            text: "Ocurrió un error al intentar guardar los impactos ambientales.",
            confirmButtonText: "Aceptar",
          });
        });
    },

    mostrarAyuda(alcance, index) {
      this.filaAyudaActiva = index;

      const descripciones = {
        1: "Alcance 1: Emisiones directas de GEI provenientes de fuentes que son propiedad o están bajo control de la organización.",
        2: "Alcance 2: Emisiones indirectas asociadas a la generación de electricidad, vapor, calefacción o enfriamiento adquiridos y consumidos por la organización.",
        3: "Alcance 3: Otras emisiones indirectas generadas a lo largo de la cadena de valor de la organización que ocurren fuera de sus límites operacionales.",
      };

      this.textoAyudaAlcance = descripciones[alcance];
      this.alcanceAyudaVisible = true;
    },

    ocultarAyuda() {
      this.filaAyudaActiva = null;
    },

    marcarImpactoNoAplica(impacto) {
      Swal.fire({
        title: "¿Estás seguro?",
        text: "Los campos se marcaran con: (N/A). ¿Deseas continuar?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#f0ad4e",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Sí, marcar como N/A",
        cancelButtonText: "Cancelar",
      }).then((result) => {
        if (result.isConfirmed) {
          impacto.diagrama = "N/A";
          impacto.tipo = "N/A";
          impacto.concepto = "N/A";
          impacto.alcance = 0;
          impacto.um = "N/A";
          impacto.referencia = "N/A";

          this.aplicarNA = true;
        }
      });
    },
    reviertirNoAplica(impacto) {
      impacto.diagrama = "";
      impacto.tipo = "";
      impacto.concepto = "";
      impacto.alcance = "";
      impacto.um = "";
      impacto.referencia = "";
      this.aplicarNA = false;
    },
    validarNA(impacto) {
      console.log("Console: ", impacto.concepto);
      const valor = impacto.concepto?.trim().toUpperCase();
      if (valor === "NA" || valor === "N/A") {
        this.marcarImpactoNoAplica(impacto);
      }
    },

    //////////////////////////////////////////////////////////////////////CAPACITACIONES/////////////////////////////////////////////////
    modalEvFoto(fecha, index, area) {
      if (fecha == "") {
        alert("Favor de seleccionar una fecha antes de subir su documento.");
      } else {
        this.posicion = index;
        this.fecha_ruta = fecha;
        this.areaDocumento = area; /* 
        this.fechaFoto = fecha */
        console.log("Metodo foto");
        this.myModal = new bootstrap.Modal(
          document.getElementById("modalEvFoto"),
        );
        this.myModal.show();
        this.buscarDocumentos("EvidenciaFoto", "", "");
      }
    },

    /* uploadFoto(tipo_archivo){
      console.log("LLEGASTE AL UPLOAD")
      let fileInput = document.getElementById('fileInput');
      console.log("fileInput", fileInput);
      

      let file = fileInput.files[0]; // Obtener el archivo seleccionado
      if (!file) {
          alert("Por favor, selecciona un archivo.");
          return;
      }
      console.log("file", file);
      

      // Validar si el archivo es una imagen PNG, JPG o JPEG
      console.log("TIPO ARCHIVO",file.type)
      const validTypes = ['image/png', 'image/jpeg'];
      if (!validTypes.includes(file.type)) {
          alert("Por favor, selecciona una imagen en formato PNG o JPG.");
          return;
      }

      const formData = new FormData();
      formData.append("file", file);



    }, */
    modalDocumentoCapacitacion(fecha, idCapacitacion = null, area = "") {
      if (fecha == "") {
        alert("Favor de seleccionar una fecha antes de subir su documento.");
        return;
      }

      this.posicion_canti_doc = idCapacitacion;
      this.fecha_ruta = fecha;
      this.areaDocumento = area;

      this.myModal = new bootstrap.Modal(document.getElementById("modal"));

      this.myModal.show();

      this.buscarDocumentos("Capacitacion");
    },
    nuevaCapacitaciones() {
      this.nueva_capacitacion = true;
      this.fecha_capacitacion = "";
      this.nuevos_ingresos = "";
      this.evidencia_capacitacion = "";
      this.capacitacion_impartida = "";
      this.comentarios_capacitacion = "";
      this.cantNewDoc = 0;
      this.cantNewFoto = 0;

      this.fecha_ruta = "";
      this.areaDocumento = "";

      /*this.agregar_compromiso = true;
      this.compromiso = ''
      this.fecha_compromiso = ''
      this.responsable_compromiso = ''
      this.input_actualizar = '',
        this.actualizar_compromiso = false*/
    },

    guardarCapacitacion(accion, id = null) {
      if (accion === "Actualizar") {
        const ingreso = document.getElementById("capacitacionIngreso" + id);

        const fecha = document.getElementById("capacitacionFecha" + id);

        const comentario = document.getElementById(
          "capacitacionComentario" + id,
        );

        if (!ingreso || !fecha || !comentario) {
          console.error("No se encontraron los campos de la capacitación:", id);
          return;
        }

        this.nuevos_ingresos = ingreso.value;
        this.fecha_capacitacion = fecha.value;
        this.comentarios_capacitacion = comentario.value;
      }

      if (
        this.nuevos_ingresos == null ||
        this.nuevos_ingresos.trim() === "" ||
        this.fecha_capacitacion === "" ||
        this.comentarios_capacitacion == null ||
        this.comentarios_capacitacion.trim() === ""
      ) {
        return alert("Todos los campos de capacitación son requeridos.");
      }

      axios
        .post("capacitacionesController.php", {
          id: id,
          accion: accion,
          nuevos_ingresos: this.nuevos_ingresos,
          fecha_capacitacion: this.fecha_capacitacion,
          comentarios_capacitacion: this.comentarios_capacitacion,
        })
        .then((response) => {
          if (response.data == true) {
            Swal.fire({
              title: "¡Guardado!",
              text: "Capacitación guardada con éxito.",
              icon: "success",
            });

            this.comentarios_capacitacion = "";
            this.nuevos_ingresos = "";
            this.fecha_capacitacion = "";
            this.fecha_ruta = "";

            this.nueva_capacitacion = false;
            this.editarCapacitacion = null;

            this.consultarCapacitacion();
          } else {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios:", error);
        });
    },

    consultarCapacitacion() {
      axios
        .get("capacitacionesController.php", {
          params: {
            accion: "Consultar",
          },
        })
        .then((response) => {
          let datos = [];
          if (
            Array.isArray(response.data) &&
            response.data[0] === true &&
            Array.isArray(response.data[1])
          ) {
            datos = response.data[1];
          } else if (Array.isArray(response.data)) {
            datos = response.data;
          } else {
            console.warn(
              "Respuesta inesperada en consultarCapacitacion:",
              response.data,
            );
          }

          this.capacitaciones = datos;

          this.capacitaciones.forEach((cap) => {
            if (cap && cap.id) {
              this.buscarDocumentos(
                "Por Fecha",
                cap.fecha,
                cap.area,
                "llenadoInicial",
                null,
                cap.id,
              );
              this.buscarDocumentos(
                "EvidenciaFoto",
                cap.fecha,
                cap.area,
                "llenadoInicial",
                null,
                cap.id,
              );
            }
          });
        })
        .catch((error) => {
          console.error("Error al consultar capacitaciones:", error);
          this.capacitaciones = [];
        });
    },

    cancelarCapacitacion() {
      this.nueva_capacitacion = false;
    },

    /*actualizarCompromiso()
    cancelarActualizarCompromiso()
    actualizandoCompromiso()
    eliminarCompromiso(*/
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////CREAR COMPETENCIAS/////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    consultarForos() {
      // se activa cuando selecciono una area
      //console.log(this.select_planta_foro+" "+this.select_area_foro)
      axios
        .get("competenciasController.php", {
          params: {
            accion: "Consultar",
          },
        })
        .then((response) => {
          console.log(response.data);
          if (response.data[0] == true) {
            this.foros = response.data[1];
          } else {
            console.log("error en la consulta de foros");
          }
          //this.EADFiltrado = response.data[0];
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    consultarPlantasEADs() {
      //Se activa al seleccionar la opcion de crear competencias
      axios
        .post("crud_ead.php", {
          accion: "consultarPlantasEADs",
        })
        .then((response) => {
          console.log(response.data);
          this.plantasEADs = response.data[4].plantas;
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    cosultarEADxArea() {
      //se activa cuando selecciono una Planta
      this.EADFiltrado = [];
      this.select_area_foro = "";
      axios
        .post("crud_ead.php", {
          accion: "consultarAreasEADs",
          planta: this.select_planta_foro,
        })
        .then((response) => {
          console.log(response.data);
          this.areasEADs = response.data[4].areas;
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    cosultarEADxPlantaxArea() {
      // se activa cuando selecciono una area
      //console.log(this.select_planta_foro+" "+this.select_area_foro)
      if (this.select_planta_foro != "" && this.select_area_foro != "") {
        axios
          .get("competenciasController.php", {
            params: {
              accion: "Filtrar",
              planta: this.select_planta_foro,
              area: this.select_area_foro,
            },
          })
          .then((response) => {
            //console.log(response.data);
            this.EADFiltrado = response.data[0];
          })
          .catch((error) => {
            console.log("Error en axios: " + error);
          });
      }
    },
    consultarEADxPlanta() {
      console.log("foroGlobal", this.foroGlobal);
      console.log("planta", this.select_planta_foro);
      if (this.foroGlobal === "true") {
        axios
          .get("competenciasController.php", {
            params: {
              accion: "EADSxPlanta",
              planta: this.select_planta_foro,
            },
          })
          .then((response) => {
            if (response.data[1] === true) {
              this.EADFiltrado = response.data[0];
              this.ckeckEADForo = [];
            } else {
              console.log("Algo salio mal al consultar sdfsf");
            }
          })
          .catch((error) => {
            console.log("Error en axios: " + error);
          });
      }
    },
    resetearVariablesForo() {
      this.select_planta_foro = "";
      this.select_area_foro = "";
      this.areasEADs = "";
      this.fecha_foro = "";
      this.EADFiltrado = [];
      this.ckeckEADForo = [];
      this.ckeckEvaluadores = [];
    },
    modalEvaluadores(accion) {
      this.accion_evaluador = accion;
      if (accion == "Crear") {
        //limpio el formulario
        this.nombre_evaluador = "";
        this.nomina_evaluador = "";
        this.contrasena_evaluador = "";
        this.correo_evaluador = "";
        this.myModal = new bootstrap.Modal(
          document.getElementById("modal_evaluadores"),
        );
        this.myModal.show();
      }

      if (accion == "Actualizar") {
        console.log(this.ckeckEvaluadores);
        if (this.ckeckEvaluadores.length == 1) {
          this.myModal = new bootstrap.Modal(
            document.getElementById("modal_evaluadores"),
          );
          this.myModal.show();
          var id_evaluador = this.ckeckEvaluadores[0];
          var objetoEncontrado = this.evaluadores.find(function (objeto) {
            //busco el id en el objeto para asigar los datos
            return objeto.id === id_evaluador;
          });
          if (objetoEncontrado) {
            console.log("SE ENCONTRO", objetoEncontrado);
            this.nombre_evaluador = objetoEncontrado.nombre;
            this.nomina_evaluador = objetoEncontrado.nomina;
            this.contrasena_evaluador = objetoEncontrado.contrasena;
            this.correo_evaluador = objetoEncontrado.correo;
          } else {
            alert("Problemas para actulizar al Evaluador");
          }
        } else if (this.ckeckEvaluadores.length > 1) {
          alert("Solo se puedo actulizar 1 evaluador, no varios a la vez.");
        } else {
          alert("Selecciona un evaluador para actulizarlo.");
        }
      }
    },
    consultarEvaludores() {
      axios
        .post("insertar_actualizar_eliminar_evaluador.php", {
          accion: "consultar",
        })
        .then((response) => {
          console.log(response.data);
          this.evaluadores = response.data;
        })
        .catch((error) => {
          console.log("Algo salio mal en Axios: " + error);
        });
    },
    guardarEvaluador(accion) {
      // insertar y guardar
      var id_evaluador;
      console.log("accion", accion);
      if (accion == "actualizar") {
        id_evaluador = parseInt(this.ckeckEvaluadores[0]);
      }
      if (
        this.nombre_evaluador == "" ||
        this.nomina_evaluador == "" ||
        this.contrasena_evaluador == "" ||
        this.correo_evaluador == ""
      ) {
        return alert("No deje campos vacios");
      }
      axios
        .post("insertar_actualizar_eliminar_evaluador.php", {
          nombre: this.nombre_evaluador,
          nomina: this.nomina_evaluador,
          contrasena: this.contrasena_evaluador,
          correo: this.correo_evaluador,
          accion: accion,
          id_evaluador: id_evaluador,
        })
        .then((response) => {
          if (response.data == true) {
            alert("Operación realizada con éxito");
            this.consultarEvaludores();
            this.nombre_evaluador = "";
            this.nomina_evaluador = "";
            this.contrasena_evaluador = "";
            this.correo_evaluador = "";
            this.myModal.hide();
          } else {
            alert("Algo salio mal");
          }
        })
        .catch((error) => {
          console.log("error en axios: " + error);
        });
    },
    eliminarEvaluador() {
      // insertar y guardar
      if (this.ckeckEvaluadores.length == 1) {
        if (!confirm("Seguro que desea eliminar este evaluador?")) {
          return;
        }
        axios
          .post("insertar_actualizar_eliminar_evaluador.php", {
            accion: "eliminar",
            id_evaluador: this.ckeckEvaluadores[0],
          })
          .then((response) => {
            if (response.data == true) {
              alert("Se elimino con éxito");
              this.ckeckEvaluadores = [];
              this.consultarEvaludores();
            } else {
              alert(
                "No se puede eliminar, cuenta con evaluaciones realizadas.",
              );
            }
          })
          .catch((error) => {
            console.log("error en axios: " + error);
          });
      } else if (this.ckeckEvaluadores.length <= 0) {
        alert("Seleccion un Evaluador para eliminar");
      } else if (this.ckeckEvaluadores.length > 1) {
        alert("Solo se puedo eliminar 1 evaluador, no varios a la vez.");
      }
    },
    crearForo() {
      let planta = "";
      let area = "";

      if (this.foroGlobal != "true") {
        //si no es 'true'
        if (!this.nombre_foro) {
          return alert("Agregue el nombre al foro");
        }
        if (!this.select_planta_foro) {
          return alert("Seleccione Planta");
        }
        if (!this.select_area_foro) {
          return alert("Seleccione Área");
        }
        if (!this.fecha_foro) {
          return alert("Seleccione una Fecha");
        }
        if (this.ckeckEADForo.length <= 0) {
          return alert("Seleccione los EAD's");
        }
        if (this.ckeckEvaluadores.length <= 0) {
          return alert("Seleccione Evaluadores");
        }
        if (!this.tipoEvaluacion) {
          return alert("Selecciona un tipo de preguntas/evaluación.");
        }
        planta = this.select_planta_foro;
        area = this.select_area_foro;
      } else {
        if (!this.nombre_foro) {
          return alert("Agregue el nombre al foro");
        }
        if (this.ckeckEADForo.length <= 0) {
          return alert("Seleccione los EAD's");
        }
        if (this.ckeckEvaluadores.length <= 0) {
          return alert("Seleccione Evaluadores");
        }
        if (!this.fecha_foro) {
          return alert("Seleccione una Fecha");
        }
        if (this.select_planta_foro == "") {
          planta = "Multiplanta";
        }
        if (!this.tipoEvaluacion) {
          return alert("Selecciona un tipo de preguntas/evaluación.");
        }
        planta = this.select_planta_foro;
        area = "Multiárea";
      }

      axios
        .post("competenciasController.php", {
          accion: "CrearForo",
          nombre_foro: this.nombre_foro,
          planta: planta,
          area: area,
          fecha: this.fecha_foro,
          ids_ead: this.ckeckEADForo,
          evaluadores: this.ckeckEvaluadores,
          tipoEvaluacion: this.tipoEvaluacion,
        })
        .then((response) => {
          console.log("Crear Foro", response.data);
          if (response.data[0][0] !== true) {
            return alert("Algo salio mal");
          } else if (response.data[0][1] !== true) {
            return alert("Algo salio mal");
          } else if (response.data[0][2] !== true) {
            return alert("Algo salio mal");
          } else {
            this.nombre_foro = "";
            this.select_planta_foro = "";
            this.select_area_foro = "";
            this.fecha_foro = "";
            this.ckeckEADForo = [];
            this.ckeckEvaluadores = [];
            this.EADFiltrado = [];
            this.foroGlobal = "false";
            alert("Foro guardado correctamente.");
            this.consultarForos();
          }
        })
        .catch((error) => {
          console.log("error en axios: CrearForo(): " + error);
        });
    },
    modalForosDetalles(nombre) {
      this.myModal = new bootstrap.Modal(
        document.getElementById("modal_foros_detalles"),
      );
      this.myModal.show();
      this.tituloModal = nombre;
      console.log("Datos, Modal", this.myModal);
      this.verMenu = "No";
    },
    consultarDetallesForo(id) {
      this.id_foro = id;
      return axios
        .get("competenciasController.php", {
          params: {
            accion: "DetallesForo",
            id: id,
          },
        })
        .then((response) => {
          if (response.data) {
            console.log("Consulta Foro", response.data);
            if (response.data[0] == true) {
              this.eadsForo = response.data[1];
              if (response.data[2] == true) {
                this.evaluadoresForo = response.data[3];
                if (response.data[4] == true) {
                  this.calificacionEvaluadorForo = response.data[5];
                  const valoresSuma = this.eadsForo.map((objeto) =>
                    parseFloat(
                      (objeto.suma / this.evaluadoresForo.length).toFixed(2),
                    ),
                  );
                  var suma = 0;
                  for (let i = 0; i < valoresSuma.length; i++) {
                    const element = valoresSuma[i];
                    suma += element;
                  }
                  //console.log(suma)
                  this.promedioCalificaciones = parseFloat(
                    suma.toFixed(3) / this.eadsForo.length,
                  ).toFixed(3);
                  this.editar_nombre_proyecto = ""; //la reseteo despues de la consulta para que el nombre se refleje sin un pequeño salto, si la borras no perjudica en el funcionanmiento
                } else {
                  console.log(
                    "error en la consulta de calificacion por evaluador" +
                      response.data[4],
                  );
                }
              } else {
                console.log(
                  "error en la consulta de evaluadores por foro" +
                    response.data[3],
                );
              }
            } else {
              console.log(
                "Error en la consulta Detalle Foro. Error: ",
                response.data[0],
              );
            }
          }
        })
        .catch((error) => {
          console.log("Error en axios " + error);
        });
    },
    estatusForo(id_foro, nombre_foro, estatus) {
      var nuevoEstatus;
      if (estatus == "Abierto") {
        nuevoEstatus = "Cerrado";
      }
      if (estatus == "Cerrado") {
        nuevoEstatus = "Abierto";
      }
      //if(!confirm("El "+"'"+nombre_foro+"'"+" cambiará al estado: "+nuevoEstatus)){return}
      axios
        .put("foroController.php", {
          id_foro: id_foro,
          nuevoEstatus: nuevoEstatus,
        })
        .then((response) => {
          if (response.data != true) {
            return alert("Algo salio mal");
          } else {
            this.consultarForos();
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    editarNombreProyecto(index) {
      console.log(index);
      this.editar_nombre_proyecto = index;
    },
    guardarNombreProyecto(id_ead_foro, index) {
      var nuevo_nombre = document.getElementById("input" + index).value;
      axios
        .put("competenciasController.php", {
          accion: "",
          id_ead_foro: id_ead_foro,
          nombre_proyecto: nuevo_nombre,
        })
        .then((response) => {
          console.log(response.data);
          if (response.data == true) {
            this.consultarDetallesForo(this.id_foro);
          } else {
            alert("No se guardo el nombre del Proyecto");
          }
        })
        .catch({})
        .finally({});
    },
    /*########################################
            EDITAR UN FORO
      ########################################*/

    /*========== modales y acciones ==========*/

    //ABRE MODAL PARA ACTUALIZAR EL FORO YA CREADO
    async modalForoActualizar(nombre, id) {
      this.datosEvaluadoresCargados = false;
      await this.consultarDetallesForo(id);
      await this.evaluadoreSeleccionados(id);
      this.datosEvaluadoresCargados = true;
      await this.verEvaluadoresConCalificacion();

      this.myModal = new bootstrap.Modal(
        document.getElementById("modal_foros_actualizar"),
      );

      this.myModal.show();
      this.tituloModal = nombre;
      this.verMenu = "No";
    },
    modalForoAgregarEquipoEAD() {
      this.agregarEquipo = true;
    },
    modalForoAddCancelar() {
      this.agregarEquipo = false;
      this.actualizarEquipoEAD = false;
      this.equipoEADSeleccionado = null;
    },
    async modalCambiarEva() {
      await this.consultarDetallesForo(this.id_foro);
      this.evaluadoreSeleccionados(this.id_foro);
    },
    metodoFiltrar(id_foro) {
      return this.eadsForo.filter((e) => e.id_foro == id_foro).length;
    },
    async recargarEvaluadores(id) {
      this.datosEvaluadoresCargados = false;
      await this.consultarDetallesForo(id);
      await this.evaluadoreSeleccionados(id);
      this.datosEvaluadoresCargados = true;
    },
    appendAlert(message, type) {
      this.alert = {
        message,
        type,
      };

      setTimeout(() => {
        this.alert = null;
      }, 3000); // 3000 ms = 3 segundos
    },
    evaluadorTieneCalificacion(idEvaluador) {
      if (!this.datosEvaluadoresCargados) {
        return false;
      }
      return Object.values(this.EvaSelectForoCalificacion)
        .flatMap((foro) => Object.values(foro))
        .some(
          (evaluador) =>
            Number(evaluador.id_evaluador) === Number(idEvaluador) &&
            Number(evaluador.calificacion) > 0,
        );
    },
    cancelarActualizacionEvaluador() {
      console.log("cancelar");
      this.evaluadorACambiar = null;
      this.nuevoEvaluadorCambio = null;
    },
    /*========== consultas ==========*/
    // *Get
    consultarEquiposEnAgregar() {
      console.log("Consultar los equipos para agregar: " + this.id_foro);
      axios
        .get("competenciasController.php", {
          params: {
            accion: "consultarEquiposEADAF",
            id_foro: this.id_foro,
          },
        })
        .then((response) => {
          // console.log(response.data);
          if (response.data[1] == true) {
            this.eadsEquiposAdd = response.data[0];
          } else {
            this.eadsEquiposAdd = [];
            console.log("Ha fallado en cargar los equipos.");
          }
        })
        .catch((error) => {
          alert("Error en axios: " + error);
        });
    },
    async verEvaluadoresConCalificacion() {
      axios
        .get("competenciasController.php", {
          params: {
            accion: "consultaEvaluadoresGenerales",
            idForo: this.id_foro,
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.evaluadorConCalificacion = response.data[1];
            this.EvaluadoresEvaluaron = true;
          } else {
            console.log("No hay evaluadores que hayan calificado");
            this.EvaluadoresEvaluaron = false;
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    actualizarEquipoForo(id) {
      console.log("area: " + this.select_planta_foro);
      this.equipoEADSelectEdit = id;
      this.actualizarEquipoEAD = true;
      axios
        .get("competenciasController.php", {
          params: {
            accion: "consultarEquipo",
            equipoIdForo: this.equipoEADSelectEdit,
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.equipoActual = response.data[1];
            this.equipoEADSeleccionado = Number(this.equipoActual.id);
            this.consultarEquiposEnAgregar();
          } else {
            alert("Error al cargar la información del equipo");
          }
        })
        .catch((error) => {
          alert("Error en axios: " + error);
        });
    },
    async evaluadoreSeleccionados(id) {
      axios
        .get("competenciasController.php", {
          params: {
            accion: "consultarEvaluadores",
            idForo: this.id_foro,
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.EvaSeleccionadosForoC = this.evaluadoresForo.map((e) => e.id);
            this.EvaSelectForoCalificacion = response.data[1];
          } else {
            alert("Hubo un error al momento de cargar los evaluadores.");
          }
        })
        .catch((error) => {
          console.log("Error: " + error);
        });
    },
    // *post
    guardarNuevoEquipoForo() {
      if (this.equipoEADSeleccionado === null) {
        this.appendAlert("Selecciona un equipo.", "warning");
        return;
      }
      axios
        .post("competenciasController.php", {
          accion: "AgregarEquipoForoExistente",
          id_ead: this.equipoEADSeleccionado,
          id_foro: this.id_foro,
        })
        .then((response) => {
          console.log(response.data);
          if (response.data == true) {
            this.appendAlert("Equipo guardado correctamente.", "success");
            this.consultarDetallesForo(this.id_foro);
            this.agregarEquipo = false;
            this.equipoEADSeleccionado = null;
          } else {
            this.appendAlert(
              "Ha ocurrido un error al guardar el equipo.",
              "danger",
            );
            return;
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    eliminarEquipoEADForo(ead_foro_id, id_foro, orden) {
      if (!confirm("¿Esta seguro que desea eliminar el equipo en el foro?"))
        return;

      axios
        .post("competenciasController.php", {
          accion: "eliminarEquipoForo",
          ead_foro_id: ead_foro_id,
          id_foro: id_foro,
          ordenActual: orden,
        })
        .then((response) => {
          if (response.data == true) {
            this.appendAlert("Equipo eliminado correctamente.", "success");
            this.consultarDetallesForo(id_foro);
          } else {
            this.appendAlert("No se ha podido eliminar el equipo.", "danger");
          }
        })
        .catch((error) => {
          alert("Error interno " + error);
        });
    },
    cambiarEvaInForo() {
      const evaluadoresAnteriores = this.evaluadoresForo.map((e) =>
        Number(e.id),
      );
      const evaluadoresNuevos = this.EvaSeleccionadosForoC.map((id) =>
        Number(id),
      );

      const deseleccionados = evaluadoresAnteriores.filter(
        (id) => !evaluadoresNuevos.includes(id),
      );
      const agregados = evaluadoresNuevos.filter(
        (id) => !evaluadoresAnteriores.includes(id),
      );

      if (!deseleccionados.length && !agregados.length) {
        this.appendAlert("No se han realizado cambios.", "warning");
        return;
      }
      if (evaluadoresNuevos.length == "") {
        this.appendAlert("Selecciona mínimo un evaluador.", "warning");
        return;
      }
      axios
        .post("competenciasController.php", {
          accion: "actualizarEvaluadoresForo",
          deseleccionados,
          agregados,
          id_foro: this.id_foro,
        })
        .then((response) => {
          if (agregados == 0) {
            if (response.data[1] === true) {
              this.appendAlert(
                "Evaluador(es) eliminado(s) con éxito.",
                "success",
              );
            } else {
              this.appendAlert(
                "No se pudo completar la eliminación del evaluador(es).",
                "danger",
              );
            }
          } else if (deseleccionados == 0) {
            if (response.data[2] === true) {
              this.appendAlert("Evaluadores añadidos con éxito.", "success");
            } else {
              this.appendAlert("Error al agregar al evaluador.", "danger");
            }
          } else if (agregados !== 0 && deseleccionados !== 0) {
            if (response.data[1] == true && response.data[2] == true) {
              this.appendAlert("Completado correctamente.", "success");
            } else {
              this.appendAlert("No se pudo completar la acción.", "danger");
            }
          } else {
            this.appendAlert("Ha ocurrido un error interno", "danger");
          }
          this.recargarEvaluadores(this.id_foro);
        })
        .catch((error) => {
          console.log("Error en axios. " + error);
        });
    },
    reordenarEquipoEAD(ead_foro_id, nuevoOrden) {
      nuevoOrden = Number(nuevoOrden);
      const actual = this.eadsForo.find((e) => e.ead_foro_id == ead_foro_id);
      const destino = this.eadsForo.find((e) => e.orden == nuevoOrden);
      if (actual.orden == nuevoOrden) {
        this.appendAlert(
          "No es posible cambiar el orden, número de orden duplicado.",
          "danger",
        );
        return;
      }
      axios
        .post("competenciasController.php", {
          accion: "editarOrden",
          ead_foro_id: actual.ead_foro_id,
          ordenActual: actual.orden,
          ead_foro_id_dos: destino.ead_foro_id,
          ordenDestino: destino.orden,
        })
        .then((response) => {
          this.eadsForo.sort((a, b) => Number(a.orden) - Number(b.orden));
          this.consultarDetallesForo(actual.id_foro);
        })
        .catch((error) => {
          alert("Error en axios " + error);
        });
    },
    // *PUT
    actualizarEquipoEnForo() {
      axios
        .put("competenciasController.php", {
          accion: "CambiarEquipoEnForo",
          equipoAnterior: this.equipoEADSelectEdit,
          equipoNuevo: this.equipoEADSeleccionado,
        })
        .then((response) => {
          if (response.data == true) {
            this.appendAlert("Equipo actualizado correctamente.", "success");
            this.consultarDetallesForo(this.id_foro);
            this.actualizarEquipoEAD = false;
            this.EvaSeleccionadosForoC = null;
          } else {
            this.appendAlert(
              "Ha ocurrido un error al actualizar el equipo.",
              "danger",
            );
            this.EvaSeleccionadosForoC = null;
          }
        })
        .catch((error) => {
          console.log(error);
        });
    },
    cambiarEvaluadores() {
      axios
        .put("competenciasController.php", {
          accion: "cambiarEvaluador",
          id_foro: this.id_foro,
          id_eva_anterior: this.evaluadorACambiar,
          id_eva_nuevo: this.nuevoEvaluadorCambio,
        })
        .then((response) => {
          if (response.data == true) {
            this.appendAlert(
              "Se ha cambiado correctamente al evaluador",
              "success",
            );
            this.recargarEvaluadores(this.id_foro);
            this.verEvaluadoresConCalificacion();
            this.evaluadorACambiar = null;
            this.nuevoEvaluadorCambio = null;
          } else {
            this.appendAlert(
              "Ha ocurrido un error al momento de cambiar el evaluador",
              "danger",
            );
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////EVALUAR/////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    consultarCompetenciaIDevaluador() {
      axios
        .get("evaluarController.php", {
          params: {
            accion: "IDEvaluador",
          },
        })
        .then((response) => {
          console.log(response.data);
          if (response.data[0] == true) {
            this.equiposEvaluador = response.data[1];
          } else {
            console.log("Error en la consulta IDEvaluador " + response.data[0]);
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    modalPreguntas(nombre_equipo) {
      this.mensaje = "";
      this.myModal = new bootstrap.Modal(
        document.getElementById("modalEvaluacion"),
      );
      this.myModal.show();
      this.tituloModal = nombre_equipo;
      // Agrega la modal al historial de navegacion
      // Create a new state object when the modal is opened
      window.history.pushState({ modalAbierta: true }, "", "");
      console.log("Estado", window.history.state.modalAbierta); // Log the state object
    },
    IDCalifiacion(id_calificacion, id_ead_foro, comentario = "") {
      //variable que utilizare para insertar la calificacion en tabla calificacion con el ID
      this.id_calificacion = id_calificacion;
      this.id_ead_foro = id_ead_foro;
      this.comentario = comentario;
    },
    consultarPreguntasEvaluador(id_ead_foro) {
      axios
        .get("evaluacionPreguntasController.php", {
          params: {
            accion: "preguntasEvaluador",
            id_ead_foro: id_ead_foro,
          },
        })
        .then((response) => {
          console.log("Preguntas", response.data);
          if (response.data[0] == true) {
            this.preguntas_evaluar = response.data[1];
            this.datosEvaluar = response.data[2];
            this.examenFinalizado = response.data[4];
            this.contestado = response.data[5];

            let sumaPuntosMaximos = 0;
            let sumaPuntosReales = 0;
            let sumaPonderacion = 0;
            let calificacion = 0;

            // Iteramos sobre las claves del objeto datosEvaluar
            for (let etapa in this.datosEvaluar) {
              sumaPuntosMaximos += this.datosEvaluar[etapa].puntos_maximos;
              sumaPuntosReales += this.datosEvaluar[etapa].puntos_reales;
              sumaPonderacion += this.datosEvaluar[etapa].ponderacion;
            }
            this.sumaPuntosMaximos = sumaPuntosMaximos;
            this.sumaPuntosReales = sumaPuntosReales;
            this.sumaPonderacion = sumaPonderacion;

            calificacion = (
              (((sumaPuntosReales / sumaPuntosMaximos) * sumaPonderacion) /
                100) *
              100
            ).toFixed(2);
            this.calificacionEAD = calificacion;
            //this.etapas_preguntas = response.data = response.data[2];
          } else {
            console.log("Algo no salio bien en la consulta");
          }
        })
        .catch((error) => {
          console.log("Error axios" + error);
        });
    },
    guardarValor(id_pregunta, id_ead_foro, valor) {
      switch (valor) {
        case 0:
          this.mensaje =
            "0: No Cumplimiento (La pregunta no se abordó en absoluto).";
          break;
        case 1:
          this.mensaje =
            "1: Cumplimiento Mínimo (Se abordó superficialmete, insuficiente y poco clara).";
          break;
        case 2:
          this.mensaje =
            "2: Cumplimiento Básico (Se abordó de manera mínima, carece de detalles).";
          break;
        case 3:
          this.mensaje =
            "3: Cumplimiento Satisfactorio (Se abordó adecuadamente, respuesta clara y completa, pero sin destacar).";
          break;
        case 4:
          this.mensaje =
            "4: Cumplimiento Notable (Se abordó de manera excelente, respuesta detallada y esfuerzo adicional).";
          break;
        case 5:
          this.mensaje =
            "5: Excelencia (Se abordó de manera excepcional, respuesta sobresaliente, creativa y original).";

        default:
          break;
      }
      this.title = axios
        .post("evaluacionPreguntasController.php", {
          id_pregunta: id_pregunta,
          id_ead_foro: id_ead_foro,
          valor: valor,
        })
        .then((response) => {
          //console.log("GUARDAR PREGUNTA",response.data)
          if (response.data[0] == true) {
            //console.log("Se guardo: "+id_pregunta)
            this.consultarPreguntasEvaluador(id_ead_foro); // para actualizar la calificacion tiempo real pero es pesado.
          } else {
            console.log("Algo no salio al guardar");
          }
        })
        .catch((error) => {
          console.log("Error axios" + error);
        });
    },
    enviarCalificacion() {
      console.log("IDCalificaicon", this.id_calificacion);
      console.log("Calificacion", this.calificacionEAD);
      axios
        .put("evaluacionPreguntasController.php", {
          id_calificacion: this.id_calificacion,
          calificacionEAD: this.calificacionEAD,
          comentario: this.comentario,
        })
        .then((response) => {
          //console.log('ENVIANDO CALIFICACION',response.data)
          if (response.data[0] == true) {
            Swal.fire({
              title: "Calificado!",
              text: "La calificación se guardo correctamente!",
              icon: "success",
            });
            this.myModal.hide();
            this.consultarCompetenciaIDevaluador();
          } else {
            console.log("Algo no salio al guardar");
          }
        })
        .catch((error) => {
          console.log("Error axios" + error);
        });
    },
    contestarEvaluacion() {
      let data = this.contestado;

      Object.keys(data).forEach((key) => {
        data[key].forEach((answer, index) => {
          if (answer === "No") {
            data[key][index] = "Sin Contestar";
          }
        });
      });

      this.contestado = data;
      console.log(this.contestado);
      Swal.fire({
        title: "Evaluación incompleta!",
        text: "Faltan puntos por evaluador!",
        icon: "warning",
      });
    },
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////GRAFICAS/////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    consultarCriterios() {
      this.idCriterioGrafica = "";
      if (this.equipo_grafica) {
        axios
          .get("criteriosController.php", {
            params: {
              accion: "consultarCriterios",
              id_equipo: this.equipo_grafica.split("<->")[0],
            },
          })
          .then((response) => {
            if (response.data[0] == true) {
              this.criterioGrafica = response.data[1];
            } else {
              console.log("Error al consultar" + response.data);
            }
            console.log("criterios grafica", response.data);
          })
          .catch((error) => {
            console.log("Error en axios.php" + error);
          });
      }
    },
    consultarCriteriosParaAsignarColaborador(id_equipo) {
      this.idCriterioGrafica = "";
      axios
        .get("criteriosController.php", {
          params: {
            accion: "consultarCriterios",
            id_equipo: id_equipo,
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.criterioAsignar = response.data[1];
          } else {
            console.log("Error al consultar" + response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios.php" + error);
        });
    },

    diasDelMesAnio() {
      var anio;
      var mes;
      // console.log(this.anio_grafica + '' + this.mes_grafica)
      if (this.anio_grafica != "" && this.mes_grafica != "") {
        if (this.mes_grafica == "Enero") {
          mes = 1;
        }
        if (this.mes_grafica == "Febrero") {
          mes = 2;
        }
        if (this.mes_grafica == "Marzo") {
          mes = 3;
        }
        if (this.mes_grafica == "Abril") {
          mes = 4;
        }
        if (this.mes_grafica == "Mayo") {
          mes = 5;
        }
        if (this.mes_grafica == "Junio") {
          mes = 6;
        }
        if (this.mes_grafica == "Julio") {
          mes = 7;
        }
        if (this.mes_grafica == "Agosto") {
          mes = 8;
        }
        if (this.mes_grafica == "Septiembre") {
          mes = 9;
        }
        if (this.mes_grafica == "Octubre") {
          mes = 10;
        }
        if (this.mes_grafica == "Noviembre") {
          mes = 11;
        }
        if (this.mes_grafica == "Diciembre") {
          mes = 12;
        }

        anio = this.anio_grafica;
        var ultimoDiaMes = new Date(anio, mes, 0);
        return ultimoDiaMes.getDate();
      }
    },

    tablaGraficas() {
      setTimeout(() => {
        const selectedItem = this.criterioGrafica.find(
          (item) => item.id === this.idCriterioGrafica,
        );
        let nombreCriterio = "";
        let tipoOPeracion = "";
        if (selectedItem) {
          nombreCriterio = selectedItem.nombre;
          tipoOPeracion = selectedItem.operacion;
          this.nombreDelCriterio = nombreCriterio;
          if (tipoOPeracion == "Promedio") {
            const suma = this.datosGrafica.reduce((total, valor) => {
              if (isNaN(valor) || valor === null) {
                return total + 0;
              } else {
                return total + valor;
              }
            }, 0);
            const elementos = this.datosGrafica.filter((element) => {
              return (
                element !== "" && element !== null && element !== undefined
              );
            });
            this.sumaTabla =
              elementos.length > 0
                ? (suma / elementos.length).toFixed(2)
                : "0.00";
          }
        }

        const ctx = document.getElementById("myChart");
        if (!ctx) {
          console.error("No se pudo obtener la referencia al elemento canvas.");
          return;
        }

        let existingChart = Chart.getChart(ctx);
        if (existingChart) {
          existingChart.destroy();
        }

        const totalDias = this.diasDelMesAnio() || 31;
        const etiquetasDias = Array.from(
          { length: totalDias },
          (_, idx) => idx + 1,
        );
        const valoresMes = etiquetasDias.map((_, idx) =>
          this.datosGrafica[idx] !== undefined ? this.datosGrafica[idx] : null,
        );

        const context2D = ctx.getContext("2d");
        const gradiente = context2D.createLinearGradient(0, 0, 0, 380);
        gradiente.addColorStop(0, "rgba(139, 15, 15, 0.24)");
        gradiente.addColorStop(1, "rgba(139, 15, 15, 0.0)");

        new Chart(ctx, {
          type: "line",
          data: {
            labels: etiquetasDias,
            datasets: [
              {
                label: nombreCriterio,
                data: valoresMes,
                borderColor: "#8b0f0f",
                backgroundColor: gradiente,
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                spanGaps: true,
                pointBackgroundColor: "#8b0f0f",
                pointBorderColor: "#ffffff",
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                pointHoverBackgroundColor: "#b80e0e",
                pointHoverBorderColor: "#ffffff",
                pointHoverBorderWidth: 2,
              },
            ],
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
              mode: "index",
              intersect: false,
            },
            plugins: {
              legend: {
                display: false,
              },
              tooltip: {
                backgroundColor: "#1e293b",
                titleColor: "#f8fafc",
                bodyColor: "#ffffff",
                borderColor: "#334155",
                borderWidth: 1,
                padding: 10,
                cornerRadius: 8,
                displayColors: false,
                callbacks: {
                  title: (items) =>
                    `Día ${items[0].label} • ${this.mes_grafica} ${this.anio_grafica}`,
                  label: (context) => `${nombreCriterio}: ${context.parsed.y}`,
                },
              },
            },
            scales: {
              y: {
                beginAtZero: true,
                border: { display: false },
                grid: {
                  color: "#e2e8f0",
                  tickLength: 0,
                },
                ticks: {
                  color: "#64748b",
                  font: { size: 12, weight: "500" },
                  padding: 8,
                },
              },
              x: {
                border: { display: false },
                grid: {
                  display: false,
                },
                ticks: {
                  color: "#64748b",
                  font: { size: 12, weight: "600" },
                  padding: 6,
                },
                title: {
                  display: true,
                  text: "Días del mes",
                  color: "#94a3b8",
                  font: { size: 11, weight: "600" },
                },
              },
            },
          },
        });
      }, 200);
    },
    convertirAFecha(fechaStr) {
      const [mes, año] = fechaStr.split("-");
      return new Date(año, mes - 1); // mes - 1 porque el mes en Date es de 0 a 11
    },
    obtenerFecha() {
      const fechadEHoy = new Date();
      console.log(fechadEHoy);

      this.anioActual = fechadEHoy.getFullYear();
      this.mesActual = fechadEHoy.getMonth() + 1;
      this.diaActual = fechadEHoy.getDate();

      console.log(this.anioActual);
      console.log(this.mesActual);
      console.log(this.diaActual);
    },
    comprobando(dia) {
      if (
        this.tipo_usuario === "ColaboradorLider" ||
        this.tipo_usuario === "Supervisor"
      ) {
        return true;
      }

      if (this.tipo_usuario == "Colaborador") {
        if (this.habilitar == false) {
          console.log("FALSE ");
          return false;
        } else {
          let fechaLimite = this.diaActual - 3;
          const fechaLimiteAntes = this.diaActual - 2;
          const mesAnterior = this.mesActual - 1;
          var ultimoDiaMes = new Date(this.anioActual, mesAnterior, 0);
          var mes = ultimoDiaMes.getMonth() + 1;

          if (
            this.anioActual == this.anio_grafica &&
            this.mesActual == this.mesEntero
          ) {
            if (dia > fechaLimite) {
              return false;
            } else {
              return true;
            }
          } else if (
            this.anioActual === this.anio_grafica &&
            this.mesEntero === mes
          ) {
            if (fechaLimiteAntes <= 0) {
              var diasDelMes = ultimoDiaMes.getDate();
              var totalFechasAnteriores = diasDelMes + fechaLimiteAntes;

              if (dia < totalFechasAnteriores) {
                return true;
              } else {
                return false;
              }
            } else {
              return true;
            }
          } else {
            return true;
          }
        }
      } else {
        return false;
      }
    },
    consultadoValoresGrafica() {
      if (
        this.idCriterioGrafica != "" &&
        this.equipo_grafica != "" &&
        this.anio_grafica != "" &&
        this.mes_grafica != ""
      ) {
        var mes;
        if (this.mes_grafica == "Enero") {
          mes = 1;
        }
        if (this.mes_grafica == "Febrero") {
          mes = 2;
        }
        if (this.mes_grafica == "Marzo") {
          mes = 3;
        }
        if (this.mes_grafica == "Abril") {
          mes = 4;
        }
        if (this.mes_grafica == "Mayo") {
          mes = 5;
        }
        if (this.mes_grafica == "Junio") {
          mes = 6;
        }
        if (this.mes_grafica == "Julio") {
          mes = 7;
        }
        if (this.mes_grafica == "Agosto") {
          mes = 8;
        }
        if (this.mes_grafica == "Septiembre") {
          mes = 9;
        }
        if (this.mes_grafica == "Octubre") {
          mes = 10;
        }
        if (this.mes_grafica == "Noviembre") {
          mes = 11;
        }
        if (this.mes_grafica == "Diciembre") {
          mes = 12;
        }

        this.mesEntero = mes;
        /* let fechaConcselect = mes + "-" + this.anio_grafica
        console.log("fechaConcselect???",fechaConcselect) 

        let fechaConcHoy = this.mesActual + "-" + this.anioActual
        console.log("fechaConcHoy???",fechaConcHoy)

        this.fechaHoy = this.convertirAFecha(fechaConcHoy);
        console.log("fechaConcHoy",this.fechaHoy);
        fechaSelect = this.convertirAFecha(fechaConcselect);
        console.log("ffechaSelect",fechaSelect); */

        ///comprobando año
        if (this.anioActual > this.anio_grafica) {
          this.habilitar = true;
          console.log("MAYOR QUE");
        } else if (this.anioActual == this.anio_grafica) {
          console.log("IGUAL QUE");
          this.habilitar = true;

          ///comprobando mes
          if (this.mesActual > mes) {
            console.log("Mes anterior");
            this.habilitar = true;
          } else if (this.mesActual == mes) {
            console.log("Mes actual");
            this.habilitar = true;
          } else if (this.mesActual < mes) {
            console.log("Mes posterior");
            this.habilitar = false;
          }
        } else if (this.anioActual < this.anio_grafica) {
          this.habilitar = false;
          console.log("MENOR QUE");
        }
        console.log("hABILITAR", this.habilitar);

        var id_equipo = this.equipo_grafica.split("<->")[0];
        axios
          .get("graficasController.php", {
            params: {
              accion: "Graficas",
              grafica: this.idCriterioGrafica,
              id_equipo: id_equipo,
              anio: this.anio_grafica,
              mes: mes,
            },
          })
          .then((response) => {
            console.log("consulta grafica", response.data);
            if (response.data[0] == true) {
              const nuevoArreglo = [];
              response.data[1].forEach((valores) => {
                nuevoArreglo[valores.dia - 1] = valores.valor; //la resto ya que el arreglo empieza en 0
              });
              this.datosGrafica = nuevoArreglo;
              this.sumaTabla = this.datosGrafica
                .reduce((total, valor) => {
                  if (isNaN(valor) || valor === null) {
                    return total + 0;
                  } else {
                    return total + valor;
                  }
                }, 0)
                .toFixed(2);

              //  console.log('el tamaño del arreglo es:',this.datosGrafica.length);
              //  console.log('el id del criterio:',this.idCriterioGrafica);

              if (this.idCriterioGrafica == 2) {
                let suma_vacio = 0;
                let suma_valores = 0;
                let cant_pos_llenas = 0;
                this.tamArregloMermaYDesp = this.datosGrafica.length;

                for (let i = 0; i < this.datosGrafica.length; i++) {
                  if (
                    this.datosGrafica[i] == null ||
                    this.datosGrafica[i] == undefined ||
                    isNaN(this.datosGrafica[i])
                  ) {
                    suma_vacio++;
                  } else {
                    suma_valores = this.datosGrafica[i] + suma_valores;
                    cant_pos_llenas++;
                  }
                }

                if (
                  suma_vacio == this.datosGrafica.length ||
                  isNaN((suma_valores / cant_pos_llenas).toFixed(2))
                ) {
                  this.promMermayDesperdicio = 0;
                } else {
                  this.promMermayDesperdicio = (
                    suma_valores / cant_pos_llenas
                  ).toFixed(2);
                }
                //console.log('mi suma es:',suma_vacio);
                //console.log('mi total es:',this.promMermayDesperdicio);
              }

              //}

              /* if (this.idCriterioGrafica == 'Rechazos') {
               this.datosGraficaRechazo = nuevoArreglo
               this.sumaTablaRechazo = this.datosGraficaRechazo.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
             } else if (this.idCriterioGrafica == 'Merma') {
               this.datosGraficaMerma = nuevoArreglo
               this.sumaTablaMerma = this.datosGraficaMerma.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
             } else if (this.idCriterioGrafica == 'Eficiencia') {
               this.datosGraficaEficiencia = nuevoArreglo
               this.sumaTablaEficiencia = this.datosGraficaEficiencia.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
             } else if (this.idCriterioGrafica == 'Accidentes') {
               this.datosGraficaAccidentes = nuevoArreglo
               this.sumaTablaAccidentes = this.datosGraficaAccidentes.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
             } else if (this.idCriterioGrafica == 'Actos Inseguros') {
               this.datosGraficaActosInseguros = nuevoArreglo
               this.sumaTablaActosInseguros = this.datosGraficaActosInseguros.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
             } else if (this.idCriterioGrafica == 'Ausentismo') {
               this.datosGraficaAusentismo = nuevoArreglo
               this.sumaTablaActosAusentismo = this.datosGraficaAusentismo.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
             }/*else if(this.idCriterioGrafica=='Cumplimiento del proyecto'){
                 this.datosGraficaCumplimientoProyecto = nuevoArreglo
                 this.sumaTabla = this.datosGraficaRechazo.reduce((total, valor) =>{ if (isNaN(valor) || valor === null) {return total + 0;} else {return total + valor;} }, 0).toFixed(2);
               }*/

              //PENDIENTE AL LLAMANDO
              this.tablaGraficas();
              this.consultarCausas();
            } else {
              console.log(
                "Algo salio mal al consultar los datos de la grafica",
              );
            }
          })
          .catch((error) => {
            console.log("Error en axios :-(" + error);
          });
      }
    },

    insertandoValores(index) {
      let valor = 0;

      valor = parseFloat(document.getElementById("grafica" + index).value);
      this.datosGrafica[index] = valor;
      this.sumaTabla = this.datosGrafica
        .reduce((total, valor) => {
          if (isNaN(valor) || valor === null) {
            return total + 0;
          } else {
            return total + valor;
          }
        }, 0)
        .toFixed(2);

      if (this.idCriterioGrafica == 2) {
        let suma_vacio = 0;
        let suma_valores = 0;
        let cant_pos_llenas = 0;
        this.tamArregloMermaYDesp = this.datosGrafica.length;

        for (let i = 0; i < this.datosGrafica.length; i++) {
          if (
            this.datosGrafica[i] == null ||
            this.datosGrafica[i] == undefined ||
            isNaN(this.datosGrafica[i])
          ) {
            suma_vacio++;
          } else {
            suma_valores = this.datosGrafica[i] + suma_valores;
            cant_pos_llenas++;
          }
        }

        if (
          suma_vacio == this.datosGrafica.length ||
          isNaN((suma_valores / cant_pos_llenas).toFixed(2))
        ) {
          this.promMermayDesperdicio = 0;
        } else {
          this.promMermayDesperdicio = (suma_valores / cant_pos_llenas).toFixed(
            2,
          );
        }
        console.log("mi suma es:", suma_vacio);
        console.log("mi total es:", this.promMermayDesperdicio);
      }

      /* console.log(this.datosGraficaRechazo);
       if (this.idCriterioGrafica == 'Rechazos') {
         valor = parseFloat(document.getElementById('graficaRechazo' + index).value);
         this.datosGraficaRechazo[index] = valor;
         this.sumaTablaRechazo = this.datosGraficaRechazo.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
       } else if (this.idCriterioGrafica == 'Merma') {
         valor = parseFloat(document.getElementById('graficaMerma' + index).value);
         this.datosGraficaMerma[index] = valor;
         this.sumaTablaMerma = this.datosGraficaMerma.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
       } else if (this.idCriterioGrafica == 'Eficiencia') {
         valor = parseFloat(document.getElementById('graficaEficiencia' + index).value);
         this.datosGraficaEficiencia[index] = valor;
         this.sumaTablaEficiencia = this.datosGraficaEficiencia.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
       } else if (this.idCriterioGrafica == 'Accidentes') {
         valor = parseFloat(document.getElementById('graficaAccidentes' + index).value);
         this.datosGraficaAccidentes[index] = valor;
         this.sumaTablaAccidentes = this.datosGraficaAccidentes.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
       } else if (this.idCriterioGrafica == 'Actos Inseguros') {
         valor = parseFloat(document.getElementById('graficaActosInseguros' + index).value);
         this.datosGraficaActosInseguros[index] = valor;
         this.sumaTablaActosInseguros = this.datosGraficaActosInseguros.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
       } else if (this.idCriterioGrafica == 'Ausentismo') {
         valor = parseFloat(document.getElementById('graficaAusentismo' + index).value);
         this.datosGraficaAusentismo[index] = valor;
         this.sumaTablaActosAusentismo = this.datosGraficaAusentismo.reduce((total, valor) => { if (isNaN(valor) || valor === null) { return total + 0; } else { return total + valor; } }, 0).toFixed(2);
       }else if(this.idCriterioGrafica=='Cumplimiento del proyecto'){
         valor = parseFloat(document.getElementById('graficaCumplimiento' + index).value);
         this.datosGraficaCumplimientoProyecto[index] = valor;
         this.sumaTabla = this.datosGraficaCumplimientoProyecto.reduce((total, valor) =>{ if (isNaN(valor) || valor === null) {return total + 0;} else {return total + valor;} }, 0).toFixed(2);
       }*/
      if (valor === null || valor === undefined || isNaN(valor)) {
        valor = null;
      }
      console.log("Despues de procesar", valor);
      var dia = index + 1;
      this.saveDateDay(dia, valor);
    },
    saveDateDay(dia, valor) {
      var mes;
      if (this.mes_grafica == "Enero") {
        mes = 1;
      }
      if (this.mes_grafica == "Febrero") {
        mes = 2;
      }
      if (this.mes_grafica == "Marzo") {
        mes = 3;
      }
      if (this.mes_grafica == "Abril") {
        mes = 4;
      }
      if (this.mes_grafica == "Mayo") {
        mes = 5;
      }
      if (this.mes_grafica == "Junio") {
        mes = 6;
      }
      if (this.mes_grafica == "Julio") {
        mes = 7;
      }
      if (this.mes_grafica == "Agosto") {
        mes = 8;
      }
      if (this.mes_grafica == "Septiembre") {
        mes = 9;
      }
      if (this.mes_grafica == "Octubre") {
        mes = 10;
      }
      if (this.mes_grafica == "Noviembre") {
        mes = 11;
      }
      if (this.mes_grafica == "Diciembre") {
        mes = 12;
      }

      var id_equipo = this.equipo_grafica.split("<->")[0];
      var nombre_ead = this.equipo_grafica.split("<->")[1];
      var planta = this.equipo_grafica.split("<->")[2];
      var area = this.equipo_grafica.split("<->")[3];

      //console.log('Verificando variables','Planta: '+planta,'Area: '+area,'ID equipo: '+id_equipo,'Nombre EAD: '+nombre_ead,'tipoTabla: '+this.idCriterioGrafica,'Anio Grafica: '+this.anio_grafica,'Mes:'+mes,'Dia:'+dia,+'Valor:'+valor)
      axios
        .post("graficasController.php", {
          accion: "Guadar dato",
          planta: planta,
          area: area,
          id_equipo: id_equipo,
          nombre_ead: nombre_ead,
          grafica: this.idCriterioGrafica,
          anio: this.anio_grafica,
          mes: mes,
          dia: dia,
          valor: valor,
        })
        .then((response) => {
          if (response.data == true) {
            Swal.fire({
              title: "Guardado",
              text: "Se guardo con éxito",
              icon: "success",
            });
          } else {
            console.log("No se guardo " + response.data);
          }
          this.tablaGraficas();
        })
        .catch((error) => {
          console.log(error);
        })
        .finally(() => {});
    },
    consultarCausas() {
      var mes;
      if (this.mes_grafica == "Enero") {
        mes = 1;
      }
      if (this.mes_grafica == "Febrero") {
        mes = 2;
      }
      if (this.mes_grafica == "Marzo") {
        mes = 3;
      }
      if (this.mes_grafica == "Abril") {
        mes = 4;
      }
      if (this.mes_grafica == "Mayo") {
        mes = 5;
      }
      if (this.mes_grafica == "Junio") {
        mes = 6;
      }
      if (this.mes_grafica == "Julio") {
        mes = 7;
      }
      if (this.mes_grafica == "Agosto") {
        mes = 8;
      }
      if (this.mes_grafica == "Septiembre") {
        mes = 9;
      }
      if (this.mes_grafica == "Octubre") {
        mes = 10;
      }
      if (this.mes_grafica == "Noviembre") {
        mes = 11;
      }
      if (this.mes_grafica == "Diciembre") {
        mes = 12;
      }

      axios
        .get("causasController.php", {
          params: {
            grafica: this.idCriterioGrafica,
            id_equipo: this.equipo_grafica.split("<->")[0],
            anio: this.anio_grafica,
            mes: mes,
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.causas = response.data[1];
          } else {
            console.log(
              "No se realizó la consulta causas correctamente",
              response.data,
            );
          }
        })
        .catch((error) => {
          console.log(console.log("Error en axios" + error));
        })
        .finally({});
    },
    guardarCausa() {
      if (this.idCriterioGrafica == "") {
        return Swal.fire({
          text: "No a seleccionado tipo de tabla/grafica",
          icon: "warning",
        });
      } else if (this.equipo_grafica == "") {
        return Swal.fire({
          text: "Selecciones equipo EAD",
          icon: "warning",
        });
      } else if (this.responsable_causa == "") {
        return Swal.fire({
          text: "Coloque al responsable",
          icon: "warning",
        });
      } else if (this.causa == "") {
        return Swal.fire({
          text: "Coloque una causa",
          icon: "warning",
        });
      } else if (this.anio_grafica == "") {
        return Swal.fire({
          text: "Seleccione un año",
          icon: "warning",
        });
      } else if (this.mes_grafica == "") {
        return Swal.fire({
          text: "Seleccione un mes",
          icon: "warning",
        });
      } else if (this.dia_grafica == "") {
        return Swal.fire({
          text: "Seleccione Fecha de causa",
          icon: "warning",
        });
      }

      var mes;
      if (this.mes_grafica == "Enero") {
        mes = 1;
      }
      if (this.mes_grafica == "Febrero") {
        mes = 2;
      }
      if (this.mes_grafica == "Marzo") {
        mes = 3;
      }
      if (this.mes_grafica == "Abril") {
        mes = 4;
      }
      if (this.mes_grafica == "Mayo") {
        mes = 5;
      }
      if (this.mes_grafica == "Junio") {
        mes = 6;
      }
      if (this.mes_grafica == "Julio") {
        mes = 7;
      }
      if (this.mes_grafica == "Agosto") {
        mes = 8;
      }
      if (this.mes_grafica == "Septiembre") {
        mes = 9;
      }
      if (this.mes_grafica == "Octubre") {
        mes = 10;
      }
      if (this.mes_grafica == "Noviembre") {
        mes = 11;
      }
      if (this.mes_grafica == "Diciembre") {
        mes = 12;
      }

      axios
        .post("causasController.php", {
          tabla: this.idCriterioGrafica,
          id_equipo: this.equipo_grafica.split("<->")[0],
          equipo: this.equipo_grafica.split("<->")[1],
          responsable: this.responsable_causa,
          causa: this.causa,
          anio: this.anio_grafica,
          mes: mes,
          dia: this.dia_grafica,
        })
        .then((response) => {
          if (response.data == true) {
            this.nueva_causa = false;
            this.consultarCausas();
            Swal.fire({
              title: "Guardado",
              text: "Causa guarda con éxito",
              icon: "success",
            });
          } else {
            console.log("No se guardo la causa " + response.data);
          }
        })
        .catch((error) => {
          console.log(error);
        })
        .finally(() => {});
    },
    editarCausa(index) {
      this.actualizar_causa = index + 1;
      this.responsable_causa = this.causas[index].responsable;
      this.causa = this.causas[index].causa;
      this.dia_grafica = this.causas[index].dia;
    },
    actualizarCausa(id) {
      axios
        .put("causasController.php", {
          id: id,
          responsable: this.responsable_causa,
          causa: this.causa,
          tabla: this.idCriterioGrafica,
          dia: this.dia_grafica,
        })
        .then((response) => {
          if (response.data == true) {
            Swal.fire({
              title: "Actualización",
              text: "Se guardo con éxito",
              icon: "success",
            });
            this.actualizar_causa = "";
            this.consultarCausas();
          } else {
            alert("no se guardo correctamente");
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios causas" + error);
        })
        .finally({});
    },
    eliminarCausa(id) {
      Swal.fire({
        title: "Eliminar?",
        text: "Esta seguro de eliminar el compromiso!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Si, Eliminar!",
      }).then((result) => {
        if (result.isConfirmed) {
          axios
            .delete("causasController.php", {
              params: {
                id: id,
              },
            })
            .then((response) => {
              if (response.data == true) {
                Swal.fire({
                  title: "Eliminado",
                  text: "Causa eliminada con éxito",
                  icon: "success",
                });
                this.consultarCausas();
              } else {
                console.log(response.data);
              }
            })
            .catch((error) => {
              console.log("Error en axios causas" + error);
            });
        }
      });
    },
    consultarSeguimientoAsistencia() {
      if (
        this.equipo_score != "" &&
        this.anio_score != "" &&
        this.mes_score != ""
      ) {
        var id_equipo = this.equipo_score.split("<->")[0];
        var mes = this.mes_score;
        mes_numero = this.mesesNumeros(mes);
        console.log(mes_numero);
        axios
          .get("gestionSesionesController.php", {
            params: {
              accion: "ConsultarSeguimientoAsistencia",
              anio: this.anio_score,
              mes: mes_numero,
              id_equipo: id_equipo,
            },
          })
          .then((response) => {
            if (response.data[0] == true) {
              let historialAsistencia = [];
              //console.log("Respuesta de asistencia: ",response.data)
              historialAsistencia = response.data[1].map(
                (objetos) => objetos.porcentaje_asistencia,
              ); //tomo todo el historial de asistencias
              let tamanio = historialAsistencia.length; //verifico en tamanio
              let sum = 0;
              historialAsistencia.forEach((elementos) => (sum += elementos)); // sumo cada porcentaje del historial
              console.log(historialAsistencia);
              if (tamanio > 0 || sum > 0) {
                this.asistenciaSC = (sum / tamanio).toFixed(2); //la suma la divido entra la cantidad de asistencias
              } else {
                this.asistenciaSC = 0;
              }
            } else {
              console.log("Error en la consulta Asitencia", response.data);
            }
          })
          .catch((error) => {
            console.log("Error en axios :-( " + error);
          });
      }
    },

    mesesNumeros(stringMes) {
      if (stringMes == "Enero") {
        return "01";
      }
      if (stringMes == "Febrero") {
        return "02";
      }
      if (stringMes == "Marzo") {
        return "03";
      }
      if (stringMes == "Abril") {
        return "04";
      }
      if (stringMes == "Mayo") {
        return "05";
      }
      if (stringMes == "Junio") {
        return "06";
      }
      if (stringMes == "Julio") {
        return "07";
      }
      if (stringMes == "Agosto") {
        return "08";
      }
      if (stringMes == "Septiembre") {
        return "09";
      }
      if (stringMes == "Octubre") {
        return "10";
      }
      if (stringMes == "Noviembre") {
        return "11";
      }
      if (stringMes == "Diciembre") {
        return "12";
      }
    },
    consultarNombrePonderaciones() {
      return axios
        .get("ponderacionesController.php", {
          params: {
            accion: "nombrePonderaciones",
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.listaPonderaciones = response.data[1];
          }
        })
        .catch((error) => {
          console.log("Error en axios :-( ", error);
        });
    },
    esMesAnteriorEditable() {
      if (!this.anio_score || !this.mes_score) return false;

      const fecha = new Date();
      let mesActual = fecha.getMonth() + 1;
      let anioActual = fecha.getFullYear();

      let mesAnterior = mesActual - 1;
      let anioMesAnterior = anioActual;

      if (mesAnterior === 0) {
        mesAnterior = 12;
        anioMesAnterior--;
      }

      const mesSeleccionadoNum = this.mesesNumeros(this.mes_score);
      const anioSeleccionadoNum = parseInt(this.anio_score);

      return (
        anioSeleccionadoNum === anioMesAnterior &&
        mesSeleccionadoNum === mesAnterior
      );
    },
    async consultarScoreCard() {
      if (!this.equipo_score || !this.anio_score || !this.mes_score) {
        this.hayPonderacion = false;
        this.nombrePonderacionAsignada = "";
        this.criteriosDinamicasSC = [];
        this.puntosEvaluacion = [];
        this.totalSC = "";
        return;
      }

      const id_equipo = this.equipo_score.split("<->")[0];
      const anio = this.anio_score;
      const mes = this.mes_score;
      const mes_numero = this.mesesNumeros(mes);

      let id_ponderacion = null;

      try {
        const res = await axios.get("scoreCardController.php", {
          params: {
            accion: "obtenerPonderacionPeriodo",
            id_equipo: id_equipo,
            anio: anio,
            mes: mes_numero,
          },
        });

        if (res.data && res.data[0] === true && res.data[1]) {
          const info = res.data[1];
          this.hayPonderacion = info.hay_ponderacion;
          id_ponderacion = info.id_ponderacion;
          this.nombrePonderacionAsignada = info.nombre_ponderacion || "";
        } else {
          this.hayPonderacion = false;
          id_ponderacion = null;
          this.nombrePonderacionAsignada = "";
        }
      } catch (error) {
        console.error("Error al obtener ponderación del periodo:", error);
        this.hayPonderacion = false;
        id_ponderacion = null;

        this.nombrePonderacionAsignada = "";
      }

      this.ponderacion_score = id_ponderacion;

      if (!id_ponderacion) {
        this.hayPonderacion = false;
        this.nombrePonderacionAsignada = "";
        this.criteriosDinamicasSC = [];
        this.puntosEvaluacion = [];
        this.totalSC = "";
        return;
      }

      axios
        .get("scoreCardController.php", {
          params: {
            id_equipo: id_equipo,
            id_ponderacion: id_ponderacion,
            anio: anio,
            mes: mes_numero,
          },
        })
        .then((response) => {
          if (response.data[0] === true) {
            this.inputPonderacionSC = "";
            this.sumasDinamicasSC = [];
            this.inputValorActual = [];
            this.puntosObtenidos = [];
            this.inputColumnaPonderacion = [];
            this.puntosEvaluacion = [];
            this.totalSC = "";

            response.data[1].forEach((elemento) => {
              this.inputValorActual[elemento.id_criterio] =
                elemento.input_valor_actual;
              this.inputColumnaPonderacion[elemento.id_criterio] =
                elemento.input_ponderacion;
            });
            this.consultarGraficasParaScoreCard();
          } else {
            console.log("Sin éxito consulta ScoreCard", response.data);
          }
        })
        .catch((error) => {
          console.log("Error en el axios", error);
        });
    },
    cambiarPonderacionScore() {
      if (this.ponderacion_score) {
        this.consultarScoreCard(true);
      }
    },
    guardarDatoScoreCard(id_criterio, event) {
      this.guardoNuevoDato = true; // lo utilizo para ejecutar el metodo guardarTotalScoreCard(), despues de ejecutar todos los metodos desencadenados por this.consultarScoreCard()
      if (event && event.target) {
        event.target.blur();
      }
      /*let arregloPuntos = this.puntosEvaluacion
      let total = arregloPuntos.reduce((acumulador, valorActual) => { return acumulador + valorActual; }, 0); 
      console.log("RESULTADOS A SUMAR",arregloPuntos)
      console.log("TOTAL PARA GUARDAR:",total);*/
      let total = 0;
      let id_equipo = this.equipo_score.split("<->")[0];
      let id_ponderacion =
        this.ponderacion_score || this.equipo_score.split("<->")[4];
      let input_valor_actual = this.inputValorActual[id_criterio] ?? ""; //si es null o undefined, se asigna una cadena vacía "".
      let puntos_obtenidos = this.puntosObtenidos[id_criterio] ?? "";
      let input_ponderacion = this.inputColumnaPonderacion[id_criterio] ?? "";
      let anio = this.anio_score;
      let mes = this.mes_score;
      let mes_numero = this.mesesNumeros(mes);

      axios
        .post("scoreCardController.php", {
          id_equipo: id_equipo,
          id_ponderacion: id_ponderacion,
          id_criterio: id_criterio,
          input_valor_actual: input_valor_actual,
          puntos_obtenidos: puntos_obtenidos,
          input_ponderacion: input_ponderacion,
          anio: anio,
          mes: mes_numero,
          total: total,
          accion: "guardarGeneral",
        })
        .then((response) => {
          console.log("guardado ScoreCard", response.data);
          Swal.fire({
            title: "!Listo!",
            text: "Se guardó con éxito",
            icon: "success",
            allowOutsideClick: false,
            showConfirmButton: false,
          });
          setTimeout(() => {
            Swal.close();
          }, 500);
          this.consultarScoreCard();
        })
        .catch((error) => {
          console.log("Error en el axios", error);
        });
    },

    guardarTotalScoreCard() {
      //console.log("TOTAL:",this.totalSC)
      let mes_numero = this.mesesNumeros(this.mes_score);
      if (this.guardoNuevoDato === true) {
        axios
          .post("cumplimiento_scorecard_Controller.php", {
            accion: "guardarTotalScoreCard",
            idEquipo: this.equipo_score.split("<->")[0],
            anio: this.anio_score,
            mes: mes_numero,
            total: this.totalSC,
          })
          .then((response) => {
            console.log("Respuesta GuardarTotal", response.data);
            if (response.data[0] == true) {
              console.log("Calificación guardada con éxito");
            } else {
              alert("Algo no salio bien al guardar la Calificación");
              console.log(
                "Error en la consulta de Cumplimiento scorecard",
                response.data,
              );
            }
          })
          .catch((error) => {
            console.log("Error en el axios", error);
          });
      }
    },

    consultarGraficasParaScoreCard() {
      if (
        this.equipo_score != "" &&
        this.anio_score != "" &&
        this.mes_score != ""
      ) {
        let id_equipo = this.equipo_score.split("<->")[0];
        let mes = this.mes_score;
        mes_numero = this.mesesNumeros(mes);
        axios
          .get("graficasController.php", {
            params: {
              accion: "ScoreCard",
              id_equipo: id_equipo,
              anio: this.anio_score,
              mes: mes_numero,
            },
          })
          .then((response) => {
            if (response.data[0] == true) {
              console.log("Datos Graficas ScoreCard", response.data[1]);

              // Inicializa el contador de registros fuera de la función reduce
              let indexCant = 1; // Cambié a 0 porque ahora queremos contar los elementos antes de hacer la división
              this.sumasDinamicasSC = response.data[1].reduce(
                (nuevo, origen) => {
                  let id_criterio = origen.id_criterios;

                  // Buscar si ya existe un item con el mismo id_criterios
                  let existingItem = nuevo.find(
                    (item) => item.id_criterios === id_criterio,
                  );

                  // Si existe el item, actualizar su suma
                  if (existingItem) {
                    if (origen.valor !== null) {
                      // Aumentamos el contador solo cuando el valor no es null

                      if (existingItem.operacion === "Promedio") {
                        indexCant++;
                        //console.log("Sumando", indexCant);
                        // Acumulamos la suma sin dividir todavía
                        existingItem.suma = (
                          parseFloat(existingItem.suma) +
                          parseFloat(origen.valor)
                        ).toFixed(2);
                        existingItem.registros = indexCant; // Actualizamos el contador de registros
                      } else {
                        // En caso que no sea Promedio, solo sumamos el valor
                        existingItem.suma = (
                          parseFloat(existingItem.suma) +
                          parseFloat(origen.valor)
                        ).toFixed(2);
                        existingItem.registros = 1; // Para operaciones no promedio, siempre será 1
                      }
                    }
                  } else {
                    // Si no existe el item, agregarlo y asegurarse de calcular el promedio correctamente
                    if (origen.valor !== null) {
                      nuevo.push({
                        id_criterios: id_criterio,
                        suma: parseFloat(origen.valor).toFixed(2), // Solo formateo a 2 decimales
                        operacion: origen.operacion,
                        registros: 1, // Si es el primer registro para este criterio, inicializamos el contador a 1
                      });
                      indexCant = 1; // Iniciamos el contador con 1 para el primer valor válido
                    }
                  }

                  return nuevo;
                },
                [],
              );

              // Al final, después de haber sumado todos los valores, calculamos el promedio si es necesario
              this.sumasDinamicasSC.forEach((item) => {
                if (item.operacion === "Promedio" && item.registros > 0) {
                  //console.log("Suma: ", parseFloat(item.suma), "Registros: ", item.registros)
                  item.suma = (parseFloat(item.suma) / item.registros).toFixed(
                    2,
                  ); // Calculamos el promedio final
                }
              });

              console.log("Sumas ScoreCard", this.sumasDinamicasSC);

              /*let cantidad_dias = response.data[1].filter(elemento=>elemento.id_criterios===3 && elemento.valor!==null).length//taminio de elementos con id 3 que es "Eficiencia"
            // Encontrar id_criterio 3 que es "Eficiencia"
            const sumaEficiencia =  this.sumasDinamicasSC.find(item => item.id_criterios === 3);
            //tomo el index
            let index = this.sumasDinamicasSC.findIndex(item => item.id_criterios === 3);
            // Calcular el resultado de suma / cantidad_dias
            let resultado = cantidad_dias > 0 ? sumaEficiencia.suma / cantidad_dias : 0; // Evitar división por cero
            if (index!=-1) {
              this.sumasDinamicasSC[index].suma = resultado.toFixed(2);
            }*/

              this.consultarDatosPonderacionID();
            } else {
              console.log("Error en la consulta ScoreCard", response.data);
            }
          })
          .catch((error) => {
            console.log("Error en axios :-( ", error);
          });
      }
    },

    consultarCumplimientoScorecard() {
      if (this.select_area && this.anio_bateo) {
        if (this.anio_bateo !== "") {
          mes_numero = parseInt(this.mesesNumeros(this.mes_bateo));
        }

        // console.log("area:",this.select_area,"anio:",this.anio_bateo,"mes:",mes_numero);
        axios
          .get("cumplimiento_scorecard_Controller.php", {
            params: {
              area: this.select_area,
              mes: mes_numero,
              anio: this.anio_bateo,
              accion: "consultarCumplimientoScorecard",
            },
          })
          .then((response) => {
            //console.log("Respuesta Bateo", response.data)
            if (response.data[0] == true) {
              this.cumplimiento_scorecard = response.data[1];
              console.log("Bateo Cumplimiento", this.cumplimiento_scorecard);
              /* var idEquipoArea = this.cumplimiento_scorecard.forEach(item=>item.idEquipo);
            console.log("IDS?",idEquipoArea) */

              let ids = [];

              Object.values(this.cumplimiento_scorecard).forEach(
                (equipoArray) => {
                  equipoArray.forEach((item) => {
                    if (!ids.includes(item.idEquipo)) {
                      ids.push(item.idEquipo);
                    }
                  });
                },
              );

              console.log("ids", ids);
              this.idsEquipo = ids;
              console.log("jojo", this.idsEquipo);
              // Ordenar los datos por mes
              for (const equipo in this.cumplimiento_scorecard) {
                this.cumplimiento_scorecard[equipo].sort(
                  (a, b) => a.mes - b.mes,
                );
              }

              let datos = response.data[1]; // Asignas el objeto de datos
              // Objetos para almacenar los resultados
              const equiposPorMes = {}; // Cantidad de equipos por mes
              const equiposConMasDe850 = {}; // Cantidad de equipos con más de 850 puntos por mes
              const porcentajeArribaDe850 = {}; // Porcentaje de equipos con más de 850 puntos por mes

              //buscar mes con mes por equipo.
              for (const equipo in datos) {
                datos[equipo].forEach((registro) => {
                  const mes = registro.mes;
                  const puntos = registro.puntos;

                  // Contar equipos por mes
                  if (!equiposPorMes[mes]) {
                    equiposPorMes[mes] = 0;
                  }
                  equiposPorMes[mes]++;

                  // Contar equipos con más de 850 puntos por mes
                  if (puntos >= 850) {
                    if (!equiposConMasDe850[mes]) {
                      equiposConMasDe850[mes] = 0;
                    }
                    equiposConMasDe850[mes]++;
                  }
                });
              }

              // Calcular el porcentaje de equipos con más de 850 puntos por mes
              for (const mes in equiposPorMes) {
                const totalEquipos = equiposPorMes[mes]; // Total de equipos en el mes
                const equiposArribaDe850 = equiposConMasDe850[mes] || 0; // Equipos con más de 850 puntos (si no hay, es 0)
                const porcentaje = (equiposArribaDe850 / totalEquipos) * 100; // Fórmula del porcentaje

                porcentajeArribaDe850[mes] = porcentaje.toFixed(2); // Redondear a 2 decimales
              }
              this.equiposPorMes = equiposPorMes;
              this.equiposConMasDe850 = equiposConMasDe850;
              this.porcentajeArribaDe850 = porcentajeArribaDe850;
              // Mostrar resultados
              console.log("Cantidad de equipos por mes:", this.equiposPorMes);
              console.log(
                "Cantidad de equipos con más de 850 puntos por mes:",
                this.equiposConMasDe850,
              );
              console.log(
                "Porcentaje de equipos con más de 850 puntos por mes:",
                this.porcentajeArribaDe850,
              );

              this.graficaBateo();
              this.consultarCumplimientoProyectos();
            } else {
              console.log(
                "Error en la consulta de Cumplimiento scorecard",
                response.data,
              );
            }
          })
          .catch((error) => {
            console.log("Error en el axios", error);
          });
      }
    },
    getPuntosPorMes(cumplimiento, mes) {
      const mesData = cumplimiento.find((item) => item.mes === mes);
      return mesData ? mesData.puntos : "";
    },
    graficaBateo() {
      this.$nextTick(() => {
        const canvas = document.getElementById("canvaBateo");
        if (!canvas) {
          console.error("No se pudo obtener la referencia al elemento canvas.");
          return;
        }
        let existingChart = Chart.getChart(canvas);
        if (existingChart) {
          existingChart.destroy();
        }
        const porcentajeArribaDe850 = this.porcentajeArribaDe850 || [];

        const data = this.meses.map((mes, index) => {
          const mesKey = (index + 1).toString();
          return porcentajeArribaDe850[mesKey]
            ? parseFloat(porcentajeArribaDe850[mesKey])
            : null;
        });
        console.log("Datos para la gráfica de BATEO:", data);

        new Chart(canvas, {
          type: "bar",
          data: {
            labels: this.meses,
            datasets: [
              {
                label: "%",
                data: data,
                borderWidth: 1,
                backgroundColor: data.map((valor) => {
                  if (valor > 50) return "rgba(31, 128, 29, 0.8)";
                  if (valor < 50) return "rgba(227, 18, 18, 0.8)";
                  return "rgba(242, 206, 68, 0.8)";
                }),
                borderColor: "rgba(8, 80, 158, 0.6)",
              },
            ],
          },
          options: {
            plugins: {
              legend: { display: false },
              title: {
                display: true,
                text: `Indicador del éxito ScoreCard ${this.anio_bateo}`,
                font: { size: 18 },
              },
            },
            scales: {
              x: { ticks: { font: { size: 20 } } },
              y: { beginAtZero: true },
            },
          },
          plugins: [
            {
              afterDatasetsDraw: (chart) => {
                data.forEach((val, index) => {
                  if (val !== null && val !== undefined) {
                    chart.ctx.fillStyle = "black";
                    chart.ctx.font = "22px Arial";
                    chart.ctx.textAlign = "center";
                    chart.ctx.textBaseline = "top";
                    chart.ctx.fillText(
                      this.formatoNumero(val) + "%",
                      chart.getDatasetMeta(0).data[index].x,
                      chart.getDatasetMeta(0).data[index].y - 25,
                    );
                  }
                });
              },
            },
          ],
        });
      });
    },

    consultarAlFondo() {
      this.irAlFondo();
      this.consultarCumplimientoProyectos();
    },
    irAlFondo() {
      setTimeout(() => {
        window.scrollTo(0, document.body.scrollHeight);
      }, 50); // sin animación
    },
    consultarCumplimientoProyectos() {
      axios
        .post("cumplimientoProyectosController.php", {
          accion: "Consultar",
          area: this.select_area,
          anio: this.anio_bateo,
          idsEquipos: this.idsEquipo,
        })
        .then((response) => {
          const proyectos = response.data || [];

          if (!Array.isArray(proyectos) || proyectos.length === 0) {
            this.etiquetasCumplimientoProyectos = [];
            this.totalCumplieron = [];
            this.porcentajePorMes = [];
            this.graficaCumplimientoProyectos();
            return;
          }

          const cantProyectos =
            Object.keys(this.cumplimiento_scorecard).length ||
            this.idsEquipo.length ||
            1;

          const mesesCerrados = [];
          this.meses.forEach((mes) => {
            const existeMes = proyectos.some((item) => item.mes_cierre === mes);
            if (existeMes) {
              mesesCerrados.push(mes);
            }
          });

          const semanasAbiertasSet = new Set();
          proyectos.forEach((item) => {
            if (!item.mes_cierre || item.mes_cierre.trim() === "") {
              if (
                item.semana !== null &&
                item.semana !== undefined &&
                item.semana !== ""
              ) {
                semanasAbiertasSet.add(parseInt(item.semana));
              }
            }
          });

          const semanasAbiertas = Array.from(semanasAbiertasSet).sort(
            (a, b) => a - b,
          );

          const evaluarCumplimiento = (item) => {
            const meta = parseFloat(item.meta_calculada);
            const dato = parseFloat(item.dato_semanal);
            if (isNaN(meta) || isNaN(dato)) return false;

            if (item.tipo === "Incremento") {
              return dato >= meta;
            } else {
              return dato <= meta;
            }
          };

          const etiquetas = [];
          const totalCumplieron = [];
          const porcentajePorPeriodo = [];

          mesesCerrados.forEach((mes) => {
            etiquetas.push("Mes " + mes);

            const proyectosMes = proyectos.filter(
              (item) => item.mes_cierre === mes,
            );
            const corteMesPorEquipo = Object.values(
              proyectosMes.reduce((acc, item) => {
                const id = item.id_equipo;
                if (
                  !acc[id] ||
                  parseInt(item.semana) > parseInt(acc[id].semana)
                ) {
                  acc[id] = item;
                }
                return acc;
              }, {}),
            );

            let cumplidos = 0;
            corteMesPorEquipo.forEach((item) => {
              if (evaluarCumplimiento(item)) {
                cumplidos++;
              }
            });

            totalCumplieron.push(cumplidos);
            porcentajePorPeriodo.push(
              +((cumplidos / cantProyectos) * 100).toFixed(2),
            );
          });

          semanasAbiertas.forEach((semana) => {
            etiquetas.push("Semana " + semana);

            const proyectosSemana = proyectos.filter(
              (item) =>
                (!item.mes_cierre || item.mes_cierre.trim() === "") &&
                parseInt(item.semana) === semana,
            );

            const registrosPorEquipo = Object.values(
              proyectosSemana.reduce((acc, item) => {
                acc[item.id_equipo] = item;
                return acc;
              }, {}),
            );

            let cumplidos = 0;
            registrosPorEquipo.forEach((item) => {
              if (evaluarCumplimiento(item)) {
                cumplidos++;
              }
            });

            totalCumplieron.push(cumplidos);
            porcentajePorPeriodo.push(
              +((cumplidos / cantProyectos) * 100).toFixed(2),
            );
          });

          this.etiquetasCumplimientoProyectos = etiquetas;
          this.totalCumplieron = totalCumplieron;
          this.porcentajePorMes = porcentajePorPeriodo;

          this.graficaCumplimientoProyectos();
        })
        .catch((error) => {
          console.error(
            "Hubo un error al realizar la consulta de proyectos:",
            error,
          );
        });
    },

    graficaCumplimientoProyectos() {
      this.$nextTick(() => {
        const canvas = document.getElementById("canvaCumplimientoProyectos");
        if (!canvas) {
          console.error("No se pudo obtener la referencia al elemento canvas.");
          return;
        }
        let existingChart = Chart.getChart(canvas);
        if (existingChart) {
          existingChart.destroy();
        }

        const areaObj = this.areas.find(
          (element) => element.id === this.select_area,
        );
        const nombreArea = areaObj ? areaObj.nombre : "";

        new Chart(canvas, {
          type: "bar",
          data: {
            labels: this.etiquetasCumplimientoProyectos,
            datasets: [
              {
                label: "%",
                data: this.porcentajePorMes,
                borderWidth: 1,
                backgroundColor: this.porcentajePorMes.map((valor) => {
                  if (valor >= this.minimoCumplimiento) {
                    return "rgba(31, 128, 29, 0.8)";
                  } else {
                    return "rgba(227, 18, 18, 0.8)";
                  }
                }),
                borderColor: "rgba(107, 154, 204, 0.6)",
              },
            ],
          },
          options: {
            plugins: {
              legend: { display: false },
              title: {
                display: true,
                text:
                  "Porcentaje de bateo por proyecto " +
                  nombreArea +
                  ` ${this.anio_bateo}`,
                font: { size: 18 },
              },
            },
            scales: {
              x: { ticks: { font: { size: 16 } } },
              y: { beginAtZero: true, max: 100 },
            },
          },
          plugins: [
            {
              afterDatasetsDraw: (chart) => {
                this.porcentajePorMes.forEach((data, index) => {
                  chart.ctx.fillStyle = "black";
                  chart.ctx.font = "18px Arial";
                  chart.ctx.textAlign = "center";
                  chart.ctx.textBaseline = "top";
                  chart.ctx.fillText(
                    this.formatoNumero(data) + "%",
                    chart.getDatasetMeta(0).data[index].x,
                    chart.getDatasetMeta(0).data[index].y - 25,
                  );
                });
              },
            },
          ],
        });
      });
    },

    consultarDatosPonderacionID() {
      let id_ponderacion =
        this.ponderacion_score || this.equipo_score.split("<->")[4];
      if (id_ponderacion == "") {
        return Swal.fire({
          title: "Equipo sin ponderacion",
          text: "El equipo no cuenta no una ponderacion asignada",
          icon: "warning",
        });
      }
      axios
        .get("ponderacionesController.php", {
          params: {
            accion: "datosPonderacionXID",
            id_ponderacion: id_ponderacion,
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.datosIDPonderacion = response.data[1];
            console.log("Ponderacion Equipo", this.datosIDPonderacion);
            this.nombrePonderacionAsignada =
              this.datosIDPonderacion[0] &&
              this.datosIDPonderacion[0].nombre_ponderacion
                ? this.datosIDPonderacion[0].nombre_ponderacion
                : "";
            this.criteriosDinamicasSC = Object.values(
              this.datosIDPonderacion.reduce((acc, item) => {
                if (!acc[item.nombre]) {
                  acc[item.nombre] = {
                    nombre: item.nombre,
                    id_criterios: item.id_criterios,
                    tipo: item.tipo,
                  };
                }
                return acc;
              }, {}),
            );

            console.log("Criterios Dinamicos", this.criteriosDinamicasSC);

            //Puntos Obtenidos grafica
            let puntos = [];
            let puntosFiltrados = [];
            this.sumasDinamicasSC.forEach((element) => {
              puntosFiltrados = this.datosIDPonderacion.filter(
                (items) =>
                  items.id_criterios == element.id_criterios &&
                  items.hasta != null &&
                  items.desde != null &&
                  items.puntos != null &&
                  items.hasta >= element.suma &&
                  items.desde <= element.suma,
              );
              let punto = puntosFiltrados.map((item) => item.puntos)[0];
              puntos.push({
                id_criterios: element.id_criterios,
                puntos: punto,
              });
            });

            //Puntos Obtenidos Input
            let puntosInput = [];
            let inputDinamicos = this.criteriosDinamicasSC
              .filter((item) => item.tipo == "Input")
              .map((datos) => datos.id_criterios);
            inputDinamicos.forEach((id_criterio) => {
              if (this.inputValorActual[id_criterio] !== null) {
                let valor = this.inputValorActual[id_criterio];
                puntosInput.push({
                  id_criterios: id_criterio,
                  puntos: this.datosIDPonderacion
                    .filter(
                      (items) =>
                        items.id_criterios == id_criterio &&
                        items.hasta != null &&
                        items.desde != null &&
                        items.puntos != null &&
                        items.hasta >= valor &&
                        items.desde <= valor,
                    )
                    .map((items) => items.puntos)[0],
                });
                //console.log("aaaresultado",this.datosIDPonderacion.filter(items => items.id_criterios == id_criterio && items.hasta != null && items.desde != null && items.puntos != null && items.hasta >= valor && items.desde <= valor).map(items => items.puntos)[0])
              } else {
                this.puntosObtenidos[id_criterio] = null;
              }
            });
            this.puntosObtenidos = puntosInput;
            this.puntosCriterios = puntos;
            this.guardarptsOBT = puntos;
            console.log("puntos criterios:", this.guardarptsOBT);

            //Multiplicando Puntos Obtenidos Graficas * Ponderacion
            puntos.forEach((element) => {
              if (
                element.puntos !== null &&
                element.puntos !== undefined &&
                this.inputColumnaPonderacion[element.id_criterios] !== null &&
                this.inputColumnaPonderacion[element.id_criterios] !== undefined
              ) {
                this.puntosEvaluacion[element.id_criterios] =
                  element.puntos *
                  this.inputColumnaPonderacion[element.id_criterios];
              }
            });

            //Multiplicando Input Dinamicos Puntos Obtenidos * Ponderacion
            this.puntosObtenidos.forEach((elementos) => {
              if (
                elementos.puntos != undefined &&
                elementos.puntos != null &&
                this.inputColumnaPonderacion[elementos.id_criterios] != null &&
                this.inputColumnaPonderacion[elementos.id_criterios] !=
                  undefined
              ) {
                console.log(
                  elementos.puntos,
                  "A*A",
                  this.inputColumnaPonderacion[elementos.id_criterios],
                );
                this.puntosEvaluacion[elementos.id_criterios] =
                  elementos.puntos *
                  this.inputColumnaPonderacion[elementos.id_criterios];
              }
            });
            //Puntos de asistencia Cumplimiento de Proyecto
            let cumplimiento_proyecto = this.asistenciaSC;
            let obteniendoPuntos = this.datosIDPonderacion.filter(
              (items) =>
                items.id_criterios == 10 &&
                items.hasta != null &&
                items.desde != null &&
                items.puntos != null &&
                items.hasta >= cumplimiento_proyecto &&
                items.desde <= cumplimiento_proyecto,
            ); // 10 es id de cumplimiento de proyecto
            let puntosCumplimiento = obteniendoPuntos.map(
              (item) => item.puntos,
            )[0];
            this.asistenciaPuntosCumplimiento = puntosCumplimiento;

            //Multiplicando Cumplimiento de Proyecto
            if (
              this.asistenciaPuntosCumplimiento &&
              this.inputColumnaPonderacion[10] != undefined
            ) {
              this.puntosEvaluacion[10] =
                this.asistenciaPuntosCumplimiento *
                this.inputColumnaPonderacion[10];
            }

            this.totalSC = this.puntosEvaluacion.reduce(
              (a, b) => a + (b ?? 0),
              0,
            );
            this.totalGuardar = this.totalSC;
            this.guardarTotalScoreCard();
          } else {
            console.log("Error en la consulta ScoreCard", response.data);
          }
        })
        .catch((error) => {
          console.log("Erro en axios", error);
        });
    },

    saveInputDinamico(id_criterios, index) {
      let valor = this.inputValorActual[id_criterios];
      //obtengo el puntaje desde ponderacion
      if (!this.puntosObtenidos[id_criterios]) {
        this.puntosObtenidos[id_criterios] = [];
      }
      //si el input es vacio colocar null de lo contrario multiplicar si cumple con la condicion filter
      if (valor == "") {
        this.puntosObtenidos[id_criterios] = null;
      } else {
        this.puntosObtenidos[id_criterios] = this.datosIDPonderacion
          .filter(
            (items) =>
              items.id_criterios == id_criterios &&
              items.hasta != null &&
              items.desde != null &&
              items.puntos != null &&
              items.hasta >= valor &&
              items.desde <= valor,
          )
          .map((items) => items.puntos)[0];
        //console.log("valor: ", valor, "puntosInput:", this.puntosObtenidos)
      }

      this.saveInputSC(id_criterios, index); //para que se ejecute la multiplicacion en la fila
    },
    saveInputSC(id_criterios, index) {
      this.inputPonderacionSC = "";
      if (id_criterios === 10) {
        //cumplimiento del proyecto
        console.log("10");
        if (
          this.inputColumnaPonderacion[id_criterios] &&
          !isNaN(this.asistenciaPuntosCumplimiento)
        ) {
          //si numero en numero multiplicar
          console.log("A");
          this.puntosEvaluacion[index] =
            this.inputColumnaPonderacion[id_criterios] *
            this.asistenciaPuntosCumplimiento;
        } else {
          //de lo contrario colocarlo null
          this.puntosEvaluacion[index] = null;
        }
      } else if (this.puntosObtenidos[id_criterios] != "") {
        //si existe input dinamico un valor multiplicar si no continuar
        console.log("B");
        if (
          this.inputValorActual[id_criterios] != "" &&
          this.puntosObtenidos[id_criterios] >= 0 &&
          this.inputColumnaPonderacion[id_criterios] >= 0 &&
          this.inputColumnaPonderacion[id_criterios] != ""
        ) {
          this.puntosEvaluacion[index] =
            this.inputColumnaPonderacion[id_criterios] *
            this.puntosObtenidos[id_criterios];
          console.log("Multipleque");
        } else {
          this.puntosEvaluacion[index] = null;
        }
      } else {
        //si existe input dinamico un valor multiplicar si no continuar
        //HAY QUE VALIDAR PRIMERO SI NO EXISTEN PUNTOS OBTENIDOS
        if (
          this.inputColumnaPonderacion[id_criterios] &&
          this.inputColumnaPonderacion[id_criterios] != "" &&
          !isNaN(
            this.puntosCriterios
              .filter((items) => items.id_criterios == id_criterios)
              .map((items) => items.puntos) &&
              !isNaN(
                this.puntosCriterios
                  .filter((items) => items.id_criterios == id_criterios)
                  .map((items) => items.puntos).length > 0,
              ),
          )
        ) {
          if (
            typeof this.puntosCriterios
              .filter(
                (items) =>
                  items.id_criterios == id_criterios && items.puntos != "",
              )
              .map((items) => items.puntos)[0] === "number"
          ) {
            //si esta indefinado el puntaje no multiplicara
            console.log("C");
            this.puntosEvaluacion[index] =
              this.inputColumnaPonderacion[id_criterios] *
              this.puntosCriterios
                .filter(
                  (items) =>
                    items.id_criterios == id_criterios && items.puntos != "",
                )
                .map((items) => items.puntos);
          } else {
            if (
              this.inputValorActual[id_criterios] != "" &&
              this.puntosObtenidos[id_criterios] >= 0 &&
              this.inputColumnaPonderacion[id_criterios] &&
              this.inputColumnaPonderacion[id_criterios] != ""
            ) {
              console.log("D");
              this.puntosEvaluacion[index] =
                this.puntosObtenidos[id_criterios] *
                this.inputColumnaPonderacion[id_criterios];
            } else {
              this.puntosEvaluacion[index] = null;
            }
          }
        } else {
          this.puntosEvaluacion[index] = null;
        }
      }
      this.totalSC = this.puntosEvaluacion.reduce((a, b) => a + (b ?? 0), 0);

      let existevacio = this.puntosEvaluacion.some(
        (element) => element == null,
      ); //Si existe un null en todo el arreglo devolvera true
      console.log(existevacio);

      this.scoreCardCompletado = !this.puntosEvaluacion.some(
        (element) => element == null,
      );
      //No inputs dinamicos
      //let suma =arreglo.reduce((a,b)=>a+b, 0);
    },
    //inputActivar
    activarInput(index) {
      this.inputPonderacionSC = index;
    },
    //al salir del input
    banderaInputSC() {
      this.inputPonderacionSC = "";
    },

    consultarEADColaborador() {
      axios
        .post("crud_ead.php", {
          accion: "consultarEADColaborador",
        })
        .then((response) => {
          console.log(response.data);
          if (response.data[0] == true) {
            this.consultaEAD[0] = response.data[1];
            this.equipo_grafica =
              response.data[1][0].id +
              "<->" +
              response.data[1][0].nombre_ead +
              "<->" +
              response.data[1][0].planta +
              "<->" +
              response.data[1][0].area; //asignando valor por defaul al select de equipo seleccionado
            this.consultarCriterioColaborador();
          } else {
            console.log(
              "No se consulto correctamente el equipo del colaborador",
            );
          }
        })
        .catch((error) => {
          console.log("Error en la consulta :-( " + error);
        })
        .finally(() => {});
    },
    consultarCriterioColaborador() {
      this.idCriterioGrafica = "";
      if (this.equipo_grafica) {
        axios
          .get("criteriosController.php", {
            params: {
              accion: "consultarCriterioColaborador",
              id_equipo: this.equipo_grafica.split("<->")[0],
            },
          })
          .then((response) => {
            if (response.data[0] == true) {
              this.criterioGrafica = response.data[1];
              this.idCriterioGrafica = response.data[1][0].id;
              this.consultarCausas();
            } else {
              console.log("Error al consultar" + response.data);
            }
            console.log("criterios grafica", response.data);
          })
          .catch((error) => {
            console.log("Error en axios.php" + error);
          });
      }
    },

    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    ///////////////////////////////////////////////PONDERACION/////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
    consultarCriterio() {
      axios
        .get("criteriosController.php", {
          params: {
            accion: "Consultar",
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            //this.criterios =response.data[1];//criterios con id
            this.filasSC = response.data[1]; //criterios solo nombres sin id
            console.log("CRITERIOS", response.data[1]);
          } else {
            console.log("Error en la consulta Criterios", response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios", error);
        });
    },
    MostrarOcultarPonderacion(ocultarOmostrar, id_ponderacion) {
      console.log(
        "Quiero: " +
          ocultarOmostrar +
          "La ponderación con ID: " +
          id_ponderacion,
      );
      if (ocultarOmostrar == "Mostrar") {
        this.mostrar_ponderacion_id = id_ponderacion;
      }
      if (ocultarOmostrar == "Ocultar") {
        this.mostrar_ponderacion_id = "";
      }
    },
    consultarPonderaciones() {
      axios
        .get("ponderacionesController.php", {
          params: {
            accion: "consultarPonderaciones",
          },
        })
        .then((response) => {
          if (response.data[0] == true) {
            this.ponderaciones = response.data[1]; //todos los datos de las ponderaciones
            //Obtenga titulo ponderaciones unicas
            this.tablasPonderaciones = Object.values(
              this.ponderaciones.reduce((acc, objeto) => {
                acc[objeto.id_ponderacion] = {
                  ponderacion: objeto.ponderacion,
                  id_ponderacion: objeto.id_ponderacion,
                  area: objeto.area,
                  nombreArea: objeto.nombreArea,
                };
                return acc;
              }, {}),
            ).reverse();

            // Ordenamos por area
            this.tablasPonderaciones = this.tablasPonderaciones
              .slice()
              .sort((a, b) => {
                return a.nombreArea.localeCompare(b.nombreArea);
              });

            console.log("Ponderaciones", this.ponderaciones);
            console.log("tablasPonderaciones", this.tablasPonderaciones);

            /////////////////////
            let nueva = {};
            this.ponderaciones.forEach((ponderacion) => {
              const id = ponderacion.id;
              const idPonderacion = ponderacion.id_ponderacion;
              const idCriterio = ponderacion.id_criterios;
              const criterio = ponderacion.criterio;
              const desde = ponderacion.desde;
              const hasta = ponderacion.hasta;
              const puntos = ponderacion.puntos;

              if (!nueva[idPonderacion]) {
                nueva[idPonderacion] = {};
              }
              if (!nueva[idPonderacion][criterio]) {
                nueva[idPonderacion][criterio] = [];
              }
              nueva[idPonderacion][criterio].push({ id, desde, hasta, puntos });
            });
            console.log("Datos Tablas Ponderacion", nueva);

            this.datosTablaPonderacion = nueva;
            ///////////

            /*nuevoObjeto = {};
          this.tablasPonderaciones.reverse().forEach(ponderaciones => {
            nuevoObjeto[ponderaciones.id_ponderacion] = this.ponderaciones.filter(items => items.id_ponderacion === ponderaciones.id_ponderacion).map(item => ({
              id: item.id,
              desde: item.desde,
              hasta: item.hasta,
              puntos: item.puntos
            }));
          });
    
          this.valoresPon = nuevoObjeto;
          console.log("valoresTablas", this.valoresPon);*/
          } else {
            console.log(
              "No se realizó la consulta correctamente: ",
              response.data,
            );
          }
        })
        .catch((error) => {
          console.log("Error en axios " + error);
        });
    },

    consultarAreas() {
      this.areas = "";
      axios
        .post("crud_ead.php", {
          accion: "consultarAreasEADs",
          planta: this.select_planta_foro,
        })
        .then((response) => {
          console.log(response.data);
          this.areasEADs = response.data[4].areas;
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },

    quitarCriterioNuevaPonderacion(posicion) {
      this.filasSC.splice(posicion, 1); //(posicion,cantidad)
    },
    refrescarNuevaPonderaciones() {
      this.nueva_ponderacion = true;
      this.nombre_ponderacion = "";
      this.consultarCriterio();
      this.$nextTick(() => {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    },
    modalNuevoCriterio() {
      this.myModal = new bootstrap.Modal(
        document.getElementById("modalNuevoCriterio"),
      );
      this.myModal.show();
      this.verMenu = "No";
    },
    cerrarModalNuevoCriterio() {
      this.verMenu = "Si";
    },
    guardarNuevoCriterio() {
      console.log(this.nombre_nuevo_criterio);
      console.log(this.tipo_criterio);
      if (this.nombre_nuevo_criterio != "") {
        axios
          .post("criteriosController.php", {
            nuevo_criterio: this.nombre_nuevo_criterio,
            tipo_criterio: this.tipo_criterio,
          })
          .then((response) => {
            console.log(response.data);
            if (response.data == true) {
              alert("Se inserto el nuevo criterio correctamente");
              this.consultarCriterio();
              this.myModal.hide();
              this.verMenu = "No";
              this.nombre_nuevo_criterio = "";
            } else {
              alert("Algo salio mal");
            }
          })
          .catch((error) => {
            console.log("Error en axios " + error);
          });
      } else {
        alert("Coloque el nombre del criterio");
      }
    },
    guardarPonderacion() {
      if (this.nombre_ponderacion == "") {
        return Swal.fire({
          title: "Digite un Nombre",
          text: "Favor de colocar un nombre a la nueva ponderacion",
          icon: "question",
        });
      }
      let nuevaPonderacion = {}; // Inicializo el Objeto
      for (let i = 0; i < this.filasSC.length; i++) {
        //FILAS
        let elemento = this.filasSC[i].id;
        if (!nuevaPonderacion[elemento]) {
          nuevaPonderacion[elemento] = {
            "Meta Retadora": [],
            Entitlement: [],
            "Meta Calculada": [],
            "Línea Base": [],
            Reprobatoria: [],
          };
        }
        for (let j = 0; j <= 4; j++) {
          //COLUMNAS
          if (j === 0) {
            nuevaPonderacion[elemento]["Meta Retadora"].push(
              document.getElementById("DeFila" + i + "Columna" + j).value,
              document.getElementById("HastaFila" + i + "Columna" + j).value,
              document.getElementById("PuntosFila" + i + "Columna" + j).value,
            );
          }
          if (j === 1) {
            nuevaPonderacion[elemento]["Entitlement"].push(
              document.getElementById("DeFila" + i + "Columna" + j).value,
              document.getElementById("HastaFila" + i + "Columna" + j).value,
              document.getElementById("PuntosFila" + i + "Columna" + j).value,
            );
          }
          if (j === 2) {
            nuevaPonderacion[elemento]["Meta Calculada"].push(
              document.getElementById("DeFila" + i + "Columna" + j).value,
              document.getElementById("HastaFila" + i + "Columna" + j).value,
              document.getElementById("PuntosFila" + i + "Columna" + j).value,
            );
          }
          if (j === 3) {
            nuevaPonderacion[elemento]["Línea Base"].push(
              document.getElementById("DeFila" + i + "Columna" + j).value,
              document.getElementById("HastaFila" + i + "Columna" + j).value,
              document.getElementById("PuntosFila" + i + "Columna" + j).value,
            );
          }
          if (j === 4) {
            nuevaPonderacion[elemento]["Reprobatoria"].push(
              document.getElementById("DeFila" + i + "Columna" + j).value,
              document.getElementById("HastaFila" + i + "Columna" + j).value,
              document.getElementById("PuntosFila" + i + "Columna" + j).value,
            );
          }
        }
      }
      console.log("NUEVA PONDERACION", nuevaPonderacion);
      //console.log("Nueva Ponderacion", nuevaPonderacion)
      axios
        .post("ponderacionesController.php", {
          nombre_ponderacion: this.nombre_ponderacion,
          nuevaPonderacion: nuevaPonderacion,
        })
        .then((response) => {
          if (response.data[0] === true) {
            console.log("Respuesta al guardar", response.data);
            this.nueva_ponderacion = false;
            Swal.fire({
              title: "Se guardo con éxito",
              text: "Los datos se guardaron con éxito",
              icon: "success",
            });
            this.consultarPonderaciones();
          } else {
            Swal.fire({
              title: "Error",
              text: "No se guardo la ponderacion",
              icon: "error",
            });
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },

    cancelarPonderacion() {
      this.nueva_ponderacion = false;
      this.nombre_ponderacion = "";
    },
    inputNuevoNombre(nombre) {
      if (this.inputNewName == nombre) {
        this.inputNewName = "";
      } else {
        this.inputNewName = nombre;
      }
    },
    asignarDesignarPonderacion(id_ead, id_ponderacion, event) {
      this.equipo_score = "";
      if (event.target.checked != true) {
        id_ponderacion = null;
      }
      axios
        .put("ponderacionesController.php", {
          accion: "AsignarPonderacion",
          id_ead: id_ead,
          id_ponderacion: id_ponderacion,
        })
        .then((response) => {
          if (response.data == true) {
            this.consultarEAD();
            //this.consultarPonderaciones()
          } else {
            console.log(response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    inputEditar(activar) {
      console.log("activar" + activar);
      if (this.inputDesactivado == activar) {
        this.inputDesactivado = "";
      } else {
        this.inputDesactivado = activar;
      }
    },
    saveDate(id_registro, id_input, columna) {
      let nuevo_valor = document.getElementById(id_input).value;
      if (nuevo_valor == "") {
        nuevo_valor = null;
      } else {
        nuevo_valor = parseFloat(nuevo_valor).toFixed(2);
      }
      axios
        .put("ponderacionesController.php", {
          id: id_registro,
          valor: nuevo_valor,
          columna: columna,
        })
        .then((response) => {
          if (response.data == true) {
            this.inputDesactivado = "";
            this.consultarPonderaciones();
          } else {
            console.log("Algo salio mal al guardar " + response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    actualizarNombrePonderacion(index, id_ponderacion) {
      let nuevo_nombre = document.getElementById("inputNombre" + index).value;
      axios
        .put("ponderacionesController.php", {
          nuevo: nuevo_nombre,
          id_ponderacion: id_ponderacion,
        })
        .then((response) => {
          if (response.data == true) {
            this.inputNewName = "";
            this.consultarPonderaciones();
          } else {
            console.log("Algo salio mal en cambiar el nombre" + response.data);
          }
        })
        .catch((error) => {
          console.log("Error en axios: " + error);
        });
    },
    eliminarPonderacion(id_ponderacion, nombre_ponderacion) {
      Swal.fire({
        title: "Eliminar Ponderacion?",
        html: `<label>Esta seguro de eliminar la <b>${nombre_ponderacion}</b>!</label>`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Sí, Eliminar!",
      }).then((result) => {
        if (result.isConfirmed) {
          axios
            .delete("ponderacionesController.php", {
              params: {
                id: id_ponderacion,
              },
            })
            .then((response) => {
              if (response.data == true) {
                Swal.fire({
                  title: "Eliminada!",
                  html: `<label>"La ponderacion <b>${nombre_ponderacion}</b> se elimino"</label>`,
                  icon: "success",
                });
                this.consultarPonderaciones();
              } else {
                console.log("Algo salio mal ", response.data);
              }
            })
            .catch((error) => {
              console.log("Error en axios: ", error);
            });
        }
      });
    },
  },
};

const App = Vue.createApp(app);
App.mount("#app");
