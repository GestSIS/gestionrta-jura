<script setup>
import { nextTick, ref, useTemplateRef } from 'vue';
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
  dropdownComponent.value.close();
  router.push({ name: 'utilisateur' });
};

const { logout: authLogout, isAdmin } = useAuth();
const logout = async () => {
  await authLogout();
  await nextTick();
  router.push({ name: 'login' });
};
</script>

<template>
  <nav
    class="navbar navbar-expand bg-dark border-bottom border-left justify-content-between"
    data-bs-theme="dark"
  >
    <div class="container-fluid">
      <a class="navbar-brand" href="#">GestionRTA-Jura</a>
      <ul class="navbar-nav">
        <li class="nav-item position-relative me-2" v-if="isAdmin">
          <router-link :to="{ name: 'dashboard' }" active-class="active" class="nav-link"
            >Tableau de bord</router-link
          >
        </li>
        <li class="nav-item position-relative me-2" v-else>
          <router-link :to="{ name: 'demandes' }" active-class="active" class="nav-link"
            >Demandes</router-link
          >
        </li>
        <li class="nav-item position-relative me-2">
          <router-link :to="{ name: 'reference' }" active-class="active" class="nav-link"
            >Document de commandement</router-link
          >
        </li>
        <li class="nav-item position-relative me-2">
          <router-link :to="{ name: 'fichiers' }" active-class="active" class="nav-link"
            >Fichiers</router-link
          >
        </li>
        <li class="nav-item position-relative me-2" v-if="isAdmin">
          <router-link :to="{ name: 'organisations' }" active-class="active" class="nav-link"
            >Organisations</router-link
          >
        </li>
        <li class="nav-item position-relative me-2" v-if="isAdmin">
          <router-link :to="{ name: 'utilisateurs' }" active-class="active" class="nav-link"
            >Utilisateurs</router-link
          >
        </li>
        <li class="nav-item position-relative me-2">
          <router-link :to="{ name: 'contact' }" active-class="active" class="nav-link"
            >Contact</router-link
          >
        </li>
        <li class="nav-item position-relative me-2">
          <router-link :to="{ name: 'about' }" active-class="active" class="nav-link"
            >A propos</router-link
          >
        </li>
      </ul>
      <ul class="navbar-nav me-2">
        <li class="position-relative me-2">
          <a :href="DOC_URL" target="_blank" class="btn btn-sm btn-link nav-link pt-0 pb-0">
            <font-awesome-icon :icon="['far', 'question-circle']" />
          </a>
        </li>
        <router-link v-slot="{ navigate }" :to="{ name: 'about' }" custom>
          <li class="position-relative me-2">
            <button class="btn btn-sm btn-link nav-link pt-0 pb-0" @click="clickInfo(navigate)">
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
            <button class="dropdown-item" @click="parametres">Paramètres</button>
            <div class="dropdown-divider" />
            <button class="dropdown-item" @click="logout">Déconnexion</button>
          </template>
        </base-dropdown>
      </ul>
    </div>
  </nav>
</template>
