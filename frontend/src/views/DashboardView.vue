<script setup>
import { ref } from 'vue';
import ReferenceService from '../api/ReferenceService';
import useNotification from '../composables/useNotification';

const file = ref(null);
const error = ref(null);
const data = ref(null);

const awn = useNotification();
const handleFileChange = (event) => {
  file.value = event.target.files[0];
};

const uploadReference = async () => {
  if (!file.value) return;

  error.value = null;

  try {
    const response = await ReferenceService.uploadeReference(file.value);
    data.value = response.data.data;
  } catch (err) {
    awn.alert(err.response?.data?.message || 'Upload failed.');
    error.value = err.response?.data?.message || 'Upload failed.';
  }
};
</script>

<template>
  <div class="row">
    <div class="col-8">
      <base-card>
        <template #header>
          <h2>Tableau de board</h2>
        </template>
        <template #body>
          {{ data }}
        </template>
      </base-card>
    </div>
    <div class="col-4">
      <base-card>
        <template #header>
          <h2>Référence RTA</h2>
        </template>
        <template #body>
          <form @submit.prevent="uploadReference" method="POST" enctype="multipart/form-data">
            <div class="input-group">
              <input
                class="form-control"
                @change="handleFileChange"
                type="file"
                name="file"
                accept=".csv"
              />
            </div>
            <button class="btn btn-primary w-100 mt-3" type="submit">Charger</button>
          </form>
        </template>
      </base-card>
    </div>
  </div>
</template>

<style>
@media (min-width: 1024px) {
  .about {
    min-height: 100vh;
    display: flex;
    align-items: center;
  }
}
</style>
