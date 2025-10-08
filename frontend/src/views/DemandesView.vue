<script setup>
import { computed, ref } from 'vue';
import useModal from '../composables/useModal.js';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import { useRouter } from 'vue-router';
import OrganisationService from '../api/OrganisationService.js';
import useNotification from '../composables/useNotification.js';

const router = useRouter();
const { isAdmin } = useAuth();

const loading = ref(true);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const demandes = ref([]);
const organisations = ref([]);
const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    await DemandeService.getDemandes().then(({ data }) => (demandes.value = data.data));
    loading.value = false;
  }
};
loadData(true);

const computedDemandes = computed(() =>
  demandes.value.map((d) => ({
    ...d,
    organisation: organisations.value.find((o) => o.id === d.id)?.nom,
    statut_desc: (isAdmin.value
      ? { 1: 'A traiter', 2: 'Traitée' }
      : { 0: "En cours d'édition", 1: 'Soumise', 2: 'Traitée' })[d.statut],
  })),
);

const awn = useNotification();
const { confirm } = useModal();
const create = () => {
  if (demandes.value.some((d) => d.statut === 0)) {
    awn.warning(
      "Une demande en cours d'édition existe déjà. Veuillez soumettre celle-ci avant d'en créer une nouvelle.",
    );
    return;
  }
  DemandeService.createDemande({}).then((d) =>
    router.push({ name: 'demandes', params: { id: d.data.data.id } }),
  );
};
// const update = (organisation) =>
//   show({ component: 'ModalOrganisation', data: organisation, callback: loadData });
const remove = (demande) =>
  confirm(
    'Voulez-vous vraiment supprimer cette demande ?',
    "Attention, la suppression d'une demande est irréversible ! Tous les modifications de cette demande seront perdues !",
  )
    .then(() => DemandeService.deleteDemande(demande.id))
    .then(loadData);

const fields = [
  { title: 'Date', key: 'soumise', type: Date },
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
          <base-table :loading="loading" :fields="fields" :data="computedDemandes">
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
