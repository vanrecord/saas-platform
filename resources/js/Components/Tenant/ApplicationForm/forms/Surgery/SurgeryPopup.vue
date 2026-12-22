<template>
  <AfPopupShell form-type="surgery" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="$emit('saved', $event)" @close="$emit('close')">
    <template #default="{ values, titles, clinic }">
      <SurgeryForm :values="values" :titles="titles" :clinic="clinic" />
    </template>
  </AfPopupShell>
</template>

<script>
import AfPopupShell from '../../AfPopupShell.vue'
import SurgeryForm from './SurgeryForm.vue'

// Popup for: surgery. Title bar + editable template + Save / Cancel.
export default {
  name: 'SurgeryPopup',
  components: { AfPopupShell, SurgeryForm },
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
}
</script>
