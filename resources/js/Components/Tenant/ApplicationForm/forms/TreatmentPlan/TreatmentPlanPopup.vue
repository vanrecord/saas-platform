<template>
  <AfPopupShell form-type="treatment_plan" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="$emit('saved', $event)" @close="$emit('close')">
    <template #default="{ values, titles, clinic }">
      <TreatmentPlanForm :values="values" :titles="titles" :clinic="clinic" />
    </template>
  </AfPopupShell>
</template>

<script>
import AfPopupShell from '../../AfPopupShell.vue'
import TreatmentPlanForm from './TreatmentPlanForm.vue'

// Popup for: treatment_plan. Title bar + editable template + Save / Cancel.
export default {
  name: 'TreatmentPlanPopup',
  components: { AfPopupShell, TreatmentPlanForm },
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
}
</script>
