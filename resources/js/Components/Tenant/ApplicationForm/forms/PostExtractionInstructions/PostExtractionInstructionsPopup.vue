<template>
  <AfPopupShell form-type="post_extraction_instructions" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="$emit('saved', $event)" @close="$emit('close')">
    <template #default="{ values, titles, clinic }">
      <PostExtractionInstructionsForm :values="values" :titles="titles" :clinic="clinic" />
    </template>
  </AfPopupShell>
</template>

<script>
import AfPopupShell from '../../AfPopupShell.vue'
import PostExtractionInstructionsForm from './PostExtractionInstructionsForm.vue'

// Popup for: post_extraction_instructions. Title bar + editable template + Save / Cancel.
export default {
  name: 'PostExtractionInstructionsPopup',
  components: { AfPopupShell, PostExtractionInstructionsForm },
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
}
</script>
