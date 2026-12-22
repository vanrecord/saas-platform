<template>
  <div class="receipt-wrapper min-h-screen bg-slate-100 py-6 px-4 print:p-0 print:bg-white text-black">
    <Head :title="`Receipt - ${receipt.ref_no}`" />

    <!-- Toolbar (hidden on print) -->
    <div class="max-w-4xl mx-auto mb-4 print:hidden">
      <div class="bg-white rounded-xl shadow-xs border border-slate-200 px-5 py-3.5 flex items-center justify-between flex-wrap gap-3">
        <div class="flex items-center gap-2">
          <a
            :href="backUrl"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
          </a>
          <span class="text-xs text-slate-400 font-medium">|</span>
          <span class="text-xs text-slate-500 font-mono font-bold">{{ receipt.ref_no }}</span>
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
            Print Receipt
          </button>
        </div>
      </div>
    </div>

    <!-- A4 sheet -->
    <div class="receipt-sheet max-w-4xl mx-auto bg-white shadow-xl print:max-w-none flex flex-col">
      <PrintHeader :clinic="clinic" />
      <div class="border-t border-black"></div>

      <div class="mt-8 text-sm leading-6">
        <p>Date : {{ receipt.date }}</p>
        <p>Name : {{ receipt.name }}</p>
      </div>

      <div class="title-bar mt-5 py-3 text-center text-xl underline underline-offset-4">Official Receipt</div>

      <div class="mt-6 text-sm space-y-4">
        <div class="flex items-end gap-4">
          <span class="whitespace-nowrap">Received with thank from</span>
          <span class="line flex-1 font-bold">{{ receipt.name }}</span>
        </div>
        <div class="flex items-end gap-4">
          <span class="whitespace-nowrap">The sum of amount</span>
          <span class="line flex-1 font-bold font-khmer">{{ receipt.amount_words }}</span>
        </div>
        <div class="flex items-end w-3/5">
          <span class="whitespace-nowrap mr-1">Ref No:</span>
          <span class="line font-bold pr-6">{{ receipt.ref_no }}</span>
          <span class="whitespace-nowrap ml-2 mr-4">Ref Amount:</span>
          <span class="line flex-1 text-right font-bold">{{ money(receipt.ref_amount) }}</span>
        </div>
        <div class="flex items-end gap-4 w-3/5">
          <span class="whitespace-nowrap">Payment Discount:</span>
          <span class="line flex-1 text-right font-bold">{{ money(receipt.discount) }}</span>
        </div>
        <div class="flex items-end">
          <div class="flex items-end gap-4 w-3/5">
            <span class="whitespace-nowrap">In Part/ Full/Final/ Advance Payment:</span>
            <span class="line flex-1 text-right font-bold">{{ money(receipt.amount) }}</span>
          </div>
          <span class="ml-6">By {{ receipt.received_by }}</span>
        </div>
        <div class="flex items-end gap-4 w-3/5">
          <span class="whitespace-nowrap">Remaining Balance:</span>
          <span class="line flex-1 text-right font-bold">{{ money(receipt.balance) }}</span>
        </div>
        <div class="flex items-end gap-4 w-3/5">
          <span class="whitespace-nowrap">Advance Payment Remain:</span>
          <span class="line flex-1 text-right font-bold">{{ money(receipt.advance) }}</span>
        </div>
      </div>

      <!-- Signatures -->
      <div class="mt-10 flex justify-between text-sm">
        <div v-for="label in ['Payee\'s Signature', 'Receiver\'s Signature']" :key="label" class="w-[42%]">
          <p>{{ label }}</p>
          <div class="h-24 border-b border-black"></div>
          <p class="mt-2">Date:</p>
        </div>
      </div>

      <!-- Footer (bottom of page) -->
      <div class="mt-auto pt-10 text-center text-sm font-khmer">
        <p v-if="clinic.address">Address: {{ clinic.address }}</p>
        <p v-if="clinic.phone">ទូរស័ព្ទលេខ: {{ clinic.phone }}</p>
      </div>
    </div>
  </div>
</template>

<script>
import { Head } from '@inertiajs/inertia-vue3'
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'

export default {
  components: {
    Head,
    PrintHeader,
  },
  props: {
    receipt: {
      type: Object,
      required: true,
    },
    clinic: {
      type: Object,
      required: true,
    },
  },
  mounted() {
    if (new URLSearchParams(window.location.search).get('auto_print') === '1') {
      setTimeout(() => window.print(), 400)
    }
  },
  computed: {
    backUrl() {
      return route('tenant.payments.index')
    },
  },
  methods: {
    money(value) {
      const number = Number(value) || 0
      return number.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' USD'
    },
    printNow() {
      window.print()
    },
  },
}
</script>

<style scoped>
.receipt-sheet {
  min-height: 297mm;
  padding: 10mm 14mm;
}
.title-bar {
  background: #cde2f3;
  -webkit-print-color-adjust: exact;
  print-color-adjust: exact;
}
.line {
  border-bottom: 1.5px dashed #000;
  padding: 0 4px 2px;
  min-height: 26px;
}
.font-khmer {
  font-family: 'Battambang', system-ui, sans-serif;
}

@media print {
  .receipt-wrapper {
    min-height: auto;
  }
  .receipt-sheet {
    box-shadow: none;
    max-width: 100%;
    min-height: 270mm;
    padding: 0;
  }
}
</style>

<style>
@media print {
  @page {
    size: A4 portrait;
    margin: 10mm 14mm;
  }
  body {
    background: #fff !important;
  }
}
</style>
