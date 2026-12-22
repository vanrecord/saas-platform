<template>
  <TenantLayout>
    <Head :title="tm('Currency') || 'Currency'" />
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
          <li><span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ tm('Currency') || 'Currency' }}</span></li>
        </ol>
      </nav>

      <SettingTabs />

      <div class="bg-white rounded-md dark:bg-darker shadow-sm p-6">
        <h4 class="text-lg text-gray-600 dark:text-light pb-3 mb-5 border-b border-gray-200 dark:border-gray-700">
          {{ tm('Config_Currency') || 'Config currency' }}
        </h4>

        <form class="flex flex-wrap items-start justify-between gap-4" @submit.prevent="submit">
          <div class="flex-1 min-w-[280px] max-w-4xl">
            <div class="flex items-stretch">
              <span class="inline-flex items-center px-3 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 text-sm border border-r-0 border-gray-200 dark:border-gray-600 rounded-l">1$ =</span>
              <input
                v-model="form.exchange_rate"
                type="number"
                min="1"
                step="any"
                required
                class="flex-1 min-w-0 px-3 py-2 text-sm bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-100 border border-gray-300 dark:border-gray-600 focus:outline-none focus:border-[#4f6fc0]"
              />
              <span class="inline-flex items-center px-3 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-200 text-sm border border-l-0 border-gray-200 dark:border-gray-600 rounded-r">៛</span>
            </div>
            <p v-if="form.errors.exchange_rate" class="mt-1 text-sm text-red-600">{{ form.errors.exchange_rate }}</p>
          </div>

          <button
            v-if="canEdit"
            type="submit"
            :disabled="form.processing"
            class="inline-flex items-center gap-2 px-4 py-2 rounded text-sm text-white bg-[#6d8bd6] hover:bg-[#4f6fc0] disabled:opacity-50"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
            {{ form.processing ? (tm('Saving') || 'Saving...') : (tm('Save') || 'Save') }}
          </button>
        </form>
      </div>
    </div>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue';
import { Head, Link } from '@inertiajs/inertia-vue3';
import TenantLayout from '@/Layouts/TenantLayout.vue';
import SettingTabs from '@/Components/Tenant/SettingTabs.vue';
import { useI18n } from 'vue-i18n';
import { lang } from '@/Lang';
import { useToast } from 'vue-toastification';

export default defineComponent({
  name: 'CurrencySettingIndex',
  components: {
    SettingTabs, TenantLayout, Head, Link },
  props: {
    exchangeRate: { type: [Number, String], default: 4000 },
  },
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang });
    const toast = useToast();
    return { tm, toast };
  },
  data() {
    return {
      form: this.$inertia.form({
        exchange_rate: this.exchangeRate,
      }),
    };
  },
  computed: {
    canEdit() {
      return typeof this.can === 'function' ? this.can(['all', 'setting:currency:edit']) : true;
    },
  },
  methods: {
    submit() {
      this.form.post(route('settings.currency.update'), {
        preserveScroll: true,
        onSuccess: () => {
          this.toast.success(this.tm('Saved_Successfully') || 'Currency updated successfully.');
        },
      });
    },
  },
});
</script>
