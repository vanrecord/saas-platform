<template>
  <TenantLayout>
    <Head :title="tm('Payroll')" />

    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li>
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900">{{ tm('Home') }}</Link>
          </li>
          <li><span class="ml-1 text-sm font-medium text-gray-500">/ {{ tm('HR_Payroll') }}</span></li>
          <li><span class="ml-1 text-sm font-medium text-gray-700">/ {{ tm('Payroll') }}</span></li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">{{ tm('Payroll') }}</h4>
          <button
            v-if="can(['all', 'payroll:payroll:create'])"
            type="button"
            @click="openCreate"
            class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark rounded-md font-semibold text-xs text-white uppercase tracking-widest"
          >
            + {{ tm('New_Payroll') }}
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
          <Table :resource="payrolls">
            <template #cell(actions)="{ item: payroll }">
              <div class="flex items-center gap-2">
                <button v-if="can(['all', 'payroll:payroll:edit'])" type="button" :title="tm('Edit')" @click="openEdit(payroll)">
                  <PencilAltIcon class="h-4 w-4 text-indigo-500" />
                </button>
                <button v-if="can(['all', 'payroll:payroll:delete'])" type="button" :title="tm('Delete')" @click="destroy(payroll.id)">
                  <TrashIcon class="h-4 w-4 text-red-500" />
                </button>
                <a
                  v-if="can(['all', 'payroll:payroll:view'])"
                  :href="route('payrolls.print', payroll.id)"
                  target="_blank"
                  class="p-1 text-slate-600 hover:text-slate-800 rounded hover:bg-slate-100 transition"
                  :title="tm('Print')"
                >
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" />
                  </svg>
                </a>
              </div>
            </template>
            <template #cell(staff_name)="{ item: payroll }">
              <span class="text-sm text-gray-800 dark:text-gray-200">{{ payroll.staff_name || '-' }}</span>
            </template>
            <template #cell(hours_worked)="{ item: payroll }">{{ payroll.hours_worked }}</template>
            <template #cell(start_date)="{ item: payroll }">{{ payroll.start_date || '-' }}</template>
            <template #cell(end_date)="{ item: payroll }">{{ payroll.end_date || '-' }}</template>
          </Table>
        </div>
      </div>
    </div>

    <dialog-modal :show="showModal" max-width="2xl" @close="closeModal">
      <template #title>
        <span class="font-semibold text-gray-600">{{ editingId ? tm('Edit_Payroll') : tm('New_Payroll') }}</span>
      </template>
      <template #content>
        <form @submit.prevent="submit" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
          <div class="sm:col-span-2">
            <select-input v-model="form.staff_id" :options="users" required="required" :label="tm('User')" placeholder="Select user" />
            <div v-if="form.errors.staff_id" class="form-error">{{ form.errors.staff_id }}</div>
          </div>
          <DateInput v-model="form.start_date" :error="form.errors.start_date" required="required" :label="tm('Start_Date')" />
          <DateInput v-model="form.end_date" :error="form.errors.end_date" required="required" :label="tm('End_Date')" />
          <div class="sm:col-span-2">
            <label for="payroll-hours" class="block font-medium text-sm pb-2 text-gray-700 dark:text-light">
              {{ tm('Working_Hours') }} <span class="text-danger">*</span>
            </label>
            <input id="payroll-hours" v-model="form.hours_worked" type="number" min="0" step="0.01" required placeholder="0"
              class="w-full rounded-md border border-gray-300 focus:ring focus:ring-primary-100" />
            <div v-if="form.errors.hours_worked" class="form-error">{{ form.errors.hours_worked }}</div>
          </div>
          <label v-if="editingId" class="sm:col-span-2 flex items-center gap-3 rounded-lg border border-gray-200 px-4 py-3 cursor-pointer">
            <input type="checkbox" v-model="form.recalculate" class="h-5 w-5 rounded border-gray-300 text-primary" />
            <span class="text-sm text-gray-700">{{ tm('Recalculate_Pay') }}</span>
          </label>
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
    payrolls: Object,
    users: Array,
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
  methods: {
    blank() {
      const now = new Date()
      const day = (month, date) => new Date(now.getFullYear(), month, date).toLocaleDateString('en-CA')
      return { staff_id: null, start_date: day(now.getMonth(), 1), end_date: day(now.getMonth() + 1, 0), hours_worked: '', recalculate: false }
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
      this.$inertia.get(route('payrolls.index') + (query ? `?${query}` : ''), {}, {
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
    openEdit(payroll) {
      this.editingId = payroll.id
      this.fill({ ...payroll, recalculate: false })
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
    },
    submit() {
      if (this.form.processing) return
      const message = this.editingId ? 'Payroll_updated_successfully' : 'Payroll_created_successfully'
      const options = {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm(message))
          this.closeModal()
        },
      }
      if (this.editingId) {
        this.form.put(route('payrolls.update', this.editingId), options)
      } else {
        this.form.post(route('payrolls.store'), options)
      }
    },
    destroy(id) {
      this.$swal({
        title: this.tm('Are_you_sure_to_delete_this_payroll'),
        text: this.tm('You_wont_be_able_to_revert_this'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: this.tm('Yes_delete_it'),
        cancelButtonText: this.tm('Cancel'),
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.delete(route('payrolls.destroy', id), {
            preserveScroll: true,
            onSuccess: () => this.toast.success(this.tm('Payroll_deleted_successfully')),
          })
        }
      })
    },
  },
})
</script>
