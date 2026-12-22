<template>
  <TenantLayout>
    <Head :title="tm('Appointment_Setting') || 'Appointment Setting'" />
    <div class="px-4 py-4">
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <Link :href="route('tenant.dashboard')" class="text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
              {{ tm('Home') || 'Home' }}
            </Link>
          </li>
          <li><span class="text-sm text-gray-400">/</span></li>
          <li><span class="text-sm font-medium text-gray-500">{{ tm('Settings') || 'Settings' }}</span></li>
          <li><span class="text-sm text-gray-400">/</span></li>
          <li><span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ tm('Appointment_Setting') || 'Appointment Setting' }}</span></li>
        </ol>
      </nav>

      <SettingTabs />

      <div class="bg-white rounded-md dark:bg-darker shadow-sm p-6">
        <form @submit.prevent="submit">
          <label class="block mb-2 text-sm font-bold text-gray-600 dark:text-gray-300">
            {{ tm('Set_time_alert_appointment') || 'Set time alert appointment' }}
          </label>
          <input
            v-model="form.alert_time"
            type="number"
            min="0"
            step="1"
            required
            class="w-full px-3 py-2 text-sm bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded focus:outline-none focus:border-[#4f6fc0]"
          />
          <p v-if="form.errors.alert_time" class="mt-1 text-sm text-red-600">{{ form.errors.alert_time }}</p>

          <div v-if="canSave" class="flex justify-end mt-4">
            <button
              type="submit"
              :disabled="form.processing"
              class="inline-flex items-center gap-2 px-4 py-2 rounded text-sm text-white bg-[#6d8bd6] hover:bg-[#4f6fc0] disabled:opacity-50"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
              {{ form.processing ? (tm('Saving') || 'Saving...') : (tm('Save') || 'Save') }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import SettingTabs from '@/Components/Tenant/SettingTabs.vue';
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { useToast } from 'vue-toastification'

export default defineComponent({
  name: 'AppointmentSettingIndex',
  components: {
    SettingTabs, TenantLayout, Head, Link },
  props: {
    alertTime: { type: [Number, String], default: 2 },
  },
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang })
    const toast = useToast()
    return { tm, toast }
  },
  data() {
    return {
      form: this.$inertia.form({
        alert_time: this.alertTime,
      }),
    }
  },
  computed: {
    canSave() {
      return typeof this.can === 'function' ? this.can(['all', 'setting:appointment_setting:create']) : true
    },
  },
  methods: {
    submit() {
      this.form.post(route('settings.appointment-settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm('Appointment_Setting_updated_successfully'))
        },
        onError: (errors) => {
          Object.values(errors || {}).flat().forEach((msg) => {
            if (typeof msg === 'string') this.toast.error(msg)
          })
        },
      })
    },
  },
})
</script>
