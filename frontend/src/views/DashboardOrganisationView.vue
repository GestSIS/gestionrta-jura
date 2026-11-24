<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';
import useDashboardOrganisations from '../composables/useDashboardOrganisations';

const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});

const route = useRoute();
const isAgriculteursSection = computed(() =>
  route.name?.toString().startsWith('dashboard-agriculteurs'),
);

// Même ordre que la liste du tableau de bord
const { loading, computedOrganisations } = useDashboardOrganisations();

const currentIndex = computed(() =>
  computedOrganisations.value.findIndex((o) => String(o.id) === organisationId),
);
const current = computed(() => computedOrganisations.value[currentIndex.value] ?? null);
const previous = computed(() =>
  currentIndex.value > 0 ? computedOrganisations.value[currentIndex.value - 1] : null,
);
const next = computed(() =>
  currentIndex.value >= 0 ? (computedOrganisations.value[currentIndex.value + 1] ?? null) : null,
);

// Conserve le sous-onglet courant, ne change que l'organisation
const targetFor = (org) => ({
  name: route.name,
  params: { ...route.params, organisationId: String(org.id) },
});
</script>

<template>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item">
          <router-link :to="{ name: 'dashboard' }">Tableau de bord</router-link>
        </li>
        <li class="breadcrumb-item active" aria-current="page">{{ current?.nom ?? '…' }}</li>
      </ol>
    </nav>
    <div v-if="!loading && currentIndex !== -1" class="btn-group">
      <router-link
        v-if="previous"
        :to="targetFor(previous)"
        class="btn btn-sm btn-outline-primary"
        aria-label="Organisation précédente"
        :title="previous.nom"
      >
        <font-awesome-icon :icon="['fas', 'angle-left']" />
      </router-link>
      <button
        v-else
        type="button"
        class="btn btn-sm btn-outline-primary"
        aria-label="Organisation précédente"
        disabled
      >
        <font-awesome-icon :icon="['fas', 'angle-left']" />
      </button>
      <span class="btn btn-sm btn-outline-primary disabled">
        {{ currentIndex + 1 }} / {{ computedOrganisations.length }}
      </span>
      <router-link
        v-if="next"
        :to="targetFor(next)"
        class="btn btn-sm btn-outline-primary"
        aria-label="Organisation suivante"
        :title="next.nom"
      >
        <font-awesome-icon :icon="['fas', 'angle-right']" />
      </router-link>
      <button
        v-else
        type="button"
        class="btn btn-sm btn-outline-primary"
        aria-label="Organisation suivante"
        disabled
      >
        <font-awesome-icon :icon="['fas', 'angle-right']" />
      </button>
    </div>
  </div>
  <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-sapeurs', params: { organisationId } }"
        role="tab"
        class="nav-link"
        :class="{ active: !isAgriculteursSection }"
      >
        Sapeurs
      </router-link>
    </li>
    <li>
      <router-link
        :to="{ name: 'dashboard-agriculteurs', params: { organisationId } }"
        role="tab"
        class="nav-link"
        :class="{ active: isAgriculteursSection }"
      >
        Agriculteurs
      </router-link>
    </li>
  </ul>
  <div class="tab-content">
    <router-view />
  </div>
</template>
