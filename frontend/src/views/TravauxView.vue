<template>
  <base-card>
    <template #header>
      <h3>
        <font-awesome-icon icon="fa-triangle-exclamation" class="text-warning" />
        Page en travaux
        <font-awesome-icon icon="fa-triangle-exclamation" class="text-warning" />
      </h3>
    </template>
    <template #body>
      <p>Cette page est en cours de développement et sera prochainement disponible.</p>
      <p>
        Regarder les notifications
        <router-link v-slot="{ navigate }" :to="{ name: 'about' }" custom>
          <button class="btn btn-link nav-link d-inline-block me-1 ms-1" @click="navigate">
            <font-awesome-icon :icon="['fas', 'bell']" />
            <span class="position-absolute translate-middle p-1 bg-danger rounded-circle">
              <span class="visually-hidden">Notifications</span>
            </span>
          </button>
        </router-link>
        pour ne pas manquer les nouveautés !
      </p>
    </template>
  </base-card>
</template>
