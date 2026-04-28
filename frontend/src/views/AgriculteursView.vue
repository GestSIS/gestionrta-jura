<script setup>
import { computed, ref } from 'vue';
import { groupedByData } from '../tools/index.js';
import useModal from '../composables/useModal.js';
import useAuth from '../composables/useAuth.js';
import OrganisationService from '../api/OrganisationService.js';
import AgriculteurService from '../api/AgriculteurService.js';
import MoyenContact from '../components/MoyenContact.vue';
import useNotification from '../composables/useNotification.js';

const { isAdmin, user } = useAuth();

const loading = ref(true);
const communes = ref({});

OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const agriculteurs = ref([]);
const organisations = ref([]);
const loadData = async () => {
  loading.value = true;
  await AgriculteurService.getAgriculteurs().then(({ data }) => (agriculteurs.value = data.data));
  loading.value = false;
};
loadData();

const computedAgriculteurs = computed(() => {
  const indexedAgriculteurs = groupedByData(agriculteurs.value, 'organisation_id');

  if (Object.entries(communes.value).length > 0) {
    indexedAgriculteurs[user.value.organisation_id] = [
      ...(indexedAgriculteurs[user.value.organisation_id] ?? []),
    ];
  }

  return Object.fromEntries(
    Object.entries(indexedAgriculteurs).map(([orgId, agriculteurs]) => {
      return [
        orgId,
        Object.fromEntries([
          ...(communes.value[orgId] ?? []).map((commune) => [commune, []]),
          ...Object.entries(groupedByData(agriculteurs, 'communes')),
        ]),
      ];
    }),
  );
});

const awn = useNotification();
const { confirm, show } = useModal();

const computedListes = computed(
  () =>
    new Set([
      ...agriculteurs.value.map((a) => a.communes),
      ...Object.values(communes.value).flat(),
    ]),
);
const ajoutAgriculteur = () =>
  show({
    component: 'ModalAgriculteur',
    callback: loadData,
    data: { agriculteur: {}, communes: computedListes.value },
  });
const update = (agriculteur) =>
  show({
    component: 'ModalAgriculteur',
    callback: loadData,
    data: { agriculteur, communes: computedListes.value },
  });
const reorder = (agriculteur, priorite) => {
  console.log(agriculteur, priorite);
  AgriculteurService.reorderAgriculteur({ ...agriculteur, tri: priorite })
    .then(loadData)
    .catch((e) => {
      loadData();
      awn.warning(
        e?.message ??
          "Une erreur est survenue durant le changement de priorité. Veuillez réessayer ou contacter l'administrateur",
      );
    });
};
const remove = (agriculteur) =>
  confirm(
    'Êtes-vous sûr de vouloir supprimer cet agriculteur ?',
    "Attention, la suppression d'un agriculteur est irréversible !",
  ).then(async () => {
    await AgriculteurService.deleteAgriculteur(agriculteur.id);
    loadData(false);
  });

const ajoutListe = (organisationId) =>
  show({
    component: 'ModalCommunes',
    callback: (commune) => {
      if (commune) {
        communes.value[organisationId] = [...(communes.value[organisationId] ?? []), commune];
      }
    },
  });

const modifierListe = (communes, agriculteurs) =>
  show({
    component: 'ModalCommunes',
    data: { communes },
    callback: (commune) => {
      if (commune && commune.toUpperCase() !== communes.toUpperCase()) {
        Promise.all(
          agriculteurs.map((agriculteur) =>
            AgriculteurService.updateAgriculteur({
              ...agriculteur,
              communes: commune,
            }),
          ),
        )
          .then(() => loadData())
          .catch(() => {
            loadData();
            awn.warning(
              "Une erreur est survenue durant la modification de la liste. Veuillez réessayer ou contacter l'administrateur",
            );
          });
      }
    },
  });

const fields = [
  { title: 'Priorité', key: 'tri' },
  { title: 'Nom', key: 'agriculteur' },
  { title: 'Lieu-dit', key: 'lieudit' },
  { title: 'Capacité', key: 'capacites', slot: 'capacites' },
  { title: 'Contacts', key: 'moyensContact', slot: 'contacts' },
  ...(isAdmin.value ? [] : [{ title: 'Actions', slot: 'actions' }]),
];
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card v-if="Object.keys(computedAgriculteurs).length === 0">
        <template #header>
          <h2>Aucune liste</h2>
        </template>
        <template #body>
          <p>Il n'y a aucune liste d'agriculteurs pour le moment.</p>
          <button type="button" class="btn btn-primary" @click="ajoutListe(user.organisation_id)">
            Ajouter une liste
          </button>
        </template>
      </base-card>
      <base-card v-for="(liste, organisationId) in computedAgriculteurs" :key="organisationId">
        <template #header>
          <h2>{{ organisations.find((o) => o.id == organisationId)?.nom }}</h2>
          <!-- v-if="!isAdmin" -->
          <div>
            <button
              type="button"
              class="btn btn-outline-primary"
              @click="ajoutAgriculteur(organisationId)"
            >
              Ajouter agriculteur
            </button>
            <button
              type="button"
              class="btn btn-outline-primary ms-2"
              @click="ajoutListe(organisationId)"
            >
              Ajouter une liste
            </button>
          </div>
        </template>
        <template #body-table>
          <div v-for="(agriculteurs, communes) in liste" :key="communes">
            <h5 class="ms-3 mt-2">
              {{ communes }}
              <button
                type="button"
                class="btn btn-sm btn-outline-primary border-0"
                aria-label="Modifier la liste"
                @click="modifierListe(communes, agriculteurs)"
              >
                <font-awesome-icon :icon="['far', 'edit']" />
              </button>
            </h5>
            <base-table
              :fields="fields"
              :data="agriculteurs"
              no-data="Aucun agriculteur dans cette liste"
            >
              <template #capacites="{ rowData }">
                {{ rowData.capacites.map((c) => c.capacite + ' litres').join(', ') }}
              </template>
              <template #contacts="{ rowData }">
                <ol class="mb-0">
                  <li v-for="contact in rowData.moyens_contact" :key="contact.id">
                    <MoyenContact :moyenContact="contact" />
                  </li>
                </ol>
              </template>
              <template #actions="{ rowData }">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-primary border-0"
                  aria-label="Modifier l'agriculteur"
                  @click="update(rowData)"
                >
                  <font-awesome-icon :icon="['far', 'edit']" />
                </button>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger border-0"
                  aria-label="Supprimer l'agriculteur"
                  @click="remove(rowData)"
                >
                  <font-awesome-icon :icon="['far', 'trash-alt']" />
                </button>
                <button
                  type="button"
                  v-if="agriculteurs[0].id !== rowData.id"
                  :disabled="agriculteurs[0].id === rowData.id"
                  class="btn btn-sm btn-outline-primary border-0"
                  aria-label="Déplacer vers le haut"
                  @click="reorder(rowData, rowData.tri - 1)"
                >
                  <font-awesome-icon :icon="['fas', 'arrow-up']" />
                </button>
                <button
                  v-if="agriculteurs[agriculteurs.length - 1].id !== rowData.id"
                  type="button"
                  class="btn btn-sm btn-outline-primary border-0"
                  aria-label="Déplacer vers le bas"
                  @click="reorder(rowData, rowData.tri + 1)"
                >
                  <font-awesome-icon :icon="['fas', 'arrow-down']" />
                </button>
              </template>
            </base-table>
          </div>
        </template>
      </base-card>
    </div>
  </div>
</template>
