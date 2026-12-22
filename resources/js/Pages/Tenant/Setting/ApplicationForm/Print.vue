<template>
  <div class="af-wrapper min-h-screen bg-slate-100 py-6 px-4 print:p-0 print:bg-white text-slate-800">
    <Head :title="titles.en" />
    <div class="max-w-4xl mx-auto mb-4 print:hidden">
      <div class="bg-white rounded-xl shadow-xs border border-slate-200 px-5 py-3.5 flex items-center justify-between">
        <button type="button" class="px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg" @click="goBack">Back</button>
        <button type="button" class="px-5 py-2 text-xs font-bold text-white bg-[#0D63D6] hover:bg-[#094bb5] rounded-lg" @click="printPage">
          Print / Save as PDF
        </button>
      </div>
    </div>
    <component :is="printComponent" :values="values" :titles="titles" :clinic="clinic" />
  </div>
</template>

<script>
import { Head } from '@inertiajs/inertia-vue3'
import { PRINTS } from '@/Components/Tenant/ApplicationForm/forms'

export default {
  name: 'ApplicationFormPrint',
  components: { Head },
  props: {
    formType: String,
    titles: Object,
    clinic: Object,
    values: { type: Object, default: () => ({}) },
  },
  mounted() {
    // Opened from the invoice popup's Print button: print once the fonts are ready.
    if (new URLSearchParams(window.location.search).get('autoprint') === '1') {
      const go = () => setTimeout(() => window.print(), 300)
      ;(document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve()).then(go)
    }
  },
  computed: {
    printComponent() {
      return PRINTS[this.formType]
    },
  },
  methods: {
    printPage() { window.print() },
    goBack() {
      // Opened in a new tab: close it. If the browser refuses, fall back to navigating.
      window.close()
      setTimeout(() => {
        if (window.closed) return
        let sameSiteRef = false
        try { sameSiteRef = !!document.referrer && new URL(document.referrer).origin === window.location.origin } catch (e) {}
        window.location.href = sameSiteRef ? document.referrer : route('invoices.index')
      }, 200)
    },
  },
}
</script>

<style scoped>
.af-wrapper { font-family: 'Battambang', system-ui, sans-serif; }
@media print {
  @page { size: A4 portrait; margin: 10mm 12mm 12mm 12mm; }
  body, html { background: #fff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  .af-wrapper { background: #fff !important; padding: 0 !important; min-height: auto !important; }
}
</style>
