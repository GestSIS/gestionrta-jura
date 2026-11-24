<script setup>
import { ref } from 'vue';
import ReferenceService from '../api/ReferenceService';
import useNotification from '../composables/useNotification';
import useModal from '../composables/useModal';
import ReferenceAgriculteurService from '../api/ReferenceAgriculteurService';
import useDashboardOrganisations from '../composables/useDashboardOrganisations';

const file = ref(null);
const fileAgriculteurs = ref(null);
const error = ref(null);
const data = ref(null);

const {
  loading,
  references,
  referencesAgriculteurs,
  computedOrganisations,
  reloadReferences,
  reloadReferencesAgriculteurs,
} = useDashboardOrganisations();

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
    reloadReferences();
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
    reloadReferencesAgriculteurs();
    close();
    data.value = response.data.data;
    awn.success('Le fichier a été chargé avec succès.');
  } catch (err) {
    close();
    awn.alert(err.response?.data?.message || 'Le chargement a échoué.');
    error.value = err.response?.data?.message || 'Le chargement a échoué.';
  }
};

const fields = [
  { title: 'Organisation', key: 'nom' },
  { title: 'Demande', slot: 'demande' },
  { title: 'Agriculteur', slot: 'agriculteur' },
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
          <base-table :loading="loading" :fields="fields" :data="computedOrganisations">
            <template #demande="{ rowData }">
              <span
                class="badge"
                :class="{
                  'bg-primary': (rowData.statut ?? 0) === 0,
                  'bg-danger': rowData.statut === 1,
                  'bg-warning': rowData.statut === 2,
                  'bg-success': rowData.statut === 3,
                }"
                >{{ rowData.statut_desc }}</span
              >
              <span v-if="rowData.date">
                <br />
                {{ new Date(rowData.date).toLocaleString('fr-CH').slice(0, 16) }}
              </span>
            </template>
            <template #agriculteur="{ rowData }">
              <span class="badge bg-primary" v-if="rowData.agri_date === null">Sans liste</span>
              <span
                v-else
                class="badge"
                :class="{
                  'bg-danger': rowData.agri_date !== null && rowData.agri_statut > 0,
                  'bg-success': rowData.agri_date !== null && rowData.agri_statut === 0,
                }"
                >{{ rowData.agri_statut > 0 ? 'A traiter' : 'Synchronisé' }}</span
              >
              <span v-if="rowData.agri_date">
                <br />
                {{ new Date(rowData.agri_date).toLocaleString('fr-CH').slice(0, 16) }}
              </span>
            </template>
            <template #actions="{ rowData }">
              <router-link
                :to="{
                  name: 'dashboard-sapeurs',
                  params: { organisationId: rowData.id },
                }"
                class="btn btn-sm btn-outline-primary"
                aria-label="Voir le détail de l'organisation"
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
