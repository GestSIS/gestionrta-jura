import './assets/main.css'
import './icons';

import { createApp } from 'vue'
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
import BaseDropdown from '/src/components/base/BaseDropdown.vue';
import BaseSelect from './components/base/BaseSelect.vue';
import BaseTable from './components/base/BaseTable.vue';
import useAuth from './composables/useAuth';

const { attempt } = useAuth()

const app = createApp(App)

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
