<template>
  <AfPopupShell form-type="medical_certificate" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="$emit('saved', $event)" @close="$emit('close')">
    <template #default="{ values, titles, clinic }">
      <MedicalCertificateForm :values="values" :titles="titles" :clinic="clinic" />
    </template>
  </AfPopupShell>
</template>

<script>
import AfPopupShell from '../../AfPopupShell.vue'
import MedicalCertificateForm from './MedicalCertificateForm.vue'

// Popup for: medical_certificate. Title bar + editable template + Save / Cancel.
export default {
  name: 'MedicalCertificatePopup',
  components: { AfPopupShell, MedicalCertificateForm },
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
}
</script>
