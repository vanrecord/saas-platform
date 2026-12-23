<template>
  <TenantLayout>
    <Head :title="tm('Salary')" />

    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li>
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900">{{ tm('Home') }}</Link>
          </li>
          <li><span class="ml-1 text-sm font-medium text-gray-500">/ {{ tm('HR_Payroll') }}</span></li>
          <li><span class="ml-1 text-sm font-medium text-gray-700">/ {{ tm('Salary') }}</span></li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">{{ tm('Salary') }}</h4>
          <button
            v-if="can(['all', 'payroll:salary:create'])"
            type="button"
            @click="openCreate"
            class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark rounded-md font-semibold text-xs text-white uppercase tracking-widest"
          >
            + {{ tm('New_Salary') }}
          </button>
        </div>

        <div class="p-4">
          <div class="mb-4 max-w-xs">
            <select-input :model-value="filters.staff_id" :options="users" :clearable="true" :label="tm('User')" :placeholder="tm('All_Users')"
              @update:model-value="filterStaff" />
          </div>
          <Table :resource="salaries">
            <template #cell(actions)="{ item: salary }">
              <row-actions :can-edit="can(['all', 'payroll:salary:edit'])" :can-delete="can(['all', 'payroll:salary:delete'])" @edit="openEdit(salary)" @delete="destroy(salary.id)" />
            </template>
            <template #cell(id)="{ item: salary }">{{ salary.id }}</template>
            <template #cell(staff_name)="{ item: salary }">
              <span class="text-sm text-gray-800 dark:text-gray-200">{{ salary.staff_name || '-' }}</span>
            </template>
            <template #cell(base)="{ item: salary }">{{ money(salary.base) }}</template>
            <template #cell(rate)="{ item: salary }">{{ money(salary.rate) }}</template>
          </Table>
        </div>
      </div>
    </div>

    <dialog-modal :show="showModal" max-width="2xl" @close="closeModal">
      <template #title>
        <span class="font-semibold text-gray-600">{{ editingId ? tm('Edit_Salary') : tm('New_Salary') }}</span>
      </template>
      <template #content>
        <form @submit.prevent="submit" class="space-y-5 text-left">
          <section class="rounded-lg border border-gray-200 p-4">
            <h5 class="mb-3 text-sm font-bold text-gray-700 dark:text-light">{{ tm('Staff_Information') }}</h5>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <select-input v-model="form.staff_id" :options="users" required="required" :label="tm('Staff')" placeholder="Select staff" />
                <div v-if="form.errors.staff_id" class="form-error">{{ form.errors.staff_id }}</div>
              </div>
              <div>
                <select-input v-model="form.approved_by" :options="users" :clearable="true" :label="tm('Approve_By')" placeholder="Select user" />
                <div v-if="form.errors.approved_by" class="form-error">{{ form.errors.approved_by }}</div>
              </div>
            </div>
          </section>

          <section class="rounded-lg border border-gray-200 p-4">
            <h5 class="mb-3 text-sm font-bold text-gray-700 dark:text-light">{{ tm('Pay_Details') }}</h5>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div v-for="field in payFields" :key="field.key">
                <label :for="`salary-${field.key}`" class="block font-medium text-sm pb-2 text-gray-700 dark:text-light">
                  {{ tm(field.label) }} <span class="text-danger">*</span>
                </label>
                <div class="relative">
                  <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-gray-400">$</span>
                  <input :id="`salary-${field.key}`" v-model="form[field.key]" type="number" min="0" step="0.01" required placeholder="0.00"
                    class="w-full rounded-md border border-gray-300 pl-7 focus:ring focus:ring-primary-100" />
                </div>
                <div v-if="form.errors[field.key]" class="form-error">{{ form.errors[field.key] }}</div>
              </div>
            </div>
          </section>

          <section class="rounded-lg border border-gray-200 p-4">
            <div class="mb-3 flex items-start justify-between gap-3">
              <div>
                <h5 class="text-sm font-bold text-gray-700 dark:text-light">{{ tm('Service_Doctor') }}</h5>
                <p class="text-xs text-gray-400">{{ tm('Service_Doctor_Hint') }}</p>
              </div>
              <button type="button" @click="addService" class="shrink-0 rounded-md bg-emerald-500 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-600">
                + {{ tm('Add_Service') }}
              </button>
            </div>

            <p v-if="!form.service_doctor.length" class="rounded-md border border-dashed border-gray-300 py-4 text-center text-sm text-gray-400">
              {{ tm('No_Services_Added') }}
            </p>

            <div v-for="(row, index) in form.service_doctor" :key="row.uid" class="mb-3 grid grid-cols-12 items-start gap-2">
              <div class="col-span-12 sm:col-span-6">
                <select-input v-model="row.service_id" :options="services" placeholder="Select service" />
                <div v-if="rowError(index, 'service_id')" class="form-error">{{ rowError(index, 'service_id') }}</div>
              </div>
              <div class="col-span-6 sm:col-span-3">
                <input v-model="row.amount" type="number" min="0" step="0.01" :max="row.type === 'percent' ? 100 : null" placeholder="0.00" :aria-label="tm('Amount')"
                  class="w-full rounded-md border border-gray-300 focus:ring focus:ring-primary-100" />
                <div v-if="rowError(index, 'amount')" class="form-error">{{ rowError(index, 'amount') }}</div>
              </div>
              <div class="col-span-4 sm:col-span-2">
                <select v-model="row.type" class="w-full rounded-md border border-gray-300 focus:ring focus:ring-primary-100">
                  <option value="percent">%</option>
                  <option value="fixed">$</option>
                </select>
              </div>
              <div class="col-span-2 sm:col-span-1 flex justify-end pt-2">
                <button type="button" :title="tm('Delete')" @click="removeService(index)">
                  <TrashIcon class="h-5 w-5 text-red-500" />
                </button>
              </div>
            </div>
          </section>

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
import RowActions from '@/Components/Tenant/RowActions.vue'
import { defineComponent } from 'vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import DialogModal from '@/Jetstream/DialogModal.vue'
import SelectInput from '@/Components/Forms/SelectInput.vue'
import SaveButton from '@/Components/Button/Save.vue'
import { Table } from '@/Components/Datatables'
import { useToast } from 'vue-toastification'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { TrashIcon } from '@heroicons/vue/solid'

