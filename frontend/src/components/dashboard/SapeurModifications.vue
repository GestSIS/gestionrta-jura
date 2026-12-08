<script setup>
import { computed, ref, onWatcherCleanup, watchEffect } from 'vue';
import OrganisationService from '../../api/OrganisationService';
import DemandeService from '../../api/DemandeService';
import DemandeComparator from '../DemandeComparator.vue';
import { formatPhoneNumber, sortMoyensContact } from '../../composables/usePhoneFormatter';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const afficherAll = ref(false);
// Comparaison stricte (identique à l'historique des demandes) : affiche toutes les différences
const afficherToutesDifferences = ref(false);

const loading = ref(true);
const reference = ref({ sapeurs: [] });
const latestDemande = ref({});
const demandes = ref([]);
const organisation = ref(null);

const validateSapeur = async (sapeur) => {
  const sap = (await DemandeService.validateSapeur(sapeur.id, true))?.data?.data;
  latestDemande.value.sapeurs = latestDemande.value.sapeurs.map((s) =>
    s.id === sapeur.id ? sap : s,
  );
  reference.value.sapeurs = reference.value.sapeurs.map((s) => (s.id === sapeur.id ? sap : s));
};

watchEffect(async () => {
  // Ignore les réponses d'un chargement remplacé (navigation précédent/suivant rapide)
  let cancelled = false;
  onWatcherCleanup(() => (cancelled = true));
  const id = organisationId;

  loading.value = true;
  const [organisationRes, referenceRes, latestDemandeRes, demandesRes] = await Promise.all([
    OrganisationService.getOrganisation(id),
    OrganisationService.getReference(id),
    OrganisationService.getLatestDemande(id),
    OrganisationService.getDemandes(id),
  ]);
  if (cancelled) return;
  organisation.value = organisationRes?.data?.data;
  reference.value = referenceRes?.data?.data;
  latestDemande.value = latestDemandeRes?.data?.data;
  demandes.value = demandesRes?.data?.data;
  loading.value = false;
});

const computedDemande = computed(() => ({
  ...latestDemande.value,
  sapeurs: latestDemande.value.sapeurs.map((s) => ({
    ...s,
    uuid: `${s.nom}_${s.prenom}_${s.date_naissance}`.toLowerCase(),
    moyens_contact: sortMoyensContact(
      s.moyens_contact.map((m) => ({ ...m, numero: formatPhoneNumber(m.numero) })),
    ),
  })),
}));

const computedReference = computed(() => {
  // Foreach sapeur, check if another uuid exist in demande. If No, try to match with previously unmatch demande sapeur with 2 out of the 3 fields nom, prenom et date_naissance
  const sapeurs = reference.value.sapeurs.map((s) => ({
    ...s,
    uuid: `${s.nom}_${s.prenom}_${s.date_naissance}`.toLowerCase(),
    moyens_contact: sortMoyensContact(
      s.moyens_contact.map((m) => ({ ...m, numero: formatPhoneNumber(m.numero) })),
    ),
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
  <base-card>
    <template #header>
      <div>
        <h5>{{ organisation?.nom }}</h5>
        <em>{{ organisation?.complement }}</em>
      </div>
      <span v-if="latestDemande"
        >Demande soumise le:
        <em>{{ new Date(latestDemande.soumise).toLocaleString('fr-CH').slice(0, 16) }}</em></span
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
      <div class="form-check form-switch">
        <input
          class="form-check-input"
          type="checkbox"
          role="switch"
          id="switchToutesDifferences"
          v-model="afficherToutesDifferences"
        />
        <label
          class="form-check-label"
          for="switchToutesDifferences"
          v-tooltip="
            'Comparaison stricte : n\'ignore pas les différences de mise en forme des adresses ni les exceptions de localité, et compare aussi la fonction'
          "
          >Afficher toutes les différences</label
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
            @change="setStatut"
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
        :advanced-comparison="!afficherToutesDifferences"
      >
        <template #actions="{ rowData }">
          <button
            v-if="!rowData.traite && (rowData.diff?.updated || rowData.added || rowData.removed)"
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
</template>
