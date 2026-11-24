import { computed, ref } from 'vue';
import OrganisationService from '../api/OrganisationService';
import DemandeService from '../api/DemandeService';
import AgriculteurService from '../api/AgriculteurService';
import ReferenceService from '../api/ReferenceService';
import ReferenceAgriculteurService from '../api/ReferenceAgriculteurService';
import { groupedByData } from '../tools';
import { compare } from './useAgriculteurComparator';

// Fonction helper pour normaliser les dates (sans les secondes)
const normalizeDate = (date) => {
  if (!date) return 0;
  const d = new Date(date);
  d.setSeconds(0, 0); // Réinitialise aussi les millisecondes
  return d.getTime();
};

// Organisations du tableau de bord, avec statut demande / agriculteurs,
// triées par activité la plus récente. Partagé entre la liste et la vue détail.
export default function useDashboardOrganisations() {
  const organisations = ref([]);
  const demandes = ref([]);
  const agriculteurs = ref([]);
  const references = ref([]);
  const referencesAgriculteurs = ref([]);
  const loading = ref(true);

  const reloadReferences = () =>
    ReferenceService.getReferences().then(({ data }) => (references.value = data.data));
  const reloadReferencesAgriculteurs = () =>
    ReferenceAgriculteurService.getReferences().then(
      ({ data }) => (referencesAgriculteurs.value = data.data),
    );

  Promise.all([
    OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data)),
    DemandeService.getDemandes().then(({ data }) => (demandes.value = data.data)),
    AgriculteurService.getAgriculteurs().then(({ data }) => (agriculteurs.value = data.data)),
    reloadReferences(),
    reloadReferencesAgriculteurs(),
  ]).then(() => (loading.value = false));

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

  return {
    loading,
    organisations,
    references,
    referencesAgriculteurs,
    computedOrganisations,
    reloadReferences,
    reloadReferencesAgriculteurs,
  };
}
