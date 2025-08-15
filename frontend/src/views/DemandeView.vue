<script setup>
import { computed, ref } from 'vue';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import useModal from '../composables/useModal.js';

const { id } = defineProps({
  id: {
    type: String,
    required: true,
  },
});

const { isAdmin } = useAuth();

const loading = ref(true);
const demande = ref({ sapeurs: [] });
const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    demande.value = (await DemandeService.getDemande(id)).data?.data;
    loading.value = false;
  }
};
loadData(true);

const maxNbGroupes = computed(() =>
  Math.max(0, ...demande.value.sapeurs.map((s) => s.groupes.length)),
);
const maxNbTelephones = computed(() =>
  Math.max(0, ...demande.value.sapeurs.map((s) => s.moyens_contact.length)),
);

const removeSapeur = async (sapeur) => {
  if (sapeur.id) {
    await DemandeService.removeSapeur(id, sapeur.id);
  }
  demande.value.sapeurs = demande.value.sapeurs.filter((s) => s.uuid !== sapeur.uuid);
};

const { show } = useModal();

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
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <h2>Sapeurs</h2>
          <button v-if="demande.statut === 0" type="button" class="btn btn-outline-primary">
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
        <template #body-table>
          <table class="table table-sm mb-0">
            <thead>
              <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Email</th>
                <th>Fonction</th>
                <th>Adresse</th>
                <th>NPA</th>
                <th>Localité</th>
                <th v-for="i in maxNbGroupes">Groupe {{ i }}</th>
                <th v-for="i in maxNbTelephones">Tel {{ i }}</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="(demande.sapeurs ?? []).length === 0">
                <td :colspan="10 + maxNbGroupes + maxNbTelephones">Aucun sapeur</td>
              </tr>
              <tr v-for="(sapeur, index) in demande.sapeurs ?? []" :key="sapeur.uuid">
                <td>{{ sapeur.nom }}</td>
                <td>{{ sapeur.prenom }}</td>
                <td>{{ sapeur.date_naissance }}</td>
                <td>{{ sapeur.email }}</td>
                <td>{{ sapeur.fonction || '-' }}</td>
                <td>{{ sapeur.adresse }}</td>
                <td>{{ sapeur.npa }}</td>
                <td>{{ sapeur.localite }}</td>
                <td v-for="i in maxNbGroupes" :key="i">
                  <span v-if="sapeur.groupes.length >= i">{{ sapeur.groupes[i - 1].numero }}</span>
                </td>
                <td v-for="i in maxNbTelephones" :key="i">
                  <span v-if="sapeur.moyens_contact.length >= i">{{
                    sapeur.moyens_contact[i - 1].numero
                  }}</span>
                </td>
                <td>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-primary border-0"
                    @click="editSapeur(sapeur)"
                  >
                    <font-awesome-icon :icon="['far', 'edit']" />
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-danger border-0"
                    @click="removeSapeur(sapeur)"
                  >
                    <font-awesome-icon :icon="['far', 'trash-alt']" />
                  </button>
                </td>
              </tr>
            </tbody>
            <tfoot>
              <tr>
                <td :colspan="10 + maxNbGroupes + maxNbTelephones">
                  <button class="btn btn-sm btn-primary" @click="ajoutSapeur">Ajout sapeur</button>
                </td>
              </tr>
            </tfoot>
          </table>
        </template>
      </base-card>
    </div>
  </div>
</template>
