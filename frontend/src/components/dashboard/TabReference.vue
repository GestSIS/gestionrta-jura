<script setup>
import { ref, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import ReferenceViewer from '../ReferenceViewer.vue';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const loading = ref(true);
const organisation = ref({});
const reference = ref({ sapeurs: [] });

watchEffect(async () => {
  loading.value = true;
  organisation.value = (await OrganisationService.getOrganisation(organisationId))?.data?.data;
  reference.value = (await OrganisationService.getReference(organisationId))?.data?.data;
  loading.value = false;
});
</script>

<template>
  <base-card>
    <template #header>
      <div>
        <h5>{{ organisation?.nom }}</h5>
        <span v-if="reference.created_at">
          Données d'alarmes au
          <em>{{
            new Date(reference?.updated_at ?? reference?.created_at)
              .toLocaleString('fr-CH')
              .slice(0, 16)
          }}</em>
        </span>
      </div>
    </template>
    <template #body-table>
      <reference-viewer :reference="reference" />
    </template>
  </base-card>
</template>
