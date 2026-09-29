<script setup>
import { computed } from 'vue';
import MoyenContact from './MoyenContact.vue';

const props = defineProps({
  reference: {
    type: Object,
    required: true,
  },
  loading: {
    type: Boolean,
    default: () => false,
  },
});

const computedReference = computed(() => {
  const groupes = [
    ...new Set(
      props.reference.sapeurs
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
    sapeurs: props.reference.sapeurs.flatMap((s) => {
      const groupe = (s.groupes || []).find((gr) => gr.numero === g.numero);
      return groupe ? [{ ...s, abo_rapport_mob: groupe.abo_rapport_mob }] : [];
    }),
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
  <div v-if="props.loading" class="p-3 d-flex justify-content-center">
    <div class="spinner-border" role="status">
      <span class="visually-hidden">Chargement...</span>
    </div>
  </div>
  <table v-show="!props.loading" class="table table-sm">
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
            <MoyenContact
              v-if="sapeur?.moyens_contact?.[i - 1]"
              :moyenContact="sapeur?.moyens_contact?.[i - 1]"
            />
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
        <th :colspan="9 + maxNbMoyensContacts">Effectif total: {{ reference.sapeurs?.length }}</th>
      </tr>
    </tfoot>
  </table>
</template>
