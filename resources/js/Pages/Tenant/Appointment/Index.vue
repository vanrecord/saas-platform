<template>
  <TenantLayout>
    <Head :title="tm('Appointments') || 'Appointments'" />
    <div class="px-4 py-4">
      <jet-banner />

      <!-- Breadcrumb Navigation -->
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
                {{ tm('Appointment') || 'Appointment' }}
              </span>
            </div>
          </li>
        </ol>
      </nav>

      <!-- Main Card -->
      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-600 dark:text-light">
            {{ tm('Appointment') || 'Appointment' }}
          </h4>
          <div class="flex items-center space-x-2">
            <button
              v-if="can(['all', 'appointment:create'])"
              type="button"
              @click="openCreateModal"
              class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring focus:ring-primary focus:ring-offset-1 dark:focus:ring-offset-darker shadow-sm transition cursor-pointer"
            >
              + {{ tm('Create_Appointment') || 'Create Appointment' }}
            </button>
          </div>
        </div>

        <!-- Filter Bar Section -->
        <div class="p-4 bg-slate-50 border-b border-slate-200 dark:bg-slate-800/40 dark:border-slate-700">
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
            <!-- Doctor Filter -->
            <div>
              <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1">
                {{ tm('Doctor') || 'Doctor' }}
              </label>
              <select
                v-model="filters.doctor_id"
                class="w-full text-xs rounded-md border-slate-300 shadow-2xs focus:border-primary focus:ring-primary dark:bg-slate-800 dark:border-slate-600 dark:text-white"
              >
                <option value="">{{ tm('Select_Doctor')}}</option>
                <option v-for="d in doctors" :key="d.id" :value="d.id">
                  {{ d.name }}
                </option>
              </select>
            </div>

            <!-- Date From -->
            <div>
              <DateInput
                v-model="filters.start_date"
                :label="tm('Date_From') || 'Date From'"
                placeholder="YYYY-MM-DD"
                class="w-full"
              />
            </div>

            <!-- Date To -->
            <div>
              <DateInput
                v-model="filters.end_date"
                :label="tm('Date_To') || 'Date To'"
                placeholder="YYYY-MM-DD"
                class="w-full"
              />
            </div>

            <!-- Filter Actions -->
            <div class="flex items-center gap-2">
              <button
                type="button"
                @click="applyFilters"
                class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-semibold rounded-md shadow-xs transition cursor-pointer"
              >
              <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                {{ tm('Filter') || 'Filter' }}
              </button>
              <button
                type="button"
                @click="clearFilters"
                class="inline-flex items-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 dark:bg-slate-700 dark:text-slate-200 dark:hover:bg-slate-600 text-xs font-semibold rounded-md transition cursor-pointer"
              >
                {{ tm('Clear') }}
              </button>
            </div>
          </div>
        </div>

        <div class="p-4">
          <Table :resource="appointments">
            <!-- 1. Action Column -->
            <template #cell(actions)="{ item: appointment }">
              <div class="flex items-center gap-1.5">
                <button
                  v-if="can(['all', 'appointment:edit'])"
                  type="button"
                  @click="openEditModal(appointment)"
                  class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-indigo-700 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:text-indigo-300 rounded transition cursor-pointer"
                  title="Edit Appointment"
                >
                  <PencilAltIcon class="w-3.5 h-3.5 text-indigo-600 dark:text-indigo-400" />
                  <span>{{ tm('Edit') || 'Edit' }}</span>
                </button>

                <button
                  v-if="can(['all', 'appointment:delete'])"
                  type="button"
                  @click="destroy(route('appointments.destroy', appointment.id))"
                  class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-red-700 hover:text-red-900 bg-red-50 hover:bg-red-100 dark:bg-red-950/40 dark:text-red-300 rounded transition cursor-pointer"
                  title="Delete Appointment"
                >
                  <TrashIcon class="w-3.5 h-3.5 text-red-600 dark:text-red-400" />
                  <span>{{ tm('Delete') || 'Delete' }}</span>
                </button>
              </div>
            </template>

            <!-- 2. Id Column -->
            <template #cell(id)="{ item: appointment }">
              <span class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                #{{ appointment.id }}
              </span>
            </template>

            <!-- 3. Datetime Column -->
            <template #cell(created_at)="{ item: appointment }">
              <span class="text-xs text-slate-600 dark:text-slate-300 font-mono whitespace-nowrap">
                {{ formatDateTime(appointment.created_at) }}
              </span>
            </template>

            <!-- 4. Title Column -->
            <template #cell(title)="{ item: appointment }">
              <span class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                {{ appointment.title || '-' }}
              </span>
            </template>

            <!-- 5. Description Column -->
            <template #cell(description)="{ item: appointment }">
              <span class="text-xs text-slate-600 dark:text-slate-400 line-clamp-2 max-w-xs">
                {{ appointment.description || '-' }}
              </span>
            </template>

            <!-- 6. Alert Date Column -->
            <template #cell(start)="{ item: appointment }">
              <span class="text-xs text-slate-600 dark:text-slate-300 font-mono whitespace-nowrap">
                {{ formatDate(appointment.start) }}
              </span>
            </template>

            <!-- 7. Doctors Column -->
            <template #cell(doctor)="{ item: appointment }">
              <span class="text-xs font-medium text-slate-800 dark:text-slate-200">
                {{ appointment.doctor_name || appointment.doctor?.full_name || '-' }}
              </span>
            </template>

            <!-- 8. Patient ID Column -->
            <template #cell(patient_id)="{ item: appointment }">
              <span class="font-mono text-xs text-slate-700 dark:text-slate-300">
                {{ appointment.patient?.patient_number || appointment.patient?.id_number || appointment.patient_id || '-' }}
              </span>
            </template>

            <!-- 9. Patient Column -->
            <template #cell(patient)="{ item: appointment }">
              <span class="text-xs font-semibold text-slate-900 dark:text-slate-100">
                {{ appointment.patient ? `${appointment.patient.firstname || ''} ${appointment.patient.lastname || ''}`.trim() : '-' }}
              </span>
            </template>

            <!-- 10. Status Column -->
            <template #cell(status)="{ item: appointment }">
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border"
                :class="statusBadgeClass(appointment.status_color)"
              >
                {{ appointment.status_label || '-' }}
              </span>
            </template>
          </Table>
        </div>
      </div>
    </div>

    <!-- Appointment Create/Edit Modal -->
    <AppointmentModal
      :show="showModal"
      :appointment="selectedAppointment"
      :doctors="doctors"
      :patients="patients"
      :statuses="appointmentStatuses"
      @close="closeModal"
      @saved="onSaved"
    />
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import { Table } from '@/Components/Datatables'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import JetBanner from '@/Jetstream/Banner.vue'
import Destory from '@/Libs/Action/Delete.vue'
import DateInput from '@/Components/Forms/DateInput.vue'
import AppointmentModal from '@/Components/Tenant/AppointmentModal.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import {
  PencilAltIcon,
  TrashIcon,
} from '@heroicons/vue/solid'

