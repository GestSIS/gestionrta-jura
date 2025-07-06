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
  <div class="wrapper">
    <div
      class="content"
      :class="isMobile ? 'pb-6' : ''"
    >
      <app-navbar />
      <slot />
    </div>
    <app-modal />
  </div>
</template>

<style lang="scss">
.wrapper {
  display: flex;
  width: 100%;
  align-items: stretch;
  height: 100%;
  overflow: hidden;
}

.content {
  flex-grow: 1;
  /*ensures that the container will take up the full height of the parent container*/
  // overflow-y: auto; /*adds scroll to this container*/
  overflow: scroll;
  /*adds scroll to this container*/
  display: flex;
  flex-flow: column;
  height: 100%;
}

.custom-sidebar {
  flex-shrink: 0;
  flex-grow: 0;
  overflow: scroll;
  padding: 0;
  height: 100%;
}
</style>
