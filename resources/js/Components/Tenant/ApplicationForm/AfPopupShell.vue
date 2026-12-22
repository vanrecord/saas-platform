<template>
  <Teleport to="body">
    <div class="fixed inset-0 z-[10000] flex items-start justify-center bg-black/50 px-4 py-8 overflow-y-auto" @click.self="$emit('close')">
      <div class="w-full max-w-4xl bg-white rounded-md shadow-xl">
        <div class="flex items-center justify-between mx-6 pt-5 pb-4 border-b border-gray-200">
          <h4 class="text-xl text-gray-500">{{ titles.en || 'Application Form' }}</h4>
          <button type="button" class="text-gray-400 hover:text-gray-600 text-2xl leading-none" @click="$emit('close')">&times;</button>
        </div>

        <div class="px-6 py-4 max-h-[68vh] overflow-y-auto">
          <div v-if="loading" class="py-10 text-center text-sm text-slate-500">Loading...</div>
          <slot v-else :values="values" :titles="titles" :clinic="clinic" />
        </div>

        <div class="flex items-center justify-between gap-2 mx-6 py-4 border-t border-gray-200">
          <span class="text-sm" :class="error ? 'text-red-600' : 'text-green-600'">{{ message }}</span>
          <div class="flex gap-2">
            <button type="button" :disabled="loading || saving" class="inline-flex items-center gap-1.5 px-4 py-2 rounded text-sm text-white bg-[#6d8bd6] hover:bg-[#4f6fc0] disabled:opacity-50" @click="save">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
              {{ saving ? 'Saving...' : 'Save' }}
            </button>
            <button type="button" class="inline-flex items-center gap-1.5 px-4 py-2 rounded text-sm text-white bg-red-500 hover:bg-red-600" @click="$emit('close')">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
  </Teleport>
</template>

<script>
// Popup chrome shared by every form: loads the values, Save (-> application_forms) closes the popup.
export default {
  name: 'AfPopupShell',
  props: {
    formType: { type: String, required: true },
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['close', 'saved'],
  data() {
    return { loading: true, saving: false, values: {}, titles: { kh: '', en: '' }, clinic: {}, message: '', error: false }
  },
  created() {
    this.load()
  },
  methods: {
    async load() {
      this.loading = true
      const params = { formType: this.formType }
      if (this.patientId) params.patient_id = this.patientId
      if (this.medicalHistoryId) params.medical_history_id = this.medicalHistoryId
      try {
        const { data } = await window.axios.get(route('settings.application-forms.data', params))
        this.values = data.values || {}
        this.titles = data.titles || this.titles
        this.clinic = data.clinic || {}
      } catch (e) {
        this.message = e?.response?.data?.message || 'Could not load the form.'
        this.error = true
      } finally {
        this.loading = false
      }
    },
    async save() {
      this.saving = true
      this.message = ''
      try {
        const { data } = await window.axios.post(route('settings.application-forms.save', { formType: this.formType }), {
          medical_history_id: this.medicalHistoryId,
          patient_id: this.patientId,
          values: this.values,
        })
        this.$emit('saved', data.message || 'Saved.')
        this.$emit('close')
      } catch (e) {
        const errors = e?.response?.data?.errors
        this.message = (errors && Object.values(errors)[0]?.[0]) || e?.response?.data?.message || 'Save failed.'
        this.error = true
      } finally {
        this.saving = false
      }
    },
  },
}
</script>
