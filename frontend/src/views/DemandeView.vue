<script setup>
import { computed, ref } from 'vue';
import DemandeService from '../api/DemandeService.js';
import useAuth from '../composables/useAuth.js';
import useModal from '../composables/useModal.js';

const { id } = defineProps({
  id: {
    type: String,
    required: true,
  },
});

const { isAdmin } = useAuth();

const loading = ref(true);
const demande = ref({ statut: 0, sapeurs: [] });
const demandePrecedente = ref({ sapeurs: [] });

const loadData = async (reload = true) => {
  if (reload) {
    loading.value = true;
    demande.value = (await DemandeService.getDemande(id)).data?.data;
    const demandes =
      (await DemandeService.getDemandes(1, demande.value.created_at)).data?.data ?? [];
    if (demandes.length > 0) {
      demandePrecedente.value = (await DemandeService.getDemande(demandes[0].id)).data?.data;
    }
    loading.value = false;
  }
};
loadData(true);

const fields = [
  { designation: 'Nom', key: 'nom' },
  { designation: 'Prénom', key: 'prenom' },
  { designation: 'Date de naissance', key: 'date_naissance' },
  { designation: 'Email', key: 'email' },
  { designation: 'Fonction', key: 'fonction' },
  { designation: 'NPA', key: 'npa' },
  { designation: 'Localité', key: 'localite' },
  { designation: 'Adresse', key: 'adresse' },
];

const computedDemande = computed(() => {
  const indexedCurrent = Object.fromEntries(demande.value.sapeurs.map((s) => [s.uuid, s]));
  const indexedPrevious = Object.fromEntries(
    demandePrecedente.value.sapeurs.map((s) => [s.uuid, s]),
  );

  const compare = (s1, s2) => s1?.toLowerCase()?.trim() !== s2?.toLowerCase()?.trim();
  const diffSapeur = (s1, s2) => {
    const diffBasicFields = fields.map((f) => [f.key, compare(s1[f.key], s2[f.key])]);

    const currentGroupes = new Set(s1.groupes.map((g) => g.numero));
    const previousGroupes = new Set(s2.groupes.map((g) => g.numero));
    const groupes = [...new Set([...currentGroupes, ...previousGroupes])];
    groupes.sort();
    const diffGroupes = groupes.map((g) => ({
      numero: g,
      added: currentGroupes.has(g) && !previousGroupes.has(g),
      removed: !currentGroupes.has(g) && previousGroupes.has(g),
    }));

    const indexes = [0, 1, 2];
    s2.moyens_contact.sort();
    const previousNumbers = indexes.map((i) => s2.moyens_contact[i]?.numero ?? null);
    const currentNumbers = indexes.map((i) => s1.moyens_contact[i]?.numero ?? null);
    const diffContacts = indexes.map((i) => ({
      added: currentNumbers[i] !== null && previousNumbers[i] === null,
      updated:
        currentNumbers[i] !== null &&
        previousNumbers[i] !== null &&
        previousNumbers[i] !== currentNumbers[i],
      removed: currentNumbers[i] === null && previousNumbers[i] !== null,
    }));

    return Object.fromEntries([
      ...diffBasicFields,
      ['groupes', diffGroupes],
      ['moyens_contact', diffContacts],
      ['previous_moyens_contact', previousNumbers],
    ]);
  };

  let added = demande.value.sapeurs
    .filter((s) => !indexedPrevious.hasOwnProperty(s.uuid))
    .map((s) => ({ ...s, added: true, computedGroupes: s.groupes }));
  let updated = demande.value.sapeurs
    .filter((s) => indexedCurrent.hasOwnProperty(s.uuid) && indexedPrevious.hasOwnProperty(s.uuid))
    .map((s) => ({
      ...s,
      computedGroupes: s.groupes,
      diff: diffSapeur(s, indexedPrevious[s.uuid]),
    }));
  let removed = demandePrecedente.value.sapeurs
    .filter((s) => !indexedCurrent.hasOwnProperty(s.uuid))
    .map((s) => ({ ...s, removed: true, computedGroupes: s.groupes }));
  return [...added, ...updated, ...removed];
});

const maxNbGroupes = computed(() =>
  Math.max(0, ...computedDemande.value.map((s) => s.diff?.groupes?.length ?? s.groupes.length)),
);
const maxNbTelephones = computed(() =>
  Math.max(0, ...demande.value.sapeurs.map((s) => s.moyens_contact.length)),
);

const removeSapeur = async (sapeur) => {
  if (sapeur.id) {
    await DemandeService.removeSapeur(id, sapeur.id);
  }
  demande.value.sapeurs = demande.value.sapeurs.filter((s) => s.uuid !== sapeur.uuid);
};

const { confirm, show } = useModal();

const ajoutSapeur = () =>
  show({
    component: 'ModalSapeur',
    data: { demande_id: id },
    callback: (sapeur) => {
      if (sapeur) {
        demande.value.sapeurs.push(sapeur);
      }
    },
  });

