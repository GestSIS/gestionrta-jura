<script setup>
import * as data from '../../releases.json';
import { computed, ref } from 'vue';

const releases = ref(data.releases);
const all = ref(false);
const nbNew = ref(0);

const date = localStorage.getItem('latestReleaseDate', releases.value[0].date);
const version = localStorage.getItem('latestSeenVersion', releases.value[0].version);
localStorage.setItem('latestReleaseDate', releases.value[0].date);
localStorage.setItem('latestSeenVersion', releases.value[0].version);

const latestReadIndex = releases.value.findIndex((r) => r.date == date);
if (latestReadIndex < 0) {
  nbNew.value = releases.value.length;
} else {
  nbNew.value = latestReadIndex;
  if (releases.value[latestReadIndex].version != version) {
    nbNew.value++;
  }
}
</script>

<template>
  <div class="row">
    <div class="col-md-8">
      <base-card>
        <template #header>
          <h3>Notes de mise à jour</h3>
        </template>
        <template #body>
          <div
            v-for="({ changes, date, app }, i) in all
              ? releases
              : releases.slice(0, Math.max(5, nbNew))"
            :key="i"
          >
            <h5>
              {{ date }} - {{ app }}
              <span v-if="i < nbNew" class="badge bg-danger">Nouveau</span>
            </h5>
            <ul>
              <li v-for="(change, j) in changes" :key="j">
                <span v-for="(t, k) in change.split('`')" :key="k"
                  >{{ !(k % 2) ? t : '' }}<em v-if="k % 2">{{ t }}</em></span
                >
              </li>
            </ul>
          </div>
          <button v-if="!all" class="btn btn-primary" @click="all = true">Tout afficher</button>
        </template>
      </base-card>
    </div>
    <div class="col-md-4">
      <base-card>
        <template #header>
          <h3>A propos</h3>
        </template>
        <template #body>
          <h1>GestionRTA-jura</h1>
          <p>Application métier pour le transfert des données RTA.</p>
          <p>Auteur : Bastien Wermeille</p>
        </template>
      </base-card>
      <base-card>
        <template #header>
          <h3>Support</h3>
        </template>
        <template #body>
          <!-- TODO: Ajout sujet par défault - Nom SIS -->
          <p>Contacter par <a href="mailto:support@gestsis.ch">email</a></p>
          <p>
            Télécharger
            <a target="_blank" href="https://anydesk.com/fr/downloads/thank-you?dv=win_exe"
              >anydesk</a
            >
          </p>
        </template>
      </base-card>
    </div>
  </div>
</template>
