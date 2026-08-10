<script setup>
import { defineAsyncComponent, onMounted, onUnmounted } from 'vue';
import useModal from '../composables/useModal.js';

const components = Object.fromEntries(
  Object.entries(import.meta.glob('./modals/*.vue')).map(([key, value]) => {
    const name = key.split('/').pop().replace('.vue', '');
    return [name, defineAsyncComponent(value)];
  }),
);

const modal = useModal();

const escapeHandler = (e) => {
  if (e.key === 'Escape' && modal.state.visible) {
    (modal.state.callback() ?? Promise.resolve()).then((close) => {
      if (close ?? true) {
        modal.close();
      }
    });
  }
};
onMounted(() => document.addEventListener('keydown', escapeHandler));
onUnmounted(() => document.removeEventListener('keydown', escapeHandler));
</script>

<template>
  <div>
    <!-- Modal -->
    <div
      v-if="modal.state.visible"
      id="exampleModal"
      class="modal fade show d-block"
      tabindex="-1"
      role="dialog"
    >
      <div
        class="modal-dialog modal-dialog-scrollable"
        :class="
          {
            [-1]: 'modal-sm',
            0: '', // Default
            1: 'modal-lg',
            2: 'modal-xl',
          }[modal.state.size]
        "
        role="document"
      >
        <suspense>
          <component
            :is="components[modal.state.component]"
            :callback="modal.state.callback"
            :data="modal.state.data"
            class="modal-content"
          />
          <template #fallback>Loading ...</template>
        </suspense>
      </div>
    </div>
    <!-- Overlay -->
    <div v-if="modal.state.visible" id="modal-overlay" class="modal-backdrop fade show"></div>
  </div>
</template>
