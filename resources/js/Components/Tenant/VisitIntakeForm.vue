<template>
  <form @submit.prevent="submit" class="space-y-6">
    <!-- Clinical Intake -->
      <div class="bg-white dark:bg-darker rounded-xl border border-[#DCE3EC] dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 dark:border-slate-700">
          <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
            1
          </span>
          <h2 class="text-base font-bold text-[#152B45] dark:text-white">Clinical Intake</h2>
        </div>

        <div class="space-y-5 mt-5">
          

          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Description / Present Illness</label>
              <textarea
                v-model="form.description"
                rows="3"
                placeholder="Describe the current symptoms, onset, duration, and progression..."
                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
              ></textarea>
              <p v-if="error('description')" class="text-[11px] text-red-600 mt-1">{{ error('description') }}</p>
            </div>
            <div>
              <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Past Medical History</label>
              <textarea
                v-model="form.past_medical_history"
                rows="3"
                placeholder="Previous illnesses, surgeries, chronic conditions, current medications..."
                class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
              ></textarea>
              <p v-if="error('past_medical_history')" class="text-[11px] text-red-600 mt-1">{{ error('past_medical_history') }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Habits & Lifestyle -->
      <div class="bg-white dark:bg-darker rounded-xl border border-[#DCE3EC] dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 dark:border-slate-700">
          <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
            2
          </span>
          <h2 class="text-base font-bold text-[#152B45] dark:text-white">Habits &amp; Lifestyle</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5">
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">Smoking</label>
            <div class="flex flex-wrap gap-2">
              <label v-for="option in smokingOptions" :key="option.value" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-600 text-xs font-semibold text-slate-600 dark:text-slate-300 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                <input v-model="form.habit.smoking" type="radio" :value="option.value" class="w-3.5 h-3.5 text-[#0D63D6] focus:ring-[#0D63D6]" />
                {{ option.label }}
              </label>
            </div>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2">Alcohol Use</label>
            <div class="flex flex-wrap gap-2">
              <label v-for="option in alcoholOptions" :key="option.value" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-600 text-xs font-semibold text-slate-600 dark:text-slate-300 cursor-pointer hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                <input v-model="form.habit.alcohol" type="radio" :value="option.value" class="w-3.5 h-3.5 text-[#0D63D6] focus:ring-[#0D63D6]" />
                {{ option.label }}
              </label>
            </div>
          </div>

          <div>
            <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg border border-slate-200 dark:border-slate-600 bg-slate-50/50 dark:bg-slate-800/40 cursor-pointer select-none">
              <input v-model="form.habit.betel_nut" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#0D63D6] focus:ring-[#0D63D6]" />
              <span class="text-xs font-bold text-slate-700 dark:text-slate-300">Betel nut use</span>
            </label>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Exercise Frequency</label>
            <select
              v-model="form.habit.exercise"
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            >
              <option value="never">Never</option>
              <option value="occasionally">Occasionally</option>
              <option value="regularly">Regularly</option>
              <option value="daily">Daily</option>
            </select>
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Diet Notes</label>
            <input
              v-model="form.habit.diet"
              type="text"
              placeholder="e.g. Vegetarian, low sugar, high sodium..."
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            />
          </div>

          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Allergies</label>
            <input
              v-model="form.habit.allergies"
              type="text"
              placeholder="e.g. Penicillin, latex, anesthesia..."
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            />
          </div>

          <div class="sm:col-span-2">
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Additional Habit Notes</label>
            <textarea
              v-model="form.habit.notes"
              rows="2"
              placeholder="Any other relevant lifestyle or habit information..."
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            ></textarea>
          </div>
        </div>
      </div>

      <!-- Physical Examination -->
      <div class="bg-white dark:bg-darker rounded-xl border border-[#DCE3EC] dark:border-slate-700 p-5 sm:p-6 shadow-xs">
        <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100 dark:border-slate-700">
          <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
            3
          </span>
          <h2 class="text-base font-bold text-[#152B45] dark:text-white">Physical Examination</h2>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-5">
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Blood Pressure</label>
            <input v-model="form.examination.blood_pressure" type="text" placeholder="e.g. 120/80" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Heart Rate</label>
            <input v-model="form.examination.heart_rate" type="text" placeholder="bpm" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Respiratory Rate</label>
            <input v-model="form.examination.respiratory_rate" type="text" placeholder="breaths/min" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Temperature</label>
            <input v-model="form.examination.temperature" type="text" placeholder="°C" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Weight</label>
            <input v-model="form.examination.weight" type="text" placeholder="kg" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white" />
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Height</label>
            <input v-model="form.examination.height" type="text" placeholder="cm" class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white" />
          </div>
        </div>

        <div class="space-y-4 mt-5">
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Physical Findings</label>
            <textarea
              v-model="form.examination.findings"
              rows="4"
              placeholder="Intraoral examination, dentition, gums, lesions, and other physical findings..."
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            ></textarea>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1.5">Examination Notes</label>
            <textarea
              v-model="form.examination.notes"
              rows="2"
              placeholder="Additional examination notes or recommendations..."
              class="w-full rounded-lg border border-slate-300 dark:border-slate-600 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] dark:text-white placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 dark:bg-slate-800 focus:outline-none transition bg-white"
            ></textarea>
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
        <span>{{ form.processing ? 'Saving Intake Form...' : 'Save Intake Form' }}</span>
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

const intake = props.intakeForm || {}

const form = useForm({
  chief_complaint: props.reception.chief_complaint || '',
  description: intake.description || '',
  diagnosis: props.reception.diagnosis || '',
  past_medical_history: intake.past_medical_history || '',
  habit: {
    smoking: intake.habit?.smoking || 'never',
    alcohol: intake.habit?.alcohol || 'never',
    betel_nut: Boolean(intake.habit?.betel_nut),
    exercise: intake.habit?.exercise || 'never',
    diet: intake.habit?.diet || '',
    allergies: intake.habit?.allergies || '',
    notes: intake.habit?.notes || '',
  },
  examination: {
    blood_pressure: intake.examination?.blood_pressure || '',
    heart_rate: intake.examination?.heart_rate || '',
    respiratory_rate: intake.examination?.respiratory_rate || '',
    temperature: intake.examination?.temperature || '',
    weight: intake.examination?.weight || '',
    height: intake.examination?.height || '',
    findings: intake.examination?.findings || '',
    notes: intake.examination?.notes || '',
  },
})

const smokingOptions = [
  { value: 'never', label: 'Never' },
  { value: 'former', label: 'Former' },
  { value: 'current', label: 'Current' },
]

const alcoholOptions = [
  { value: 'never', label: 'Never' },
  { value: 'occasional', label: 'Occasional' },
  { value: 'regular', label: 'Regular' },
]

function error(key) {
  return form.errors[key] || ''
}

function submit() {
  form
    .transform((data) => ({ ...data, redirect_to: 'visit' }))
    .put(route('tenant.intake-forms.update', props.reception.id), {
      preserveScroll: true,
      onSuccess: () => emit('saved'),
    })
}
</script>
