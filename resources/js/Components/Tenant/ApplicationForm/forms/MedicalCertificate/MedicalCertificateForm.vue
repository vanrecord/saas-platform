<template>
  <div class="af-sheet af-editing">
    <div class="af-no">លេខ <input v-model="values.cert_no" type="text" class="af-in w-40" /></div>
    <TitleBlock :kh="titles.kh" :en="'MEDICAL CERTIFICATE'" />
    <div class="af-body">
      <p>អ្នកជំងឺឈ្មោះ៖ <input v-model="values.patient_name" type="text" class="af-in w-52 center" /> ភេទ <input v-model="values.gender" type="text" class="af-in w-20 center" /> អាយុ <input v-model="values.age" type="text" class="af-in w-20 center" /> ឆ្នាំ សញ្ជាតិ <input v-model="values.nationality" type="text" class="af-in w-32" /></p>
      <p>មុខរបរ ៖ <input v-model="values.profession" type="text" class="af-in w-4/5" /></p>
      <p>អាស័យដ្ឋាន ៖ <input v-model="values.address" type="text" class="af-in w-4/5" /></p>
      <p>បានមកពិនិត្យនិងព្យាបាលជំងឺនៅ <b>{{ clinic.name_kh }}</b> ថ្ងៃទី <input v-model="values.visit_day" type="text" class="af-in w-14 center" /> ខែ <input v-model="values.visit_month" type="text" class="af-in w-14 center" /> ឆ្នាំ <input v-model="values.visit_year" type="text" class="af-in w-16 center" /></p>
      <p>ពេទ្យវិនិច្ឆ័យ ៖ <input v-model="values.diagnosis" type="text" class="af-in w-4/5" /></p>
      <p><input v-model="values.diagnosis_2" type="text" class="af-in w-full" /></p>
      <p>អនុញ្ញាតិអោយអ្នកជំងឺឈប់សំរាកចំនួន <input v-model="values.rest_days" type="text" class="af-in w-20 center" /> ថ្ងៃ គិតពីថ្ងៃ <input v-model="values.rest_from" type="text" class="af-in w-40 center" /> ដល់ថ្ងៃ <input v-model="values.rest_to" type="text" class="af-in w-36 center" /></p>
      <p>វិញ្ញាបនប័ត្រនេះត្រូវបានចេញអោយសាមីជនប្រើប្រាស់ក្នុងករណីដែលអាចប្រើប្រាស់បាន។</p>
      <div class="flex justify-between mt-6">
        <div class="pl-8">ប្រធាន {{ clinic.name_kh }}</div>
        <div class="text-center">
          ភ្នំពេញ ថ្ងៃទី <input v-model="values.sign_day" type="text" class="af-in w-10 center" /> ខែ <input v-model="values.sign_month" type="text" class="af-in w-10 center" /> ឆ្នាំ <input v-model="values.sign_year" type="text" class="af-in w-14 center" />
          <div class="mt-1">ទន្តពេទ្យព្យាបាល</div>
        </div>
      </div>
      <div class="flex justify-between mt-24">
        <span class="dot w-40"></span>
        <span class="dot w-48"></span>
      </div>
    </div>
  </div>

</template>

<script>
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Editable template for: medical_certificate. Same layout as MedicalCertificatePrint.vue; the blanks are inputs bound to "values".
export default {
  name: 'MedicalCertificateForm',
  components: { TitleBlock },
  props: {
    values: { type: Object, required: true },
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
  },
}
</script>
