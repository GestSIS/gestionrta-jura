<script setup>
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import * as releases from '../../releases.json';
import { DOC_URL } from '../http/Env.js';
import { useRouter } from 'vue-router';
import useAuth from '../composables/useAuth';
import OrganisationService from '../api/OrganisationService';

const router = useRouter();
const collapse = ref(true);

defineEmits(['toggleSidebar']);
const showNotif = ref(
  localStorage.getItem('latestReleaseDate') != releases.releases[0].date ||
    localStorage.getItem('latestSeenVersion') != releases.releases[0].version,
);

const dropdownComponent1 = useTemplateRef('dropdown-1');
const dropdownComponent2 = useTemplateRef('dropdown-2');

const clickInfo = (navigate) => {
  showNotif.value = false;
  navigate();
};
const parametres = () => {
  dropdownComponent1.value.close();
  dropdownComponent2.value.close();
  router.push({ name: 'utilisateur' });
};

const { logout: authLogout, isAdmin, user } = useAuth();

const organisations = ref([]);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const displayAgriculteursTab = computed(
  () =>
    !isAdmin.value &&
    organisations.value.find((o) => o.id === user.value.organisation_id)?.type !== 'SIS Entreprise',
);

const logout = async () => {
  await authLogout();
  await nextTick();
  router.push({ name: 'login' });
};
</script>

<template>
  <nav
    class="navbar navbar-expand-lg bg-dark border-bottom border-left justify-content-between d-print-none"
    data-bs-theme="dark"
  >
    <div class="container-fluid">
      <button
        class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarTogglerDemo01"
        aria-controls="navbarTogglerDemo01"
        aria-expanded="false"
        aria-label="Toggle navigation"
        @click="collapse = !collapse"
      >
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand" href="#">GestionRTA-Jura</a>

      <ul class="navbar-nav me-2 d-flex flex-row d-lg-none">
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
          ref="dropdown-1"
          tag="li"
          button-class="btn btn-sm btn-link nav-link pt-0 pb-0"
          menu-class="dropdown-menu-end position-absolute"
        >
          <template #title>
            <FontAwesomeIcon :icon="['far', 'circle']" />
            {{ user?.name?.at(0, '') + user?.lastname?.at(0, '') }}
          </template>
          <template #default>
            <button class="dropdown-item" @click="parametres">Paramètres</button>
            <div class="dropdown-divider" />
            <button class="dropdown-item" @click="logout">Déconnexion</button>
          </template>
        </base-dropdown>
      </ul>
      <div class="navbar-collapse" :class="{ collapse }">
        <ul class="ms-auto me-auto navbar-nav">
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
          <li class="nav-item position-relative me-2" v-if="displayAgriculteursTab">
            <router-link :to="{ name: 'agriculteurs' }" active-class="active" class="nav-link">
              Agriculteurs</router-link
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
        <ul class="navbar-nav d-none d-lg-flex">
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
            ref="dropdown-2"
            tag="li"
            button-class="btn btn-sm btn-link nav-link pt-0 pb-0"
            menu-class="dropdown-menu-end"
          >
            <template #title>
              <font-awesome-icon :icon="['fas', 'user']" />
              {{ user?.name?.at(0, '') + user?.lastname?.at(0, '') }}
            </template>
            <template #default>
              <button class="dropdown-item" @click="parametres">Paramètres</button>
              <div class="dropdown-divider" />
              <button class="dropdown-item" @click="logout">Déconnexion</button>
            </template>
          </base-dropdown>
        </ul>
      </div>
    </div>
  </nav>
</template>
