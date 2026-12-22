<template>
  <div class="af-sheet af-editing">
    <TitleBlock :kh="titles.kh" :en="'TREATMENT PROCEDURE'" />
    <div class="af-body en text-xs text-right">
      <p>Patient ID: <input v-model="values.patient_id" type="text" class="af-in w-44 center" /></p>
      <p>Patient Name: <input v-model="values.patient_name" type="text" class="af-in w-44 center" /></p>
    </div>
    <table class="grid-table mt-3">
      <thead>
        <tr>
          <th class="w-24">Date</th><th>Treatment for Today</th><th>Treatment for Next Visit</th>
          <th class="w-20">Duration</th><th class="w-16">Fee</th><th class="w-24">Dr.</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(r, i) in values.procedure_rows" :key="i">
          <td class="text-xs"><input v-model="r.date" type="text" class="af-cell" /></td><td class="text-xs"><input v-model="r.today" type="text" class="af-cell" /></td><td class="text-xs"><textarea v-model="r.next" rows="2" class="af-cell af-textarea"></textarea></td>
          <td class="text-xs"><input v-model="r.duration" type="text" class="af-cell" /></td><td class="text-xs"><input v-model="r.fee" type="text" class="af-cell" /></td><td class="text-xs"><input v-model="r.doctor" type="text" class="af-cell" /></td>
        </tr>
      </tbody>
    </table>
  </div>

</template>

<script>
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Editable template for: treatment_procedure. Same layout as TreatmentProcedurePrint.vue; the blanks are inputs bound to "values".
export default {
  name: 'TreatmentProcedureForm',
  components: { TitleBlock },
  props: {
    values: { type: Object, required: true },
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
  },
  created() {
    if (!Array.isArray(this.values.procedure_rows)) this.values.procedure_rows = []
    while (this.values.procedure_rows.length < 30) this.values.procedure_rows.push({ date: '', today: '', next: '', duration: '', fee: '', doctor: '' })
  },
}
</script>
