<script setup>
import { computed, ref } from 'vue'
import Button from 'primevue/button'
import Textarea from 'primevue/textarea'

defineProps({
  validando: { type: Boolean, default: false },
})

const emit = defineEmits(['filtrar', 'limpiar'])

const texto = ref('')

/** One code per line (Excel pastes "\r\n"); trimmed, blanks removed, de-duplicated case-insensitively. */
const codigos = computed(() => {
  const vistos = new Set()
  return texto.value
    .split(/\r?\n/)
    .map((linea) => linea.trim())
    .filter((codigo) => {
      const clave = codigo.toUpperCase()
      if (codigo === '' || vistos.has(clave)) {
        return false
      }
      vistos.add(clave)
      return true
    })
})

function limpiar() {
  texto.value = ''
  emit('limpiar')
}
</script>

<template>
  <section class="filtro-codigos">
    <label for="codigos-pegados" class="etiqueta">Códigos pegados desde Excel (uno por línea)</label>
    <Textarea
      id="codigos-pegados"
      v-model="texto"
      rows="5"
      fluid
      auto-resize
      placeholder="EQ001&#10;EQ002&#10;EQ999"
    />
    <div class="acciones">
      <small class="contador">{{ codigos.length }} código(s) detectado(s)</small>
      <Button
        label="Limpiar"
        icon="pi pi-times"
        severity="secondary"
        outlined
        :disabled="validando"
        @click="limpiar"
      />
      <Button
        label="Filtrar por códigos pegados"
        icon="pi pi-filter"
        :loading="validando"
        :disabled="codigos.length === 0"
        @click="emit('filtrar', codigos)"
      />
    </div>
  </section>
</template>

<style scoped>
.filtro-codigos {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  margin-bottom: 1rem;
}

.etiqueta {
  font-weight: 600;
}

.acciones {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  gap: 0.5rem;
}

.contador {
  margin-right: auto;
  color: var(--p-text-muted-color);
}
</style>
