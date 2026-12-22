<template>
  <div class="af-sheet">
    <PrintHeader :clinic="clinic" />
    <TitleBlock :kh="titles.kh" :en="'PATIENT RECORD'" />
    <div class="af-body en">
      <div class="grid grid-cols-2 gap-x-6">
        <p>Patient ID: <span class="dot w-40 center">{{ d.patient_id }}</span></p>
        <p>Patient Name: <span class="dot w-48 center">{{ d.patient_name }}</span></p>
        <p>Gender: <span class="dot w-32 center">{{ d.gender }}</span></p>
        <p>Age: <span class="dot w-32 center">{{ d.age }}</span></p>
        <p>Phone: <span class="dot w-40 center">{{ d.phone }}</span></p>
        <p>Occupation: <span class="dot w-40 center">{{ d.profession }}</span></p>
      </div>
      <p>Address: <span class="dot w-4/5">{{ d.address }}</span></p>
      <p>Doctor: <span class="dot w-3/5">{{ d.doctor_name }}</span></p>
      <p>Chief Complaint: <span class="dot w-3/4">{{ d.chief_complaint }}</span></p>
      <p>Medical Alert: <span class="dot w-3/4">{{ d.medical_alert }}</span></p>
      <p>Medical History: <span class="dot w-3/4">{{ d.medical_history }}</span></p>
      <p><span class="dot w-full"></span></p>
      <p>Diagnosis: <span class="dot w-3/4">{{ d.diagnosis }}</span></p>
      <p><span class="dot w-full"></span></p>
      <p>Notes: <span class="dot w-4/5">{{ d.notes }}</span></p>
      <p><span class="dot w-full"></span></p>
      <p><span class="dot w-full"></span></p>
    </div>
  </div>
</template>

<script>
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Print design for: patient_record. Values come from the popup (or saved data).
export default {
  name: 'PatientRecordPrint',
  components: { PrintHeader, TitleBlock },
  props: {
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
    values: { type: Object, default: () => ({}) },
  },
  computed: {
    d() { return this.values || {} },
  },
}
</script>
