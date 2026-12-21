<template>
  <TenantLayout>
    <Head :title="`${tm('All_Services') || 'All Services'} - ${reception.reception_number || ('Visit #' + reception.id)}`" />

    <div class="px-4 py-4">
      <jet-banner />

      <!-- Breadcrumb -->
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <span class="inline-flex items-center text-sm font-medium text-gray-700 dark:text-gray-400">
              <svg class="mr-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
              </svg>
              {{ tm('Home') || 'Home' }}
            </span>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <span class="ml-1 text-sm font-medium text-gray-700 md:ml-2 dark:text-gray-400">
                {{ tm('Visit') || 'Visit' }}
              </span>
            </div>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <span class="ml-1 text-sm font-medium text-gray-700 md:ml-2 dark:text-gray-400">
                {{ reception.reception_number || ('Visit #' + reception.id) }}
              </span>
            </div>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-300">
                {{ tm('All_Services') || 'All Services' }}
              </span>
            </div>
          </li>
        </ol>
      </nav>

      <!-- Patient Information -->
      <section class="bg-white dark:bg-darker rounded-xl shadow-xs border border-slate-200 dark:border-slate-700 overflow-hidden mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-dark/60">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-full bg-[#0D63D6] text-white flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-xs">
              {{ patientInitials }}
            </div>
            <div class="min-w-0">
              <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 dark:text-white truncate">
                {{ patientInfo.name || '-' }}
              </h1>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ patientSummary }}
              </p>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2 text-[11px]">
            <span
              v-if="doctorName && doctorName !== '-'"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-semibold"
              :title="doctorName"
            >
              <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              {{ doctorName }}
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 font-semibold">
              {{ formatDate(invoice.date) }}
            </span>
          </div>
        </div>
      </section>

      <!-- All services of the invoice -->
      <section class="bg-white dark:bg-darker rounded-xl shadow-xs border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-4 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-dark/60">
          <div class="min-w-0">
            <h2 class="text-base font-bold text-slate-800 dark:text-white flex items-center gap-2">
              <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              {{ tm('Service') || 'Service' }}/{{ tm('Product') || 'Product' }}
            </h2>
            <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">
              {{ tm('All_Items_Of_Invoice') || 'All items of invoice' }}
              <span v-if="invoice" class="font-bold text-[#0D63D6]">
                #{{ invoice.invoice_number }}
              </span>
              <span v-if="items.length" class="ml-1">
                ({{ items.length }} {{ items.length === 1 ? 'item' : 'items' }})
              </span>
            </p>
          </div>

          <!-- Back button (only action on this screen) -->
          <Link
            :href="route('tenant.visits.service-product', reception.id)"
            class="inline-flex items-center gap-1.5 self-start sm:self-center px-3.5 py-2 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-700 transition"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            {{ tm('Back') || 'Back' }}
          </Link>
        </div>

        <div class="p-4 sm:p-6">
          <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
            <table class="w-full min-w-[900px] text-left text-xs border-collapse">
              <thead>
                <tr class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-bold">
                  <th class="py-2.5 px-3 w-10">#</th>
                  <th class="py-2.5 px-3 whitespace-nowrap">Operate Date</th>
                  <th class="py-2.5 px-3">Service / Product</th>
                  <th class="py-2.5 px-3">Treatment Teeth</th>
                  <th class="py-2.5 px-3">Request by</th>
                  <th class="py-2.5 px-3 text-center">Quantity</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                <tr
                  v-for="(item, i) in items"
                  :key="item.id || i"
                  class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors"
                >
                  <td class="py-2.5 px-3 font-mono text-slate-400">{{ i + 1 }}</td>
                  <td class="py-2.5 px-3 font-mono text-slate-600 dark:text-slate-300 whitespace-nowrap">
                    {{ formatDateOnly(item.date) }}
                  </td>
                  <td class="py-2.5 px-3">
                    <div class="flex items-center gap-1.5">
                      <span
                        :class="[
                          'text-[10px] uppercase font-bold px-1.5 py-0.5 rounded text-white flex-shrink-0',
                          item.item_type === 'product' ? 'bg-[#3c8dbc]' : 'bg-[#00a65a]'
                        ]"
                      >
                        {{ item.item_type === 'product' ? 'P' : 'S' }}
                      </span>
                      <span class="font-semibold text-slate-800 dark:text-white">
                        {{ item.name || '-' }}
                      </span>
                    </div>
                  </td>
                  <td class="py-2.5 px-3">
                    <div class="flex flex-wrap gap-1">
                      <span
                        v-for="t in item.teeth"
                        :key="t"
                        class="px-1.5 py-0.5 text-[10px] font-mono font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 rounded"
                      >
                        {{ t }}
                      </span>
                      <span v-if="!item.teeth || !item.teeth.length" class="text-slate-400 italic">-</span>
                    </div>
                  </td>
                  <td class="py-2.5 px-3 text-slate-700 dark:text-slate-300">
                    {{ item.requested_by || '-' }}
                  </td>
                  <td class="py-2.5 px-3 text-center font-mono text-slate-700 dark:text-slate-300">
                    {{ item.quantity }}
                  </td>
                </tr>
                <tr v-if="!items.length">
                  <td colspan="6" class="py-10 text-center text-xs text-slate-400 italic">
                    {{ tm('No_services_found_for_this_invoice') || 'No services or products found for this invoice.' }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Interactive Odontogram Chart (read-only) -->
      <div class="mt-5">
        <OdontogramChart
          :findings="findings"
          :selected-teeth="selectedTeeth"
          :conditions="conditions"
          :patient-name="patientInfo.name || ''"
          :invoice-number="invoice?.invoice_number || ''"
        />
      </div>
    </div>
  </TenantLayout>
</template>

<script>
import TenantLayout from '@/Layouts/TenantLayout.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import JetBanner from '@/Jetstream/Banner.vue'
import OdontogramChart from '@/Components/Tenant/OdontogramChart.vue'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'

export default {
  components: {
    TenantLayout,
    Head,
    Link,
    JetBanner,
    OdontogramChart,
  },
  props: {
    reception: {
      type: Object,
      required: true,
    },
    patientInfo: {
      type: Object,
      required: true,
    },
    invoice: {
      type: Object,
      default: null,
    },
    items: {
      type: Array,
      default: () => [],
    },
    conditions: {
      type: Array,
      default: () => [],
    },
  },
  setup() {
    const { tm } = useI18n({
      inheritLocale: true,
      messages: lang,
    })
    return { tm }
  },
  computed: {
    doctorName() {
      return this.reception.doctor?.full_name
        || this.reception.doctor?.user?.profile?.full_name
        || this.reception.doctor?.user?.name
        || '-'
    },
    patientInitials() {
      const first = (this.patientInfo.firstname || '').charAt(0)
      const last = (this.patientInfo.lastname || '').charAt(0)
      if (first || last) return `${first}${last}`.toUpperCase()
      const parts = String(this.patientInfo.name || '').trim().split(/\s+/)
      return parts.length > 1
        ? `${parts[0][0]}${parts[1][0]}`.toUpperCase()
        : (parts[0]?.[0] || 'P').toUpperCase()
    },
    patientSummary() {
      const parts = []
      const gender = this.formatGender(this.patientInfo.gender)
      if (gender && gender !== '-') parts.push(gender)
      if (this.patientInfo.age !== null && this.patientInfo.age !== undefined && this.patientInfo.age !== '') {
        parts.push(`${this.patientInfo.age} yrs`)
      }
      if (this.patientInfo.phone) parts.push(this.patientInfo.phone)
      return parts.length ? parts.join(' · ') : '-'
    },
    // Flatten every tooth finding of every invoice item into the map used by
    // the odontogram chart (keyed by "tooth-surface").
    findings() {
      const findings = {}
      ;(this.items || []).forEach((item) => {
        ;(item.tooth_records || []).forEach((tooth) => {
          const toothNum = String(tooth.teeth_number)
          const list = tooth.findings || []
          if (list.length) {
            list.forEach((f) => {
              findings[`${toothNum}-${f.surface}`] = {
                tooth: toothNum,
                surface: f.surface,
                condition_id: f.dental_condition_id,
                condition_code: f.condition_code || '',
                color: f.color || '#d83c43',
                status: f.treatment_status || 'observed',
                note: f.note || '',
                assignedItemName: item.name,
              }
            })
          } else {
            // Synthesize from boolean surface columns if no child findings records
            const surfaces = tooth.surfaces || {}
            Object.entries({
              top: surfaces.top,
              bottom: surfaces.bottom,
              left: surfaces.left,
              right: surfaces.right,
              center: surfaces.center,
              whole: surfaces.whole,
            }).forEach(([surface, marked]) => {
              if (marked) {
                findings[`${toothNum}-${surface}`] = {
                  tooth: toothNum,
                  surface,
                  condition_id: null,
                  condition_code: 'planned',
                  color: '#2457c5',
                  status: 'observed',
                  note: '',
                  assignedItemName: item.name,
                }
              }
            })
          }
        })
      })
      return findings
    },
    // Every tooth selected as "Treatment Teeth" on any service/product of the
    // invoice. The chart highlights them (like the active row in Edit Invoice)
    // even when there are no detailed surface findings recorded for that tooth.
    selectedTeeth() {
      const teeth = new Set()
      ;(this.items || []).forEach((item) => {
        ;(item.teeth || []).forEach((tooth) => {
          if (tooth !== null && tooth !== undefined && tooth !== '') {
            teeth.add(String(tooth))
          }
        })
        ;(item.tooth_records || []).forEach((tooth) => {
          if (tooth.teeth_number !== null && tooth.teeth_number !== undefined && tooth.teeth_number !== '') {
            teeth.add(String(tooth.teeth_number))
          }
        })
      })
      return Array.from(teeth)
    },
  },
  methods: {
    formatGender(gender) {
      if (!gender) return '-'
      const g = String(gender).toLowerCase()
      if (g === 'm' || g === 'male') return 'Male'
      if (g === 'f' || g === 'female') return 'Female'
      return gender
    },
    formatDate(value) {
      if (!value) return '-'
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return value
      const yyyy = date.getFullYear()
      const mm = String(date.getMonth() + 1).padStart(2, '0')
      const dd = String(date.getDate()).padStart(2, '0')
      const hh = String(date.getHours()).padStart(2, '0')
      const min = String(date.getMinutes()).padStart(2, '0')
      return `${yyyy}-${mm}-${dd} ${hh}:${min}`
    },
    formatDateOnly(value) {
      if (!value) return '-'
      const match = String(value).match(/^(\d{4}-\d{2}-\d{2})/)
      if (match) return match[1]
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return value
      const yyyy = date.getFullYear()
      const mm = String(date.getMonth() + 1).padStart(2, '0')
      const dd = String(date.getDate()).padStart(2, '0')
      return `${yyyy}-${mm}-${dd}`
    },
  },
}
</script>
