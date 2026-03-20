<script setup>
import { computed, ref, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import { groupedByData } from '../../tools';
import MoyenContact from '../MoyenContact.vue';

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
  const grouped = groupedByData(agriculteurs.value, 'communes');
  const flattened = Object.fromEntries(
    Object.entries(grouped).map(([key, value]) => {
      const mapped = value.map((agriculteur) => {
        const reference = referenceAgriculteurs.value.find(
          (ref) => ref.id === agriculteur.reference_agriculteur_id,
        );
        return {
          ...agriculteur,
          capacites: reference ? reference.capacites : [],
        };
      });

      return [key, mapped];
    }),
  );
  return flattened;
});

const fields = [
  { title: 'Tri', key: 'tri' },
  { title: 'Nom', key: 'agriculteur' },
  { title: 'Capacité', key: 'capacites', slot: 'capacites' },
  { title: 'Lieu-dit', key: 'lieudit' },
  { title: 'Contacts', key: 'moyensContact', slot: 'contacts' },
  { title: 'Actions', slot: 'actions' },
];
</script>

<template>
  <base-card>
    <template #header>
      <h5>{{ organisation?.nom }}</h5>
    </template>
    <template #body v-if="Object.keys(computedAgriculteurs).length === 0">
      Aucun agriculteur pour cette organisation
    </template>
    <template #body-table v-else>
      <div v-for="(agriculteurs, communes) in computedAgriculteurs" :key="communes">
        <h5 class="ms-3 mt-2">{{ communes }}</h5>
        <base-table
          :fields="fields"
          :data="agriculteurs"
          no-data="Aucun agriculteur dans cette liste"
        >
          <template #capacites="{ rowData }">
            {{ rowData.capacites.map((c) => c.capacite + ' litres').join(', ') }}
          </template>
          <template #contacts="{ rowData }">
            <ol class="mb-0">
              <li v-for="contact in rowData.moyens_contact" :key="contact.id">
                <MoyenContact :moyenContact="contact" />
              </li>
            </ol>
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
