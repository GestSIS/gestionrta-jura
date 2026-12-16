<script setup>
import { reactive, ref, useTemplateRef } from 'vue';
import useModal from '../../composables/useModal.js';
import OrganisationService from '../../api/OrganisationService.js';
import FichierService from '../../api/FichierService.js';
import useNotification from '../../composables/useNotification.js';

const organisations = (await OrganisationService.getOrganisations()).data.data;
const fichiersExistants = (await FichierService.getFichiers()).data.data;

const { callback } = defineProps({
  callback: {
    type: Function,
    required: true,
  },
});

const errors = ref({});
const form = reactive({
  fichiers: [],
});

const inputFiles = useTemplateRef('input-files');
const { close } = useModal();
const awn = useNotification();

const openSelector = () => {
  inputFiles.value.click();
};

const validExtensions = ['.pdf', '.xlsx', '.docx', '.ods', '.odt'];

const isValidFileType = (file) => {
  const validTypes = [
    'application/pdf',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
  ];
  return (
    validTypes.includes(file.type) ||
    validExtensions.some((ext) => file.name.toLowerCase().endsWith(ext))
  );
};

// Un fichier n'en remplace un autre que s'il a le même nom dans la même organisation
const fichierRemplace = ({ file, organisation_id }) =>
  fichiersExistants.find((f) => f.nom === file.name && f.organisation_id === organisation_id);

const addFiles = (files) => {
  if (files.length === 0) {
    return;
  }

  const validFiles = files.filter(isValidFileType);
  const invalidFiles = files.filter((f) => !isValidFileType(f));

  if (invalidFiles.length > 0) {
    awn.warning(
      `${invalidFiles.length} fichier(s) ignoré(s). Seuls les fichiers PDF, XLSX, DOCX, ODS et ODT sont acceptés.`,
    );
  }

  if (validFiles.length === 0) {
    return;
  }

  const mappedFiles = validFiles.map((f) => {
    // Présélectionne l'organisation si un fichier du même nom existe déjà
    const replacedFile = fichiersExistants.find((fichier) => fichier.nom === f.name);
    return {
      file: f,
      organisation_id: replacedFile?.organisation_id ?? null,
      id: Math.random(),
    };
  });

  form.fichiers = [...form.fichiers, ...mappedFiles];
};
const changeFiles = (e) => {
  if (!e.target.files) {
    return;
  }
  addFiles([...e.target.files]);
};
const drop = (e) => {
  let droppedFiles = e.dataTransfer.files;
  if (!droppedFiles) return;
  addFiles([...droppedFiles]);
};

const removeFile = (file) => {
  form.fichiers = form.fichiers.filter((f) => {
    return f != file;
  });
};

const save = () => {
  if (form.fichiers.length === 0) {
    awn.warning('Sélectionnez au moins un fichier');
    return;
  }
  FichierService.uploadFichiers(
    form.fichiers.map((f) => ({ ...f, fichierId: fichierRemplace(f)?.id })),
  )
    .then(() => {
      awn.success('Fichiers chargés avec succès');
      close();
      callback();
    })
    .catch((err) => {
      errors.value = err.response?.data?.errors ?? {};
      awn.alert('Le chargement des fichiers a échoué, veuillez réessayer.');
    });
};

const fields = [
  { title: 'Fichier', slot: 'nom' },
  { title: 'Organisation', slot: 'organisation' },
  { title: 'Actions', slot: 'actions' },
];
</script>

<template>
  <form @submit.prevent="save">
    <div class="modal-header">
      <h5 id="exampleModalLabel" class="modal-title">Ajouter des fichiers</h5>
      <button type="button" class="btn-close" aria-label="Fermer" @click="close"></button>
    </div>
    <div class="modal-body">
      <base-table
        v-if="form.fichiers.length"
        :fields="fields"
        :data="form.fichiers"
        :hideDownload="true"
      >
        <template #nom="{ rowData }">
          <span
            v-tooltip="
              fichierRemplace(rowData)
                ? 'Attention, ce fichier va remplacer un fichier existant avec le même nom dans cette organisation'
                : null
            "
          >
            <font-awesome-icon
              icon="fa-triangle-exclamation"
              class="text-warning"
              v-if="fichierRemplace(rowData)"
            />
            {{ rowData.file.name }} ({{ Math.round(rowData.file.size / 1024) }} kb)
          </span>
        </template>
        <template #organisation="{ rowData }">
          <base-select
            v-model="rowData.organisation_id"
            :options="organisations"
            :required="true"
            display-key="nom"
            base-option="Toutes les organisation"
            :base-value="null"
            :class="{ 'is-invalid': errors['organisation_id'] }"
          />
        </template>
        <template #actions="{ rowData }">
          <button
            type="button"
            class="btn btn-sm btn-outline-danger"
            @click.prevent="removeFile(rowData)"
            title="Remove"
          >
            <font-awesome-icon :icon="['far', 'trash-alt']" />
          </button>
        </template>
      </base-table>
      <div class="row">
        <div class="col-12">
          <input
            ref="input-files"
            id="my-file-input"
            type="file"
            multiple
            :accept="validExtensions.join(',')"
            class="d-none"
            @change="changeFiles"
          />
          <div
            role="button"
            class="text-center border border-primary border-dashed p-5"
            @dragover.prevent
            @drop.prevent="drop"
            @click.prevent="openSelector"
          >
            <p>
              <font-awesome-icon :icon="['fas', 'arrow-up-from-bracket']" size="2x" />
            </p>
            <p>Glissez et déposez vos fichiers ici (PDF, XLSX, DOCX, ODT, ODS)</p>
            <p>Ou cliquez ici pour ajouter des fichiers</p>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" @click="close">Fermer</button>
      <button type="submit" class="btn btn-primary">
        {{ form.id ? 'Remplacer' : 'Ajouter' }}
      </button>
    </div>
  </form>
</template>
