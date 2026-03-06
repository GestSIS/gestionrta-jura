<script setup>
import { computed, ref } from 'vue';
import { groupedByData } from '../tools/index.js';
import useModal from '../composables/useModal.js';
import useAuth from '../composables/useAuth.js';
import OrganisationService from '../api/OrganisationService.js';
import AgriculteurService from '../api/AgriculteurService.js';
import ReferenceAgriculteurService from '../api/ReferenceAgriculteurService.js';
import { faEarListen } from '@fortawesome/free-solid-svg-icons';
import MoyenContact from '../components/MoyenContact.vue';

const { isAdmin, user } = useAuth();

const loading = ref(true);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const agriculteurs = ref([]);
const references = ref([]);
const organisations = ref([]);
const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    await AgriculteurService.getAgriculteurs().then(({ data }) => (agriculteurs.value = data.data));
    await ReferenceAgriculteurService.getReferences().then(
      ({ data }) => (references.value = data.data),
    );
    loading.value = false;
  }
};
loadData(true);

const computedAgriculteurs = computed(() => {
  const indexedAgriculteurs = groupedByData(references.value, 'organisation_id');
  console.log(indexedAgriculteurs);
  return Object.fromEntries(
    Object.entries(indexedAgriculteurs).map(([orgId, agriculteurs]) => {
      return [orgId, groupedByData(agriculteurs, 'communes')];
    }),
  );
});

const { confirm, show } = useModal();

const fields = [
  { title: 'Nom', key: 'agriculteur' },
  { title: 'Lieu-dit', key: 'lieudit' },
  { title: 'Capacité', key: 'capacites', slot: 'capacites' },
  { title: 'Contacts', key: 'moyensContact', slot: 'contacts' },
];
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card v-for="(liste, organisationId) in computedAgriculteurs" :key="organisationId">
        <template #header>
          <h2>{{ organisations.find((o) => o.id == organisationId)?.nom }}</h2>
          <button
            v-if="isAdmin"
            type="button"
            class="btn btn-outline-primary"
            @click="ajoutFichiers()"
          >
            Ajouter
          </button>
        </template>
        <template #body-table>
          <div v-for="(agriculteurs, communes) in liste" :key="communes">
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
            </base-table>
          </div>
        </template>
      </base-card>
    </div>
  </div>
</template>
