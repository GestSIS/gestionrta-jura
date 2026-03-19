<script setup>
import { computed, ref } from 'vue';
import { groupedByData } from '../tools/index.js';
import useModal from '../composables/useModal.js';
import useAuth from '../composables/useAuth.js';
import OrganisationService from '../api/OrganisationService.js';
import AgriculteurService from '../api/AgriculteurService.js';
import ReferenceAgriculteurService from '../api/ReferenceAgriculteurService.js';
import MoyenContact from '../components/MoyenContact.vue';

const { isAdmin, user } = useAuth();

const loading = ref(true);
const communes = ref({});

OrganisationService.getOrganisations().then(({ data }) => (organisations.value = data.data));

const agriculteurs = ref([]);
const organisations = ref([]);
const loadData = async (reload = true) => {
  loading.value = true;
  await AgriculteurService.getAgriculteurs().then(({ data }) => (agriculteurs.value = data.data));
  loading.value = false;
};
loadData(true);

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

const computedListes = computed(() => {
  return new Set([
    ...agriculteurs.value.map((a) => a.communes),
    ...Object.values(communes.value).flat(),
  ]);
});
const ajoutAgriculteur = () => {
  show({
    component: 'ModalAgriculteur',
    callback: loadData,
    data: { agriculteur: {}, communes: computedListes.value },
  });
};
const update = (agriculteur) => {
  show({
    component: 'ModalAgriculteur',
    callback: loadData,
    data: { agriculteur, communes: computedListes.value },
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

const ajoutListe = (organisationId) => {
  console.log(organisationId);
  show({
    component: 'ModalCommunes',
    callback: (commune) => {
      if (commune) {
        communes.value[organisationId] = [...(communes.value[organisationId] ?? []), commune];
      }
    },
  });
};

const { confirm, show } = useModal();

const fields = [
  { title: 'Tri', key: 'tri' },
  { title: 'Nom', key: 'agriculteur' },
  { title: 'Lieu-dit', key: 'lieudit' },
  { title: 'Capacité', key: 'capacites', slot: 'capacites' },
  { title: 'Contacts', key: 'moyensContact', slot: 'contacts' },
  { title: 'Actions', slot: 'actions' },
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
            <h5 class="ms-3 mt-2">{{ communes }}</h5>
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
                  @click="update(rowData)"
                >
                  <font-awesome-icon :icon="['far', 'edit']" />
                </button>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-danger border-0"
                  @click="remove(rowData)"
                >
                  <font-awesome-icon :icon="['far', 'trash-alt']" />
                </button>
              </template>
            </base-table>
          </div>
        </template>
      </base-card>
    </div>
  </div>
</template>
