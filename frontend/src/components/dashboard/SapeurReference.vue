<script setup>
import { ref, onWatcherCleanup, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import ReferenceViewer from '../ReferenceViewer.vue';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const loading = ref(true);
const reference = ref({ sapeurs: [] });
const organisation = ref(null);

watchEffect(async () => {
  // Ignore les réponses d'un chargement remplacé (navigation précédent/suivant rapide)
  let cancelled = false;
  onWatcherCleanup(() => (cancelled = true));
  const id = organisationId;

  loading.value = true;
  const [organisationRes, referenceRes] = await Promise.all([
    OrganisationService.getOrganisation(id),
    OrganisationService.getReference(id),
  ]);
  if (cancelled) return;
  organisation.value = organisationRes?.data?.data;
  reference.value = referenceRes?.data?.data;
  loading.value = false;
});
</script>

<template>
  <base-card>
    <template #header>
      <h5>{{ organisation?.nom }}</h5>
      <span v-if="reference.created_at">
        Données d'alarmes au
        <em>{{
          new Date(reference?.updated_at ?? reference?.created_at)
            .toLocaleString('fr-CH')
            .slice(0, 16)
        }}</em>
      </span>
    </template>
    <template #body-table>
      <reference-viewer :loading="loading" :reference="reference" />
    </template>
  </base-card>
</template>