let uid = 0

export default defineComponent({
  components: { RowActions, TenantLayout, Head, Link, DialogModal, SelectInput, SaveButton, Table, TrashIcon },
  props: {
    salaries: Object,
    users: Array,
    services: Array,
    filters: Object,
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
      payFields: [
        { key: 'base', label: 'Base_Salary' },
        { key: 'rate', label: 'Rate_Per_Hour' },
      ],
      form: this.$inertia.form(this.blank()),
    }
  },
  methods: {
    filterStaff(staffId) {
      if ((Number(staffId) || null) === (this.filters.staff_id || null)) return
      // Keep the search and sorting, and go back to the first page
      const url = new URL(window.location.href)
      url.searchParams.delete('page')
      if (staffId) {
        url.searchParams.set('staff_id', staffId)
      } else {
        url.searchParams.delete('staff_id')
      }
      this.$inertia.get(url.pathname + url.search, {}, { preserveScroll: true, preserveState: true })
    },
    blank() {
      return { staff_id: null, base: '', rate: '', approved_by: null, service_doctor: [] }
    },
    money(value) {
      return `$${Number(value || 0).toFixed(2)}`
    },
    newRow(row = {}) {
      return { uid: ++uid, service_id: row.service_id ?? null, amount: row.amount ?? '', type: row.type ?? 'percent' }
    },
    addService() {
      this.form.service_doctor.push(this.newRow())
    },
    removeService(index) {
      this.form.service_doctor.splice(index, 1)
      this.form.clearErrors()
    },
    rowError(index, field) {
      return this.form.errors[`service_doctor.${index}.${field}`]
    },
    fill(values) {
      Object.keys(this.blank()).forEach((key) => { this.form[key] = values[key] })
      this.form.clearErrors()
    },
    openCreate() {
      this.editingId = null
      this.fill(this.blank())
      this.showModal = true
    },
    openEdit(salary) {
      this.editingId = salary.id
      this.fill({ ...salary, service_doctor: (salary.service_doctor || []).map((row) => this.newRow(row)) })
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
    },
    submit() {
      if (this.form.processing) return
      const message = this.editingId ? 'Salary_updated_successfully' : 'Salary_created_successfully'
      // Drop untouched rows here too, so error positions match the rows on screen
      this.form.service_doctor = this.form.service_doctor.filter((row) => row.service_id || row.amount !== '')
      const options = {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm(message))
          this.closeModal()
        },
      }
      if (this.editingId) {
        this.form.put(route('salaries.update', this.editingId), options)
      } else {
        this.form.post(route('salaries.store'), options)
      }
    },
    destroy(id) {
      this.$swal({
        title: this.tm('Are_you_sure_to_delete_this_salary'),
        text: this.tm('You_wont_be_able_to_revert_this'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: this.tm('Yes_delete_it'),
        cancelButtonText: this.tm('Cancel'),
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.delete(route('salaries.destroy', id), {
            preserveScroll: true,
            onSuccess: () => this.toast.success(this.tm('Salary_deleted_successfully')),
          })
        }
      })
    },
  },
})
</script>
