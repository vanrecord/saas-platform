<template>
  <AfPopupShell form-type="confirmation_letter" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="$emit('saved', $event)" @close="$emit('close')">
    <template #default="{ values, titles, clinic }">
      <ConfirmationLetterForm :values="values" :titles="titles" :clinic="clinic" />
    </template>
  </AfPopupShell>
</template>

<script>
import AfPopupShell from '../../AfPopupShell.vue'
import ConfirmationLetterForm from './ConfirmationLetterForm.vue'

// Popup for: confirmation_letter. Title bar + editable template + Save / Cancel.
export default {
  name: 'ConfirmationLetterPopup',
  components: { AfPopupShell, ConfirmationLetterForm },
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
}
</script>
