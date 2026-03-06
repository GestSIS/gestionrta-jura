<template>
  <base-card>
    <template #header>
      <h3>
        <font-awesome-icon icon="fa-triangle-exclamation" class="text-warning" />
        Page inexistante
        <font-awesome-icon icon="fa-triangle-exclamation" class="text-warning" />
      </h3>
    </template>
    <template #body>
      <router-link :to="{ name: 'login' }" class="btn btn-primary"
        >Retour à la page d'accueil</router-link
      >
    </template>
  </base-card>
</template>
