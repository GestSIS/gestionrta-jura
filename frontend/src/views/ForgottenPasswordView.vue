<script setup>
import { ref } from 'vue';
import useAuth from '../composables/useAuth';

const email = ref(null);
const error = ref({});
const sent = ref(false);
const sending = ref(false);

const auth = useAuth();

const translations = {
  "We can't find a user with that email address.": 'Aucun compte ne correspond à cette adresse email.',
  'Please wait before retrying.': 'Un lien vient déjà d\'être envoyé, veuillez patienter une minute avant de réessayer.',
};
const toMessage = (value) =>
  [value]
    .flat()
    .map((message) => translations[message] ?? message)
    .join(' ');

const request = () => {
  if (sending.value) {
    return;
  }
  sending.value = true;
  error.value = {};
  auth
    .requestResetPasswordLink(email.value)
    .then(() => {
      sent.value = true;
    })
    .catch((errors) => {
      error.value = errors;
    })
    .finally(() => {
      sending.value = false;
    });
};
</script>

<template>
  <div class="centered">
    <form class="text-center form-signin" @submit.prevent="request">
      <div :class="{ conditional: true }"></div>
      <h1 class="h3 mb-3">Récupération de votre mot de passe</h1>
      <label v-if="!sent" for="inputEmail" class="visually-hidden">Email</label>
      <input
        v-if="!sent"
        id="inputEmail"
        v-model="email"
        type="email"
        class="form-control form-control-sm"
        placeholder="Email"
        required
        autofocus
        autocomplete="off"
        :class="{ 'is-invalid': error['email'] }"
      />
      <div v-if="!sent && error['email']" class="invalid-feedback">
        {{ toMessage(error['email']) }}
      </div>
      <div v-if="!sent && error.message" class="invalid-feedback d-block">
        {{ error.message }}
      </div>
      <button
        v-if="!sent"
        class="btn btn-lg btn-primary btn-block mt-3"
        type="submit"
        :disabled="sending"
      >
        <span v-if="sending" class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
        {{ sending ? 'Envoi en cours…' : "M'envoyer un lien de récupération" }}
      </button>
      <div v-if="sent">
        <p>
          Un email a été envoyé à <strong>{{ email }}</strong> si cette email est valide. Cliquez
          sur le lien reçu afin de réinitialiser votre de mot de passe puis reconnectez-vous.
        </p>
        <p class="text-muted small">
          L'email peut mettre un certain temps à arriver (filtres anti-spam de votre messagerie).
          Évitez de refaire une demande : chaque nouvelle demande annule le lien précédent, seul le
          dernier email reçu est valable.
        </p>
      </div>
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
