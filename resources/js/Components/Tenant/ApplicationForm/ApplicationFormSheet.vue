<template>
  <div class="af-sheet max-w-4xl mx-auto bg-white shadow-xl border border-slate-200 p-10 print:p-0 print:shadow-none print:border-none print:max-w-none print:w-full">
    <PrintHeader :clinic="clinic" />

    <!-- ================= MEDICAL CERTIFICATE ================= -->
    <template v-if="formType === 'medical_certificate'">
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
    </template>

    <!-- ================= CONFIRMATION LETTER ================= -->
    <template v-else-if="formType === 'confirmation_letter'">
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
    </template>

    <!-- ================= PATIENT RECORD ================= -->
    <template v-else-if="formType === 'patient_record'">
      <TitleBlock :kh="titles.kh" :en="'PATIENT RECORD'" />
      <div class="af-body en">
        <div class="grid grid-cols-2 gap-x-6">
          <p>Patient ID: <span class="dot w-40 center">{{ d.patient_id }}</span></p>
          <p>Patient Name: <span class="dot w-48 center">{{ d.patient_name }}</span></p>
          <p>Gender: <span class="dot w-32 center">{{ d.gender }}</span></p>
          <p>Age: <span class="dot w-32 center">{{ d.age }}</span></p>
          <p>Phone: <span class="dot w-40 center">{{ d.phone }}</span></p>
          <p>Occupation: <span class="dot w-40 center">{{ d.profession }}</span></p>
        </div>
        <p>Address: <span class="dot w-4/5">{{ d.address }}</span></p>
        <p>Doctor: <span class="dot w-3/5">{{ d.doctor_name }}</span></p>
        <p>Chief Complaint: <span class="dot w-3/4">{{ d.chief_complaint }}</span></p>
        <p>Medical Alert: <span class="dot w-3/4">{{ d.medical_alert }}</span></p>
        <p>Medical History: <span class="dot w-3/4">{{ d.medical_history }}</span></p>
        <p><span class="dot w-full"></span></p>
        <p>Diagnosis: <span class="dot w-3/4">{{ d.diagnosis }}</span></p>
        <p><span class="dot w-full"></span></p>
        <p>Notes: <span class="dot w-4/5">{{ d.notes }}</span></p>
        <p><span class="dot w-full"></span></p>
        <p><span class="dot w-full"></span></p>
      </div>
    </template>

    <!-- ================= TREATMENT PLAN ================= -->
    <template v-else-if="formType === 'treatment_plan'">
      <TitleBlock :kh="titles.kh" :en="'TREATMENT PLAN'" />
      <div class="af-body en">
        <div class="flex justify-between text-xs">
          <div>
            <p>Date: <span class="dot w-44">{{ d.plan_date }}</span></p>
            <p>Doctor Name: <span class="dot w-44">{{ d.doctor_name }}</span></p>
          </div>
          <div>
            <p>Patient ID: <span class="dot w-44 center">{{ d.patient_id }}</span></p>
            <p>Patient Name: <span class="dot w-44 center">{{ d.patient_name }}</span></p>
          </div>
        </div>
        <table class="grid-table mt-4">
          <thead><tr><th class="w-20">Number</th><th>Description</th><th class="w-1/3">Fee</th></tr></thead>
          <tbody>
            <tr v-for="(r, i) in planRows" :key="i">
              <td class="center">{{ i + 1 }}</td><td>{{ r.description }}</td><td>{{ r.fee }}</td>
            </tr>
          </tbody>
        </table>
        <ul class="list-disc pl-6 mt-4 text-sm">
          <li>Fee could be vary due to treatment change.</li>
          <li>To accept this quotation please sign here.</li>
        </ul>
        <p class="text-right pr-12 mt-6">....................................</p>
      </div>
    </template>

    <!-- ================= TREATMENT PROCEDURE ================= -->
    <template v-else-if="formType === 'treatment_procedure'">
      <TitleBlock :kh="titles.kh" :en="'TREATMENT PROCEDURE'" />
      <div class="af-body en text-xs text-right">
        <p>Patient ID: <span class="dot w-44 center">{{ d.patient_id }}</span></p>
        <p>Patient Name: <span class="dot w-44 center">{{ d.patient_name }}</span></p>
      </div>
      <table class="grid-table mt-3">
        <thead>
          <tr>
            <th class="w-24">Date</th><th>Treatment for Today</th><th>Treatment for Next Visit</th>
            <th class="w-20">Duration</th><th class="w-16">Fee</th><th class="w-24">Dr.</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(r, i) in procedureRows" :key="i">
            <td class="text-xs">{{ r.date }}</td><td class="text-xs">{{ r.today }}</td><td class="text-xs" style="white-space: pre-wrap">{{ r.next }}</td>
            <td class="text-xs">{{ r.duration }}</td><td class="text-xs">{{ r.fee }}</td><td class="text-xs">{{ r.doctor }}</td>
          </tr>
        </tbody>
      </table>
    </template>

    <!-- ================= SURGERY ================= -->
    <template v-else-if="formType === 'surgery'">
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
    </template>

    <!-- ================= POST-EXTRACTION INSTRUCTIONS ================= -->
    <template v-else-if="formType === 'post_extraction_instructions'">
      <div class="text-right mt-2 mb-3">
        <h3 class="font-moul text-xl">{{ titles.kh }}</h3>
        <h4 class="font-bold text-base tracking-wide">POST-EXTRACTION INSTRUCTIONS</h4>
        <hr class="border-t-2 border-slate-900 mt-3" />
      </div>
      <ol class="af-body list-none space-y-1.5">
        <li v-for="(it, i) in instructions" :key="i">
          <div>{{ i + 1 }}. <span v-html="it.kh"></span></div>
          <div class="en pl-4"><span v-html="it.en"></span></div>
        </li>
      </ol>
      <p class="text-right mt-6">សូមអរគុណសម្រាប់ការធ្វើតាមការណែនាំរបស់យើងខ្ញុំ។</p>
    </template>
  </div>
