<script setup>
import { computed, ref } from 'vue';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import useModal from '../composables/useModal.js';
import DemandeComparator from '../components/DemandeComparator.vue';
import OrganisationService from '../api/OrganisationService.js';

const { id } = defineProps({
  id: {
    type: String,
    required: true,
  },
});

const { isAdmin } = useAuth();

const loading = ref(true);
const demande = ref({ statut: 0, sapeurs: [] });
const demandePrecedente = ref({ sapeurs: [] });
const organisations = ref([]);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const organisation = computed(() =>
  organisations.value.find((o) => o.id == demande.value?.organisation_id),
);

const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    demande.value = (await DemandeService.getDemande(id)).data?.data;
    const demandes = (
      await DemandeService.getDemandes(
        1,
        demande.value.created_at,
        demande.value.organisation_id,
      )
    ).data?.data ?? [];
    if (demandes.length > 0) {
      demandePrecedente.value = (await DemandeService.getDemande(demandes[0].id)).data?.data;
    }
    loading.value = false;
  }
};
loadData(true);

const removeSapeur = async (sapeur) => {
  if (sapeur.id) {
    await DemandeService.removeSapeur(id, sapeur.id);
  }
  demande.value.sapeurs = demande.value.sapeurs.filter((s) => s.uuid !== sapeur.uuid);
};

const { confirm, show } = useModal();

const ajoutSapeur = () =>
  show({
    component: 'ModalSapeur',
    data: { demande_id: id },
    callback: (sapeur) => {
      if (sapeur) {
        demande.value.sapeurs.push(sapeur);
      }
    },
  });

const editSapeur = async (sapeur) =>
  show({
    component: 'ModalSapeur',
    data: sapeur,
    callback: (sapeur) => {
      if (sapeur) {
        demande.value.sapeurs = demande.value.sapeurs.map((s) => (s.id === sapeur.id ? sapeur : s));
      }
    },
  });

const soumettre = () =>
  confirm(
    'Etes-vous prêt à soumettre ces modifications ?',
    'Une fois validés, vous ne pourrez plus faire de changements et devrez recréer une nouvelle demande.',
  ).then(() => {
    DemandeService.updateDemande({ ...demande.value, soumettre: true }).then(loadData);
  });
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <div>
            <h3>Demande</h3>
            <h5>{{ organisation?.nom }}</h5>
          </div>
          <span v-if="demande.statut >= 1"
            >Demande soumise le:
            <em>{{ new Date(demande.soumise).toLocaleString('fr-CH').slice(0, 16) }}</em></span
          >
          <button
            v-if="demande.statut === 0"
            type="button"
            class="btn btn-outline-primary"
            @click="soumettre"
          >
            Soumettre
          </button>
        </template>
        <template #body-table v-if="!loading">
          <demande-comparator
            :previous="demandePrecedente"
            :next="demande"
            :advanced-comparison="false"
          >
            <template #actions="{ rowData }">
              <button
                v-if="!isAdmin && demande.statut === 0"
                type="button"
                class="btn btn-sm btn-outline-primary border-0"
                aria-label="Modifier le sapeur"
                @click="editSapeur(rowData)"
              >
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
              <button
                v-if="!isAdmin && demande.statut === 0"
                type="button"
                class="btn btn-sm btn-outline-danger border-0"
                aria-label="Supprimer le sapeur"
                @click="removeSapeur(rowData)"
              >
                <font-awesome-icon :icon="['far', 'trash-alt']" />
              </button>
            </template>
          </demande-comparator>
          <button
            v-if="demande.statut === 0"
            type="button"
            class="btn btn-sm btn-outline-primary m-2"
            @click="ajoutSapeur()"
          >
            <font-awesome-icon :icon="['fas', 'plus']" />Ajouter un sapeur
          </button>
        </template>
      </base-card>
    </div>
  </div>
</template>