export default defineComponent({
  mixins: [Destory],
  components: {
    TenantLayout,
    Table,
    JetBanner,
    DateInput,
    AppointmentModal,
    Head,
    Link,
    PencilAltIcon,
    TrashIcon,
  },
  props: {
    appointments: {
      type: Object,
      required: true,
    },
    doctors: {
      type: Array,
      default: () => [],
    },
    patients: {
      type: Array,
      default: () => [],
    },
    appointmentStatuses: {
      type: Object,
      default: () => ({}),
    },
    appointmentStatusConf: {
      type: Object,
      default: () => ({}),
    },
  },
  setup() {
    const { tm } = useI18n({
      inheritLocale: true,
      messages: lang,
    })
    return { tm }
  },
  data() {
    const urlParams = typeof window !== 'undefined'
      ? new URLSearchParams(window.location.search)
      : new URLSearchParams()

    return {
      showModal: false,
      selectedAppointment: null,
      filters: {
        doctor_id: urlParams.get('filter[doctor_id]') || '',
        start_date: urlParams.get('filter[start_date]') || '',
        end_date: urlParams.get('filter[end_date]') || '',
      },
    }
  },
  methods: {
    applyFilters() {
      const params = {}
      if (this.filters.doctor_id) params['filter[doctor_id]'] = this.filters.doctor_id
      if (this.filters.start_date) params['filter[start_date]'] = this.filters.start_date
      if (this.filters.end_date) params['filter[end_date]'] = this.filters.end_date

      this.$inertia.get(route('appointments.index'), params, {
        preserveState: true,
        preserveScroll: true,
      })
    },
    clearFilters() {
      this.filters = {
        doctor_id: '',
        start_date: '',
        end_date: '',
      }
      this.$inertia.get(route('appointments.index'), {}, {
        preserveState: true,
        preserveScroll: true,
      })
    },
    openCreateModal() {
      this.selectedAppointment = null
      this.showModal = true
    },
    openEditModal(appointment) {
      this.selectedAppointment = { ...appointment }
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
      this.selectedAppointment = null
    },
    onSaved() {
      this.closeModal()
      this.$inertia.reload({ preserveScroll: true })
    },
    formatDate(value) {
      if (!value) return '-'
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return value
      return date.toLocaleDateString('en-CA')
    },
    formatDateTime(value) {
      if (!value) return '-'
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return value
      return date.toLocaleString('en-GB', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
      })
    },
    statusBadgeClass(color) {
      if (color === 'success') {
        return 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-950/40 dark:text-emerald-300 dark:border-emerald-800'
      }
      if (color === 'warning') {
        return 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-800'
      }
      if (color === 'danger') {
        return 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/40 dark:text-red-300 dark:border-red-800'
      }
      return 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'
    },
  },
})
</script>
