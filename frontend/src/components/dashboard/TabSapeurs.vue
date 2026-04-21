<script setup>
import { computed, ref, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import DemandeService from '../../api/DemandeService';
import DemandeComparator from '../DemandeComparator.vue';
import { formatPhoneNumber } from '../../composables/usePhoneFormatter';
import ReferenceViewer from '../ReferenceViewer.vue';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const tab = ref('modifications');
const afficherAll = ref(false);

const loading = ref(true);
const reference = ref({ sapeurs: [] });
const referenceAgriculteurs = ref([]);
const latestDemande = ref({});
const demandes = ref([]);
const organisation = ref(null);
const agriculteurs = ref([]);

const validateSapeur = async (sapeur) => {
  const sap = (await DemandeService.validateSapeur(sapeur.id, true))?.data?.data;
  // TODO: changer statut de la demande si le statut est à traiter
  latestDemande.value.sapeurs = latestDemande.value.sapeurs.map((s) =>
    s.id === sapeur.id ? sap : s,
  );
  reference.value.sapeurs = reference.value.sapeurs.map((s) => (s.id === sapeur.id ? sap : s));
};

watchEffect(async () => {
  loading.value = true;
  organisation.value = (await OrganisationService.getOrganisation(organisationId))?.data?.data;
  reference.value = (await OrganisationService.getReference(organisationId))?.data?.data;
  latestDemande.value = (await OrganisationService.getLatestDemande(organisationId))?.data?.data;
  demandes.value = (await OrganisationService.getDemandes(organisationId))?.data?.data;
  referenceAgriculteurs.value = (
    await OrganisationService.getReferenceAgriculteurs(organisationId)
  )?.data?.data;
  agriculteurs.value = (await OrganisationService.getAgriculteurs(organisationId))?.data?.data;
  loading.value = false;
});

const computedDemande = computed(() => ({
  ...latestDemande.value,
  sapeurs: latestDemande.value.sapeurs.map((s) => ({
    ...s,
    uuid: `${s.nom}_${s.prenom}_${s.date_naissance}`.toLowerCase(),
    moyens_contact: s.moyens_contact
      .map((m) => ({ ...m, numero: formatPhoneNumber(m.numero) }))
      .sort((a, b) => (a.type + a.numero).localeCompare(b.type + b.numero)),
  })),
}));

const computedReference = computed(() => {
  // Foreach sapeur, check if another uuid exist in demande. If No, try to match with previously unmatch demande sapeur with 2 out of the 3 fields nom, prenom et date_naissance
  const sapeurs = reference.value.sapeurs.map((s) => ({
    ...s,
    uuid: `${s.nom}_${s.prenom}_${s.date_naissance}`.toLowerCase(),
    moyens_contact: s.moyens_contact
      .map((m) => ({ ...m, numero: formatPhoneNumber(m.numero) }))
      .sort((a, b) => (a.type + a.numero).localeCompare(b.type + b.numero)),
  }));

  const unmatchedDemandeSapeurs = computedDemande.value.sapeurs.filter(
    (ds) => !sapeurs.some((s) => s.uuid === ds.uuid),
  );

  const usedIds = new Set();
  const matchedSapeurs = sapeurs.map((s) => {
    if (computedDemande.value.sapeurs.some((ds) => ds.uuid === s.uuid)) {
      return s;
    }
    const fuzzyMatch = unmatchedDemandeSapeurs.find((ds) => {
      if (usedIds.has(ds.id)) return false;
      const fields = [
        s.nom.toLowerCase() === ds.nom.toLowerCase(),
        s.prenom.toLowerCase() === ds.prenom.toLowerCase(),
        s.date_naissance === ds.date_naissance,
      ];
      return fields.filter(Boolean).length >= 2;
    });
    if (fuzzyMatch) {
      usedIds.add(fuzzyMatch.id);
      return { ...s, uuid: fuzzyMatch.uuid };
    }
    return s;
  });

  return {
    ...reference.value,
    sapeurs: matchedSapeurs,
  };
});

const computedDemandes = computed(() => {
  return demandes.value.map((d) => ({
    ...d,
    statut_desc: { 1: 'A traiter', 2: 'Traitement en cours', 3: 'Traitée' }[d.statut],
  }));
});

const setStatut = async (event) => {
  const newStatut = parseInt(event.target.value);
  if (latestDemande.value.statut === newStatut) return;

  demandes.value
    .filter((d) => d.statut !== 3 && d.id !== latestDemande.value.id)
    .forEach(async (d) => {
      const { data: updatedDemande } = await DemandeService.updateDemandeStatut({
        id: d.id,
        statut: newStatut,
      });
      d.statut = updatedDemande.data.statut;
      d.en_traitement = updatedDemande.data.en_traitement;
      d.traitee = updatedDemande.data.traitee;
    });

  const { data: updatedDemande } = await DemandeService.updateDemandeStatut({
    id: latestDemande.value.id,
    statut: newStatut,
  });
  latestDemande.value.statut = updatedDemande.data.statut;
  latestDemande.value.en_traitement = updatedDemande.data.en_traitement;
  latestDemande.value.traitee = updatedDemande.data.traitee;

  demandes.value = demandes.value.map((d) =>
    d.id === latestDemande.value.id
      ? {
          ...d,
          statut: latestDemande.value.statut,
          en_traitement: latestDemande.value.en_traitement,
          traitee: latestDemande.value.traitee,
        }
      : d,
  );
};

const fields = [
  { title: 'Soumise le', key: 'soumise', type: 'datetime' },
  { title: 'Traitement en cours le', key: 'en_traitement', type: 'datetime' },
  { title: 'Traitée le', key: 'traitee', type: 'datetime' },
  { title: 'Statut', key: 'statut_desc' },
  { title: 'Actions', slot: 'actions' },
];
</script>

<template>
  <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <button
        class="nav-link"
        :class="{ active: tab === 'modifications' }"
        id="modifications-tab"
        type="button"
        role="tab"
        aria-controls="modifications"
        aria-selected="false"
        @click="tab = 'modifications'"
      >
        Modifications
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button
        class="nav-link"
        :class="{ active: tab === 'historique' }"
        id="historique-tab"
        type="button"
        role="tab"
        aria-controls="historique"
        aria-selected="false"
        @click="tab = 'historique'"
      >
        Historique des demandes
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button
        class="nav-link"
        :class="{ active: tab === 'reference' }"
        id="reference-tab"
        type="button"
        role="tab"
        aria-controls="reference"
        aria-selected="false"
        @click="tab = 'reference'"
      >
        Document de commandement
      </button>
    </li>
  </ul>
  <div class="tab-content">
    <div
      class="tab-pane fade show"
      :class="{ 'show active': tab === 'modifications' }"
      id="home"
      role="tabpanel"
      aria-labelledby="home-tab"
    >
      <base-card>
        <template #header>
          <div>
            <h5>{{ organisation?.nom }}</h5>
            <em>{{ organisation?.complement }}</em>
          </div>
          <span v-if="latestDemande"
            >Demande soumise le:
            <em>{{
              new Date(latestDemande.soumise).toLocaleString('fr-CH').slice(0, 16)
            }}</em></span
          >
          <div class="form-check form-switch">
            <input
              class="form-check-input"
              type="checkbox"
              role="switch"
              id="switchCheckChecked"
              v-model="afficherAll"
            />
            <label class="form-check-label" for="switchCheckChecked"
              >Afficher les modifications traitées</label
            >
          </div>
          <div>
            <div class="input-group">
              <label for="statut" class="input-group-text">Statut</label>
              <select
                name="statut"
                class="form-select"
                aria-label="Statut de la demande"
                :value="latestDemande?.statut"
                @click="setStatut"
              >
                <option :value="1">A traiter</option>
                <option :value="2">Traitement en cours</option>
                <option :value="3">Traitée</option>
              </select>
            </div>
          </div>
        </template>
        <template #body-table>
          <div v-if="loading" class="d-flex justify-content-center">
            <div class="spinner-border" role="status">
              <span class="visually-hidden">Chargement...</span>
            </div>
          </div>
          <div v-if="!loading && reference === null">Aucune référence pour l'instant</div>
          <div v-else-if="!loading && latestDemande === null">Aucune demande pour l'instant</div>
          <demande-comparator
            v-else-if="!loading"
            :next="computedDemande"
            :previous="computedReference"
            :minify="!afficherAll"
          >
            <template #actions="{ rowData }">
              <button
                v-if="
                  !rowData.traite && (rowData.diff?.updated || rowData.added || rowData.removed)
                "
                type="button"
                class="btn btn-sm btn-outline-primary border-0"
                @click="validateSapeur(rowData)"
              >
                <font-awesome-icon :icon="['fas', 'check']" />
              </button>
            </template>
          </demande-comparator>
        </template>
      </base-card>
    </div>
    <div
      class="tab-pane fade"
      :class="{ 'show active': tab === 'historique' }"
      id="historique"
      role="tabpanel"
      aria-labelledby="historique-tab"
    >
      <base-card>
        <template #header>
          <h5>{{ organisation?.nom }}</h5>
        </template>
        <template #body-table>
          <base-table :fields="fields" :data="computedDemandes" no-data="Aucune demande">
            <template #actions="{ rowData }">
              <router-link
                v-slot="{ navigate }"
                :to="{ name: 'demande', params: { id: rowData.id } }"
              >
                <button
                  title="Voir la demande"
                  class="btn btn-sm btn-outline-primary border-0"
                  @click="navigate"
                >
                  <font-awesome-icon :icon="['far', rowData.statut === 0 ? 'edit' : 'eye']" />
                </button>
              </router-link>
            </template>
          </base-table>
        </template>
      </base-card>
    </div>
    <div
      class="tab-pane fade"
      :class="{ 'show active': tab === 'reference' }"
      id="reference"
      role="tabpanel"
      aria-labelledby="reference-tab"
    >
      <base-card>
        <template #header>
          <h5>{{ organisation?.nom }}</h5>
          <span v-if="reference.created_at">
          Données d'alarmes au
          <em>{{
            new Date(reference?.updated_at ?? reference?.created_at)
              .toLocaleString('fr-CH')
              .slice(0, 16)
          }}</em>
        </span>
        </template>
        <template #body-table>
          <reference-viewer :reference="reference" />
        </template>
      </base-card>
    </div>
  </div>
</template>
