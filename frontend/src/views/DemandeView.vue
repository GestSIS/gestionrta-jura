<script setup>
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';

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

const inputSapeurRef = useTemplateRef('inputSapeur');
const removeSapeur = async (sapeur) => {
  if (sapeur.id) {
    await DemandeService.removeSapeur(id, sapeur.id);
  }
  demande.value.sapeurs = demande.value.sapeurs.filter((s) => s.uuid !== sapeur.uuid);
};
const ajoutSapeur = () => {
  demande.value.sapeurs.push({
    uuid: '' + Math.random(),
    nom: '',
    prenom: '',
    email: '',
    fonction: '',
    date_naissance: '',
    npa: '',
    localite: '',
    groupes: [{ numero: '' }],
    telephones: [{ tri: 1, type: 'Privé', numero: '' }],
  });
  nextTick(() => {
    console.log(inputSapeurRef.value.at(-1).focus());
  });
};
const saveSapeur = async (sapeur) => {
  const requiredFields = [
    'uuid',
    'nom',
    'prenom',
    'email',
    'date_naissance',
    'npa',
    'localite',
    'address',
  ];

  if (requiredFields.every((f) => sapeur[f] !== '')) {
    const res = await (sapeur.id ? DemandeService.updateSapeur : DemandeService.addSapeur)(
      id,
      sapeur,
    );
    sapeur.id = res.data.data.id;
    // TODO: notify saved
  }
};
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
                <th>Groupes</th>
                <th>Téléphones</th>
                <th></th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="(demande.sapeurs ?? []).length === 0">
                <td :colspan="10 + maxNbGroupes">Aucun sapeur</td>
              </tr>
              <tr v-for="(sapeur, index) in demande.sapeurs ?? []" :key="sapeur.uuid">
                <td>
                  <input
                    ref="inputSapeur"
                    v-model="sapeur.nom"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="text"
                    aria-label="nom"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': !sapeur.nom }"
                  />
                </td>
                <td>
                  <input
                    v-model="sapeur.prenom"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="text"
                    aria-label="prenom"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': !sapeur.prenom }"
                  />
                </td>
                <td>
                  <input
                    v-model="sapeur.date_naissance"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="date"
                    aria-label="date_naissance"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': !sapeur.date_naissance }"
                  />
                </td>
                <td>
                  <input
                    v-model="sapeur.email"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="text"
                    aria-label="email"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': !sapeur.email }"
                  />
                </td>
                <td>
                  <input
                    v-model="sapeur.fonction"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="text"
                    aria-label="fonction"
                    class="form-control form-control-sm"
                  />
                </td>
                <td>
                  <input
                    v-model="sapeur.adresse"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="text"
                    aria-label="adresse"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': !sapeur.adresse }"
                  />
                </td>
                <td>
                  <input
                    v-model="sapeur.npa"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="text"
                    aria-label="npa"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': !sapeur.npa }"
                  />
                </td>
                <td>
                  <input
                    v-model="sapeur.localite"
                    required
                    @blur="saveSapeur(sapeur)"
                    type="text"
                    aria-label="localite"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': !sapeur.localite }"
                  />
                </td>
                <td>
                  <div v-for="index in 3" class="input-group">
                    <input
                      required
                      @blur="saveSapeur(sapeur)"
                      type="text"
                      aria-label="localite"
                      class="form-control form-control-sm"
                      :class="{ 'is-invalid': !sapeur.localite }"
                    />
                    <button class="btn btn-sm btn-outline-danger" type="button" id="button-addon2">
                      <font-awesome-icon :icon="['far', 'trash-alt']" />
                    </button>
                  </div>
                </td>
                <td>
                  <div v-for="index in 3" class="input-group">
                    <input
                      required
                      @blur="saveSapeur(sapeur)"
                      type="text"
                      aria-label="localite"
                      class="form-control form-control-sm"
                      :class="{ 'is-invalid': !sapeur.localite }"
                    />
                    <button class="btn btn-sm btn-outline-danger" type="button" id="button-addon2">
                      <font-awesome-icon :icon="['far', 'trash-alt']" />
                    </button>
                  </div>
                </td>
                <td>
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
                <td :colspan="10 + maxNbGroupes">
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
