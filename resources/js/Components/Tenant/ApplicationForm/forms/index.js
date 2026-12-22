import { defineAsyncComponent } from 'vue'

// form_type (see ApplicationFormController::FORMS) => component.
// Add a new form: create forms/<Name>/{<Name>Form,<Name>Popup,<Name>Print}.vue and register it in both maps.
export const POPUPS = {
  medical_certificate: defineAsyncComponent(() => import('./MedicalCertificate/MedicalCertificatePopup.vue')),
  confirmation_letter: defineAsyncComponent(() => import('./ConfirmationLetter/ConfirmationLetterPopup.vue')),
  patient_record: defineAsyncComponent(() => import('./PatientRecord/PatientRecordPopup.vue')),
  treatment_plan: defineAsyncComponent(() => import('./TreatmentPlan/TreatmentPlanPopup.vue')),
  treatment_procedure: defineAsyncComponent(() => import('./TreatmentProcedure/TreatmentProcedurePopup.vue')),
  surgery: defineAsyncComponent(() => import('./Surgery/SurgeryPopup.vue')),
  post_extraction_instructions: defineAsyncComponent(() => import('./PostExtractionInstructions/PostExtractionInstructionsPopup.vue')),
}

export const PRINTS = {
  medical_certificate: defineAsyncComponent(() => import('./MedicalCertificate/MedicalCertificatePrint.vue')),
  confirmation_letter: defineAsyncComponent(() => import('./ConfirmationLetter/ConfirmationLetterPrint.vue')),
  patient_record: defineAsyncComponent(() => import('./PatientRecord/PatientRecordPrint.vue')),
  treatment_plan: defineAsyncComponent(() => import('./TreatmentPlan/TreatmentPlanPrint.vue')),
  treatment_procedure: defineAsyncComponent(() => import('./TreatmentProcedure/TreatmentProcedurePrint.vue')),
  surgery: defineAsyncComponent(() => import('./Surgery/SurgeryPrint.vue')),
  post_extraction_instructions: defineAsyncComponent(() => import('./PostExtractionInstructions/PostExtractionInstructionsPrint.vue')),
}
