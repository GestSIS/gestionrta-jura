<script setup>
import { computed, ref, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import { groupedByData } from '../../tools';
import MoyenContact from '../MoyenContact.vue';
import { formatPhoneNumber } from '../../composables/usePhoneFormatter';
import AgriculteurViewer from '../AgriculteurViewer.vue';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const loading = ref(true);
const referenceAgriculteurs = ref([]);
const organisation = ref(null);

watchEffect(async () => {
  loading.value = true;
  organisation.value = (await OrganisationService.getOrganisation(organisationId))?.data?.data;
  referenceAgriculteurs.value = (
    await OrganisationService.getReferenceAgriculteurs(organisationId)
  )?.data?.data;
  loading.value = false;
});

const latestModification = computed(() => {
  return referenceAgriculteurs.value.reduce((latest, current) => {
    const latestDate = new Date(latest.updated_at ?? latest.created_at);
    const currentDate = new Date(current.updated_at ?? current.created_at);
    return currentDate > latestDate ? current : latest;
  }, referenceAgriculteurs.value[0] || {});
});
</script>

<template>
  <base-card>
    <template #header>
      <h5>{{ organisation?.nom }}</h5>
      <span>
        Données d'alarmes au
        <em v-if="latestModification.updated_at ?? latestModification.created_at">{{
          new Date(latestModification.updated_at ?? latestModification.created_at)
            .toLocaleString('fr-CH')
            .slice(0, 16)
        }}</em>
      </span>
    </template>
    <template #body-table>
      <agriculteur-viewer :agriculteurs="referenceAgriculteurs" />
    </template>
  </base-card>
</template>
