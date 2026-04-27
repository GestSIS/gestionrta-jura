<script setup>
import { computed, ref, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import { groupedByData } from '../../tools';
import MoyenContact from '../MoyenContact.vue';
import { formatPhoneNumber } from '../../composables/usePhoneFormatter';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const afficherModifsUniquement = ref(true);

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
        ]
          .filter((a) => a !== null)
          .filter((a) => !afficherModifsUniquement.value || a.isNew || a.isMoved || a.isRemoved);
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
];
</script>

<template>
  <base-card>
    <template #header>
      <h5>{{ organisation?.nom }}</h5>
      <div class="form-check form-switch">
        <input
          class="form-check-input"
          type="checkbox"
          role="switch"
          id="switchCheckChecked"
          v-model="afficherModifsUniquement"
        />
        <label class="form-check-label" for="switchCheckChecked"
          >Afficher uniquement les modifications à effectuer</label
        >
      </div>
    </template>
    <template #body v-if="loading || Object.keys(computedAgriculteurs).length === 0">
      <div v-if="loading" class="p-3 d-flex justify-content-center">
        <div class="spinner-border" role="status">
          <span class="visually-hidden">Chargement...</span>
        </div>
      </div>
      <div v-else>Aucune modification à effectuer sur les agriculteurs de cette organisation.</div>
    </template>
    <template #body-table v-else>
      <div v-for="(agriculteurs, communes) in computedAgriculteurs" :key="communes">
        <h5 class="ms-3 mt-2">{{ communes }}</h5>
        <base-table
          :fields="fields"
          :data="agriculteurs"
          :selectable="false"
          :rowClass="rowClassFormatter"
          no-data="Aucune modification à effectuer pour cette liste"
          :loading="loading"
        >
          <template #globalTri="{ rowData }">
            <span :class="{ 'text-warning': rowData.isMoved }">
              <em v-if="rowData.isMoved">{{ rowData.previous.globalTri }} → </em>
              {{ rowData.globalTri }}
            </span>
          </template>
          <template #genericCompare="{ rowData, key }">
            <span
              :class="{
                'text-warning':
                  !(rowData.isRemoved || rowData.isNew) && rowData[key] !== rowData.previous?.[key],
              }"
            >
              {{ rowData[key] }}
            </span>
          </template>
          <template #capacites="{ rowData }">
            <span
              :class="{
                'text-warning':
                  !(rowData.isRemoved || rowData.isNew) &&
                  rowData.capacites.map((c) => c.capacite).join(',') !==
                    rowData.previous?.capacites?.map((c) => c.capacite).join(','),
              }"
            >
              {{ rowData.capacites.map((c) => c.capacite + ' litres').join(', ') }}
            </span>
          </template>
          <template #contacts="{ rowData }">
            <MoyenContact :moyenContact="rowData.moyen_contact" />
          </template>
          <template #actions="{ rowData }">
            <button
              type="button"
              class="btn btn-sm btn-outline-primary border-0"
              @click="update(rowData)"
            >
              <font-awesome-icon :icon="['far', 'edit']" />
            </button>
            <button
              type="button"
              class="btn btn-sm btn-outline-danger border-0"
              @click="remove(rowData)"
            >
              <font-awesome-icon :icon="['far', 'trash-alt']" />
            </button>
          </template>
        </base-table>
      </div>
    </template>
  </base-card>
</template>
