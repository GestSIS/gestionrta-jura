<script setup>
import { ref } from 'vue';
import ReferenceService from '../api/ReferenceService';
import useNotification from '../composables/useNotification';
import OrganisationService from '../api/OrganisationService';

const file = ref(null);
const error = ref(null);
const data = ref(null);

const loading = ref(true);
const organisations = ref([]);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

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
          <h2>Tableau de bord</h2>
        </template>
        <template #body>
          <div v-for="o in organisations" :key="o.id">
            <h6>{{ o.nom }}</h6>
          </div>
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
