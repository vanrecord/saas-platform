<template>
  <div class="af-sheet">
    <PrintHeader :clinic="clinic" />
    <div class="af-no">លេខ <span class="dot w-40">{{ d.cert_no }}</span></div>
    <TitleBlock :kh="titles.kh" :en="'SURGERY'" />
    <div class="af-body">
      <p class="indent">ខ្ញុំបាទ-នាងខ្ញុំឈ្មោះ៖ <span class="dot w-64 center">{{ d.guardian_name }}</span> ភេទ <span class="dot w-24 center">{{ d.guardian_gender }}</span> អាយុ <span class="dot w-24 center">{{ d.guardian_age }}</span> ឆ្នាំ</p>
      <p>អាស័យដ្ឋាន៖ ផ្ទះលេខ <span class="dot w-16 center">{{ d.house_no }}</span> ផ្លូវ <span class="dot w-24 center">{{ d.street }}</span> ភូមិ <span class="dot w-36 center">{{ d.village }}</span> ឃុំ-សង្កាត់ <span class="dot w-32 center">{{ d.commune }}</span></p>
      <p>ខណ្ឌ-ស្រុក <span class="dot w-60 center">{{ d.district }}</span> ក្រុង-ខេត្ត <span class="dot w-40 center">{{ d.province }}</span></p>
      <p>លេខទូរស័ព្ទ៖ <span class="dot w-48 center">{{ d.phone }}</span> ត្រូវជា (<span class="dot w-36 center">{{ d.relation }}</span>) របស់អ្នកជំងឺឈ្មោះ៖ <span class="dot w-40 center">{{ d.patient_name }}</span></p>
      <p>សញ្ជាតិ <span class="dot w-44 center">{{ d.nationality }}</span> ភេទ <span class="dot w-28 center">{{ d.gender }}</span> អាយុ <span class="dot w-24 center">{{ d.age }}</span> ឆ្នាំ</p>
      <p>ពេទ្យវិនិច្ឆ័យនៅពេលចូលសម្រាក៖ <span class="dot w-3/5">{{ d.admit_diagnosis }}</span></p>
      <p>ផ្នែក៖ <span class="dot w-3/5">{{ d.department }}</span></p>
      <p>បានចូលសម្រាកពេទ្យ ថ្ងៃទី <span class="dot w-28 center">{{ d.admit_day }}</span> ខែ <span class="dot w-28 center">{{ d.admit_month }}</span> ឆ្នាំ <span class="dot w-28 center">{{ d.admit_year }}</span></p>
      <p class="mt-10 text-justify indent">ក្រោយពីបានទទួលការណែនាំ និង ព័ត៌មានត្រឹមត្រូវពីសំណាក់គ្រូពេទ្យ ខ្ញុំបាទ/នាងខ្ញុំ សុខចិត្តយល់ព្រមឲ្យគ្រូពេទ្យព្យាបាលអ្នកជំងឺដោយប្រើវិធីវះកាត់តាមបច្ចេកទេសដោយពុំគិតពីផលវិបាក ឬ ឧបសគ្គមួយដែលអាចកើតមានឡើងដោយហេតុក្នុងការព្យាបាលនេះឡើយ។</p>
      <p class="mt-6 indent">ដើម្បីជាសក្ខីភាព ខ្ញុំបាទ/នាងខ្ញុំ សូមផ្តិតមេដៃទុកជាភស្តុតាង។</p>
      <p class="mt-6"><span class="dot w-36 center">{{ d.sign_place }}</span>, ថ្ងៃទី <span class="dot w-20 center">{{ d.sign_day }}</span> ខែ <span class="dot w-20 center">{{ d.sign_month }}</span> ឆ្នាំ <span class="dot w-20 center">{{ d.sign_year }}</span></p>
      <p class="pl-[60%] mt-1">ស្នាមមេដៃស្តាំ</p>
    </div>
  </div>
</template>

<script>
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Print design for: surgery. Values come from the popup (or saved data).
export default {
  name: 'SurgeryPrint',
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
