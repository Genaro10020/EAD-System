<div class="ui-card ui-card-neutra">
  <div class="ui-card-header">
    <div>
      <h6 class="ui-card-titulo">
        <i class="bi bi-journal-text"></i>
        Registro de Causas y Acciones
      </h6>
      <span style="font-size: 0.78rem; color: #64748b;">
        Seguimiento de desviaciones y responsables del periodo seleccionado.
      </span>
    </div>

    <div style="display: flex; align-items: center; gap: 0.65rem; flex-wrap: wrap;">
      <span class="ui-badge ui-badge-neutro">
        {{ causas.length }} registros
      </span>

      <button
        v-if="tipo_usuario !== 'ColaboradorLider' && tipo_usuario !== 'Supervisor'"
        type="button"
        class="ui-btn ui-btn-exito"
        @click="nueva_causa = true; actualizar_causa = ''; responsable_causa = ''; causa = '';"
        :disabled="nueva_causa == true">
        <i class="bi bi-plus-circle-fill"></i> Nueva Causa
      </button>
    </div>
  </div>

  <div class="ui-tabla-scroll">
    <table class="ui-tabla">
      <thead>
        <tr>
          <th class="centrado" style="width: 195px;">Acciones</th>
          <th style="width: 240px;">Responsable</th>
          <th>Causa</th>
          <th class="centrado" style="width: 175px;">Fecha (DD/MM/AA)</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="nueva_causa == true" class="causa-fila-nueva">
          <td data-label="Acciones" class="centrado">
            <div class="ui-acciones">
              <button
                type="button"
                class="ui-btn-tabla editar"
                style="background-color: #dcfce7; color: #166534; border-color: #86efac;"
                @click="guardarCausa()">
                <i class="bi bi-floppy-fill"></i> Guardar
              </button>
              <button
                type="button"
                class="ui-btn-tabla eliminar"
                @click="nueva_causa = false">
                <i class="bi bi-x-lg"></i> Cancelar
              </button>
            </div>
          </td>
          <td data-label="Responsable">
            <input
              v-model="responsable_causa"
              type="text"
              class="ui-input causa-input-celda"
              placeholder="Nombre del responsable..." />
          </td>
          <td data-label="Causa">
            <input
              v-model="causa"
              type="text"
              class="ui-input causa-input-celda"
              placeholder="Describe la causa..." />
          </td>
          <td data-label="Fecha" class="centrado">
            <select v-model="dia_grafica" class="ui-select causa-select-celda">
              <option v-for="dia in diasDelMesAnio()" :key="dia" :value="dia">
                {{ dia }}/{{ mes_grafica }}/{{ anio_grafica }}
              </option>
            </select>
          </td>
        </tr>

        <tr
          v-if="nueva_causa == false"
          v-for="(cause, index) in causas"
          :key="cause.id || index"
          :class="{ 'causa-fila-editando': actualizar_causa == (index + 1) }">
          <td data-label="Acciones" class="centrado">
            <div class="ui-acciones">
              <button
                v-if="actualizar_causa == ''"
                type="button"
                class="ui-btn-tabla editar"
                @click="editarCausa(index)">
                <i class="bi bi-pencil-fill"></i> Actualizar
              </button>

              <button
                v-if="actualizar_causa == (index + 1)"
                type="button"
                class="ui-btn-tabla editar"
                style="background-color: #dcfce7; color: #166534; border-color: #86efac;"
                @click="actualizarCausa(cause.id)">
                <i class="bi bi-floppy-fill"></i> Guardar
              </button>

              <button
                v-if="actualizar_causa == ''"
                type="button"
                class="ui-btn-tabla eliminar"
                @click="eliminarCausa(cause.id)">
                <i class="bi bi-trash3-fill"></i> Eliminar
              </button>

              <button
                v-if="actualizar_causa != '' && actualizar_causa == (index + 1)"
                type="button"
                class="ui-btn-tabla eliminar"
                @click="actualizar_causa = ''">
                <i class="bi bi-x-lg"></i> Cancelar
              </button>
            </div>
          </td>

          <td data-label="Responsable" class="ui-tabla-destacado">
            <input
              v-if="actualizar_causa == (index + 1)"
              v-model="responsable_causa"
              type="text"
              class="ui-input causa-input-celda" />
            <span v-else>{{ cause.responsable }}</span>
          </td>

          <td data-label="Causa" class="causa-texto-detalle">
            <input
              v-if="actualizar_causa == (index + 1)"
              v-model="causa"
              type="text"
              class="ui-input causa-input-celda" />
            <span v-else>{{ cause.causa }}</span>
          </td>

          <td data-label="Fecha" class="centrado">
            <select
              v-if="actualizar_causa == (index + 1)"
              v-model="dia_grafica"
              class="ui-select causa-select-celda">
              <option v-for="dia in diasDelMesAnio()" :key="dia" :value="dia">
                {{ dia }}/{{ mes_grafica }}/{{ anio_grafica }}
              </option>
            </select>
            <span v-else class="ui-badge ui-badge-neutro">
              {{ cause.dia }}/{{ cause.mes }}/{{ cause.anio }}
            </span>
          </td>
        </tr>

        <tr v-if="nueva_causa == false && (!causas || causas.length === 0)">
          <td colspan="4" class="ui-tabla-vacia">
            No hay causas registradas para este mes.
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>