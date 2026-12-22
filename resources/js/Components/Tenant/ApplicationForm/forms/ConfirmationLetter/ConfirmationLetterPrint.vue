<template>
  <div class="af-sheet">
    <PrintHeader :clinic="clinic" />
    <TitleBlock :kh="titles.kh" :en="'CONFIRMATION LETTER'" />
    <div class="af-body en">
      <p>Date: <span class="dot w-40">{{ d.letter_date }}</span></p>
      <p class="mt-6"><b>To Whom It May Concern</b>:</p>
      <p class="indent">This letter is writing to confirm that <span class="dot w-64 center"><b>{{ d.patient_name }}</b></span></p>
      <p>had <span class="dot w-3/5">{{ d.condition }}</span> on <span class="dot w-40">{{ d.condition_date }}</span></p>
      <p>and he/she came to our dental clinic on <span class="dot w-40">{{ d.visit_date }}</span> to treat his/her teeth got injured,</p>
      <p>in which <span class="dot w-4/5">{{ d.details }}</span></p>
      <p>Therefore, according to the above mentioning, we would like to merely confirm that</p>
      <p><span class="dot w-48 center"><b>{{ d.patient_name }}</b></span> had <span class="dot w-3/5">{{ d.condition }}</span></p>
      <p>and came our dental clinic for treating his/her teeth.</p>
      <p class="mt-8 pl-32">Sincerely</p>
      <p class="mt-14 pl-4">Assistant Prof <span class="dot w-52">{{ d.doctor_name }}</span></p>
    </div>
  </div>
</template>

<script>
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Print design for: confirmation_letter. Values come from the popup (or saved data).
export default {
  name: 'ConfirmationLetterPrint',
  components: { PrintHeader, TitleBlock },
  props: {
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
    values: { type: Object, default: () => ({}) },
  },
  computed: {
    d() { return this.values || {} },
  },
}
</script>
