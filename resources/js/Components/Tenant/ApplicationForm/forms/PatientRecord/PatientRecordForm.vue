<template>
  <div class="af-sheet af-editing">
    <TitleBlock :kh="titles.kh" :en="'PATIENT RECORD'" />
    <div class="af-body en">
      <div class="grid grid-cols-2 gap-x-6">
        <p>Patient ID: <input v-model="values.patient_id" type="text" class="af-in w-40 center" /></p>
        <p>Patient Name: <input v-model="values.patient_name" type="text" class="af-in w-48 center" /></p>
        <p>Gender: <input v-model="values.gender" type="text" class="af-in w-32 center" /></p>
        <p>Age: <input v-model="values.age" type="text" class="af-in w-32 center" /></p>
        <p>Phone: <input v-model="values.phone" type="text" class="af-in w-40 center" /></p>
        <p>Occupation: <input v-model="values.profession" type="text" class="af-in w-40 center" /></p>
      </div>
      <p>Address: <input v-model="values.address" type="text" class="af-in w-4/5" /></p>
      <p>Doctor: <input v-model="values.doctor_name" type="text" class="af-in w-3/5" /></p>
      <p>Chief Complaint: <input v-model="values.chief_complaint" type="text" class="af-in w-3/4" /></p>
      <p>Medical Alert: <input v-model="values.medical_alert" type="text" class="af-in w-3/4" /></p>
      <p>Medical History: <input v-model="values.medical_history" type="text" class="af-in w-3/4" /></p>
      <p><span class="dot w-full"></span></p>
      <p>Diagnosis: <input v-model="values.diagnosis" type="text" class="af-in w-3/4" /></p>
      <p><span class="dot w-full"></span></p>
      <p>Notes: <input v-model="values.notes" type="text" class="af-in w-4/5" /></p>
      <p><span class="dot w-full"></span></p>
      <p><span class="dot w-full"></span></p>
    </div>
  </div>

</template>

<script>
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Editable template for: patient_record. Same layout as PatientRecordPrint.vue; the blanks are inputs bound to "values".
export default {
  name: 'PatientRecordForm',
  components: { TitleBlock },
  props: {
    values: { type: Object, required: true },
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
  },
}
</script>