const editSapeur = async (sapeur) =>
  show({
    component: 'ModalSapeur',
    data: sapeur,
    callback: (sapeur) => {
      if (sapeur) {
        demande.value.sapeurs = demande.value.sapeurs.map((s) => (s.id === sapeur.id ? sapeur : s));
      }
    },
  });

const soumettre = () =>
  confirm(
    'Etes-vous prêt à souettre ces modifications ?',
    'Une fois validés, vous ne pourrez plus faire de changements et devrez recréer une nouvelle demande.',
  ).then(() => {
    DemandeService.updateDemande({ ...demande.value, soumettre: true }).then(loadData);
  });
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <h2>Sapeurs</h2>
          <span v-if="demande.statut === 1"
            >Demande soumise le:
            <em>{{ new Date(demande.soumise).toLocaleString('fr-CH').slice(0, 16) }}</em></span
          >
          <button
            v-if="demande.statut === 0"
            type="button"
            class="btn btn-outline-primary"
            @click="soumettre"
          >
            Soumettre
          </button>
          <button
            v-if="isAdmin && demande.statut === 1"
            type="button"
            class="btn btn-outline-primary"
          >
            Validée
          </button>
        </template>
        <template #body-table>
          <table class="table table-sm mb-0">
            <thead>
              <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Email</th>
                <th>Fonction</th>
                <th>NPA</th>
                <th>Localité</th>
                <th>Adresse</th>
                <th v-for="i in maxNbGroupes">Groupe {{ i }}</th>
                <th v-for="i in maxNbTelephones">Tel {{ i }}</th>
                <th v-if="demande.statut === 0"></th>
              </tr>
            </thead>
            <tbody>
              <tr v-if="(computedDemande ?? []).length === 0">
                <td :colspan="10 + maxNbGroupes + maxNbTelephones">Aucun sapeur</td>
              </tr>
              <tr
                v-for="sapeur in computedDemande ?? []"
                :key="sapeur.uuid"
                :class="{ 'table-success': sapeur.added, 'table-danger': sapeur.removed }"
              >
                <td :class="{ 'text-warning': sapeur.diff?.nom }">{{ sapeur.nom }}</td>
                <td :class="{ 'text-warning': sapeur.diff?.prenom }">{{ sapeur.prenom }}</td>
                <td :class="{ 'text-warning': sapeur.diff?.date_naissance }">
                  {{ sapeur.date_naissance }}
                </td>
                <td :class="{ 'text-warning': sapeur.diff?.email }">{{ sapeur.email }}</td>
                <td :class="{ 'text-warning': sapeur.diff?.fonction }">
                  {{ sapeur.fonction || '-' }}
                </td>
                <td :class="{ 'text-warning': sapeur.diff?.npa }">{{ sapeur.npa }}</td>
                <td :class="{ 'text-warning': sapeur.diff?.localite }">{{ sapeur.localite }}</td>
                <td :class="{ 'text-warning': sapeur.diff?.adresse }">{{ sapeur.adresse }}</td>
                <td v-for="i in maxNbGroupes" :key="i">
                  <span
                    :class="{
                      'text-success': (sapeur.diff?.groupes ?? {})[i - 1]?.added,
                      'text-warning': (sapeur.diff?.groupes ?? {})[i - 1]?.updated,
                      'text-danger text-decoration-line-through': (sapeur.diff?.groupes ?? {})[
                        i - 1
                      ]?.removed,
                    }"
                    >{{ ((sapeur.diff?.groupes ?? sapeur.groupes)[i - 1] ?? {})?.numero }}</span
                  >
                </td>
                <td v-for="i in maxNbTelephones" :key="i">
                  <span
                    :class="{
                      'text-success': (sapeur.diff?.moyens_contact ?? {})[i - 1]?.added,
                      'text-warning': (sapeur.diff?.moyens_contact ?? {})[i - 1]?.updated,
                      'text-danger text-decoration-line-through': (sapeur.diff?.moyens_contact ??
                        {})[i - 1]?.removed,
                    }"
                    >{{
                      (sapeur.moyens_contact[i - 1] ?? {})?.numero ??
                      sapeur.diff?.previous_moyens_contact[i - 1]
                    }}</span
                  >
                </td>
                <td v-if="demande.statut === 0">
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-primary border-0"
                    @click="editSapeur(sapeur)"
                  >
                    <font-awesome-icon :icon="['far', 'edit']" />
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-danger border-0"
                    @click="removeSapeur(sapeur)"
                  >
                    <font-awesome-icon :icon="['far', 'trash-alt']" />
                  </button>
                </td>
                <!-- <td v-if="demande.statut === 1">
                  TODO: Marquée changements effectués et reporté dans saga/autre
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-primary border-0"
                    @click="validateChange(sapeur)"
                  >
                    <font-awesome-icon :icon="['far', 'edit']" />
                  </button>
                </td> -->
              </tr>
            </tbody>
            <tfoot v-if="demande.statut === 0">
              <tr>
                <td :colspan="10 + maxNbGroupes + maxNbTelephones">
                  <button class="btn btn-sm btn-primary" @click="ajoutSapeur">Ajout sapeur</button>
                </td>
              </tr>
            </tfoot>
          </table>
        </template>
      </base-card>
    </div>
  </div>
</template>
