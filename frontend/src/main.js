import './assets/main.css'
import './icons';

import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome';

// Layouts
import DefaultLayout from './layouts/DefaultLayout.vue'
import EmptyLayout from './layouts/EmptyLayout.vue'

// Base components
import BaseDropdown from '/src/components/base/BaseDropdown.vue';
import BaseCard from './components/base/BaseCard.vue';

const app = createApp(App)

app.use(router)

app
    .component('DefaultLayout', DefaultLayout)
    .component('EmptyLayout', EmptyLayout)
    .component('BaseDropdown', BaseDropdown)
    .component('BaseCard', BaseCard)
    .component('FontAwesomeIcon', FontAwesomeIcon)
    .mount('#app')
