<template>
  <TenantLayout>
    <Head :title="tm('Deduction_Type')" />

    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li>
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900">{{ tm('Home') }}</Link>
          </li>
          <li><span class="ml-1 text-sm font-medium text-gray-500">/ {{ tm('HR_Payroll') }}</span></li>
          <li><span class="ml-1 text-sm font-medium text-gray-700">/ {{ tm('Deduction_Type') }}</span></li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">{{ tm('Deduction_Type') }}</h4>
          <button
            v-if="can(['all', 'payroll:deduction_type:create'])"
            type="button"
            @click="openCreate"
            class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark rounded-md font-semibold text-xs text-white uppercase tracking-widest"
          >
            + {{ tm('New_Deduction_Type') }}
          </button>
        </div>

        <div class="p-4">
          <Table :resource="deductionTypes">
            <template #cell(actions)="{ item: deductionType }">
              <div class="flex items-center gap-2">
                <button v-if="can(['all', 'payroll:deduction_type:edit'])" type="button" :title="tm('Edit')" @click="openEdit(deductionType)">
                  <PencilAltIcon class="h-4 w-4 text-indigo-500" />
                </button>
                <button v-if="can(['all', 'payroll:deduction_type:delete'])" type="button" :title="tm('Delete')" @click="destroy(deductionType.id)">
                  <TrashIcon class="h-4 w-4 text-red-500" />
                </button>
              </div>
            </template>
            <template #cell(id)="{ item: deductionType }">{{ deductionType.id }}</template>
            <template #cell(type)="{ item: deductionType }">{{ deductionType.type || '-' }}</template>
          </Table>
        </div>
      </div>
    </div>

    <dialog-modal :show="showModal" max-width="md" @close="closeModal">
      <template #title>
        <span class="font-semibold text-gray-600">{{ editingId ? tm('Edit_Deduction_Type') : tm('New_Deduction_Type') }}</span>
      </template>
      <template #content>
        <form @submit.prevent="submit" class="text-left">
          <TextInput v-model="form.type" :error="form.errors.type" required="required" :label="tm('Type')" />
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
import TextInput from '@/Components/Forms/TextInput.vue'
import SaveButton from '@/Components/Button/Save.vue'
import { Table } from '@/Components/Datatables'
import { useToast } from 'vue-toastification'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { PencilAltIcon, TrashIcon } from '@heroicons/vue/solid'

export default defineComponent({
  components: { TenantLayout, Head, Link, DialogModal, TextInput, SaveButton, Table, PencilAltIcon, TrashIcon },
  props: {
    deductionTypes: Object,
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
      return { type: '' }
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
    openEdit(deductionType) {
      this.editingId = deductionType.id
      this.fill({ type: deductionType.type || '' })
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
    },
    submit() {
      if (this.form.processing) return
      const message = this.editingId ? 'Deduction_type_updated_successfully' : 'Deduction_type_created_successfully'
      const options = {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm(message))
          this.closeModal()
        },
      }
      if (this.editingId) {
        this.form.put(route('deduction-types.update', this.editingId), options)
      } else {
        this.form.post(route('deduction-types.store'), options)
      }
    },
    destroy(id) {
      this.$swal({
        title: this.tm('Are_you_sure_to_delete_this_deduction_type'),
        text: this.tm('You_wont_be_able_to_revert_this'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: this.tm('Yes_delete_it'),
        cancelButtonText: this.tm('Cancel'),
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.delete(route('deduction-types.destroy', id), {
            preserveScroll: true,
            onSuccess: (page) => {
              if (page.props.errors?.delete) this.toast.error(this.tm('Deduction_type_in_use'))
              else this.toast.success(this.tm('Deduction_type_deleted_successfully'))
            },
          })
        }
      })
    },
  },
})
</script>
