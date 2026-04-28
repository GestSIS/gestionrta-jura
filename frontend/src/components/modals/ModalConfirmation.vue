<script setup>
import useModal from '../../composables/useModal.js';

const { data, callback } = defineProps({
  data: {
    type: Object,
    default: () => {},
  },
});

const { close } = useModal();
</script>

<template>
  <form @submit.prevent="close(true)">
    <div class="modal-header">
      <h5 class="modal-title">{{ data.title }}</h5>
      <button type="button" class="btn-close" aria-label="Fermer" @click="close()"></button>
    </div>
    <div class="modal-body">
      <p>{{ data.question }}</p>
    </div>
    <div class="modal-footer">
      <button autofocus type="button" class="btn btn-secondary" @click="close(false)">
        Annuler
      </button>
      <button type="submit" class="btn btn-primary">Confirmer</button>
    </div>
  </form>
</template>
