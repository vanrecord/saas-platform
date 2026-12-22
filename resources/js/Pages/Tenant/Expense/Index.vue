<template>
  <TenantLayout>
    <Head :title="tm('Expense')" />

    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li>
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900">{{ tm('Home') }}</Link>
          </li>
          <li><span class="ml-1 text-sm font-medium text-gray-500">/ {{ tm('Transaction') }}</span></li>
          <li><span class="ml-1 text-sm font-medium text-gray-700">/ {{ tm('Expense') }}</span></li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">{{ tm('Expense') }}</h4>
          <button
            v-if="can(['all', 'accounting:expense:create'])"
            type="button"
            @click="openCreate"
            class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark rounded-md font-semibold text-xs text-white uppercase tracking-widest"
          >
            + {{ tm('New_Expense') }}
          </button>
        </div>

        <div class="p-4">
          <Table :resource="expenses">
            <template #cell(actions)="{ item: expense }">
              <div class="flex items-center gap-2">
                <button v-if="can(['all', 'accounting:expense:edit'])" type="button" :title="tm('Edit')" @click="openEdit(expense)">
                  <PencilAltIcon class="h-4 w-4 text-indigo-500" />
                </button>
                <button v-if="can(['all', 'accounting:expense:delete'])" type="button" :title="tm('Delete')" @click="destroy(expense.id)">
                  <TrashIcon class="h-4 w-4 text-red-500" />
                </button>
              </div>
            </template>
            <template #cell(note)="{ item: expense }">
              <span class="text-sm text-gray-800 dark:text-gray-200">{{ expense.note }}</span>
            </template>
            <template #cell(category)="{ item: expense }">
              {{ expense.category ? expense.category.name : '-' }}
            </template>
            <template #cell(amount)="{ item: expense }">
              {{ Number(expense.amount || 0).toFixed(2) }}
            </template>
          </Table>
        </div>
      </div>
    </div>

    <dialog-modal :show="showModal" max-width="2xl" @close="closeModal">
      <template #title>
        <span class="font-semibold text-gray-600">{{ editingId ? tm('Edit_Expense') : tm('New_Expense') }}</span>
      </template>

      <template #content>
        <form @submit.prevent="submit" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-left">
          <div>
            <select-input v-model="form.expense_category_id" :options="categories" required="required" :label="tm('Category')" placeholder="Select Category" />
            <div v-if="form.errors.expense_category_id" class="form-error">{{ form.errors.expense_category_id }}</div>
          </div>
          <div>
            <select-input v-model="form.payment_method_id" :options="methods" required="required" :label="tm('Method')" placeholder="Select Method" />
            <div v-if="form.errors.payment_method_id" class="form-error">{{ form.errors.payment_method_id }}</div>
          </div>
          <text-input v-model="form.amount" type="number" step="0.01" min="0.01" :error="form.errors.amount" required="required" class="w-full" :label="tm('Amount')" />
          <DateInput v-model="form.date" :error="form.errors.date" class="w-full" :label="tm('Date')" />
          <div>
            <select-input v-model="form.paid_by" :options="payees" :clearable="true" :label="tm('Payee')" placeholder="Select Payee" />
            <div v-if="form.errors.paid_by" class="form-error">{{ form.errors.paid_by }}</div>
          </div>
          <text-input v-model="form.reference" :error="form.errors.reference" class="w-full" label="Ref #" />
          <TextareaInput v-model="form.note" :error="form.errors.note" required="required" :rows="3" class="w-full sm:col-span-2" :label="tm('Note')" />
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
import TextInput from '@/Components/Form/TextInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'
import DateInput from '@/Components/Forms/DateInput.vue'
import SelectInput from '@/Components/Forms/SelectInput.vue'
import SaveButton from '@/Components/Button/Save.vue'
import { Table } from '@/Components/Datatables'
import { useToast } from 'vue-toastification'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { PencilAltIcon, TrashIcon } from '@heroicons/vue/solid'

export default defineComponent({
  components: { TenantLayout, Head, Link, DialogModal, TextInput, TextareaInput, DateInput, SelectInput, SaveButton, Table, PencilAltIcon, TrashIcon },
  props: {
    expenses: Object,
    categories: Array,
    methods: Array,
    payees: Array,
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
      form: this.$inertia.form(this.blank()),
    }
  },
  methods: {
    blank() {
      return {
        expense_category_id: null,
        payment_method_id: null,
        amount: '',
        date: new Date().toLocaleDateString('en-CA'),
        note: '',
        paid_by: null,
        reference: '',
      }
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
    openEdit(expense) {
      this.editingId = expense.id
      this.fill({ ...expense, date: expense.date ? expense.date.substring(0, 10) : '' })
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
    },
    submit() {
      if (this.form.processing) return
      const message = this.editingId ? 'Expense_updated_successfully' : 'Expense_created_successfully'
      const options = {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm(message))
          this.closeModal()
        },
      }
      if (this.editingId) {
        this.form.put(route('expenses.update', this.editingId), options)
      } else {
        this.form.post(route('expenses.store'), options)
      }
    },
    destroy(id) {
      this.$swal({
        title: this.tm('Are_you_sure_to_delete_this_expense'),
        text: this.tm('You_wont_be_able_to_revert_this'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: this.tm('Yes_delete_it'),
        cancelButtonText: this.tm('Cancel'),
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.delete(route('expenses.destroy', id), {
            preserveScroll: true,
            onSuccess: () => this.toast.success(this.tm('Expense_deleted_successfully')),
          })
        }
      })
    },
  },
})
</script>
