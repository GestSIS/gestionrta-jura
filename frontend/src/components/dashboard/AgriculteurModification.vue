<script setup>
import { computed, ref, onWatcherCleanup, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import MoyenContact from '../MoyenContact.vue';

import { compare } from '../../composables/useAgriculteurComparator.js';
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
  // Ignore les réponses d'un chargement remplacé (navigation précédent/suivant rapide)
  let cancelled = false;
  onWatcherCleanup(() => (cancelled = true));
  const id = organisationId;

  loading.value = true;
  const [organisationRes, referenceAgriculteursRes, agriculteursRes] = await Promise.all([
    OrganisationService.getOrganisation(id),
    OrganisationService.getReferenceAgriculteurs(id),
    OrganisationService.getAgriculteurs(id),
  ]);
  if (cancelled) return;
  organisation.value = organisationRes?.data?.data;
  referenceAgriculteurs.value = referenceAgriculteursRes?.data?.data;
  agriculteurs.value = agriculteursRes?.data?.data;
  loading.value = false;
});

const computedAgriculteurs = computed(() => {
  return Object.fromEntries(
    Object.entries(compare(referenceAgriculteurs.value, agriculteurs.value)).map(([key, value]) => {
      return [
        key,
        value.filter(
          (a) =>
            !afficherModifsUniquement.value || a.isNew || a.isMoved || a.isModified || a.isRemoved,
        ),
      ];
    }),
  );
});

const rowClassFormatter = (rowData, selected) => {
  if (rowData.isNew) return 'table-success';
  if (rowData.isRemoved) return 'table-danger text-decoration-line-through';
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
        <h5 class="ms-3 mt-2">{{ communes.toUpperCase() }}</h5>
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
