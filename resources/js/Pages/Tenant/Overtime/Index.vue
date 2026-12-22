<template>
  <TenantLayout>
    <Head :title="tm('Overtime')" />

    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li>
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900">{{ tm('Home') }}</Link>
          </li>
          <li><span class="ml-1 text-sm font-medium text-gray-500">/ {{ tm('HR_Payroll') }}</span></li>
          <li><span class="ml-1 text-sm font-medium text-gray-700">/ {{ tm('Overtime') }}</span></li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">{{ tm('Overtime') }}</h4>
          <button
            v-if="can(['all', 'payroll:overtime:create'])"
            type="button"
            @click="openCreate"
            class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark rounded-md font-semibold text-xs text-white uppercase tracking-widest"
          >
            + {{ tm('New_Overtime') }}
          </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end p-4 border-b dark:border-primary">
          <DateInput v-model="filters.start_date" :label="tm('Start_Date')" />
          <DateInput v-model="filters.end_date" :label="tm('End_Date')" />
          <div class="flex items-center space-x-2">
            <button type="button" @click="applyFilters" class="inline-flex justify-center items-center px-4 py-2 bg-primary hover:bg-primary-dark text-white rounded-md text-xs font-semibold shadow-2xs transition">
              <FilterIcon class="w-3.5 h-3.5 mr-1" />
              {{ tm('Filter') }}
            </button>
            <button type="button" @click="resetFilters" class="inline-flex justify-center items-center px-4 py-2 bg-slate-200 hover:bg-slate-300 text-slate-700 rounded-md text-xs font-semibold transition">
              {{ tm('Clear') }}
            </button>
          </div>
        </div>
        <div class="p-4">
          <Table :resource="overtimes">
            <template #cell(actions)="{ item: overtime }">
              <div class="flex items-center gap-2">
                <button v-if="can(['all', 'payroll:overtime:edit'])" type="button" :title="tm('Edit')" @click="openEdit(overtime)">
                  <PencilAltIcon class="h-4 w-4 text-indigo-500" />
                </button>
                <button v-if="can(['all', 'payroll:overtime:delete'])" type="button" :title="tm('Delete')" @click="destroy(overtime.id)">
                  <TrashIcon class="h-4 w-4 text-red-500" />
                </button>
              </div>
            </template>
            <template #cell(id)="{ item: overtime }">{{ overtime.id }}</template>
            <template #cell(date)="{ item: overtime }">{{ overtime.date || '-' }}</template>
            <template #cell(staff_name)="{ item: overtime }">
              <span class="text-sm text-gray-800 dark:text-gray-200">{{ overtime.staff_name || '-' }}</span>
            </template>
            <template #cell(working)="{ item: overtime }">{{ overtime.working }}</template>
            <template #cell(rate)="{ item: overtime }">{{ money(overtime.rate) }}</template>
            <template #cell(amount)="{ item: overtime }">{{ money(overtime.amount) }}</template>
          </Table>
        </div>
      </div>
    </div>

    <dialog-modal :show="showModal" max-width="2xl" @close="closeModal">
      <template #title>
        <span class="font-semibold text-gray-600">{{ editingId ? tm('Edit_Overtime') : tm('New_Overtime') }}</span>
      </template>
      <template #content>
        <form @submit.prevent="submit" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
          <DateInput v-model="form.date" :error="form.errors.date" required="required" :label="tm('Date')" />
          <div>
            <select-input v-model="form.staff_id" :options="users" required="required" :label="tm('Staff')" placeholder="Select staff" @update:modelValue="fillRate" />
            <div v-if="form.errors.staff_id" class="form-error">{{ form.errors.staff_id }}</div>
          </div>
          <div>
            <label for="overtime-working" class="block font-medium text-sm pb-2 text-gray-700 dark:text-light">
              {{ tm('Working_Hours') }} <span class="text-danger">*</span>
            </label>
            <div class="relative">
              <input id="overtime-working" v-model="form.working" type="number" min="1" step="1" placeholder="0" required
                class="w-full rounded-md border border-gray-300 focus:ring focus:ring-primary-100" />
            </div>
            <div v-if="form.errors.working" class="form-error">{{ form.errors.working }}</div>
          </div>
          <div>
            <label for="overtime-rate" class="block font-medium text-sm pb-2 text-gray-700 dark:text-light">
              {{ tm('Rate') }} <span class="text-danger">*</span>
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-gray-400">$</span>
              <input id="overtime-rate" v-model="form.rate" type="number" min="0.01" step="0.01" placeholder="0.00" required
                class="w-full rounded-md border border-gray-300 pl-7 focus:ring focus:ring-primary-100" />
            </div>
            <div v-if="form.errors.rate" class="form-error">{{ form.errors.rate }}</div>
          </div>
          <div class="sm:col-span-2 flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 px-4 py-3">
            <div>
              <p class="text-sm font-bold text-gray-700">{{ tm('Amount') }}</p>
              <p class="text-xs text-gray-400">{{ tm('Working_Hours') }} × {{ tm('Rate') }}</p>
            </div>
            <span class="text-2xl font-bold text-primary">{{ money(total) }}</span>
          </div>
          <button type="submit" class="hidden"></button>
        </form>
      </template>
      <template #footer>
        <button type="button" @click="closeModal" class="mr-2 inline-flex items-center px-4 py-2 bg-red-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
          {{ tm('Cancel') }}
        </button>
        <save-button :loading="form.processing" @submit="submit">{{ tm('Save') }}</save-button>
      </template>
    </dialog-modal>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import DialogModal from '@/Jetstream/DialogModal.vue'
