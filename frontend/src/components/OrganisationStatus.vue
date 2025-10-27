<script setup>
import { ref, watchEffect } from 'vue';
import OrganisationService from '../api/OrganisationService';
import DemandeComparator from './DemandeComparator.vue';
import DemandeService from '../api/DemandeService';

const { organisation } = defineProps({
  organisation: {
    type: Object,
    required: true,
  },
});

const loading = ref(true);
const reference = ref(null);
const demande = ref(null);

const validateSapeur = async (sapeur) => {
  console.log(sapeur);
  const sap = (await DemandeService.validateSapeur(sapeur.id, true))?.data?.data;
  demande.value.sapeurs = demande.value.sapeurs.map((s) => (s.id === sapeur.id ? sap : s));
  reference.value.sapeurs = reference.value.sapeurs.map((s) => (s.id === sapeur.id ? sap : s));
};

watchEffect(async () => {
  loading.value = true;
  reference.value = (await OrganisationService.getReference(organisation.id))?.data?.data;
  demande.value = (await OrganisationService.getLatestDemande(organisation.id))?.data?.data;
  loading.value = false;
});
</script>

<template>
  <base-card>
    <template #header>
      <h6>{{ organisation.nom }}</h6>
      <span v-if="latestDemande"
        >Demande soumise le:
        <em>{{ new Date(demande.soumise).toLocaleString('fr-CH').slice(0, 16) }}</em></span
      >
    </template>
    <template #body-table>
      <div v-if="loading" class="d-flex justify-content-center">
        <div class="spinner-border" role="status">
          <span class="visually-hidden">Chargement...</span>
        </div>
      </div>
      <div v-if="!loading && reference === null">Aucune référence pour l'instant</div>
      <div v-else-if="!loading && demande === null">Aucune demande pour l'instant</div>
      <demande-comparator v-else-if="!loading" :next="demande" :previous="reference" :minify="true">
        <template #actions="{ rowData }">
          <button
            type="button"
            class="btn btn-sm btn-outline-primary border-0"
            @click="validateSapeur(rowData)"
          >
            <font-awesome-icon :icon="['fas', 'check']" />
          </button>
        </template>
      </demande-comparator>
    </template>
  </base-card>
</template>
