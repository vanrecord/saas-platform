<template>
  <TenantLayout>
    <Head title="Print Setting" />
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
          <li><span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ tm('Print_Setting') || 'Print Setting' }}</span></li>
        </ol>
      </nav>

      <SettingTabs />
      <form class="text-sm text-gray-600 dark:text-gray-300 space-y-4" @submit.prevent="submit">
        <div class="bg-white dark:bg-darker rounded-md shadow-sm p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">
          <div class="space-y-6">
            <section v-for="group in [groups.invoice, groups.prescription]" :key="group.field">
              <h4 class="title">{{ group.title }}</h4>
              <label v-for="[value, label] in group.options" :key="value" class="option">
                <input v-model="form[group.field]" type="radio" :value="value" /> {{ label }}
              </label>
            </section>
          </div>

          <section>
            <h4 class="title">Page Layout Setting</h4>
            <div class="space-y-4">
              <label class="row"><span>Layout</span>
                <select v-model="form.layout" class="field">
                  <option value="portrait">Portrait</option>
                  <option value="landscape">Landscape</option>
                </select>
              </label>
              <label class="row"><span>Paper Size</span>
                <select v-model="form.paper_size" class="field">
                  <option value="A4">A4</option>
                  <option value="A5">A5</option>
                </select>
              </label>
              <div class="row"><span>Invoice</span>
                <div class="flex flex-wrap gap-8">
                  <label class="option"><input v-model="form.invoice_two_side" type="checkbox" true-value="1" false-value="0" /> Two side</label>
                  <label class="option"><input v-model="form.invoice_paid_on_date" type="checkbox" true-value="1" false-value="0" /> Paid on date</label>
                </div>
              </div>
              <div class="row"><span>Prescription</span>
                <label class="option"><input v-model="form.prescription_two_side" type="checkbox" true-value="1" false-value="0" /> Two side</label>
              </div>
              <label class="row"><span>Show Patient Name in Bold</span>
                <input v-model="form.patient_name_bold" type="checkbox" true-value="1" false-value="0" />
              </label>
              <label class="row"><span>Show Patient ID in Bold</span>
                <input v-model="form.patient_id_bold" type="checkbox" true-value="1" false-value="0" />
              </label>
              <div class="row"><span>Show time on print invoice</span>
                <div class="flex gap-6">
                  <label class="option"><input v-model="form.invoice_show_time" type="radio" value="1" /> Yes</label>
                  <label class="option"><input v-model="form.invoice_show_time" type="radio" value="0" /> No</label>
                </div>
              </div>
            </div>
          </section>

          <section v-for="group in [groups.header, groups.footer]" :key="group.field" class="border-t border-gray-100 dark:border-gray-700 pt-4">
            <h4 class="title">{{ group.title }}</h4>
            <label v-for="[value, label] in group.options" :key="value" class="option">
              <input v-model="form[group.field]" type="radio" :value="value" /> {{ label }}
            </label>
          </section>

          <section class="border-t border-gray-100 dark:border-gray-700 pt-4">
            <h4 class="title">Prescription Header</h4>
            <label class="block font-bold mb-1">Input header :</label>
            <input v-model="form.prescription_header" type="text" maxlength="255" class="field w-full" />
          </section>
        </div>

        </div>

        <div class="bg-white dark:bg-darker rounded-md shadow-sm p-6">
          <h4 class="title">Patient Card</h4>
          <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4 items-start">
            <ImageBox v-for="[key, label] in cards" :key="key" :label="label" :url="images[key]" :editable="canSave"
              v-model:file="form[key]" v-model:removed="form['remove_' + key]" />
            <div class="xl:col-span-2 flex items-center gap-3">
              <span class="font-bold">Text Color</span>
              <input v-model="form.card_text_color" type="text" maxlength="7" class="field flex-1" />
              <input v-model="form.card_text_color" type="color" class="h-9 w-10" aria-label="Pick text color" />
            </div>
          </div>
        </div>

        <div class="bg-white dark:bg-darker rounded-md shadow-sm p-6">
          <h4 class="title">Upload Header | Footer</h4>
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <ImageBox v-for="[key, label] in banners" :key="key" :label="label" :url="images[key]" :editable="canSave"
              v-model:file="form[key]" v-model:removed="form['remove_' + key]" />
          </div>
        </div>

        <div class="bg-white dark:bg-darker rounded-md shadow-sm p-6">
          <h4 class="title">Margin Form</h4>
          <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] border-collapse">
              <tbody>
                <tr v-for="[row, label] in marginRows" :key="row">
                  <th scope="row" class="w-44 border border-gray-300 dark:border-gray-600 px-2 text-left font-bold">{{ label }}</th>
                  <td class="border border-gray-300 dark:border-gray-600 p-2">
                    <div class="grid grid-cols-4 gap-4">
                      <label v-for="(_, side) in form.margins[row]" :key="side" class="flex items-center gap-2">
                        <span class="w-20 text-right font-bold">{{ sideLabels[side] }}</span>
                        <input v-model="form.margins[row][side]" type="number" min="0" max="500" step="any"
                          class="field w-full min-w-0" :aria-label="`${label} ${sideLabels[side]}`" />
                      </label>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div v-if="canSave" class="flex justify-end">
          <button type="submit" :disabled="form.processing" class="px-5 py-2 rounded bg-primary text-white font-semibold disabled:opacity-50">
            Save
          </button>
        </div>
      </form>
    </div>
  </TenantLayout>
