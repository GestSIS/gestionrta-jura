<script setup>
import { ref, computed } from 'vue';
import useAuth from '../composables/useAuth.js';
import ReferenceService from '../api/ReferenceService.js';
import OrganisationService from '../api/OrganisationService.js';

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
    .sort((a, b) => a - b)
    .map((numero) => ({ numero }));

  return groupes.map((g) => ({
    numero: g.numero,
    sapeurs: reference.value.sapeurs.filter((s) =>
      (s.groupes || []).some((gr) => gr.numero === g.numero),
    ),
  }));
});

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
                  <th :colspan="7 + maxNbMoyensContacts" class="table-secondary">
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
                  <th :colspan="maxNbMoyensContacts">Téléphones</th>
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
                  <td v-for="i in maxNbMoyensContacts" :key="i">
                    {{ sapeur.moyens_contact?.[i - 1]?.numero || '' }}
                  </td>
                </tr>
              </tbody>
              <tbody>
                <tr>
                  <td :colspan="7 + maxNbMoyensContacts">
                    Nombre sapeurs:
                    <strong>{{ groupe.sapeurs.length }}</strong>
                  </td>
                </tr>
              </tbody>
            </template>
            <tfoot v-if="reference.sapeurs?.length">
              <tr>
                <th :colspan="7 + maxNbMoyensContacts">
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
