<template>
  <Teleport to="body">
    <div class="fixed inset-0 z-[9999] flex items-start justify-center bg-black/50 px-4 pt-24" @click.self="$emit('close')">
      <div class="w-full max-w-xl bg-white rounded-md shadow-xl">
        <div class="flex items-center justify-between mx-4 pt-4 pb-3 border-b border-gray-200">
          <h4 class="text-xl text-gray-500">{{ tm('Application_Form') || 'Application Form' }}</h4>
          <button type="button" class="text-gray-400 hover:text-gray-600 text-2xl leading-none" @click="$emit('close')">&times;</button>
        </div>
        <div class="px-8 py-5 space-y-3">
          <label v-for="f in forms" :key="f.key" class="flex items-center gap-2 text-sm font-bold text-gray-600 cursor-pointer">
            <input type="radio" name="application_form" :value="f.key" :checked="selected === f.key" @click="openEditor(f.key)" />
            <span>{{ f.title_en }}</span>
          </label>
        </div>
        <div class="flex items-center justify-between gap-2 mx-4 py-4 border-t border-gray-200">
          <span class="text-sm text-green-600">{{ savedMessage }}</span>
          <div class="flex gap-2">
            <button
              type="button"
              :disabled="!selected"
              class="inline-flex items-center gap-1.5 px-3 py-2 rounded text-sm text-white bg-[#6d8bd6] hover:bg-[#4f6fc0] disabled:opacity-50 disabled:cursor-not-allowed"
              @click="printForm"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" /></svg>
              {{ tm('Print') || 'Print' }}
            </button>
            <button type="button" class="inline-flex items-center gap-1.5 px-3 py-2 rounded text-sm text-white bg-red-500 hover:bg-red-600" @click="$emit('close')">
              &#10005; {{ tm('Close') || 'Close' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </Teleport>

  <!-- The editable template form for the selected form (opens on top of the list) -->
  <component :is="popup" v-if="active" :patient-id="patientId" :medical-history-id="medicalHistoryId" @saved="savedMessage = $event" @close="active = null" />
</template>

<script>
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { POPUPS } from './forms/index.js'

export default {
  name: 'ApplicationFormPicker',
  props: {
    forms: { type: Array, default: () => [] },
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close'],
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang })
    return { tm }
  },
  data() {
    return { selected: null, active: null, savedMessage: '' }
  },
  computed: {
    popup() {
      return this.active ? POPUPS[this.active] : null
    },
  },
  methods: {
    // Click (not change) so re-clicking the already selected form re-opens it for editing.
    openEditor(key) {
      if (this.selected !== key) this.savedMessage = ''
      this.selected = key
      if (POPUPS[key]) this.active = key
    },
    printForm() {
      if (!this.selected) return
      const params = { formType: this.selected, autoprint: 1 }
      if (this.patientId) params.patient_id = this.patientId
      if (this.medicalHistoryId) params.medical_history_id = this.medicalHistoryId
      window.open(route('settings.application-forms.print', params), '_blank')
    },
  },
}
</script>
