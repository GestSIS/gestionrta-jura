<script setup>
import { computed } from 'vue';
import { groupedByData } from '../tools';
import MoyenContact from './MoyenContact.vue';
import { flattenAgriculteurs } from '../composables/useAgriculteurComparator.js';

const props = defineProps({
  agriculteurs: {
    type: Object,
    required: true,
  },
  loading: {
    type: Boolean,
    default: () => false,
  },
});

const computedAgriculteurs = computed(() => {
  const grouped = groupedByData(props.agriculteurs, 'communes');

  return Object.fromEntries(
    Object.entries(grouped).map(([key, value]) => {
      return [key, flattenAgriculteurs(value)];
    }),
  );
});

const fields = [
  { title: 'Priorité', key: 'globalTri' },
  { title: 'Nom', key: 'agriculteur' },
  { title: 'Capacité', key: 'capacites', slot: 'capacites' },
  { title: 'Lieu-dit', key: 'lieudit' },
  { title: 'Contacts', key: 'moyenContact', slot: 'contacts' },
];
</script>

<template>
  <div v-if="props.loading" class="p-3 d-flex justify-content-center">
    <div class="spinner-border" role="status">
      <span class="visually-hidden">Chargement...</span>
    </div>
  </div>
  <div
    v-show="!props.loading"
    v-for="(agriculteurs, communes) in computedAgriculteurs"
    :key="communes"
  >
    <h5 class="ms-3 mt-2">{{ communes.toUpperCase() }}</h5>
    <base-table
      :fields="fields"
      :data="agriculteurs"
      :selectable="false"
      no-data="Aucun agriculteur dans cette liste"
      :hideDownload="true"
    >
      <template #capacites="{ rowData }">
        <span>
          {{ rowData.capacites.map((c) => c.capacite + ' litres').join(', ') }}
        </span>
      </template>
      <template #contacts="{ rowData }">
        <MoyenContact :moyenContact="rowData.moyen_contact" />
      </template>
    </base-table>
  </div>
</template>
