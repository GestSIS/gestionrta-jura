<script setup>
import { ref, computed } from 'vue';
import useAuth from '../composables/useAuth.js';
import ReferenceService from '../api/ReferenceService.js';
import OrganisationService from '../api/OrganisationService.js';
import ReferenceViewer from '../components/ReferenceViewer.vue';

const { isAdmin, user } = useAuth();

const organisationId = ref(user.value.organisation_id ?? null);
const organisations = ref([]);

const loading = ref(true);
const reference = ref({ sapeurs: [] });

const loadData = async (reload = true) => {
  ReferenceService.getReference;
  if (reload) {
    loading.value = true;
    await OrganisationService.getReference(organisationId.value).then(({ data }) => {
      reference.value = data.data ?? { sapeurs: [] };
    });
    loading.value = false;
  }
};

OrganisationService.getOrganisations().then(({ data }) => {
  organisations.value = data.data;
  if (isAdmin.value) {
    organisationId.value = organisations.value[0]?.id;
  }
  loadData(true);
});

const organisation = computed(() => organisations.value.find((o) => o.id === organisationId.value));
</script>

<template>
  <!-- <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'login' }"
        role="tab"
        class="nav-link active"
        exact-active-class="active"
      >
        Sapeurs et Groupes d'alarmes
      </router-link>
    </li>
    <li>
      <router-link :to="{ name: 'login' }" role="tab" class="nav-link" exact-active-class="active">
        Agriculteurs
      </router-link>
    </li>
  </ul> -->
  <div class="tab-content">
    <base-card>
      <template #header>
        <div>
          <h2>Document de commandement</h2>
          <h4>{{ organisation?.nom }}</h4>
          <p v-if="reference.created_at">
            Données d'alarmes au
            <em>{{
              new Date(reference?.updated_at ?? reference?.created_at)
                .toLocaleString('fr-CH')
                .slice(0, 16)
            }}</em>
          </p>
        </div>
        <base-select
          v-if="isAdmin"
          label="Organisation"
          valueKey="id"
          displayKey="nom"
          :options="organisations"
          v-model="organisationId"
          @change="loadData"
        />
      </template>
      <template #body-table>
        <div v-if="loading" class="p-3 d-flex justify-content-center">
          <div class="spinner-border" role="status">
            <span class="visually-hidden">Chargement...</span>
          </div>
        </div>
        <p v-else-if="(reference.sapeurs?.length ?? 0) === 0">
          Aucune référence pour cette organisation
        </p>
        <reference-viewer v-else :reference="reference" />
      </template>
    </base-card>
  </div>
</template>
