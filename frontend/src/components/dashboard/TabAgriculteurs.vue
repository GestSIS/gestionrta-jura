<script setup>
import { computed, ref, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const loading = ref(true);
const referenceAgriculteurs = ref([]);
const organisation = ref(null);
const agriculteurs = ref([]);

watchEffect(async () => {
  loading.value = true;
  organisation.value = (await OrganisationService.getOrganisation(organisationId))?.data?.data;
  referenceAgriculteurs.value = (
    await OrganisationService.getReferenceAgriculteurs(organisationId)
  )?.data?.data;
  agriculteurs.value = (await OrganisationService.getAgriculteurs(organisationId))?.data?.data;
  loading.value = false;
});

const computedAgriculteurs = computed(() => {
  return [];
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
      Comming soon
      <base-table :fields="fields" :data="computedAgriculteurs" no-data="Aucun agriculteur">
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
