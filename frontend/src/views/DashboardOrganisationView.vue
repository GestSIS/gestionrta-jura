<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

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
</script>

<template>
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
