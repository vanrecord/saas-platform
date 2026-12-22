<template>
  <TenantLayout>
    <Head :title="tm('Commission')" />

    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li>
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900">{{ tm('Home') }}</Link>
          </li>
          <li><span class="ml-1 text-sm font-medium text-gray-500">/ {{ tm('HR_Payroll') }}</span></li>
          <li><span class="ml-1 text-sm font-medium text-gray-700">/ {{ tm('Commission') }}</span></li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">{{ tm('Commission') }}</h4>
          <button
            v-if="can(['all', 'payroll:commission:create'])"
            type="button"
            @click="openCreate"
            class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark rounded-md font-semibold text-xs text-white uppercase tracking-widest"
          >
            + {{ tm('New_Commission') }}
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
          <Table :resource="commissions">
            <template #cell(actions)="{ item: commission }">
              <div class="flex items-center gap-2">
                <button v-if="can(['all', 'payroll:commission:edit'])" type="button" :title="tm('Edit')" @click="openEdit(commission)">
                  <PencilAltIcon class="h-4 w-4 text-indigo-500" />
                </button>
                <button v-if="can(['all', 'payroll:commission:delete'])" type="button" :title="tm('Delete')" @click="destroy(commission.id)">
                  <TrashIcon class="h-4 w-4 text-red-500" />
                </button>
              </div>
            </template>
            <template #cell(id)="{ item: commission }">{{ commission.id }}</template>
            <template #cell(date)="{ item: commission }">{{ commission.date || '-' }}</template>
            <template #cell(staff_name)="{ item: commission }">
              <span class="text-sm text-gray-800 dark:text-gray-200">{{ commission.staff_name || '-' }}</span>
            </template>
            <template #cell(amount)="{ item: commission }">{{ money(commission.amount) }}</template>
            <template #cell(amount_percent)="{ item: commission }">{{ commission.amount_percent || 0 }}%</template>
            <template #cell(description)="{ item: commission }">
              <span class="block max-w-xs truncate" :title="commission.description">{{ commission.description || '-' }}</span>
            </template>
          </Table>
        </div>
      </div>
    </div>

    <dialog-modal :show="showModal" max-width="2xl" @close="closeModal">
      <template #title>
        <span class="font-semibold text-gray-600">{{ editingId ? tm('Edit_Commission') : tm('New_Commission') }}</span>
      </template>
      <template #content>
        <form @submit.prevent="submit" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
          <DateInput v-model="form.date" :error="form.errors.date" required="required" :label="tm('Date')" />
          <div>
            <select-input v-model="form.staff_id" :options="users" required="required" :label="tm('Staff')" placeholder="Select staff" />
            <div v-if="form.errors.staff_id" class="form-error">{{ form.errors.staff_id }}</div>
          </div>
          <div>
            <label for="commission-amount" class="block font-medium text-sm pb-2 text-gray-700 dark:text-light">
              {{ tm('Amount') }} <span class="text-danger">*</span>
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-sm text-gray-400">$</span>
              <input id="commission-amount" v-model="form.amount" type="number" min="0" step="0.01" required
                class="w-full rounded-md border border-gray-300 pl-7 focus:ring focus:ring-primary-100" />
            </div>
            <div v-if="form.errors.amount" class="form-error">{{ form.errors.amount }}</div>
          </div>
          <div>
            <label for="commission-amount_percent" class="block font-medium text-sm pb-2 text-gray-700 dark:text-light">
              {{ tm('Amount_Percent') }} <span class="text-danger">*</span>
            </label>
            <div class="relative">
              <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-sm text-gray-400">%</span>
              <input id="commission-amount_percent" v-model="form.amount_percent" type="number" min="0" max="100" step="0.01" required
                class="w-full rounded-md border border-gray-300 pr-8 focus:ring focus:ring-primary-100" />
            </div>
            <div v-if="form.errors.amount_percent" class="form-error">{{ form.errors.amount_percent }}</div>
          </div>
          <div class="sm:col-span-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label v-for="option in options" :key="option.key"
              class="flex items-center gap-3 rounded-lg border px-4 py-3 cursor-pointer transition"
              :class="form[option.key] ? 'border-primary bg-blue-50' : 'border-gray-200 hover:bg-gray-50'">
              <input type="checkbox" v-model="form[option.key]" class="h-5 w-5 rounded border-gray-300 text-primary focus:ring-primary-100" />
              <span class="text-sm font-medium text-gray-700">{{ tm(option.label) }}</span>
            </label>
          </div>
          <TextareaInput v-model="form.description" :error="form.errors.description" :rows="4" class="w-full sm:col-span-2" :label="tm('Description')" />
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
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import SaveButton from '@/Components/Button/Save.vue'
import { Table } from '@/Components/Datatables'
import { useToast } from 'vue-toastification'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { PencilAltIcon, TrashIcon } from '@heroicons/vue/solid'
import { FilterIcon } from '@heroicons/vue/outline'

export default defineComponent({
  components: { TenantLayout, Head, Link, DialogModal, SelectInput, DateInput, TextareaInput, SaveButton, Table, PencilAltIcon, TrashIcon, FilterIcon },
  props: {
    commissions: Object,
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
      options: [
        { key: 'is_paid', label: 'Full_Paid' },
        { key: 'is_only_service', label: 'Is_Only_Service' },
        { key: 'is_service', label: 'By_Item' },
        { key: 'is_next', label: 'For_Next_Month' },
      ],
      filters: { ...this.filterDates },
      form: this.$inertia.form(this.blank()),
    }
  },
  methods: {
    blank() {
      return { date: new Date().toLocaleDateString('en-CA'), staff_id: null, amount: 0, amount_percent: 0, description: '', is_paid: false, is_only_service: false, is_service: false, is_next: false }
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
      this.$inertia.get(route('commissions.index') + (query ? `?${query}` : ''), {}, {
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
    openEdit(commission) {
      this.editingId = commission.id
      this.fill({ ...commission, description: commission.description || '' })
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
    },
    submit() {
      if (this.form.processing) return
      const message = this.editingId ? 'Commission_updated_successfully' : 'Commission_created_successfully'
      const options = {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm(message))
          this.closeModal()
        },
      }
      if (this.editingId) {
        this.form.put(route('commissions.update', this.editingId), options)
      } else {
        this.form.post(route('commissions.store'), options)
      }
    },
    destroy(id) {
      this.$swal({
        title: this.tm('Are_you_sure_to_delete_this_commission'),
        text: this.tm('You_wont_be_able_to_revert_this'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: this.tm('Yes_delete_it'),
        cancelButtonText: this.tm('Cancel'),
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.delete(route('commissions.destroy', id), {
            preserveScroll: true,
            onSuccess: () => this.toast.success(this.tm('Commission_deleted_successfully')),
          })
        }
      })
    },
  },
})
</script>
