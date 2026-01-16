<script setup>
import { ref, computed } from 'vue';
import useAuth from '../composables/useAuth.js';
import ReferenceService from '../api/ReferenceService.js';
import OrganisationService from '../api/OrganisationService.js';
import { formatPhoneNumber } from '../composables/usePhoneFormatter.js';

const { isAdmin, user } = useAuth();

const organisationId = ref(user.value.organisation_id ?? null);
const organisations = ref([]);

const loading = ref(true);
const reference = ref({ sapeurs: [] });

const loadData = async (reload = true) => {
  ReferenceService.getReference;
  if (reload) {
    loading.value = true;
    await OrganisationService.getReference(organisationId.value).then(({ data }) => {
      reference.value = data.data ?? { sapeurs: [] };
    });
    loading.value = false;
  }
};

OrganisationService.getOrganisations().then(({ data }) => {
  organisations.value = data.data;
  if (isAdmin.value) {
    organisationId.value = organisations.value[0]?.id;
  }
  loadData(true);
});

const computedReference = computed(() => {
  const groupes = [
    ...new Set(
      reference.value.sapeurs
        .map((s) => s.groupes || [])
        .flat()
        .map((g) => g.numero),
    ),
  ]
    .sort((a, b) => {
      // Extraire le numéro et le suffixe
      const matchA = a.toString().match(/^(\d+)([A-Za-z]*)$/);
      const matchB = b.toString().match(/^(\d+)([A-Za-z]*)$/);

      if (!matchA || !matchB) {
        return a.toString().localeCompare(b.toString());
      }

      const numA = parseInt(matchA[1], 10);
      const numB = parseInt(matchB[1], 10);
      const suffixA = matchA[2];
      const suffixB = matchB[2];

      // Trier d'abord par numéro
      if (numA !== numB) {
        return numA - numB;
      }

      // Puis par suffixe alphabétique
      return suffixA.localeCompare(suffixB);
    })
    .map((numero) => ({ numero }));

  return groupes.map((g) => ({
    numero: g.numero,
    sapeurs: reference.value.sapeurs.filter((s) =>
      (s.groupes || []).some((gr) => gr.numero === g.numero),
    ),
  }));
});

const organisation = computed(() => organisations.value.find((o) => o.id === organisationId.value));
const maxNbMoyensContacts = computed(() => {
  return Math.max(
    ...computedReference.value.map((g) =>
      Math.max(...g.sapeurs.map((s) => (s.moyens_contact ? s.moyens_contact.length : 0))),
    ),
    0,
  );
});
</script>

<template>
  <div class="row">
    <div class="col-12">
      <base-card>
        <template #header>
          <div>
            <h2>Document de commandement</h2>
            <h4>{{ organisation?.nom }}</h4>
            <p v-if="reference.created_at">
              Données d'alarmes au
              <em>{{
                new Date(reference?.updated_at ?? reference?.created_at)
                  .toLocaleString('fr-CH')
                  .slice(0, 16)
              }}</em>
            </p>
          </div>
          <base-select
            v-if="isAdmin"
            label="Organisation"
            valueKey="id"
            displayKey="nom"
            :options="organisations"
            v-model="organisationId"
            @change="loadData"
          />
        </template>
        <template #body-table>
          <div v-if="loading" class="p-3 d-flex justify-content-center">
            <div class="spinner-border" role="status">
              <span class="visually-hidden">Chargement...</span>
            </div>
          </div>
          <p v-else-if="(reference.sapeurs?.length ?? 0) === 0">
            Aucune référence pour cette organisation
          </p>
          <table class="table table-sm" v-else>
            <template v-for="groupe in computedReference" :key="groupe.numero">
              <thead>
                <tr>
                  <th :colspan="9 + maxNbMoyensContacts" class="table-secondary">
                    Groupe {{ groupe.numero }}
                  </th>
                </tr>
                <tr>
                  <th>Nom</th>
                  <th>Prénom</th>
                  <th>Date de naissance</th>
                  <th>Fonction</th>
                  <th>Localité</th>
                  <th>Adresse</th>
                  <th>Email</th>
                  <th>Abo rapport mob SMS</th>
                  <th :colspan="maxNbMoyensContacts">Téléphones</th>
                  <th>Groupes</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="sapeur in groupe.sapeurs" :key="sapeur.id">
                  <td>{{ sapeur.nom }}</td>
                  <td>{{ sapeur.prenom }}</td>
                  <td>
                    {{ new Date(sapeur.date_naissance).toLocaleDateString('fr-CH').slice(0, 10) }}
                  </td>
                  <td>{{ sapeur.fonction }}</td>
                  <td>{{ sapeur.localite }}</td>
                  <td>{{ sapeur.adresse }}</td>
                  <td>{{ sapeur.email }}</td>
                  <td>
                    <input type="checkbox" disabled :checked="sapeur.abo_rapport_mob" />
                  </td>
                  <td v-for="i in maxNbMoyensContacts" :key="i">
                    <FontAwesomeIcon
                      :icon="['far', 'house']"
                      v-if="sapeur?.moyens_contact?.[i - 1]?.type === 'Privé' || false"
                    />
                    <FontAwesomeIcon
                      :icon="['fas', 'mobile-screen']"
                      v-else-if="sapeur?.moyens_contact?.[i - 1]?.type === 'Mobile' || false"
                    />
                    <FontAwesomeIcon
                      :icon="['fas', 'industry']"
                      v-else-if="sapeur?.moyens_contact?.[i - 1]?.type === 'Prof' || false"
                    />
                    {{ formatPhoneNumber(sapeur?.moyens_contact?.[i - 1]?.numero || '') }}
                  </td>
                  <td>{{ sapeur.groupes.map((g) => g.numero).join(', ') }}</td>
                </tr>
              </tbody>
              <tbody>
                <tr>
                  <td :colspan="9 + maxNbMoyensContacts">
                    Nombre sapeurs:
                    <strong>{{ groupe.sapeurs.length }}</strong>
                  </td>
                </tr>
              </tbody>
            </template>
            <tfoot v-if="reference.sapeurs?.length">
              <tr>
                <th :colspan="9 + maxNbMoyensContacts">
                  Effectif total: {{ reference.sapeurs?.length }}
                </th>
              </tr>
            </tfoot>
          </table>
        </template>
      </base-card>
    </div>
  </div>
</template>
