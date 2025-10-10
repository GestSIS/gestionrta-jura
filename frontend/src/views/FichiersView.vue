<script setup>
import { computed, ref } from 'vue';
import { groupedByData } from '../tools/index.js';
import useModal from '../composables/useModal.js';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import OrganisationService from '../api/OrganisationService.js';
import useNotification from '../composables/useNotification.js';
import EditableTree from '../components/tree/EditableTree.vue';
import FichierService from '../api/FichierService.js';

const { isAdmin, user } = useAuth();

const loading = ref(true);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const fichiers = ref([]);
const organisations = ref([]);
const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    await FichierService.getFichiers().then(({ data }) => (fichiers.value = data.data));
    loading.value = false;
  }
};
loadData(true);

const computedFichiers = computed(() => {
  const indexedFichiers = groupedByData(fichiers.value, 'organisation_id');

  return [
    { nom: isAdmin.value ? 'Tous' : 'Fichiers communs', id: null },
    ...organisations.value.filter((o) => isAdmin.value || user.value.organisation_id === o.id),
  ].map((o) => ({
    ...o,
    label: o.nom,
    key: 'd-' + o.id,
    type: 'directory',
    children: (indexedFichiers[o.id] ?? []).map((d) => ({
      ...d,
      label: d.nom,
      key: 'f-' + d.id,
      type: 'file',
    })),
  }));
});

const awn = useNotification();
const { confirm, show } = useModal();

const ajoutFichier = () => show({ component: 'ModalFichier', callback: loadData });
const replaceFichier = (fichier) =>
  show({ component: 'ModalFichier', data: fichier, callback: loadData });
const removeFichier = (fichierId) =>
  confirm(
    'Etes-vous prêt à souettre ces modifications ?',
    'Une fois validés, vous ne pourrez plus faire de changements et devrez recréer une nouvelle demande.',
  ).then(() => FichierService.deleteFichier(fichierId).then(loadData));
const downloadFichier = (fichier) => FichierService.downloadFichier(fichier.id, fichier.nom);

// const update = (organisation) =>
//   show({ component: 'ModalOrganisation', data: organisation, callback: loadData });
const remove = (demande) =>
  confirm(
    'Voulez-vous vraiment supprimer cette demande ?',
    "Attention, la suppression d'une demande est irréversible ! Tous les modifications de cette demande seront perdues !",
  )
    .then(() => DemandeService.deleteDemande(demande.id))
    .then(loadData);

const types = {
  directory: {
    icon: ['far', 'folder-open'],
    color: '#2c3e50',
  },
  file: {
    icon: ['far', 'file'],
    color: '#f39c12',
  },
};
</script>

<template>
  <div class="row">
    <div class="col-4">
      <base-card>
        <template #header>
          <h2>Fichiers</h2>
          <button
            v-if="isAdmin"
            type="button"
            class="btn btn-outline-primary"
            @click="ajoutFichier()"
          >
            Ajouter
          </button>
        </template>
        <template #body-table>
          <editable-tree
            ref="tree"
            :tree="computedFichiers"
            :types="types"
            :selectable="true"
            :active="active"
            @selected="selected"
          >
            <template #default="{ node }">
              <button
                v-if="node.data.type === 'file'"
                class="btn btn-sm btn-outline-primary border-0 ms-auto ps-1 pe-1"
                type="button"
                @click="downloadFichier(node.data)"
              >
                <font-awesome-icon :icon="['fas ', 'file-arrow-down']" />
              </button>
              <button
                v-if="isAdmin && node.data.type === 'file'"
                type="button"
                class="btn btn-sm btn-outline-warning border-0 ps-1 pe-1"
                @click="replaceFichier(node.data)"
              >
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
              <button
                v-if="isAdmin && node.data.type === 'file'"
                type="button"
                class="btn btn-sm btn-outline-danger border-0 ps-1 pe-1"
                @click="removeFichier(node.data.id)"
              >
                <font-awesome-icon :icon="['far', 'trash-alt']" />
              </button>
            </template>
          </editable-tree>
        </template>
      </base-card>
    </div>
  </div>
</template>
