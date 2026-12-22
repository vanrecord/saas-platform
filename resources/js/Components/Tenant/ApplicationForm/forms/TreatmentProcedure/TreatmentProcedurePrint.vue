<template>
  <div class="af-sheet">
    <PrintHeader :clinic="clinic" />
    <TitleBlock :kh="titles.kh" :en="'TREATMENT PROCEDURE'" />
    <div class="af-body en text-xs text-right">
      <p>Patient ID: <span class="dot w-44 center">{{ d.patient_id }}</span></p>
      <p>Patient Name: <span class="dot w-44 center">{{ d.patient_name }}</span></p>
    </div>
    <table class="grid-table mt-3" style="width: 99%">
      <thead>
        <tr>
          <th class="w-24">Date</th><th>Treatment for Today</th><th>Treatment for Next Visit</th>
          <th class="w-20">Duration</th><th class="w-16">Fee</th><th class="w-24">Dr.</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(r, i) in procedureRows" :key="i">
          <td class="text-xs">{{ r.date }}</td><td class="text-xs">{{ r.today }}</td><td class="text-xs" style="white-space: pre-wrap">{{ r.next }}</td>
          <td class="text-xs">{{ r.duration }}</td><td class="text-xs">{{ r.fee }}</td><td class="text-xs">{{ r.doctor }}</td>
        </tr>
      </tbody>
    </table>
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

// Print design for: treatment_procedure. Values come from the popup (or saved data).
export default {
  name: 'TreatmentProcedurePrint',
  components: { PrintHeader, TitleBlock },
  props: {
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
    values: { type: Object, default: () => ({}) },
  },
  computed: {
    d() { return this.values || {} },
    procedureRows() {
      return pad(this.d.procedure_rows, 30, { date: '', today: '', next: '', duration: '', fee: '', doctor: '' })
    },
  },
}
</script>
