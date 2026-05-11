<script setup>
import { onMounted, ref, watch } from 'vue';

const { docData } = defineProps({
  docData: {
    type: Object,
  },
});

const url = ref(null);
const displayDoc = (data) => {
  const previousUrl = url.value;

  if (data === null) {
    document.getElementById('doc-viewer').setAttribute('src', null);
  } else {
    // FIXME: ne fonctionne pas avec des adresse blob locales
    url.value =
      'https://docs.google.com/gview?url=' +
      URL.createObjectURL(new Blob([data], { type: 'application/docx' }));
    document.getElementById('doc-viewer').setAttribute('src', url.value);
  }

  if (previousUrl !== null) {
    URL.revokeObjectURL(previousUrl);
  }
};
watch(
  () => docData,
  () => displayDoc(docData),
);
onMounted(() => displayDoc(docData));
</script>

<template>
  <iframe id="doc-viewer" src="" width="100%" height="800px">
    <html>
      <body>
        <object :data="docData" type="application/doc">
          <div>No online Doc viewer installed</div>
        </object>
      </body>
    </html>
  </iframe>
</template>
