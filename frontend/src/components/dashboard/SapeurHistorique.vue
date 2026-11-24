<script setup>
import { computed, ref, onWatcherCleanup, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const loading = ref(true);
const demandes = ref([]);
const organisation = ref(null);

watchEffect(async () => {
  // Ignore les réponses d'un chargement remplacé (navigation précédent/suivant rapide)
  let cancelled = false;
  onWatcherCleanup(() => (cancelled = true));
  const id = organisationId;

  loading.value = true;
  const [organisationRes, demandesRes] = await Promise.all([
    OrganisationService.getOrganisation(id),
    OrganisationService.getDemandes(id),
  ]);
  if (cancelled) return;
  organisation.value = organisationRes?.data?.data;
  demandes.value = demandesRes?.data?.data;
  loading.value = false;
});

const computedDemandes = computed(() => {
  return demandes.value.map((d) => ({
    ...d,
    statut_desc: { 1: 'A traiter', 2: 'Traitement en cours', 3: 'Traitée' }[d.statut],
  }));
});

const fields = [
  { title: 'Soumise le', key: 'soumise', type: 'datetime' },
  { title: 'Traitement en cours le', key: 'en_traitement', type: 'datetime' },
  { title: 'Traitée le', key: 'traitee', type: 'datetime' },
  { title: 'Statut', key: 'statut_desc' },
  { title: 'Actions', slot: 'actions' },
];
</script>

<template>
  <base-card>
    <template #header>
      <h5>{{ organisation?.nom }}</h5>
    </template>
    <template #body-table>
      <base-table
        :fields="fields"
        :data="computedDemandes"
        no-data="Aucune demande"
        :loading="loading"
      >
        <template #actions="{ rowData }">
          <router-link v-slot="{ navigate }" :to="{ name: 'demande', params: { id: rowData.id } }">
            <button
              title="Voir la demande"
              class="btn btn-sm btn-outline-primary border-0"
              @click="navigate"
            >
              <font-awesome-icon :icon="['far', rowData.statut === 0 ? 'edit' : 'eye']" />
            </button>
          </router-link>
        </template>
      </base-table>
    </template>
  </base-card>
</template>