import SelectInput from '@/Components/Forms/SelectInput.vue'
import DateInput from '@/Components/Forms/DateInput.vue'
import SaveButton from '@/Components/Button/Save.vue'
import { Table } from '@/Components/Datatables'
import { useToast } from 'vue-toastification'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { PencilAltIcon, TrashIcon } from '@heroicons/vue/solid'
import { FilterIcon } from '@heroicons/vue/outline'

export default defineComponent({
  components: { TenantLayout, Head, Link, DialogModal, SelectInput, DateInput, SaveButton, Table, PencilAltIcon, TrashIcon, FilterIcon },
  props: {
    overtimes: Object,
    users: Array,
    salaryRates: Object,
    filterDates: Object,
  },
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang })
    const toast = useToast()
    return { tm, toast }
  },
  data() {
    return {
      showModal: false,
      editingId: null,
      filters: { ...this.filterDates },
      form: this.$inertia.form(this.blank()),
    }
  },
  computed: {
    total() {
      return Math.round(Number(this.form.working || 0) * Number(this.form.rate || 0) * 100) / 100
    },
  },
  methods: {
    fillRate(staffId) {
      const rate = this.salaryRates[staffId]
      this.form.rate = rate || ''
    },
    blank() {
      return { date: new Date().toLocaleDateString('en-CA'), staff_id: null, working: '', rate: '' }
    },
    money(value) {
      return `$${Number(value || 0).toFixed(2)}`
    },
    fill(values) {
      Object.keys(this.blank()).forEach((key) => { this.form[key] = values[key] })
      this.form.clearErrors()
    },
    applyFilters() {
      const { start_date: start, end_date: end } = this.filters
      if (start && end && end < start) {
        this.toast.error(this.tm('End_date_before_start_date'))
        return
      }
      // Keep search, sort and page size; go back to page 1
      const params = new URLSearchParams(window.location.search)
      params.delete('page')
      Object.entries(this.filters).forEach(([key, value]) => {
        if (value) params.set(key, value)
        else params.delete(key)
      })
      this.visit(params)
    },
    resetFilters() {
      this.visit(new URLSearchParams())
    },
    visit(params) {
      const query = params.toString()
      this.$inertia.get(route('overtimes.index') + (query ? `?${query}` : ''), {}, {
        preserveScroll: true,
        preserveState: true,
        onSuccess: () => { this.filters = { ...this.filterDates } },
      })
    },
    openCreate() {
      this.editingId = null
      this.fill(this.blank())
      this.showModal = true
    },
    openEdit(overtime) {
      this.editingId = overtime.id
      this.fill(overtime)
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
    },
    submit() {
      if (this.form.processing) return
      const message = this.editingId ? 'Overtime_updated_successfully' : 'Overtime_created_successfully'
      const options = {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm(message))
          this.closeModal()
        },
      }
      if (this.editingId) {
        this.form.put(route('overtimes.update', this.editingId), options)
      } else {
        this.form.post(route('overtimes.store'), options)
      }
    },
    destroy(id) {
      this.$swal({
        title: this.tm('Are_you_sure_to_delete_this_overtime'),
        text: this.tm('You_wont_be_able_to_revert_this'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: this.tm('Yes_delete_it'),
        cancelButtonText: this.tm('Cancel'),
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.delete(route('overtimes.destroy', id), {
            preserveScroll: true,
            onSuccess: () => this.toast.success(this.tm('Overtime_deleted_successfully')),
          })
        }
      })
    },
  },
})
</script>
