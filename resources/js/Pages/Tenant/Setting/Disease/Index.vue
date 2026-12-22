<template>
  <TenantLayout>
    <Head :title="tm('Diseases')" />
    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <Link :href="route('tenant.dashboard')" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
              {{ tm('Home') }}
            </Link>
          </li>
          <li>
            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-400">/ {{ tm('Settings') }}</span>
          </li>
          <li>
            <span class="ml-1 text-sm font-medium text-gray-700 md:ml-2 dark:text-gray-400">/ {{ tm('Diseases') }}</span>
          </li>
        </ol>
      </nav>

      <div class="bg-white rounded-md dark:bg-darker shadow-sm">
        <div class="flex items-center justify-between p-4 border-b dark:border-primary">
          <h4 class="text-lg font-semibold text-gray-500 dark:text-light">
            {{ tm('Diseases') }}
          </h4>
          <button
            v-if="can(['all', 'setting:disease:create'])"
            type="button"
            @click="openCreate"
            class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-1 transition"
          >
            + {{ tm('Create_Disease') }}
          </button>
        </div>

        <div class="p-4">
          <Table :resource="diseases">
            <template #cell(id)="{ index: key }">
              {{ ++key }}
            </template>
            <template #cell(name_en)="{ item: disease }">
              <span class="font-semibold text-gray-800 dark:text-gray-200">{{ disease.name_en }}</span>
            </template>
            <template #cell(name_kh)="{ item: disease }">
              <span class="text-sm text-slate-600 dark:text-slate-300">{{ disease.name_kh || '-' }}</span>
            </template>
            <template #cell(status)="{ item: disease }">
              <span
                v-if="disease.status"
                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-emerald-100 text-emerald-800 dark:bg-emerald-900/30 dark:text-emerald-300"
              >
                {{ tm('Active') }}
              </span>
              <span
                v-else
                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300"
              >
                {{ tm('Inactive') }}
              </span>
            </template>
            <template #cell(created_at)="{ item: disease }">
              <span class="text-xs text-slate-500">
                {{ disease.created_at ? disease.created_at.substring(0, 10) : '-' }}
              </span>
            </template>
            <template #cell(actions)="{ item: disease }">
              <jet-dropdown align="right" width="48">
                <template #trigger>
                  <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                    <DotsHorizontalIcon class="h-5 w-5 text-blue-500 text-right" />
                  </button>
                </template>
                <template #content>
                  <transition name="fade">
                    <div class="dropdown-rich-trigger-content dropdown-content-right dropdown-content-fit">
                      <div class="flex justify-between items-center px-2 border dark:border-transparent dark:shadow-dark bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 p-1 radius-3">
                        <div
                          v-if="can(['all', 'setting:disease:create'])"
                          class="hover:bg-indigo-100 hover:text-indigo-500 dark:hover:text-gray-200 dark:hover:bg-indigo-500 dark:hover:bg-opacity-75 cursor-pointer text-sm px-2 radius-3"
                          @click="openEdit(disease)"
                        >
                          <div class="flex items-center h-6">
                            <PencilAltIcon class="h-4 w-4 text-indigo-500 text-right mr-1" />{{ tm('Edit') }}
                          </div>
                        </div>
                        <div
                          v-if="can(['all', 'setting:disease:delete'])"
                          class="hover:bg-red-100 hover:text-red-500 dark:hover:text-gray-200 dark:hover:bg-red-500 dark:hover:bg-opacity-75 cursor-pointer text-sm px-2 radius-3"
                        >
                          <div class="flex items-center h-6" @click="destroy(route('settings.diseases.destroy', disease.id))">
                            <TrashIcon class="h-4 w-4 text-red-500 text-right mr-1" />{{ tm('Delete') }}
                          </div>
                        </div>
                      </div>
                    </div>
                  </transition>
                </template>
              </jet-dropdown>
            </template>
          </Table>
        </div>
      </div>
    </div>

    <!-- Create / Edit popup -->
    <dialog-modal :show="showModal" max-width="lg" @close="closeModal">
      <template #title>
        <span class="font-semibold text-gray-600">
          {{ editingId ? tm('Edit_Disease') : tm('Create_Disease') }}
        </span>
      </template>

      <template #content>
        <form @submit.prevent="submit">
          <text-input
            v-model="form.name_en"
            :error="form.errors.name_en"
            required="required"
            class="pb-4 w-full"
            :label="tm('Disease_Name_En')"
            placeholder="Enter name (English)"
          />
          <text-input
            v-model="form.name_kh"
            :error="form.errors.name_kh"
            class="pb-4 w-full"
            :label="tm('Disease_Name_Kh')"
            placeholder="Enter name (Khmer)"
          />
          <switch-input
            v-model="form.status"
            :value="form.status"
            :error="form.errors.status"
            :label="tm('Active')"
            :active="tm('Active')"
            :inactive="tm('Inactive')"
            class="pb-2 w-full"
          />
          <button type="submit" class="hidden"></button>
        </form>
      </template>

      <template #footer>
        <button
          type="button"
          @click="closeModal"
          class="mr-2 inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 focus:outline-none transition"
        >
          {{ tm('Cancel') }}
        </button>
        <save-button :loading="form.processing" @submit="submit">
          {{ tm('Save') }}
        </save-button>
      </template>
    </dialog-modal>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import JetDropdown from '@/Jetstream/Dropdown.vue'
