<template>
  <div class="af-sheet af-editing">
    <TitleBlock :kh="titles.kh" :en="'TREATMENT PLAN'" />
    <div class="af-body en">
      <div class="flex justify-between text-xs">
        <div>
          <p>Date: <input v-model="values.plan_date" type="text" class="af-in w-44" /></p>
          <p>Doctor Name: <input v-model="values.doctor_name" type="text" class="af-in w-44" /></p>
        </div>
        <div>
          <p>Patient ID: <input v-model="values.patient_id" type="text" class="af-in w-44 center" /></p>
          <p>Patient Name: <input v-model="values.patient_name" type="text" class="af-in w-44 center" /></p>
        </div>
      </div>
      <table class="grid-table mt-4">
        <thead><tr><th class="w-20">Number</th><th>Description</th><th class="w-1/3">Fee</th></tr></thead>
        <tbody>
          <tr v-for="(r, i) in values.plan_rows" :key="i">
            <td class="center">{{ i + 1 }}</td><td><input v-model="r.description" type="text" class="af-cell" /></td><td><input v-model="r.fee" type="text" class="af-cell" /></td>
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
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Editable template for: treatment_plan. Same layout as TreatmentPlanPrint.vue; the blanks are inputs bound to "values".
export default {
  name: 'TreatmentPlanForm',
  components: { TitleBlock },
  props: {
    values: { type: Object, required: true },
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
  },
  created() {
    if (!Array.isArray(this.values.plan_rows)) this.values.plan_rows = []
    while (this.values.plan_rows.length < 25) this.values.plan_rows.push({ description: '', fee: '' })
  },
}
</script>
