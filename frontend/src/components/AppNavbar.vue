<script setup>
import { ref, useTemplateRef } from 'vue';
import * as releases from '../../releases.json';
import { DOC_URL } from '../http/Env.js';
import { useRouter } from 'vue-router';
import useAuth from '../composables/useAuth';

const router = useRouter();
const { hideSidebar, noSidebar } = defineProps({
  hideSidebar: {
    type: Boolean,
    default: false,
  },
  noSidebar: {
    type: Boolean,
    default: () => false,
  },
});
defineEmits(['toggleSidebar']);
const showNotif = ref(
  localStorage.getItem('latestReleaseDate') != releases.releases[0].date ||
  localStorage.getItem('latestSeenVersion') != releases.releases[0].version,
);

const dropdownComponent = useTemplateRef('dropdown');

const clickInfo = (navigate) => {
  showNotif.value = false;
  navigate();
};
const parametres = () => {
  dropdownComponent.close();
  router.push({ name: 'utilisateur' });
};
const auth = useAuth()
const logout = () => {
  auth.logout().then(() => {
    router.push({ name: 'home' });
  });
};
</script>

<template>
  <nav class="navbar navbar-expand bg-light navbar-light border-bottom border-left justify-content-between">
    <ul class="navbar-nav">
      <li class="nav-item position-relative me-2 ms-4">
        <button
          v-if="!noSidebar"
          class="btn btn-sm btn-outline-secondary"
          @click="$emit('toggleSidebar')"
        >
          <font-awesome-icon :icon="['fas', 'bars']" />
        </button>
      </li>
    </ul>
    <ul class="navbar-nav me-2">
      <li class="position-relative me-2">
        <a
          :href="DOC_URL"
          target="_blank"
          class="btn btn-sm btn-link nav-link pt-0 pb-0"
        >
          <font-awesome-icon :icon="['far', 'question-circle']" />
        </a>
      </li>
      <router-link
        v-slot="{ navigate }"
        :to="{ name: 'about' }"
        custom
      >
        <li class="position-relative me-2">
          <button
            class="btn btn-sm btn-link nav-link pt-0 pb-0"
            @click="clickInfo(navigate)"
          >
            <font-awesome-icon :icon="['fas', 'bell']" />
            <span
              v-if="showNotif"
              class="position-absolute translate-middle p-1 bg-danger rounded-circle"
            >
              <span class="visually-hidden">nouveautés disponibles</span>
            </span>
          </button>
        </li>
      </router-link>
      <base-dropdown
        ref="dropdown"
        tag="li"
        button-class="btn btn-sm btn-link nav-link pt-0 pb-0"
        menu-class="dropdown-menu-end"
      >
        <template #title>
          <font-awesome-icon :icon="['fas', 'user']" />
        </template>
        <template #default>
          <button
            class="dropdown-item"
            @click="parametres"
          >Paramètres</button>
          <div class="dropdown-divider" />
          <button
            class="dropdown-item"
            @click="logout"
          >Déconnexion</button>
        </template>
      </base-dropdown>
    </ul>
  </nav>
</template>
