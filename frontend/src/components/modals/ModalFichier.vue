<script setup>
import { reactive, ref } from 'vue';
import useModal from '../../composables/useModal.js';
import useNotification from '../../composables/useNotification.js';
import OrganisationService from '../../api/OrganisationService.js';
import FichierService from '../../api/FichierService.js';

const organisations = (await OrganisationService.getOrganisations()).data.data;

const { data } = defineProps({
  data: {
    type: Object,
    default: () => {},
  },
});

const errors = ref({});
const form = reactive({
  organisation_id: null,
  fichier: null,
  ...data,
});

const handleFileChange = (event) => {
  form.fichier = event.target.files[0];
};

const { close } = useModal();
const awn = useNotification();

const save = () =>
  ((form.id || 0) === 0 ? FichierService.createFichier : FichierService.updateFichier)(form)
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
        {{ form.id ? 'Remplacer' : 'Ajouter' }} un fichier
      </h5>
      <button type="button" class="btn-close" aria-label="Fermer" @click="close"></button>
    </div>
    <div class="modal-body">
      <div class="mb-3">
        <label for="fichier">Fichier</label>
        <input
          class="form-control"
          @change="handleFileChange"
          type="file"
          name="fichier"
          accept=".pdf, .xlsx, docx, ods, odt"
          required
        />
      </div>
      <base-select
        v-if="!form.admin"
        v-model="form.organisation_id"
        :options="organisations"
        :required="true"
        display-key="nom"
        base-option="Toutes les organisation"
        :base-value="null"
        :class="{ 'is-invalid': errors['organisation_id'] }"
        label="Visibilité"
        class="mb-3"
      />
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" @click="close">Fermer</button>
      <button type="submit" class="btn btn-primary">
        {{ form.id ? 'Remplacer' : 'Ajouter' }}
      </button>
    </div>
  </form>
</template>
