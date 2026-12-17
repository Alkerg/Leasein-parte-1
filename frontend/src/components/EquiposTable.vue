<script setup>
import { ref } from 'vue'
import { FilterMatchMode } from '@primevue/core/api'
import DataTable from 'primevue/datatable'
import Column from 'primevue/column'
import InputText from 'primevue/inputtext'
import Tag from 'primevue/tag'

defineProps({
  equipos: { type: Array, required: true },
  loading: { type: Boolean, default: false },
})

const columnas = [
  { field: 'codigo', header: 'Código' },
  { field: 'cliente', header: 'Cliente' },
  { field: 'tipo', header: 'Tipo' },
  { field: 'estado', header: 'Estado' },
  { field: 'fechaEntregaTexto', header: 'Fecha de Entrega', sortField: 'fecha_entrega' },
]

const filtros = ref(
  Object.fromEntries(
    columnas.map(({ field }) => [field, { value: null, matchMode: FilterMatchMode.CONTAINS }]),
  ),
)

const severidadPorEstado = {
  Disponible: 'success',
  Alquilado: 'info',
  'En mantenimiento': 'warn',
  Devuelto: 'secondary',
}
</script>

<template>
  <DataTable
    v-model:filters="filtros"
    :value="equipos"
    :loading="loading"
    data-key="id"
    filter-display="row"
    paginator
    :rows="10"
    :rows-per-page-options="[10, 25, 50]"
    sort-field="codigo"
    :sort-order="1"
    removable-sort
    striped-rows
    size="small"
    table-style="min-width: 50rem"
  >
    <template #empty>No se encontraron equipos.</template>
    <template #loading>Cargando equipos…</template>

    <Column
      v-for="columna in columnas"
      :key="columna.field"
      :field="columna.field"
      :header="columna.header"
      :sort-field="columna.sortField ?? columna.field"
      sortable
      :show-filter-menu="false"
    >
      <template v-if="columna.field === 'estado'" #body="{ data }">
        <Tag :value="data.estado" :severity="severidadPorEstado[data.estado] ?? 'contrast'" />
      </template>

      <template #filter="{ filterModel, filterCallback }">
        <InputText
          v-model="filterModel.value"
          type="text"
          size="small"
          fluid
          :placeholder="`Buscar ${columna.header.toLowerCase()}`"
          @input="filterCallback()"
        />
      </template>
    </Column>
  </DataTable>
</template>
