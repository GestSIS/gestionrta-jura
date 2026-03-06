<script setup>
const { organisationId } = defineProps({
  organisationId: {
    type: String,
    required: true,
  },
});
</script>

<template>
  <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-sapeurs', params: { id: organisationId } }"
        role="tab"
        class="nav-link"
        exact-active-class="active"
      >
        Sapeurs
      </router-link>
    </li>
    <li>
      <router-link
        :to="{ name: 'dashboard-agriculteurs', params: { id: organisationId } }"
        role="tab"
        class="nav-link"
        exact-active-class="active"
      >
        Agriculteurs
      </router-link>
    </li>
    <li>
      <router-link
        :to="{ name: 'dashboard-reference', params: { id: organisationId } }"
        role="tab"
        class="nav-link"
        exact-active-class="active"
      >
        Document de commandement
      </router-link>
    </li>
  </ul>
  <div class="tab-content">
    <router-view />
  </div>
</template>
