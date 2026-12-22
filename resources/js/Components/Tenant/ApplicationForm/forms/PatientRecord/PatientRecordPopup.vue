<template>
  <AfPopupShell form-type="patient_record" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="$emit('saved', $event)" @close="$emit('close')">
    <template #default="{ values, titles, clinic }">
      <PatientRecordForm :values="values" :titles="titles" :clinic="clinic" />
    </template>
  </AfPopupShell>
</template>

<script>
import AfPopupShell from '../../AfPopupShell.vue'
import PatientRecordForm from './PatientRecordForm.vue'

// Popup for: patient_record. Title bar + editable template + Save / Cancel.
export default {
  name: 'PatientRecordPopup',
  components: { AfPopupShell, PatientRecordForm },
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
}
</script>
