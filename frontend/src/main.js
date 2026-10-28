import './assets/main.css'
import './icons';

import { createApp } from 'vue'
import * as Sentry from '@sentry/vue'
import App from './App.vue'
import router from './router'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';
import FloatingVue from 'floating-vue';

// Layouts
import DefaultLayout from './layouts/DefaultLayout.vue'
import EmptyLayout from './layouts/EmptyLayout.vue'

// Base components
import BaseCard from './components/base/BaseCard.vue';
import BaseCheckbox from './components/base/BaseCheckbox.vue';
import BaseDropdown from './components/base/BaseDropdown.vue';
import BaseSelect from './components/base/BaseSelect.vue';
import BaseTable from './components/base/BaseTable.vue';
import useAuth from './composables/useAuth';
import request from './http/Request';

const { attempt, clearAuth } = useAuth()

request.onUnauthorized(() => {
  clearAuth()
  router.push({ name: 'login' })
})

const app = createApp(App)

if (import.meta.env.VITE_SENTRY_DSN) {
  Sentry.init({
    app,
    dsn: import.meta.env.VITE_SENTRY_DSN,
    release: import.meta.env.VITE_SENTRY_RELEASE,
    // Relaie les erreurs via l'API plutôt que d'appeler Bugsink directement depuis le navigateur :
    // les bloqueurs de pub/tracker bloquent souvent le motif /api/<id>/envelope/, quel que soit le domaine.
    tunnel: `${import.meta.env.VITE_API_ENDPOINT}/api/monitoring-tunnel`,
    // Pas de Release Health côté Bugsink : évite le trafic inutile des sessions.
    integrations: (integrations) => integrations.filter((integration) => integration.name !== "BrowserSession"),
  })
}

attempt()
  .then(() => {
    app
      .use(router)
      .use(FloatingVue)
      .component('DefaultLayout', DefaultLayout)
      .component('EmptyLayout', EmptyLayout)
      .component('BaseCard', BaseCard)
      .component('BaseCheckbox', BaseCheckbox)
      .component('BaseDropdown', BaseDropdown)
      .component('BaseSelect', BaseSelect)
      .component('BaseTable', BaseTable)
      .component('FontAwesomeIcon', FontAwesomeIcon)
      .mount('#app')
  })
