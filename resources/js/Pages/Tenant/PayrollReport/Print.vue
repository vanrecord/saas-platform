<template>
  <div class="min-h-screen bg-slate-100 py-6 px-4 print:p-0 print:bg-white text-black">
    <Head title="Payroll Report" />

    <div class="max-w-4xl mx-auto mb-4 print:hidden">
      <div class="bg-white rounded-xl shadow-xs border border-slate-200 px-5 py-3.5 flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2">
          <a
            :href="backUrl"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
          </a>
          <span class="text-xs text-slate-400 font-medium">|</span>
          <span class="text-xs text-slate-500 font-mono font-bold">{{ period }}</span>
        </div>
        <div class="flex items-center gap-3">
          <span class="hidden sm:inline-block text-[11px] text-slate-500">
            Tip: In print dialog, choose <strong class="text-slate-700">Save as PDF</strong> to export
          </span>
          <button
            type="button"
            @click="printNow"
            class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-[#0D63D6] hover:bg-[#094bb5] rounded-lg shadow-sm transition cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" />
            </svg>
            Print Report
          </button>
        </div>
      </div>
    </div>

    <div class="sheet max-w-4xl mx-auto bg-white shadow-xl p-10 print:p-0 print:shadow-none">
      <PrintHeader :clinic="clinic" />

      <p class="text-center text-sm mb-3">{{ period }}</p>
      <div class="border-t-2 border-slate-400 mb-2"></div>

      <div class="grid grid-cols-2 border border-slate-300 text-sm font-bold text-center mb-6">
        <p class="py-2 border-r border-slate-300">Total : {{ fixed(total) }}</p>
        <p class="py-2">Total Commission : {{ fixed(totalCommission) }}</p>
      </div>

      <table class="w-full text-sm border-collapse">
        <thead>
          <tr>
            <th v-for="column in columns" :key="column" class="border border-slate-300 px-2 py-1">{{ column }}</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="row in rows" :key="row.id">
            <td class="border border-slate-300 px-2 py-1">{{ row.name }}</td>
            <td class="border border-slate-300 px-2 py-1">{{ fixed(row.salary) }}</td>
            <td class="border border-slate-300 px-2 py-1">{{ row.bonus ? fixed(row.bonus) : '' }}</td>
            <td class="border border-slate-300 px-2 py-1">{{ row.overtime ? fixed(row.overtime) : '' }}</td>
            <td class="border border-slate-300 px-2 py-1">{{ row.deduction ? fixed(row.deduction) : '' }}</td>
            <td class="border border-slate-300 px-2 py-1">{{ fixed(row.commission) }}</td>
            <td class="border border-slate-300 px-2 py-1">{{ row.patient }}</td>
            <td class="border border-slate-300 px-2 py-1">{{ fixed(row.total) }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import { Head } from '@inertiajs/inertia-vue3'
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'

export default {
  components: { Head, PrintHeader },
  props: {
    rows: Array,
    total: Number,
    totalCommission: Number,
    period: String,
    clinic: { type: Object, required: true },
  },
  data() {
    return { columns: ['Name', 'Salary', 'Bonus', 'Overtime', 'Deduction', 'Commission', 'Patient', 'Total'] }
  },
  computed: {
    backUrl() {
      return route('payroll-report.index') + window.location.search
    },
  },
  methods: {
    fixed(value) {
      return (Number(value) || 0).toLocaleString('en-US', { maximumSignificantDigits: 14 })
    },
    printNow() {
      window.print()
    },
  },
}
</script>

<style scoped>
thead {
  display: table-header-group;
}
tr {
  break-inside: avoid;
}
@media print {
  .sheet {
    max-width: 100%;
  }
}
</style>

<style>
@media print {
  @page {
    size: A4 portrait;
    margin: 10mm;
  }
}
</style>
