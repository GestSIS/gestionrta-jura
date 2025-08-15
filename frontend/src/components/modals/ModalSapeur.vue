<script setup>
import { reactive, ref } from 'vue';
import useModal from '../../composables/useModal.js';
import DemandeService from '../../api/DemandeService.js';

const { data, callback } = defineProps({
  data: {
    type: Object,
    default: () => {},
  },
});

const errors = ref({});
const form = reactive({
  uuid: '' + Math.random(),
  ...data,
  groupes: data.groupes?.map((g) => ({ ...g })) ?? [{ numero: '' }],
  moyens_contact: data.moyens_contact?.map((m) => ({ ...m })) ?? [{ type: 'Privé', numero: '' }],
});

const ajoutMoyenContact = () => form.moyens_contact.push({ type: 'Portable', numero: '' });
const supprimerMoyenContact = (tel) => {
  form.moyens_contact = form.moyens_contact.filter((c) => c !== tel);
};

const ajoutGroupe = () => form.groupes.push({ numero: '' });
const supprimerGroupe = (groupe) => {
  form.groupes = form.groupes.filter((g) => g !== groupe);
};

const { close } = useModal();
const save = async () => {
  form.moyens_contact = form.moyens_contact.map((g, i) => ({ ...g, tri: i + 1 }));
  const { data } = await (form.id ? DemandeService.updateSapeur : DemandeService.addSapeur)(
    form.demande_id,
    form,
  );
  close(data.data);
};

const types = [
  { designation: 'Mobile', id: 'Mobile' },
  { designation: 'Privé', id: 'Privé' },
  { designation: 'Prof', id: 'Prof' },
];
</script>

<template>
  <form @submit.prevent="save">
    <div class="modal-header">
      <h5 class="modal-title">{{ data.title }}</h5>
      <button type="button" class="btn-close" @click="close()"></button>
    </div>
    <div class="modal-body">
      <div class="row mb-3">
        <div class="col-6">
          <label for="prenom">Prénom</label>
          <input
            required
            id="prenom"
            v-model="form.prenom"
            type="text"
            class="form-control form-control-sm"
            :class="{ 'is-invalid': errors['prenom'] }"
          />
        </div>
        <div class="col-6">
          <label for="nom">Nom</label>
          <input
            required
            id="nom"
            v-model="form.nom"
            type="text"
            class="form-control form-control-sm"
            :class="{ 'is-invalid': errors['nom'] }"
          />
        </div>
      </div>
      <div class="mb-3">
        <label for="date_naissance">Date de naissance</label>
        <input
          required
          id="date_naissance"
          v-model="form.date_naissance"
          type="date"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['date_naissance'] }"
        />
      </div>
      <div class="mb-3">
        <label for="email">Email</label>
        <input
          required
          id="email"
          v-model="form.email"
          type="email"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['email'] }"
        />
      </div>
      <div class="mb-3">
        <label for="fonction">Fonction</label>
        <input
          id="fonction"
          v-model="form.fonction"
          type="fonction"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['fonction'] }"
        />
      </div>
      <div class="row mb-3">
        <div class="col-3">
          <label for="npa">Npa</label>
          <input
            required
            id="npa"
            v-model="form.npa"
            type="npa"
            class="form-control form-control-sm"
            :class="{ 'is-invalid': errors['npa'] }"
          />
        </div>
        <div class="col-9">
          <label for="localite">Localité</label>
          <input
            required
            id="localite"
            v-model="form.localite"
            type="localite"
            class="form-control form-control-sm"
            :class="{ 'is-invalid': errors['localite'] }"
          />
        </div>
      </div>
      <div class="mb-3">
        <label for="adresse">Adresse</label>
        <input
          required
          id="adresse"
          v-model="form.adresse"
          type="adresse"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['adresse'] }"
        />
      </div>

      <div class="mb-3">
        <label>Groupes</label>
        <table class="table table-sm">
          <thead>
            <tr>
              <th>Numéro</th>
              <th></th>
            </tr>
          </thead>
          <tbody v-for="(groupe, index) in form.groupes">
            <tr>
              <td>
                <input
                  required
                  v-model="groupe.numero"
                  type="adresse"
                  class="form-control form-control-sm"
                  :class="{ 'is-invalid': errors['groupes[' + index + '].numero'] }"
                />
              </td>
              <td>
                <button
                  v-if="form.groupes.length > 1"
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  @click="supprimerGroupe(groupe)"
                >
                  <font-awesome-icon :icon="['far', 'trash-alt']" />
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="2">
                <button
                  v-if="form.groupes.length < 3"
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  @click="ajoutGroupe"
                >
                  <font-awesome-icon :icon="['fas', 'plus']" />
                </button>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
      <div class="mb-3">
        <label>Moyens de contact</label>
        <table class="table table-sm">
          <thead>
            <tr>
              <th>Type</th>
              <th>Numéro</th>
              <th></th>
            </tr>
          </thead>
          <tbody v-for="(moyenContact, index) in form.moyens_contact">
            <tr>
              <td>
                <base-select
                  v-model="moyenContact.type"
                  :options="types"
                  :required="true"
                  :class="{ 'is-invalid': errors['moyen_contacts[' + index + '].type'] }"
                />
              </td>
              <td>
                <input
                  required
                  v-model="moyenContact.numero"
                  placeholder="+41 ..."
                  type="adresse"
                  class="form-control form-control-sm"
                  :class="{ 'is-invalid': errors['moyens_contact[' + index + '].numero'] }"
                />
              </td>
              <td>
                <button
                  v-if="form.moyens_contact.length > 1"
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  @click="supprimerMoyenContact(moyenContact)"
                >
                  <font-awesome-icon :icon="['far', 'trash-alt']" />
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="4">
                <button
                  v-if="form.moyens_contact.length < 3"
                  type="button"
                  class="btn btn-sm btn-outline-primary"
                  @click="ajoutMoyenContact"
                >
                  <font-awesome-icon :icon="['fas', 'plus']" />
                </button>
              </td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
    <div class="modal-footer">
      <button autofocus type="button" class="btn btn-secondary" @click="close(false)">
        Annuler
      </button>
      <button type="submit" class="btn btn-primary">Confirmer</button>
    </div>
  </form>
</template>
