<script setup>
import { reactive, ref } from 'vue';
import useModal from '../../composables/useModal.js';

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
const organisation = reactive({
  nom: '',
  type: types[0],
  ...data,
});

const { close } = useModal();

const save = async () => {
  if (organisation.id == null) {
    // awn.alert('Veuillez sélectionnez une catégorie');
    return;
  }
  ((organisation.id || 0) === 0 ? typeStore.addMaterielType : typeStore.updateMaterielType)(
    organisation,
  )
    .then(close)
    .catch(
      (errors) =>
        (errors.value = {
          ...errors,
        }),
    );
};
</script>

<template>
  <form @submit.prevent="save">
    <div class="modal-header">
      <h5 id="exampleModalLabel" class="modal-title">
        {{ organisation.id ? 'Modifier' : 'Ajouter' }} une organisation
      </h5>
      <button type="button" class="btn-close" @click="close"></button>
    </div>
    <div class="modal-body">
      <div class="mb-3">
        <label for="nom">Nom</label>
        <input
          required
          id="nom"
          v-model="organisation.nom"
          type="text"
          class="form-control form-control-sm"
          :class="{ 'is-invalid': errors['nom'] }"
        />
      </div>
      <base-select
        :required="true"
        :options="types"
        v-model="organisation.type"
        :class="{ 'is-invalid': errors['type'] }"
        label="Type"
        class="mb-3"
      />
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" @click="close">Fermer</button>
      <button type="submit" class="btn btn-primary">
        {{ organisation.id ? 'Modifier' : 'Ajouter' }}
      </button>
    </div>
  </form>
</template>
