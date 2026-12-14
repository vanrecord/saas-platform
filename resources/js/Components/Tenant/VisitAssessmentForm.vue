<template>
  <form @submit.prevent="submit" class="space-y-6">
    <!-- Assessment fields -->
    <div class="bg-white dark:bg-darker rounded-xl border border-[#DCE3EC] dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 dark:border-slate-700">
          <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
            1
          </span>
          <h2 class="text-base font-bold text-[#152B45] dark:text-white">Assessment</h2>
        </div>

        <div class="space-y-5 mt-5">
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
              Chief Complaint
            </label>
            <input
              v-model="form.chief_complaint"
              type="text"
              maxlength="255"
              placeholder="e.g. Pain on lower right molar for 3 days"
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            />
            <p v-if="error('chief_complaint')" class="text-[11px] text-red-600 mt-1">{{ error('chief_complaint') }}</p>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
              Medical Alert
            </label>
            <textarea
              v-model="form.medical_alert"
              rows="3"
              placeholder="e.g. Penicillin allergy, hypertension, diabetes..."
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            ></textarea>
            <p v-if="error('medical_alert')" class="text-[11px] text-red-600 mt-1">{{ error('medical_alert') }}</p>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">
              Diagnosis
            </label>
            <textarea
              v-model="form.diagnosis"
              rows="6"
              placeholder="Record the clinical diagnosis or provisional diagnosis..."
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            ></textarea>
            <p v-if="error('diagnosis')" class="text-[11px] text-red-600 mt-1">{{ error('diagnosis') }}</p>
          </div>
        </div>
      </div>

    <div class="flex justify-end pt-2">
      <button
        type="submit"
        :disabled="form.processing"
        class="w-full sm:w-auto py-2.5 px-6 rounded-lg bg-[#0D63D6] hover:bg-[#094bb5] disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold text-xs sm:text-sm transition-all shadow-xs flex items-center justify-center gap-1.5"
      >
        <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>{{ form.processing ? 'Saving Assessment...' : 'Save Assessment' }}</span>
      </button>
    </div>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/inertia-vue3'

const props = defineProps({
  reception: {
    type: Object,
    required: true,
  },
  intakeForm: {
    type: Object,
    default: null,
  },
})

const emit = defineEmits(['saved'])

const form = useForm({
  chief_complaint: props.reception.chief_complaint || '',
  medical_alert: props.reception.medical_alert || '',
  diagnosis: props.reception.diagnosis || '',
})

function error(key) {
  return form.errors[key] || ''
}

function submit() {
  form
    .transform((data) => ({ ...data, redirect_to: 'assessment' }))
    .put(route('tenant.intake-forms.update', props.reception.id), {
      preserveScroll: true,
      onSuccess: () => emit('saved'),
    })
}
</script>
