<script setup>
import { computed, ref } from 'vue';
import ReferenceService from '../api/ReferenceService';
import useNotification from '../composables/useNotification';
import OrganisationService from '../api/OrganisationService';
import useModal from '../composables/useModal';
import DemandeService from '../api/DemandeService';

const file = ref(null);
const error = ref(null);
const data = ref(null);

const organisations = ref([]);
const demandes = ref([]);
const references = ref([]);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));
DemandeService.getDemandes().then(({ data }) => (demandes.value = data.data));
ReferenceService.getReferences().then(({ data }) => (references.value = data.data));

const awn = useNotification();
const { show, close } = useModal();

const handleFileChange = (event) => {
  file.value = event.target.files[0];
};

const uploadReference = async () => {
  if (!file.value) return;

  error.value = null;

  try {
    show('ModalChargement');
    const response = await ReferenceService.uploadReference(file.value);
    ReferenceService.getReferences().then(({ data }) => (references.value = data.data));
    close();
    data.value = response.data.data;
  } catch (err) {
    awn.alert(err.response?.data?.message || 'Le chargement a échoué.');
    error.value = err.response?.data?.message || 'Le chargement a échoué.';
  }
};

const computedDemandes = computed(() => {
  return demandes.value.map((d) => ({
    ...d,
    organisation: organisations.value.find((o) => o.id === d.organisation_id)?.nom,
    statut_desc: { 1: 'A traiter', 2: 'Traitée' }[d.statut],
  }));
});

const fields = [
  { title: 'Date', key: 'soumise', type: 'datetime' },
  { title: 'Organisation', key: 'organisation' },
  { title: 'Statut', key: 'statut_desc' },
  { title: 'Actions', slot: 'actions' },
];
</script>

<template>
  <div class="row">
    <div class="col-8">
      <base-card>
        <template #header>
          <h2>Demandes</h2>
        </template>
        <template #body-table>
          <base-table :loading="loading" :fields="fields" :data="computedDemandes">
            <template #actions="{ rowData }">
              <router-link
                :to="{
                  name: 'dashboard-organisation',
                  params: { organisationId: rowData.organisation_id },
                }"
                class="btn btn-sm btn-outline-primary"
              >
                <font-awesome-icon :icon="['far', 'eye']" />
              </router-link>
            </template>
          </base-table>
        </template>
      </base-card>
    </div>
    <div class="col-4">
      <base-card>
        <template #header>
          <h2>Référence RTA</h2>
        </template>
        <template #body>
          <div>
            <p>
              Dernière chargement:
              <strong>
                <span v-if="references.length > 0">
                  {{ new Date(references[0].created_at).toLocaleString('fr-CH').slice(0, 16) }}
                </span>
                <span v-else>Jamais</span>
              </strong>
            </p>
          </div>
          <form @submit.prevent="uploadReference" method="POST" enctype="multipart/form-data">
            <div class="input-group">
              <input
                class="form-control"
                @change="handleFileChange"
                type="file"
                name="file"
                accept=".csv"
              />
            </div>
            <button class="btn btn-primary w-100 mt-3" type="submit">Charger</button>
          </form>
        </template>
      </base-card>
    </div>
  </div>
</template>
