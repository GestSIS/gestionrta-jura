<script setup>
import { computed, inject, reactive, ref } from 'vue';
import request from '../http/Request';
import useNotification from '../composables/useNotification';
import useAuth from '../composables/useAuth';

const form = reactive({
  current_password: '',
  password: '',
  password_confirmation: '',
});
const errors = ref({});

const isPasswordIdentical = computed(() => form.password === form.password_confirmation);

const { changePassword } = useAuth();
const changerMotDePasse = async () => {
  errors.value.password = newPassword.value.length < 7;
  if (!isPasswordIdentical.value || errors.value.password) {
    return;
  }
  changePassword(form)
    .then(() => {
      console.log('MDP Update');
      useNotification().success('Mot de passe mis à jour');
      form.current_password = '';
      form.password = '';
      form.password_confirmation = '';
    })
    .catch((e) => {
      console.log('Error', e);
      useNotification().alert(e?.message || 'Erreur lors du changement de mot de passe');
    });
};
</script>

<template>
  <div class="row">
    <div class="col-xl-4 col-md-6 col-12">
      <base-card>
        <template #header>
          <h3>Changer mon mot de passe</h3>
        </template>
        <template #body>
          <form @submit.prevent="changerMotDePasse">
            <div class="mb-3">
              <label for="old-password">Ancien mot de passe</label>
              <input
                id="old-password"
                v-model="form.current_password"
                type="password"
                placeholder="mot de passe"
                required
                autocomplete="off"
                class="form-control form-control-sm"
              />
            </div>
            <div class="mb-3">
              <label for="new-password">Nouveau mot de passe</label>
              <input
                id="newPassword"
                v-model="form.password"
                type="password"
                placeholder="mot de passe"
                required
                autocomplete="off"
                class="form-control form-control-sm"
                :class="{ 'is-invalid': errors.password }"
              />
              <div v-if="errors.password" class="invalid-feedback">Taille minimum: 8</div>
            </div>

            <div class="mb-3">
              <label for="new-password-repeated">Répéter le nouveau mot de passe</label>
              <input
                id="newPasswordRepeated"
                v-model="form.password_confirmation"
                type="password"
                placeholder="répéter mot de passe"
                required
                autocomplete="off"
                class="form-control form-control-sm"
                :class="{ 'is-invalid': !isPasswordIdentical }"
              />
              <div v-if="!isPasswordIdentical" class="invalid-feedback">Mot de passe différent</div>
            </div>
            <button type="submit" class="btn btn-primary">Changer</button>
          </form>
        </template>
      </base-card>
    </div>
  </div>
</template>
