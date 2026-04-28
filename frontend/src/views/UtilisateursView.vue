<script setup>
import { ref } from 'vue';
import useModal from '../composables/useModal.js';
import UtilisateurService from '../api/UtilisateurService.js';
import OrganisationService from '../api/OrganisationService.js';

const organisations = (await OrganisationService.getOrganisations()).data.data;

const loading = ref(true);
const users = ref([]);
const loadData = async () => {
  loading.value = true;
  users.value = (await UtilisateurService.getUsers()).data?.data.map((u) => ({
    ...u,
    organisation: organisations.find((o) => o.id === u.organisation_id)?.nom ?? '-',
  }));
  loading.value = false;
};
loadData();

const { confirm, show } = useModal();
const create = () => show({ component: 'ModalUtilisateur', callback: loadData });
const update = (user) => show({ component: 'ModalUtilisateur', data: user, callback: loadData });
const remove = (user) =>
  confirm(
    'Voulez-vous vraiment supprimer cet utilisateur ?',
    "Attention, la suppression d'un utilisateur est irréversible ! Les transferts seront conservés.",
  )
    .then(() => UtilisateurService.deleteUser(user.id))
    .then(loadData);

const fields = [
  { title: 'Prénom', key: 'name' },
  { title: 'Nom de famille', key: 'lastname' },
  { title: 'Fonction', key: 'fonction' },
  { title: 'Email', key: 'email' },
  { title: 'Admin', key: 'admin', type: 'boolean' },
  { title: 'Organisation', key: 'organisation' },
  { title: 'Actions', key: 'id', slot: 'actions' },
];
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <h2>Utilisateurs</h2>
          <button type="button" class="btn btn-outline-primary" @click="create()">Ajouter</button>
        </template>
        <template #body-table>
          <base-table :loading="loading" :fields="fields" :data="users">
            <template #actions="{ rowData }">
              <button
                type="button"
                class="btn btn-sm btn-outline-primary border-0"
                aria-label="Modifier l'utilisateur"
                @click="update(rowData)"
              >
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger border-0"
                aria-label="Supprimer l'utilisateur"
                @click="remove(rowData)"
              >
                <font-awesome-icon :icon="['far', 'trash-alt']" />
              </button>
            </template>
            <template #foot>
              <tr>
                <th :colspan="fields.length">Total: {{ users.length }}</th>
              </tr>
            </template>
          </base-table>
        </template>
      </base-card>
    </div>
  </div>
</template>
