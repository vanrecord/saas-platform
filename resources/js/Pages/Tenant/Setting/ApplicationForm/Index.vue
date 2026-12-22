<template>
  <TenantLayout>
    <Head :title="tm('Application_Form') || 'Application Form'" />
    <div class="px-4 py-4">
      <div class="bg-white rounded-md shadow-sm mt-4">
        <div class="p-5">
          <h4 class="text-xl text-gray-500 pb-4 border-b border-gray-200">
            {{ tm('Application_Form') || 'Application Form' }}
          </h4>
        </div>
        <div class="px-4 pb-6 overflow-x-auto">
          <table class="min-w-full text-sm text-left text-gray-600">
            <thead class="border-b-2 border-gray-200">
              <tr class="font-bold">
                <th class="py-3 px-4 w-16">#</th>
                <th class="py-3 px-4">Title KH</th>
                <th class="py-3 px-4">Title EN</th>
                <th class="py-3 px-4 text-center w-40">{{ tm('Action') || 'Action' }}</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="f in forms" :key="f.key" class="border-b border-gray-100 hover:bg-gray-50">
                <td class="py-3 px-4">{{ f.no }}</td>
                <td class="py-3 px-4">{{ f.title_kh }}</td>
                <td class="py-3 px-4">{{ f.title_en }}</td>
                <td class="py-3 px-4 text-center">
                  <a
                    :href="route('settings.application-forms.print', { formType: f.key })"
                    target="_blank"
                    class="inline-flex items-center justify-center w-8 h-7 rounded bg-[#6d8bd6] hover:bg-[#4f6fc0] text-white"
                    :title="tm('Print') || 'Print'"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" />
                    </svg>
                  </a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { Head } from '@inertiajs/inertia-vue3'

export default defineComponent({
  components: { TenantLayout, Head },
  props: {
    forms: Array,
  },
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang })
    return { tm }
  },
})
</script>
