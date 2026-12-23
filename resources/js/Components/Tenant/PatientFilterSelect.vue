<template>
  <div class="relative" ref="root">
    <label v-if="showLabel" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">
      {{ tm('Patient') || 'Patient' }}
    </label>

    <!-- Selected Patient Display Badge -->
    <div
      v-if="selected"
      class="flex items-center justify-between w-full text-xs py-1.5 px-2.5 rounded-md border border-primary/40 bg-blue-50/70 text-primary font-medium"
    >
      <span class="truncate">{{ fullName(selected) }} (#{{ selected.id_number || selected.id }})</span>
      <button
        type="button"
        @click="clear"
        class="ml-1 text-slate-400 hover:text-red-500 font-bold"
        title="Remove Patient Filter"
      >
        &times;
      </button>
    </div>

    <!-- Search Input when not selected -->
    <div v-else class="relative">
      <input
        type="text"
        v-model="query"
        @input="onInput"
        @focus="open = true"
        placeholder="Type name or ID (min 2 chars)..."
        class="w-full text-xs rounded-md border-slate-300 shadow-2xs focus:border-primary focus:ring-primary dark:bg-slate-800 dark:border-slate-600 dark:text-white pr-7"
      />
      <span v-if="searching" class="absolute right-2 top-2 text-slate-400">
        <svg class="animate-spin h-3.5 w-3.5" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
      </span>
    </div>

    <!-- AJAX Dropdown Menu -->
    <div
      v-if="open && !selected"
      class="absolute z-50 left-0 right-0 mt-1 bg-white dark:bg-slate-800 rounded-lg shadow-lg border border-slate-200 dark:border-slate-700 max-h-56 overflow-y-auto text-xs"
    >
      <div v-if="query.trim().length < 2" class="p-3 text-slate-400 text-center italic">
        {{ tm('Please_enter_at_least_2_characters') || 'Please enter at least 2 characters' }}
      </div>
      <div v-else-if="searching" class="p-3 text-slate-500 text-center">
        {{ tm('Loading') || 'Searching patients...' }}
      </div>
      <div v-else-if="results.length === 0" class="p-3 text-slate-400 text-center italic">
        {{ tm('No_patients_found') || 'No Patients found' }}
      </div>
      <ul v-else class="divide-y divide-slate-100 dark:divide-slate-700">
        <li
          v-for="p in results"
          :key="p.id"
          @click="select(p)"
          class="p-2 hover:bg-slate-100 dark:hover:bg-slate-700 cursor-pointer flex items-center justify-between transition"
        >
          <div>
            <div class="font-bold text-slate-800 dark:text-slate-100">{{ fullName(p) }}</div>
            <div class="text-[11px] text-slate-500 font-mono">#{{ p.id_number || p.id }} &middot; {{ p.phone || 'No phone' }}</div>
          </div>
          <span v-if="p.balance !== undefined" class="text-[11px] font-mono text-emerald-600 font-bold">
            ${{ Number(p.balance || 0).toFixed(2) }}
          </span>
          <span v-else class="text-xs text-primary font-bold">Select</span>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'PatientFilterSelect',
  props: {
    modelValue: { type: [String, Number], default: '' },
    searchUrl: { type: String, required: true },
    initialPatient: { type: Object, default: null },
    showLabel: { type: Boolean, default: true },
  },
  emits: ['update:modelValue', 'select', 'clear'],
  data() {
    return {
      query: '',
      searching: false,
      results: [],
      open: false,
      selected: this.initialPatient,
      timer: null,
    }
  },
  watch: {
    // The parent reset its filters
    modelValue(value) {
      if (!value) this.selected = null
    },
    initialPatient(patient) {
      this.selected = patient
    },
  },
  mounted() {
    document.addEventListener('click', this.handleOutsideClick)
  },
  beforeUnmount() {
    clearTimeout(this.timer)
    document.removeEventListener('click', this.handleOutsideClick)
  },
  methods: {
    fullName(p) {
      return p.full_name || `${p.firstname || ''} ${p.lastname || ''}`.trim()
    },
    onInput() {
      clearTimeout(this.timer)
      this.open = true
      const q = this.query.trim()
      if (q.length < 2) {
        this.searching = false
        this.results = []
        return
      }
      this.searching = true
      this.timer = setTimeout(async () => {
        let results = []
        try {
          const res = await axios.get(this.searchUrl, { params: { q } })
          results = res.data || []
        } catch (err) {
          console.error('Failed to search patients:', err)
        }
        // Ignore a late reply for text that has since changed
        if (q !== this.query.trim()) return
        this.results = results
        this.searching = false
      }, 300)
    },
    select(patient) {
      this.selected = patient
      this.open = false
      this.query = ''
      this.results = []
      this.$emit('update:modelValue', patient.id)
      this.$emit('select', patient)
    },
    clear() {
      this.selected = null
      this.query = ''
      this.results = []
      this.open = false
      this.$emit('update:modelValue', '')
      this.$emit('clear')
    },
    handleOutsideClick(event) {
      if (this.$refs.root && !this.$refs.root.contains(event.target)) {
        this.open = false
      }
    },
  },
}
</script>
