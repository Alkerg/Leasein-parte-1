import { createApp } from 'vue'
import PrimeVue from 'primevue/config'
import Aura from '@primeuix/themes/aura'
import 'primeicons/primeicons.css'
import './style.css'
import App from './App.vue'

const app = createApp(App)

app.use(PrimeVue, {
  theme: {
    preset: Aura,
    options: { darkModeSelector: false },
  },
  locale: {
    startsWith: 'Empieza con',
    contains: 'Contiene',
    notContains: 'No contiene',
    endsWith: 'Termina con',
    equals: 'Igual a',
    notEquals: 'Distinto de',
    noFilter: 'Sin filtro',
    clear: 'Limpiar',
    apply: 'Aplicar',
    emptyMessage: 'Sin resultados',
    emptyFilterMessage: 'Sin resultados',
    aria: {
      sortAscending: 'Orden ascendente',
      sortDescending: 'Orden descendente',
    },
  },
})

app.mount('#app')
