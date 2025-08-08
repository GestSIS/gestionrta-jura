<script setup>
import { ref } from 'vue';
import useModal from '../composables/useModal.js';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';

const { isAdmin } = useAuth();

const loading = ref(true);
const demandes = ref([]);
const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    demandes.value = (await DemandeService.getDemandes()).data?.data;
    demandes.value = [
      { id: 1, statut: 1, date: '2025-02-15', organisation: 'HS' },
      { id: 2, statut: 2, date: '2025-02-18', organisation: 'HS' },
    ];

    demandes.value = demandes.value.map((d) => ({
      ...d,
      statut_desc: (isAdmin.value
        ? { 1: 'A traiter', 2: 'Traitée' }
        : { 0: "En cours d'édition", 1: 'Soumise', 2: 'Traitée' })[d.statut],
    }));
    loading.value = false;
  }
};
loadData(true);

// const { confirm, show } = useModal();
// const create = () => show({ component: 'ModalOrganisation', callback: loadData });
// const update = (organisation) =>
//   show({ component: 'ModalOrganisation', data: organisation, callback: loadData });
const remove = (organisation) =>
  confirm(
    'Voulez-vous vraiment supprimer cette demande ?',
    "Attention, la suppression d'une demande est irréversible ! Tous les modifications de cette demande seront perdues !",
  )
    .then(() => DemandeService.deleteOrganisation(organisation.id))
    .then(loadData);

const fields = [
  { title: 'Date', key: 'date', type: Date },
  ...(isAdmin ? [{ title: 'Organisation', key: 'organisation' }] : []),
  { title: 'Statut', key: 'statut_desc' },
  { title: 'Actions', key: 'id', slot: 'actions' },
];
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <h2>Demandes</h2>
          <button v-if="!isAdmin" type="button" class="btn btn-outline-primary" @click="create()">
            Ajouter
          </button>
        </template>
        <template #body-table>
          <base-table :loading="loading" :fields="fields" :data="demandes">
            <template #actions="{ rowData }">
              <router-link
                v-slot="{ navigate }"
                :to="{ name: 'demande', params: { id: rowData.id } }"
              >
                <button class="btn btn-sm btn-outline-primary border-0" @click="navigate">
                  <font-awesome-icon :icon="['far', rowData.statut === 0 ? 'edit' : 'eye']" />
                </button>
              </router-link>
              <button
                v-if="isAdmin || rowData.statut === 0"
                type="button"
                class="btn btn-sm btn-outline-danger border-0"
                @click="remove(rowData)"
              >
                <font-awesome-icon :icon="['far', 'trash-alt']" />
              </button>
            </template>
          </base-table>
        </template>
      </base-card>
    </div>
  </div>
</template>
