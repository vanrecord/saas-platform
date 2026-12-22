<template>
  <TenantLayout>
    <Head :title="tm('Payroll_Report')" />
    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li>
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900">{{ tm('Home') }}</Link>
          </li>
          <li><span class="ml-1 text-sm font-medium text-gray-500">/ {{ tm('HR_Payroll') }}</span></li>
          <li><span class="ml-1 text-sm font-medium text-gray-700">/ {{ tm('Report') }}</span></li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">{{ tm('Payroll_Report') }}</h4>
        </div>

        <!-- Filters -->
        <form class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end p-4 border-b dark:border-primary" @submit.prevent="applyFilters">
          <div>
            <label for="report-staff" class="block font-medium text-sm pb-2 text-gray-700 dark:text-light">{{ tm('User') }}</label>
            <select id="report-staff" v-model="form.staff_id" class="w-full rounded-md border-gray-300 text-sm dark:bg-darker dark:text-light">
              <option :value="null">{{ tm('All_Users') }}</option>
              <option v-for="user in users" :key="user.value" :value="user.value">{{ user.text }}</option>
            </select>
          </div>
          <DateInput v-model="form.start_date" :label="tm('Start_Date')" />
          <DateInput v-model="form.end_date" :label="tm('End_Date')" />
          <div class="flex items-center space-x-2">
            <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md text-xs font-semibold transition">
              <FilterIcon class="w-3.5 h-3.5 mr-1" />
              {{ tm('Filter') }}
            </button>
            <button type="button" class="px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-md text-xs font-semibold transition" @click="resetFilters">
              {{ tm('Clear') }}
            </button>
          </div>
        </form>

        <!-- Totals -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4">
          <div class="rounded-lg border border-rose-100 bg-rose-50 p-4">
            <p class="text-xs font-semibold uppercase text-slate-500">{{ tm('Total') }}</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">$ {{ money(total) }}</p>
          </div>
          <div class="rounded-lg border border-sky-100 bg-sky-50 p-4">
            <p class="text-xs font-semibold uppercase text-slate-500">{{ tm('Total_Commission') }}</p>
            <p class="mt-1 text-2xl font-bold text-slate-800">$ {{ money(totalCommission) }}</p>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-2 px-4">
          <a
            :href="route('payroll-report.print', query)"
            target="_blank"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#00c0ef] hover:bg-[#00a7d0] text-white text-xs font-bold rounded-md transition"
          >
            <PrinterIcon class="w-4 h-4" />
            {{ tm('Print') }}
          </a>
          <a
            :href="route('payroll-report.export', query)"
            class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-md transition"
          >
            <DownloadIcon class="w-4 h-4" />
            {{ tm('Export_Excel') }}
          </a>
        </div>

        <!-- List -->
        <div class="p-4 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
              <tr>
                <th v-for="column in columns" :key="column.key" class="px-3 py-3 font-semibold border-b" :class="column.align">
                  {{ tm(column.label) }}
                </th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="row in rows" :key="row.id" class="border-b hover:bg-slate-50">
                <td v-for="column in columns" :key="column.key" class="px-3 py-3 text-slate-700" :class="column.align">
                  {{ cell(row, column.key) }}
                </td>
              </tr>
              <tr v-if="!rows.length">
                <td :colspan="columns.length" class="px-3 py-10 text-center text-slate-400">{{ tm('No_Data_Found') }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import DateInput from '@/Components/Forms/DateInput.vue'
import { useToast } from 'vue-toastification'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { DownloadIcon, FilterIcon, PrinterIcon } from '@heroicons/vue/outline'

export default defineComponent({
  components: { TenantLayout, Head, Link, DateInput, DownloadIcon, FilterIcon, PrinterIcon },
  props: {
    rows: Array,
    total: Number,
    totalCommission: Number,
    filters: Object,
    users: Array,
  },
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang })
    const toast = useToast()
    return { tm, toast }
  },
  data() {
    return {
      form: { ...this.filters },
      columns: [
        { key: 'name', label: 'Name', align: 'text-left' },
        { key: 'salary', label: 'Salary', align: 'text-right' },
        { key: 'bonus', label: 'Bonus', align: 'text-right' },
        { key: 'overtime', label: 'Overtime', align: 'text-right' },
        { key: 'deduction', label: 'Deduction', align: 'text-right' },
        { key: 'commission', label: 'Commission', align: 'text-right' },
        { key: 'patient', label: 'Patient', align: 'text-left' },
        { key: 'total', label: 'Total', align: 'text-right font-bold' },
      ],
    }
  },
  computed: {
    // Print and export always match what is on screen
    query() {
      return Object.fromEntries(Object.entries(this.filters).filter(([, value]) => value))
    },
  },
  methods: {
    money(value) {
      return (Number(value) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })
    },
    cell(row, key) {
      if (key === 'name' || key === 'patient') return row[key]
      if (['bonus', 'overtime', 'deduction'].includes(key) && !row[key]) return ''
      return this.money(row[key])
    },
    applyFilters() {
      const { start_date: start, end_date: end } = this.form
      if (start && end && end < start) {
        this.toast.error(this.tm('End_date_before_start_date'))
        return
      }
      this.visit(Object.fromEntries(Object.entries(this.form).filter(([, value]) => value)))
    },
    resetFilters() {
      this.visit({})
    },
    visit(params) {
      this.$inertia.get(route('payroll-report.index'), params, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => { this.form = { ...this.filters } },
      })
    },
  },
})
</script>
