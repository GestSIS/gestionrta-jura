<script setup>
import { onMounted, ref, watch, watchEffect } from 'vue';
import * as XLSX from 'xlsx';

const props = defineProps({
  excelData: {
    type: [ArrayBuffer, Blob, String],
    required: true,
  },
});

const columns = ref([]);
const rows = ref([]);

function parseExcel(data) {
  let workbook;
  if (data instanceof ArrayBuffer) {
    workbook = XLSX.read(new Uint8Array(data), { type: 'array' });
    processWorkbook(workbook);
  } else if (data instanceof Blob) {
    const reader = new FileReader();
    reader.onload = (evt) => {
      workbook = XLSX.read(new Uint8Array(evt.target.result), { type: 'array' });
      processWorkbook(workbook);
    };
    reader.readAsArrayBuffer(data);
  } else if (typeof data === 'string') {
    workbook = XLSX.read(data, { type: 'base64' });
    processWorkbook(workbook);
  }
}

function processWorkbook(workbook) {
  const sheet = workbook.Sheets[workbook.SheetNames[0]];
  const json = XLSX.utils.sheet_to_json(sheet, { header: 1 });
  columns.value = json[0] || [];
  rows.value = json
    .slice(1)
    .map((rowArr) => {
      const rowObj = {};
      columns.value.forEach((col, idx) => (rowObj[col] = rowArr[idx]));
      return rowObj;
    })
    // Filter empty rows
    .filter((r) => Object.values(r).some((v) => v !== undefined && v !== null && v !== ''));
}

watchEffect(
  () => props.excelData,
  () => parseExcel(props.excelData),
);
onMounted(() => parseExcel(props.excelData));
</script>

<template>
  <div class="table-responsive">
    <table class="table table-sm" v-if="rows.length">
      <thead>
        <tr>
          <th v-for="(col, idx) in columns" :key="idx">{{ col }}</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(row, rIdx) in rows" :key="rIdx">
          <td v-for="(col, cIdx) in columns" :key="cIdx">{{ row[col] }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>
