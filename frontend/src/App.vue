<script setup>
import { onMounted, ref } from 'vue'
import Button from 'primevue/button'
import Message from 'primevue/message'
import EquiposTable from './components/EquiposTable.vue'
import { getEquipos } from './services/equiposApi'

const equipos = ref([])
const cargando = ref(false)
const error = ref(null)

/** "2026-03-15" -> "15/03/2026", so the column shows and filters the same text. */
function formatearFecha(fecha) {
  if (!fecha) {
    return ''
  }
  const [anio, mes, dia] = fecha.split('-')
  return `${dia}/${mes}/${anio}`
}

async function cargarEquipos() {
  cargando.value = true
  error.value = null
  try {
    const datos = await getEquipos()
    equipos.value = datos.map((equipo) => ({
      ...equipo,
      fechaEntregaTexto: formatearFecha(equipo.fecha_entrega),
    }))
  } catch (e) {
    error.value = `No se pudieron cargar los equipos: ${e.message}`
  } finally {
    cargando.value = false
  }
}

onMounted(cargarEquipos)
</script>

<template>
  <main class="contenedor">
    <header class="cabecera">
      <h1>Equipos en alquiler</h1>
      <p>Consulta los equipos registrados y filtra por cualquier columna.</p>
    </header>

    <Message v-if="error" severity="error" class="mensaje">
      {{ error }}
      <Button label="Reintentar" size="small" text @click="cargarEquipos" />
    </Message>

    <EquiposTable :equipos="equipos" :loading="cargando" />
  </main>
</template>

<style scoped>
.contenedor {
  max-width: 72rem;
  margin: 0 auto;
  padding: 2rem 1rem;
}

.cabecera h1 {
  margin: 0 0 0.25rem;
  font-size: 1.75rem;
}

.cabecera p {
  margin: 0 0 1.5rem;
  color: var(--p-text-muted-color);
}

.mensaje {
  margin-bottom: 1rem;
}
</style>
