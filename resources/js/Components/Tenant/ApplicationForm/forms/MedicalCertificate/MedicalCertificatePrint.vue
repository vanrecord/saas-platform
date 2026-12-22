<template>
  <div class="af-sheet">
    <PrintHeader :clinic="clinic" />
    <div class="af-no">លេខ <span class="dot w-40">{{ d.cert_no }}</span></div>
    <TitleBlock :kh="titles.kh" :en="'MEDICAL CERTIFICATE'" />
    <div class="af-body">
      <p>អ្នកជំងឺឈ្មោះ៖ <span class="dot w-52 center">{{ d.patient_name }}</span> ភេទ <span class="dot w-20 center">{{ d.gender }}</span> អាយុ <span class="dot w-20 center">{{ d.age }}</span> ឆ្នាំ សញ្ជាតិ <span class="dot w-32">{{ d.nationality }}</span></p>
      <p>មុខរបរ ៖ <span class="dot w-4/5">{{ d.profession }}</span></p>
      <p>អាស័យដ្ឋាន ៖ <span class="dot w-4/5">{{ d.address }}</span></p>
      <p>បានមកពិនិត្យនិងព្យាបាលជំងឺនៅ <b>{{ clinic.name_kh }}</b> ថ្ងៃទី <span class="dot w-14 center">{{ d.visit_day }}</span> ខែ <span class="dot w-14 center">{{ d.visit_month }}</span> ឆ្នាំ <span class="dot w-16 center">{{ d.visit_year }}</span></p>
      <p>ពេទ្យវិនិច្ឆ័យ ៖ <span class="dot w-4/5">{{ d.diagnosis }}</span></p>
      <p><span class="dot w-full">{{ d.diagnosis_2 }}</span></p>
      <p>អនុញ្ញាតិអោយអ្នកជំងឺឈប់សំរាកចំនួន <span class="dot w-20 center">{{ d.rest_days }}</span> ថ្ងៃ គិតពីថ្ងៃ <span class="dot w-40 center">{{ d.rest_from }}</span> ដល់ថ្ងៃ <span class="dot w-36 center">{{ d.rest_to }}</span></p>
      <p>វិញ្ញាបនប័ត្រនេះត្រូវបានចេញអោយសាមីជនប្រើប្រាស់ក្នុងករណីដែលអាចប្រើប្រាស់បាន។</p>
      <div class="flex justify-between mt-6">
        <div class="pl-8">ប្រធាន {{ clinic.name_kh }}</div>
        <div class="text-center">
          ភ្នំពេញ ថ្ងៃទី <span class="dot w-10 center">{{ d.sign_day }}</span> ខែ <span class="dot w-10 center">{{ d.sign_month }}</span> ឆ្នាំ <span class="dot w-14 center">{{ d.sign_year }}</span>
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
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Print design for: medical_certificate. Values come from the popup (or saved data).
export default {
  name: 'MedicalCertificatePrint',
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
