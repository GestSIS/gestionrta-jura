<script setup>
import { reactive, ref } from 'vue';
import useModal from '../../composables/useModal.js';
import useNotification from '../../composables/useNotification.js';
import OrganisationService from '../../api/OrganisationService.js';

const { data } = defineProps({
  data: {
    type: Object,
    default: () => {},
  },
});

const types = [
  { designation: 'Centre de Renfort', id: 'Centre de Renfort' },
  { designation: 'SIS', id: 'SIS' },
  { designation: 'SIS Entreprise', id: 'SIS Entreprise' },
  { designation: 'Autre', id: 'Autre' },
];
const errors = ref({});
const form = reactive({
  nom: '',
  type: types[0].id,
  ...data,
});

const { close } = useModal();
const awn = useNotification();

const save = () =>
  ((form.id || 0) === 0
    ? OrganisationService.createOrganisation
    : OrganisationService.updateOrganisation)(form)
    .then(close)
    .catch((err) => {
      errors.value = err.response?.data?.errors ?? {};
      if (!Object.keys(errors.value).length) {
        awn.alert('La sauvegarde a échoué, veuillez réessayer.');
      }
    });
</script>

<template>
  <form @submit.prevent="save">
    <div class="modal-header">
      <h5 id="exampleModalLabel" class="modal-title">
        {{ form.id ? 'Modifier' : 'Ajouter' }} une organisation
      </h5>
      <button type="button" class="btn-close" aria-label="Fermer" @click="close"></button>
    </div>
    <div class="modal-body">
      <div class="mb-3">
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
      <div class="mb-3">
        <label for="complement">Complément</label>
        <input
          required
          id="complement"
          v-model="form.complement"
          type="text"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['complement'] }"
        />
      </div>
      <base-select
        :required="true"
        :options="types"
        v-model="form.type"
        :class="{ 'is-invalid': errors['type'] }"
        label="Type"
        class="mb-3"
      />
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" @click="close">Fermer</button>
      <button type="submit" class="btn btn-primary">
        {{ form.id ? 'Modifier' : 'Ajouter' }}
      </button>
    </div>
  </form>
</template>
