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

const tab = ref('modifications');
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
  const grouped = groupedByData(agriculteurs.value, 'communes');
  const groupedReference = groupedByData(referenceAgriculteurs.value, 'communes');

  const flattened = Object.fromEntries(
    Object.entries(grouped).map(([key, value]) => {
      const flattenedAgriculteurs = flattenAgriculteurs(value);
      const flattenedReference = flattenAgriculteurs(groupedReference[key] || []);

      const previousNums = Object.fromEntries(
        flattenedReference.map((a) => [formatPhoneNumber(a.moyen_contact.numero), a]),
      );
      const newNums = Object.fromEntries(
        flattenedAgriculteurs.map((a) => [formatPhoneNumber(a.moyen_contact.numero), a]),
      );

      const nb = Math.max(flattenedAgriculteurs.length, flattenedReference.length);
      const compared = Array.from({ length: nb }, (n, i) => i).flatMap((i) => {
        const agriculteur = flattenedAgriculteurs[i] ?? null;
        const previous = flattenedReference[i] ?? null;

        const previousNum =
          agriculteur !== null
            ? (previousNums[formatPhoneNumber(agriculteur.moyen_contact.numero)]?.globalTri ?? null)
            : null;
        const newNum =
          previous !== null
            ? (newNums[formatPhoneNumber(previous.moyen_contact.numero)]?.globalTri ?? null)
            : null;

        const isMoved =
          agriculteur !== null && previousNum !== null && previousNum !== agriculteur.globalTri;
        const isNew = agriculteur !== null && previousNum === null;

        return [
          agriculteur !== null
            ? {
                ...agriculteur,
                isNew,
                isMoved,
                previous: previousNums[formatPhoneNumber(agriculteur.moyen_contact.numero)] ?? null,
              }
            : null,
          previous !== null && newNum === null
            ? { ...previous, isNew: false, isMoved: false, isRemoved: true }
            : null,
        ].filter((a) => a !== null);
      });

      return [key, compared];
    }),
  );
  return flattened;
});

const rowClassFormatter = (rowData, selected) => {
  if (rowData.isNew) return 'table-success';
  if (rowData.isRemoved) return 'table-danger';
  return '';
};

const fields = [
  { title: 'Priorité', key: 'globalTri', slot: 'globalTri' },
  { title: 'Nom', key: 'agriculteur', slot: 'genericCompare' },
  { title: 'Capacité', key: 'capacites', slot: 'capacites' },
  { title: 'Lieu-dit', key: 'lieudit', slot: 'genericCompare' },
  { title: 'Contacts', key: 'moyenContact', slot: 'contacts' },
  // { title: 'Actions', slot: 'actions' },
];
</script>

<template>
  <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-agriculteurs' }"
        exact-active-class="active"
        class="nav-link"
        >Modifications</router-link
      >
    </li>
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-agriculteurs-reference' }"
        exact-active-class="active"
        class="nav-link"
        >Document de commandement</router-link
      >
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="home-tab">
      <router-view />
    </div>
  </div>
</template>
