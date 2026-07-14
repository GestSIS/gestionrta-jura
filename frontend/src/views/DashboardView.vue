<script setup>
import { computed, ref } from 'vue';
import ReferenceService from '../api/ReferenceService';
import useNotification from '../composables/useNotification';
import OrganisationService from '../api/OrganisationService';
import useModal from '../composables/useModal';
import DemandeService from '../api/DemandeService';
import ReferenceAgriculteurService from '../api/ReferenceAgriculteurService';
import AgriculteurService from '../api/AgriculteurService';
import { groupedByData } from '../tools';
import { compare } from '../composables/useAgriculteurComparator';

const file = ref(null);
const fileAgriculteurs = ref(null);
const error = ref(null);
const data = ref(null);

const organisations = ref([]);
const demandes = ref([]);
const agriculteurs = ref([]);
const references = ref([]);
const referencesAgriculteurs = ref([]);

const loading = ref(true);

Promise.all([
  OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data)),
  DemandeService.getDemandes().then(({ data }) => (demandes.value = data.data)),
  AgriculteurService.getAgriculteurs().then(({ data }) => (agriculteurs.value = data.data)),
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
  const groupedAgriculteurs = groupedByData(agriculteurs.value, 'organisation_id');
  const groupedAgriculteurReference = groupedByData(
    referencesAgriculteurs.value,
    'organisation_id',
  );
  const orgs = organisations.value.map((o) => {
    const compared = compare(
      groupedAgriculteurReference[o.id] ?? [],
      groupedAgriculteurs[o.id] ?? [],
    );

    const latestDemande = computedDemandes.value.find((d) => d.organisation_id === o.id);
    return {
      ...o,
      date: latestDemande ? latestDemande.soumise : null,
      statut: latestDemande ? latestDemande.statut : null,
      statut_desc: latestDemande ? latestDemande.statut_desc : 'En attente',
      agri_date:
        (groupedAgriculteurs[o.id] ?? [])
          .map((a) => new Date(a.updated_at ?? a.created_at))
          .sort((a, b) => b - a)[0] ?? null,
      agri_statut: Object.values(compared)
        .flat()
        .filter((s) => s.isNew || s.isMoved || s.isModified || s.isRemoved).length,
    };
  });

  // Fonction helper pour normaliser les dates (sans les secondes)
  const normalizeDate = (date) => {
    if (!date) return 0;
    const d = new Date(date);
    d.setSeconds(0, 0); // Réinitialise aussi les millisecondes
    return d.getTime();
  };

  orgs.sort((a, b) => {
    const dateA = normalizeDate(a.date);
    const dateB = normalizeDate(b.date);
    const agriDateA = normalizeDate(a.agri_date);
    const agriDateB = normalizeDate(b.agri_date);

    const latestDateA = Math.max(dateA, agriDateA);
    const latestDateB = Math.max(dateB, agriDateB);

    // Tri par date la plus récente, puis par date la plus ancienne en cas d'égalité
    const latestDiff = latestDateB - latestDateA;
    if (latestDiff !== 0) return latestDiff;

    const earliestDateA = Math.min(dateA, agriDateA);
    const earliestDateB = Math.min(dateB, agriDateB);
    return earliestDateB - earliestDateA;
  });

  return orgs;
});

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
