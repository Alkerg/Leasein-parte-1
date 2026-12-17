<script setup>
import { computed, onMounted, ref } from 'vue'
import Button from 'primevue/button'
import Message from 'primevue/message'
import Tag from 'primevue/tag'
import CodigosPegadosFilter from './components/CodigosPegadosFilter.vue'
import EquiposTable from './components/EquiposTable.vue'
import { getEquipos, validarEquipos } from './services/equiposApi'

const equipos = ref([])
const cargando = ref(false)
const error = ref(null)

const codigosPegados = ref([])
const validando = ref(false)
const validacion = ref(null)
const errorValidacion = ref(null)

/** Rows whose code contains (substring, case-insensitive) any of the pasted codes. */
const equiposVisibles = computed(() => {
  if (codigosPegados.value.length === 0) {
    return equipos.value
  }
  const buscados = codigosPegados.value.map((codigo) => codigo.toUpperCase())
  return equipos.value.filter((equipo) => {
    const codigo = equipo.codigo.toUpperCase()
    return buscados.some((buscado) => codigo.includes(buscado))
  })
})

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

async function filtrarPorCodigos(codigos) {
  codigosPegados.value = codigos
  validacion.value = null
  errorValidacion.value = null
  validando.value = true
  try {
    validacion.value = await validarEquipos(codigos)
  } catch (e) {
    errorValidacion.value = `No se pudo validar los códigos: ${e.message}`
  } finally {
    validando.value = false
  }
}

function limpiarFiltroCodigos() {
  codigosPegados.value = []
  validacion.value = null
  errorValidacion.value = null
}

onMounted(cargarEquipos)
</script>

<template>
  <main class="contenedor">
    <header class="cabecera">
      <h1>Equipos en alquiler</h1>
      <p>Consulta los equipos registrados, filtra por cualquier columna o pega códigos desde Excel.</p>
    </header>

    <Message v-if="error" severity="error" class="mensaje">
      {{ error }}
      <Button label="Reintentar" size="small" text @click="cargarEquipos" />
    </Message>

    <CodigosPegadosFilter
      :validando="validando"
      @filtrar="filtrarPorCodigos"
      @limpiar="limpiarFiltroCodigos"
    />

    <Message v-if="errorValidacion" severity="error" class="mensaje">
      {{ errorValidacion }}
    </Message>

    <template v-if="validacion">
      <Message
        v-if="validacion.no_encontrados.length > 0"
        severity="warn"
        icon="pi pi-exclamation-triangle"
        class="mensaje"
      >
        <div class="alerta">
          <strong>
            {{ validacion.no_encontrados.length }} de {{ codigosPegados.length }} código(s) no
            existen en la base de datos:
          </strong>
          <div class="codigos">
            <Tag
              v-for="codigo in validacion.no_encontrados"
              :key="codigo"
              :value="codigo"
              severity="warn"
            />
          </div>
        </div>
      </Message>
      <Message v-else severity="success" icon="pi pi-check-circle" class="mensaje">
        Los {{ validacion.encontrados.length }} código(s) pegados existen en la base de datos.
      </Message>
    </template>

    <p v-if="codigosPegados.length > 0" class="resumen">
      Mostrando {{ equiposVisibles.length }} equipo(s) que contienen alguno de los
      {{ codigosPegados.length }} código(s) pegados.
    </p>

    <EquiposTable :equipos="equiposVisibles" :loading="cargando" />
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

.alerta {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.codigos {
  display: flex;
  flex-wrap: wrap;
  gap: 0.375rem;
}

.resumen {
  margin: 0 0 0.5rem;
  color: var(--p-text-muted-color);
  font-size: 0.875rem;
}
</style>
