<template>
  <AfPopupShell form-type="treatment_procedure" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="$emit('saved', $event)" @close="$emit('close')">
    <template #default="{ values, titles, clinic }">
      <TreatmentProcedureForm :values="values" :titles="titles" :clinic="clinic" />
    </template>
  </AfPopupShell>
</template>

<script>
import AfPopupShell from '../../AfPopupShell.vue'
import TreatmentProcedureForm from './TreatmentProcedureForm.vue'

// Popup for: treatment_procedure. Title bar + editable template + Save / Cancel.
export default {
  name: 'TreatmentProcedurePopup',
  components: { AfPopupShell, TreatmentProcedureForm },
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
}
</script>
