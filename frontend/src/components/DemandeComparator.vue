<script setup>
import { computed } from 'vue';
import { compare } from '../composables/useDemandeComparator.js';
import useAuth from '../composables/useAuth.js';
import { formatPhoneNumber } from '../composables/usePhoneFormatter';

const props = defineProps({
  next: {
    type: Object,
    required: true,
  },
  previous: {
    type: Object,
    required: true,
  },
  minify: {
    type: Boolean,
    default: () => false,
  },
  // false : n'ignore pas les différences de mise en forme des adresses (voir compare())
  advancedComparison: {
    type: Boolean,
    default: true,
  },
});

const { isAdmin } = useAuth();

const computedDemande = computed(() => {
  const res = compare(props.previous, props.next, { advancedComparison: props.advancedComparison }).filter(
    (s) => !props.minify || (!s.traite && (s.added || s.removed || s.diff?.updated)),
  );
  return res;
});

const maxNbGroupes = computed(() =>
  Math.max(
    0,
    ...computedDemande.value.map((s) => s.diff?.groupes?.length ?? s.groupes?.length ?? 0),
  ),
);
const maxNbTelephones = computed(() =>
  Math.max(
    0,
    ...computedDemande.value.map((s) =>
      Math.max(
        s.moyens_contact?.length ?? 0,
        s.diff?.moyens_contact?.length ?? 0,
        s.diff?.previous_moyens_contact?.length ?? 0,
      ),
    ),
  ),
);
</script>

<template>
  <table class="table table-sm mb-0">
    <thead>
      <tr>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Date de naissance</th>
        <!-- <th>Email</th> -->
        <th>Fonction</th>
        <th>Localité</th>
        <th>Adresse</th>
        <th v-for="i in maxNbGroupes">Groupe {{ i }}</th>
        <th v-for="i in maxNbTelephones">Tel {{ i }}</th>
        <th
          v-if="(props.next.statut === 0 && !isAdmin) || (isAdmin && props.next.statut >= 1)"
        ></th>
      </tr>
    </thead>
    <tbody>
      <tr v-if="(computedDemande ?? []).length === 0">
        <td :colspan="10 + maxNbGroupes + maxNbTelephones">
          <span v-if="next.sapeurs.length === 0">Aucun sapeur</span>
          <span v-else>Toutes les modifications ont été validées</span>
        </td>
      </tr>
      <tr
        v-for="sapeur in computedDemande ?? []"
        :key="sapeur.uuid"
        :class="{ 'table-success': sapeur.added, 'table-danger text-decoration-line-through': sapeur.removed }"
      >
        <td :class="{ 'text-warning': sapeur.diff?.nom }">
          {{ sapeur.nom }}
          <br />
          <del class="text-danger" v-if="sapeur.diff?.nom">{{ sapeur.diff?.old_nom }}</del>
        </td>
        <td :class="{ 'text-warning': sapeur.diff?.prenom }">
          {{ sapeur.prenom }}
          <br />
          <del class="text-danger" v-if="sapeur.diff?.prenom">{{ sapeur.diff?.old_prenom }}</del>
        </td>
        <td :class="{ 'text-warning': sapeur.diff?.date_naissance }">
          {{ new Date(sapeur.date_naissance).toLocaleDateString('fr-CH').slice(0, 10) ?? '' }}
        </td>
        <!-- <td :class="{ 'text-warning': sapeur.diff?.email }">{{ sapeur.email }}</td> -->
        <td :class="{ 'text-warning': sapeur.diff?.fonction }">
          {{ sapeur.fonction || '-' }}
          <br />
          <del class="text-danger" v-if="sapeur.diff?.fonction">{{ sapeur.diff?.old_fonction || '-' }}</del>
        </td>
        <td :class="{ 'text-warning': sapeur.diff?.localite }">{{ sapeur.localite }}</td>
        <td :class="{ 'text-warning': sapeur.diff?.adresse }">
          {{ sapeur.adresse }}
          <br />
          <del class="text-danger" v-if="sapeur.diff?.adresse">{{ sapeur.diff?.old_adresse }}</del>
        </td>
        <td v-for="i in maxNbGroupes" :key="i">
          <span
            :class="{
              'text-success': (sapeur.diff?.groupes ?? {})[i - 1]?.added,
              'text-danger text-decoration-line-through': (sapeur.diff?.groupes ?? {})[i - 1]
                ?.removed,
            }"
            >{{ ((sapeur.diff?.groupes ?? sapeur.groupes)[i - 1] ?? {})?.numero }}</span
          >
        </td>
        <td v-for="i in maxNbTelephones" :key="i">
          <span
            :class="{
              'text-success': (sapeur.diff?.moyens_contact ?? {})[i - 1]?.added,
              'text-danger text-decoration-line-through': (sapeur.diff?.moyens_contact ?? {})[i - 1]
                ?.removed,
            }"
          >
            <FontAwesomeIcon
              :icon="['far', 'house']"
              v-if="(sapeur.diff ?? sapeur)?.moyens_contact?.[i - 1]?.type === 'Privé' || false"
            />
            <FontAwesomeIcon
              :icon="['fas', 'mobile-screen']"
              v-else-if="
                (sapeur.diff ?? sapeur)?.moyens_contact?.[i - 1]?.type === 'Mobile' || false
              "
            />
            <FontAwesomeIcon
              :icon="['fas', 'industry']"
              v-else-if="(sapeur.diff ?? sapeur)?.moyens_contact?.[i - 1]?.type === 'Prof' || false"
            />
            {{
              formatPhoneNumber(
                ((sapeur.diff ?? sapeur)?.moyens_contact[i - 1] ?? {})?.numero ?? '',
              )
            }}</span
          >
        </td>
        <td v-if="(props.next.statut === 0 && !isAdmin) || (isAdmin && props.next.statut >= 1)">
          <slot name="actions" :rowData="sapeur"></slot>
        </td>
      </tr>
    </tbody>
    <tfoot v-if="next.statut >= 1">
      <tr>
        <td :colspan="10 + maxNbGroupes + maxNbTelephones">
          Nb sapeurs: <strong>{{ next.sapeurs.length }}</strong>
        </td>
      </tr>
    </tfoot>
  </table>
</template>
