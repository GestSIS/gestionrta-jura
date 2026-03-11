<script setup>
import { computed, reactive, ref } from 'vue';
import useModal from '../../composables/useModal.js';
import AgriculteurService from '../../api/AgriculteurService.js';

const { data } = defineProps({
  data: {
    type: Object,
    default: () => {},
  },
});

const errors = ref({});
const form = reactive({
  ...data,
  capacites: data.capacites?.map((g) => ({ ...g })) ?? [{ numero: '' }],
  moyens_contact: data.moyens_contact?.map((m) => ({ ...m })) ?? [{ type: 'Privé', numero: '' }],
});

const communes = computed(() => [...form.communes].map((c) => ({ id: c, designation: c })));
const ajoutMoyenContact = () =>
  form.agriculteur.moyens_contact.push({ type: 'Portable', numero: '' });
const supprimerMoyenContact = (tel) => {
  form.agriculteur.moyens_contact = form.agriculteur.moyens_contact.filter((c) => c !== tel);
};

const ajoutCapacite = () => form.capacites.push({ capacite: '' });
const supprimerCapacite = (capacite) => {
  form.capacites = form.capacites.filter((g) => g !== capacite);
};

const { close } = useModal();
const save = async () => {
  form.agriculteur.moyens_contact = form.agriculteur.moyens_contact.map((g, i) => ({
    ...g,
    tri: i + 1,
  }));
  const { data } = await (form.id ? AgriculteurService.updateSapeur : AgriculteurService.addSapeur)(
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
      <h5 class="modal-title">{{ form.id ? 'Modifier' : 'Ajouter' }} un transport d'eau</h5>
      <button type="button" class="btn-close" @click="close()"></button>
    </div>
    <div class="modal-body">
      <div class="mb-3">
        <label for="agriculteur">Agriculteur</label>
        <input
          required
          id="agriculteur"
          v-model="form.agriculteur.agriculteur"
          type="text"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['agriculteur'] }"
        />
      </div>
      <div class="mb-3">
        <label for="lieudit">Lieu-dit</label>
        <input
          required
          id="lieudit"
          v-model="form.agriculteur.lieudit"
          type="lieudit"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['lieudit'] }"
        />
      </div>
      <base-select
        class="mb-3"
        label="Commune(s)"
        :options="communes"
        v-model="form.agriculteur.communes"
      />
      <div class="mb-3">
        <label>Capacités</label>
        <table class="table table-sm">
          <thead>
            <tr>
              <th>Capacités</th>
              <th></th>
            </tr>
          </thead>
          <tbody v-for="(capacite, index) in form.agriculteur.capacites">
            <tr>
              <td>
                <div class="input-group input-group-sm">
                  <input
                    required
                    v-model="capacite.capacite"
                    type="adresse"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': errors['capacites[' + index + '].capacite'] }"
                  />
                  <span class="input-group-text">litres</span>
                </div>
              </td>
              <td>
                <button
                  :disabled="form.capacites.length == 1"
                  type="button"
                  class="btn btn-sm btn-outline-danger"
                  @click="supprimerCapacite(capacite)"
                >
                  <font-awesome-icon :icon="['far', 'trash-alt']" />
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="2">
                <button type="button" class="btn btn-sm btn-outline-primary" @click="ajoutCapacite">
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
          <tbody v-for="(moyenContact, index) in form.agriculteur.moyens_contact">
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
                  v-if="form.agriculteur.moyens_contact.length > 1"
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
                  v-if="form.agriculteur.moyens_contact.length < 3"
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
