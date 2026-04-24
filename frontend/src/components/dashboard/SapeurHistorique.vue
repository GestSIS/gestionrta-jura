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
const reference = ref({ sapeurs: [] });
const referenceAgriculteurs = ref([]);
const latestDemande = ref({});
const demandes = ref([]);
const organisation = ref(null);
const agriculteurs = ref([]);

watchEffect(async () => {
  loading.value = true;
  organisation.value = (await OrganisationService.getOrganisation(organisationId))?.data?.data;
  reference.value = (await OrganisationService.getReference(organisationId))?.data?.data;
  latestDemande.value = (await OrganisationService.getLatestDemande(organisationId))?.data?.data;
  demandes.value = (await OrganisationService.getDemandes(organisationId))?.data?.data;
  referenceAgriculteurs.value = (
    await OrganisationService.getReferenceAgriculteurs(organisationId)
  )?.data?.data;
  agriculteurs.value = (await OrganisationService.getAgriculteurs(organisationId))?.data?.data;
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
      <base-table :fields="fields" :data="computedDemandes" no-data="Aucune demande">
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
