<script setup>
import { useRoute } from 'vue-router';

const route = useRoute();
</script>

<template>
  <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <router-link :to="{ name: 'dashboard-sapeurs' }" exact-active-class="active" class="nav-link"
        >Modifications</router-link
      >
    </li>
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-sapeurs-historique' }"
        exact-active-class="active"
        class="nav-link"
        >Historique</router-link
      >
    </li>
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-sapeurs-reference' }"
        exact-active-class="active"
        class="nav-link"
        >Document de commandement</router-link
      >
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="home-tab">
      <router-view />
    </div>
  </div>
</template>
