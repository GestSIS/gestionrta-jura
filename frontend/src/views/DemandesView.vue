<script setup>
import { computed, ref } from 'vue';
import useModal from '../composables/useModal.js';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import { useRouter } from 'vue-router';
import OrganisationService from '../api/OrganisationService.js';
import useNotification from '../composables/useNotification.js';

const router = useRouter();
const auth = useAuth();

const loading = ref(true);
OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const organisation = computed(() =>
  organisations.value.find((o) => o.id == auth.user.value.organisation_id),
);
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
    organisation: organisations.value.find((o) => o.id === d.organisation_id)?.nom,
    statut_desc: (auth.isAdmin.value
      ? { 1: 'A traiter', 2: 'Traitement en cours', 3: 'Traitée' }
      : { 0: "En cours d'édition", 1: 'Soumise', 2: 'Traitement en cours', 3: 'Traitée' })[
      d.statut
    ],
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
    router.push({ name: 'demande', params: { id: d.data.data.id } }),
  );
};
const remove = (demande) =>
  confirm(
    'Voulez-vous vraiment supprimer cette demande ?',
    "Attention, la suppression d'une demande est irréversible ! Tous les modifications de cette demande seront perdues !",
  )
    .then(() => DemandeService.deleteDemande(demande.id))
    .then(loadData);

const fields = [
  { title: 'Soumise le', key: 'soumise', type: 'datetime' },
  { title: 'Traitement en cours le', key: 'en_traitement', type: 'datetime' },
  { title: 'Traitée le', key: 'traitee', type: 'datetime' },
  ...(auth.isAdmin.value ? [{ title: 'Organisation', key: 'organisation' }] : []),
  { title: 'Statut', key: 'statut_desc' },
  { title: 'Actions', key: 'id', slot: 'actions' },
];
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <div>
            <h2>Demandes</h2>
            <h4>{{ organisation?.nom }}</h4>
          </div>
          <button
            v-if="!auth.isAdmin.value"
            type="button"
            class="btn btn-outline-primary"
            @click="create()"
          >
            Nouvelle demande
          </button>
        </template>
        <template #body-table>
          <base-table :loading="loading" :fields="fields" :data="computedDemandes">
            <template #actions="{ rowData }">
              <router-link
                v-slot="{ navigate }"
                :to="{ name: 'demande', params: { id: rowData.id } }"
              >
                <button
                  class="btn btn-sm btn-outline-primary border-0"
                  :aria-label="rowData.statut === 0 ? 'Modifier la demande' : 'Voir la demande'"
                  @click="navigate"
                >
                  <font-awesome-icon :icon="['far', rowData.statut === 0 ? 'edit' : 'eye']" />
                </button>
              </router-link>
              <button
                v-if="!auth.isAdmin.value && rowData.statut === 0"
                type="button"
                class="btn btn-sm btn-outline-danger border-0"
                aria-label="Supprimer la demande"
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
