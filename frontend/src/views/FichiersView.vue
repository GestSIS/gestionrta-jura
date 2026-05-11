<script setup>
import { computed, reactive, ref } from 'vue';
import { groupedByData } from '../tools/index.js';
import useModal from '../composables/useModal.js';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import OrganisationService from '../api/OrganisationService.js';
import EditableTree from '../components/tree/EditableTree.vue';
import FichierService from '../api/FichierService.js';
import PdfViewer from '../components/file/PdfViewer.vue';
import ExcelViewer from '../components/file/ExcelViewer.vue';
import DocViewer from '../components/file/DocViewer.vue';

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
    children: (indexedFichiers[o.id] ?? []).map((f) => ({
      ...f,
      label: f.nom,
      description: new Date(f.updated_at ?? f.created_at).toLocaleString().slice(0, 16),
      key: 'f-' + f.id,
      type: 'file',
    })),
  }));
});

const selectedFichier = reactive({ metadata: null, content: null });
const previewLoading = ref(false);

const selected = (node) => {
  if (node && node.data.type === 'file') {
    previewLoading.value = true;
    FichierService.getFichier(node.data.id).then(({ data }) => {
      selectedFichier.metadata = node.data;
      selectedFichier.content = data;
      previewLoading.value = false;
    });
  }
};

const { confirm, show } = useModal();

const ajoutFichiers = () => show({ component: 'ModalFichiers', size: 2, callback: loadData });
const replaceFichier = (fichier) =>
  show({ component: 'ModalFichier', data: fichier, callback: loadData });
const removeFichier = (fichierId) =>
  confirm(
    'Etes-vous prêt à soumettre ces modifications ?',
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
            @click="ajoutFichiers()"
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
            @selected="selected"
          >
            <template #default="{ node }">
              <button
                v-if="node.data.type === 'file'"
                class="btn btn-sm btn-outline-primary border-0 ms-auto ps-1 pe-1"
                type="button"
                aria-label="Télécharger le fichier"
                @click="downloadFichier(node.data)"
              >
                <font-awesome-icon :icon="['fas ', 'file-arrow-down']" />
              </button>
              <button
                v-if="isAdmin && node.data.type === 'file'"
                type="button"
                class="btn btn-sm btn-outline-warning border-0 ps-1 pe-1"
                aria-label="Remplacer le fichier"
                @click="replaceFichier(node.data)"
              >
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
              <button
                v-if="isAdmin && node.data.type === 'file'"
                type="button"
                class="btn btn-sm btn-outline-danger border-0 ps-1 pe-1"
                aria-label="Supprimer le fichier"
                @click="removeFichier(node.data.id)"
              >
                <font-awesome-icon :icon="['far', 'trash-alt']" />
              </button>
            </template>
          </editable-tree>
        </template>
      </base-card>
    </div>
    <div class="col-8">
      <base-card>
        <template #header v-if="selectedFichier.metadata">
          <div>
            <h3>{{ selectedFichier.metadata?.nom }}</h3>
            <em>{{
              new Date(selectedFichier.metadata?.updated_at ?? selectedFichier.metadata?.created_at)
                .toLocaleString()
                .slice(0, 16)
            }}</em>
          </div>
          <button
            v-if="selectedFichier.metadata"
            class="btn btn-sm btn-primary"
            @click="downloadFichier(selectedFichier.metadata)"
          >
            <FontAwesomeIcon :icon="['fas', 'download']" />
            Télécharger
          </button>
        </template>
        <template #body>
          <div v-if="!selectedFichier.metadata">Sélectionnez un fichier</div>
          <div v-else-if="previewLoading">Chargement...</div>
          <pdf-viewer
            v-else-if="selectedFichier.metadata?.nom?.endsWith('.pdf')"
            :pdfData="selectedFichier.content"
          />
          <excel-viewer
            v-else-if="selectedFichier.metadata?.nom?.endsWith('.xlsx')"
            :excelData="selectedFichier.content"
          />
          <!-- <doc-viewer
            v-else-if="selectedFichier.metadata?.nom?.endsWith('.docx')"
            :excelData="selectedFichier.content"
          /> -->
          <div v-else>Rendu non disponible pour ce type de fichier</div>
        </template>
      </base-card>
    </div>
  </div>
</template>
