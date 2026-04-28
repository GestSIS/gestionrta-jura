<script setup>
import { ref } from 'vue';
import useModal from '../composables/useModal.js';
import OrganisationService from '../api/OrganisationService.js';

const loading = ref(true);
const organisations = ref([]);
const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    organisations.value = (await OrganisationService.getOrganisations()).data?.data;
    loading.value = false;
  }
};
loadData(true);

const { confirm, show } = useModal();
const create = () => show({ component: 'ModalOrganisation', callback: loadData });
const update = (organisation) =>
  show({ component: 'ModalOrganisation', data: organisation, callback: loadData });
const remove = (organisation) =>
  confirm(
    'Voulez-vous vraiment supprimer cette organisation ?',
    "Attention, la suppression d'une organisation est irréversible ! Tous les transferts de cette organisations seront perdues !",
  )
    .then(() => OrganisationService.deleteOrganisation(organisation.id))
    .then(loadData);

const fields = [
  { title: 'Nom', key: 'nom' },
  { title: 'Type', key: 'type' },
  { title: 'Complément', key: 'complement' },
  { title: 'Actions', key: 'id', slot: 'actions' },
];
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <h2>Organisations</h2>
          <button type="button" class="btn btn-outline-primary" @click="create()">Ajouter</button>
        </template>
        <template #body-table>
          <base-table :loading="loading" :fields="fields" :data="organisations">
            <template #actions="{ rowData }">
              <button
                type="button"
                class="btn btn-sm btn-outline-primary border-0"
                aria-label="Modifier l'organisation"
                @click="update(rowData)"
              >
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger border-0"
                aria-label="Supprimer l'organisation"
                @click="remove(rowData)"
              >
                <font-awesome-icon :icon="['far', 'trash-alt']" />
              </button>
            </template>
            <template #foot>
              <tr>
                <th :colspan="fields.length">Total: {{ organisations.length }}</th>
              </tr>
            </template>
          </base-table>
        </template>
      </base-card>
    </div>
  </div>
</template>
