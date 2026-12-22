<template>
  <div class="af-sheet af-editing">
    <TitleBlock :kh="titles.kh" :en="'CONFIRMATION LETTER'" />
    <div class="af-body en">
      <p>Date: <input v-model="values.letter_date" type="text" class="af-in w-40" /></p>
      <p class="mt-6"><b>To Whom It May Concern</b>:</p>
      <p class="indent">This letter is writing to confirm that <input v-model="values.patient_name" type="text" class="af-in w-64 center font-bold" /></p>
      <p>had <input v-model="values.condition" type="text" class="af-in w-3/5" /> on <input v-model="values.condition_date" type="text" class="af-in w-40" /></p>
      <p>and he/she came to our dental clinic on <input v-model="values.visit_date" type="text" class="af-in w-40" /> to treat his/her teeth got injured,</p>
      <p>in which <input v-model="values.details" type="text" class="af-in w-4/5" /></p>
      <p>Therefore, according to the above mentioning, we would like to merely confirm that</p>
      <p><input v-model="values.patient_name" type="text" class="af-in w-48 center font-bold" /> had <input v-model="values.condition" type="text" class="af-in w-3/5" /></p>
      <p>and came our dental clinic for treating his/her teeth.</p>
      <p class="mt-8 pl-32">Sincerely</p>
      <p class="mt-14 pl-4">Assistant Prof <input v-model="values.doctor_name" type="text" class="af-in w-52" /></p>
    </div>
  </div>

</template>

<script>
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Editable template for: confirmation_letter. Same layout as ConfirmationLetterPrint.vue; the blanks are inputs bound to "values".
export default {
  name: 'ConfirmationLetterForm',
  components: { TitleBlock },
  props: {
    values: { type: Object, required: true },
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
  },
}
</script>
