<script setup>
import { computed } from 'vue';

import AppNavbar from '/src/components/AppNavbar.vue';
import AppModal from '/src/components/AppModal.vue';

const isMobile = computed(() => {
  const isAndroid = () => navigator.userAgent.match(/Android/i);
  const isIOS = () => navigator.userAgent.match(/iPhone|iPad|iPod/i);
  return isAndroid() || isIOS();
});
</script>

<template>
  <div>
    <div :class="isMobile ? 'pb-6' : ''">
      <app-navbar />
      <div class="container pt-4 pb-4">
        <slot />
      </div>
    </div>
    <app-modal />
  </div>
</template>
