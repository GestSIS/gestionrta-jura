<script setup>
import useAuth from '../composables/useAuth';
import { reactive, ref } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import useNotification from '../composables/useNotification';

const { authenticated, login, isAdmin } = useAuth();

const form = reactive({
  email: '',
  password: '',
});
const error = ref();

const router = useRouter();
const route = useRoute();
const awn = useNotification();

const redirectAfterLogin = () => {
  if (route.query.redirect) {
    router.push(route.query.redirect);
  } else {
    router.push({ name: isAdmin.value ? 'dashboard' : 'demandes' });
  }
};
console.log('Redirecting to:', route.query.redirect);
if (authenticated === true) {
  redirectAfterLogin();
}

const submitLogin = async () => {
  try {
    await login(form);
    redirectAfterLogin();
  } catch (e) {
    awn.alert(e?.message ?? 'Identifiants invalides');
  }
};
</script>

<template>
  <img class="fixed-top m-3" src="/logo_ECA.png" alt="Logo ECA Jura" />
  <main class="d-flex align-items-center form-signin w-100 h-100 m-auto p-3">
    <form @submit.prevent="submitLogin" class="w-100">
      <h1>GestionRTA-Jura</h1>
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
      <p class="mt-5 mb-3 text-body-secondary text-center">
        ©GestionRTA-Jura {{ new Date().getFullYear() }}
      </p>

      <router-link :to="{ name: 'forgotten-password' }" class="btn btn-link w-100 text-center"
        >Mot de passe oublié</router-link
      >
    </form>
  </main>
</template>

<style scoped>
.form-signin {
  max-width: 330px;
}
</style>
