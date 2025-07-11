<script setup>
import useModal from '../composables/useModal';
import request from '../http/Request';

const organisations = (await request.api().get('organisations')).data?.data;

const { show } = useModal();
const edit = (organisation) => show({ component: 'ModalOrganisation', data: organisation });

const fields = [
  { title: 'Nom', key: 'nom' },
  { title: 'Type', key: 'type' },
  { title: 'actions', key: 'id', slot: 'actions' },
];
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <h2>Organisations</h2>
        </template>
        <template #body-table>
          <base-table :fields="fields" :data="organisations">
            <template #actions="{ rowData }">
              <button type="button" class="btn btn-outline-primary border-0" @click="edit(rowData)">
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
            </template>
          </base-table>
        </template>
      </base-card>
    </div>
  </div>
</template>