</template>

<script>
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'

function pad(rows, n, blank) {
  const out = (Array.isArray(rows) ? rows : []).map((r) => ({ ...blank, ...r }))
  while (out.length < n) out.push({ ...blank })
  return out
}

export default {
  name: 'ApplicationFormSheet',
  components: { PrintHeader, TitleBlock },
  props: {
    formType: String,
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
    values: { type: Object, default: () => ({}) },
  },
  computed: {
    d() { return this.values || {} },
    planRows() { return pad(this.d.plan_rows, 25, { description: '', fee: '' }) },
    procedureRows() {
      return pad(this.d.procedure_rows, 30, { date: '', today: '', next: '', duration: '', fee: '', doctor: '' })
    },
    instructions() {
      return [
        { kh: 'ត្រូវប្រយ័ត្ន មិនខាំបបូរមាត់ ថ្ពាល់ ឬអណ្តាត', en: 'Be careful not to bite lip, cheek or tongue' },
        { kh: 'ប្រសិនបើមានហូរឈាម ត្រូវដាក់សំឡី ឬ កំប្រេះស្អាត ខាំអោយណែនរយៈពេល១៥នាទី', en: 'If bleeding recurs, bite firmly for 15 minutes on gauze/cotton, wool/clean handkerchief' },
        { kh: 'ថ្ងៃនេះ មិនត្រូវលាង ស្ដោះ ឬផឹកទឹកតាមទុយោ (ព្រោះវាអាចធ្វើអោយឈាមហូរមិនឈប់)', en: 'Avoid rinsing, spitting, or drinking through a straw today (will dislodge the blood clot)' },
        { kh: 'ថ្ងៃនេះ សូមពិសារអាហារទន់ និងជៀសវាងអាហារនិងទឹកក្តៅ', en: 'Eat soft food and avoid hot foods and drinks today' },
        { kh: 'ថ្ងៃនេះ មិនត្រូវហាត់ប្រាណខ្លាំងទេ', en: 'No vigorous exercise today' },
        { kh: 'ថ្ងៃនេះសូមពិសារថ្នាំសម្រាប់បំបាត់ការឈឺចាប់ (តាមការណែនាំ)', en: 'Take pain killer (as recommended)' },
        { kh: '<b>ថ្ងៃស្អែក</b> សូមលាងសំអាតថ្នមៗជាមួយទឹកអំបិលក្តៅអ៊ុនៗរៀងរាល់២-៣ម៉ោង (អំបិល1/2ស្លាបព្រាកាហ្វេក្នុងទឹកក្តៅអ៊ុនៗមួយកែវ)', en: '<b>Tomorrow</b>, rinse gently every few hours with warm salty water (1/2 teaspoon salt in 1 cup of warm water)' },
        { kh: 'សូមត្រឡប់មកជួបយើងខ្ញុំវិញ ប្រសិនបើលោកអ្នកនៅបន្តមានហូរឈាម ឈឺ ឬហើម', en: 'Come back to see us if you have continued bleeding, pain or swelling.' },
      ]
    },
  },
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Moul&display=swap');
.af-sheet { font-family: 'Battambang', system-ui, sans-serif; }
.font-moul { font-family: 'Moul', serif; }
.af-body { font-size: 14px; line-height: 2.1; }
.af-body.en, .en { font-family: system-ui, 'Segoe UI', Arial, sans-serif; }
.af-body p { margin: 0; }
.af-no { font-size: 14px; margin-top: 8px; }
.indent { text-indent: 2rem; }
.center { text-align: center; }
.dot { display: inline-block; border-bottom: 1px dotted #333; min-height: 1.1em; vertical-align: bottom; max-width: 100%; }
.grid-table { width: 100%; border-collapse: collapse; font-family: system-ui, Arial, sans-serif; font-size: 12px; }
.grid-table th, .grid-table td { border: 1px solid #ccc; padding: 4px 6px; height: 22px; }
.grid-table th { text-align: center; font-weight: 700; padding: 8px 6px; }
.grid-table thead { display: table-header-group; }
.grid-table tr { break-inside: avoid; page-break-inside: avoid; }
</style>
