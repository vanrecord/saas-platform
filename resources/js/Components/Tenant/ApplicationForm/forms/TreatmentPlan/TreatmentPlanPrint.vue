<template>
  <div class="af-sheet">
    <PrintHeader :clinic="clinic" />
    <TitleBlock :kh="titles.kh" :en="'TREATMENT PLAN'" />
    <div class="af-body en">
      <div class="flex justify-between text-xs">
        <div>
          <p>Date: <span class="dot w-44">{{ d.plan_date }}</span></p>
          <p>Doctor Name: <span class="dot w-44">{{ d.doctor_name }}</span></p>
        </div>
        <div>
          <p>Patient ID: <span class="dot w-44 center">{{ d.patient_id }}</span></p>
          <p>Patient Name: <span class="dot w-44 center">{{ d.patient_name }}</span></p>
        </div>
      </div>
      <table class="grid-table mt-4">
        <thead><tr><th class="w-20">Number</th><th>Description</th><th class="w-1/3">Fee</th></tr></thead>
        <tbody>
          <tr v-for="(r, i) in planRows" :key="i">
            <td class="center">{{ i + 1 }}</td><td>{{ r.description }}</td><td>{{ r.fee }}</td>
          </tr>
        </tbody>
      </table>
      <ul class="list-disc pl-6 mt-4 text-sm">
        <li>Fee could be vary due to treatment change.</li>
        <li>To accept this quotation please sign here.</li>
      </ul>
      <p class="text-right pr-12 mt-6">....................................</p>
    </div>
  </div>
</template>

<script>
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

function pad(rows, n, blank) {
  const out = (Array.isArray(rows) ? rows : []).map((r) => ({ ...blank, ...r }))
  while (out.length < n) out.push({ ...blank })
  return out
}

// Print design for: treatment_plan. Values come from the popup (or saved data).
export default {
  name: 'TreatmentPlanPrint',
  components: { PrintHeader, TitleBlock },
  props: {
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
    values: { type: Object, default: () => ({}) },
  },
  computed: {
    d() { return this.values || {} },
    planRows() { return pad(this.d.plan_rows, 25, { description: '', fee: '' }) },
  },
}
</script>
