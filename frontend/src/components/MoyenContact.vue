<script setup>
import { formatPhoneNumber } from '../composables/usePhoneFormatter.js';

const props = defineProps({
  moyenContact: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <FontAwesomeIcon :icon="['far', 'house']" v-if="props.moyenContact.type === 'Privé' || false" />
  <FontAwesomeIcon
    :icon="['fas', 'mobile-screen']"
    v-else-if="props.moyenContact.type === 'Mobile' || false"
  />
  <FontAwesomeIcon
    :icon="['fas', 'industry']"
    v-else-if="props.moyenContact.type === 'Prof' || false"
  />
  {{ formatPhoneNumber(props.moyenContact.numero || '') }}
</template>
