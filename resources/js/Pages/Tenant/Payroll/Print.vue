<template>
  <div class="payroll-print-wrapper min-h-screen bg-slate-100 py-6 px-4 print:p-0 print:bg-white text-slate-800">
    <Head :title="`Payroll - ${payroll.id}`" />

    <!-- Top Action Toolbar (Hidden during browser print) -->
    <div class="max-w-4xl mx-auto mb-4 print:hidden">
      <div class="bg-white rounded-xl shadow-xs border border-slate-200 px-5 py-3.5 flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2">
          <button
            type="button"
            @click="goBack"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
          </button>
          <span class="text-xs text-slate-400 font-medium">|</span>
          <span class="text-xs text-slate-500 font-mono font-bold">#{{ payroll.id }}</span>
        </div>

        <div class="flex items-center gap-3">
          <span class="hidden sm:inline-block text-[11px] text-slate-500">
            Tip: In print dialog, choose <strong class="text-slate-700">Save as PDF</strong> to export
          </span>
          <button
            type="button"
            @click="printPayroll"
            class="inline-flex items-center gap-2 px-5 py-2 text-xs font-bold text-white bg-[#0D63D6] hover:bg-[#094bb5] rounded-lg shadow-sm transition cursor-pointer"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" />
            </svg>
            Print Payroll
          </button>
        </div>
      </div>
    </div>

    <!-- Printable A4 Payroll Sheet -->
    <div id="payroll-sheet" class="a4-sheet max-w-4xl mx-auto bg-white shadow-xl border border-slate-200 p-8 sm:p-12 print:p-0 print:shadow-none print:border-none print:max-w-none print:w-full">
      <PrintHeader :clinic="clinic" />

      <div class="text-center my-6">
        <h2 class="font-bold text-base uppercase tracking-widest border-b-2 border-slate-900 pb-0.5 inline-block">PAYROLL</h2>
        <div class="text-right text-xs mt-1 font-bold text-slate-900">
          N°. <span class="font-mono font-extrabold">{{ payroll.id }}</span>
        </div>
      </div>

      <div class="my-5 grid grid-cols-12 gap-y-1.5 text-xs text-slate-800 leading-relaxed">
        <div class="col-span-7 flex items-baseline">
          <span class="font-bold w-32 flex-shrink-0">Staff Name :</span>
          <span class="font-bold text-slate-900">{{ payroll.staff_name || '-' }}</span>
        </div>
        <div class="col-span-5 flex items-baseline justify-end">
          <span class="font-bold mr-1.5">Start Date :</span>
          <span class="font-mono font-semibold text-slate-900">{{ payroll.start_date || '-' }}</span>
        </div>
        <div class="col-span-7 flex items-baseline">
          <span class="font-bold w-32 flex-shrink-0">Phone Number :</span>
          <span class="font-mono font-semibold text-slate-900">{{ payroll.phone || '-' }}</span>
        </div>
        <div class="col-span-5 flex items-baseline justify-end">
          <span class="font-bold mr-1.5">End Date :</span>
          <span class="font-mono font-semibold text-slate-900">{{ payroll.end_date || '-' }}</span>
        </div>
        <div class="col-span-12 flex items-baseline">
          <span class="font-bold w-32 flex-shrink-0">Address :</span>
          <span class="text-slate-700">{{ payroll.address || '-' }}</span>
        </div>
      </div>

      <table class="w-full text-xs border border-slate-300 border-collapse">
        <thead>
          <tr class="border-b border-slate-300 bg-[#9fb5e6]/50 font-bold text-slate-900">
            <th class="py-2 px-2 text-center w-16 border-r border-slate-300">#</th>
            <th class="py-2 px-3 text-left border-r border-slate-300">Benefit Type</th>
            <th class="py-2 px-3 text-right w-40">Amount ($)</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(row, index) in rows" :key="row.label" class="border-b border-slate-200">
            <td class="py-2 px-2 text-center font-mono border-r border-slate-300">{{ index + 1 }}</td>
            <td class="py-2 px-3 font-semibold text-slate-900 border-r border-slate-300">{{ row.label }}</td>
            <td class="py-2 px-3 text-right font-mono font-bold text-slate-900">{{ formatCurrency(row.amount) }}</td>
          </tr>
          <tr class="border-b border-slate-300 bg-[#9fb5e6]/50">
            <td colspan="2" class="py-2 px-3 text-right font-extrabold text-slate-900 border-r border-slate-300">Total ($)</td>
            <td class="py-2 px-3 text-right font-mono font-extrabold text-slate-900">{{ formatCurrency(payroll.total) }}</td>
          </tr>
        </tbody>
      </table>

      <PrintFooter :clinic="clinic" :printed-at="payroll.printed_at" :show-notes="false" signer-title="អ្នកទទួលប្រាក់ / Receiver" :signer-name="payroll.staff_name || '-'" />
    </div>
  </div>
</template>

<script>
import { Head } from "@inertiajs/inertia-vue3";
import PrintHeader from "@/Components/Tenant/PrintHeader.vue";
import PrintFooter from "@/Components/Tenant/PrintFooter.vue";

export default {
  name: "PayrollPrint",
  components: { Head, PrintHeader, PrintFooter },
  props: {
    payroll: { type: Object, required: true },
    clinic: { type: Object, required: true },
  },
  computed: {
    rows() {
      const { salary, overtime, bonus, commission, deduction } = this.payroll.rows
      const rows = [
        { label: 'Salary', amount: salary },
        { label: 'Overtime', amount: overtime },
        { label: 'Bonus', amount: bonus },
        { label: 'Commission', amount: commission },
        { label: 'Deduction', amount: deduction },
      ]
      if (this.payroll.adjustment) rows.push({ label: 'Adjustment', amount: this.payroll.adjustment })
      return rows
    },
  },
  methods: {
    printPayroll() {
      window.print();
    },
    goBack() {
      if (window.history.length > 1) {
        window.history.back();
      } else {
        window.close();
      }
    },
    formatCurrency(val) {
      return (Number(val) || 0).toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    },
  },
};
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Battambang:wght@400;700;900&family=Content:wght@400;700&display=swap');

.font-khmer {
  font-family: 'Battambang', 'Content', sans-serif;
}

@media print {
  @page {
    size: A4 portrait;
    margin: 10mm 12mm 12mm 12mm;
  }

  body, html {
    background-color: #ffffff !important;
    color: #000000 !important;
    margin: 0 !important;
    padding: 0 !important;
    -webkit-print-color-adjust: exact !important;
    print-color-adjust: exact !important;
  }

  .payroll-print-wrapper {
    background: #ffffff !important;
    padding: 0 !important;
    margin: 0 !important;
    min-height: auto !important;
  }

  #payroll-sheet {
    box-shadow: none !important;
    border: none !important;
    padding: 0 !important;
    margin: 0 !important;
    max-width: 100% !important;
    width: 100% !important;
  }

  thead {
    display: table-header-group;
  }

  tr {
    break-inside: avoid;
    page-break-inside: avoid;
  }
}
</style>
