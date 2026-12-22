<template>
  <div class="af-sheet">
    <PrintHeader :clinic="clinic" />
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
  </div>
</template>

<script>
import PrintHeader from '@/Components/Tenant/PrintHeader.vue'
import TitleBlock from '@/Components/Tenant/FormTitleBlock.vue'
import '../../af-print.css'

// Print design for: post_extraction_instructions. Values come from the popup (or saved data).
export default {
  name: 'PostExtractionInstructionsPrint',
  components: { PrintHeader, TitleBlock },
  props: {
    titles: { type: Object, default: () => ({ kh: '', en: '' }) },
    clinic: { type: Object, default: () => ({}) },
    values: { type: Object, default: () => ({}) },
  },
  computed: {
    d() { return this.values || {} },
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
