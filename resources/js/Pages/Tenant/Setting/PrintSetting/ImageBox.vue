<template>
  <div>
    <p class="font-bold mb-1">{{ label }}</p>
    <div class="border border-gray-200 dark:border-gray-700 rounded p-4">
      <div class="h-52 border border-dashed border-gray-400 rounded flex items-center justify-center overflow-hidden">
        <a v-if="shown" :href="shown" target="_blank" rel="noopener" class="h-full w-full">
          <img :src="shown" :alt="label" class="h-full w-full object-contain" />
        </a>
        <span v-else class="text-gray-400">No image</span>
      </div>
    </div>
    <div v-if="editable" class="mt-1 flex gap-1">
      <button type="button" class="px-3 py-1 border border-red-300 rounded text-red-600 hover:bg-red-50" title="Remove" aria-label="Remove" @click="remove">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
      </button>
      <button type="button" class="px-3 py-1 rounded bg-primary text-white" @click="$refs.input.click()">Browse</button>
      <input ref="input" type="file" accept="image/png,image/jpeg,image/webp" class="hidden" @change="pick" />
    </div>
  </div>
</template>

<script>
import { defineComponent } from 'vue'

export default defineComponent({
  name: 'PrintImageBox',
  props: {
    label: { type: String, required: true },
    url: { type: String, default: null },
    file: { type: Object, default: null },
    removed: { type: Boolean, default: false },
    editable: { type: Boolean, default: false },
  },
  emits: ['update:file', 'update:removed'],
  data() {
    return { preview: null }
  },
  computed: {
    shown() {
      return this.preview || (this.removed ? null : this.url)
    },
  },
  watch: {
    file(file) {
      if (this.preview) URL.revokeObjectURL(this.preview)
      this.preview = file ? URL.createObjectURL(file) : null
    },
  },
  beforeUnmount() {
    if (this.preview) URL.revokeObjectURL(this.preview)
  },
  methods: {
    pick(event) {
      const file = event.target.files[0]
      event.target.value = ''
      if (!file) return
      this.$emit('update:file', file)
      this.$emit('update:removed', false)
    },
    remove() {
      this.$emit('update:file', null)
      this.$emit('update:removed', true)
    },
  },
})
</script>
