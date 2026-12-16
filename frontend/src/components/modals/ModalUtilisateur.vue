<script setup>
import { reactive, ref } from 'vue';
import useModal from '../../composables/useModal.js';
import useNotification from '../../composables/useNotification.js';
import UtilisateurService from '../../api/UtilisateurService.js';
import OrganisationService from '../../api/OrganisationService.js';

const organisations = (await OrganisationService.getOrganisations()).data.data;

const { data } = defineProps({
  data: {
    type: Object,
    default: () => {},
  },
});

const errors = ref({});
const form = reactive({
  name: '',
  email: '',
  admin: false,
  ...data,
});

const { close } = useModal();
const awn = useNotification();

const save = () =>
  ((form.id || 0) === 0 ? UtilisateurService.createUser : UtilisateurService.updateUser)({
    ...form,
    organisation_id: form.admin ? null : form.organisation_id,
  })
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
        {{ form.id ? 'Modifier' : 'Ajouter' }} un utilisateur
      </h5>
      <button type="button" class="btn-close" aria-label="Fermer" @click="close"></button>
    </div>
    <div class="modal-body">
      <div class="mb-3">
        <label for="nom">Nom</label>
        <input
          required
          id="nom"
          v-model="form.lastname"
          type="text"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['lastname'] }"
        />
      </div>
      <div class="mb-3">
        <label for="prenom">Prénom</label>
        <input
          required
          id="prenom"
          v-model="form.name"
          type="text"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['name'] }"
        />
      </div>
      <div class="mb-3">
        <label for="nom">Fonction</label>
        <input
          required
          id="nom"
          v-model="form.fonction"
          type="text"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['fonction'] }"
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
      <base-checkbox
        v-model="form.admin"
        :class="{ 'is-invalid': errors['admin'] }"
        label="Admin"
        class="mb-3"
      />
      <base-select
        v-if="!form.admin"
        v-model="form.organisation_id"
        :options="organisations"
        :required="true"
        display-key="nom"
        :class="{ 'is-invalid': errors['organisation_id'] }"
        label="Organisation"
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
