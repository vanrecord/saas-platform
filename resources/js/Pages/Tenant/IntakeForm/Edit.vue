<template>
  <TenantLayout :title="'Medical Intake Form'">
    <Head title="Medical Intake Form" />

    <div class="max-w-7xl mx-auto space-y-6">
      <!-- Page Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-400 uppercase tracking-wider">
            <Link :href="route('tenant.visit.create')" class="hover:text-[#0D63D6] transition-colors">
              Register
            </Link>
            <span>/</span>
            <span class="text-[#0D63D6]">Intake Form</span>
          </div>
          <h1 class="text-2xl sm:text-3xl font-extrabold text-[#152B45] tracking-tight mt-1">
            Medical Intake Form
          </h1>
          <p class="text-xs sm:text-sm text-slate-500 mt-1">
            Record the patient's clinical history, habits, and examination findings for this visit.
          </p>
        </div>

        <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-[#DCE3EC] shadow-xs flex-shrink-0">
          <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
          <span class="text-[11px] font-bold text-slate-600">
            Reception #{{ reception.reception_number }}
          </span>
        </div>
      </div>

      <form @submit.prevent="submit" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Left Column -->
        <div class="lg:col-span-8 space-y-6">
          <!-- Patient & Reception Information -->
          <div class="bg-white rounded-xl border border-[#DCE3EC] p-5 sm:p-6 shadow-xs">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
              <div class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
                  1
                </span>
                <h2 class="text-base font-bold text-[#152B45]">Patient Information</h2>
              </div>
              <span class="px-2 py-0.5 rounded-md bg-blue-100 text-[#0D63D6] text-[10px] font-black tracking-wider uppercase">
                {{ reception.patient?.patient_number || 'Patient' }}
              </span>
            </div>

            <div class="mt-5 flex flex-col sm:flex-row sm:items-center gap-4">
              <div class="w-14 h-14 rounded-full bg-[#0D63D6] text-white flex items-center justify-center font-extrabold text-lg flex-shrink-0 shadow-xs">
                {{ patientInitials }}
              </div>
              <div class="min-w-0">
                <h3 class="text-lg font-extrabold text-[#152B45] truncate">
                  {{ reception.patient?.full_name || 'Unknown Patient' }}
                </h3>
                <div class="flex items-center gap-3 flex-wrap mt-1 text-xs text-slate-500">
                  <span v-if="reception.patient?.gender" class="capitalize">👤 {{ reception.patient.gender }}</span>
                  <span v-if="reception.patient?.age">🎂 {{ reception.patient.age }} yrs</span>
                  <span v-else-if="reception.patient?.dob">🎂 {{ reception.patient.dob }}</span>
                  <span v-if="reception.patient?.phone">📞 {{ reception.patient.phone }}</span>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5 pt-5 border-t border-slate-100">
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Date of Birth</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5">{{ reception.patient?.dob || '—' }}</span>
              </div>
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Email</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5 truncate">{{ reception.patient?.email || '—' }}</span>
              </div>
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Phone</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5">{{ reception.patient?.phone || '—' }}</span>
              </div>
              <div class="sm:col-span-3">
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Address</span>
                <span class="block text-xs sm:text-sm font-medium text-slate-600 mt-0.5">{{ reception.patient?.address || '—' }}</span>
              </div>
            </div>
          </div>

          <div class="bg-white rounded-xl border border-[#DCE3EC] p-5 sm:p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
              <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
                2
              </span>
              <h2 class="text-base font-bold text-[#152B45]">Reception & Invoice Information</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5 text-xs">
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Reception No.</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5">{{ reception.reception_number }}</span>
              </div>
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Reception Date</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5">{{ reception.reception_date || '—' }}</span>
              </div>
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Visit Type</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5">{{ reception.visit_type || '—' }}</span>
              </div>
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Doctor</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5">{{ reception.doctor_name || 'Not assigned' }}</span>
              </div>
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Invoice</span>
                <span class="block text-xs sm:text-sm font-bold text-[#0D63D6] mt-0.5">{{ reception.invoice?.invoice_number || '—' }}</span>
              </div>
              <div>
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Status</span>
                <span class="inline-flex items-center gap-1.5 mt-1 px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wide">
                  {{ reception.status || 'registered' }}
                </span>
              </div>
              <div v-if="reception.chief_complaint" class="sm:col-span-3">
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Registration Chief Complaint</span>
                <span class="block text-xs sm:text-sm font-medium text-slate-600 mt-0.5">{{ reception.chief_complaint }}</span>
              </div>
            </div>
          </div>

          <!-- Intake Form Fields -->
          <div class="bg-white rounded-xl border border-[#DCE3EC] p-5 sm:p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
              <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
                3
              </span>
              <h2 class="text-base font-bold text-[#152B45]">Clinical Intake</h2>
            </div>

            <div class="space-y-5 mt-5">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                  Chief Complaint
                </label>
                <input
                  v-model="form.chief_complaint"
                  type="text"
                  maxlength="255"
                  placeholder="e.g. Pain on lower right molar for 3 days"
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                />
                <p v-if="error('chief_complaint')" class="text-[11px] text-red-600 mt-1">{{ error('chief_complaint') }}</p>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Description / Present Illness</label>
                  <textarea
                    v-model="form.description"
                    rows="4"
                    placeholder="Describe the current symptoms, onset, duration, and progression..."
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                  ></textarea>
                  <p v-if="error('description')" class="text-[11px] text-red-600 mt-1">{{ error('description') }}</p>
                </div>

                <div>
                  <label class="block text-xs font-bold text-slate-700 mb-1.5">Diagnosis</label>
                  <textarea
                    v-model="form.diagnosis"
                    rows="4"
                    placeholder="Record the clinical diagnosis or provisional diagnosis..."
                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                  ></textarea>
                  <p v-if="error('diagnosis')" class="text-[11px] text-red-600 mt-1">{{ error('diagnosis') }}</p>
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Past Medical History</label>
                <textarea
                  v-model="form.past_medical_history"
                  rows="3"
                  placeholder="Previous illnesses, surgeries, chronic conditions, current medications..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                ></textarea>
                <p v-if="error('past_medical_history')" class="text-[11px] text-red-600 mt-1">{{ error('past_medical_history') }}</p>
              </div>
            </div>
          </div>

          <!-- Habits & Lifestyle -->
          <div class="bg-white rounded-xl border border-[#DCE3EC] p-5 sm:p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
              <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
                4
              </span>
              <h2 class="text-base font-bold text-[#152B45]">Habits & Lifestyle</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Smoking</label>
                <div class="flex flex-wrap gap-2">
                  <label v-for="option in smokingOptions" :key="option.value" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer hover:bg-slate-50 transition">
                    <input v-model="form.habit.smoking" type="radio" :value="option.value" class="w-3.5 h-3.5 text-[#0D63D6] focus:ring-[#0D63D6]" />
                    {{ option.label }}
                  </label>
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-2">Alcohol Use</label>
                <div class="flex flex-wrap gap-2">
                  <label v-for="option in alcoholOptions" :key="option.value" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold text-slate-600 cursor-pointer hover:bg-slate-50 transition">
                    <input v-model="form.habit.alcohol" type="radio" :value="option.value" class="w-3.5 h-3.5 text-[#0D63D6] focus:ring-[#0D63D6]" />
                    {{ option.label }}
                  </label>
                </div>
              </div>

              <div>
                <label class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-lg border border-slate-200 bg-slate-50/50 cursor-pointer select-none">
                  <input v-model="form.habit.betel_nut" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#0D63D6] focus:ring-[#0D63D6]" />
                  <span class="text-xs font-bold text-slate-700">Betel nut use</span>
                </label>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Exercise Frequency</label>
                <select
                  v-model="form.habit.exercise"
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                >
                  <option value="never">Never</option>
                  <option value="occasionally">Occasionally</option>
                  <option value="regularly">Regularly</option>
                  <option value="daily">Daily</option>
                </select>
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Diet Notes</label>
                <input
                  v-model="form.habit.diet"
                  type="text"
                  placeholder="e.g. Vegetarian, low sugar, high sodium..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                />
              </div>

              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Allergies</label>
                <input
                  v-model="form.habit.allergies"
                  type="text"
                  placeholder="e.g. Penicillin, latex, anesthesia..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                />
              </div>

              <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Additional Habit Notes</label>
                <textarea
                  v-model="form.habit.notes"
                  rows="2"
                  placeholder="Any other relevant lifestyle or habit information..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                ></textarea>
              </div>
            </div>
          </div>

          <!-- Physical Examination -->
          <div class="bg-white rounded-xl border border-[#DCE3EC] p-5 sm:p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
              <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
                5
              </span>
              <h2 class="text-base font-bold text-[#152B45]">Physical Examination</h2>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-5">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Blood Pressure</label>
                <input v-model="form.examination.blood_pressure" type="text" placeholder="e.g. 120/80" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Heart Rate</label>
                <input v-model="form.examination.heart_rate" type="text" placeholder="bpm" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Respiratory Rate</label>
                <input v-model="form.examination.respiratory_rate" type="text" placeholder="breaths/min" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Temperature</label>
                <input v-model="form.examination.temperature" type="text" placeholder="°C" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Weight</label>
                <input v-model="form.examination.weight" type="text" placeholder="kg" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white" />
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Height</label>
                <input v-model="form.examination.height" type="text" placeholder="cm" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white" />
              </div>
            </div>

            <div class="space-y-4 mt-5">
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Physical Findings</label>
                <textarea
                  v-model="form.examination.findings"
                  rows="4"
                  placeholder="Intraoral examination, dentition, gums, lesions, and other physical findings..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                ></textarea>
              </div>
              <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Examination Notes</label>
                <textarea
                  v-model="form.examination.notes"
                  rows="2"
                  placeholder="Additional examination notes or recommendations..."
                  class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-xs sm:text-sm text-[#152B45] placeholder-slate-400 focus:border-[#0D63D6] focus:ring-2 focus:ring-blue-100 focus:outline-none transition bg-white"
                ></textarea>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column: Summary & Actions -->
        <div class="lg:col-span-4 space-y-4 lg:sticky lg:top-6">
          <div class="bg-white rounded-xl border border-[#DCE3EC] p-5 sm:p-6 shadow-xs">
            <div class="flex items-center gap-2.5 pb-4 border-b border-slate-100">
              <span class="w-6 h-6 rounded-full bg-[#0D63D6] text-white flex items-center justify-center text-xs font-bold flex-shrink-0 shadow-xs">
                6
              </span>
              <h2 class="text-base font-bold text-[#152B45]">Save Intake Form</h2>
            </div>

            <div class="divide-y divide-slate-100 text-xs py-2">
              <div class="py-2.5">
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Patient</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5 truncate">{{ reception.patient?.full_name || '—' }}</span>
              </div>
              <div class="py-2.5">
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Reception</span>
                <span class="block text-xs sm:text-sm font-bold text-[#152B45] mt-0.5">#{{ reception.reception_number }}</span>
              </div>
              <div class="py-2.5">
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Invoice</span>
                <span class="block text-xs sm:text-sm font-bold text-[#0D63D6] mt-0.5">{{ reception.invoice?.invoice_number || '—' }}</span>
              </div>
              <div class="py-2.5">
                <span class="block text-[11px] text-slate-400 uppercase font-semibold">Record Status</span>
                <span class="inline-flex items-center gap-1.5 mt-1 px-2 py-0.5 rounded-md bg-blue-50 text-[#0D63D6] text-[10px] font-black uppercase tracking-wide">
                  {{ intakeForm.id ? 'Editing existing form' : 'New intake form' }}
                </span>
              </div>
            </div>

            <div class="pt-4 space-y-2.5">
              <button
                type="submit"
                :disabled="form.processing"
                class="w-full py-2.5 px-4 rounded-lg bg-[#0D63D6] hover:bg-[#094bb5] disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold text-xs sm:text-sm transition-all shadow-xs flex items-center justify-center gap-1.5"
              >
                <svg v-if="form.processing" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>{{ form.processing ? 'Saving Intake Form...' : 'Save Intake Form' }}</span>
              </button>

              <Link
                :href="route('invoices.edit', reception.invoice.id)"
                class="w-full py-2 px-4 rounded-lg border border-[#DCE3EC] bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs transition flex items-center justify-center"
              >
                Cancel
              </Link>
            </div>
          </div>

          <div class="bg-[#FFFBEB]/70 rounded-xl border border-[#FEF3C7] p-4 text-[11px] leading-relaxed text-slate-600 shadow-xs flex items-start gap-2.5">
            <span class="text-base select-none">💡</span>
            <div>
              <span class="font-bold text-[#152B45]">After saving:</span>
              you will be redirected to the Edit Invoice screen for invoice
              <span class="font-bold text-[#0D63D6]">{{ reception.invoice?.invoice_number || '—' }}</span>.
              This intake form is linked to reception #{{ reception.reception_number }} and will not create another reception or invoice.
            </div>
          </div>
        </div>
      </form>
    </div>
  </TenantLayout>
</template>

<script setup>
import { computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/inertia-vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'

const props = defineProps({
  reception: {
    type: Object,
    required: true,
  },
  intakeForm: {
    type: Object,
    required: true,
  },
})

const form = useForm({
  chief_complaint: props.intakeForm.chief_complaint || '',
  description: props.intakeForm.description || '',
  diagnosis: props.intakeForm.diagnosis || '',
  past_medical_history: props.intakeForm.past_medical_history || '',
  habit: {
    smoking: props.intakeForm.habit?.smoking || 'never',
    alcohol: props.intakeForm.habit?.alcohol || 'never',
    betel_nut: Boolean(props.intakeForm.habit?.betel_nut),
    exercise: props.intakeForm.habit?.exercise || 'never',
    diet: props.intakeForm.habit?.diet || '',
    allergies: props.intakeForm.habit?.allergies || '',
    notes: props.intakeForm.habit?.notes || '',
  },
  examination: {
    blood_pressure: props.intakeForm.examination?.blood_pressure || '',
    heart_rate: props.intakeForm.examination?.heart_rate || '',
    respiratory_rate: props.intakeForm.examination?.respiratory_rate || '',
    temperature: props.intakeForm.examination?.temperature || '',
    weight: props.intakeForm.examination?.weight || '',
    height: props.intakeForm.examination?.height || '',
    findings: props.intakeForm.examination?.findings || '',
    notes: props.intakeForm.examination?.notes || '',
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

const patientInitials = computed(() => {
  const name = props.reception?.patient?.full_name || ''
  if (!name) return 'P'

  const parts = name.trim().split(/\s+/)
  if (parts.length >= 2) {
    return (parts[0][0] + parts[1][0]).toUpperCase()
  }

  return name.slice(0, 2).toUpperCase()
})

function error(key) {
  return form.errors[key] || ''
}

function submit() {
  form.put(route('tenant.intake-forms.update', props.reception.id), {
    preserveScroll: true,
  })
}
</script>
