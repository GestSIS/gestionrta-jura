<script setup>
import useModal from '../../composables/useModal.js';
const { close } = useModal();
</script>

<template>
  <div>
    <div class="modal-header">
      <h5 id="exampleModalLabel" class="modal-title">Chargement en cours ...</h5>
      <button type="button" class="btn-close" aria-label="Fermer" @click="close()"></button>
    </div>
    <div class="modal-body">
      <div class="d-flex justify-content-center">
        <div class="spinner-border" role="status">
          <span class="visually-hidden">Chargement...</span>
        </div>
      </div>
    </div>
  </div>
</template>
