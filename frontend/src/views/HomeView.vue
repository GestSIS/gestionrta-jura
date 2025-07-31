<script setup>
import useAuth from '../composables/useAuth';
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';

const { authenticated, user, login } = useAuth();

const form = reactive({
  email: '',
  password: '',
});
const error = ref();

const router = useRouter();

if (authenticated === true) {
  router.push({ name: 'dashboard' });
}

const submitLogin = async () => {
  try {
    await login(form);
    router.push({ name: 'about' });
  } catch (e) {
    // TODO: Proper error management
    console.log('hum ... ', e);
  }
};
</script>

<template>
  <img class="fixed-top m-3" src="/logo_ECA.png" alt="Logo ECA Jura" />
  <main class="d-flex align-items-center form-signin w-100 h-100 m-auto">
    <form @submit.prevent="submitLogin">
      <h1>GestionRTA-Jura</h1>
      <!-- <h3 class="h3 mb-3">Veuillez-vous connecter</h3> -->
      <div class="form-floating">
        <input
          type="email"
          required
          class="form-control"
          id="floatingInput"
          placeholder="nom@exemple.com"
          style=""
          autofocus
          v-model="form.email"
          :class="{ 'is-invalid': error }"
        />
        <label for="floatingInput">Email</label>
      </div>
      <div class="form-floating">
        <input
          type="password"
          class="form-control"
          id="floatingPassword"
          placeholder="Mot de passe"
          required
          v-model="form.password"
          :class="{ 'is-invalid': error }"
        />
        <label for="floatingPassword">Password</label>
      </div>
      <div v-if="error" class="invalid-feedback">Informations de connexion invalides</div>
      <button class="btn btn-lg btn-primary w-100 py-2 mt-4" type="submit">Se connecter</button>
      <p class="mt-5 mb-3 text-body-secondary">©GestionRTA-Jura {{ new Date().getFullYear() }}</p>

      <!-- <router-link
        :to="{ name: 'forgotten-password' }"
        class="btn btn-link is-active"
      >Mot de passe oublié</router-link> -->
    </form>
  </main>
</template>

<style scoped>
.form-signin {
  max-width: 330px;
  padding: 1rem;
}
</style>
