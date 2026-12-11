<template>
  <TenantLayout>
    <Head title="Visit" />
    <div class="px-4 py-4">
      <jet-banner />
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <Link :href="route('tenant.dashboard')" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
              <svg class="mr-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
              </svg>
              {{ tm('Home') || 'Home' }}
            </Link>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <span class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">
                {{ tm('Visit') || 'Visit' }}
              </span>
            </div>
          </li>
        </ol>
      </nav>

      <div class="col-span-2 bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">
            {{ tm('Visit') || 'Visit' }}
          </h4>
        </div>

        <div class="p-4">
          <p class="mb-3 text-xs text-slate-500 dark:text-slate-400">
            Double-click a visit row to open the Visit Detail screen.
          </p>
          <Table :resource="receptions" @row-dblclick="onRowDblclick">
            <template #cell(actions)>
              <span class="text-xs text-slate-400">-</span>
            </template>

            <template #cell(id)="{ index: key }">
              {{ (receptions.from || 1) + key }}
            </template>

            <template #cell(reception_date)="{ item: reception }">
              <span class="text-xs text-slate-600 font-mono">
                {{ formatDate(reception.reception_date) }}
              </span>
            </template>

            <template #cell(reception_number)="{ item: reception }">
              <span class="font-mono font-bold text-slate-800 dark:text-slate-200">
                {{ reception.reception_number || '-' }}
              </span>
            </template>

            <template #cell(patient_name)="{ item: reception }">
              <span class="capitalize text-xs text-slate-700 dark:text-slate-300">
                {{ reception.patient.full_name }}
              </span>
            </template>

            <template #cell(gender)="{ item: reception }">
              <span class="capitalize text-xs text-slate-700 dark:text-slate-300">
                {{ formatGender(reception.patient?.gender) }}
              </span>
            </template>

            <template #cell(age)="{ item: reception }">
              <span class="text-xs text-slate-700 dark:text-slate-300">
                {{ reception.patient?.age !== null && reception.patient?.age !== undefined ? `${reception.patient.age} yrs` : '-' }}
              </span>
            </template>

            <template #cell(visit_type)="{ item: reception }">
              <span
                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium"
                :class="visitTypeBadgeClass(reception.visit_type)"
              >
                {{ reception.visit_type || '-' }}
              </span>
            </template>

            <template #cell(doctor_name)="{ item: reception }">
              <span class="text-xs text-slate-700 dark:text-slate-300">
                {{ reception.doctor?.full_name || reception.doctor?.user?.name || '-' }}
              </span>
            </template>

            <template #cell(created_by)="{ item: reception }">
              <span class="text-xs text-slate-600 dark:text-slate-400">
                {{ reception.creator?.name || '-' }}
              </span>
            </template>
          </Table>
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import { Table } from '@/Components/Datatables'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import JetBanner from '@/Jetstream/Banner.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'

export default defineComponent({
  components: {
    TenantLayout,
    Table,
    JetBanner,
    Head,
    Link,
  },
  props: {
    receptions: Object,
  },
  setup() {
    const { tm } = useI18n({
      inheritLocale: true,
      messages: lang,
    })
    return { tm }
  },
  methods: {
    onRowDblclick(event, reception) {
      if (!reception || !reception.id) return

      const target = event.target
      if (target && target.closest) {
        const interactive = target.closest(
          'a, button, input, select, textarea, label, [role="button"], [data-no-row-dblclick], .no-row-dblclick'
        )
        if (interactive) return
      }

      this.$inertia.visit(route('tenant.visits.service-product', reception.id))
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
    formatGender(gender) {
      if (!gender) return '-'
      const g = String(gender).toLowerCase()
      if (g === 'm' || g === 'male') return 'Male'
      if (g === 'f' || g === 'female') return 'Female'
      return gender
    },
    visitTypeBadgeClass(visitType) {
      const vt = String(visitType || '').toLowerCase()
      if (vt === 'new' || vt === 'initial') {
        return 'bg-blue-50 text-blue-700 border border-blue-200'
      }
      if (vt === 'follow up' || vt === 'follow_up') {
        return 'bg-amber-50 text-amber-700 border border-amber-200'
      }
      return 'bg-slate-100 text-slate-700 border border-slate-200'
    },
  },
})
</script>
