<script setup>
import { computed, ref } from 'vue';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import useModal from '../composables/useModal.js';
import { compare } from '../composables/useComparator.js';
import DemandeComparator from '../components/DemandeComparator.vue';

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

const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    demande.value = (await DemandeService.getDemande(id)).data?.data;
    const demandes =
      (await DemandeService.getDemandes(1, demande.value.created_at)).data?.data ?? [];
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

const validateSapeur = async (sapeur) => {
  const sap = await DemandeService.validateSapeur(sapeur.id, true);
  demande.value.sapeurs = demande.value.sapeurs.map((s) => (s.id === sapeur.id ? sap : s));
};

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
          <h2>Sapeurs</h2>
          <span v-if="demande.statut === 1"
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
          <button
            v-if="isAdmin && demande.statut === 1"
            type="button"
            class="btn btn-outline-primary"
          >
            Validée
          </button>
        </template>
        <template #body-table v-if="!loading">
          <demande-comparator :previous="demandePrecedente" :next="demande">
            <template #actions="{ rowData }">
              <button
                v-if="!isAdmin && next.statut === 0"
                type="button"
                class="btn btn-sm btn-outline-primary border-0"
                @click="editSapeur(rowData)"
              >
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
              <button
                v-if="!isAdmin && next.statut === 0"
                type="button"
                class="btn btn-sm btn-outline-danger border-0"
                @click="removeSapeur(rowData)"
              >
                <font-awesome-icon :icon="['far', 'trash-alt']" />
              </button>
              <button
                v-if="isAdmin && next.statut >= 1"
                type="button"
                class="btn btn-sm btn-outline-primary border-0"
                @click="validateSapeur(rowData)"
              >
                <font-awesome-icon :icon="['fas', 'check']" />
              </button>
            </template>
          </demande-comparator>
          <button type="button" class="btn btn-sm btn-outline-primary m-2" @click="ajoutSapeur()">
            <font-awesome-icon :icon="['fas', 'plus']" />Ajouter un sapeur
          </button>
        </template>
      </base-card>
    </div>
  </div>
</template>
