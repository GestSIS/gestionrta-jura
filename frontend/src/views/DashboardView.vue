<script setup>
import { computed, ref } from 'vue';
import ReferenceService from '../api/ReferenceService';
import useNotification from '../composables/useNotification';
import OrganisationService from '../api/OrganisationService';
import useModal from '../composables/useModal';
import DemandeService from '../api/DemandeService';
import ReferenceAgriculteurService from '../api/ReferenceAgriculteurService';

const file = ref(null);
const fileAgriculteurs = ref(null);
const error = ref(null);
const data = ref(null);

const organisations = ref([]);
const demandes = ref([]);
const references = ref([]);
const referencesAgriculteurs = ref([]);

const loading = ref(true);

Promise.all([
  OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data)),
  DemandeService.getDemandes().then(({ data }) => (demandes.value = data.data)),
  ReferenceService.getReferences().then(({ data }) => (references.value = data.data)),
  ReferenceAgriculteurService.getReferences().then(
    ({ data }) => (referencesAgriculteurs.value = data.data),
  ),
]).then(() => (loading.value = false));

const awn = useNotification();
const { show, close } = useModal();

const handleFileChange = (event) => {
  file.value = event.target.files[0];
};
const handleFileChangeAgriculteurs = (event) => {
  fileAgriculteurs.value = event.target.files[0];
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
    awn.success('Le fichier a été chargé avec succès.');
  } catch (err) {
    close();
    awn.alert(err.response?.data?.message || 'Le chargement a échoué.');
    error.value = err.response?.data?.message || 'Le chargement a échoué.';
  }
};

const uploadReferenceAgriculteurs = async () => {
  if (!fileAgriculteurs.value) return;

  error.value = null;

  try {
    show('ModalChargement');
    const response = await ReferenceAgriculteurService.uploadReference(fileAgriculteurs.value);
    ReferenceAgriculteurService.getReferences().then(
      ({ data }) => (referencesAgriculteurs.value = data.data),
    );
    close();
    data.value = response.data.data;
    awn.success('Le fichier a été chargé avec succès.');
  } catch (err) {
    close();
    awn.alert(err.response?.data?.message || 'Le chargement a échoué.');
    error.value = err.response?.data?.message || 'Le chargement a échoué.';
  }
};

const computedDemandes = computed(() => {
  return demandes.value.map((d) => ({
    ...d,
    organisation: organisations.value.find((o) => o.id === d.organisation_id)?.nom,
    statut_desc: { 1: 'A traiter', 2: 'Traitement en cours', 3: 'Traitée' }[d.statut],
  }));
});

const computedOrganisations = computed(() => {
  const orgs = organisations.value.map((o) => {
    const latestDemande = computedDemandes.value.find((d) => d.organisation_id === o.id);
    return {
      ...o,
      date: latestDemande ? latestDemande.soumise : null,
      statut: latestDemande ? latestDemande.statut : null,
      statut_desc: latestDemande ? latestDemande.statut_desc : 'En attente',
    };
  });

  orgs.sort((a, b) => {
    const dateA = a.date ? new Date(a.date) : new Date(0);
    const dateB = b.date ? new Date(b.date) : new Date(0);
    return dateB - dateA;
  });

  return orgs;
});

const rowClass = (rowData) => {
  switch (rowData.statut) {
    case 1:
      return 'table-danger';
    case 2:
      return 'table-warning';
    default:
      return '';
  }
};
const fields = [
  { title: 'Organisation', key: 'nom' },
  { title: 'Dernière demande', key: 'date', type: 'datetime' },
  { title: 'Statut', key: 'statut_desc' },
  { title: 'Actions', slot: 'actions' },
];
</script>

<template>
  <div class="row">
    <div class="col-8">
      <base-card>
        <template #header>
          <h2>Tableau de bord</h2>
        </template>
        <template #body-table>
          <base-table
            :loading="loading"
            :fields="fields"
            :data="computedOrganisations"
            :rowClass="rowClass"
          >
            <template #actions="{ rowData }">
              <router-link
                :to="{
                  name: 'dashboard-sapeurs',
                  params: { organisationId: rowData.id },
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
              Dernier chargement:
              <strong>
                <span v-if="references.length > 0">
                  {{ new Date(references[0].updated_at).toLocaleString('fr-CH').slice(0, 16) }}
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
      <base-card>
        <template #header>
          <h2>Référence Agriculteurs</h2>
        </template>
        <template #body>
          <div>
            <p>
              Dernier chargement:
              <strong>
                <span v-if="referencesAgriculteurs.length > 0">
                  {{
                    new Date(referencesAgriculteurs[0].updated_at)
                      .toLocaleString('fr-CH')
                      .slice(0, 16)
                  }}
                </span>
                <span v-else>Jamais</span>
              </strong>
            </p>
          </div>
          <form
            @submit.prevent="uploadReferenceAgriculteurs"
            method="POST"
            enctype="multipart/form-data"
          >
            <div class="input-group">
              <input
                class="form-control"
                @change="handleFileChangeAgriculteurs"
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
