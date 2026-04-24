<script setup>
import { computed, ref } from 'vue';
import { groupedByData } from '../tools';
import MoyenContact from './MoyenContact.vue';
// import { formatPhoneNumber } from './composables/usePhoneFormatter';

const props = defineProps({
  agriculteurs: {
    type: Object,
    required: true,
  },
});

const flattenAgriculteurs = (agriculteurs) => {
  return agriculteurs
    .flatMap((agriculteur) =>
      agriculteur.moyens_contact.map((moyen) => ({
        ...agriculteur,
        moyen_contact: moyen,
      })),
    )
    .map((agriculteur, index) => ({ ...agriculteur, globalTri: index + 1 }));
};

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
  <div v-for="(agriculteurs, communes) in computedAgriculteurs" :key="communes">
    <h5 class="ms-3 mt-2">{{ communes }}</h5>
    <base-table
      :fields="fields"
      :data="agriculteurs"
      :selectable="false"
      no-data="Aucun agriculteur dans cette liste"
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
