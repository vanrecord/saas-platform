<template>
  <div class="af-sheet af-editing">
    <div class="af-no">លេខ <input v-model="values.cert_no" type="text" class="af-in w-40" /></div>
    <TitleBlock :kh="titles.kh" :en="'SURGERY'" />
    <div class="af-body">
      <p class="indent">ខ្ញុំបាទ-នាងខ្ញុំឈ្មោះ៖ <input v-model="values.guardian_name" type="text" class="af-in w-64 center" /> ភេទ <input v-model="values.guardian_gender" type="text" class="af-in w-24 center" /> អាយុ <input v-model="values.guardian_age" type="text" class="af-in w-24 center" /> ឆ្នាំ</p>
      <p>អាស័យដ្ឋាន៖ ផ្ទះលេខ <input v-model="values.house_no" type="text" class="af-in w-16 center" /> ផ្លូវ <input v-model="values.street" type="text" class="af-in w-24 center" /> ភូមិ <input v-model="values.village" type="text" class="af-in w-36 center" /> ឃុំ-សង្កាត់ <input v-model="values.commune" type="text" class="af-in w-32 center" /></p>
      <p>ខណ្ឌ-ស្រុក <input v-model="values.district" type="text" class="af-in w-60 center" /> ក្រុង-ខេត្ត <input v-model="values.province" type="text" class="af-in w-40 center" /></p>
      <p>លេខទូរស័ព្ទ៖ <input v-model="values.phone" type="text" class="af-in w-48 center" /> ត្រូវជា (<input v-model="values.relation" type="text" class="af-in w-36 center" />) របស់អ្នកជំងឺឈ្មោះ៖ <input v-model="values.patient_name" type="text" class="af-in w-40 center" /></p>
      <p>សញ្ជាតិ <input v-model="values.nationality" type="text" class="af-in w-44 center" /> ភេទ <input v-model="values.gender" type="text" class="af-in w-28 center" /> អាយុ <input v-model="values.age" type="text" class="af-in w-24 center" /> ឆ្នាំ</p>
      <p>ពេទ្យវិនិច្ឆ័យនៅពេលចូលសម្រាក៖ <input v-model="values.admit_diagnosis" type="text" class="af-in w-3/5" /></p>
      <p>ផ្នែក៖ <input v-model="values.department" type="text" class="af-in w-3/5" /></p>
      <p>បានចូលសម្រាកពេទ្យ ថ្ងៃទី <input v-model="values.admit_day" type="text" class="af-in w-28 center" /> ខែ <input v-model="values.admit_month" type="text" class="af-in w-28 center" /> ឆ្នាំ <input v-model="values.admit_year" type="text" class="af-in w-28 center" /></p>
      <p class="mt-10 text-justify indent">ក្រោយពីបានទទួលការណែនាំ និង ព័ត៌មានត្រឹមត្រូវពីសំណាក់គ្រូពេទ្យ ខ្ញុំបាទ/នាងខ្ញុំ សុខចិត្តយល់ព្រមឲ្យគ្រូពេទ្យព្យាបាលអ្នកជំងឺដោយប្រើវិធីវះកាត់តាមបច្ចេកទេសដោយពុំគិតពីផលវិបាក ឬ ឧបសគ្គមួយដែលអាចកើតមានឡើងដោយហេតុក្នុងការព្យាបាលនេះឡើយ។</p>
      <p class="mt-6 indent">ដើម្បីជាសក្ខីភាព ខ្ញុំបាទ/នាងខ្ញុំ សូមផ្តិតមេដៃទុកជាភស្តុតាង។</p>
      <p class="mt-6"><input v-model="values.sign_place" type="text" class="af-in w-36 center" />, ថ្ងៃទី <input v-model="values.sign_day" type="text" class="af-in w-20 center" /> ខែ <input v-model="values.sign_month" type="text" class="af-in w-20 center" /> ឆ្នាំ <input v-model="values.sign_year" type="text" class="af-in w-20 center" /></p>
      <p class="pl-[60%] mt-1">ស្នាមមេដៃស្តាំ</p>
    </div>
  </div>

</template>

<script>
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Editable template for: surgery. Same layout as SurgeryPrint.vue; the blanks are inputs bound to "values".
export default {
  name: 'SurgeryForm',
  components: { TitleBlock },
  props: {
    values: { type: Object, required: true },
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
  },
}
</script>
