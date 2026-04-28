<template>
  <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-agriculteurs' }"
        exact-active-class="active"
        class="nav-link"
        >Modifications</router-link
      >
    </li>
    <li class="nav-item" role="presentation">
      <router-link
        :to="{ name: 'dashboard-agriculteurs-reference' }"
        exact-active-class="active"
        class="nav-link"
        >Document de commandement - Agriculteurs</router-link
      >
    </li>
  </ul>
  <div class="tab-content">
    <div class="tab-pane fade show active" role="tabpanel" aria-labelledby="home-tab">
      <router-view />
    </div>
  </div>
</template>