import DialogModal from '@/Jetstream/DialogModal.vue'
import TextInput from '@/Components/Form/TextInput.vue'
import SwitchInput from '@/Components/Form/SwitchInput.vue'
import SaveButton from '@/Components/Button/Save.vue'
import { Table } from '@/Components/Datatables'
import { useToast } from 'vue-toastification'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { DotsHorizontalIcon, PencilAltIcon, TrashIcon } from '@heroicons/vue/solid'

export default defineComponent({
  props: {
    diseases: Object,
  },
  components: {
    TenantLayout,
    Head,
    Link,
    JetDropdown,
    DialogModal,
    TextInput,
    SwitchInput,
    SaveButton,
    Table,
    DotsHorizontalIcon,
    PencilAltIcon,
    TrashIcon,
  },
  setup() {
    const { tm } = useI18n({
      inheritLocale: true,
      messages: lang,
    })
    const toast = useToast()
    return { tm, toast }
  },
  data() {
    return {
      showModal: false,
      editingId: null,
      form: this.$inertia.form({
        name_en: '',
        name_kh: '',
        status: true,
      }),
    }
  },
  methods: {
    openCreate() {
      this.editingId = null
      this.form.clearErrors()
      this.form.name_en = ''
      this.form.name_kh = ''
      this.form.status = true
      this.showModal = true
    },
    openEdit(disease) {
      this.editingId = disease.id
      this.form.clearErrors()
      this.form.name_en = disease.name_en || ''
      this.form.name_kh = disease.name_kh || ''
      this.form.status = Boolean(disease.status)
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
      this.editingId = null
      this.form.clearErrors()
    },
    submit() {
      if (this.form.processing) return
      const options = {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(
            this.tm(this.editingId ? 'Disease_updated_successfully' : 'Disease_created_successfully')
          )
          this.closeModal()
        },
        onError: (errors) => {
          if (errors) {
            Object.values(errors).flat().forEach((msg) => {
              if (typeof msg === 'string') {
                this.toast.error(msg)
              }
            })
          }
        },
      }
      if (this.editingId) {
        this.form.put(route('settings.diseases.update', this.editingId), options)
      } else {
        this.form.post(route('settings.diseases.store'), options)
      }
    },
    destroy(url) {
      this.$swal({
        title: this.tm('Are_you_sure_to_delete_this_disease'),
        text: this.tm('You_wont_be_able_to_revert_this'),
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: this.tm('Yes_delete_it'),
        cancelButtonText: this.tm('Cancel'),
      }).then((result) => {
        if (result.isConfirmed) {
          this.$inertia.delete(url, {
            preserveScroll: true,
            onSuccess: () => {
              this.toast.success(this.tm('Disease_deleted_successfully'))
            },
            onError: (errors) => {
              this.toast.error(errors?.message || 'Failed to delete disease.')
            },
          })
        }
      })
    },
  },
})
</script>
