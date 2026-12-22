<template>
  <div class="bg-white dark:bg-darker rounded-xl shadow-xs border border-slate-200 dark:border-slate-700 overflow-hidden mb-6">
    <div class="bg-gray-50/70 dark:bg-dark/60 px-4 sm:px-6">
      <nav class="flex space-x-4 sm:space-x-8 overflow-x-auto" role="tablist" aria-label="Settings tabs">
        <template v-for="tab in tabs" :key="tab.key">
          <Link
            v-if="can(['all', tab.permission])"
            :href="route(tab.route + '.index')"
            role="tab"
            :aria-selected="route().current(tab.route + '.*')"
            :class="[
              route().current(tab.route + '.*')
                ? 'border-primary text-primary font-bold'
                : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-200',
              'whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-colors cursor-pointer'
            ]"
          >
            {{ tm(tab.key) || tab.label }}
          </Link>
        </template>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/inertia-vue3'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'

const { tm } = useI18n({ inheritLocale: true, messages: lang })

const tabs = [
  { key: 'Payment_Setting', label: 'Payment Setting', route: 'settings.payment-settings', permission: 'setting:payment_setting:view' },
  { key: 'Currency', label: 'Currency', route: 'settings.currency', permission: 'setting:currency:view' },
  { key: 'Appointment_Setting', label: 'Appointment Setting', route: 'settings.appointment-settings', permission: 'setting:appointment_setting:view' },
  { key: 'Print_Setting', label: 'Print Setting', route: 'settings.print-settings', permission: 'setting:print_setting:view' },
]
</script>
