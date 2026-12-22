<template>
  <div>
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
      <div>
        <h3 class="text-base font-bold text-slate-800 dark:text-slate-100">{{ titles.en || 'Treatment Procedure' }}</h3>
        <p class="text-xs text-slate-500 dark:text-slate-400">
          {{ rows.length }} {{ rows.length === 1 ? 'row' : 'rows' }}
          <span v-if="dirty" class="text-amber-600"> · Unsaved changes</span>
        </p>
      </div>
      <div class="flex items-center gap-2">
        <button type="button" :disabled="loading" class="inline-flex items-center gap-1.5 px-4 py-2 rounded text-sm border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50" @click="print">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" /></svg>
          Print
        </button>
        <button type="button" :disabled="loading || !medicalHistoryId" class="inline-flex items-center gap-1.5 px-4 py-2 rounded text-sm border border-[#4f6fc0] text-[#4f6fc0] hover:bg-blue-50 disabled:opacity-50" @click="addRow">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14" /></svg>
          Add Row
        </button>
        <button type="button" :disabled="loading || saving || !medicalHistoryId" class="inline-flex items-center gap-1.5 px-4 py-2 rounded text-sm text-white bg-[#6d8bd6] hover:bg-[#4f6fc0] disabled:opacity-50" @click="save">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
          {{ saving ? 'Saving...' : 'Save' }}
        </button>
      </div>
    </div>

    <p v-if="!medicalHistoryId" class="mb-3 text-sm text-amber-700">This visit has no invoice yet, so the treatment procedure cannot be saved.</p>
    <p v-if="message" class="mb-3 text-sm" :class="error ? 'text-red-600' : 'text-green-600'">{{ message }}</p>

    <div v-if="loading" class="py-10 text-center text-sm text-slate-500">Loading...</div>
    <div v-else class="overflow-x-auto rounded border border-slate-200 dark:border-slate-700">
      <table class="w-full min-w-[900px] text-xs border-collapse">
        <thead>
          <tr class="bg-slate-50 dark:bg-slate-800">
            <th class="tp-th w-10">No.</th>
            <th class="tp-th w-28">Date</th>
            <th class="tp-th">Treatment for Today</th>
            <th class="tp-th">Treatment for Next Visit</th>
            <th class="tp-th w-24">Duration</th>
            <th class="tp-th w-24">Fee</th>
            <th class="tp-th w-32">Dr.</th>
            <th class="tp-th w-10"><span class="sr-only">Remove</span></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(r, i) in rows" :key="i">
            <td class="tp-td text-center text-slate-500">{{ i + 1 }}</td>
            <td class="tp-td"><input v-model="r.date" type="text" class="tp-cell" @input="dirty = true" /></td>
            <td class="tp-td"><input v-model="r.today" type="text" class="tp-cell" @input="dirty = true" /></td>
            <td class="tp-td"><textarea v-model="r.next" rows="2" class="tp-cell tp-textarea" @input="dirty = true"></textarea></td>
            <td class="tp-td"><input v-model="r.duration" type="text" class="tp-cell" @input="dirty = true" /></td>
            <td class="tp-td"><input v-model="r.fee" type="text" class="tp-cell" @input="dirty = true" /></td>
            <td class="tp-td"><input v-model="r.doctor" type="text" class="tp-cell" @input="dirty = true" /></td>
            <td class="tp-td text-center">
              <button type="button" class="text-slate-400 hover:text-red-600" :aria-label="`Remove row ${i + 1}`" @click="removeRow(i)">
                <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
              </button>
            </td>
          </tr>
          <tr v-if="!rows.length">
            <td colspan="8" class="tp-td text-center text-slate-500 py-6">No rows yet. Click "Add Row".</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
// Visit tab "Treatment Procedure": the same application form as
// ApplicationForm/forms/TreatmentProcedure (form_type = treatment_procedure),
// loaded from and saved to the same endpoints, with Add Row + Save.
export default {
  name: 'VisitTreatmentProcedure',
  props: {
    patientId: { type: [Number, String], default: null },
    medicalHistoryId: { type: [Number, String], default: null },
  },
  emits: ['saved'],
  data() {
    return { loading: true, saving: false, dirty: false, values: {}, titles: { kh: '', en: '' }, message: '', error: false }
  },
  computed: {
    rows() {
      return Array.isArray(this.values.procedure_rows) ? this.values.procedure_rows : []
    },
  },
  created() {
    this.load()
  },
  methods: {
    blankRow() {
      const d = new Date()
      const date = [String(d.getDate()).padStart(2, '0'), String(d.getMonth() + 1).padStart(2, '0'), d.getFullYear()].join('/')
      return { date, today: '', next: '', duration: '', fee: '', doctor: '' }
    },
    async load() {
      this.loading = true
      const params = { formType: 'treatment_procedure' }
      if (this.patientId) params.patient_id = this.patientId
      if (this.medicalHistoryId) params.medical_history_id = this.medicalHistoryId
      try {
        const { data } = await window.axios.get(route('settings.application-forms.data', params))
        this.values = data.values || {}
        this.titles = data.titles || this.titles
        if (!Array.isArray(this.values.procedure_rows)) this.values.procedure_rows = []
        this.dirty = false
      } catch (e) {
        this.message = e?.response?.data?.message || 'Could not load the treatment procedure.'
        this.error = true
      } finally {
        this.loading = false
      }
    },
    addRow() {
      this.values.procedure_rows.push(this.blankRow())
      this.dirty = true
      this.message = ''
    },
    removeRow(i) {
      this.values.procedure_rows.splice(i, 1)
      this.dirty = true
      this.message = ''
    },
    print() {
      const params = { formType: 'treatment_procedure', autoprint: 1 }
      if (this.patientId) params.patient_id = this.patientId
      if (this.medicalHistoryId) params.medical_history_id = this.medicalHistoryId
      window.open(route('settings.application-forms.print', params), '_blank')
    },
    async save() {
      this.saving = true
      this.message = ''
      this.error = false
      // Drop rows with no treatment text, fee, etc. (a row holding only the default date counts as empty).
      const rows = this.rows.filter((r) => ['today', 'next', 'duration', 'fee', 'doctor'].some((k) => String(r[k] ?? '').trim() !== ''))
      const values = { ...this.values, procedure_rows: rows }
      try {
        const { data } = await window.axios.post(route('settings.application-forms.save', { formType: 'treatment_procedure' }), {
          medical_history_id: this.medicalHistoryId,
          patient_id: this.patientId,
          values,
        })
        this.values.procedure_rows = rows
        this.dirty = false
        this.message = data.message || 'Saved.'
        this.$emit('saved', this.message)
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

<style scoped>
.tp-th { border: 1px solid #d8dee5; padding: 8px 6px; text-align: center; font-weight: 700; }
.tp-td { border: 1px solid #e2e8f0; padding: 2px 4px; }
.tp-cell { width: 100%; padding: 6px 6px; background: transparent; border: 0; font-size: 12px; }
.tp-textarea { display: block; resize: vertical; min-height: 44px; font-family: inherit; line-height: 1.4; }
.tp-cell:focus { outline: 2px solid #4f6fc0; outline-offset: -2px; }
</style>