</template>

<script>
import { defineComponent } from 'vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import TenantLayout from '@/Layouts/TenantLayout.vue'
import SettingTabs from '@/Components/Tenant/SettingTabs.vue'
import ImageBox from './ImageBox.vue'
import { useToast } from 'vue-toastification'

const numbered = (name, last) => Array.from({ length: last + 1 }, (_, i) => [String(i), i ? `${name} ${i}` : name])

export default defineComponent({
  name: 'PrintSettingIndex',
  components: { TenantLayout, SettingTabs, Head, Link, ImageBox },
  props: {
    settings: { type: Object, required: true },
    images: { type: Object, required: true },
    margins: { type: Object, required: true },
  },
  setup() {
    const { tm } = useI18n({ inheritLocale: true, messages: lang })
    return { tm, toast: useToast() }
  },
  data() {
    const cards = [['card_front', 'Front Card'], ['card_back', 'Back Card']]
    const banners = [['header_image', 'Header Print'], ['footer_image', 'Footer Print']]
    const uploads = {}
    for (const [key] of [...cards, ...banners]) {
      uploads[key] = null
      uploads['remove_' + key] = false
    }

    return {
      cards,
      banners,
      sideLabels: { top: 'Top', bottom: 'Bottom', left: 'Left', right: 'Right', bottom_qr: 'Bottom QR' },
      marginRows: [
        ['prescription', 'Margin Prescription'], ['invoice', 'Margin Invoice'],
        ['application_form', 'Margin Application Form'], ['appointment', 'Margin Appointment'],
        ['quote', 'Margin Quote'], ['cash_deposit', 'Margin Cash Deposit'],
        ['stock', 'Margin Stock'], ['payroll', 'Margin Payroll'], ['report', 'Margin Report'],
        ['history_payments', 'History Payments'], ['receipt_payments', 'Receipt Payments'],
      ],
      form: this.$inertia.form({ ...this.settings, ...uploads, margins: JSON.parse(JSON.stringify(this.margins)) }),
      groups: {
        invoice: { title: 'Invoice Template Setting', field: 'invoice_template', options: numbered('Invoice Template', 7) },
        prescription: { title: 'Prescription Template Setting', field: 'prescription_template', options: numbered('Prescription Template', 1) },
        header: { title: 'Header Template Setting', field: 'header_template', options: [['default', 'Header Template'], ['address', 'Header With Address']] },
        footer: { title: 'Footer Print User', field: 'footer_user', options: [['show', 'Show'], ['hide', 'Hide']] },
      },
    }
  },
  computed: {
    canSave() {
      return this.can(['all', 'setting:print_setting:create'])
    },
  },
  methods: {
    submit() {
      this.form.post(route('settings.print-settings.update'), {
        preserveScroll: true,
        onSuccess: () => {
          for (const [key] of [...this.cards, ...this.banners]) {
            this.form[key] = null
            this.form['remove_' + key] = false
          }
          this.toast.success('Print setting updated successfully.')
        },
        onError: (errors) => Object.values(errors || {}).flat().forEach((msg) => this.toast.error(msg)),
      })
    },
  },
})
</script>

<style scoped>
.title { font-size: 1rem; font-weight: 700; text-decoration: underline; padding-bottom: .75rem; margin-bottom: .5rem; border-bottom: 1px solid #f3f4f6; }
.option { display: flex; align-items: center; gap: .5rem; padding: .2rem 0; font-weight: 600; }
.row { display: grid; grid-template-columns: 12rem 1fr; align-items: center; gap: 1rem; }
.row > span { text-align: right; font-weight: 700; }
.field { border: 1px solid #d1d5db; border-radius: .25rem; font-size: .875rem; background-color: transparent; }
input[type='radio'], input[type='checkbox'] { color: #0088c2; }
</style>
