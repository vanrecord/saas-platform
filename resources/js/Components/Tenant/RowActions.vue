<template>
  <jet-dropdown v-if="canView || canEdit || canDelete || printUrl" :align="align" width="auto">
    <template #trigger>
      <button type="button" :aria-label="tm('Action')" class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
        <DotsHorizontalIcon class="h-5 w-5 text-blue-500" />
      </button>
    </template>
    <template #content>
      <transition name="fade">
        <div class="dropdown-rich-trigger-content dropdown-content-right dropdown-content-fit">
          <div class="flex items-center gap-1 whitespace-nowrap rounded-md px-2 border dark:border-transparent dark:shadow-dark bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 p-1 radius-3">
            <div v-if="canView" class="hover:bg-blue-100 hover:text-blue-500 dark:hover:text-gray-200 dark:hover:bg-blue-500 dark:hover:bg-opacity-75 cursor-pointer text-sm rounded">
              <button type="button" class="flex items-center h-8 px-2" @click="$emit('view')">
                <EyeIcon class="h-4 w-4 text-blue-500 mr-1" />{{ tm('View') }}
              </button>
            </div>
            <div v-if="canEdit" class="hover:bg-indigo-100 hover:text-indigo-500 dark:hover:text-gray-200 dark:hover:bg-indigo-500 dark:hover:bg-opacity-75 cursor-pointer text-sm rounded">
              <button type="button" class="flex items-center h-8 px-2" @click="$emit('edit')">
                <PencilAltIcon class="h-4 w-4 text-indigo-500 mr-1" />{{ tm('Edit') }}
              </button>
            </div>
            <div v-if="canDelete" class="hover:bg-red-100 hover:text-red-500 dark:hover:text-gray-200 dark:hover:bg-red-500 dark:hover:bg-opacity-75 cursor-pointer text-sm rounded">
              <button type="button" class="flex items-center h-8 px-2" @click="$emit('delete')">
                <TrashIcon class="h-4 w-4 text-red-500 mr-1" />{{ tm('Delete') }}
              </button>
            </div>
            <div v-if="printUrl" class="hover:bg-blue-100 hover:text-blue-500 dark:hover:text-gray-200 dark:hover:bg-blue-500 dark:hover:bg-opacity-75 cursor-pointer text-sm rounded">
              <component :is="printSameTab ? 'Link' : 'a'" :href="printUrl" :target="printSameTab ? undefined : '_blank'" class="flex items-center h-8 px-2">
                <PrinterIcon class="h-4 w-4 text-blue-500 mr-1" />{{ tm('Print') }}
              </component>
            </div>
          </div>
        </div>
      </transition>
    </template>
  </jet-dropdown>
</template>

<script>
import { defineComponent } from 'vue'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import { DotsHorizontalIcon, EyeIcon, PencilAltIcon, PrinterIcon, TrashIcon } from '@heroicons/vue/solid'
import { Link } from '@inertiajs/inertia-vue3'
import JetDropdown from '@/Jetstream/Dropdown.vue'

export default defineComponent({
  components: { Link, JetDropdown, DotsHorizontalIcon, EyeIcon, PencilAltIcon, PrinterIcon, TrashIcon },
  props: {
    canView: Boolean,
    canEdit: Boolean,
    canDelete: Boolean,
    printUrl: { type: String, default: null },
    printSameTab: Boolean,
    align: { type: String, default: 'left' },
  },
  emits: ['view', 'edit', 'delete'],
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang })
    return { tm }
  },
})
</script>
