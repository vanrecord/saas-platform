<template>
  <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="appointment-modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>

    <div class="flex min-h-screen items-center justify-center p-4 text-center sm:p-0">
      <div
        class="relative transform overflow-hidden rounded-2xl bg-white dark:bg-darker text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg border border-slate-200 dark:border-slate-700"
      >
        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-700 px-6 py-4 bg-slate-50/50 dark:bg-dark">
          <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-lg bg-blue-100 dark:bg-blue-900/30 text-[#0D63D6] flex items-center justify-center font-bold text-sm">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </span>
            <div>
              <h3 class="text-base font-bold text-[#152B45] dark:text-light" id="appointment-modal-title">
                {{ isEditing ? (tm('Edit_Appointment') || 'Edit Appointment') : (tm('Create_Appointment') || 'Create Appointment') }}
              </h3>
              <p class="text-xs text-slate-500 dark:text-slate-400">
                {{ isEditing ? 'Update appointment details' : 'Schedule a new appointment for this visit' }}
              </p>
            </div>
          </div>
          <button
            type="button"
            @click="close"
            class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 dark:hover:bg-gray-700 hover:text-slate-600 transition cursor-pointer"
          >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <!-- Form Body -->
        <form @submit.prevent="submit" class="p-6 space-y-4">
          <!-- Patient Select Box (Standalone mode when no receptionId and not hidden) -->
          <div v-if="!receptionId && !hidePatientSelect">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1" for="appointment-patient-input">
              {{ tm('Patient') || 'Patient' }} <span class="text-red-500">*</span>
            </label>
            <select
              id="appointment-patient-input"
              v-model="form.patient_id"
              required
              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-[#152B45] focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none dark:bg-slate-800 dark:border-slate-600 dark:text-white transition"
              :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-100': form.errors.patient_id }"
            >
              <option value="">-- {{ tm('Select_Patient') || 'Select Patient' }} --</option>
              <option v-for="p in patients" :key="p.id" :value="p.id">
                {{ `${p.firstname || ''} ${p.lastname || ''}`.trim() || p.full_name || `Patient #${p.id}` }}{{ p.id_number ? ` (#${p.id_number})` : '' }}
              </option>
            </select>
            <p v-if="form.errors.patient_id" class="mt-1 text-xs text-red-500">
              {{ form.errors.patient_id }}
            </p>
          </div>

          <!-- Doctor & Status Row -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Doctor Select Box -->
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1" for="appointment-doctor-input">
                {{ tm('Doctor') || 'Doctor' }} <span class="text-red-500">*</span>
              </label>
              <select
                id="appointment-doctor-input"
                v-model="form.doctor_id"
                required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-[#152B45] focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none dark:bg-slate-800 dark:border-slate-600 dark:text-white transition"
                :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-100': form.errors.doctor_id }"
              >
                <option value="">-- {{ tm('Select_Doctor') || 'Select Doctor' }} --</option>
                <option v-for="d in doctors" :key="d.id" :value="d.id">
                  {{ d.name }}
                </option>
              </select>
              <p v-if="form.errors.doctor_id" class="mt-1 text-xs text-red-500">
                {{ form.errors.doctor_id }}
              </p>
            </div>

            <!-- Status Select Box -->
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1" for="appointment-status-input">
                {{ tm('Status') || 'Status' }} <span class="text-red-500">*</span>
              </label>
              <select
                id="appointment-status-input"
                v-model.number="form.status"
                required
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-[#152B45] focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none dark:bg-slate-800 dark:border-slate-600 dark:text-white transition"
                :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-100': form.errors.status }"
              >
                <option v-for="(label, value) in statuses" :key="value" :value="Number(value)">
                  {{ label }}
                </option>
              </select>
              <p v-if="form.errors.status" class="mt-1 text-xs text-red-500">
                {{ form.errors.status }}
              </p>
            </div>
          </div>

          <!-- Title -->
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1" for="appointment-title-input">
              {{ tm('Title') || 'Title' }} <span class="text-red-500">*</span>
            </label>
            <input
              id="appointment-title-input"
              v-model="form.title"
              type="text"
              maxlength="255"
              required
              class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none dark:bg-slate-800 dark:border-slate-600 dark:text-white transition"
              :class="{ 'border-red-500 focus:border-red-500 focus:ring-red-100': form.errors.title }"
            />
            <p v-if="form.errors.title" class="mt-1 text-xs text-red-500">
              {{ form.errors.title }}
            </p>
          </div>

          <!-- Start Date & Duration Row -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Start Date (DateInput) -->
            <div>
              <DateInput
                v-model="form.start"
                required="required"
                :label="tm('Start') || 'Start'"
                :error="form.errors.start"
                placeholder="YYYY-MM-DD"
                class="w-full"
              />
            </div>

            <!-- Duration (Number) -->
            <div>
              <label class="block font-medium text-sm pb-2 text-gray-700 dark:text-light" for="appointment-duration-input">
                {{ tm('Duration') || 'Duration' }} (min)
              </label>
              <input
                id="appointment-duration-input"
                v-model.number="form.duration"
                type="number"
                min="0"
                step="1"
                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring focus:ring-primary-100 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-600"
                :class="{ 'border-red-500 ring-1 ring-red-500': form.errors.duration }"
              />
              <p v-if="form.errors.duration" class="mt-1 text-xs text-red-500">
                {{ form.errors.duration }}
              </p>
            </div>
          </div>

          <!-- Description (TextareaInput) -->
          <div>
            <TextareaInput
              v-model="form.description"
              :label="tm('Description') || 'Description'"
              :error="form.errors.description"
              :rows="3"
              :placeholder="tm('Enter_description') || 'Enter appointment notes or description...'"
            />
          </div>

          <!-- Modal Footer Actions -->
          <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100 dark:border-slate-700">
            <button
              type="button"
              @click="close"
              class="px-4 py-2 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 dark:bg-slate-700 dark:text-slate-300 dark:hover:bg-slate-600 rounded-lg transition cursor-pointer"
            >
              {{ tm('Cancel') || 'Cancel' }}
            </button>
            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center px-4 py-2 text-xs font-bold text-white bg-[#0D63D6] hover:bg-blue-700 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 disabled:opacity-50 transition cursor-pointer"
            >
              <svg v-if="form.processing" class="w-4 h-4 mr-1.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
              </svg>
              <span>{{ isEditing ? (tm('Update') || 'Update') : (tm('Save') || 'Save') }}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { defineComponent } from 'vue'
import { useForm } from '@inertiajs/inertia-vue3'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { useToast } from 'vue-toastification'
import DateInput from '@/Components/Forms/DateInput.vue'
import TextareaInput from '@/Components/Form/TextareaInput.vue'

export default defineComponent({
  name: 'AppointmentModal',
  components: {
    DateInput,
    TextareaInput,
  },
  props: {
    show: {
      type: Boolean,
      default: false,
    },
    receptionId: {
      type: [Number, String],
      default: null,
    },
    patients: {
      type: Array,
      default: () => [],
    },
    appointment: {
      type: Object,
      default: null,
    },
    doctors: {
      type: Array,
      default: () => [],
    },
    statuses: {
      type: Object,
      default: () => ({
        0: 'Requested',
        1: 'Scheduled',
        2: 'Completed',
        3: 'Canceled',
      }),
    },
    defaultDoctorId: {
      type: [Number, String],
      default: '',
    },
    fixedPatientId: {
      type: [Number, String],
      default: null,
    },
    fixedMedicalHistoryId: {
      type: [Number, String],
      default: null,
    },
    fixedReceptionId: {
      type: [Number, String],
      default: null,
    },
    hidePatientSelect: {
      type: Boolean,
      default: false,
    },
  },
  emits: ['close', 'saved'],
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
      form: useForm({
        id: null,
        patient_id: '',
        doctor_id: '',
        status: 0,
        title: '',
        start: '',
        duration: 10,
        description: '',
        medical_history_id: null,
        reception_id: null,
      }),
    }
  },
  computed: {
    isEditing() {
      return Boolean(this.appointment && (this.appointment.id || this.form.id))
    },
  },
  watch: {
    show(val) {
      if (val) {
        this.populateForm()
      } else {
        this.form.reset()
        this.form.clearErrors()
      }
    },
    appointment() {
      if (this.show) {
        this.populateForm()
      }
    },
  },
  methods: {
    populateForm() {
      this.form.clearErrors()
      if (this.appointment) {
        this.form.id = this.appointment.id || null
        this.form.patient_id = this.appointment.patient_id || ''
        this.form.doctor_id = this.appointment.doctor_id || ''
        this.form.status = this.appointment.status !== undefined && this.appointment.status !== null
          ? Number(this.appointment.status)
          : 0
        this.form.title = this.appointment.title || ''
        this.form.start = this.formatDateForInput(this.appointment.start)
        this.form.duration = this.appointment.duration !== null && this.appointment.duration !== undefined
          ? Number(this.appointment.duration)
          : ''
        this.form.description = this.appointment.description || ''
      } else {
        this.form.reset()
        this.form.id = null
        this.form.patient_id = this.fixedPatientId || ''
        this.form.doctor_id = this.defaultDoctorId || ''
        this.form.status = 0
        this.form.title = ''
        this.form.start = new Date().toISOString().split('T')[0]
        this.form.duration = 10
        this.form.description = ''
        this.form.medical_history_id = this.fixedMedicalHistoryId || null
        this.form.reception_id = this.fixedReceptionId || null
      }
    },
    formatDateForInput(val) {
      if (!val) return ''
      const str = String(val)
      if (str.includes('T')) {
        return str.split('T')[0]
      }
      if (str.includes(' ')) {
        return str.split(' ')[0]
      }
      return str
    },
    close() {
      this.$emit('close')
    },
    submit() {
      if (this.isEditing) {
        const updateUrl = this.receptionId
          ? route('tenant.visits.appointments.update', [this.receptionId, this.form.id])
          : route('appointments.update', this.form.id)

        this.form.put(updateUrl, {
          preserveScroll: true,
          onSuccess: () => {
            this.toast.success(this.tm('Appointment_updated_successfully') || 'Appointment updated successfully.')
            this.$emit('saved')
            this.close()
          },
          onError: (errors) => {
            const firstErr = Object.values(errors)[0]
            if (firstErr) {
              this.toast.error(firstErr)
            }
          },
        })
      } else {
        const storeUrl = this.receptionId
          ? route('tenant.visits.appointments.store', this.receptionId)
          : route('appointments.store')

        this.form.post(storeUrl, {
          preserveScroll: true,
          onSuccess: () => {
            this.toast.success(this.tm('Appointment_created_successfully') || 'Appointment created successfully.')
            this.$emit('saved')
            this.close()
          },
          onError: (errors) => {
            const firstErr = Object.values(errors)[0]
            if (firstErr) {
              this.toast.error(firstErr)
            }
          },
        })
      }
    },
  },
})
</script>
