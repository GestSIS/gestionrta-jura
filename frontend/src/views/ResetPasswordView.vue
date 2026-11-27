<script setup>
import { ref, reactive, computed, onUnmounted } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import useAuth from '../composables/useAuth';

const route = useRoute();
const router = useRouter();
const auth = useAuth();

const credentials = reactive({
  password: null,
  password_confirmation: null,
  email: route.query.email,
  token: route.query.token,
});
const error = ref({});
const reseted = ref(false);
const time = ref(10);
const timeInterval = ref(null);

if (!credentials.token) {
  router.push({ name: 'login' });
}

onUnmounted(() => {
  if (timeInterval.value) {
    clearInterval(timeInterval.value);
  }
});

const MIN_LENGTH = 12;

// Messages de validation Laravel (locale "en") traduits pour l'utilisateur
const translatePasswordError = (message) => {
  if (message.includes('at least')) {
    return `Mot de passe trop court (minimum ${MIN_LENGTH} caractères).`;
  }
  if (message.includes('confirmation does not match')) {
    return 'La confirmation ne correspond pas au mot de passe.';
  }
  return message;
};
const passwordErrorMessage = computed(() =>
  [error.value.password ?? []].flat().map(translatePasswordError).join(' '),
);
const confirmationMismatch = computed(
  () =>
    !!credentials.password_confirmation &&
    credentials.password !== credentials.password_confirmation,
);

const reset = async () => {
  if ((credentials.password ?? '').length < MIN_LENGTH) {
    error.value = { password: `Mot de passe trop court (minimum ${MIN_LENGTH} caractères).` };
    return;
  }
  if (credentials.password !== credentials.password_confirmation) {
    error.value = { password_confirmation: 'La confirmation ne correspond pas au mot de passe.' };
    return;
  }
  error.value = {};
  auth
    .resetPassword(credentials)
    .then(() => {
      error.value = {};
      reseted.value = true;
      if (!timeInterval.value) {
        timeInterval.value = setInterval(() => {
          if (time.value <= 0) {
            clearInterval(timeInterval.value);
            router.push(route.query.redirect ? route.query.redirect : { name: 'login' });
          } else {
            time.value--;
          }
        }, 1000);
      }
    })
    .catch((errors) => {
      // Laravel renvoie { champ: [messages] } ; un token invalide/expiré arrive sous "email"
      error.value = errors ?? { message: 'Une erreur est survenue, veuillez réessayer.' };
    });
};
</script>

<template>
  <div class="centered">
    <form class="text-center form-signin d-grid" @submit.prevent="reset">
      <div :class="{ conditional: true }"></div>
      <h1 class="h3 mb-3">Réinitialisation de votre mot de passe</h1>
      <template v-if="!reseted">
        <label for="inputPassword" class="visually-hidden">Mot de passe</label>
        <input
          id="inputPassword"
          v-model="credentials.password"
          type="password"
          class="form-control form-control-sm"
          placeholder="Mot de passe"
          required
          autocomplete="off"
          :class="{ 'is-invalid': error.password }"
        />
        <div v-if="error.password" class="invalid-feedback">{{ passwordErrorMessage }}</div>
        <div v-else class="form-text mb-2">Minimum {{ MIN_LENGTH }} caractères.</div>
        <label for="inputPasswordConfirmation" class="visually-hidden">Confirmation</label>
        <input
          id="inputPasswordConfirmation"
          v-model="credentials.password_confirmation"
          type="password"
          class="form-control form-control-sm"
          placeholder="Confirmation"
          required
          autocomplete="off"
          :class="{ 'is-invalid': error.password_confirmation || confirmationMismatch }"
        />
        <div v-if="error.password_confirmation || confirmationMismatch" class="invalid-feedback">
          La confirmation ne correspond pas au mot de passe.
        </div>
        <div v-if="error.email" class="invalid-feedback d-block">
          Ce lien de réinitialisation est invalide ou a expiré.
          <router-link :to="{ name: 'forgotten-password' }">Demander un nouveau lien</router-link>
        </div>
        <div v-if="error.message" class="invalid-feedback d-block">
          {{ error.message }}
        </div>
        <button class="btn btn-lg btn-primary btn-block mt-3" type="submit">Réinitialiser</button>
      </template>
      <template v-else>
        <div>
          <p>
            Votre mot de passe a été réinitalisé, vous allez être redirigé vers la page de
            connection dans {{ time }} secondes.
          </p>
        </div>
      </template>
      <p class="mt-5 mb-3 text-muted">©GestionRTA-Jura {{ new Date().getFullYear() }}</p>

      <router-link :to="{ name: 'login' }" class="btn btn-link is-active">Se connecter</router-link>
    </form>
  </div>
</template>

<style scoped>
.centered {
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: #f5f5f5 !important;
}

.form-signin {
  width: 100%;
  max-width: 330px;
  padding: 15px;
  margin: 0 auto;
}

.form-signin .checkbox {
  font-weight: 400;
}

.form-signin .form-control {
  position: relative;
  box-sizing: border-box;
  height: auto;
  padding: 10px;
  font-size: 16px;
}

.form-signin .form-control:focus {
  z-index: 2;
}

.form-signin input[type='email'] {
  margin-bottom: -1px;
  border-bottom-right-radius: 0;
  border-bottom-left-radius: 0;
}

.form-signin input[type='password'] {
  margin-bottom: 10px;
  border-top-left-radius: 0;
  border-top-right-radius: 0;
}
</style>
